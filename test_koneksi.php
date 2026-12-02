<?php
// Latihan 3 - uji koneksi + insert/baca/hapus user
require_once __DIR__ . '/class/Database.php';
try {
    $db = new Database();
    echo "Koneksi database berhasil.<br>";

    $uji = "uji_" . time() . "@contoh.com";
    echo $db->insertUser("Pengguna Uji O'Brien \"Tes\"", $uji)
        ? "Insert berhasil (tanda kutip aman).<br>" : "Insert gagal.<br>";

    echo "<h3>Daftar user</h3><ul>";
    foreach ($db->getAllUsers() as $u) {
        echo "<li>" . htmlspecialchars($u["id"] . " - " . $u["nama"] . " (" . $u["email"] . ")") . "</li>";
    }
    echo "</ul>";
} catch (RuntimeException $e) {
    echo htmlspecialchars($e->getMessage());
}
?>
