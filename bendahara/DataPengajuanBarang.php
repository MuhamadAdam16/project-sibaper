
<?php  
include "../fungsi/koneksi.php";
include "../fungsi/fungsi.php";

if (isset($_GET['aksi']) && isset($_GET['tgl'])) {
        //die($id = $_GET['id']);
  $tgl = $_GET['tgl'];
  echo $tgl;


}
if(isset($_GET['aksi']) && isset($_GET['unit'])) {
  $aksi = $_GET['aksi'];
  $unit = $_GET['unit'];
  if ($aksi == 'hapus') {
    $query2 = mysqli_query($koneksi, "DELETE FROM permintaan WHERE unit='$unit' ");
    if ($query2) {
      header("location:?p=datapengeluaran&tgl=".$tgl);
    } else {
      echo 'gagal';
    }
  }
}


$query = mysqli_query($koneksi, "SELECT 
                    tgl_pengajuan as tanggal, 
                    u.username,
                    pd.id_user,
                    COUNT(tgl_pengajuan) AS total
                    FROM pengajuan_detail pd
                    JOIN `user` u ON u.id_user = pd.id_user
                    Where lower(status) = lower('Disetujui')
                    GROUP BY tgl_pengajuan, u.username
                    ORDER BY tgl_pengajuan DESC;"); 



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
        <div class="table-responsive">
          <table class="table table-bordered table-hover text-center" id="datapesanan">
            <thead  > 
              <tr>
                <th>No</th> 
                <th>Tanggal Permintaan</th>
                <th>Nama</th>
                <th>total</th>
                <th>Detail</th>   
              </tr>
            </thead>
            <tbody>
              <tr>
                <?php 
                $no =1 ;
                if (mysqli_num_rows($query)) {
                  while($row=mysqli_fetch_assoc($query)):

                   ?>
                   <td> <?= $no; ?> </td>       
                   <td> <?= tanggal_indo($row['tanggal']); ?> </td>                                         
                   <td> <?= $row['username']; ?> </td> 
                   <td> <?= $row['total'];?> </td>

                   <td>
                    <a href="?p=detaildatapengajuan&tgl=<?= $row['tanggal'] ?>&id=<?= $row['id_user'] ?>"><span data-placement='top' data-toggle='tooltip' title='Detail Permintaan'><button    class="btn btn-info">Detail Barang</button></span></a>     

                  </td> 
                  <!-- <td>                                            

                    <a  href="?p=datapengeluaran&aksi=hapus&unit=<?= $row['unit'];?>&tgl=<?= $row['tgl_permintaan']; ?>"><span data-placement='top' data-toggle='tooltip' title='Hapus'><button   class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus ?')">Hapus</button></span></a>            

                  </td>                    -->
                </tr>
                <?php $no++; endwhile; }else {echo "<tr><td colspan=9>Belum ada permintaan disetujui</td></tr>" . mysqli_error($koneksi);} ?>
              </tbody>
            </table>
          </div>                  
        </div>
      </div>
    </div>
  </div>



</section>