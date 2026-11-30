<?php
declare(strict_types=1);

/** Parse literal dotenv values without executing PHP or expanding variables. */
function parse_environment(string $text): array {
    $values=[];
    $text=preg_replace('/^\xEF\xBB\xBF/', '', $text) ?? $text;
    foreach (preg_split('/\r\n|\n|\r/', $text) ?: [] as $index=>$line) {
        $line=trim($line);
        if ($line==='' || str_starts_with($line,'#')) continue;
        if (!preg_match('/^(?:export\s+)?([A-Z_][A-Z0-9_]*)\s*=\s*(.*)$/', $line, $match)) {
            throw new RuntimeException('Invalid .env configuration on line '.($index+1).'.');
        }
        $value=trim($match[2]);
        if (str_starts_with($value,'"') || str_starts_with($value,"'")) {
            $quote=$value[0];
            $pattern=$quote==='"' ? '/^"((?:[^"\\\\]|\\\\.)*)"\s*(?:#.*)?$/' : "/^'([^']*)'\\s*(?:#.*)?$/";
            if (!preg_match($pattern,$value,$quoted)) throw new RuntimeException('Invalid quoted .env value on line '.($index+1).'.');
            $value=$quoted[1];
            if ($quote==='"') $value=strtr($value,['\\n'=>"\n",'\\r'=>"\r",'\\t'=>"\t",'\\"'=>'"','\\\\'=>'\\']);
        } else {
            $value=rtrim(preg_replace('/\s+#.*$/','',$value) ?? $value);
        }
        $values[$match[1]]=$value;
    }
    return $values;
}

function load_environment(): void {
    static $loaded=false;
    if ($loaded) return;
    $loaded=true;
    $path=dirname(__DIR__,2).'/.env';
    if (!is_file($path)) return;
    $text=file_get_contents($path);
    if ($text===false) throw new RuntimeException('The local .env configuration could not be read.');
    foreach (parse_environment($text) as $key=>$value) {
        if (getenv($key)!==false || array_key_exists($key,$_ENV)) continue;
        putenv($key.'='.$value);
        $_ENV[$key]=$value;
    }
}

function environment_value(string $key,string $default=''): string {
    $value=getenv($key);
    return $value!==false ? $value : (string)($_ENV[$key]??$default);
}

function environment_integer(string $key,int $default,int $minimum,int $maximum): int {
    $value=filter_var(environment_value($key,(string)$default),FILTER_VALIDATE_INT);
    if ($value===false || $value<$minimum || $value>$maximum) throw new RuntimeException('Invalid '.$key.' configuration.');
    return $value;
}

load_environment();
