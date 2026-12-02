<?php
// Latihan 1 - Class dan Object
class Mahasiswa
{
    private $nim;
    private $nama;
    private $programStudi;

    public function __construct($nim, $nama, $programStudi)
    {
        $this->nim = $nim;
        $this->nama = $nama;
        $this->programStudi = $programStudi;
    }

    public function tampilkanData()
    {
        echo "NIM: " . htmlspecialchars($this->nim) . "<br>";
        echo "Nama: " . htmlspecialchars($this->nama) . "<br>";
        echo "Program Studi: " . htmlspecialchars($this->programStudi) . "<br><br>";
    }

    public function ubahProgramStudi($programStudiBaru)
    {
        $this->programStudi = $programStudiBaru;
    }
}

$mhs1 = new Mahasiswa("312510320", "Astuti", "Informatika");
$mhs2 = new Mahasiswa("312510321", "Budi Santoso", "Sistem Informasi");
$mhs3 = new Mahasiswa("312510322", "Citra Lestari", "Teknik Informatika");

echo "<h3>Data awal</h3>";
$mhs1->tampilkanData();
$mhs2->tampilkanData();
$mhs3->tampilkanData();

// Bukti object independen: hanya $mhs1 diubah
$mhs1->ubahProgramStudi("Teknologi Informasi");

echo "<h3>Setelah \$mhs1->ubahProgramStudi() (mhs2 &amp; mhs3 tidak berubah)</h3>";
$mhs1->tampilkanData();
$mhs2->tampilkanData();
$mhs3->tampilkanData();
?>
