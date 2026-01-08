<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'config/koneksi.php';

$data = mysqli_query($koneksi, "SELECT * FROM siswa");
?>

<h2>Data Siswa</h2>
<a href="tambah.php">Tambah Data</a>
<br><br>

<table border="1" cellpadding="5" cellspacing="0">
    <tr>
        <th>ID</th>
        <th>Nama</th>
        <th>Kelas</th>
        <th>Jurusan</th>
        <th>Aksi</th>
    </tr>

    <?php while ($d = mysqli_fetch_assoc($data)) { ?>
    <tr>
        <td><?php echo $d['id']; ?></td>
        <td><?php echo $d['nama']; ?></td>
        <td><?php echo $d['kelas']; ?></td>
        <td><?php echo $d['jurusan']; ?></td>
        <td>
            <a href="edit.php?id=<?php echo $d['id']; ?>">Edit</a> |
            <a href="hapus.php?id=<?php echo $d['id']; ?>">Hapus</a>
        </td>
    </tr>
    <?php } ?>
</table>

