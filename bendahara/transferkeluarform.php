<?php
include_once "../service/transferservice.php";

$transferService = new TransferService();

if (isset($_POST['submit'])) {
    $transferService->postTransferKeluar($_POST['kode_brg'], $_POST['tanggal'], $_POST['satker'],   $_POST['alamat'], $_POST['kontak'], $_POST['bast'],  $_POST['qty'],   $_POST['bukti']);
}


?>
<section class="content">

    <div class=" row">
        <div class="col-sm-12 col-xs-12 JustifyCenter">
            <div class="  box box-primary">




                <div class="  JustifyCenter text-center margin-bottom">
                    <h3 class="">
                        Form Transfer Keluar
                    </h3>
                </div>
                <form class=" form-horizontal box box-body JustifyCenter" method="post" action="" enctype="multipart/form-data">


                    <div class="form-group">
                        <label class=" col-sm-offset-1 col-sm-3 control-label" for="tanggal">Pilih Barang</label>
                        <div class="col-sm-4">
                            <select class=" form-control" name="kode_brg" aria-label="Default select example" required >
                                <option value="" >Select Item</option>
                                <?php foreach ($transferService::getDefaultBarangOption() as $item) { ?>
                                    <option value="<?php echo $item['kode_brg']; ?>"><?php echo $item['nama_brg']; ?></option>
                                <?php } ?> 


                            </select>
                        </div>

                    </div>
                    <div class="form-group  ">
                        <label class=" col-sm-offset-1 col-sm-3 control-label" for="qty">Kuantitas</label>
                        <div class="col-sm-4">
                            <input type="number" class="form-control" id="qty" name="qty" placeholder="Masukan nama" required >
                        </div>
                    </div>

                    <div class="form-group">
                        <label class=" col-sm-offset-1 col-sm-3 control-label" for="tanggal">Tanggal Transfer Keluar</label>
                        <div class="col-sm-4">
                            <input type="date" class="form-control" id="tanggal" name="tanggal" placeholder="Masukkan tanggal" required >
                        </div>

                    </div>
                    <div class="form-group  ">
                        <label class=" col-sm-offset-1 col-sm-3 control-label" for="satker">Satker Penerima</label>
                        <div class="col-sm-4">
                            <input type="text" class="form-control" id="satker" name="satker" placeholder="Masukan nama" required >
                        </div>
                    </div>

                    <div class="form-group">
                        <label class=" col-sm-offset-1 col-sm-3 control-label" for="alamat">Alamat Penerima</label>
                        <div class="col-sm-4">
                            <textarea name="alamat" class=" form-control" id="alamat" required ></textarea>
                        </div>

                    </div>
                    <div class="form-group">
                        <label class=" col-sm-offset-1 col-sm-3 control-label" for="kontak">Contact Person</label>
                        <div class="col-sm-4">
                            <input type="text" class="form-control" id="kontak" name="kontak" placeholder="Masukan Nama Contact" required >
                        </div>

                    </div>

                    <div class="form-group">
                        <label class=" col-sm-offset-1 col-sm-3 control-label" for="bast">Upload BAST</label>
                        <div class="col-sm-4">
                            <input type="file" class="form-control" id="bast" name="bast" required >
                            <p id="errorMsg" style="color: red;"></p>
                        </div>

                    </div>
                    <div class="form-group">
                        <label class=" col-sm-offset-1 col-sm-3 control-label" for="bukti">Upload Bukti</label>
                        <div class="col-sm-4">
                            <input type="file" class="form-control" id="bukti" name="bukti" required >
                            <p id="errorMsgbon" style="color: red;"></p>
                        </div>

                    </div>
                    <div class="form-group ">
                        <input type="submit" class="btn  btn-success  col-sm-offset-5 col-xs-offset-1 " name="submit" value="submit">
                        &nbsp;
                        <input type="reset" class="btn btn-danger" value="Reset">
                    </div>



                </form>

            </div>
        </div>
    </div>

    
    <script>
  const fileInput = document.getElementById('bast');
  const errorMsg = document.getElementById('errorMsg');

  fileInput.addEventListener('change', function() {
    const file = this.files[0];
    if (file) {
      if (file.size > 1048576) { // 1 MB in bytes
        errorMsg.textContent = 'Ukuran file terlalu besar. Silakan pilih file yang lebih kecil dari 1 MB.';
        this.value = ''; // Reset the input
      } else {
        errorMsg.textContent = '';
      }
    }
  });

  const bonInput = document.getElementById('bukti');
  const errorMsgbon = document.getElementById('errorMsgbon');

  bonInput.addEventListener('change', function() {
    const file = this.files[0];
    if (file) {
      if (file.size > 1048576) { // 1 MB in bytes
        errorMsgbon.textContent = 'Ukuran file terlalu besar. Silakan pilih file yang lebih kecil dari 1 MB.';
        this.value = ''; // Reset the input
      } else {
        errorMsg.textContent = '';
      }
    }
  });
</script>

</section>