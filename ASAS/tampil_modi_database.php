<?php
$host="localhost";
$user="root" ;
$pass="" ;
$database="ujian_faishal";

$link = mysqli_connect($host, $user, $pass, $database);

if ($link ->connect_error) {
    die("Connection failed: " . $link->connect_error);
}
$query = mysqli_query($link, "SELECT * FROM nama_kelas");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tampil Modify Database</title>
</head>
<body>

<table border="0" width="760" align="center" cellpadding="6" cellspacing="0">
    <tr>
        <td><h3>Tampil_modify</h3></td>
    </tr>
    <tr>
        <td>
            <table border="1" width="100%" cellpadding="8" cellspacing="0" style="border-collapse: collapse; text-align: center;">
                <tr>
                    <th>no</th>
                    <th>kode</th>
                    <th>kompetensi</th>
                    <th>nis</th>
                    <th>nama</th>
                    <th>tahun_angkatan</th>
                    <th>file_foto</th>
                    <th>Modify</th>
                </tr>
                <?php while ($row = mysqli_fetch_assoc($query)) { ?>
                <tr>
                    <td><?= $row['no']; ?></td>
                    <td><?= $row['kode']; ?></td>
                    <td><?= $row['kompetensi']; ?></td>
                    <td><?= $row['nis']; ?></td>
                    <td align="left"><?= $row['nama']; ?></td>
                    <td><?= $row['tahun_angkatan']; ?></td>
                    <td align="left"> 
                        <?php if (!empty($row['file_foto']) && file_exists("foto/" . $row['file_foto'])) { ?>
                            <img src="foto/<?= htmlspecialchars($row['file_foto']); ?>" alt="<?= htmlspecialchars($row['nama']); ?>" width="70" height="70" style="object-fit: cover;"><br>
                        <?php } ?>
                        <small><?= htmlspecialchars($row['file_foto']); ?></small>
                    </td>
                    <td>
                        <table border="0" width="100%" cellpadding="0" cellspacing="0">
                        <tr>
                            <td align="center"><a href="delete.php?no=<?= $row['no']; ?>" onclick="return confirm('Yakin ingin menghapus data ini?')">delete</a></td>
                            <td align="center"><a href="edit.php?no=<?= $row['no']; ?>">edit</a></td>
                        </tr>
                        </table>
                    </td>
                </tr>
                <?php } ?>
            </table>
        </td>
    </tr>
    <tr>
        <td align="center" style="padding-top: 12px;">
            <table border="0" cellpadding="4" cellspacing="0">
                <tr>
                    <td><a href="tambah_database.php">+ Tambah Data</a></td>
                    <td>|</td>
                    <td><a href="main.php">Ke Halaman Main</a></td>
                </tr>
            </table>
        </td>
    </tr>
</table>

</body>
</html>