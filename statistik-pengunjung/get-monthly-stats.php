<?php
/**
 * API Endpoint: Get Monthly Statistics
 * 
 * Returns visitor statistics grouped by weeks for a given month and year.
 * 
 * Parameters:
 *   - bulan (required): Month number (1-12)
 *   - tahun (required): Year (e.g., 2024)
 */

require_once __DIR__ . '/../config/database.php';

$koneksi = $mysqli;

header('Content-Type: application/json');

try {
    // Get parameters
    $bulan = isset($_GET['bulan']) ? intval($_GET['bulan']) : null;
    $tahun = isset($_GET['tahun']) ? intval($_GET['tahun']) : null;
    
    if (!$bulan || !$tahun || $bulan < 1 || $bulan > 12) {
        throw new Exception('Invalid month or year parameters');
    }
    
    // Get the first and last day of the month
    $firstDay = date('Y-m-01', mktime(0, 0, 0, $bulan, 1, $tahun));
    $lastDay = date('Y-m-t', mktime(0, 0, 0, $bulan, 1, $tahun));
    
    // Query statistics for the month
    $query = "SELECT tanggal, pst_count, ppid_count 
              FROM tbl_statistik_harian 
              WHERE tanggal BETWEEN ? AND ? 
              ORDER BY tanggal ASC";
    
    $stmt = $koneksi->prepare($query);
    $stmt->bind_param("ss", $firstDay, $lastDay);
    $stmt->execute();
    $result = $stmt->get_result();
    
    // Group data by weeks
    $weekData = [
        'week1' => ['pst' => 0, 'ppid' => 0, 'days' => []],
        'week2' => ['pst' => 0, 'ppid' => 0, 'days' => []],
        'week3' => ['pst' => 0, 'ppid' => 0, 'days' => []],
        'week4' => ['pst' => 0, 'ppid' => 0, 'days' => []],
        'week5' => ['pst' => 0, 'ppid' => 0, 'days' => []]
    ];
    
    while ($row = $result->fetch_assoc()) {
        $date = new DateTime($row['tanggal']);
        $day = $date->format('d');
        $weekNum = ceil($day / 7);
        $weekKey = 'week' . $weekNum;
        
        $weekData[$weekKey]['pst'] += intval($row['pst_count']);
        $weekData[$weekKey]['ppid'] += intval($row['ppid_count']);
        $weekData[$weekKey]['days'][] = [
            'date' => $row['tanggal'],
            'pst' => intval($row['pst_count']),
            'ppid' => intval($row['ppid_count'])
        ];
    }
    
    $stmt->close();
    
    // Prepare response with 4 weeks only (as shown in UI)
    $monthName = [
        'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ][$bulan - 1];
    
    $response = [
        'success' => true,
        'bulan' => $monthName,
        'tahun' => $tahun,
        'data' => [
            'week1' => $weekData['week1']['pst'],
            'week2' => $weekData['week2']['pst'],
            'week3' => $weekData['week3']['pst'],
            'week4' => $weekData['week4']['pst'],
            'week5' => $weekData['week5']['pst']
        ],
        'data_ppid' => [
            'week1' => $weekData['week1']['ppid'],
            'week2' => $weekData['week2']['ppid'],
            'week3' => $weekData['week3']['ppid'],
            'week4' => $weekData['week4']['ppid'],
            'week5' => $weekData['week5']['ppid']
        ],
        'totalPST' => array_sum(array_map(fn($w) => $w['pst'], $weekData)),
        'totalPPID' => array_sum(array_map(fn($w) => $w['ppid'], $weekData))
    ];
    
    echo json_encode($response);
    
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => 'Error: ' . $e->getMessage()
    ]);
}

$koneksi->close();
?>
