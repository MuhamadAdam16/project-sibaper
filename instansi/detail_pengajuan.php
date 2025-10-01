<?php
include_once '../service/pengajuanservice.php';
include "../fungsi/fungsi.php";


$pengajuanService = new PengajuanService();


$data = $pengajuanService::getPengajuanDetailUser();


?>


<section class="content">

    
    <!-- Small boxes (Stat box) -->
  
    <div class="row">
        <div class="col-sm-12">
            <div class="box box-primary">
                <div class="box-header with-border">
                    <h3 class="text-center">Data Pengajuan Barang Tanggal <?php echo tanggal_indo($_GET['tgl']); ?>
                    </h3>
                </div>
                <div class="box-body">
                    <a href="index.php?p=pengajuan" style="margin:10px;" class="btn btn-success"><i
                            class='fa fa-backward'> Kembali</i></a>
                    <div class="table-responsive">
                        <table class="table text-center">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Barang</th>
                                    <th>Jenis Barang</th>
                                    <th>Satuan</th>
                                    <th>jumlah</th>
                                    <th>Harga Barang</th>
                                    <th>Total</th>
                                    <th>Status</th>

                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <?php
                                    $no = 1;



                                    foreach ($data as $row) {
                                        ?>
                                        <td> <?= $no; ?> </td>

                                        <td> <?= $row['nama_brg']; ?> </td>
                                        <td> <?= $row['jenis_brg']; ?> </td>
                                        <td> <?= $row['satuan']; ?> </td>
                                        <td> <?= $row['jumlah']; ?> </td>
                                        <td> <?= $row['hargabarang']; ?> </td>
                                        <td> <?= $row['total']; ?> </td>
                                        <td>
                                            <?php
                                            $status = strtolower($row['status']);

                                            if ($status == 'waiting') {
                                                echo '<span class="text-warning">Menunggu Persetujuan</span>';
                                            } elseif ($status == 'disetujui') {
                                                echo '<span class="text-primary">Telah Disetujui</span>';
                                            } else {
                                                echo '<span class="text-danger">Tidak Disetujui</span>';
                                            }
                                            ?>
                                    </tr>
                                    <?php
                                    $no++;
                                    }
                                    if (empty($data)) {
                                        echo "<tr><td colspan='9'>Tidak ada permintaan material teknik.</td></tr>";
                                    }
                                    ?>

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>


</section>