<?php
session_start();
date_default_timezone_set('Asia/Baghdad');
if (!isset($_SESSION['username'])) {
  header("Location: user_database.php");
  exit();
}

require '../vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

require_once('special/database_connection.php');
$conn = mysqli_connect($config['db']['host'], $config['db']['username'], $config['db']['password'], $config['db']['database']);
mysqli_set_charset($conn, "utf8");
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

include_once 'languages.php';
$language = isset($_SESSION['language']) ? $_SESSION['language'] : 'KU';
$translations = $languages[$language];

if(isset($_GET['from']) && $_GET['from'] === 'admin_receipt_search') {
    $branch = $_GET['branch'];
    $year = $_GET['year'];
    $month = $_GET['month'];
    $type = $_GET['type'];
    
    $query = "SELECT * FROM receipt WHERE 1=1";

    if (!empty($branch) && $branch !== 'all_branches') {
        $query .= " AND branch = '$branch'";
    }

    if (!empty($year)) {
        $query .= " AND YEAR(date) = $year";
    }
    
    if (!empty($month) && $month !== 'all_months') {
        $query .= " AND MONTH(date) = $month";
    }
    
    if (!empty($type) && $type !== 'all') {
        $query .= " AND type = '$type'";
    }
        
    $query .= " ORDER BY id DESC";

    $result = $conn->query($query);

    $spreadsheet = new Spreadsheet();
    $activeWorksheet = $spreadsheet->getActiveSheet();
    $activeWorksheet->setCellValue('A1', $translations['receipt_number']);
    $activeWorksheet->setCellValue('B1', $translations['branch_name']);
    $activeWorksheet->setCellValue('C1', $translations['date']);
    $activeWorksheet->setCellValue('D1', $translations['time']);
    $activeWorksheet->setCellValue('E1', $translations['receipt_employee']);
    $activeWorksheet->setCellValue('F1', $translations['name']);
    $activeWorksheet->setCellValue('G1', $translations['amount_usd']);
    $activeWorksheet->setCellValue('H1', $translations['amount_iqd']);
    $activeWorksheet->setCellValue('I1', $translations['usd_price']);
    $activeWorksheet->setCellValue('J1', $translations['type_vault']);
    $activeWorksheet->setCellValue('K1', $translations['receipt_case']);
    $activeWorksheet->setCellValue('L1', $translations['receipt_cause']);
    $activeWorksheet->setCellValue('M1', $translations['note']);
    $activeWorksheet->setCellValue('N1', $translations['deleted']);
    
    $rowIndex = 2;
    while ($row = $result->fetch_assoc()) {
        
        if($row['deleted'] === '1'){
            $deleted = $translations['deleted'];
        } else {
            $deleted = '';
        }
        $activeWorksheet->setCellValue('A' . $rowIndex, $row['receipt_number']);
        $activeWorksheet->setCellValue('B' . $rowIndex, $row['branch']);
        $activeWorksheet->setCellValue('C' . $rowIndex, $row['date']);
        $activeWorksheet->setCellValue('D' . $rowIndex, $row['time']);
        $activeWorksheet->setCellValue('E' . $rowIndex, $row['username_kurdish']);
        $activeWorksheet->setCellValue('F' . $rowIndex, $row['name']);
        $activeWorksheet->setCellValue('G' . $rowIndex, $row['amount_usd']);
        $activeWorksheet->setCellValue('H' . $rowIndex, $row['amount_iqd']);
        $activeWorksheet->setCellValue('I' . $rowIndex, $row['usd_rate']);
        $activeWorksheet->setCellValue('J' . $rowIndex, $row['type']);
        $activeWorksheet->setCellValue('K' . $rowIndex, $row['receipt_case']);
        $activeWorksheet->setCellValue('L' . $rowIndex, $row['cause']);
        $activeWorksheet->setCellValue('M' . $rowIndex, $row['note']);
        $activeWorksheet->setCellValue('N' . $rowIndex, $deleted);
        $rowIndex++;
    }
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment;filename="receipt_data (E.M.S).xlsx"');
    header('Cache-Control: max-age=0');
    
    $writer = PhpOffice\PhpSpreadsheet\IOFactory::createWriter($spreadsheet, 'Xlsx');
    ob_end_clean();
    $writer->save('php://output');

} elseif(isset($_GET['from']) && $_GET['from'] === 'user_receipt_search') {
    $branch = $_SESSION['branch'];
    $type = $_GET['type'];
    
    $query = "SELECT * FROM receipt WHERE 1=1";
    
    if (!empty($branch)) {
        $query .= " AND branch = '$branch'";
    }
    
    if (!empty($type) && $type !== 'all') {
        $query .= " AND type = '$type'";
    }
        
    $query .= " ORDER BY id DESC";

    $result = $conn->query($query);

    $spreadsheet = new Spreadsheet();
    $activeWorksheet = $spreadsheet->getActiveSheet();
    $activeWorksheet->setCellValue('A1', $translations['receipt_number']);
    $activeWorksheet->setCellValue('B1', $translations['branch_name']);
    $activeWorksheet->setCellValue('C1', $translations['date']);
    $activeWorksheet->setCellValue('D1', $translations['time']);
    $activeWorksheet->setCellValue('E1', $translations['receipt_employee']);
    $activeWorksheet->setCellValue('F1', $translations['name']);
    $activeWorksheet->setCellValue('G1', $translations['amount_usd']);
    $activeWorksheet->setCellValue('H1', $translations['amount_iqd']);
    $activeWorksheet->setCellValue('I1', $translations['usd_price']);
    $activeWorksheet->setCellValue('J1', $translations['type_vault']);
    $activeWorksheet->setCellValue('K1', $translations['receipt_case']);
    $activeWorksheet->setCellValue('L1', $translations['receipt_cause']);
    $activeWorksheet->setCellValue('M1', $translations['note']);
    $activeWorksheet->setCellValue('N1', $translations['deleted']);
    
    $rowIndex = 2;
    while ($row = $result->fetch_assoc()) {
        
        if($row['deleted'] === '1'){
            $deleted = $translations['deleted'];
        } else {
            $deleted = '';
        }
        $activeWorksheet->setCellValue('A' . $rowIndex, $row['receipt_number']);
        $activeWorksheet->setCellValue('B' . $rowIndex, $row['branch']);
        $activeWorksheet->setCellValue('C' . $rowIndex, $row['date']);
        $activeWorksheet->setCellValue('D' . $rowIndex, $row['time']);
        $activeWorksheet->setCellValue('E' . $rowIndex, $row['username_kurdish']);
        $activeWorksheet->setCellValue('F' . $rowIndex, $row['name']);
        $activeWorksheet->setCellValue('G' . $rowIndex, $row['amount_usd']);
        $activeWorksheet->setCellValue('H' . $rowIndex, $row['amount_iqd']);
        $activeWorksheet->setCellValue('I' . $rowIndex, $row['usd_rate']);
        $activeWorksheet->setCellValue('J' . $rowIndex, $row['type']);
        $activeWorksheet->setCellValue('K' . $rowIndex, $row['receipt_case']);
        $activeWorksheet->setCellValue('L' . $rowIndex, $row['cause']);
        $activeWorksheet->setCellValue('M' . $rowIndex, $row['note']);
        $activeWorksheet->setCellValue('N' . $rowIndex, $deleted);
        $rowIndex++;
    }
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment;filename="receipt_data (E.M.S).xlsx"');
    header('Cache-Control: max-age=0');
    
    $writer = PhpOffice\PhpSpreadsheet\IOFactory::createWriter($spreadsheet, 'Xlsx');
    ob_end_clean();
    $writer->save('php://output');

} else {
    echo "Invalid request.";
    // Handle the case where the 'from' parameter is missing or not equal to 'admin_receipt_search'
}
?>