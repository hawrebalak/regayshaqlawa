<?php
session_start();
date_default_timezone_set('Asia/Baghdad');
if (!isset($_SESSION['username'])) {
  header("Location: index.php");
  exit();
}

require_once('special/database_connection.php');
$conn = mysqli_connect($config['db']['host'], $config['db']['username'], $config['db']['password'], $config['db']['database']);
mysqli_set_charset($conn, "utf8");
if (!$conn) {
  die('Connection failed: ' . mysqli_connect_error());
}


$query = "SELECT * FROM company_details";
$result = mysqli_query($conn, $query);

while ($row = mysqli_fetch_assoc($result)) {
    $company_name = $row['company_name'];
    $company_name_arabic = $row['company_name_arabic'];
    $company_name_english = $row['company_name_english'];
    $type_kurdish = $row['type_kurdish'];
    $type_arabic = $row['type_arabic'];
    $type_english = $row['type_english'];
}
mysqli_close($conn);

$defaultLanguage = 'KU'; // Set your default language here

// Check session language
$language = isset($_SESSION['language']) ? $_SESSION['language'] : $defaultLanguage;

// Set the initial display based on session language
$kurdishHidden = $language === 'AR' ? 'hidden' : '';
$arabicHidden = $language === 'KU' ? 'hidden' : '';
$englishHidden = $language === 'KU' ? 'hidden' : 'hidden';
$englishHidden = $language === 'AR' ? 'hidden' : 'hidden';


include_once 'languages.php';
$language = isset($_SESSION['language']) ? $_SESSION['language'] : 'KU';
$language = isset($_SESSION['language']) ? $_SESSION['language'] : 'KU';
if (isset($_GET['lang'])) {
    $language = ($_GET['lang'] === 'AR' || $_GET['lang'] === 'KU') ? $_GET['lang'] : 'KU';
    $_SESSION['language'] = $language;
}
$translations = $languages[$language];
?>

<?php

require_once('css/css_version.php');
require_once('special/database_connection.php');
$conn = mysqli_connect($config['db']['host'], $config['db']['username'], $config['db']['password'], $config['db']['database']);
mysqli_set_charset($conn, "utf8");
// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}


// Construct the SQL query
if (isset($_GET['id'])) {
    // Sanitize the input to prevent SQL injection
    $id = $conn->real_escape_string($_GET['id']);
    // Construct the SQL query with the provided contract_number
    $sql = "SELECT * FROM sell_contract WHERE branch = '" . $_SESSION['branch'] . "' AND id = '$id' AND (deleted = 0 OR deleted IS NULL)";
}
// Execute the query
$result = $conn->query($sql);

