<?php
include_once '../service/pengajuanservice.php';
include "../fungsi/fungsi.php";


$pengajuanService = new PengajuanService();


$datas = $pengajuanService::getPengajuanDashboard();

?>




<!-- Main content -->
<section class="content">
	<!-- Small boxes (Stat box) -->
	<div class="row">
		<div class="col-sm-12">
			<div class="box box-primary">
				<div class="box-header with-border">
					<h3 class="text-center">Data Pengajuan Barang</h3>
				</div>
				<div class="box-body">
					<a href="index.php?p=formpengajuan" style="margin:10px 15px;" class="btn btn-success"><i
							class='fa fa-plus'> Form pengajuan Barang</i></a>
					<div class="table-responsive">
						<table class="table text-center">
							<thead>
								<tr>
									<th>No</th>
									<th>Tanggal Permintaan</th>
									<th>Jumlah Permintaan</th>
									<th>Aksi</th>
								</tr>
							</thead>
							<tbody>
								<tr>
									<?php
									$no = 1;
									

									foreach ($datas as $row) {
										?>
										<td><?= $no; ?></td>
										<td><?= tanggal_indo($row['tanggal']); ?></td>
										<td><?= $row['jumlah']; ?></td>
										<td>
											<a href="?p=detail_pengajuan&tgl=<?= $row['tanggal']; ?>"
												data-placement='top' data-toggle='tooltip' title='Detail Permintaan'>
												<button class="btn btn-info">Detail Permintaan</button>
											</a>
										</td>
									</tr>
									<?php
									$no++;
									}
									if (empty($datas)) {
										echo "<tr><td colspan='4'>Tidak ada Data.</td></tr>";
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