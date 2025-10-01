<?php
include_once '../service/pengajuanservice.php';

$pengajuanService = new PengajuanService();
$error = '';



if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Baca data JSON dari input
    session_start();
    

    $data = json_decode(file_get_contents('php://input'), true);

    $pengajuanService->test($data);
    exit; // Stop further execution
}
?>

<section class="content">
    <div class="row  ">
        <div class="col-sm-12 col-xs-12">
            <div class="box box-primary">
                <div class="box-header with-border">
                    <h3 class="text-center">Form Pengajuan Barang</h3>
                </div>
                <form id="pengjuanform" action="" class="form-horizontal">
                    <div class="box-body">
                        <div class="form-group ">
                            <label for="nama_brg" class="a col-sm-3 control-label">Nama Barang</label>
                            <div class="col-sm-7">
                                <input id="nama_brg" type=" text" class="form-control" name="nama_brg" type=" text">
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="satuan" class="col-sm-3 control-label">Satuan</label>
                            <div class="col-sm-7">
                                <input id="satuan" class="form-control" name="satuan">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="  col-sm-3 control-label" for="tanggal">Pilih Jenis Barang</label>
                            <div class="col-sm-7">

                                <select id="id_jenis" required class=" form-control" name="id_jenis"
                                    aria-label="Default select example">
                                    <option value="">Select Item</option>
                                    <?php foreach ($pengajuanService::getJenisBarang() as $item) { ?>
                                        <option value="<?php echo $item[
                                            'id_jenis'
                                        ]; ?>"><?php echo $item['jenis_brg']; ?>
                                        </option>
                                    <?php } ?>


                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="hargabarang" class="col-sm-3 control-label">Harga Barang</label>
                            <div class="col-sm-7">
                                <input id="hargabarang" onkeyup="hitung();" type="text" class="form-control"
                                    name="hargabarang">
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="stok" class=" col-sm-3 control-label">Jumlah</label>
                            <div class="col-sm-7">
                                <input id="jumlah" type="number" onkeyup="hitung();" class="form-control" name="jumlah"
                                    required>
                            </div>
                            <span class="col-sm-5"> <?php echo $error; ?></span>
                        </div>

                        <div class="form-group">
                            <label for="total" class="col-sm-3 control-label">Total</label>
                            <div class="col-sm-7">
                                <input id="total" type="text" onkeyup="hitung();" class="form-control" name="total">
                            </div>
                        </div>

                        <div class="form-group">
                            <input type="button" onclick="simpanData()"
                                class="btn  btn-success  col-sm-offset-3 col-xs-offset-1 " value="Tambah">

                            &nbsp;
                            <input type="reset" class="btn btn-danger" value="Batal">
                        </div>
                    </div>
                </form>
            </div>
        </div>


        <div class="col-sm-12 col-xs-12">
            <div class="box box-info">
                <div class="box-header with-border">
                    <h3 class="text-center">Data Permintaan Hari Ini</h3>
                </div>

                <table class="table table-responsive">
                    <tr>
                        <th>No</th>
                        <th>Nama Barang</th>
                        <th>Satuan</th>
                        <th>Jenis Barang</th>
                        <th>Harga Barang</th>
                        <th>Jumlah</th>
                        <th>Total</th>
                        <th>aksi</th>
                    </tr>
                    </thead>
                    <tbody id="data_body">
                    </tbody>

                </table>
                <div class="box-body">
                    <button onclick="sendDataToPHP()" class="btn btn-success">Minta Barang</button>
                </div>
            </div>
        </div>


    </div>
</section>

