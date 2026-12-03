<?php
$host="localhost";
$user="root" ;
$pass="" ;
$database="ujian_faishal";

$link = mysqli_connect($host, $user, $pass, $database);

if ($link ->connect_error) {
    die("Connection failed: " . $link->connect_error);
}

if (isset($_GET['no'])) {
    $no = intval($_GET['no']);
    $query = mysqli_query($link, "DELETE FROM nama_kelas WHERE no = $no");

    if ($query) {
        echo "<script>alert('Data berhasil dihapus!'); window.location='tampil_modi_database.php';</script>";
    } else {
        echo "Gagal menghapus data: " . mysqli_error($link);
    }
} else {
    header("Location: tampil_modi_database.php");
}
?>