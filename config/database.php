<?php
// deklarasi parameter koneksi database
$host     = "127.0.0.1";              // server database (Laragon default: 127.0.0.1)
$username = "root";                   // username database, default “root”
$password = "";                       // password database, default kosong
$port = "3306";                      // port database, default “3306”
$database = "db_antrian";             // memilih database yang akan digunakan

// buat koneksi database
$mysqli = mysqli_connect($host, $username, $password, $database, $port);

// cek koneksi
// jika koneksi gagal 
if (!$mysqli) {
  // tampilkan pesan gagal koneksi
  die('Koneksi Database Gagal : ' . mysqli_connect_error());
}
