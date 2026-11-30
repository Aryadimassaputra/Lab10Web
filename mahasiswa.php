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

$m1 = new Mahasiswa("312510001", "Andi Pratama", "Teknik Informatika");
$m2 = new Mahasiswa("312510002", "Budi Santoso", "Sistem Informasi");
$m3 = new Mahasiswa("312510003", "Citra Lestari", "Teknik Industri");

echo "<h3>Data awal</h3>";
$m1->tampilkanData();
$m2->tampilkanData();
$m3->tampilkanData();

// Ubah hanya object pertama -> object lain tidak ikut berubah (independen)
$m1->ubahProgramStudi("Sistem Informasi");

echo "<h3>Setelah mahasiswa 1 pindah program studi</h3>";
$m1->tampilkanData();
$m2->tampilkanData();
$m3->tampilkanData();
?>
