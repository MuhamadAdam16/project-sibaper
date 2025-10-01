<?php  

$host = "localhost";
$username = "root";
$password = "";
$database = "db_sibaperr";

$koneksi = mysqli_connect($host, $username, $password, $database);

if (!$koneksi) {
	echo "Koneksi gagal " . mysqli_connect_error();
}

?>