<?php
declare(strict_types=1);

const PRODUCT_IMPORT_COLUMNS = [
    'name','category','image_1','image_2','image_3','price','capacity','tag','summary','description',
    'warranty','ideal_for','features','specs','slug',
];
const PRODUCT_SHEET_BYTES = 4 * 1024 * 1024;

final class ProductImportValidation extends RuntimeException {
    public function __construct(public readonly array $issues) {
        parent::__construct('Review the import errors below and upload the corrected files again.');
    }
}

function product_import_template(): never {
    header('Content-Type: text/csv; charset=UTF-8');
    header('Content-Disposition: attachment; filename="shree-ji-product-template.csv"');
    $stream=fopen('php://output','wb');
    fwrite($stream,"\xEF\xBB\xBF");
    $templateColumns=array_values(array_diff(PRODUCT_IMPORT_COLUMNS,['price']));
    fputcsv($stream,$templateColumns,',','"','');
    fputcsv($stream,['Example Water Purifier','RO + UV','example-cover.jpg','','','8 L','','','',
        '1 year','Homes',"RO + UV\n8 L storage","Capacity: 8 L\nTechnology: RO + UV",''],',','"','');
    fclose($stream);
    exit;
}

function product_import_upload(array $file,int $limit,string $label): string {
    if(($file['error']??UPLOAD_ERR_NO_FILE)!==UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name']??'')) {
        throw new RuntimeException('Choose a valid '.$label.' file within the upload limit.');
    }
    $path=$file['tmp_name'];
    if(filesize($path)>$limit) throw new RuntimeException('The '.$label.' file exceeds '.round($limit/1048576).' MB.');
    return $path;
}

function product_import_rows(string $path,string $extension): iterable {
    if($extension==='csv') {
        $stream=fopen($path,'rb');
        try {
            $firstLine=(string)fgets($stream);
            rewind($stream);
            $separator=',';
            foreach([';', "\t"] as $candidate) {
                if(count(str_getcsv($firstLine,$candidate,'"',''))>count(str_getcsv($firstLine,$separator,'"',''))) $separator=$candidate;
            }
            for($row=1; ($cells=fgetcsv($stream,0,$separator,'"',''))!==false; $row++) yield $row=>$cells;
        } finally {
            fclose($stream);
        }
        return;
    }
    if(!in_array($extension,['xls','xlsx'],true)) throw new RuntimeException('Choose a CSV, XLSX or XLS spreadsheet.');
    $autoload=dirname(__DIR__,2).'/vendor/autoload.php';
    if(!is_file($autoload)) throw new RuntimeException('Excel support is unavailable. Use CSV or install the spreadsheet dependencies.');

    if($extension==='xlsx') {
        if(!class_exists(ZipArchive::class)) throw new RuntimeException('XLSX support requires the PHP zip extension.');
        $zip=new ZipArchive();
        if($zip->open($path,ZipArchive::RDONLY)!==true) throw new RuntimeException('This XLSX workbook could not be opened.');
        try {
            $uncompressed=0;
            if($zip->numFiles>250) throw new RuntimeException('Use a single, simple worksheet for the product import.');
            for($i=0;$i<$zip->numFiles;$i++) {
                $uncompressed+=$zip->statIndex($i)['size'];
                if($uncompressed>32*1024*1024) throw new RuntimeException('The Excel workbook contains too much data. Use the template and remove unused sheets.');
            }
        } finally {
            $zip->close();
        }
    }

    require_once $autoload;
    $reader=$extension==='xlsx' ? new PhpOffice\PhpSpreadsheet\Reader\Xlsx() : new PhpOffice\PhpSpreadsheet\Reader\Xls();
    try {
        $sheetInfo=$reader->listWorksheetInfo($path)[0]??null;
        if(!$sheetInfo) throw new RuntimeException('The workbook has no worksheets.');
        if($sheetInfo['totalRows']>500 || $sheetInfo['totalColumns']>32) {
            throw new RuntimeException('Use the template and remove unused rows and columns from the first worksheet.');
        }
        $reader->setReadDataOnly(true)->setReadEmptyCells(false)->setLoadSheetsOnly($sheetInfo['worksheetName']);
        $book=$reader->load($path);
    } catch(PhpOffice\PhpSpreadsheet\Exception $error) {
        throw new RuntimeException('This Excel file could not be read. Save it as XLSX or CSV and try again.',0,$error);
    }
    try {
        $sheet=$book->getSheet(0);
        $lastColumn=$sheet->getHighestDataColumn();
        foreach($sheet->rangeToArrayYieldRows('A1:'.$lastColumn.$sheet->getHighestDataRow(),null,false,false) as $index=>$cells) {
            yield $index+1=>$cells;
        }
    } finally {
        $book->disconnectWorksheets();
    }
}

