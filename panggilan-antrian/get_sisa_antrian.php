<?php
// pengecekan ajax request untuk mencegah direct access file, agar file tidak bisa diakses secara langsung dari browser
// jika ada ajax request
if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && ($_SERVER['HTTP_X_REQUESTED_WITH'] == 'XMLHttpRequest')) {
  // panggil file "database.php" untuk koneksi ke database
  require_once "../config/database.php";

  // ambil service dari parameter GET, default "pst"
  $service = isset($_GET['service']) ? $_GET['service'] : 'pst';
  
  // validasi service
  if ($service !== 'pst' && $service !== 'ppid') {
    $service = 'pst';
  }

  // tentukan nama tabel berdasarkan service
  if ($service === 'pst') {
    $table_name = 'tbl_antrian_pst';
  } else {
    $table_name = 'tbl_antrian_ppid';
  }

  // ambil tanggal sekarang
  $tanggal = gmdate("Y-m-d", time() + 60 * 60 * 7);

  // sql statement untuk menampilkan jumlah data dari tabel berdasarkan "tanggal" dan "status = 0"
  $query = mysqli_query($mysqli, "SELECT count(id) as jumlah FROM $table_name 
                                  WHERE tanggal='$tanggal' AND status='0'")
                                  or die('Ada kesalahan pada query tampil data : ' . mysqli_error($mysqli));
  // ambil data hasil query
  $data = mysqli_fetch_assoc($query);
  // buat variabel untuk menampilkan data
  $sisa_antrian = $data['jumlah'];

  // tampilkan data
  echo number_format($sisa_antrian, 0, '', '.');
}
