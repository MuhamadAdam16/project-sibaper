<?php
include "../fungsi/koneksi.php";
include "../fungsi/connection.php";

class PermintaanService
{

    private static $koneksi;


    public function __construct()
    {
        $database = Database::getInstance();
        self::$koneksi = $database->getConnection();
    }


    public static function getJenisBarang()
    {

        $query = mysqli_query(self::$koneksi, "select  u.username from `user` u where  lower(jabatan)  = 'user' order by jabatan ASC ;");

        $data = array();

        while ($row = mysqli_fetch_assoc($query)) {
            $data[] = $row;
        }


        return $data;
    }



}
