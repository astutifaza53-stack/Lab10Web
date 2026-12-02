<?php
// Penerima POST dari form_input.php, ditampilkan dengan escaping HTML
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: form_input.php");
    exit;
}
function h($v) { return htmlspecialchars((string)$v, ENT_QUOTES, "UTF-8"); }
$hobi = $_POST["hobi"] ?? [];
if (!is_array($hobi)) $hobi = [];
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Data Diterima</title></head>
<body>
<h2>Data yang Dikirim</h2>
<table border="1" cellpadding="6">
    <tr><td>Nama</td><td><?= h($_POST["nama"] ?? "") ?></td></tr>
    <tr><td>Email</td><td><?= h($_POST["email"] ?? "") ?></td></tr>
    <tr><td>Password</td><td>(tidak ditampilkan)</td></tr>
    <tr><td>Tanggal Lahir</td><td><?= h($_POST["tgl_lahir"] ?? "") ?></td></tr>
    <tr><td>Jenis Kelamin</td><td><?= h($_POST["jenis_kelamin"] ?? "") ?></td></tr>
    <tr><td>Agama</td><td><?= h($_POST["agama"] ?? "") ?></td></tr>
    <tr><td>Hobi</td><td><?= h(implode(", ", $hobi)) ?></td></tr>
    <tr><td>Alamat</td><td><?= nl2br(h($_POST["alamat"] ?? "")) ?></td></tr>
</table>
<p><a href="form_input.php">Kembali</a></p>
</body>
</html>