<script>



    // Mengambil elemen tbody untuk menambahkan baris
    var tbody = document.getElementById('data_body');

    // Iterasi melalui array dataObjects dan tambahkan baris baru untuk setiap objek

    var inputObjects = [];
    var no = 1;


    function simpanData() {
        // Mengambil nilai dari input form
        var namaBrg = document.getElementById('nama_brg').value;
        var satuan = document.getElementById('satuan').value;
        var idJenis = document.getElementById('id_jenis').value;
        var hargaBarang = document.getElementById('hargabarang').value;
        var jumlah = document.getElementById('jumlah').value;
        var total = document.getElementById('total').value;


        // Memeriksa apakah nilai kosong
        if (namaBrg.trim() === '' || satuan.trim() === '' || idJenis.trim() === '' || hargaBarang.trim() === '' || jumlah.trim() === '' || total.trim() === '') {
            alert('Harap isi semua kolom!');
            return;
        }
        var dataObj = {
            namaBrg: namaBrg,
            satuan: satuan,
            idJenis: idJenis,
            hargaBarang: hargaBarang,
            jumlah: jumlah,
            total: total
        };
        this.inputObjects.push(dataObj);

        // Jika tidak ada nilai kosong, lanjutkan dengan tindakan berikutnya
        console.log(this.inputObjects);
        // Di sini Anda dapat melakukan apa pun dengan nilai-nilai ini, misalnya, melakukan panggilan AJAX untuk menyimpan data ke server
        document.getElementById('nama_brg').value = '';
        document.getElementById('satuan').value = '';
        document.getElementById('id_jenis').value = '';
        document.getElementById('hargabarang').value = '';
        document.getElementById('jumlah').value = '';
        document.getElementById('total').value = '';


        var row = document.createElement('tr');

        var thNo = document.createElement('th');
        thNo.textContent = this.no;
        row.appendChild(thNo);

        var thNamaBarang = document.createElement('th');
        thNamaBarang.textContent = namaBrg;
        row.appendChild(thNamaBarang);

        var thSatuan = document.createElement('th');
        thSatuan.textContent = satuan;
        row.appendChild(thSatuan);

        var thJenisBarang = document.createElement('th');
        thJenisBarang.textContent = idJenis;
        row.appendChild(thJenisBarang);

        var thHargaBarang = document.createElement('th');
        thHargaBarang.textContent = hargaBarang;
        row.appendChild(thHargaBarang);

        var thJumlah = document.createElement('th');
        thJumlah.textContent = jumlah;
        row.appendChild(thJumlah);

        var thTotal = document.createElement('th');
        thTotal.textContent = total;
        row.appendChild(thTotal);

        number = this.no;
        var customButton = document.createElement('button');
        customButton.textContent = 'Hapus';
        customButton.className = ' btn  btn-danger'; // Menambahkan kelas CSS jika diperlukan
        customButton.addEventListener('click', function () {
            var rowIndex = this.parentNode.rowIndex; // Mendapatkan indeks baris tombol yang diklik
            console.log(rowIndex);
            inputObjects.splice(rowIndex - 1 , 1); // Menghapus objek dari array
            hapusBaris(rowIndex); // Menghapus baris dari tampilan HTML
            // console.log(inputObjects);
        });

        row.appendChild(customButton);

        this.tbody.appendChild(row);

        this.no++;

    }

    function hapusBaris(rowIndex) {
        tbody.deleteRow(rowIndex - 1);
        updateNomorUrut();
    }
    function updateNomorUrut() {
    var rows = tbody.getElementsByTagName('tr');
    for (var i = 0; i < rows.length; i++) {
        rows[i].getElementsByTagName('th')[0].textContent = i + 1; // Mengatur nomor urutan berdasarkan indeks baris
    }
}

    function sendDataToPHP() {
        // Objek yang akan dikirim


        // Membuat objek XMLHttpRequest
        var xhr = new XMLHttpRequest();
        var url = "formpengajuan.php";
        xhr.open("POST", url, true);
        xhr.setRequestHeader("Content-Type", "application/json");

        // Fungsi yang akan dijalankan ketika permintaan selesai
        xhr.onload = function () {
            if (xhr.status === 200) {
                alert("Data Berhasil Disimpan!!!");
                window.location.href = "index.php?p=pengajuan";
            } else {
                alert("Data Gagal Disimpan! " + xhr.responseText);
                window.location.href = "index.php?p=pengajuan";
            }
        };

        // Kirim data ke PHP
        xhr.send(JSON.stringify(this.inputObjects));
    }




    var rupiah = document.getElementById("hargabarang");
    rupiah.addEventListener("keyup", function (e) {
        rupiah.value = currencyIdr(this.value, "Rp. ");
    });


    function currencyIdr(angka, prefix) {
        var number_string = angka.replace(/[^,\d]/g, "").toString(),
            split = number_string.split(","),
            sisa = split[0].length % 3,
            rupiah = split[0].substr(0, sisa),
            ribuan = split[0].substr(sisa).match(/\d{3}/gi);

        if (ribuan) {
            separator = sisa ? "." : "";
            rupiah += separator + ribuan.join(".");
        }

        rupiah = split[1] != undefined ? rupiah + "," + split[1] : rupiah;
        return prefix == undefined ? rupiah : (rupiah ? 'Rp' + rupiah : "");
    }
    /* Fungsi formatRupiah */

    function hitung() {

        var jumlah = Number(document.getElementById('jumlah').value);
        var getharga = document.getElementById('hargabarang').value;
        var hargab = getharga.split(".").join("").split("Rp").join("");

        var total = jumlah * hargab;
        document.getElementById('total').value = total;

    }

    var rupiah1 = document.getElementById("total");
    rupiah1.addEventListener("keyup", function (e) {
        rupiah1.value = total(this.value, "Rp. ");
    });


    function total(angka, prefix) {
        var number_string = angka.replace(/[^,\d]/g, "").toString(),
            split = number_string.split(","),
            sisa = split[0].length % 3,
            rupiah = split[0].substr(0, sisa),
            ribuan = split[0].substr(sisa).match(/\d{3}/gi);

        if (ribuan) {
            separator = sisa ? "." : "";
            rupiah += separator + ribuan.join(".");
        }

        rupiah = split[1] != undefined ? rupiah + "," + split[1] : rupiah;
        return prefix == undefined ? rupiah : (rupiah ? 'Rp' + rupiah : "");
    }



</script>