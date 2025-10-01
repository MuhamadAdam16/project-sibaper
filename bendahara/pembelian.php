<?php
include_once '../service/pembelianservice.php';

$pembelianservice = new PembelianService();

$data = $pembelianservice::getPembelianDashboard();

?>




<!-- Main content -->
<section class="content">
	<!-- Small boxes (Stat box) -->
	<div class="row">
		<div class="col-sm-12">
			<div class="box box-primary">
				<div class="box-header with-border">
					<h3 class="text-center">Pembelian</h3>
				</div>
				<div class="box-body">
					<div class="row">
						<div class="col-md-2">
							<a href="index.php?p=pembelianform" class=" btn btn-primary"><i class="fa fa-plus"></i> Tambah Pembelian</a>
						</div>
						<br><br>
					</div>
					<div class="table-responsive">
						<table class="table text-center" id="table">
							<thead>
								<tr>
									<th>No</th>
									<th>Tanggal Pembelian</th>
									<th>Nama Toko</th>
									<th>Nama Barang</th>
									<th>Satuan</th>
									<th>Kuantitas</th>
									<th>Bon</th>
									<th>Bukti</th>

								</tr>
							</thead>
							<tbody>
								<tr>
									<?php
									$no = 0;
									foreach ($data as $item) { ?>
										<td> <?= $no ?> </td>
										<td> <?= $item['tanggal'] ?> </td>
										<td> <?= $item['nama_toko'] ?> </td>
										<td> <?= $item['nama_brg'] ?> </td>
										<td> <?= $item['satuan'] ?> </td>
										<td> <?= $item['kuantitas'] ?> </td>

										<td>
											<a href="<?= $item['bukti'] ?>"><span data-placement='top' class=" JustifyCenter center" data-toggle='tooltip' ><button
														class="btn btn-info">  <span>Download</span> </button></span></a>
										</td>
										<td>
											<a href="<?= $item['bon'] ?>"><span data-placement='top' class=" JustifyCenter center" data-toggle='tooltip' ><button
														class="btn btn-info">  <span>Download</span> </button></span></a>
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

<script>
	$(function () {
		$("#table").DataTable({
			"language": {
				"url": "http://cdn.datatables.net/plug-ins/1.10.9/i18n/Indonesian.json",
				"sEmptyTable": "Tidak ada data di database"
			}
		});
	});
</script>