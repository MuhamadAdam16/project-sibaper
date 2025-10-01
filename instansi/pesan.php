<?php  
session_start();
include "../fungsi/koneksi.php";
$tgl = date('Y-m-d');
$unit = $_SESSION['username'];



$query =  "INSERT INTO permintaan (unit, instansi, kode_brg, id_jenis, jumlah, tgl_permintaan, status)
SELECT unit, instansi, kode_brg, id_jenis, jumlah, tgl_permintaan, status
FROM sementara  where tgl_permintaan = '$tgl' and unit = '$unit'  ;";
$query2 = "DELETE FROM sementara WHERE tgl_permintaan='$tgl' and unit = '$unit'";



if(mysqli_query($koneksi, $query)){
	mysqli_query($koneksi, $query2);
	echo '<script language="javascript">alert("Form Permintaan Barang Berhasil Di Kirim !!!"); document.location="index.php?p=datapesanan";</script>';
} else {
	echo "gagal euy" . mysqli_error($koneksi);
}


?>