function product_import_headers(array $cells): array {
    $headers=[];
    foreach($cells as $index=>$cell) {
        $label=trim(str_replace("\xEF\xBB\xBF",'',(string)$cell));
        if($label==='') continue;
        $key=strtolower((string)preg_replace('/[\s-]+/','_',$label));
        $key=match($key) {
            'product_name'=>'name', 'type'=>'category', 'image','cover','cover_image'=>'image_1',
            default=>$key,
        };
        if(!in_array($key,PRODUCT_IMPORT_COLUMNS,true)) throw new RuntimeException('Unrecognized column “'.$label.'”. Use the template column names.');
        if(in_array($key,$headers,true)) throw new RuntimeException('The column “'.$label.'” appears more than once.');
        $headers[$index]=$key;
    }
    if(array_diff(['name','category'],$headers)) throw new RuntimeException('Add the required name and category columns to the first row.');
    return $headers;
}

function product_import(array $files,string $version,array $catalog): int {
    $sheet=$files['catalog_sheet']??[];
    $sheetPath=product_import_upload($sheet,PRODUCT_SHEET_BYTES,'spreadsheet');
    $extension=strtolower(pathinfo($sheet['name'],PATHINFO_EXTENSION));
    $batch=$issues=[];
    $headers=[];
    $usedSlugs=[];
    foreach($catalog as $index=>$product) $usedSlugs[product_slug($product,$index)]=true;

        $rowCount=0;
        foreach(product_import_rows($sheetPath,$extension) as $row=>$cells) {
            if($row===1) {
                $headers=product_import_headers($cells);
                continue;
            }
            if(!array_filter($cells,static fn($cell)=>trim((string)$cell)!=='')) continue;
            product_require_capacity($catalog,++$rowCount);
            try {
                $source=[];
                foreach($cells as $column=>$cell) {
                    $cell=trim((string)$cell);
                    if($cell==='') continue;
                    if(!isset($headers[$column])) throw new RuntimeException('A value appears under an empty column header.');
                    if(!preg_match('//u',$cell)) throw new RuntimeException('Save this spreadsheet as UTF-8 CSV or XLSX.');
                    if($extension!=='csv' && str_starts_with($cell,'=')) throw new RuntimeException('Replace formulas with their values.');
                    $source[$headers[$column]]=$cell;
                }
                $source['type']=$source['category']??'';
                $product=product_from_form($source);
                if(isset($usedSlugs[$product['slug']])) throw new RuntimeException('Product URL “'.$product['slug'].'” already exists or is repeated in this file.');
                $product['image']='';
                $product['images']=[];
                $batch[]=$product;
                $usedSlugs[$product['slug']]=true;
            } catch(RuntimeException $error) {
                $issues[]='Row '.$row.' — '.$error->getMessage();
                if(count($issues)>=12) break;
            }
        }
        if($issues) throw new ProductImportValidation($issues);
        if(!$batch) throw new RuntimeException('The spreadsheet has no product rows.');

        product_catalog_mutate($version,static function(array $latest) use($batch): array {
            product_require_capacity($latest,count($batch));
            foreach($batch as $product) $latest[]=$product;
            return $latest;
        });
        return count($batch);
}
