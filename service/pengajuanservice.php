<?php
include "../fungsi/koneksi.php";
include "../fungsi/connection.php";

class PengajuanService
{

    private static $koneksi;


    public function __construct()
    {
        $database = Database::getInstance();
        self::$koneksi = $database->getConnection();
    }


    public static function getJenisBarang()
    {

        $query = mysqli_query(self::$koneksi, "SELECT * from jenis_barang order by jenis_brg ASC");

        $data = array();

        while ($row = mysqli_fetch_assoc($query)) {
            $data[] = $row;
        }


        return $data;
    }

    public static function getDefaultEditPengajuan()
    {
        if (strcasecmp($_SESSION['jabatan'], 'Admin') != 0) {
            header("HTTP/1.0 404 Not Found");
            header("Location: http://localhost/sibaper/404.php"); // Ganti dengan alamat yang sesuai
            exit();
        }


        try {
            $query = "SELECT p.nama_brg, p.satuan, p.jumlah, p.status, p.id_jenis, p.hargabarang FROM pengajuan p WHERE p.id_pengajuan = ? ORDER BY created_at DESC";

            $stmt = mysqli_prepare(self::$koneksi, $query);
            mysqli_stmt_bind_param($stmt, "i", $_GET['id']);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);

            // Ambil data dari hasil query jika perlu
            $data = mysqli_fetch_assoc($result);

            mysqli_stmt_close($stmt);


            return $data; // Mengembalikan data untuk digunakan lebih lanjut
        } catch (\Throwable $th) {
            //throw $th;
        }


    }


    public static function postPengajuan()
    {


        try {



            $sql = "INSERT INTO `pengajuan` (`unit`, `nama_brg`, `id_jenis`, `jumlah`, `satuan`, `hargabarang`, `total`, id_user, `tgl_pengajuan`, `status`) VALUES (?, ?, ?, ?, ?, ?, ?, ?, CURRENT_DATE, 'Waiting');";

            $stmt = self::$koneksi->prepare($sql);


            if (!$stmt) {
                throw new Exception("Error preparing SQL statement: " . self::$koneksi->error);
            }
            $harga = str_replace("Rp", "", $_POST['hargabarang']);
            $harga = str_replace(".", "", $harga);

            $stmt->bind_param("ssiisiii", $_SESSION['username'], $_POST['nama_brg'], $_POST['id_jenis'], $_POST['jumlah'], $_POST['satuan'], $harga, $_POST['total'], $_SESSION['id_user']);
            if (!$stmt->execute()) {
                throw new Exception("Error executing SQL statement: " . $stmt->error);
            }



            $stmt->close();


            echo '<script language="javascript">alert("Data Berhasil Disimpan !!!"); document.location="index.php?p=pengajuan";</script>';
        } catch (\Throwable $th) {


            $errorMessage = $th->getMessage();
            echo '<script language="javascript">alert("Data Gagal Disimpan!!! Error: ' . $errorMessage . '"); document.location="index.php?p=pengajuan";</script>';
        }
    }

    public static function getPengajuanDashboard()
    {

        $query = "SELECT pd.tgl_pengajuan AS tanggal, COUNT(*) AS jumlah
                    FROM pengajuan_detail pd where pd.id_user = ?
                    GROUP BY pd.tgl_pengajuan order by pd.id_pengajuan DESC;";

        $stmt = mysqli_prepare(self::$koneksi, $query);
        mysqli_stmt_bind_param($stmt, "i", $_SESSION['id_user']);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        $data = array();
        while ($row = mysqli_fetch_assoc($result)) {
            $data[] = $row;
        }

        mysqli_stmt_close($stmt);


        return $data;
    }


    public static function getPengajuanDetailAdminDashboard()
    {
        $query = "SELECT p.nama_brg,p.id_jenis, p.unit,p.hargabarang, p.total, p.id_pengajuan, jb.jenis_brg, 
        p.satuan, p.jumlah, p.status 
        FROM pengajuan_detail p
        JOIN jenis_barang jb ON jb.id_jenis = p.id_jenis
        WHERE p.tgl_pengajuan = ? AND p.id_user = ? AND p.status = Lower('Waiting')  
        ORDER BY p.created_at DESC";

        try {

            if (isset($_GET['tgl']) && isset($_GET['id'])) {
                $tanggal = $_GET['tgl'];
                $id_user = $_GET['id'];
            }

            $stmt = mysqli_prepare(self::$koneksi, $query);
            mysqli_stmt_bind_param($stmt, 'ss', $tanggal, $id_user);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);

            $data = array();
            while ($row = mysqli_fetch_assoc($result)) {
                $data[] = $row;
            }

            mysqli_stmt_close($stmt);
            return $data;
        } catch (mysqli_sql_exception $e) {
            // Handle the exception
            error_log('Database error: ' . $e->getMessage());
            return null;
        }
    }

    public static function getdatapengajuanDetailDashboard()
    {
        $query = "SELECT p.nama_brg,p.id_jenis, p.unit,p.hargabarang, p.total, p.id_pengajuan, jb.jenis_brg, 
        p.satuan, p.jumlah, p.status 
        FROM pengajuan_detail p
        JOIN jenis_barang jb ON jb.id_jenis = p.id_jenis
        WHERE p.tgl_pengajuan = ? AND p.id_user = ? AND p.status = Lower('Disetujui')  
        ORDER BY p.created_at DESC";

        try {

            if (isset($_GET['tgl']) && isset($_GET['id'])) {
                $tanggal = $_GET['tgl'];
                $id_user = $_GET['id'];
            }

            $stmt = mysqli_prepare(self::$koneksi, $query);
            mysqli_stmt_bind_param($stmt, 'ss', $tanggal, $id_user);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);

            $data = array();
            while ($row = mysqli_fetch_assoc($result)) {
                $data[] = $row;
            }

            mysqli_stmt_close($stmt);
            return $data;
        } catch (mysqli_sql_exception $e) {
            // Handle the exception
            error_log('Database error: ' . $e->getMessage());
            return null;
        }
    }


    public static function getPengajuanAdminDashboard()
    {

        $query = "SELECT 
                    tgl_pengajuan as tanggal, 
                    u.username,
                    pd.id_user,
                    COUNT(tgl_pengajuan) AS total
                    FROM pengajuan_detail pd
                    JOIN `user` u ON u.id_user = pd.id_user
                    Where lower(status) = lower('Waiting')
                    GROUP BY tgl_pengajuan, u.username
                    ORDER BY tgl_pengajuan DESC;";
        $stmt = mysqli_prepare(self::$koneksi, $query);

        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        $data = array();
        while ($row = mysqli_fetch_assoc($result)) {
            $data[] = $row;
        }

        mysqli_stmt_close($stmt);


        return $data;
    }

    public static function updatePengajuan()
    {
        try {
            $sql = "UPDATE pengajuan 
                    SET nama_brg = ?, 
                        satuan = ?, 
                        id_jenis = ?, 
                        hargabarang = ?, 
                        jumlah = ?, 
                        total = ?, 
                        updatedBy = ? 
                    WHERE id_pengajuan = ?";
            $stmt = self::$koneksi->prepare($sql);

            if (!$stmt) {
                throw new Exception("Error preparing SQL statement: " . self::$koneksi->error);
            }

            $harga = str_replace("Rp", "", $_POST['hargabarang']);
            $harga = str_replace(".", "", $harga);

            $stmt->bind_param("ssiiisii", $_POST['nama_brg'], $_POST['satuan'], $_POST['id_jenis'], $harga, $_POST['jumlah'], $_POST['total'], $_SESSION['username'], $_GET['id']);

            if (!$stmt->execute()) {
                throw new Exception("Error executing SQL statement: " . $stmt->error);
            }

            $stmt->close();

            echo '<script language="javascript">alert("Data Berhasil Disimpan !!!"); document.location="index.php?p=datapengajuan";</script>';
        } catch (\Throwable $th) {


            $errorMessage = $th->getMessage();
            echo '<script language="javascript">alert("Data Gagal Disimpan!!! Error: ' . $errorMessage . '"); document.location="index.php?p=datapengajuan";</script>';
        }
    }

    public static function test($datas)
    {
        try {


            $uuid = random_bytes(16);

            $uuid[6] = chr(ord($uuid[6]) & 0x0f | 0x40); // set version to 0100
            $uuid[8] = chr(ord($uuid[8]) & 0x3f | 0x80); // set bits 6-7 to 10

            $uuid = vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($uuid), 4));


            $sql = "insert  into  pengajuan (uuid_pengajuan, user_id) VALUES(?, ?)";

            $stmt = self::$koneksi->prepare($sql);
            if (!$stmt) {
                throw new Exception("Error preparing SQL statement: " . self::$koneksi->error);
            }
            $stmt->bind_param("si", $uuid, $_SESSION['id_user']);
            if (!$stmt->execute()) {
                throw new Exception("Error executing SQL statement: " . $stmt->error);
            }

            foreach ($datas as $data) {

                $sql = "insert into pengajuan_detail (unit, id_jenis, satuan, hargabarang, jumlah, total, uuid_pengajuan, id_user, nama_brg ,status )values(?,?,?,?,?,?,?,?,?,'Waiting');";

                $stmt = self::$koneksi->prepare($sql);
                if (!$stmt) {
                    throw new Exception("Error preparing SQL statement: " . self::$koneksi->error);
                }
                $harga = str_replace("Rp", "", $data['hargaBarang']);
                $harga = str_replace(".", "", $harga);

                $stmt->bind_param("sisiiisis", $_SESSION['username'], $data['idJenis'], $data['satuan'], $harga, $data['jumlah'], $data['total'], $uuid, $_SESSION['id_user'], $data['namaBrg']);
                if (!$stmt->execute()) {
                    throw new Exception("Error executing SQL statement: " . $stmt->error);
                }

            }
            $stmt->close();
            http_response_code(200); // Set response code 200 OK
        } catch (\Throwable $th) {

            $errorMessage = $th->getMessage();
            echo 'Error: ' . $errorMessage;
            http_response_code(400); // Set response code 200 OK
        }
    }


    public static function getPengajuanDetailUser()
    {

        try {
            $tanggal = '';

            // Periksa apakah parameter tgl_pengajuan ada dalam URL
            if (isset($_GET['tgl'])) {
                // Ambil nilai tanggal pengajuan dari URL
                $tanggal = $_GET['tgl'];

                // Lakukan sesuatu dengan nilai $tgl_pengajuan, misalnya tampilkan atau gunakan dalam query SQL

            } else {
                throw new Exception("Parameter tgl_pengajuan tidak ditemukan dalam URL.");
            }

            $query = "SELECT pd.unit, pd.tgl_pengajuan,pd.status, pd.nama_brg, pd.jumlah, pd.satuan, pd.hargabarang, pd.total, jb.jenis_brg
            FROM pengajuan_detail pd
            JOIN jenis_barang jb ON jb.id_jenis = pd.id_jenis
            WHERE pd.id_user = ? AND pd.tgl_pengajuan = ?
            ORDER BY pd.nama_brg ASC;";

            $stmt = mysqli_prepare(self::$koneksi, $query);

            // Assuming $id_user and $tgl_pengajuan are the parameters you want to bind
            mysqli_stmt_bind_param($stmt, "is", $_SESSION['id_user'], $tanggal);

            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);

            $data = array();
            while ($row = mysqli_fetch_assoc($result)) {
                $data[] = $row;
            }

            mysqli_stmt_close($stmt);

            return $data;
        } catch (\Throwable $th) {

        }
    }

    public static function updateStatusPengajuan($data)
    {

        $kode_otomatis = "";
        try {

            if ($data['action'] == 'Disetujui') {
              
   

            $idJenis = $data['id_jenis'];

            $query = mysqli_query(self::$koneksi, "select max(CAST(RIGHT(kode_brg , 3) AS UNSIGNED))  as kode from  stokbarang s where id_jenis ='$idJenis';");
            $kode_brg = mysqli_fetch_array($query);
            if ($kode_brg) {



                $kode = (int) $kode_brg['kode'];

                //setiap kode ditambah 1
                $kode = $kode + 1;
                if ($idJenis == 1) {
                    $kode_otomatis = "111." . str_pad($kode, 3, "0", STR_PAD_LEFT);
                } elseif ($idJenis == 2) {
                    $kode_otomatis = "112." . str_pad($kode, 3, "0", STR_PAD_LEFT);
                } elseif ($idJenis == 3) {
                    $kode_otomatis = "113." . str_pad($kode, 3, "0", STR_PAD_LEFT);
                }



            } else {
                throw new Exception("Error Processing Request", 1);

            }


            $kode_brg = $kode_otomatis;
            $id_jenis = $data['id_jenis'];
            $nama_brg = $data['nama_brg'];
            $hargabarang = preg_replace('/[Rp.]/', '', $data['hargabarang']);
            $satuan = $data['satuan'];
            $stok = $data['jumlah'];

            //die($stok);

            $query = "INSERT into stokbarang (kode_brg, id_jenis, nama_brg, hargabarang, satuan, stok) VALUES 
	('$kode_brg', '$id_jenis', '$nama_brg','$hargabarang', '$satuan', '$stok');

	";
            $hasil = mysqli_query(self::$koneksi, $query);
            if ($hasil) {
           
            } else {
                die("ada kesalahan : " . mysqli_error(self::$koneksi));
            }

        }


            $sql = "UPDATE pengajuan_detail 
                    SET status = ?
                    WHERE id_pengajuan = ?";
            $stmt = self::$koneksi->prepare($sql);
            if (!$stmt) {
                throw new Exception("Error preparing SQL statement: " . self::$koneksi->error);
            }
            $stmt->bind_param("si", $data['action'], $data['id_pengajuan']);
            if (!$stmt->execute()) {
                throw new Exception("Error executing SQL statement: " . $stmt->error);
            }
            $stmt->close();


            exit;
        } catch (\Throwable $th) {

            $errorMessage = $th->getMessage();

            exit;
        }



    }






}
