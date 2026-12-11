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

    $query = "SELECT * FROM receipt WHERE branch = '$branch' AND deleted = 0 OR deleted is NULL";
    $result = $conn->query($query);

    if ($result->num_rows > 0) {
        header('Content-Type: text/csv; charset=utf-8');
        $todayDate = date('Y-m-d');
        $filename = "گشت پسوولەکان_($todayDate).csv";
        header("Content-Disposition: attachment; filename=\"$filename\"");
        
        $output = fopen('php://output', 'w');
        fwrite($output, "\xEF\xBB\xBF");
        fputcsv($output, ["ژمارەی پسوولە", "لق", "بەروار", "کات", "ناوی کارمەند", "ناو یان ژ.پسوولە", "کۆدی کرێچی", "بڕ (دۆلار)", "بڕ (دینار)", "نرخی دۆلاری ڕۆژ", "جۆری پسوولە", "حاڵەتی پسوولە", "لە بڕی", "تێبینی", "ژ. مۆبایلی کارمەند"]);

        while ($row = $result->fetch_assoc()) {
            $receiptnumber = $row['receipt_number'];
            $branch = $row['branch'];
            $date = $row['date'];
            $time = $row['time'];
            $username_kurdish = $row['username_kurdish'];
            $name = $row['name'];
            $tenant_code = $row['tenant_code'];
            $amount_usd = $row['amount_usd'];
            $amount_iqd = $row['amount_iqd'];
            $usd_rate = $row['usd_rate'];
            $type = $row['type'];
            $receipt_case = $row['receipt_case'];
            $cause = $row['cause'];
            $note = $row['note'];
            $phone_number = $row['phone_number'];
            
            if ($type === "sell"){
                $type = "کڕین و فرۆشتن";
            } elseif ($type === "rent"){
                $type = "کرێ";
            } elseif ($type === "security_deposit"){
                $type = "تامینات";
            } elseif ($type === "commission"){
                $type = "عمولە";
            } elseif ($type === "expenses"){
                $type = "خەرجی";
            } else {
                $type = "جۆری تر";
            }
            
            if ($receipt_case === "receive"){
                $receipt_case = "پارە وەرگرتن";
            } else {
                $receipt_case = "پارە دان";
            }
            
            fputcsv($output, [$receiptnumber, $branch, $date, $time, $username_kurdish, $name, $tenant_code, $amount_usd, $amount_iqd, $usd_rate, $type, $receipt_case, $cause, $note, $phone_number]);
        }

        fclose($output);
    }

    $conn->close();
}
?>
