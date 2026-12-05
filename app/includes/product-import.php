<a class="back-link" href="/admin.php"><?= dash_icon('back') ?> Back to products</a>
<div class="page-heading">
    <div>
        <h1>Bulk import</h1>
        <p>Add products from a CSV or Excel spreadsheet.</p>
    </div>
    <a class="btn secondary" href="/admin.php?section=import&amp;download=template"><?= dash_icon('download') ?> Download CSV template</a>
</div>
<div class="form-layout import-layout">
    <section class="panel form-panel">
        <div class="panel-heading"><span class="panel-icon"><?= dash_icon('upload') ?></span><div><h2>Upload products</h2><p><?= $remainingSlots ?> of <?= PRODUCT_LIMIT ?> catalog slots available</p></div></div>
        <?php if($remainingSlots): ?>
            <form method="post" action="/admin.php?section=import" enctype="multipart/form-data">
                <?php csrf_input() ?>
                <input type="hidden" name="action" value="import_products">
                <input type="hidden" name="version" value="<?= e($version) ?>">
                <label class="field file-field"><span>Product spreadsheet <b>*</b></span><input type="file" name="catalog_sheet" accept=".csv,.xlsx,.xls" required><small>CSV, XLSX or XLS · up to 4 MB</small></label>
                <label class="field file-field"><span>Product photos <small>ZIP</small></span><input type="file" name="photo_zip" accept=".zip"><small>Bundle the matching images together · up to 48 MB</small></label>
                <p class="field-hint">The products go live once every row passes validation.</p>
<<<<<<< HEAD
                <div class="panel-actions"><button class="btn primary" type="submit"><?= dash_icon('check') ?> Import and publish</button></div>
=======
                <button class="btn primary" type="submit"><?= dash_icon('check') ?> Import and publish</button>
>>>>>>> 9861323a9f524b1dc3f4d0dfb48e77c468f340aa
            </form>
        <?php else: ?>
            <p class="field-hint">The catalog is full. Delete a product to free up space.</p>
        <?php endif ?>
    </section>
    <section class="panel form-panel import-guide">
        <div class="panel-heading"><span class="panel-icon"><?= dash_icon('box') ?></span><h2>Prepare your spreadsheet</h2></div>
        <ol>
            <li>Open the template in Excel or a spreadsheet app and replace the example with one row per product.</li>
            <li>Fill in <code>name</code>, <code>category</code> and <code>image_1</code>. Add <code>image_2</code> and <code>image_3</code> for gallery photos.</li>
            <li>Use matching JPG, PNG or WebP filenames and include those photos in the ZIP. Each photo can be up to <?= round(UPLOAD_MAX_BYTES/1000000,1) ?> MB.</li>
            <li>Save the spreadsheet as CSV, XLSX or XLS. For an Excel workbook, put the product rows on the first sheet.</li>
        </ol>
    </section>
</div>
