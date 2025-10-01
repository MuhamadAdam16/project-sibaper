<?php
include_once '../service/pengajuanservice.php';

$pengajuanService = new PengajuanService();

$data = $pengajuanService::getPengajuanAdminDashboard();


?>




<!-- Main content -->
<section class="content">
  <!-- Small boxes (Stat box) -->
  <div class="row">
    <div class="col-sm-12">
      <div class="box box-primary">
        <div class="box-header with-border">
          <h3 class="text-center">Pengajuan</h3>
        </div>
        <div class="box-body">

          <div class="table-responsive">
            <table class="table text-center" id="table">
              <thead>
                <tr>
                  <th>No</th>
                  <th>Tanggal</th>
                  <th>Nama</th>
                  <th>Jumlah Pengajuan</th>
                  <th>Aksi</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <?php
                  $no = 0;
                  foreach ($data as $item) { ?>
                    <td> <?= $no ?> </td>
                    <td><?= $item['tanggal'] ?></td>
                    <td> <?= $item['username'] ?> </td>
                    <td> <?= $item['total'] ?> </td>
                   
                    <td>
                      <a href="index.php?p=detailpengajuan&tgl=<?= $item['tanggal']?>&id=<?= $item['id_user']?>" type="button" class="btn  btn-info ">Detail Pengajuan</a>
                    </td>


                  </tr>
                  <?php $no++;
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

