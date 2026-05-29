<!doctype html>
<html lang="en" class="h-100">

<head>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Aplikasi Antrian Berbasis Web">

  <!-- Title -->
  <title>Aplikasi Antrian Berbasis Web</title>

  <!-- Favicon icon -->
  <link rel="shortcut icon" href="../assets/img/iconbps.png" type="image/x-icon">

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-+0n0xVW2eSR5OomGNYDnhzAbDsOXxcvSN1TPprVMTNDbiYZCxYbOOl7+AMvyTG2x" crossorigin="anonymous">

  <!-- Bootstrap Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css">

  <!-- Font -->
  <link href="https://fonts.googleapis.com/css?family=Raleway:100,200,300,400,500,600,700,800,900&amp;display=swap" rel="stylesheet">

  <!-- Custom Style -->
  <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body class="d-flex flex-column h-100">
  <main class="flex-shrink-0">
    <div class="container pt-5">
      <div class="row justify-content-lg-center">
        <div class="col-lg-5 mb-4">
          <div class="px-4 py-3 mb-4 bg-white rounded-2 shadow-sm">
            <!-- judul halaman -->
            <div class="d-flex align-items-center me-md-auto">
              <i class="bi-people-fill text-success me-3 fs-3"></i>
              <h1 class="h5 pt-2">Nomor Antrian</h1>
            </div>
          </div>

          <div class="card border-0 shadow-sm">
            <div class="card-body text-center d-grid p-5">
              <div class="border border-success rounded-2 py-2 mb-5">
                <h3 class="pt-4">ANTRIAN</h3>
                <!-- menampilkan informasi jumlah antrian -->
                <h1 id="antrian" class="display-1 fw-bold text-success text-center lh-1 pb-2"></h1>
              </div>
              <!-- button pengambilan nomor antrian -->
              <a id="insert" href="javascript:void(0)" class="btn btn-success btn-block rounded-pill fs-5 px-5 py-4 mb-2">
                <i class="bi-person-plus fs-4 me-2"></i> Ambil Nomor
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </main>

  <!-- Footer -->
  <footer class="footer mt-auto py-4">
    <div class="container">
  <div class="footer-panel rounded-3 overflow-hidden">
        <div class="row g-0">
          <div class="col-12">
            <div class="footer-inner">
              <div class="footer-brand">
                <div class="footer-logo">
                  <img src="../assets/img/iconbps.png" alt="Logo BPS Bantul" class="img-fluid">
                </div>
                <div class="footer-brand-text">
                  <p class="footer-name">BPS Kabupaten Bantul</p>
                  <p class="footer-title">Sistem Antrian Publik</p>
                </div>
              </div>
              <div class="footer-actions">
                <a href="https://bantulkab.bps.go.id/id" class="btn btn-footer-action" title="Website BPS Kabupaten Bantul" target="_blank" rel="noopener noreferrer">
                  <i class="bi-globe"></i>
                </a>
                <a href="https://www.instagram.com/bpsbantul/" class="btn btn-footer-action" title="Instagram BPS Kabupaten Bantul" target="_blank" rel="noopener noreferrer">
                  <i class="bi-instagram"></i>
                </a>
                <a href="https://wa.me/6282170003402" class="btn btn-footer-action" title="WhatsApp BPS Kabupaten Bantul" target="_blank" rel="noopener noreferrer">
                  <i class="bi-whatsapp"></i>
                </a>
              </div>
            </div>
          </div>
        </div>
        <!-- Copyright Notice -->
        <div class="footer-copyright">
          <p>&copy; Tsabitah Inayah - Teknologi Informasi UGM</p>
        </div>
      </div>
    </div>
  </footer>

  <!-- jQuery Core -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
  <!-- Popper and Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.1/dist/js/bootstrap.min.js" integrity="sha384-Atwg2Pkwv9vp0ygtn1JAojH0nYbwNJLPhwyoVbhoPwBhjQPR5VtM2+xf0Uwh9KtT" crossorigin="anonymous"></script>

  <script type="text/javascript">
    $(document).ready(function() {
      // ambil service dari URL parameter
      const urlParams = new URLSearchParams(window.location.search);
      const service = urlParams.get('service') || 'pst';

      // tampilkan jumlah antrian berdasarkan service
      $('#antrian').load('get_antrian.php?service=' + service);

      // proses insert data
      $('#insert').on('click', function() {
        $.ajax({
          type: 'POST',                     // mengirim data dengan method POST
          url: 'insert.php?service=' + service,  // url file proses insert data dengan service parameter
          success: function(result) {       // ketika proses insert data selesai
            // jika berhasil
            if (result === 'Sukses') {
              // tampilkan jumlah antrian
              $('#antrian').load('get_antrian.php?service=' + service).fadeIn('slow');
            }
          },
        });
      });
    });
  </script>
</body>

</html>
