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

    $query = "SELECT * FROM rent_contract WHERE branch = '$branch' AND deleted = 0 OR deleted is NULL";
    $result = $conn->query($query);

    if ($result->num_rows > 0) {
        header('Content-Type: text/csv; charset=utf-8');
        $todayDate = date('Y-m-d');
        $filename = "گشت گرێبەستی کرێ($todayDate).csv";
        header("Content-Disposition: attachment; filename=\"$filename\"");
        
        $output = fopen('php://output', 'w');
        fwrite($output, "\xEF\xBB\xBF");
        fputcsv($output, ["ژمارەی گرێبەست", "لق", "بەروار", "کات", "ناوی کارمەند", "ناوی خاوەن موڵک", "ناوی کرێچی", "پڕۆژە_گەڕەک", "جۆری موڵک", "ژمارەی موڵک", "ڕووبەری موڵک", "مەبەستی بەکارهێنانی موڵک", "حاڵەتی موڵک", "ماوەی بەکرێ دان", "کرێی مانگانە (دۆلار)", "کرێی پێشەکی (دۆلار)", "تامینات (دۆلار)", "غەرامەی دواکەوتنی کرێ (دۆلار)", "کرێی مانگانە (دینار)", "کرێی پێشەکی (دینار)","تامینات (دینار)","غەرامەی دواکەوتنی کرێ (دینار)","شێوازی کرێ دان","بەرواری دەستپێکی کرێ","بەرواری کۆتایی کرێ","تێبینی","ژ. مۆبایلی کارمەند"]);

        while ($row = $result->fetch_assoc()) {
            $contract_number = $row['contract_number'];
            $branch = $row['branch'];
            $date = $row['date'];
            $time = $row['time'];
            $username_kurdish = $row['username_kurdish'];
            $landlord_name = $row['landlord_name'];
            $tenant_name = $row['tenant_name'];
            $location = $row['location'];
            $type = $row['type'];
            $realestate_number = $row['realestate_number'];
            $area = $row['area'];
            $realestate_use = $row['realestate_use'];
            $condition = $row['condition'];
            $duration = $row['duration'];
            $price_usd = $row['price_usd'];
            $paid_usd = $row['paid_usd'];
            $security_deposit_usd = $row['security_deposit_usd'];
            $late_payment_fine_usd = $row['late_payment_fine_usd'];
            $price_iqd = $row['price_iqd'];
            $paid_iqd = $row['paid_iqd'];
            $security_deposit_iqd = $row['security_deposit_iqd'];
            $late_payment_fine_iqd = $row['late_payment_fine_iqd'];
            $pay_frequency = $row['pay_frequency'];
            $start_date = $row['start_date'];
            $end_date = $row['end_date'];
            $note = $row['note'];
            $contractor_phone_number = $row['contractor_phone_number'];
            
            fputcsv($output, [$contract_number, $branch, $date, $time, $username_kurdish, $landlord_name, $tenant_name, $location, $type, $realestate_number, $area, $realestate_use, $condition, $duration, $price_usd, $paid_usd, $security_deposit_usd, $late_payment_fine_usd, $price_iqd, $paid_iqd, $security_deposit_iqd, $late_payment_fine_iqd, $pay_frequency, $start_date, $end_date, $note, $contractor_phone_number]);
        }

        fclose($output);
    }

    $conn->close();
}
?>
