<?php
$host="localhost";
$user="root" ;
$pass="" ;
$database="ujian_faishal";

$link = mysqli_connect($host, $user, $pass, $database);

if ($link ->connect_error) {
    die("Connection failed: " . $link->connect_error);
}

function getNamaKompetensi($link, $kode) {
    $q = mysqli_query($link, "SELECT kompetensi FROM kategori_kelompok WHERE kode = '$kode'");
    $d = mysqli_fetch_assoc($q);
    return $d ? $d['kompetensi'] : '';
}

if (isset($_POST['simpan'])) {
    $kode           = trim($_POST['kode']);
    $nis            = trim($_POST['nis']);
    $nama           = trim($_POST['nama']);
    $tahun_angkatan = trim($_POST['tahun_angkatan']);

    if (empty($kode) || empty($nis) || empty($nama) || empty($tahun_angkatan)) {
        echo "<script>alert('Semua field wajib diisi!'); window.history.back();</script>";
        exit;
    }

   
    $kompetensi = getNamaKompetensi($link, $kode);

    $nama_file = $_FILES['file_foto']['name'];
    $tmp_file  = $_FILES['file_foto']['tmp_name'];
  
    if (!is_dir('foto')) {
        mkdir('foto', 0777, true);
    }
    move_uploaded_file($tmp_file, "foto/" . $nama_file);

    $query = "INSERT INTO nama_kelas (kode, kompetensi, nis, nama, tahun_angkatan, file_foto) 
              VALUES ('$kode', '$kompetensi', '$nis', '$nama', '$tahun_angkatan', '$nama_file')";

    if (mysqli_query($link, $query)) {
        echo "data berhasil disimpan";
    } else {
        echo "Gagal menyimpan data: " . mysqli_error($link);
    }
}
?>