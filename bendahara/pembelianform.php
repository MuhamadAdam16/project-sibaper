<?php
include_once '../service/pembelianservice.php';

$pembelianservice = new PembelianService();

if (isset($_POST['submit'])) {
    $pembelianservice->PostPembelian(
        $_POST['kode_brg'],
        $_POST['tanggal'],
        $_POST['penjual'],
        $_POST['penerima'],
        $_POST['toko'],
        $_POST['bon'],
        $_POST['qty'],
        $_POST['bukti']
    );
}
?>
<section class="content">

    <div class=" row">
        <div class="col-sm-12 col-xs-12 JustifyCenter">
            <div class="  box box-primary">




                <div class="  JustifyCenter text-center margin-bottom">
                    <h3 class="">
                        Form Pembelian
                    </h3>
                </div>
                <form class=" form-horizontal box box-body JustifyCenter" method="post" action=""
                    enctype="multipart/form-data">

                    <div class="form-group">
                        <label class="col-sm-offset-1 col-sm-3 control-label" for="tanggal">Pilih Barang</label>
                        <div class="col-sm-4">
                            <select class="form-control" name="kode_brg" id="kode_brg"
                                aria-label="Default select example" required>
                                <option value="">Select Item</option>
                                <?php foreach ($pembelianservice::getDefaultBarangOption() as $item) { ?>
                                    <option value="<?php echo $item[
                                        'kode_brg'
                                    ]; ?>" data-satuan="<?php echo $item[
                                         'satuan'
                                     ]; ?>"><?php echo $item['nama_brg']; ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-offset-1 col-sm-3 control-label" for="satuan"> Satuan</label>
                        <div class="col-sm-4">
                            <input type="text" class="form-control" id="satuan" name="satuan" required disabled value=""
                                required>
                        </div>
                    </div>


                    <div class="form-group  ">
                        <label class=" col-sm-offset-1 col-sm-3 control-label" for="qty">Kuantitas</label>
                        <div class="col-sm-4">
                            <input type="number" class="form-control" id="qty" name="qty" required
                                placeholder="Masukan nama">
                        </div>
                    </div>

                    <div class="form-group">
                        <label class=" col-sm-offset-1 col-sm-3 control-label" for="tanggal">Tanggal Transfer
                            Masuk</label>
                        <div class="col-sm-4">
                            <input type="date" class="form-control" id="tanggal" required name="tanggal"
                                placeholder="Masukkan tanggal">
                        </div>

                    </div>
                    <div iv class="form-group  ">
                        <label class=" col-sm-offset-1 col-sm-3 control-label" for="toko">Nama Toko</label>
                        <div class="col-sm-4">
                            <input type="text" class="form-control" id="toko" required name="toko"
                                placeholder="Masukan nama Toko">
                        </div>
                    </div>
                    <div iv class="form-group  ">
                        <label class=" col-sm-offset-1 col-sm-3 control-label" for="penjual">Nama penjual</label>
                        <div class="col-sm-4">
                            <input type="text" class="form-control" required id="penjual" name="penjual"
                                placeholder="Masukan nama Toko">
                        </div>
                    </div>
                    <div iv class="form-group  ">
                        <label class=" col-sm-offset-1 col-sm-3 control-label" for="penerima">Nama penerima</label>
                        <div class="col-sm-4">
                            <input type="text" class="form-control" required id="penerima" name="penerima"
                                placeholder="Masukan nama Toko">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class=" col-sm-offset-1 col-sm-3 control-label" for="bon">Upload bon</label>
                        <div class="col-sm-4">
                            <input type="file" class="form-control" required id="bon" name="bon">
                        </div>

                    </div>
                    <div class="form-group">
                        <label class=" col-sm-offset-1 col-sm-3 control-label" for="bukti">Upload Bukti</label>
                        <div class="col-sm-4">
                            <input type="file" required class="form-control" id="bukti" name="bukti">
                        </div>

                    </div>
                    <div class="form-group ">
                        <input type="submit" class="btn  btn-success  col-sm-offset-5 col-xs-offset-1 " name="submit"
                            value="submit">
                        &nbsp;
                        <input type="reset" class="btn btn-danger" value="Reset">
                    </div>



                </form>

            </div>
        </div>
    </div>

    <script>
        document.getElementById('kode_brg').addEventListener('change', function () {
            var selectedOption = this.options[this.selectedIndex];
            var satuanInput = document.getElementById('satuan');
            satuanInput.value = selectedOption.dataset.satuan;
        });
    </script>

</section>