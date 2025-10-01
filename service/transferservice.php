<?php
include "../fungsi/connection.php";

class TransferService
{
    private static $koneksi;

    public function __construct() {
        $database = Database::getInstance();
        self::$koneksi = $database->getConnection();
    }

    public static function getDefaultBarangOption()
    {
        
        $query = mysqli_query(self::$koneksi, "SELECT nama_brg, kode_brg from stokbarang Order by nama_brg asc");

        $data = array();

        while ($row = mysqli_fetch_assoc($query)) {
            $data[] = $row;
        }

   

        return $data;
    }

    public static function postTransferMasuk($kode_brg, $tanggal, $satker, $alamat, $kontak, $bast, $qty, $bukti)
    {
        



        try {
            $directory = '../assets/uploads/';
  
            if (!file_exists($directory)) {
                mkdir($directory, 0755, true);
            }
            $bast_filename = $_FILES['bast']['name'];
            $bukti_filename = $_FILES['bukti']['name'];
            $currentTime = date("YmdHis");

    
            $bast_tmp_name = $_FILES['bast']['tmp_name'];

            $bukti_tmp_name = $_FILES['bukti']['tmp_name'];

     
            $bast_destination = $directory .$currentTime. $_FILES['bast']['name'];
            move_uploaded_file($bast_tmp_name, $bast_destination);

            $bukti_destination = $directory . $currentTime. $_FILES['bukti']['name'];
            move_uploaded_file($bukti_tmp_name, $bukti_destination);

            $sql = "INSERT INTO transfer_barang (tanggal, satker_pengirim, kode_brg, kuantitas, bon, bast, alamat, kontak, tipe_transfer) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

            $stmt = self::$koneksi->prepare($sql);
            $transferType = "masuk";

            if (!$stmt) {
                throw new Exception("Error preparing SQL statement: " . self::$koneksi->error);
            }

            $stmt->bind_param("sssisssss", $tanggal, $satker, $kode_brg, $qty, $bukti_destination, $bast_destination, $alamat, $kontak, $transferType);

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
    

            echo '<script language="javascript">alert("Data Berhasil Disimpan !!!"); document.location="index.php?p=transfermasuk";</script>';
        } catch (\Throwable $th) {
            $stmt->close();
     
            echo '<script language="javascript">alert("Data Gagal Disimpan!!!"); document.location="index.php?p=transfermasuk";</script>';
   
        }
    }

    public static function getTransferMasukDashboard()
    {
        
        $query = mysqli_query(self::$koneksi, "SELECT tb.tanggal,tb.satker_pengirim, tb.kuantitas, tb.bon, tb.bast, s.nama_brg , s.satuan FROM transfer_barang tb join stokbarang s on tb.kode_brg = s.kode_brg WHERE LOWER(tb.tipe_transfer) = LOWER('masuk') Order By tb.tanggal desc;");

        $data = array();

        while ($row = mysqli_fetch_assoc($query)) {
            $data[] = $row;
        }



        return $data;
    }

    public static function getTransferkeluarDashboard()
    {
        
        $query = mysqli_query(self::$koneksi, "SELECT tb.tanggal,tb.satker_pengirim, tb.kuantitas, tb.bon, tb.bast, s.nama_brg , s.satuan FROM transfer_barang tb join stokbarang s on tb.kode_brg = s.kode_brg WHERE LOWER(tb.tipe_transfer) = LOWER('keluar') Order By tb.tanggal desc;");

        $data = array();

        while ($row = mysqli_fetch_assoc($query)) {
            $data[] = $row;
        }


        return $data;
    }

    public static function postTransferKeluar($kode_brg, $tanggal, $satker, $alamat, $kontak, $bast, $qty, $bukti)
    {
        
  

        try {
            $directory = '../assets/uploads/';
  
            if (!file_exists($directory)) {
                mkdir($directory, 0755, true);
            }
            $bast_filename = $_FILES['bast']['name'];
            $bukti_filename = $_FILES['bukti']['name'];
            $currentTime = date("YmdHis");

    
            $bast_tmp_name = $_FILES['bast']['tmp_name'];

            $bukti_tmp_name = $_FILES['bukti']['tmp_name'];

     
            $bast_destination = $directory .$currentTime. $_FILES['bast']['name'];
            move_uploaded_file($bast_tmp_name, $bast_destination);

            $bukti_destination = $directory . $currentTime. $_FILES['bukti']['name'];
            move_uploaded_file($bukti_tmp_name, $bukti_destination);

            $sql = "INSERT INTO transfer_barang (tanggal, satker_pengirim, kode_brg, kuantitas, bon, bast, alamat, kontak, tipe_transfer) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

            $stmt = self::$koneksi->prepare($sql);
            $transferType = "keluar";

            if (!$stmt) {
                throw new Exception("Error preparing SQL statement: " . self::$koneksi->error);
            }

            $stmt->bind_param("sssisssss", $tanggal, $satker, $kode_brg, $qty, $bukti_destination, $bast_destination, $alamat, $kontak, $transferType);

            if (!$stmt->execute()) {
                throw new Exception("Error executing SQL statement: " . $stmt->error);
            }

            $sql = "UPDATE stokbarang  SET stok = stok - ? , sisa = sisa - ? WHERE  kode_brg = ?;";

            $stmt = self::$koneksi->prepare($sql);

            if (!$stmt) {
                throw new Exception("Error preparing SQL statement: " . self::$koneksi->error);
            }
            $stmt->bind_param("iis", $qty, $qty, $kode_brg);

            if (!$stmt->execute()) {
                throw new Exception("Error executing SQL statement: " . $stmt->error);
            }

            $stmt->close();
           

            echo '<script language="javascript">alert("Data Berhasil Disimpan !!!"); document.location="index.php?p=transferkeluar";</script>';
        } catch (\Throwable $th) {
            $stmt->close();
          
            echo '<script language="javascript">alert("Data Gagal Disimpan!!!"); document.location="index.php?p=transferkeluar";</script>';
   
        }
    }

}
