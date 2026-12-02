<?php
/**
 * Front controller + router (whitelist).
 * Praktikum 10 - Astuti / 312510320 / I252A
 */
ob_start(); // agar header() redirect tetap bisa dipakai di modul
session_start();

require_once __DIR__ . "/config.php";
require_once __DIR__ . "/class/Database.php";
require_once __DIR__ . "/class/Form.php";

function e($v)
{
    return htmlspecialchars((string)$v, ENT_QUOTES, "UTF-8");
}

function redirect($path)
{
    global $config;
    header("Location: " . $config["base_url"] . $path);
    exit;
}

/* ---- Membaca path: PATH_INFO, fallback ke REQUEST_URI ---- */
$path = $_SERVER["PATH_INFO"] ?? "";
if ($path === "") {
    $uri  = parse_url($_SERVER["REQUEST_URI"] ?? "/", PHP_URL_PATH);
    $base = rtrim($config["base_url"], "/");
    if ($base !== "" && strpos($uri, $base) === 0) {
        $uri = substr($uri, strlen($base));
    }
    $path = preg_replace('#^/index\.php#', '', $uri);
}
if (trim($path, "/") === "") $path = "/artikel/index";

$segments = array_values(array_filter(explode("/", trim($path, "/"))));
$module   = $segments[0] ?? "artikel";
$page     = $segments[1] ?? "index";

/* ---- Whitelist route ---- */
$routes = [
    "artikel/index"   => __DIR__ . "/module/artikel/index.php",
    "artikel/tambah"  => __DIR__ . "/module/artikel/tambah.php",
    "artikel/ubah"    => __DIR__ . "/module/artikel/ubah.php",
    "artikel/hapus"   => __DIR__ . "/module/artikel/hapus.php",
    "kategori/index"  => __DIR__ . "/module/kategori/index.php",
    "kategori/tambah" => __DIR__ . "/module/kategori/tambah.php",
    "kategori/ubah"   => __DIR__ . "/module/kategori/ubah.php",
    "kategori/hapus"  => __DIR__ . "/module/kategori/hapus.php"
];
$routeKey = $module . "/" . $page;

include __DIR__ . "/template/header.php";

if (!empty($_SESSION["flash"])) {
    echo '<div class="flash">' . e($_SESSION["flash"]) . '</div>';
    unset($_SESSION["flash"]);
}

if (isset($routes[$routeKey])) {
    try {
        require $routes[$routeKey];
    } catch (Throwable $ex) {
        error_log($ex->getMessage());
        echo '<div class="flash error-box">Terjadi kesalahan: pastikan database sudah dibuat (database.sql) dan config.php benar.</div>';
    }
} else {
    http_response_code(404);
    echo "<h2>404 - Modul atau halaman tidak ditemukan</h2>";
}

include __DIR__ . "/template/footer.php";
ob_end_flush();
?>
