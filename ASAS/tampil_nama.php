<?php
$host="localhost";
$user="root" ;
$pass="" ;
$database="ujian_faishal";

$link = mysqli_connect($host, $user, $pass, $database);

if ($link ->connect_error) {
    die("Connection failed: " . $link->connect_error);
}

$ambil = "SELECT * from nama_kelas where kode='$_GET[kode]'";

$query = mysqli_query($link, $ambil) ;
if (mysqli_num_rows($query) > 0 ){
    echo "<table border='1'>";
            echo "<tr>";
                echo "<th>no</th>";
                echo "<th>kode</th>";
                echo "<th>kompetensi</th>";
                echo "<th>nis</th>";
                echo "<th>nama</th>";
                echo "<th>tahun_angkatan</th>";
                echo "<th>file_foto</th>";
                echo "</tr>";
                
                while($row = mysqli_fetch_array($query)){
                    echo "<tr>";
                    echo "<td>" . $row[0] . "</td>";
                    echo "<td>" . $row[1] . "</td>";
                    echo "<td>" . $row[2] . "</td>";
                    echo "<td>" . $row[3] . "</td>";
                    echo "<td>" . $row[4] . "</td>";
                    echo "<td>" . $row[5] . "</td>";
                    echo "<td><img src='foto/" . $row[6] . "'widht=50 height=50></td>";
                    }
}





/*if($result = mysqli_query($link, $databaris)){
    if(mysqli_num_rows($result) > 0){
        echo "<table border='1'>";
            echo "<tr>";
                echo "<th>no</th>";
                echo "<th>kode</th>";
                echo "<th>kompetensi</th>";
                echo "<th>nis</th>";
                echo "<th>nama</th>";
                echo "<th>tahun_angkatan</th>";
                echo "<th>file_foto</th>";
                echo "</tr>";

                 while($row = mysqli_fetch_array($result)){
                    echo "<tr>";
                    echo "<td>" . $row['no'] . "</td>";
                    echo "<td>" . $row['kode'] . "</td>";
                    echo "<td>" . $row['kompetensi'] . "</td>";
                    echo "<td>" . $row['nis'] . "</td>";
                    echo "<td>" . $row['nama'] . "</td>";
                    echo "<td>" . $row['tahun_angkatan'] . "</td>";
                    echo "<td>" . $row['file_foto'] . "</td>";
                    }

    }
}
*/
?>