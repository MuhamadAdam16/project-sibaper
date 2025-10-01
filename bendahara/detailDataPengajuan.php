<?php
include_once '../service/pengajuanservice.php';

$pengajuanService = new PengajuanService();

$data = $pengajuanService::getdatapengajuanDetailDashboard();


// if ($_SERVER['REQUEST_METHOD'] === 'POST') {
//     // Baca data JSON dari input
//     session_start();
//     $pengajuanService = new PengajuanService();

//     $data = json_decode(file_get_contents('php://input'), true);

//     $pengajuanService->updateStatusPengajuan($data);





//     exit; // Stop further execution
// }






?>




<!-- Main content -->
<section class="content">
    <!-- Small boxes (Stat box) -->
    <div class="row">
        <div class="col-sm-12">
            <div class="box box-primary">
                <div class="box-header with-border">
                    <h3 class="text-center">Detail Pengajuan</h3>
                </div>
                <div class="box-body">
                    <div class="row">
                        <div class="col-md-2">
                            <a href="index.php?p=dataPengajuanBarang" class=" btn  btn-success "><i
                                    class=" fa fa-backward "></i> Kembali</a>
                        </div>
                        <br><br>
                    </div>
                    <div class="table-responsive">
                        <table class="table text-center" id="table">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Barang</th>
                                    <th>Jenis Barang</th>
                                    <th>Satuan</th>
                                    <th>Harga Barang</th>
                                    <th>Jumlah</th>
                                    <th>Total</th>
                                    <td>Status</td>



                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <?php
                                    $no = 0;
                                    foreach ($data as $item) { ?>
                                        <td> <?= $no ?> </td>
                                        <td> <?= $item['nama_brg'] ?> </td>
                                        <td> <?= $item['jenis_brg'] ?> </td>
                                        <td> <?= $item['satuan'] ?> </td>
                                        <td> <?= $item['hargabarang'] ?> </td>
                                        <td> <?= $item['jumlah'] ?> </td>

                                        <td> <?= $item['total'] ?> </td>
                                        <td><span class="text-primary">Telah Disetujui</span></td>
                                        <!-- <td>

                                        <button onclick="sendDataToPHP('Disetujui', <?= $item['id_pengajuan'] ?>, '<?= $item['nama_brg'] ?>','<?= $item['id_jenis'] ?>','<?= $item['satuan'] ?>','<?= $item['hargabarang'] ?>','<?= $item['jumlah'] ?>','<?= $item['total'] ?>')" class="btn btn-success">Setujui</button>

                                        <button onclick="sendDataToPHP('Ditolak', <?= $item['id_pengajuan'] ?>, '<?= $item['nama_brg'] ?>','<?= $item['id_jenis'] ?>','<?= $item['satuan'] ?>','<?= $item['hargabarang'] ?>','<?= $item['jumlah'] ?>','<?= $item['total'] ?>')" class="btn btn-danger">Tolak</button>

                                           
                                        </td> -->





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

<!-- 
<script>
    function sendDataToPHP(action, idPengajuan, namaBarang, jenisBarang, satuan, hargaBarang, jumlah, total ) {
            var data = {
                action: action,
                id_pengajuan: idPengajuan,
                nama_brg: namaBarang,
                id_jenis: jenisBarang,
                satuan: satuan,
                hargabarang: hargaBarang,
                jumlah: jumlah,
                total: total
            };

            var xhr = new XMLHttpRequest();
            var url = "detailpengajuan.php";
            xhr.open("POST", url, true);
            xhr.setRequestHeader("Content-Type", "application/json");
            xhr.onload = function () {
                if (xhr.status === 200) {

                    location.reload();
                } else {
                    console.log(xhr.responseText);
                }
            };
            xhr.send(JSON.stringify(data));
        }

</script> -->


<!-- 
<script>
    $(function () {
        $("#table").DataTable({
            "language": {
                "url": "http://cdn.datatables.net/plug-ins/1.10.9/i18n/Indonesian.json",
                "sEmptyTable": "Tidak ada data di database"
            }
        });
    });
</> -->