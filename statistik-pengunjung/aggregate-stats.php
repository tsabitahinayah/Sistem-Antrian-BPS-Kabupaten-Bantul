<?php
date_default_timezone_set('Asia/Jakarta');

// Proteksi: Jika diakses lewat browser (bukan CLI), langsung kunci/tolak aksesnya
//if (php_sapi_name() !== 'cli') {
    //http_response_code(403);
    //echo json_encode(['success' => false, 'message' => 'Akses ditolak. Script ini hanya boleh dijalankan oleh sistem server.']);
    //exit;
//}

/**
 * Daily Statistics Aggregation Script
 * 
 * This script aggregates daily visitor counts from queue tables and stores them
 * in tbl_statistik_harian for historical tracking.
 * 
 * Can be run manually or scheduled via cron job.
 * Example cron: 0 23 * * * /usr/bin/php /path/to/aggregate-stats.php
 */

// =========================================================================
// FITUR TAMBAHAN: PENGATURAN LOGGING
// =========================================================================
$logFile = __DIR__ . '/cron.log';

function writeLog($message, $type = 'INFO') {
    global $logFile;
    $timestamp = date('Y-m-d H:i:s');
    $formattedMessage = "[$timestamp] [$type] $message" . PHP_EOL;
    file_put_contents($logFile, $formattedMessage, FILE_APPEND);
}

writeLog("==========================================");
writeLog("Mulai eksekusi script aggregate-stats.php");

require_once __DIR__ . '/../config/database.php';

// =========================================================================
// SOLUSI: Jembatan agar script mengenali variabel koneksi dari database.php
// =========================================================================
$koneksi = $mysqli;

// =========================================================================
// MODIFIKASI: DETEKSI TANGGAL (Mendukung CLI Windows Task Scheduler & Browser)
// =========================================================================
if (isset($argv[1])) {
    // Jika dijalankan lewat Task Scheduler / CLI dengan parameter tanggal
    $targetDate = $argv[1];
    writeLog("Tanggal didapatkan dari argumen CLI: $targetDate");
} else {
    // Mengambil data hari ini (hari yang sama saat script dieksekusi)
    $targetDate = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d');
    writeLog("Tanggal didapatkan dari " . (isset($_GET['date']) ? "GET Browser" : "Default Harian (-1 day)") . ": $targetDate");
}

// Validate date format
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $targetDate)) {
    writeLog("Validasi gagal! Format tanggal salah atau tidak sesuai (harus YYYY-MM-DD): $targetDate", "ERROR");
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid date format. Use YYYY-MM-DD']);
    exit;
}

try {
    writeLog("Menghubungkan ke database dan mulai menghitung data...");

    // Count PST visitors for the target date
    $querPST = "SELECT COUNT(*) as pst_count FROM tbl_antrian_pst WHERE tanggal = ?";
    $stmt = $koneksi->prepare($querPST);
    $stmt->bind_param("s", $targetDate);
    $stmt->execute();
    $resultPST = $stmt->get_result();
    $rowPST = $resultPST->fetch_assoc();
    $pstCount = $rowPST['pst_count'];
    $stmt->close();
    
    writeLog("Berhasil menghitung PST. Total: $pstCount");

    // Count PPID visitors for the target date
    $querPPID = "SELECT COUNT(*) as ppid_count FROM tbl_antrian_ppid WHERE tanggal = ?";
    $stmt = $koneksi->prepare($querPPID);
    $stmt->bind_param("s", $targetDate);
    $stmt->execute();
    $resultPPID = $stmt->get_result();
    $rowPPID = $resultPPID->fetch_assoc();
    $ppidCount = $rowPPID['ppid_count'];
    $stmt->close();
    
    writeLog("Berhasil menghitung PPID. Total: $ppidCount");

    // Insert or update statistics in tbl_statistik_harian
    $insertQuery = "INSERT INTO tbl_statistik_harian (tanggal, pst_count, ppid_count) 
                    VALUES (?, ?, ?) 
                    ON DUPLICATE KEY UPDATE 
                    pst_count = ?, ppid_count = ?, updated_at = CURRENT_TIMESTAMP";
    
    $stmt = $koneksi->prepare($insertQuery);
    $stmt->bind_param("siiii", $targetDate, $pstCount, $ppidCount, $pstCount, $ppidCount);
    
    if ($stmt->execute()) {
        $response = [
            'success' => true,
            'message' => 'Statistics aggregated successfully',
            'date' => $targetDate,
            'pst_count' => $pstCount,
            'ppid_count' => $ppidCount
        ];
        writeLog("Sukses memperbarui tbl_statistik_harian untuk tanggal $targetDate.", "SUCCESS");
    } else {
        throw new Exception('Database insert failed: ' . $stmt->error);
    }
    
    $stmt->close();
    
    // Return JSON response
    header('Content-Type: application/json');
    echo json_encode($response);

} catch (Throwable $e) {
    writeLog("Terjadi Error pada sistem: " . $e->getMessage(), "ERROR");
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Error: ' . $e->getMessage()
    ]);
}

$koneksi->close();
writeLog("Eksekusi script selesai.");
writeLog("==========================================");
?>