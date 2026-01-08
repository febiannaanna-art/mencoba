<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/config/koneksi.php';

if (isset($_POST['simpan'])) {
    $nama = $_POST['nama'];
    $kelas = $_POST['kelas'];
    $jurusan = $_POST['jurusan'];

    mysqli_query($koneksi, "INSERT INTO siswa (kelas, jurusan, nama)
                            VALUES ('$kelas', '$jurusan', '$nama')");

    header("Location: index.php");
    exit;
}
?>

<form method="post">
    Kelas: <input type="text" name="kelas"><br><br>
    Jurusan: <input type="text" name="jurusan"><br><br>
    Nama: <input type="text" name="nama"><br><br>
    <button type="submit" name="simpan">Simpan</button>
</form>
