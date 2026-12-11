<?php
session_start();
date_default_timezone_set('Asia/Baghdad');
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $branch = $_SESSION['branch'];

    require_once('special/database_connection.php');
    $conn = mysqli_connect($config['db']['host'], $config['db']['username'], $config['db']['password'], $config['db']['database']);
    mysqli_set_charset($conn, "utf8");

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $query = "SELECT * FROM sell_contract WHERE branch = '$branch' AND deleted = 0 OR deleted is NULL";
    $result = $conn->query($query);

    if ($result->num_rows > 0) {
        header('Content-Type: text/csv; charset=utf8');
        $todayDate = date('Y-m-d');
        $filename = "گشت گرێبەستی فرۆشتن_($todayDate).csv";
        header("Content-Disposition: attachment; filename=\"$filename\"");
        
        $output = fopen('php://output', 'w');
        fwrite($output, "\xEF\xBB\xBF");
        fputcsv($output, ["ژمارەی گرێبەست", "لق", "بەروار", "کات", "ناوی کارمەند", "ناوی فرۆشیار", "ناوی کڕیار", "شوێنی موڵک", "جۆری موڵک", "ژمارەی موڵک", "ڕووبەری موڵک", "نرخی موڵک (دۆلار)", "بڕی پێشەکی (دۆلار)", "غەڕامەی پاشگەزبوونەوە (دۆلار)", "غەڕامەی دواکەوتن (دۆلار)", "بەرواری ڕادەست کردن", "ناوی پارێزەر", "تێبینی", "ژ. مۆبایلی کارمەند"]);

        while ($row = $result->fetch_assoc()) {
            $contract_number = $row['contract_number'];
            $branch = $row['branch'];
            $date = $row['date'];
            $time = $row['time'];
            $username_kurdish = $row['username_kurdish'];
            $seller_name = $row['seller_name'];
            $buyer_name = $row['buyer_name'];
            $location = $row['location'];
            $type = $row['type'];
            $realestate_number = $row['realestate_number'];
            $area = $row['area'];
            $price = $row['price'];
            $paid = $row['paid'];
            $cancelation_fine = $row['cancelation_fine'];
            $late_payment_fine = $row['late_payment_fine'];
            $providing_date = $row['providing_date'];
            $lawyer_name = $row['lawyer_name'];
            $note = $row['note'];
            $contractor_phone_number = $row['contractor_phone_number'];
            
            fputcsv($output, [$contract_number, $branch, $date, $time, $username_kurdish, $seller_name, $buyer_name, $location, $type, $realestate_number, $area, $price, $paid, $cancelation_fine, $late_payment_fine, $providing_date, $lawyer_name, $note, $contractor_phone_number]);
        }

        fclose($output);
    }

    $conn->close();
}
?>
