<?php
// Buku tamu (aplikasi acuan P5 sampai Tugas Besar): PHP + PDO + PostgreSQL.
// Konfigurasi dari environment variable DATABASE_URL (P5 slide 24).
const PEMILIK = "Kelompok 7 · Arsip Digital Dinas Pemda";
const VERSI = "1.0";               // dinaikkan saat rolling update (P8)

// DATABASE_URL = postgresql://user:pass@host:5432/db?sslmode=require
function db(int $timeout = 5): PDO {
    $u = parse_url(getenv("DATABASE_URL"));
    parse_str($u["query"] ?? "", $q);
    $dsn = sprintf("pgsql:host=%s;port=%d;dbname=%s",
        $u["host"], $u["port"] ?? 5432, ltrim($u["path"], "/"));
    if (!empty($q["sslmode"])) $dsn .= ";sslmode=" . $q["sslmode"];   // TLS
    $pdo = new PDO($dsn, urldecode($u["user"]), urldecode($u["pass"] ?? ""), [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,   // error jadi exception
        PDO::ATTR_TIMEOUT => $timeout,                 // batas waktu koneksi
    ]);
    $pdo->exec("CREATE TABLE IF NOT EXISTS arsip (nomor varchar(60) PRIMARY KEY, judul varchar(180) NOT NULL, jenis varchar(12) NOT NULL, tanggal date NOT NULL)");
    return $pdo;
}

function json(array $data, int $code = 200): void {
    http_response_code($code);
    header("Content-Type: application/json");
    echo json_encode($data);
}

$path = parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH);
$method = $_SERVER["REQUEST_METHOD"];

if ($path === "/healthz") {            // dangkal: proses hidup
    json(["status" => "ok"]);
} elseif ($path === "/health") {       // dalam: cek database, maks. 3 detik
    try {
        db(3)->query("SELECT 1");
        json(["status" => "ok", "db" => "ok"]);
    } catch (Throwable $e) {
        json(["status" => "error", "db" => "gagal"], 503);
    }
} elseif ($path === "/") {
    session_start();
    $_SESSION['token'] ??= bin2hex(random_bytes(24));
    function h(string $s): string {return htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');}
    $types = ['SK','Surat','Peta'];
    $error = '';
    $rows = [];
    $q = trim((string)($_GET['q'] ?? ''));
    try {
        $pdo = db();
        if ($method === 'POST') {
            if (!hash_equals($_SESSION['token'], (string)($_POST['token'] ?? ''))) {
                http_response_code(403); exit('Muat ulang formulir.');
            }
            foreach (['nomor','judul','jenis','tanggal'] as $field) {
                if (!is_string($_POST[$field] ?? '')) {
                    http_response_code(400);
                    exit('Isian arsip harus berupa teks.');
                }
            }
            $no = strtoupper(trim((string)($_POST['nomor'] ?? '')));
            $title = trim((string)($_POST['judul'] ?? ''));
            $type = $_POST['jenis'] ?? '';
            $date = (string)($_POST['tanggal'] ?? '');
            if (!$no || !$title || strlen($no)>60 || strlen($title)>180 ||
                !in_array($type,$types,true) || !preg_match('/^(\d{4})-(\d{2})-(\d{2})$/D',$date,$m)
                || !checkdate((int)$m[2],(int)$m[3],(int)$m[1])) {
                http_response_code(422); $error='Periksa nomor, judul, jenis dan tanggal dokumen.';
            } else {
                $save=$pdo->prepare('INSERT INTO arsip (nomor,judul,jenis,tanggal) VALUES (?,?,?,?) ON CONFLICT DO NOTHING');
                $save->execute([$no,$title,$type,$date]);
                if ($save->rowCount()) {header('Location: /?q='.rawurlencode($no), true, 303);exit;}
                http_response_code(409); $error='Nomor sudah terdaftar. Catatan lama tetap tersimpan.';
            }
        }
        $find=$pdo->prepare("SELECT * FROM arsip WHERE strpos(lower(concat_ws(' ',nomor,judul,jenis,tanggal)),lower(?)) > 0 ORDER BY tanggal DESC, nomor LIMIT 50");
        $find->execute([$q]);
        $rows=$find->fetchAll(PDO::FETCH_ASSOC);
    } catch (Throwable $e) {http_response_code(503);$error='Database belum siap. Coba lagi.';}
?>
<!doctype html><html lang="id"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?=PEMILIK?></title>
<style>
*{box-sizing:border-box}body{margin:0;background:#eff4f6;color:#143443;font:16px/1.55 system-ui}header{background:#103449;color:white;padding:36px 6%}h1{margin:6px 0;font: bold clamp(29px,4vw,46px) Georgia}small{color:#91e4cf;letter-spacing:2px}
main{max-width:1150px;margin:26px auto;padding:0 4%;display:grid;grid-template-columns:2fr 1fr;gap:20px}section{background:white;border-radius:14px;padding:24px;min-width:0}h2{margin:0 0 16px;font-size:20px}input,select,button{font:inherit;padding:10px;border-radius:7px;border:1px solid #bdcdd3;width:100%;margin:4px 0 14px}button{background:#086b61;color:white;font-weight:600;cursor:pointer}article{border-top:1px solid #dde6eb;padding:16px 0;overflow-wrap:anywhere}strong{display:block}aside{background:#ffefcb;padding:15px}#cari{display:flex;gap:8px}#cari button{width:auto}@media(max-width:720px){main{display:block}section{margin-bottom:16px}}
</style><header><small>DINAS KEARSIPAN / KELOMPOK 7</small><h1>Arsip Digital Dinas Pemda</h1>Simulasi katalog internal · Gunakan data fiktif</header>
<?php if($error): ?><aside role="alert"><?=h($error)?></aside><?php endif ?>
<main><section><h2>Katalog dokumen</h2><form id="cari"><input aria-label="Kata kunci" name="q" placeholder="Nomor, judul, jenis atau tahun" value="<?=h($q)?>"><button>Cari</button></form>
<?=count($rows)?> hasil ditampilkan · Maksimal 50 terbaru
<?php foreach($rows as $r): ?><article><?=h($r['jenis'])?> · <?=h($r['nomor'])?><strong><?=h($r['judul'])?></strong><?=h($r['tanggal'])?></article><?php endforeach ?>
<?php if(!$rows && !$error): ?><p>Belum ada hasil. Coba kata kunci lain atau daftarkan dokumen.</p><?php endif ?></section>
<section><h2>Daftarkan dokumen</h2><form method="post" action="/"><input type="hidden" name="token" value="<?=h($_SESSION['token'])?>">
<label>Nomor dokumen<input name="nomor" required maxlength="60" placeholder="SK/007/2026"></label>
<label>Judul<input name="judul" required maxlength="180"></label>
<label>Jenis<select name="jenis"><?php foreach($types as $type): ?><option><?=$type?></option><?php endforeach ?></select></label>
<label>Tanggal dokumen<input name="tanggal" type="date" required></label><button>Simpan metadata</button></form></section></main></html>
<?php } elseif ($path === "/lambat" && $method === "GET" && getenv("P11_LAB") === "1") {
    try {
        $pdo = db();
        $pdo->query("SELECT pg_sleep(0.3)");
        $n = (int) $pdo->query("SELECT count(*) FROM arsip")->fetchColumn();
        error_log("laporan lambat dibuat, $n arsip");
        json(["arsip" => $n]);
    } catch (Throwable $e) {
        json(["status" => "error"], 503);
    }
} else {http_response_code(404);}
