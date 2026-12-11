<?php
session_start();
date_default_timezone_set('Asia/Baghdad');
if (!isset($_SESSION['username']) || $_SESSION['username'] !== 'admin') {
    header("Location: user_database.php");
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

    $query = "SELECT * FROM rent_system WHERE deleted = 0";
    $result = $conn->query($query);

    if ($result->num_rows > 0) {
        header('Content-Type: text/csv; charset=utf-8');
        $todayDate = date('Y-m-d');
        $filename = "گشت کرێچیەکان($todayDate).csv";
        header("Content-Disposition: attachment; filename=\"$filename\"");
        
        $output = fopen('php://output', 'w');
        fwrite($output, "\xEF\xBB\xBF");
        fputcsv($output, ["ID"
        ,"لق"
        ,"بەروار"
        ,"کات"
        ,"ناوی کارمەند"
        ,"کۆدی کرێچی"
        ,"ناوی خاوەن موڵک"
        ,"ژ. مۆبایلی خاوەن موڵک"
        ,"ناوی کرێچی"
        ,"ژ. مۆبایلی کرێچی"
        ,"پڕۆژە_گەڕەک"
        ,"جۆری موڵک"
        ,"ڕووبەری موڵک"
        ,"جۆری دراو"
        ,"کرێی یەک مانگ"
        ,"کرێی پێشەکی"
        ,"حاڵەتی موڵک"
        ,"شێوازی کرێ دان"
        ,"بەرواری دەستپێکی کرێ"
        ,"بەرواری کۆتایی کرێ"
        ,"ڕۆژی ماوە بۆ کرێ دان (لەم بەروارەی کە ئەم ئەکسڵە دروست کراوە)"
        ,"ژ. مۆبایلی کارمەند"]);

        while ($row = $result->fetch_assoc()) {
            $id = $row['id'];
            $branch = $row['branch'];
            $date = $row['date'];
            $time = $row['time'];
            $username_kurdish = $row['username_kurdish'];
            $tenant_code = $row['tenant_code'];
            $landlord_name = $row['landlord_name'];
            $landlord_phone_number = $row['landlord_phone_number'];
            $tenant_name = $row['tenant_name'];
            $tenant_phone_number = $row['tenant_phone_number'];
            $location = $row['location'];
            $type = $row['type'];
            $area = $row['area'];
            $currency = $row['currency'];
            $price = $row['price'];
            $paid = $row['paid'];
            $condition = $row['condition'];
            $pay_frequency = $row['pay_frequency'];
            $start_date = $row['start_date'];
            $end_date = $row['end_date'];
            $days_remaining = $row['days_remaining'];
            $contractor_phone_number = $row['contractor_phone_number'];
            
            if ($pay_frequency === '1') {
                    $pay_frequency = '١ مانگ جارێک';
                } elseif ($pay_frequency === '2') {
                    $pay_frequency = '٢ مانگ جارێک';
                } elseif ($pay_frequency === '3') {
                    $pay_frequency = '٣ مانگ جارێک';
                } elseif ($pay_frequency === '4') {
                    $pay_frequency = '٤ مانگ جارێک';
                } elseif ($pay_frequency === '6') {
                    $pay_frequency = '٦ مانگ جارێک';
                } elseif ($pay_frequency === '12') {
                    $pay_frequency = ' ١ ساڵ جارێک';
                } else {
                    $pay_frequency = '٢ ساڵ جارێک';
                }

                if ($currency === 'usd') {
                    $currency = 'دۆلار';
                } else {
                    $currency = 'دینار';
                }
            
            fputcsv($output, [$id, $branch, $date, $time, $username_kurdish, $tenant_code, $landlord_name, $landlord_phone_number, $tenant_name, $tenant_phone_number, $location, $type, $area, $currency, $price, $paid, $condition, $pay_frequency, $start_date, $end_date, $days_remaining, $contractor_phone_number]);
        }

        fclose($output);
    }

    $conn->close();
}
?>
