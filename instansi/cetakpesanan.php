<?php

include "../fungsi/koneksi.php";
include "../fungsi/fungsi.php";

ob_start();



$unit = $_GET['unit'];
$instansi = $_GET['instansi'];
$tgl = $_GET['tgl'];

?>
<!-- Setting CSS bagian header/ kop -->
<style type="text/css">
  table.page_header {
    width: 1020px;
    border: none;
    background-color: #DDDDFF;
    border-bottom: solid 1mm #AAAADD;
    padding: 2mm
  }

  table.page_footer {
    width: 1020px;
    border: none;
    background-color: #DDDDFF;
    border-top: solid 1mm #AAAADD;
    padding: 2mm
  }
</style>
<!-- Setting Margin header/ kop -->
<!-- Setting CSS Tabel data yang akan ditampilkan -->
<style type="text/css">
  .tabel2 {
    border-collapse: collapse;
    
  }

  .tabel2 th,
  .tabel2 td {
    padding: 5px 5px;
    border: 1px solid #000;
  }

  .tabelatas {

    margin-left: 80px;
  }


  div.kanan {
    width: 300px;
    float: right;
    margin-left: 150px;
    margin-top: -236px;
  }

  div.kiri {
    width: 300px;
    float: left;
    margin-left: -10px;
    display: inline;
  }

  div.tengah {
    width: 300px;
    float: left;
    margin-left: 195px;
    margin-top: 2;
    display: inline;
  }
</style>
<table>
  <tr>
    <th rowspan="3"><img src="../gambar/LOGO_BPS.png" style="width:100px;height:100px" /></th>
    <td align="center" style="width: 550px;">
      <font style="font-size: 20px"><b><br>BADAN PUSAT STATISTIK<br>KOTA SUKABUMI</b></font>
      <br>Jl. Selabintana No. 14 Sukabumi 43113, Jawa Barat - Indonesia <br>Telp : +62266221926
    </td>
  </tr>
</table>
<hr>
<p align="center" style="font-weight: bold; font-size: 18px; align-items: center ; text-align: center;  "><u>SURAT PERMINTAAN BARANG
ATK/CETAKAN/ARK/DLL
</u></p>

<div class="" style=" display: flex; justify-content: center; align-items: center; margin-left: 100px; ">
<div ><b>Tim : </b></div>

  <table class="tabelatas">
  
   

  </table>
  <table class="tabel2">
    <thead>
      <tr>
        <td style="text-align: center; width=10px; "><b>No.</b></td>
        <td style="text-align: center; width=100px;"><b>Kode Barang</b></td>
        <td style="text-align: center; width=150px;"><b>Nama Barang</b></td>
        <td style="text-align: center; width=80px;"><b>Satuan</b></td>
        <td style="text-align: center; width=80px;"><b>Jumlah</b></td>
      </tr>
    </thead>
    <tbody>
      <?php


      $query = mysqli_query($koneksi, "SELECT permintaan.kode_brg, unit, nama_brg, jumlah, satuan, tgl_permintaan FROM permintaan INNER JOIN stokbarang ON permintaan.kode_brg = stokbarang.kode_brg  WHERE unit='$unit' AND  status=1 AND tgl_permintaan='$tgl' ");
      $i = 1;
      $total = 0;
      while ($data = mysqli_fetch_array($query)) {
        ?>
        <tr>
          <td style="text-align: center; font-size: 12px;"><?php echo $i; ?></td>
          <td style="text-align: center; font-size: 12px;"><?php echo $data['kode_brg']; ?></td>
          <td style="text-align: left; font-size: 12px;"><?php echo $data['nama_brg']; ?></td>
          <td style="text-align: center; font-size: 12px;"><?php echo $data['satuan']; ?></td>
          <td style="text-align: center; font-size: 12px;"><?php echo $data['jumlah']; ?></td>
        </tr>
        <?php
        $i++;
        $total = $total + $data['jumlah'];
      }
      ?>
    </tbody>

  </table>
  <table class="tabel2">
    <tr>
      <td style="text-align: center; width=409px;"><b>Total Barang</b></td>


      <td style="text-align: center; width=80px;"><b><?= $total = $total; ?></b></td>
    </tr>
  </table>


</div>



<?php

$query2 = mysqli_query($koneksi, "SELECT jabatan,username FROM user WHERE username='$unit' ");
if ($query2) {
  $data = mysqli_fetch_assoc($query2);

} else {
  echo 'gagal';
}
?>
<table style="width: 100%; "  >
  <tr>
  <td style="width: 50%; ">
                <div class="" >
                    <div class=""  style=" text-align: center; ">
                        <p>Setuju Dikeluarkan,<br>Kepala Sub Bagian Umum</p>
                        <br><br><br>
                        <b>
                            <p><u>Wishnu Eka Saputra, SP, MM</u><br>NIP:...</p>
                        </b>
                    </div>
                </div>
            </td>
            <td style="width: 50%; ">
                <div class="">
                    <div class="" style=" text-align: center; ">
                        <p>sukabumi,:<br>Kuasa Pengguna Barang</p>
                        <br><br><br>
                        <b>
                            <p><u>Urip Sugeng Santoso S.ST, MA</u><br>NIP:...</p>
                        </b>
                    </div>
                </div>
            </td>

  </tr>


  
</table>
<div style=" width: 100%;   text-align: center ; ">
  <h4>Penerimaan Barang</h4>
</div>

<table style="width: 100%;">

<tr>
  <td style="width: 50%; ">
                <div class="">
                    <div class=""  style=" text-align: center; ">
                        <p>Pengelola Persediaan </p>
                        <br><br><br>
                        <b>
                            <p><u>Fazlina</u><br>NIP:...</p>
                        </b>
                    </div>
                </div>
            </td>
            <td style="width: 50%; ">
                <div class="">
                    <div class="" style=" text-align: center; ">
                        <p>Penerima Barang</p>
                        <br><br><br>
                        <b>
                            <p><u><?= $data['username'] ?></u><br>NIP:...</p>
                        </b>
                    </div>
                </div>
            </td>

  </tr>



</table>









<!-- Memanggil fungsi bawaan HTML2PDF -->
<?php
$content = ob_get_clean();
include '../assets/html2pdf/html2pdf.class.php';
try {
  $html2pdf = new HTML2PDF('P', 'A4', 'en', false, 'UTF-8', array(10, 10, 4, 10));
  $html2pdf->pdf->SetDisplayMode('fullpage');
  $html2pdf->writeHTML($content);
  $html2pdf->Output('bukti_permintaan_dan_pengeluaran_barang.pdf');
} catch (HTML2PDF_exception $e) {
  echo $e;
  exit;
}
?>