<!-- Aplikasi Antrian Berbasis Web 
**********************************************
* Developer   : Indra Styawantoro
* Company     : Indra Studio
* Release     : Juni 2021
* Update      : -
* Website     : www.indrasatya.com
* E-mail      : indra.setyawantoro@gmail.com
* WhatsApp    : +62-821-8686-9898
-->

<!doctype html>
<html lang="en" class="h-100">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Statistik Pengunjung - Aplikasi Antrian">
  <meta name="author" content="Indra Styawantoro">

  <title>Statistik Pengunjung</title>
  <link rel="shortcut icon" href="../assets/img/iconbps.png" type="image/x-icon">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-+0n0xVW2eSR5OomGNYDnhzAbDsOXxcvSN1TPprVMTNDbiYZCxYbOOl7+AMvyTG2x" crossorigin="anonymous">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css">
  <link rel="stylesheet" href="../assets/css/style.css">
  <style>
    .statistik-body {
      background: linear-gradient(135deg, #f6f8fd 0%, #e9ecf3 100%);
    }

    .chart-card {
      border-radius: 1rem;
      min-height: 520px;
    }

    .chart-header {
      padding: 1.5rem 1.75rem;
      background: white;
      border-top-left-radius: 1rem;
      border-top-right-radius: 1rem;
    }

    .chart-header h1 {
      margin-bottom: 0.25rem;
      font-size: 1.8rem;
    }

    .chart-header p {
      margin-bottom: 0;
      color: #6c757d;
    }

    .month-filter .btn {
      min-width: 110px;
    }

    .chart-legend {
      margin-top: 1rem;
      text-align: center;
    }

    .chart-legend span {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      margin-right: 1.5rem;
      font-weight: 600;
      color: #495057;
    }

    .chart-legend .legend-color {
      width: 16px;
      height: 16px;
      display: inline-block;
      border-radius: 0.35rem;
      margin-right: 0.5rem;
    }

    @media (max-width: 768px) {
      .chart-card {
        min-height: auto;
      }
      .month-filter .btn {
        min-width: auto;
        width: 100%;
      }
    }
  </style>
</head>

<body class="d-flex flex-column h-100 statistik-body">
  <main class="flex-shrink-0">
    <div class="container-fluid py-5">
      <div class="text-center mb-4">
        <div class="d-inline-flex align-items-center justify-content-center display-antrian-header-icon mb-3">
          <i class="bi-bar-chart-line"></i>
        </div>
        <h1 class="display-5 fw-bold">Statistik Pengunjung</h1>
        <p class="lead mb-0 text-secondary">Lihat jumlah pengunjung setiap minggu untuk Layanan PST dan PPID.</p>
      </div>

      <div class="d-flex flex-column flex-md-row px-4 py-3 mb-4 bg-white rounded-2 shadow-sm align-items-center justify-content-between">
        <div class="d-flex align-items-center">
          <i class="bi-bar-chart-line text-success fs-3 me-3"></i>
          <div>
            <h2 class="h6 mb-1">Statistik Pengunjung</h2>
            <p class="mb-0 small text-secondary">Tampilan grafis jumlah pengunjung setiap minggu.</p>
          </div>
        </div>
        <nav style="--bs-breadcrumb-divider: '>' ;" aria-label="breadcrumb">
          <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="../index.php"><i class="bi-house-fill text-success"></i></a></li>
            <li class="breadcrumb-item" aria-current="page">Dashboard</li>
            <li class="breadcrumb-item active" aria-current="page">Statistik Pengunjung</li>
          </ol>
        </nav>
      </div>

      <div class="row justify-content-center">
        <div class="col-12 col-xl-10">
          <div class="card chart-card shadow-sm border-0">
            <div class="chart-header">
              <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between gap-3">
                <div>
                  <h1 class="h4 fw-bold">Laporan Pengunjung</h1>
                </div>
                <div class="month-filter d-flex align-items-center" role="group" aria-label="Filter Bulan">
                  <label for="monthSelect" class="me-2 mb-0 text-secondary">Pilih Bulan</label>
                  <select id="monthSelect" class="form-select form-select-sm w-auto">
                    <option value="Januari">Januari</option>
                    <option value="Februari">Februari</option>
                    <option value="Maret">Maret</option>
                    <option value="April">April</option>
                    <option value="Mei">Mei</option>
                    <option value="Juni">Juni</option>
                    <option value="Juli">Juli</option>
                    <option value="Agustus">Agustus</option>
                    <option value="September">September</option>
                    <option value="Oktober">Oktober</option>
                    <option value="November">November</option>
                    <option value="Desember">Desember</option>
                  </select>
                </div>
              </div>
            </div>
            <div class="card-body p-4">
              <div class="chart-container" style="position: relative; height:420px;">
                <canvas id="visitorChart"></canvas>
              </div>
              <div class="chart-legend mt-4">
                <span><span class="legend-color" style="background:#00aa9d"></span> Layanan PST</span>
                <span><span class="legend-color" style="background:#0dcaf0"></span> Layanan PPID</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </main>

  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2.2.0"></script>
  <script>
    // Month mapping for database queries
    const monthMap = {
      "Januari": 1,
      "Februari": 2,
      "Maret": 3,
      "April": 4,
      "Mei": 5,
      "Juni": 6,
      "Juli": 7,
      "Agustus": 8,
      "September": 9,
      "Oktober": 10,
      "November": 11,
      "Desember": 12
    };

    let monthData = {};
    let currentYear = new Date().getFullYear();
    let currentMonthName = Object.keys(monthMap)[new Date().getMonth()];
    let selectedMonth = currentMonthName;
    let visitorChart = null;

    // Function to fetch monthly statistics from database
    async function fetchMonthlyStats(monthName, bulan) {
      try {
        const response = await fetch(`get-monthly-stats.php?bulan=${bulan}&tahun=${currentYear}`);
        const data = await response.json();
        
        if (data.success) {
          monthData[monthName] = {
            pst: [data.data.week1, data.data.week2, data.data.week3, data.data.week4, data.data.week5],
            ppid: [data.data_ppid.week1, data.data_ppid.week2, data.data_ppid.week3, data.data_ppid.week4, data.data_ppid.week5],
            total_pst: data.totalPST,
            total_ppid: data.totalPPID
          };
        } else {
          // Fallback to empty data if API fails
          monthData[monthName] = {
            pst: [0, 0, 0, 0, 0],
            ppid: [0, 0, 0, 0, 0],
            total_pst: 0,
            total_ppid: 0
          };
        }
      } catch (error) {
        console.error('Error fetching statistics:', error);
        // Fallback to empty data
        monthData[monthName] = {
          pst: [0, 0, 0, 0],
          ppid: [0, 0, 0, 0],
          total_pst: 0,
          total_ppid: 0
        };
      }
    }

    // Initialize chart with default month (Januari)
    async function initChart() {
      // Load all months data
      const months = Object.keys(monthMap);
      await Promise.all(months.map(month => 
        fetchMonthlyStats(month, monthMap[month])
      ));

      const ctx = document.getElementById('visitorChart').getContext('2d');
      Chart.register(ChartDataLabels);

      visitorChart = new Chart(ctx, {
        type: 'bar',
        data: {
          labels: ['Minggu 1', 'Minggu 2', 'Minggu 3', 'Minggu 4', 'Minggu 5'],
          datasets: [
            {
              label: 'Layanan PST',
              data: monthData[selectedMonth].pst,
              backgroundColor: '#00aa9d',
              borderRadius: 12,
              barThickness: 30
            },
            {
              label: 'Layanan PPID',
              data: monthData[selectedMonth].ppid,
              backgroundColor: '#0dcaf0',
              borderRadius: 12,
              barThickness: 30
            }
          ]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          scales: {
            x: {
              stacked: false,
              grid: { display: false },
              ticks: { color: '#495057', font: { size: 12, weight: '600' } }
            },
            y: {
              beginAtZero: true,
              max: 100,
              grid: { color: 'rgba(0,0,0,0.05)' },
              ticks: { color: '#495057', stepSize: 5 }
            }
          },
          plugins: {
            legend: { display: false },
            tooltip: {
              backgroundColor: 'rgba(33, 37, 41, 0.95)',
              titleFont: { weight: '700' },
              bodyFont: { size: 12 }
            },
            datalabels: {
              anchor: 'end',
              align: 'end',
              color: '#ffffff',
              font: { weight: '700', size: 12 },
              formatter: value => value,
              offset: 6,
              clamp: true
            }
          }
        }
      });

      const monthSelect = document.getElementById('monthSelect');
      monthSelect.value = selectedMonth;

      monthSelect.addEventListener('change', event => {
        const selectedMonthName = event.currentTarget.value;
        const monthValues = monthData[selectedMonthName];

        visitorChart.data.datasets[0].data = monthValues.pst;
        visitorChart.data.datasets[1].data = monthValues.ppid;
        visitorChart.update();
      });
    }

    // Initialize chart when page loads
    document.addEventListener('DOMContentLoaded', initChart);
  </script>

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
</body>

</html>