// Check if any records were found
if ($result->num_rows > 0) {
    // Output the records in HTML format
    while ($row = $result->fetch_assoc()) {
           $price = number_format($row['price']);
           $paid = number_format($row['paid']);
           $late_payment_fine = number_format($row['late_payment_fine']);
           $cancelation_fine = number_format($row['cancelation_fine']);
           
           $currency = $row['currency'];
           
           if($currency === 'usd'){
               $currencyLabel_kurdish = 'دۆلاری ئەمریکی';
               $currencyLabel_arabic = 'دولار أمریکي';
               $currencyLabel_english = 'US dollars';
           } else {
               $currencyLabel_kurdish = 'دیناری عیراقی';
               $currencyLabel_arabic = 'دینار عیراقي';
               $currencyLabel_english = 'Iraqi dinars';
           }
           
           $external_contract = $row['external_contract'];
           
           if($external_contract == 1){
               $external_contract_kurdish = '(دەرەکی)';
               $external_contract_arabic = '(خارجي)';
               $external_contract_english = '(external)';
           } else {
               $external_contract_kurdish = '';
               $external_contract_arabic = '';
               $external_contract_english = '';
           }
           
           $extra_clause = $row['extra_clause'];
           
           if($row['type'] == 'خانوو'){
               $realestate_type_kurdish = 'خانوو';
               $realestate_type_arabic = 'دار';
               $realestate_type_english = 'House';
           } elseif ($row['type'] == 'شووقە'){
               $realestate_type_kurdish = 'شووقە';
               $realestate_type_arabic = 'شقق';
               $realestate_type_english = 'Apartment';
           } elseif ($row['type'] == 'زەوی'){
               $realestate_type_kurdish = 'زەوی';
               $realestate_type_arabic = 'أرض';
               $realestate_type_english = 'Land';
           } elseif ($row['type'] == 'دووکان'){
               $realestate_type_kurdish = 'دووکان';
               $realestate_type_arabic = 'محل';
               $realestate_type_english = 'Shop';
           } elseif ($row['type'] == 'باڵاخانە'){
               $realestate_type_kurdish = 'باڵاخانە';
               $realestate_type_arabic = 'عمارة';
               $realestate_type_english = 'Building';
           } elseif ($row['type'] == 'مزرعە'){
               $realestate_type_kurdish = 'مزرعە';
               $realestate_type_arabic = 'مزرعة';
               $realestate_type_english = 'Farm';
           } else {
               $realestate_type_kurdish = $row['type'];
               $realestate_type_arabic = $row['type'];
               $realestate_type_english = $row['type'];
           }
             
echo '
<html>
        <head>
        <title>'.$translations['print'].'</title>
        <link rel="stylesheet" href="/css/sell_print_style.css?v='.$css_version.'">
        <meta charset="UTF-8">
        </head>
        

<body>

<div class="nav">
      <ul class="navbar">
      <li><a href="sell_contract_search.php">'.$translations['back'].'</a></li>
        <div class="dropdown">
        <button class="dropbtn">'.$translations['print'].'</button>
        <div class="dropdown-content">
        <a href="#" onclick="selectKurdish()">کوردی</a>
        <a href="#" onclick="selectArabic()">عربي</a>
        <a href="#" onclick="selectEnglish()">ئینگلیزی</a>
        </div>
        </div>
      </ul>
</div>



<div id="kurdish_contract" class="' . $kurdishHidden . '">

<div class="contract_show">
<table class="contract_header">
<tbody>
    <tr>
        <td colspan="2" class="c_title">گرێبەستی کڕین و فرۆشتن ' .$external_contract_kurdish. '</td>
    </tr>
    <tr>
        <td class="c_contract_number" style="unicode-bidi: embed; direction: rtl; text-align: right;">ژمارەی گرێبەست: <span id="c_contract_number_value">' . $row['contract_number'] . '</span></td>
        <td class="c_branch" style="unicode-bidi: embed; direction: rtl; text-align: right;">لقی: <span>' . $_SESSION['branch'] . '</span></td>
    </tr>
    <tr>
        <td class="c_date" style="unicode-bidi: embed; direction: rtl; text-align: right;">بەرواری گرێبەست: <span id="c_date_value">' . $row['date'] . '</span></td>
        <td></td>
    </tr>
    <tr>
        <td class="c_type" style="unicode-bidi: embed; direction: rtl; text-align: right;">جۆری موڵک: <span id="c_type_value" >' . $realestate_type_kurdish . '</span></td>
        <td class="c_seller_name" style="unicode-bidi: embed; direction: rtl; text-align: right;">لایەنی یەکەم(فرۆشیار): <span id="c_seller_name_value_1" >' . $row['seller_name'] . '</span></td>
    </tr>
    <tr>
        <td class="c_area" style="unicode-bidi: embed; direction: rtl; text-align: right;">ڕووبەری موڵک: <span id="c_area_value" >' . $row['area'] . '</span> '.$translations["area_unit"].'</td>
        <td class="c_buyer_name" style="unicode-bidi: embed; direction: rtl; text-align: right;">لایەنی دووەم(کڕیار): <span id="c_buyer_name_value_1" >' . $row['buyer_name'] . '</span></td>
    </tr>
    <tr>
      <td class="c_realestate_number" style="unicode-bidi: embed; direction: rtl; text-align: right;">ژمارەی موڵک: <span id="c_realestate_number_value" >' . $row['block_number'] . '\ ' . $row['realestate_number'] . '\ ' . $row['part_number'] . '</span></td>
      <td class="c_location" style="unicode-bidi: embed; direction: rtl; text-align: right;">پڕۆژە_گەڕەک: <span id="c_location_value" >' . $row['location'] . '</span></td>
    </tr>
  </tbody>
</table>

<table class="contract_text">
<tbody>';
    if(!empty($extra_clause)){
        echo '
    <tr>
        <td class="contract_text_title" style="unicode-bidi: embed; direction: rtl;"> ئەم گرێبەستە پێک دێت لە (١١) بەند کە هەردوو لا لەسەری ڕێککەوتن:</td>
    </tr>
    ';
    } else {
        echo '<tr>
        <td class="contract_text_title" style="unicode-bidi: embed; direction: rtl;"> ئەم گرێبەستە پێک دێت لە (١٠) بەند کە هەردوو لا لەسەری ڕێککەوتن:</td>
    </tr>';
    }
    echo '
    <tr>
        <td style="unicode-bidi: embed; direction: rtl;"><span class="contract_numbering_text">بەندی یەکەم: </span>من لایەنی یەکەم ڕەزامەندم بە فرۆشتنی ئەم موڵکەی لەسەرەوە ئاماژەی پێکراوە بە لایەنی دووەم بە بڕی (<span id="c_price_value_1">' . $price . '</span>) ' .$currencyLabel_kurdish. ' </td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: rtl;"><span class="contract_numbering_text">بەندی دووەم: </span>من لایەنی دووەم ڕەزامەندم بە کڕینی ئەم موڵکەی لەسەرەوە ئاماژەی پێکراوە لە لایەنی یەکەم بە بڕی (<span id="c_price_value_2">' . $price . '</span>) ' .$currencyLabel_kurdish. '</td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: rtl;"><span class="contract_numbering_text">بەندی سێیەم: </span>من لایەنی یەکەم بڕی (<span id="c_paid_value">' . $paid . '</span>) ' .$currencyLabel_kurdish. ' وەرم گرت لەکاتی واژۆکردنی ئەم گرێبەستە</td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: rtl;"><span class="contract_numbering_text">بەندی چوارەم: </span>لەسەر لایەنی یەکەم پێویستە ئەم موڵکە رادەستی لایەنی دووەم بکات تا ڕێککەوتی (<span id="c_providing_date_value" style="white-space: nowrap;">' . $row['providing_date'] . '</span>)</td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: rtl;"><span class="contract_numbering_text">بەندی پێنجەم: </span>ئەگەر هاتوو لایەنی یەکەم ئەم موڵکەی رادەستی لایەنی دووەم نەکرد لەکاتی دیاریکراو دا ئەوا دەبێت پابەند بێت بە پێدانی بڕی (<span id="c_late_payment_fine">' . $late_payment_fine . '</span>) ' .$currencyLabel_kurdish. ' وەکو پێببژاردن(غرامە) بۆ هەر ڕۆژێک دواکەوتن</td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: rtl;"><span class="contract_numbering_text">بەندی شەشەم: </span>ئەگەر هاتوو هەر لایەنێک پاشگەزبێتەوە بە هەرهۆیەک لەم گرێبەستە دەبێت پابەند بێت بە پێدانی بڕی (<span id="c_cancelation_fine_value">' . $cancelation_fine . '</span>) ' .$currencyLabel_kurdish. ' وەکو پێبژاردن(غرامە) بە لایەنەکەی دیکە بەبێ ئاگادارکردنەوەی لایەنی فەرمی</td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: rtl;"><span class="contract_numbering_text">بەندی حەوتەم: </span>ڕسوماتی فرۆشتن و گواستنەوە و جیاکردنەوە و یەکخستن و ڕاستکردنەوە و باجی خانووبەرە لەسەر لایەنی یەکەمە بیدات بە پێی یاسا ئەگەر تاپۆ بوو، وە ئەگەر تاپۆ نەبوو ئەوا لایەنی یەکەم و دووەم پابەندن بە پێدانی بڕی پارەی بەناو کردن</td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: rtl;"><span class="contract_numbering_text">بەندی هەشتەم: </span>رسوماتی کەشف و تۆماری عقاری دەکەوێتە سەر لایەنی دووەم بەپێی یاسا ئەگەر موڵکەکە تاپۆ بوو، وە ئەگەر تاپۆ نەبوو ئەوا لایەنی یەکەم و دووەم پابەندن بە پێدانی بڕی پارەی بەناوکردن</td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: rtl;"><span class="contract_numbering_text">بەندی نۆیەم: </span>لەسەر لایەنی یەکەم پێویستە دەسەڵات بدات بە بریکارنامەی تایبەت بەم مولکە لە فەرمانگەی دادنووس بە پارێزەر (<span id="c_lawyer_name_value">' . $row['lawyer_name'] . '</span>) بە مەبەستی راییکردنی مامەلەکانی بەناوکردنی ئەم مولکە لە بەرێوەبەرایەتی خانووبەرە لۆ لایەنی دووەم</td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: rtl;"><span class="contract_numbering_text">بەندی دەیەم: </span>هەردوو لایەن پابەندن بە پێدانی ڕێژەی ١% لە نرخی ئەم مولکەی لەسەرەوە ئاماژەی پێکراوە بە ('.$type_kurdish.' ' . $company_name . ') لە بەرامبەر فرۆشتنی ئەم مولکە، وە هەر پاشگەزبوونەوەیەک لە هەر لایەنێک رووبدات بە هەر هۆیەک رێژەی ١% ناگەڕێتەوە بە هیچ شێوەیەک ئەبێتە مافی  ('.$type_kurdish.' ' . $company_name . ')</td>
    </tr>
    ';
    if(!empty($extra_clause)){
        echo '<tr id="conditional_row">
        <td style="unicode-bidi: embed; direction: rtl; text-align: right;"><span class="contract_numbering_text">بەندی یازدەهەم: </span><span id="c_extra_clause_value">' .$extra_clause. '</span></td>
    </tr>';
    } else {
        
    }
    echo '
    <tr>
        <td style="unicode-bidi: embed; direction: rtl; text-align: right;"><span class="contract_numbering_text">تێبینی: </span><span id="c_note_value">' . nl2br($row['note']) . '</span></td>
    </tr>
    </tbody>
</table>
     

<table class="contract_signature">
<tbody>
    <tr>
        <td class="c_buyer_name_signature" style="unicode-bidi: embed; direction: rtl; text-align: center;">لایەنی دووەم (کڕیار)</td>
        <td class="c_seller_name_signature" style="unicode-bidi: embed; direction: rtl; text-align: center;">لایەنی یەکەم (فرۆشیار)</td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: rtl; text-align: center; padding-bottom: 40px;"><span id="c_buyer_name_value_2">' . $row['buyer_name'] . '</span></td>
        <td style="unicode-bidi: embed; direction: rtl; text-align: center; padding-bottom: 40px;"><span id="c_seller_name_value_2">' . $row['seller_name'] . '</span></td>
    </tr>
    <tr>
        <td colspan="2" class="c_contractor_name_value" style="unicode-bidi: embed; direction: rtl;">ڕێکخەری گرێبەست: '.$type_kurdish.' ' . $company_name . '</td>
    </tr>
    <tr>
        <td colspan="2" class="c_contractor_name_value">' . $row['username_kurdish'] . '</td>
    </tr>
    <tr>
        <td colspan="2" class="c_contractor_name_value">' . $row['contractor_phone_number'] . '</td>
    </tr>
</tbody>
</table>
</div> 
</div>




<div id="arabic_contract" class="' . $arabicHidden . '">
<div class="contract_show">
<table class="contract_header">
<tbody>
    <tr>
        <td colspan="2" class="c_title">عقد الشراء والبیع ' .$external_contract_arabic. '</td>
    </tr>
    <tr>
        <td class="c_contract_number" style="unicode-bidi: embed; direction: rtl; text-align: right;">رقم العقد: <span id="c_contract_number_value">' . $row['contract_number'] . '</span></td>
        <td class="c_branch" style="unicode-bidi: embed; direction: rtl; text-align: right;">فرع: <span>' . $_SESSION['branch'] . '</span></td>
    </tr>
    <tr>
        <td class="c_date" style="unicode-bidi: embed; direction: rtl; text-align: right;">التاریخ: <span id="c_date_value">' . $row['date'] . '</span></td>
        <td></td>
    </tr>
    <tr>
        <td class="c_type" style="unicode-bidi: embed; direction: rtl; text-align: right;">نوع العقار: <span id="c_type_value">' . $realestate_type_arabic . '</span></td>
        <td class="c_seller_name" style="unicode-bidi: embed; direction: rtl; text-align: right;">الطرف الاول(البائع): <span id="c_seller_name_value_1">' . $row['seller_name'] . '</span></td>
    </tr>
    <tr>
        <td class="c_area" style="unicode-bidi: embed; direction: rtl; text-align: right;">مساحة العقار: <span id="c_area_value">' . $row['area'] . '</span> '.$translations["area_unit"].'</td>
        <td class="c_buyer_name" style="unicode-bidi: embed; direction: rtl; text-align: right;">الطرف الثانی(المشتری): <span id="c_buyer_name_value_1">' . $row['buyer_name'] . '</span></td>
    </tr>
    <tr>
        <td class="c_realestate_number" style="unicode-bidi: embed; direction: rtl; text-align: right;">رقم العقار: <span id="c_realestate_number_value" >' . $row['block_number'] . '\ ' . $row['realestate_number'] . '\ ' . $row['part_number'] . '</span></td>
        <td class="c_location" style="unicode-bidi: embed; direction: rtl; text-align: right;">مشروع-حی: <span id="c_location_value">' . $row['location'] . '</span></td>
    </tr>
</tbody>
</table>

<table class="contract_text_arabic">
<tbody>';
    if(!empty($extra_clause)){
        echo '
    <tr>
        <td class="contract_text_title" style="unicode-bidi: embed; direction: rtl;"> يتكون هذا العقد من (١١) بندا اتفق عليه الطرفان:</td>
    </tr>
    ';
    } else {
        echo '<tr>
        <td class="contract_text_title" style="unicode-bidi: embed; direction: rtl;"> يتكون هذا العقد من (١٠) بندا اتفق عليه الطرفان:</td>
    </tr>';
    }
    echo '
    <tr>
        <td style="unicode-bidi: embed; direction: rtl;"><span class="contract_numbering_text">البند الاول: </span>وافق الطرف الاول ببیع العقار المذکور اعلاە للطرف الثانی بمبلغ قدرە (<span id="c_price_value_1">' . $price . '</span>) ' .$currencyLabel_arabic. ' </td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: rtl;"><span class="contract_numbering_text">البند الثانی: </span>وافق الطرف الثانی بشراء العقار المذکور اعلاە من الطرف الاول بمبلغ قدرە  (<span id="c_price_value_2">' . $price . '</span>) ' .$currencyLabel_arabic. ' </td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: rtl;"><span class="contract_numbering_text">البند الثالث: </span>استلم الطرف الاول مبلغاوقدرە (<span id="c_paid_value">' . $paid . '</span>) ' .$currencyLabel_arabic. ' مع توقیع هذ العقد</td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: rtl;"><span class="contract_numbering_text" >البند الرابع: </span>یتعهد الطرف الاول بتسلیم العقار للطرف الثانی فی تاریخ (<span id="c_providing_date_value">' . $row['providing_date'] . '</span>)</td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: rtl;"><span class="contract_numbering_text">البند الخامس: </span>فی حال غدم تسلیم العقار من قبل الطرف الاول فی الموعد المحدد علیە الالتزام بدفع غرامة وقدرە  (<span id="c_late_payment_fine">' . $late_payment_fine . '</span>) ' .$currencyLabel_arabic. ' للطرف الثانی عن کل یوم تأخیر</td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: rtl;"><span class="contract_numbering_text">البند السادس: </span>اذا تراجع احد الطرفین عن العقد بأی سبب کان علیە دفع مبلغ  (<span id="c_cancelation_fine_value">' . $cancelation_fine. '</span>) ' .$currencyLabel_arabic. ' للطرف الاخر</td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: rtl;"><span class="contract_numbering_text">البند السابع: </span>.مصاریف رسومات البیع و التحویل والفرز و الدمج و التصحیح و ضریبە العقار غلی الطرف الاول حسب القانون اذا کان العقار طابو، فی حال عدم وجود طابو للعقار یقع المصاریف علی عاتق الطرفین</td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: rtl;"><span class="contract_numbering_text">البند الثامن: </span>مصاریف رسومات الکشف والتسجیل العقاری علی الطرف الثانی اذا کان العقار طابو، فی حال عدم وجود طابو للعقار یقع المصاریف علی الطرفین مناصفە</td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: rtl;"><span class="contract_numbering_text">البند التاسع: </span>علی الطرف الاول ان یعطي الصلاحیة للوکیل  (<span id="c_lawyer_name_value">' . $row['lawyer_name'] . '</span>) عن طریق وکالة خاصة بهاذا العقار صادرة من احدی دوائر العدلیة لغرض تمشیة المعاملات و التسجیل فی دائرة التسجیل العقاری للطرف الثانی</td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: rtl;"><span class="contract_numbering_text">البند العاشر: </span>یلتزم کلا الطرفین بدفع مبلغ ١% من قیمة هذا العقار ل('.$type_arabic.' ' . $company_name . ') قبال تنظیم هذا العقد و ای تراجع من ای طرف و بأی سبب المبلغ ١% لن یرجع ویکون حق من حقوق ('.$type_arabic.' ' . $company_name . ')</td>
    </tr>
    ';
    if(!empty($extra_clause)){
        echo '<tr id="conditional_row">
        <td style="unicode-bidi: embed; direction: rtl; text-align: right;"><span class="contract_numbering_text">البند الحادي عشر: </span><span id="c_extra_clause_value">' .$extra_clause. '</span></td>
    </tr>';
    } else {
        
    }
    echo '
    <tr>
        <td style="unicode-bidi: embed; direction: rtl; text-align: right;"><span class="contract_numbering_text">الملاحظة: </span><span id="c_note_value">' . nl2br($row['note']) . '</span></td>
    </tr>
</tbody>
</table>
     

<table class="contract_signature" >
<tbody>
    <tr>
        <td class="c_buyer_name_signature" style="unicode-bidi: embed; direction: rtl; text-align: center;">الطرف الثانی(المشتری)</td>
        <td class="c_seller_name_signature" style="unicode-bidi: embed; direction: rtl; text-align: center;">الطرف الاول(البائع)</td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: rtl; text-align: center; padding-bottom: 40px;"><span id="c_buyer_name_value_2">' . $row['buyer_name'] . '</span></td>
        <td style="unicode-bidi: embed; direction: rtl; text-align: center; padding-bottom: 40px;"><span id="c_seller_name_value_2">' . $row['seller_name'] . '</span></td>
    </tr>
    <tr>
        <td colspan="2" class="c_contractor_name_value" style="unicode-bidi: embed; direction: rtl;">منسق العقد: '.$type_arabic.' ' . $company_name . '</td>
    </tr>
    <tr>
        <td colspan="2" class="c_contractor_name_value">' . $row['username_kurdish'] . '</td>
    </tr>
    <tr>
        <td colspan="2" class="c_contractor_name_value">' . $row['contractor_phone_number'] . '</td>
    </tr>
</tbody>
</table>
</div> 
</div>


<div id="english_contract" class="' . $englishHidden . '">
<div class="contract_show">
<table class="contract_header">
<tbody>
    <tr>
        <td colspan="2" class="c_title">Purchase and sale contract ' .$external_contract_english. '</td>
    </tr>
    <tr>
        <td class="c_contract_number" style="unicode-bidi: embed; direction: ltr; text-align: left;">Contract number: <span id="c_contract_number_value">' . $row['contract_number'] . '</span></td>
        <td class="c_branch" style="unicode-bidi: embed; direction: ltr; text-align: left;">Branch: <span>' . $_SESSION['branch'] . '</span></td>
    </tr>
    <tr>
        <td class="c_date" style="unicode-bidi: embed; direction: ltr; text-align: left;">Date: <span id="c_date_value">' . $row['date'] . '</span></td>
        <td></td>
    </tr>
    <tr>
        <td class="c_seller_name" style="unicode-bidi: embed; direction: ltr; text-align: left;">First party (seller): <span id="c_seller_name_value_1" >' . $row['seller_name'] . '</span></td>
        <td class="c_type" style="unicode-bidi: embed; direction: ltr; text-align: left;">Property type: <span id="c_type_value" >' . $realestate_type_english . '</span></td>
    </tr>
    <tr>
        <td class="c_buyer_name" style="unicode-bidi: embed; direction: ltr; text-align: left;">Second party (buyer): <span id="c_buyer_name_value_1" >' . $row['buyer_name'] . '</span></td>
        <td class="c_area" style="unicode-bidi: embed; direction: ltr; text-align: left;">Property area: <span id="c_area_value" >' . $row['area'] . '</span> m2</td>
    </tr>
    <tr>
      <td class="c_location" style="unicode-bidi: embed; direction: ltr; text-align: left;">Project-neighborhood: <span id="c_location_value" >' . $row['location'] . '</span></td>
      <td class="c_realestate_number" style="unicode-bidi: embed; direction: ltr; text-align: left;">Property number: <span id="c_realestate_number_value" >' . $row['block_number'] . '\ ' . $row['realestate_number'] . '\ ' . $row['part_number'] . '</span></td>
    </tr>
  </tbody>
</table>

<table class="contract_text_english">
<tbody>';
    if(!empty($extra_clause)){
        echo '
    <tr>
        <td class="contract_text_title" style="unicode-bidi: embed; direction: ltr; text-align: left;">This agreement comprises 11 mutually agreed clauses between the involved parties:</td>
    </tr>
    ';
    } else {
        echo '<tr>
        <td class="contract_text_title" style="unicode-bidi: embed; direction: ltr; text-align: left;">This agreement comprises 10 mutually agreed clauses between the involved parties:</td>
    </tr>';
    }
    echo '
    <tr>
        <td style="unicode-bidi: embed; direction: ltr; text-align: left;"><span class="contract_numbering_text">1st clause: </span>The first party has consented to sell the aforementioned property to the second party for the specified sum of money (<span id="c_price_value_1">$' . $price . '</span>) ' .$currencyLabel_english. '</td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: ltr; text-align: left;"><span class="contract_numbering_text">2nd clause: </span>The second party has consented to acquire the aforementioned property from the first party for the agreed-upon sum of money (<span id="c_price_value_2">$' . $price . '</span>) ' .$currencyLabel_english. '</td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: ltr; text-align: left;"><span class="contract_numbering_text">3rd clause: </span>The first party acknowledges receipt of the sum of (<span id="c_paid_value">$' . $paid . '</span>) ' .$currencyLabel_english. ' upon signing this contract.</td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: ltr; text-align: left;"><span class="contract_numbering_text">4th clause: </span>The first party agrees to deliver the property to the second party on (<span id="c_providing_date_value" style="white-space: nowrap;">' . $row['providing_date'] . '</span>) as specified.</td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: ltr; text-align: left;"><span class="contract_numbering_text">5th clause: </span>If the first party fails to deliver the property on the specified date, they shall be liable to pay a fine of (<span id="c_late_payment_fine">$' . $late_payment_fine . '</span>) ' .$currencyLabel_english. ' to the second party for each day of delay.</td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: ltr; text-align: left;"><span class="contract_numbering_text">6th clause: </span>In the event that either party terminates this contract for any reason, they shall be obligated to pay an amount of (<span id="c_cancelation_fine_value">$' . $cancelation_fine . '</span>) ' .$currencyLabel_english. ' to the other party.</td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: ltr; text-align: left;"><span class="contract_numbering_text">7th clause: </span>The first party shall bear the expenses related to sales, transfer, sorting, merging, correction, and real estate tax in accordance with applicable laws if the property possesses a title deed. In the absence of a title deed, such expenses shall be shared between both parties.</td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: ltr; text-align: left;"><span class="contract_numbering_text">8th clause: </span>The second party shall bear the expenses associated with real estate inspection and registration fees if the property possesses a title deed. In the absence of a title deed, such expenses shall be shared equally between both parties.</td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: ltr; text-align: left;"><span class="contract_numbering_text">9th clause: </span>The first party is required to grant power of attorney to the lawyer (<span id="c_lawyer_name_value">' . $row['lawyer_name'] . '</span>) through a notarized document for the purpose of handling transactions and registrations at the real estate registration department of the second party.</td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: ltr; text-align: left;"><span class="contract_numbering_text">10th clause: </span>Both parties agree to pay 1% of the property`s value to (' . $company_name_english . ' '.$type_english.') for the arrangement of this contract. In the event of withdrawal by either party for any reason, the 1% fee shall not be refunded and shall remain the right of (' . $company_name_english . ' '.$type_english.')</td>
    </tr>
    ';
    if(!empty($extra_clause)){
        echo '<tr id="conditional_row">
        <td style="unicode-bidi: embed; direction: ltr; text-align: left;"><span class="contract_numbering_text">11th clause: </span><span id="c_extra_clause_value">' .$extra_clause. '</span></td>
    </tr>';
    } else {
        
    }
    echo '
    <tr>
        <td style="unicode-bidi: embed; direction: ltr; text-align: left;"><span class="contract_numbering_text">Note: </span><span id="c_note_value">' . nl2br($row['note']) . '</span></td>
    </tr>
    </tbody>
</table>
     

<table class="contract_signature">
<tbody>
    <tr>
        <td class="c_buyer_name_signature" style="unicode-bidi: embed; direction: ltr; text-align: center;">Second party (buyer)</td>
        <td class="c_seller_name_signature" style="unicode-bidi: embed; direction: ltr; text-align: center;">First party (seller)</td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: rtl; text-align: center; padding-bottom: 40px;"><span id="c_buyer_name_value_2">' . $row['buyer_name'] . '</span></td>
        <td style="unicode-bidi: embed; direction: rtl; text-align: center; padding-bottom: 40px;"><span id="c_seller_name_value_2">' . $row['seller_name'] . '</span></td>
    </tr>
    <tr>
        <td colspan="2" class="c_contractor_name_value" style="unicode-bidi: embed; direction: ltr;">Contract coordinator: ' . $company_name_english . ' '.$type_english.' </td>
    </tr>
    <tr>
        <td colspan="2" class="c_contractor_name_value">' . $row['username_kurdish'] . '</td>
    </tr>
    <tr>
        <td colspan="2" class="c_contractor_name_value">' . $row['contractor_phone_number'] . '</td>
    </tr>
</tbody>
</table>
</div> 
</div>
</body> 
        
        
 <script>
  function selectKurdish() {
    document.getElementById(\'kurdish_contract\').classList.remove(\'hidden\');
    document.getElementById(\'arabic_contract\').classList.add(\'hidden\');
    document.getElementById(\'english_contract\').classList.add(\'hidden\');
      window.print();
  }
  function selectArabic() {
    document.getElementById(\'kurdish_contract\').classList.add(\'hidden\');
    document.getElementById(\'arabic_contract\').classList.remove(\'hidden\');
    document.getElementById(\'english_contract\').classList.add(\'hidden\');
      window.print();
  }
  function selectEnglish() {
    document.getElementById(\'kurdish_contract\').classList.add(\'hidden\');
    document.getElementById(\'arabic_contract\').classList.add(\'hidden\');
    document.getElementById(\'english_contract\').classList.remove(\'hidden\');
      window.print();
  }
  </script>     
        
      ';
    }
} else {
     echo"<html>
        <head>
        <title>Error</title>
        <link rel='stylesheet' href='/css/error_message_style.css'>
        <meta charset='UTF-8'>
        </head>
        <body>
    
         <div class='nav'>
              <ul class='navbar'>
              <li><a href='sell_contract_search.php'>گەڕانەوە</a></li>
              </ul>
         </div>

         <p class = 'error_message' style='unicode-bidi: embed; direction: rtl;'> ناتوانی گرێبەستی هەڵوەشاوە چاپ بکەیتەوە </p>


";
}

$conn->close();
?>
