<!doctype html>
<html lang="en" class="h-100">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Display Antrian - Aplikasi Antrian">
  <meta name="author" content="Indra Styawantoro">

  <title>Display Antrian</title>
  <link rel="shortcut icon" href="../assets/img/iconbps.png" type="image/x-icon">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-+0n0xVW2eSR5OomGNYDnhzAbDsOXxcvSN1TPprVMTNDbiYZCxYbOOl7+AMvyTG2x" crossorigin="anonymous">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css">
  <link rel="stylesheet" href="../assets/css/style.css">
  <style>
    .display-stack {
      display: flex;
      flex-direction: column;
      gap: 1rem;
    }

    .display-stack-header {
      text-align: center;
      padding: 1rem 1.25rem;
      background: linear-gradient(135deg, #00aa9d 0%, #008b7e 100%);
      color: white;
      border-radius: 0.75rem;
      margin-bottom: 0.5rem;
    }

    .display-stack-header.ppid {
      background: linear-gradient(135deg, #0dcaf0 0%, #0ba5d1 100%);
    }

    .display-stack-header h2 {
      margin: 0;
      font-size: 1.35rem;
      font-weight: 700;
      letter-spacing: 0.02em;
    }

    .display-stack-header p {
      margin: 0.35rem 0 0 0;
      font-size: 0.95rem;
      opacity: 0.9;
      line-height: 1.4;
    }

    .display-antrian-card .card-body {
      display: flex;
      flex-direction: column;
      justify-content: center;
      gap: 0.75rem;
      padding: 1.75rem 1.5rem;
      min-height: 220px;
    }

    .display-antrian-label {
      margin-bottom: 0;
      font-size: 0.92rem;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.08em;
    }

    .display-antrian-value {
      margin: 0;
      font-size: 3rem;
      font-weight: 800;
      line-height: 1;
    }

    .feature-icon-3 {
      width: 4rem;
      height: 4rem;
      font-size: 1.5rem;
      margin-bottom: 0.6rem;
    }

    .display-antrian-body {
      background: linear-gradient(135deg, #f6f8fd 0%, #e9ecf3 100%);
    }

    .display-container {
      max-width: 100%;
    }

    @media (max-width: 992px) {
      .display-antrian-card .card-body {
        min-height: 200px;
      }
      .display-antrian-value {
        font-size: 2.75rem;
      }
    }

    @media (max-width: 768px) {
      .display-stack-header h2 {
        font-size: 1.2rem;
      }

      .display-stack-header p {
        font-size: 0.88rem;
      }

      .display-antrian-card .card-body {
        padding: 1.4rem 1.25rem;
        min-height: 180px;
      }

      .display-antrian-label {
        font-size: 0.82rem;
      }

      .display-antrian-value {
        font-size: 2.2rem;
      }

      .feature-icon-3 {
        width: 3.5rem;
        height: 3.5rem;
        font-size: 1.3rem;
      }
    }
  </style>
</head>

<body class="d-flex flex-column h-100 display-antrian-body">
  <main class="flex-shrink-0">
    <div class="container-fluid py-5 display-container">
      <div class="text-center mb-5">
        <div class="d-inline-flex align-items-center justify-content-center display-antrian-header-icon mb-3">
          <i class="bi-tv-fill"></i>
        </div>
        <h1 class="display-5 fw-bold">Display Antrian</h1>
        <p class="lead mb-0 text-secondary">Tampilan monitor untuk menampilkan status antrian saat ini.</p>
      </div>

      <div class="d-flex flex-column flex-md-row px-4 py-3 mb-4 bg-white rounded-2 shadow-sm align-items-center justify-content-between">
        <div class="d-flex align-items-center">
          <i class="bi-tv-fill text-success fs-3 me-3"></i>
          <div>
            <h2 class="h6 mb-1">Display Antrian</h2>
            <p class="mb-0 small text-secondary">Layar Monitor</p>
          </div>
        </div>
        <nav style="--bs-breadcrumb-divider: '>' ;" aria-label="breadcrumb">
          <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="../index.php"><i class="bi-house-fill text-success"></i></a></li>
            <li class="breadcrumb-item" aria-current="page">Dashboard</li>
            <li class="breadcrumb-item active" aria-current="page">Display Antrian</li>
          </ol>
        </nav>
      </div>

      <div class="row g-4 justify-content-center">
        <!-- Layanan PST Stack -->
        <div class="col-12 col-lg-6">
          <div class="display-stack">
            <div class="display-stack-header">
              <h2><i class="bi-briefcase me-2"></i> Layanan PST</h2>
              <p>Pengumpulan Statistik Terpadu</p>
            </div>

            <div class="row g-3">
              <div class="col-12 col-sm-6 col-lg-4">
                <div class="card display-antrian-card border-0 shadow-sm h-100">
                  <div class="card-body p-4 text-center">
                    <div class="feature-icon-3 bg-success mb-3 mx-auto">
                      <i class="bi-person-check"></i>
                    </div>
                    <p class="display-antrian-label text-success">Antrian Sekarang</p>
                    <p id="display-current-pst" class="display-antrian-value text-success">-</p>
                  </div>
                </div>
              </div>

              <div class="col-12 col-sm-6 col-lg-4">
                <div class="card display-antrian-card border-0 shadow-sm h-100">
                  <div class="card-body p-4 text-center">
                    <div class="feature-icon-3 bg-info mb-3 mx-auto">
                      <i class="bi-person-plus"></i>
                    </div>
                    <p class="display-antrian-label text-info">Antrian Selanjutnya</p>
                    <p id="display-next-pst" class="display-antrian-value text-info">-</p>
                  </div>
                </div>
              </div>

              <div class="col-12 col-sm-6 col-lg-4">
                <div class="card display-antrian-card border-0 shadow-sm h-100">
                  <div class="card-body p-4 text-center">
                    <div class="feature-icon-3 bg-danger mb-3 mx-auto">
                      <i class="bi-person"></i>
                    </div>
                    <p class="display-antrian-label text-danger">Sisa Antrian</p>
                    <p id="display-remaining-pst" class="display-antrian-value text-danger">-</p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Layanan PPID Stack -->
        <div class="col-12 col-lg-6">
          <div class="display-stack">
            <div class="display-stack-header ppid">
              <h2><i class="bi-file-earmark-text me-2"></i> Layanan PPID</h2>
              <p>Pejabat Pengelola Informasi dan Dokumentasi</p>
            </div>

            <div class="row g-3">
              <div class="col-12 col-sm-6 col-lg-4">
                <div class="card display-antrian-card border-0 shadow-sm h-100">
                  <div class="card-body p-4 text-center">
                    <div class="feature-icon-3 bg-success mb-3 mx-auto">
                      <i class="bi-person-check"></i>
                    </div>
                    <p class="display-antrian-label text-success">Antrian Sekarang</p>
                    <p id="display-current-ppid" class="display-antrian-value text-success">-</p>
                  </div>
                </div>
              </div>

              <div class="col-12 col-sm-6 col-lg-4">
                <div class="card display-antrian-card border-0 shadow-sm h-100">
                  <div class="card-body p-4 text-center">
                    <div class="feature-icon-3 bg-info mb-3 mx-auto">
                      <i class="bi-person-plus"></i>
                    </div>
                    <p class="display-antrian-label text-info">Antrian Selanjutnya</p>
                    <p id="display-next-ppid" class="display-antrian-value text-info">-</p>
                  </div>
                </div>
              </div>

              <div class="col-12 col-sm-6 col-lg-4">
                <div class="card display-antrian-card border-0 shadow-sm h-100">
                  <div class="card-body p-4 text-center">
                    <div class="feature-icon-3 bg-danger mb-3 mx-auto">
                      <i class="bi-person"></i>
                    </div>
                    <p class="display-antrian-label text-danger">Sisa Antrian</p>
                    <p id="display-remaining-ppid" class="display-antrian-value text-danger">-</p>
                  </div>
                </div>
              </div>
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

  <script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
  <script>
    function refreshDisplayAntrian() {
      // Refresh PST data
      $('#display-current-pst').load('../panggilan-antrian/get_antrian_sekarang.php?service=pst');
      $('#display-next-pst').load('../panggilan-antrian/get_antrian_selanjutnya.php?service=pst');
      $('#display-remaining-pst').load('../panggilan-antrian/get_sisa_antrian.php?service=pst');

      // Refresh PPID data
      $('#display-current-ppid').load('../panggilan-antrian/get_antrian_sekarang.php?service=ppid');
      $('#display-next-ppid').load('../panggilan-antrian/get_antrian_selanjutnya.php?service=ppid');
      $('#display-remaining-ppid').load('../panggilan-antrian/get_sisa_antrian.php?service=ppid');
    }

    $(document).ready(function() {
      refreshDisplayAntrian();
      setInterval(refreshDisplayAntrian, 2000);
    });
  </script>
</body>

</html>

