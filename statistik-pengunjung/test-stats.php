<?php
/**
 * Statistics Testing and Backfill Utility
 * 
 * Usage:
 *   - Test current system: http://site.com/statistik-pengunjung/test-stats.php
 *   - Backfill from date: http://site.com/statistik-pengunjung/test-stats.php?backfill=2024-01-01&enddate=2024-05-23
 *   - Reset data: http://site.com/statistik-pengunjung/test-stats.php?reset=1 (WARNING: Deletes all statistics!)
 */

require_once '../config/database.php';

$action = isset($_GET['action']) ? $_GET['action'] : 'status';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Statistik Test Utility</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { padding: 20px; background: #f8f9fa; }
        .card { margin-bottom: 20px; }
        .status-ok { color: #198754; }
        .status-error { color: #dc3545; }
        .status-warning { color: #ffc107; }
        pre { background: #f4f4f4; padding: 10px; border-radius: 4px; overflow-x: auto; }
        .result-section { margin-top: 20px; }
    </style>
</head>
<body>
    <div class="container">
        <h1 class="mb-4">📊 Statistics System Test Utility</h1>

        <div class="card">
            <div class="card-header">
                <h5>Quick Actions</h5>
            </div>
            <div class="card-body">
                <a href="?action=status" class="btn btn-primary">System Status</a>
                <a href="?action=aggregate" class="btn btn-success">Run Aggregation (Today)</a>
                <a href="?action=view" class="btn btn-info">View Stored Data</a>
                <a href="?action=backfill" class="btn btn-warning">Backfill Historical</a>
                <a href="?action=reset" class="btn btn-danger">⚠️ Reset All Data</a>
            </div>
        </div>

        <div class="card result-section">
            <div class="card-header">
                <h5>Results</h5>
            </div>
            <div class="card-body">
<?php

try {
    if ($action === 'status') {
        displaySystemStatus($koneksi);
    } elseif ($action === 'aggregate') {
        runAggregation($koneksi, date('Y-m-d'));
    } elseif ($action === 'view') {
        viewStoredData($koneksi);
    } elseif ($action === 'backfill') {
        backfillData($koneksi);
    } elseif ($action === 'reset') {
        if (isset($_GET['confirm']) && $_GET['confirm'] === '1') {
            resetAllData($koneksi);
        } else {
            echo '<div class="alert alert-danger">';
            echo '<strong>⚠️ WARNING: This will delete all statistics!</strong><br>';
            echo 'Are you sure? <a href="?action=reset&confirm=1" class="btn btn-danger btn-sm">Yes, Delete All</a>';
            echo '</div>';
        }
    } else {
        echo '<div class="alert alert-info">Select an action from above</div>';
    }
} catch (Exception $e) {
    echo '<div class="alert alert-danger">';
    echo '<strong>Error:</strong> ' . htmlspecialchars($e->getMessage());
    echo '</div>';
}

function displaySystemStatus($koneksi) {
    echo '<h5>🔍 System Status</h5>';
    
    // Check tbl_statistik_harian exists
    $result = $koneksi->query("SHOW TABLES LIKE 'tbl_statistik_harian'");
    $tableExists = $result->num_rows > 0;
    
    echo '<p>';
    echo $tableExists ? '<span class="status-ok">✓</span> Table exists: tbl_statistik_harian' : '<span class="status-error">✗</span> Table missing!';
    echo '</p>';
    
    // Count records
    if ($tableExists) {
        $countResult = $koneksi->query("SELECT COUNT(*) as cnt FROM tbl_statistik_harian");
        $row = $countResult->fetch_assoc();
        $count = $row['cnt'];
        
        $pstResult = $koneksi->query("SELECT COUNT(*) as cnt FROM tbl_antrian_pst");
        $pstRow = $pstResult->fetch_assoc();
        $pstTotal = $pstRow['cnt'];
        
        $ppidResult = $koneksi->query("SELECT COUNT(*) as cnt FROM tbl_antrian_ppid");
        $ppidRow = $ppidResult->fetch_assoc();
        $ppidTotal = $ppidRow['cnt'];
        
        echo '<p><strong>Records:</strong></p>';
        echo '<ul>';
        echo '<li>tbl_statistik_harian: <strong>' . $count . '</strong> records</li>';
        echo '<li>tbl_antrian_pst: <strong>' . $pstTotal . '</strong> queue entries</li>';
        echo '<li>tbl_antrian_ppid: <strong>' . $ppidTotal . '</strong> queue entries</li>';
        echo '</ul>';
        
        // Show latest entry
        $latestResult = $koneksi->query("SELECT * FROM tbl_statistik_harian ORDER BY tanggal DESC LIMIT 1");
        if ($latestResult->num_rows > 0) {
            $latest = $latestResult->fetch_assoc();
            echo '<p><strong>Latest Entry:</strong></p>';
            echo '<ul>';
            echo '<li>Date: ' . $latest['tanggal'] . '</li>';
            echo '<li>PST Count: ' . $latest['pst_count'] . '</li>';
            echo '<li>PPID Count: ' . $latest['ppid_count'] . '</li>';
            echo '</ul>';
        }
    }
    
    // Test API
    echo '<h6 class="mt-4">API Test</h6>';
    $testMonth = date('n'); // Current month
    $testYear = date('Y');
    echo '<p>Testing get-monthly-stats.php for current month...</p>';
    echo '<pre id="apiTest">Loading...</pre>';
    echo '<script>
        fetch("get-monthly-stats.php?bulan=' . $testMonth . '&tahun=' . $testYear . '")
            .then(r => r.json())
            .then(d => {
                document.getElementById("apiTest").textContent = JSON.stringify(d, null, 2);
            })
            .catch(e => {
                document.getElementById("apiTest").textContent = "Error: " + e.message;
            });
    </script>';
}

function runAggregation($koneksi, $date) {
    echo '<h5>📝 Running Aggregation for ' . $date . '</h5>';
    
    // Count PST
    $pstResult = $koneksi->query("SELECT COUNT(*) as cnt FROM tbl_antrian_pst WHERE tanggal = '$date'");
    $pstRow = $pstResult->fetch_assoc();
    $pstCount = $pstRow['cnt'];
    
    // Count PPID
    $ppidResult = $koneksi->query("SELECT COUNT(*) as cnt FROM tbl_antrian_ppid WHERE tanggal = '$date'");
    $ppidRow = $ppidResult->fetch_assoc();
    $ppidCount = $ppidRow['cnt'];
    
    echo '<p>Found: PST=' . $pstCount . ', PPID=' . $ppidCount . '</p>';
    
    // Insert/Update
    $sql = "INSERT INTO tbl_statistik_harian (tanggal, pst_count, ppid_count) 
            VALUES ('$date', $pstCount, $ppidCount)
            ON DUPLICATE KEY UPDATE 
            pst_count = $pstCount, ppid_count = $ppidCount, updated_at = CURRENT_TIMESTAMP";
    
    if ($koneksi->query($sql)) {
        echo '<div class="alert alert-success">✓ Aggregation successful!</div>';
    } else {
        throw new Exception($koneksi->error);
    }
}

function viewStoredData($koneksi) {
    echo '<h5>📋 Stored Statistics</h5>';
    
    $result = $koneksi->query("SELECT * FROM tbl_statistik_harian ORDER BY tanggal DESC LIMIT 30");
    
    if ($result->num_rows === 0) {
        echo '<div class="alert alert-warning">No data found. Run aggregation first.</div>';
        return;
    }
    
    echo '<table class="table table-sm table-striped">';
    echo '<thead><tr><th>Date</th><th>PST</th><th>PPID</th><th>Created</th></tr></thead><tbody>';
    
    while ($row = $result->fetch_assoc()) {
        echo '<tr>';
        echo '<td>' . $row['tanggal'] . '</td>';
        echo '<td><strong>' . $row['pst_count'] . '</strong></td>';
        echo '<td><strong>' . $row['ppid_count'] . '</strong></td>';
        echo '<td><small>' . substr($row['created_at'], 0, 10) . '</small></td>';
        echo '</tr>';
    }
    
    echo '</tbody></table>';
}

function backfillData($koneksi) {
    echo '<h5>⏮️ Backfill Historical Data</h5>';
    
    if (!isset($_GET['startdate'])) {
        echo '<form method="get" class="mb-3">';
        echo '<input type="hidden" name="action" value="backfill">';
        echo '<div class="row">';
        echo '<div class="col-md-4">';
        echo '<label>Start Date (YYYY-MM-DD):</label>';
        echo '<input type="date" name="startdate" class="form-control" required>';
        echo '</div>';
        echo '<div class="col-md-4">';
        echo '<label>End Date (YYYY-MM-DD):</label>';
        echo '<input type="date" name="enddate" class="form-control" value="' . date('Y-m-d') . '" required>';
        echo '</div>';
        echo '<div class="col-md-4">';
        echo '<label>&nbsp;</label>';
        echo '<button type="submit" class="btn btn-warning w-100">Backfill</button>';
        echo '</div>';
        echo '</div>';
        echo '</form>';
        return;
    }
    
    $startDate = $_GET['startdate'];
    $endDate = $_GET['enddate'];
    
    $start = new DateTime($startDate);
    $end = new DateTime($endDate);
    $interval = new DateInterval('P1D');
    $period = new DatePeriod($start, $interval, $end->modify('+1 day'));
    
    $count = 0;
    echo '<p>Processing dates from ' . $startDate . ' to ' . $endDate . '...</p>';
    echo '<pre>';
    
    foreach ($period as $date) {
        $dateStr = $date->format('Y-m-d');
        
        $pstResult = $koneksi->query("SELECT COUNT(*) as cnt FROM tbl_antrian_pst WHERE tanggal = '$dateStr'");
        $pstRow = $pstResult->fetch_assoc();
        $pstCount = $pstRow['cnt'];
        
        $ppidResult = $koneksi->query("SELECT COUNT(*) as cnt FROM tbl_antrian_ppid WHERE tanggal = '$dateStr'");
        $ppidRow = $ppidResult->fetch_assoc();
        $ppidCount = $ppidRow['cnt'];
        
        $sql = "INSERT INTO tbl_statistik_harian (tanggal, pst_count, ppid_count) 
                VALUES ('$dateStr', $pstCount, $ppidCount)
                ON DUPLICATE KEY UPDATE 
                pst_count = $pstCount, ppid_count = $ppidCount";
        
        if ($koneksi->query($sql)) {
            echo "✓ $dateStr: PST=$pstCount, PPID=$ppidCount\n";
            $count++;
        } else {
            echo "✗ $dateStr: " . $koneksi->error . "\n";
        }
    }
    
    echo '</pre>';
    echo '<div class="alert alert-success">✓ Backfill complete! Processed ' . $count . ' dates.</div>';
}

function resetAllData($koneksi) {
    if ($koneksi->query("DELETE FROM tbl_statistik_harian")) {
        echo '<div class="alert alert-danger">⚠️ All statistics data deleted!</div>';
        echo '<p>To restore data, run backfill or wait for daily aggregation.</p>';
    } else {
        throw new Exception($koneksi->error);
    }
}

$koneksi->close();
?>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h5>ℹ️ Information</h5>
            </div>
            <div class="card-body">
                <p>This utility helps test and manage the visitor statistics system.</p>
                <ul>
                    <li><strong>System Status:</strong> Check database and API health</li>
                    <li><strong>Run Aggregation:</strong> Manually aggregate daily data</li>
                    <li><strong>View Data:</strong> See stored statistics</li>
                    <li><strong>Backfill:</strong> Process historical date ranges</li>
                    <li><strong>Reset:</strong> Clear all data (use with caution!)</li>
                </ul>
                <p class="text-muted"><strong>Note:</strong> For production, schedule aggregation via cron job instead of manual runs.</p>
            </div>
        </div>
    </div>
</body>
</html>
