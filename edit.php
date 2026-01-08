<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/config/koneksi.php';

$id = $_GET['id'];

$data = mysqli_query($koneksi, "SELECT * FROM siswa WHERE id='$id'");
$row = mysqli_fetch_assoc($data);

if (isset($_POST['update'])) {
    $kelas = $_POST['kelas'];
    $jurusan = $_POST['jurusan'];
    $nama = $_POST['nama'];

    mysqli_query($koneksi, "UPDATE siswa SET
        kelas='$nama',
        jurusan='$kelas',
        nama='$jurusan'
        WHERE id='$id'
    ");

    header("Location: index.php");
    exit;
}
?>

<form method="post">
    Kelas:
    <input type="text" name="kelas" value="<?php echo $row['kelas']; ?>">
    <br><br>

    Jurusan:
    <input type="text" name="jurusan" value="<?php echo $row['jurusan']; ?>">
    <br><br>

    Nama:
    <input type="text" name="nama" value="<?php echo $row['nama']; ?>">
    <br><br>

    <button type="submit" name="update">Update</button>
</form>
