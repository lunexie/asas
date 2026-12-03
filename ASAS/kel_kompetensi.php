<?php
$host="localhost";
$user="root" ;
$pass="" ;
$database="ujian_faishal";

$link = mysqli_connect($host, $user, $pass, $database);

if ($link ->connect_error) {
    die("Connection failed: " . $link->connect_error);
}


$databaris = "SELECT * FROM kategori_kelompok";
if ($result = mysqli_query($link, $databaris)){
    if(mysqli_num_rows($result) > 0){
        while($row_kat = mysqli_fetch_array($result)){
            echo "<a href='?kode=" . $row_kat[1] . "'>" . $row_kat[2] . "</a> <br>";
        }
    }
}

?>