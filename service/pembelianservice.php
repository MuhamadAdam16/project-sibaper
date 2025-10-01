<?php
include "../fungsi/connection.php";

class PembelianService
{
    private static $koneksi;

    public function __construct() {
        $database = Database::getInstance();
        self::$koneksi = $database->getConnection();
    }

    public static function getDefaultBarangOption()
    {

        $query = mysqli_query(self::$koneksi, "SELECT nama_brg, satuan ,kode_brg from stokbarang Order by nama_brg asc");

        $data = array();

        while ($row = mysqli_fetch_assoc($query)) {
            $data[] = $row;
        }


        return $data;
    }

    public static function PostPembelian($kode_brg, $tanggal, $penjual,$toko, $penerima,  $bon, $qty, $bukti)
    {




        try {
            $directory = '../assets/uploads/';
  
            if (!file_exists($directory)) {
                mkdir($directory, 0755, true);
            }
            $bon_filename = $_FILES['bon']['name'];
            $bukti_filename = $_FILES['bukti']['name'];
            $currentTime = date("YmdHis");

    
            $bon_tmp_name = $_FILES['bon']['tmp_name'];

            $bukti_tmp_name = $_FILES['bukti']['tmp_name'];

     
            $bon_destination = $directory .$currentTime. $_FILES['bon']['name'];
            move_uploaded_file($bon_tmp_name, $bon_destination);

            $bukti_destination = $directory . $currentTime. $_FILES['bukti']['name'];
            move_uploaded_file($bukti_tmp_name, $bukti_destination);

            $sql = "INSERT INTO pembelian_barang (
                                tanggal,
                                penerima,
                                nama_toko, 
                                kode_brg,
                                kuantitas,
                                created_by,
                                nama_penjual,
                                bon,
                                bukti
                                ) VALUES (?,?,?,?,?,?,?,?,?);";

            $stmt = self::$koneksi->prepare($sql);
          

            if (!$stmt) {
                throw new Exception("Error preparing SQL statement: " . self::$koneksi->error);
            }

            $stmt->bind_param("ssssissss", $tanggal,$penerima, $toko, $kode_brg, $qty, $_SESSION['username'], $penjual, $bon_destination, $bukti_destination);

            if (!$stmt->execute()) {
                throw new Exception("Error executing SQL statement: " . $stmt->error);
            }

            $sql = "UPDATE stokbarang  SET stok = stok + ? , sisa = sisa + ? WHERE  kode_brg = ?;";

            $stmt = self::$koneksi->prepare($sql);

            if (!$stmt) {
                throw new Exception("Error preparing SQL statement: " . self::$koneksi->error);
            }
            $stmt->bind_param("iis", $qty, $qty, $kode_brg);

            if (!$stmt->execute()) {
                throw new Exception("Error executing SQL statement: " . $stmt->error);
            }

            $stmt->close();


            echo '<script language="javascript">alert("Data Berhasil Disimpan !!!"); document.location="index.php?p=pembelian";</script>';
        } catch (\Throwable $th) {
            $stmt->close();
        
            echo '<script language="javascript">alert("Data Gagal Disimpan!!!"); document.location="index.php?p=pembelian";</script>';
   
        }
    }

    public static function getPembelianDashboard()
    {

        $query = mysqli_query(self::$koneksi, "select pb.tanggal, pb.nama_toko, pb.kuantitas, pb.bon, pb.bukti, s.nama_brg, s.satuan from  pembelian_barang pb join stokbarang s  on pb.kode_brg = s.kode_brg ;");

        $data = array();

        while ($row = mysqli_fetch_assoc($query)) {
            $data[] = $row;
        }

    

        return $data;
    }


}
