<?php
$host="localhost";
$user="root" ;
$pass="" ;
$database="ujian_faishal";

$link = mysqli_connect($host, $user, $pass, $database);

if ($link ->connect_error) {
    die("Connection failed: " . $link->connect_error);
}
$kategori = mysqli_query($link  , "SELECT * FROM kategori_kelompok");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Data Kelas</title>
</head>
<body>

<form action="proses_simpan.php" method="POST" enctype="multipart/form-data">

Masukan kompetensi
<select name="kode" required>
<option value="">-- Pilih --</option>
<?php while ($k = mysqli_fetch_assoc($kategori)) { ?>
<option value="<?= $k['kode']; ?>"><?= $k['kompetensi']; ?></option>
<?php } ?>
</select> <br><br>
Masukan Nis
<input type="text" name="nis" size="25" required><br><br>
Masukan Nama
<input type="text" name="nama" size="40" required><br><br>
Masukan Tahun angkatan
<input type="number" name="tahun_angkatan" style="width: 100px;" required><br><br>
Upload File foto
<input type="file" name="file_foto" accept="image/*" required><br><br>
<button type="submit" name="simpan">Simpan</button><br><br>
<a href="main.php" style="margin-left: 10px;">Kembali</a>

  

</body>
</html>