<?php
include "../fungsi/koneksi.php";
include "../fungsi/fungsi.php";


if (isset($_GET['aksi']) && isset($_GET['id'])) {
    //die($id = $_GET['id']);
    $id = $_GET['id'];
    echo $id;

    if ($_GET['aksi'] == 'edit') {
        header("location:?p=edit-m1&id=$id");
    } else if ($_GET['aksi'] == 'hapus') {
        header("location:?p=hapusmaterial-m1&id=$id");
    }
}


$query = mysqli_query($koneksi, "SELECT s.* , jb.jenis_brg
FROM stokbarang s
JOIN jenis_barang jb ON s.id_jenis = jb.id_jenis order by s.id_jenis");

$jenisbarangQuery = "select  *  from  jenis_barang jb ;";

$stmt = mysqli_prepare($koneksi, $jenisbarangQuery);

mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$data = array();
while ($row = mysqli_fetch_assoc($result)) {
    $data[] = $row;
}

mysqli_stmt_close($stmt);

$id_jenis ="";







?>
<!-- Main content -->
<section class="content">
    <!-- Small boxes (Stat box) -->
    <div class="row">
        <div class="col-sm-12">
            <div class="box box-primary">
                <div class="box-header with-border">
                    <h3 class="text-center">Olah Data Stok Barang </h3>
                </div>
                <div class="box-body">
                    <div class="row">
                        <div class="col-md-2">
                            <a href="index.php?p=tambahmaterial-m1" class=" btn btn-primary"><i class="fa fa-plus"></i>
                                Tambah Data Stok</a><br>
                        </div>

                        <div class="col-md-2 pull-right sm">
                            <a target="_blank" href="cetakstok.php?idjenis=<?= $id_jenis; ?>" class="btn btn-success"><i
                                    class="fa fa-print"></i> Cetak Data Stok</a><br>
                        </div>

                        <form class="form-group pull-right">
                            <span class="margin text-capitalize">Filter Cetak</span>


                            <select name="jenis" id="jenis_select">
                            <option value="" selected >Semua</option>
                                <?php foreach ($data as $item) {

                                    ?>
                                    <option value="<?php echo $item['id_jenis']; ?>"><?php echo $item['jenis_brg']; ?>
                                    </option>
                                <?php } ?>
                                
                             

                            </select>
                        </form>


                        <br><br>
                    </div>
                    <div class="table-responsive">
                        <table class="table text-center" id="material">
                            <thead>
                                <tr>
                                    <th>No</th>

                                    <th>Kode Barang</th>
                                    <th>Nama Barang</th>
                                    <th>Jenis Barang</th>
                                    <!-- <th>Harga Barang</th> -->
                                    <th>Satuan</th>
                                    <th>Masuk</th>
                                    <th>Keluar</th>
                                    <th>Sisa</th>
                                    <th>Keterangan</th>

                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <?php
                                    $no = 1;
                                    if (mysqli_num_rows($query)) {
                                        while ($row = mysqli_fetch_assoc($query)):

                                            ?>
                                            <td> <?= $no; ?> </td>

                                            <td> <?= $row['kode_brg']; ?> </td>
                                            <td style="text-align: left;"> <?= $row['nama_brg']; ?> </td>
                                            <td style="text-align: left;"> <?= $row['jenis_brg']; ?> </td>
                                            <!-- <td> <?= number_format($row['hargabarang']); ?> </td> -->
                                            <td> <?= $row['satuan']; ?> </td>

                                            <td> <?= $row['stok']; ?> </td>
                                            <td> <?= $row['keluar']; ?> </td>
                                            <td> <?= $row['sisa']; ?> </td>
                                            <td> <?= $row['keterangan']; ?> </td>


                                            <td>
                                                <a href="?p=material-m1&aksi=edit&id=<?= $row['kode_brg']; ?>"><span
                                                        data-placement='top' data-toggle='tooltip' title='Update'><button
                                                            class="btn btn-info">Update</button></span></a>

                                                <a href="?p=material-m1&aksi=hapus&id=<?= $row['kode_brg']; ?>"><span
                                                        data-placement='top' data-toggle='tooltip' title='Hapus'><button
                                                            class="btn btn-danger"
                                                            onclick="return confirm('Yakin ingin menghapus ?')">Hapus</button></span></a>
                                            </td>
                                        </tr>
                                        <?php $no++; endwhile;
                                    } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<script>
    document.getElementById('jenis_select').addEventListener('change', function () {
        var selectedValue = this.value;
        var link = document.querySelector('.btn.btn-success').getAttribute('href');
        var newLink = link.split('?')[0] + '?idjenis=' + selectedValue;
        document.querySelector('.btn.btn-success').setAttribute('href', newLink);
    });
</script>
<script>
    $(function () {
        $("#material").DataTable({
            "language": {
                "url": "http://cdn.datatables.net/plug-ins/1.10.9/i18n/Indonesian.json",
                "sEmptyTable": "Tidak ada data di database"
            }
        });
    });
</script>