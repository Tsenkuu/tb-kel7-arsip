<?php
// Local-only launcher. Production runs with injected secrets and a separate database.
if (PHP_SAPI !== 'cli') exit(1);
chdir(__DIR__);
foreach (['bootstrap/cache','storage/framework/cache/data','storage/framework/sessions','storage/framework/views','storage/logs'] as $dir) {
    if (!is_dir($dir) && !mkdir($dir,0700,true)) exit(1);
}
if (!is_file('.env')) {
    $local = str_replace(["APP_KEY=\n","ARSIVA_INVITE=\n"],[
        'APP_KEY=base64:'.base64_encode(random_bytes(32))."\n",
        'ARSIVA_INVITE='.bin2hex(random_bytes(8))."\n"
    ],str_replace("\r\n","\n",file_get_contents('.env.example')));
    file_put_contents('.env',$local);
    chmod('.env',0600);
}
$env = parse_ini_file('.env',false,INI_SCANNER_RAW);
if (($env['APP_ENV']??'') !== 'local' || getenv('DB_URL') || getenv('DB_DATABASE') || ($env['DB_CONNECTION']??'')!=='sqlite' || !empty($env['DB_URL'])) {
    exit("Jalankan start.php hanya dengan SQLite lokal.\n");
}
if (!is_file('database/database.sqlite')) touch('database/database.sqlite');
function runLocal(string $args): void {
    passthru(escapeshellarg(PHP_BINARY).' '.$args,$code);
    if ($code) exit($code);
}
if (!is_file('vendor/autoload.php')) {
    passthru('composer install --no-dev --prefer-dist --no-interaction',$code);
    if ($code) exit($code);
}
runLocal('artisan migrate --force');
echo "\nArsiva  •  http://127.0.0.1:8000\n";
echo "Kode undangan tim lokal: ".($env['ARSIVA_INVITE']??'')."\n";
echo "Pilih Daftar untuk membuat akun. Tekan Ctrl+C untuk berhenti.\n";
runLocal('-d upload_max_filesize=10M -d post_max_size=55M -d memory_limit=256M -S 127.0.0.1:8000 -t public');
