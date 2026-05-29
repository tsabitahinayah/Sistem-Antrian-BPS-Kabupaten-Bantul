# Aplikasi Antrian Berbasis Web
Aplikasi Antrian merupakan sistem manajemen yang digunakan untuk mengelola antrian pengunjung pada suatu perusahaan atau instansi. Aplikasi antrian dapat digunakan sebagai sarana untuk mencapai kinerja efektif dan efisien bagi perusahaan atau instansi dalam melayani pengunjung.

Aplikasi Antrian ini dibangun menggunakan bahasa pemrograman PHP Versi 8 dan database MySQL/MariaDB. Untuk berkomunikasi dengan database menggunakan MySQLi Extension dengan antarmuka Procedural. Desain tampilan aplikasi ini menggunakan framework CSS Bootstrap 5.

# Fitur Apilkasi
Aplikasi Antrian ini terdiri dari 2 interface, yaitu Nomor Antrian, dan Panggilan Antrian.

- Nomor Antrian

Halaman Nomor Antrian digunakan pengunjung untuk mengambil nomor antrian. Fitur ini bisa Kamu kembangkan lagi dengan menambahkan fungsi cetak nomor antrian secara langsung ke printer, atau memberikan nomor antrian secara online.

- Panggilan Antrian

Halaman Panggilan Antrian digunakan petugas loket untuk memanggil antrian pengunjung. Halaman ini menampilkan informasi jumlah antrian, nomor antrian yang sedang dipanggil, nomor antrian selanjutnya yang akan dipanggil, sisa antrian yang belum dipanggil. Petugas loket dapat menekan tombol panggilan antrian pada layar untuk memanggil antrian dengan menggunakan suara yang bisa dihubungkan dengan alat pengeras suara. Untuk suara panggilan antrian pada aplikasi ini menggunakan library ResponsiveVoice.JS.

## Laragon (Windows) — Cepat Mulai

Jika Anda menggunakan Laragon (direkomendasikan di Windows), ikuti langkah singkat ini untuk menjalankan aplikasi:

- Install Laragon dari https://laragon.org dan jalankan aplikasinya.
- Letakkan proyek di folder Laragon `www`, misal: `C:\laragon\www\aplikasi-antrian-berbasis-web`, atau gunakan menu Laragon -> Quick app / Add Virtual Host untuk membuat virtual host otomatis.
- Import database file `database/db_antrian.sql` menggunakan phpMyAdmin (Laragon menu) atau HeidiSQL.

	Contoh import via MySQL CLI (opsional):

	```bash
	mysql -u root -p < database/db_antrian.sql
	```

- Sesuaikan pengaturan database pada `config/database.php` jika perlu. Nilai default Laragon biasanya:

	- host: `127.0.0.1`
	- user: `root`
	- password: `` (kosong)
	- port: `3306`
	- database: (nama database yang Anda impor)

- Mulai Laragon (Start All). Jika Anda membuat virtual host, akses situs di `http://aplikasi-antrian-berbasis-web.test`; jika tidak, gunakan `http://localhost:PORT` atau buka melalui menu Laragon -> www.

- Xdebug dan Composer sudah tersedia di Laragon; aktifkan Xdebug lewat menu Laragon jika ingin melakukan debugging langkah demi langkah.

Catatan: Laragon memudahkan virtual host dan manajemen PHP/MySQL di Windows sehingga ini adalah alternatif yang baik dibanding XAMPP/WAMP.
