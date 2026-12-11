<?php
session_start();
date_default_timezone_set('Asia/Baghdad');
if (!isset($_SESSION['username'])) {
  header("Location: index.php");
  exit();
}

require_once('css/css_version.php');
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
require_once('special/database_connection.php');
$conn = mysqli_connect($config['db']['host'], $config['db']['username'], $config['db']['password'], $config['db']['database']);
mysqli_set_charset($conn, "utf8");
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

if (isset($_GET['id'])) {
    // Sanitize the input to prevent SQL injection
    $id = $conn->real_escape_string($_GET['id']);
    
$sql = "SELECT * FROM rent_contract WHERE branch = '" . $_SESSION['branch'] . "' AND id = '$id' AND (deleted = 0 OR deleted IS NULL)";
}
$result = $conn->query($sql);
if ($result->num_rows > 0) {
    // Output the records in HTML format
    while ($row = $result->fetch_assoc()) {
           $price = number_format($row['price']);
           $paid = number_format($row['paid']);
           $security_deposit = number_format($row['security_deposit']);
           $late_payment_fine = number_format($row['late_payment_fine']);
           $currencyLabel = $row['currency'];
           
           if($currencyLabel == 'usd'){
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
           
           if($row['pay_frequency'] == '١ مانگ'){
               $pay_frequency_kurdish = '١ مانگ';
               $pay_frequency_arabic = '١ شهر';
               $pay_frequency_english = '1 month';
           } elseif ($row['pay_frequency'] == '٢ مانگ'){
               $pay_frequency_kurdish = '٢ مانگ';
               $pay_frequency_arabic = '٢ شهر';
               $pay_frequency_english = '2 month';
           } elseif ($row['pay_frequency'] == '٣ مانگ'){
               $pay_frequency_kurdish = '٣ مانگ';
               $pay_frequency_arabic = '٣ شهر';
               $pay_frequency_english = '3 month';
           } elseif ($row['pay_frequency'] == '٤ مانگ'){
               $pay_frequency_kurdish = '٤ مانگ';
               $pay_frequency_arabic = '٤ شهر';
               $pay_frequency_english = '4 month';
           } elseif ($row['pay_frequency'] == '٦ مانگ'){
               $pay_frequency_kurdish = '٦ مانگ';
               $pay_frequency_arabic = '٦ شهر';
               $pay_frequency_english = '6 month';
           } elseif ($row['pay_frequency'] == '١ ساڵ'){
               $pay_frequency_kurdish = '١ ساڵ';
               $pay_frequency_arabic = '١ سنة';
               $pay_frequency_english = '1 year';
           } elseif ($row['pay_frequency'] == '٢ ساڵ'){
               $pay_frequency_kurdish = '٢ ساڵ';
               $pay_frequency_arabic = '٢ سنة';
               $pay_frequency_english = '2 year';
           } else {
               $pay_frequency_kurdish = $row['pay_frequency'];
               $pay_frequency_arabic = $row['pay_frequency'];
               $pay_frequency_english = $row['pay_frequency'];
           }

echo '
<html>
        <head>
        <title>'.$translations['print'].'</title>
        <link rel="stylesheet" href="/css/rent_print_style.css?v='.$css_version.'">
        <meta charset="UTF-8">
        </head>
        

<body>
    
<div class="nav">
      <ul class="navbar">
      <li><a href="rent_contract_search.php">'.$translations['back'].'</a></li>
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
        <td colspan="2" class="c_title">گرێبەستی کرێ ' .$external_contract_kurdish. '</td>
    </tr>
    <tr>
        <td class="c_contract_number" style="unicode-bidi: embed; direction: rtl; text-align: right;">ژمارەی گرێبەست: <span>' . $row['contract_number'] . '</span></td>
        <td class="c_branch" style="unicode-bidi: embed; direction: rtl; text-align: right;">لقی: <span>' . $_SESSION['branch'] . '</span></td>
    </tr>
    <tr>
        <td class="c_date" style="unicode-bidi: embed; direction: rtl; text-align: right;">بەرواری گرێبەست: <span>' . $row['date'] . '</span></td>
        <td></td>
    </tr>
    <tr>
        <td class="c_type" style="unicode-bidi: embed; direction: rtl; text-align: right;">جۆری موڵک: <span>' . $realestate_type_kurdish . '</span></td>
        <td class="c_landlord_name" style="unicode-bidi: embed; direction: rtl; text-align: right;">لایەنی یەکەم(خاوەن موڵک): <span>' . $row['landlord_name'] . '</span></td>
    </tr>
    <tr>
        <td class="c_area" style="unicode-bidi: embed; direction: rtl; text-align: right;">ڕووبەری موڵک: <span>' . $row['area'] . '</span> '.$translations["area_unit"].'</td>
        <td class="c_tenant_name" style="unicode-bidi: embed; direction: rtl; text-align: right;">لایەنی دووەم(کرێچی): <span>' . $row['tenant_name'] . '</span></td>
    </tr>
    <tr>
        <td class="c_realestate_number" style="unicode-bidi: embed; direction: rtl; text-align: right;">ژمارەی موڵک: <span id="c_realestate_number_value" >' . $row['block_number'] . '\ ' . $row['realestate_number'] . '\ ' . $row['part_number'] . '</span></td>
        <td class="c_location" style="unicode-bidi: embed; direction: rtl; text-align: right;">پڕۆژە_گەرەک: <span>' . $row['location'] . '</span></td>
    </tr>
    <tr>
        <td></td>
        <td class="c_condition" style="unicode-bidi: embed; direction: rtl; text-align: right;">حاڵەتی موڵک: <span>' . $row['condition'] . '</span></td>
    </tr>
    <tr>
        <td class="c_end_date" style="unicode-bidi: embed; direction: rtl; text-align: right;">بەرواری کۆتایی کرێ: (<span>' . $row['end_date'] . '</span>)</td>
        <td class="c_start_date" style="unicode-bidi: embed; direction: rtl; text-align: right;">بەرواری دەستپێکی کرێ: (<span>' . $row['start_date'] . '</span>)</td>
    </tr>
  </tbody>
</table>






<table class="contract_text">
<tbody>';
    if(!empty($extra_clause)){
        echo '
    <tr>
        <td class="contract_text_title" style="unicode-bidi: embed; direction: rtl;"> ئەم گرێبەستە پێک دێت لە (٢١) بەند کە هەردوو لا لەسەری ڕێککەوتن:</td>
    </tr>
    ';
    } else {
        echo '<tr>
        <td class="contract_text_title" style="unicode-bidi: embed; direction: rtl;"> ئەم گرێبەستە پێک دێت لە (٢٠) بەند کە هەردوو لا لەسەری ڕێککەوتن:</td>
    </tr>';
    }
    echo '
    <tr>
        <td style="unicode-bidi: embed; direction: rtl; text-align: right;"><span class="contract_numbering_text">بەندی یەکەم: </span>لایەنی یەکەم ڕەزامەندە بۆ بەکرێ دانی ئەم موڵکە بە لایەنی دووەم بۆ ماوەی (<span>' . $row['duration'] . '</span>)</td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: rtl; text-align: right;"><span class="contract_numbering_text">بەندی دووەم: </span>هەردوو لایەن ڕێککەوتن وە ڕەزامەندن لەسەر کرێی مانگانەی (<span class="span_number">' . $price . '</span>) <span>' . $currencyLabel_kurdish . '</span></td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: rtl; text-align: right;"><span class="contract_numbering_text">بەندی سێیەم: </span>من لایەنی دووەم پابەندم بە پێدانی کرێی پێشەکی (<span class="span_number">' . $paid . '</span>) <span>' . $currencyLabel_kurdish . '</span> کە دەکاتە کرێی (<span>' . $row['paid_month'] . '</span>)</td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: rtl; text-align: right;"><span class="contract_numbering_text" >بەندی چوارەم: </span>دوای پێشەکی هەموو کات کرێیەکە بەم شێوەیە دەدرێت (<span>' . $pay_frequency_kurdish . '</span>) جارێک</td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: rtl; text-align: right;"><span class="contract_numbering_text">بەندی پێنجەم: </span>لایەنی دووەم پابەندە بە پێدانی بڕی (<span class="span_number">' . $security_deposit . '</span>) <span>' . $currencyLabel_kurdish . '</span> بە (<span>'. $type_kurdish .' '. $company_name . '</span>) وەکو دڵنیایی (تآمینات) تا کۆتایی وادەی هاتنی ئەم گرێبەستە</td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: rtl; text-align: right;"><span class="contract_numbering_text">بەندی شەشەم: </span>لایەنی دووەم پابەندە بە هێنانی کرێیەیکە لە رێککەوتی دیاریکراودا کە لەم گرێبەستە ئاماژەی پێکراوە بۆ (<span>'. $type_kurdish .' '. $company_name . '</span>)، بە پێچەوانەوە ئەگەر لە (5) ڕۆژ زیاتر دواکەوت لە وادەی خۆی دەبێت پابەند بێت بە پێدانی پێبژاردن (غرامە) بە لایەنی یەکەم بە بڕی (<span class="span_number">' . $late_payment_fine . '</span>) <span>' . $currencyLabel_kurdish . '</span> بۆ هەر ڕۆژێک دواکەوتن جگە لە کرێی مانگانە </td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: rtl; text-align: right;"><span class="contract_numbering_text">بەندی حەوتەم: </span>لایەنی دووەم پێویستە ئەم موڵکە بەکار بهێنێت تەنیا بە مەبەستی (<span>' . $row['realestate_use'] . '</span>) بە پێچەوانەوە بۆ هەر مەبەستێکی تر بەکاری بهێنێت پێویستە ئاگاداری (<span>'. $type_kurdish .' '. $company_name . '</span>) بکاتەوە یان ڕەزامەندی لایەنی یەکەم وەربگرێت بە نووسراوێک</td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: rtl; text-align: right;"><span class="contract_numbering_text">بەندی هەشتەم: </span>لایەنی دووەم بۆی نیە بە هیچ شێوەیەک ئەم موڵکە یان بەشێکی بە کرێ بداتەوە بە لایەنی تر</td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: rtl; text-align: right;"><span class="contract_numbering_text">بەندی نۆیەم: </span>لایەنی دووەم بۆی نیە هیچ جۆرە گۆڕانکاریەک لە ناوەوە یان دەرەوەی ئەم موڵکە بکات بەبێ ڕەزامەندی لایەنی یەکەم</td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: rtl; text-align: right;"><span class="contract_numbering_text">بەندی دەیەم: </span>لەکاتی تەواو بوونی گرێبەستەکە یان چۆڵکردنی ئەم موڵکە، لایەنی دووەم بۆی نیە داوای پارەی تێچووی گۆڕانکاریەکان بکاتەوە لە لایەنی یەکەم و دەبێت گۆڕانکاریەکان وەک خۆی جێ بهێلێت بۆ لایەنی یەکەم</td>
    </tr>
    <!--<tr>
        <td style="unicode-bidi: embed; direction: rtl; text-align: right;"><span class="contract_numbering_text">بەندی دەیەم: </span>لەکاتی تەواو بوونی گرێبەستەکە یان چۆڵکردنی ئەم موڵکە، لایەنی دووەم بۆی نیە داوای پارەی تێچووی گۆڕانکاریەکان بکاتەوە لە لایەنی یەکەم</td>
    </tr>-->
    <tr>
        <td style="unicode-bidi: embed; direction: rtl; text-align: right;"><span class="contract_numbering_text">بەندی یازدەهەم: </span>لایەنی دووەم بۆی نیە داوای کرێی دراو بکاتەوە پاش واژوو کردنی ئەم گرێبەستە بە هیچ شێوەیەک</td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: rtl; text-align: right;"><span class="contract_numbering_text">بەندی دوازدەهەم: </span>لایەنی دووەم ناتوانێت کلیلی ئەم موڵکە وەربگرێت بۆ هەر مەبەستێک تا ڕێپێدان لەلایەنی پەیوەندی دار یان ئاسایش وەرنەگرێت</td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: rtl; text-align: right;"><span class="contract_numbering_text">بەندی سێزدەهەم: </span>لایەنی یەکەم یان (<span>'. $type_kurdish .' '. $company_name . '</span>) بەرپرس نینە لە ڕوودانی هەر کارەساتێکی سروشتی یان هەر ئاگر کەوتنەوەیەک یان هەر ڕووداوێکی نەخوازراو</td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: rtl; text-align: right;"><span class="contract_numbering_text">بەندی چواردەهەم: </span>لەکاتی تەواو بوونی وادەی ئەم گرێبەستە ئەگەر لایەنی دووەم ئامادە نەبێت بە نوێکردنەوەی گرێبەست یان چۆڵکردنی موڵکەکە ئەوا ڕۆژانە بە بڕی (<span class="span_number">' . $late_payment_fine . '</span>) <span>' . $currencyLabel_kurdish . '</span>  غرامە بۆ هەر ڕۆژێک لەسەری دەکەوێت جگە لە کرێی مانگانە </td>
    </tr>
    <!--<tr>
        <td style="unicode-bidi: embed; direction: rtl; text-align: right;"><span class="contract_numbering_text">بەندی چواردەهەم: </span>هەموو ساڵێک لە بەرواری ١\٩ ئەم گرێبەستە نوێ دەکرێتەوە، ئەگەر لایەنی دووەم(کرێچی) پابەند نەبێت بە نوێکردنەوەی ئەم گرێبەستە یان چۆڵکردنی موڵکەکە ئەوا ڕاستەوخۆ کرێی مانگانەی دەبێتە (٨٠٠٠$) هەشت هەزار دۆلاری ئەمریکی</td>
    </tr>-->
    <tr>
        <td style="unicode-bidi: embed; direction: rtl; text-align: right;"><span class="contract_numbering_text">بەندی پازدەهەم: </span>پێدانی پارەی مانگانەی ئاو و کارەباو باجی ساڵانەی تابلۆ و خۆڵ و خاشاک و هەر خزمەتگوزاریەکی تر دەکەوێتە ئەستۆی لایەنی دووەم لە ماوەی ئەم گرێبەستە، وە لایەنی دووەم بەرپرسە لە پێدانی پارەی ئاو و کارەبای نیشتیمانی وە پێویستە سەردانی بەڕێوەبەرایەتی کارەبا بکات وە کۆپی پسوولەکە بدات بە (<span>'. $type_kurdish .' '. $company_name . '</span>)</td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: rtl; text-align: right;"><span class="contract_numbering_text">بەندی شازدەهەم: </span>لەسەر لایەنی دووەم پێویستە لایەنی یەکەم یان (<spa>'. $type_kurdish .' '. $company_name .  '</span>) ئاگادار بکاتەوە مانگێک پێش دەرچوون یان کۆتایی هاتنی گرێبەستەکە بە پێچەوانەوە دەبێت کرێی یەک مانگ بدات بە لایەنی یەکەم</td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: rtl; text-align: right;"><span class="contract_numbering_text">بەندی حەڤدەهەم: </span>ئەگەر لایەنی یەکەم داوای موڵکەکە بکاتەوە بە هەر هۆیەک بێت یان بیفرۆشێت ئەوا لایەنی دووەم دەتوانێت لە ناو موڵکەکە بمێنێتەوە تا تەواو بوونی وادەی گرێبەستەکە</td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: rtl; text-align: right;"><span class="contract_numbering_text">بەندی هەژدەهەم: </span>لەکاتی دروستبوونی هەر کێشەیەک لە نێوان لایەنی یەکەم و دووەم ئەوا (<span>'. $type_kurdish .' '. $company_name . '</span>) بەرپرس نیە بە پێچەوانەوە هاوکار دەبێت لەماوەی گرێبەستەکە بەپێی توانا</td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: rtl; text-align: right;"><span class="contract_numbering_text">بەندی نۆزدەهەم: </span>هەردوو لایەن پابەندن بە پێدانی کرێی نیو مانگ بە (<span>'. $type_kurdish .' '. $company_name . '</span>) لە بەرامبەر ڕێکخستنی ئەم گرێبەستە، وە هەر پاشگەزبوونەوەیەک لە هەر لایەنێک ڕووبدات ئەوا کرێی نیو مانگەکە دەبێتە مافی (<span>'. $type_kurdish .' '. $company_name . '</span>)، وە بە هیچ شێوەیەک ناگەڕێندرێتەوە</td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: rtl; text-align: right;"><span class="contract_numbering_text">بەندی بیستەم: </span>لەکاتی تەواو بوونی وادەی ئەم گرێبەستە بە ڕەزامەندی هەردوو لا وە بە نرخی ڕۆژ نوێدەکرێتەوە وە هەرلایەنێک پابەندە بە پێدانی کرێی نیو مانگ بە (<spa>'. $type_kurdish .' '. $company_name .  '</span>)</td>
    </tr>
    ';
    if(!empty($extra_clause)){
        echo '<tr id="conditional_row">
        <td style="unicode-bidi: embed; direction: rtl; text-align: right;"><span class="contract_numbering_text">بەندی بیست و یەکەم: </span><span id="c_extra_clause_value">' .$extra_clause. '</span></td>
    </tr>';
    } else {
        
    }
    echo '
    <tr>
        <td style="unicode-bidi: embed; direction: rtl; text-align: right;"><span class="contract_numbering_text">تێبینی: </span><span>' . nl2br($row['note']) . '</span></td>
    </tr>
</tbody>
</table>
     

<table class="contract_signature">
<tbody>
    <tr>
        <td class="tenant_name_signature" style="unicode-bidi: embed; direction: rtl; text-align: center;">لایەنی دووەم(کرێچی)</td>
        <td class="landlord_name_signature" style="unicode-bidi: embed; direction: rtl; text-align: center;">لایەنی یەکەم(خاوەن موڵک)</td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: rtl; text-align: center; padding-bottom: 40px;"><span>' . $row['tenant_name'] . '</span></td>
        <td style="unicode-bidi: embed; direction: rtl; text-align: center; padding-bottom: 40px;"><span>' . $row['landlord_name'] . '</span></td>
    </tr>
    <tr>
        <td colspan="2" class="c_contractor_name_value" style="unicode-bidi: embed; direction: rtl;">ڕێکخەری گرێبەست: <span>'. $type_kurdish .'  '. $company_name . '</span></td>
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
        <td colspan="2" class="c_title">عقد الآیجار ' .$external_contract_arabic. '</td>
    </tr>
    <tr>
        <td class="c_contract_number" style="unicode-bidi: embed; direction: rtl; text-align: right;">رقم العقد: <span>' . $row['contract_number'] . '</span></td>
        <td class="c_branch" style="unicode-bidi: embed; direction: rtl; text-align: right;">فرع: <span>' . $_SESSION['branch'] . '</span></td>
    </tr>
    <tr>
        <td class="c_date" style="unicode-bidi: embed; direction: rtl; text-align: right;">تاریخ العقد: <span>' . $row['date'] . '</span></td>
        <td></td>
    </tr>
    <tr>
        <td class="c_type" style="unicode-bidi: embed; direction: rtl; text-align: right;">نوع العقار: <span>' . $realestate_type_arabic . '</span></td>
        <td class="c_landlord_name" style="unicode-bidi: embed; direction: rtl; text-align: right;">الطرف الأول (صاحب الملک): <span>' . $row['landlord_name'] . '</span></td>
    </tr>
    <tr>
        <td class="c_area" style="unicode-bidi: embed; direction: rtl; text-align: right;">مساحة العقار: <span>' . $row['area'] . '</span> '.$translations["area_unit"].'</td>
        <td class="c_tenant_name" style="unicode-bidi: embed; direction: rtl; text-align: right;">الطرف الثاني (المؤجر): <span>' . $row['tenant_name'] . '</span></td>
    </tr>
    <tr>
        <td class="c_realestate_number" style="unicode-bidi: embed; direction: rtl; text-align: right;">رقم العقار: <span id="c_realestate_number_value" >' . $row['block_number'] . '\ ' . $row['realestate_number'] . '\ ' . $row['part_number'] . '</span></td>
        <td class="c_location" style="unicode-bidi: embed; direction: rtl; text-align: right;">مشروع - محلة: <span>' . $row['location'] . '</span></td>
    </tr>
    <tr>
        <td></td>
        <td class="c_condition" style="unicode-bidi: embed; direction: rtl; text-align: right;">حالة العقار: <span>' . $row['condition'] . '</span></td>
    </tr>
    <tr>
        <td class="c_end_date" style="unicode-bidi: embed; direction: rtl; text-align: right;">تاریخ انتهاء الأیجار: (<span>' . $row['end_date'] . '</span>)</td>
        <td class="c_start_date" style="unicode-bidi: embed; direction: rtl; text-align: right;">تاریخ بدء الأیجار: (<span>' . $row['start_date'] . '</span>)</td>
    </tr>
  </tbody>
</table>






<table class="contract_text_arabic">
<tbody>';
    if(!empty($extra_clause)){
        echo '
    <tr>
        <td class="contract_text_title" style="unicode-bidi: embed; direction: rtl;"> يتكون هذا العقد من (٢١) بندا اتفق عليه الطرفان:</td>
    </tr>
    ';
    } else {
        echo '<tr>
        <td class="contract_text_title" style="unicode-bidi: embed; direction: rtl;"> يتكون هذا العقد من (٢٠) بندا اتفق عليه الطرفان:</td>
    </tr>';
    }
    echo '
    <tr>
        <td style="unicode-bidi: embed; direction: rtl; text-align: right;"><span class="contract_numbering_text">البند الأول: </span>وافق الطرف الأول بأیجار هذا الملك للطرف الثاني لمدة (<span>' . $row['duration'] . '</span>)</td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: rtl; text-align: right;"><span class="contract_numbering_text">البند الثاني: </span>وافق الطرفان علی إیجار شهري قدرە (<span class="span_number">' . $price . '</span>) <span>' . $currencyLabel_arabic . '</span></td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: rtl; text-align: right;"><span class="contract_numbering_text">البند الثالث: </span>أنا الطرف الثاني ملتزم بدفع مقدمة الأیجار و قدرە (<span class="span_number">' . $paid . '</span>) <span>' . $currencyLabel_arabic . '</span> وذلك عن إیجار (<span>' . $row['paid_month'] . '</span>)</td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: rtl; text-align: right;"><span class="contract_numbering_text" >البند الرابع: </span>بعد دفع المقدمة یکون دفع الأیجار دائماً بهذا الشکل کل (<span>' . $pay_frequency_arabic . '</span>) مرة</td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: rtl; text-align: right;"><span class="contract_numbering_text">البند الخامس: </span>الطرف الثاني ملتزم بدفع مبلغ و قدرە (<span class="span_number">' . $security_deposit . '</span>) <span>' . $currencyLabel_arabic . '</span> الی (<span>'. $type_arabic .' '. $company_name_arabic . '</span>) کتأمینات حتی انتهاء مدة هذا العقد</td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: rtl; text-align: right;"><span class="contract_numbering_text">البند السادس: </span>الطرف الثاني ملتزم بجلب الأیجار في الموعد المحدد المذکور في هذا العقد الی (<span>'. $type_arabic .' '. $company_name_arabic . '</span>)، اذا تأخر الأیجار أکثر من (5) أیام من الموعد المقرر یجب دفع غرامة وقدرە (<span class="span_number">' . $late_payment_fine . '</span>) <span>' . $currencyLabel_arabic . '</span> الی الطرف الأول عن کل یوم تأخیر بالأضافة الی الأیجار الشهري </td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: rtl; text-align: right;"><span class="contract_numbering_text">البند السابع: </span>الطرف الثاني ملتزم أن یستعمل هذا العقار لغرض (<span>' . $row['realestate_use'] . '</span>) وبخلاف ذلك إذا أراد ان یستعمل هذە العقار لأي غرض أخر یجب أن یبلغ  (<span>'. $type_arabic .' '. $company_name_arabic . '</span>)أو أن یأخذ موافقة الطرف الأول کتابتةً</td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: rtl; text-align: right;"><span class="contract_numbering_text">البند الثامن: </span>لا یمکن للطرف الثاني أن یؤجر هذا العقار أو جزأً منها الی طرف ثالث</td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: rtl; text-align: right;"><span class="contract_numbering_text">البند التاسع: </span>لا یسمح للطرف الثاني أن یقوم بأی تغیرات أو ترمیمات لهذا الملك إلا بموافقة الطرف الأول</td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: rtl; text-align: right;"><span class="contract_numbering_text">البند العاشر: </span>لا یجوز للطرف الثاني مطالبة الطرف الأول بتعویض تکالیف التغیرات و الترمیمات وفي حالة إخلاء العقار یجب ترك التغیرات والترمیمات للطرف الأول بالکامل</td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: rtl; text-align: right;"><span class="contract_numbering_text">البند الحادي عشر: </span>بعد توقیع هذا العقد لایمکن للطرف الثاني أن یطلب بأعادة الأیجار المدفوع بأی شکل من الأشکال</td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: rtl; text-align: right;"><span class="contract_numbering_text">البند الثاني عشر: </span>لا یُسلم مفاتیح العقار للطرف الثاني إلا بعد جلب الموافقة من الأسایش</td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: rtl; text-align: right;"><span class="contract_numbering_text">البند الثالث عشر: </span>الطرف الأول أو  (<span>'. $type_arabic .'  '. $company_name_arabic . '</span>)غیر مسؤلة عن أی کارثة طبیعیة أو أي حریق أو أي حادث غیر مرغوب فیەِ</td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: rtl; text-align: right;"><span class="contract_numbering_text">البند الرابع عشر: </span>عند إنتهاء مدة هذا العقد، إذا الطرف الثاني لم یکون مستعداً لتجدید هذا العقد أو إخلاء العقار فسیتم تغریمة بمبلغ و قدرە (<span class="span_number">' . $late_payment_fine . '</span>) <span>' . $currencyLabel_arabic . '</span> یومیا بالأضافة الی الأیجار الشهری  </td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: rtl; text-align: right;"><span class="contract_numbering_text">البند الخامس عشر: </span>دفع أجور المیاه و الکهرباء و ضریبة الدخل السنوی ولافتات الأعلانات السنویة وأی خدمات اخری سیکون علی عاتق الطرف الثاني في مدة هذا العقد و یجب علیەِ مراجعة دائرة الکهرباء و إعطاء نسخة من الأیصال المدفوع الی (<span>'. $type_arabic .'  '. $company_name_arabic . '</span>) خلال مدة هذا العقد</td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: rtl; text-align: right;"><span class="contract_numbering_text">البند السادس عشر: </span>یجب علی الطرف الثاني إخطار الطرف الأول أو (<span>'. $type_arabic .'  '. $company_name_arabic . '</span>) قبل شهر من إخلاء العقار وإلا فعلیها دفع إیجار شهر واحد للطرف الاول</td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: rtl; text-align: right;"><span class="contract_numbering_text">البند السابع عشر: </span>اذا طالب الطرف الأول بالعقار لأی سبب من الأسباب أو قام ببیعة، فیمکن للطرف الثاني البقاء في العقار حتی انتهاء مدة هذا العقد</td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: rtl; text-align: right;"><span class="contract_numbering_text">البند الثامن عشر: </span>في حال حدوث أي نزاع بین الطرفین (<span>'. $type_arabic .'  '. $company_name_arabic . '</span>) لیست مسؤلة وبخلاف ذلک، فأنە سوف یساعد في حل النزاع خلال مدة هذا العقد وفقا لقدرتە</td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: rtl; text-align: right;"><span class="contract_numbering_text">البند التاسع عشر: </span>یلتزم الطرفان بدفع إیجار نصف شهر ل(<span>'. $type_arabic .'  '. $company_name_arabic . '</span>) مقابل تنظیم هذا العقد، وأي إنسحاب من أي الطرفین فأن إیجار نصف الشهر سیکون من حق  (<span>'. $type_arabic .'  '. $company_name_arabic . '</span>)ولا یرد بتاتاً</td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: rtl; text-align: right;"><span class="contract_numbering_text">البند العشرین: </span>في حال انتهاء مدة هذا العقد سیتم تجدید العقد بموافقة الطرفین و بسعر یوم التجدید و کل طرف ملزم بدفع مبلغ قدرە نصف إیجار شهر إلی (<span>'. $type_arabic .'  '. $company_name_arabic . '</span>)</td>
    </tr>
    ';
    if(!empty($extra_clause)){
        echo '<tr id="conditional_row">
        <td style="unicode-bidi: embed; direction: rtl; text-align: right;"><span class="contract_numbering_text">الحادية والعشرون: </span><span id="c_extra_clause_value">' .$extra_clause. '</span></td>
    </tr>';
    } else {
        
    }
    echo '
    <tr>
        <td style="unicode-bidi: embed; direction: rtl; text-align: right;"><span class="contract_numbering_text">ملاحطة: </span><span>' . nl2br($row['note']) . '</span></td>
    </tr>
</tbody>
</table>
     

<table class="contract_signature">
<tbody>
    <tr>
        <td class="tenant_name_signature" style="unicode-bidi: embed; direction: rtl; text-align: center;">الطرف الثاني (المؤجر)</td>
        <td class="landlord_name_signature" style="unicode-bidi: embed; direction: rtl; text-align: center;">الطرف الأول (صاحب الملک)</td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: rtl; text-align: center; padding-bottom: 40px;"><span>' . $row['tenant_name'] . '</span></td>
        <td style="unicode-bidi: embed; direction: rtl; text-align: center; padding-bottom: 40px;"><span>' . $row['landlord_name'] . '</span></td>
    </tr>
    <tr>
        <td colspan="2" class="c_contractor_name_value" style="unicode-bidi: embed; direction: rtl;">منظم العقد: <span>'. $type_arabic .'  '. $company_name_arabic . '</span></td>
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
        <td colspan="2" class="c_title">Lease contract ' .$external_contract_english. '</td>
    </tr>
    <tr>
        <td class="c_contract_number" style="unicode-bidi: embed; direction: ltr; text-align: left;">Contract Number: <span>' . $row['contract_number'] . '</span></td>
        <td class="c_branch" style="unicode-bidi: embed; direction: ltr; text-align: left;">Branch: <span>' . $_SESSION['branch'] . '</span></td>
    </tr>
    <tr>
        <td class="c_date" style="unicode-bidi: embed; direction: ltr; text-align: left;">Date: <span>' . $row['date'] . '</span></td>
        <td></td>
    </tr>
    <tr>
        <td class="c_landlord_name" style="unicode-bidi: embed; direction: ltr; text-align: left;">First party (landlord): <span>' . $row['landlord_name'] . '</span></td>
        <td class="c_type" style="unicode-bidi: embed; direction: ltr; text-align: left;">Property type: <span>' . $realestate_type_english . '</span></td>
    </tr>
    <tr>
        <td class="c_tenant_name" style="unicode-bidi: embed; direction: ltr; text-align: left;">Second party (tenant): <span>' . $row['tenant_name'] . '</span></td>
        <td class="c_area" style="unicode-bidi: embed; direction: ltr; text-align: left;">Property area: <span>' . $row['area'] . '</span> m2</td>
    </tr>
    <tr>
        <td class="c_location" style="unicode-bidi: embed; direction: ltr; text-align: left;">Project - neighbourhood: <span>' . $row['location'] . '</span></td>
        <td class="c_realestate_number" style="unicode-bidi: embed; direction: ltr; text-align: left;">Property Number: <span id="c_realestate_number_value" >' . $row['block_number'] . '\ ' . $row['realestate_number'] . '\ ' . $row['part_number'] . '</span></td>
    </tr>
    <tr>
        <td class="c_condition" style="unicode-bidi: embed; direction: ltr; text-align: left;">Property Condition: <span>' . $row['condition'] . '</span></td>
        <td></td>
    </tr>
    <tr>
        <td class="c_start_date" style="unicode-bidi: embed; direction: ltr; text-align: left;">Lease start date: (<span>' . $row['start_date'] . '</span>)</td>
        <td class="c_end_date" style="unicode-bidi: embed; direction: ltr; text-align: right;">Lease expiration date: (<span>' . $row['end_date'] . '</span>)</td>
    </tr>
  </tbody>
</table>






<table class="contract_text_english">
<tbody>';
    if(!empty($extra_clause)){
        echo '
    <tr>
        <td class="contract_text_title" style="unicode-bidi: embed; direction: ltr; text-align: left;">This agreement comprises 21 mutually agreed clauses between the involved parties:</td>
    </tr>
    ';
    } else {
        echo '<tr>
        <td class="contract_text_title" style="unicode-bidi: embed; direction: ltr; text-align: left;">This agreement comprises 20 mutually agreed clauses between the involved parties:</td>
    </tr>';
    }
    echo '
    <tr>
        <td style="unicode-bidi: embed; direction: ltr; text-align: left;"><span class="contract_numbering_text">1st clause: </span>The first party agreed to lease this property to the second party for a period of (<span>' . $row['duration'] . '</span>)</td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: ltr; text-align: left;"><span class="contract_numbering_text">2nd clause: </span>The two parties agreed to a monthly rent of (<span class="span_number">' . $price . '</span>) <span>' . $currencyLabel_english . '</span></td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: ltr; text-align: left;"><span class="contract_numbering_text">3rd clause: </span>Me as the second party, obligated to pay the advance rent and its amount is (<span class="span_number">' . $paid . '</span>) <span>' . $currencyLabel_english . '</span> This is for rent of (<span>' . $row['paid_month'] . '</span>)</td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: ltr; text-align: left;"><span class="contract_numbering_text" >4th clause: </span>After paying the advance, the rent payment will always be in this form (<span>' . $pay_frequency_english . '</span>) once</td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: ltr; text-align: left;"><span class="contract_numbering_text">5th clause: </span>The second party is obligated to pay an amount of (<span class="span_number">' . $security_deposit . '</span>) <span>' . $currencyLabel_english . '</span> to (<span>'. $company_name_english . ' '. $type_english .'</span>) as insurance until the end of the term of this contract</td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: ltr; text-align: left;"><span class="contract_numbering_text">6th clause: </span>The second party is committed to bringing the rent on the specified date mentioned in this contract To (<span>'. $company_name . ' '. $type_english .'</span>) if the rent is delayed by more than (5) days from the scheduled date, a fine must be paid in the amount of (<span class="span_number">' . $late_payment_fine . '</span>) <span>' . $currencyLabel_english . '</span> To the first party for each day of delay in addition to the monthly rent </td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: ltr; text-align: left;"><span class="contract_numbering_text">7th clause: </span>The second party is obligated to use this property for the purpose of (<span>' . $row['realestate_use'] . '</span>) Otherwise, if he wants to use this property for any other purpose, he must inform (<span>'. $company_name_english . ' '. $type_english .'</span>) Or to obtain the written consent of the first party</td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: ltr; text-align: left;"><span class="contract_numbering_text">8th clause: </span>The second party cannot rent this property or part of it to a third party</td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: ltr; text-align: left;"><span class="contract_numbering_text">9th clause: </span>The second party is not permitted to make any changes or repairs to this property. Except with the approval of the first party</td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: ltr; text-align: left;"><span class="contract_numbering_text">10th clause: </span>The second party may not demand that the first party compensate the costs of changes and renovations. In the event of vacating the property, changes and renovations must be left entirely to the first party</td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: ltr; text-align: left;"><span class="contract_numbering_text">11th clause: </span>After signing this contract, the second party cannot request a return of the rent paid in any form</td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: ltr; text-align: left;"><span class="contract_numbering_text">12th clause: </span>The keys to the property shall not be handed over to the second party except after obtaining approval from neighbourhood police station</td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: ltr; text-align: left;"><span class="contract_numbering_text">13th clause: </span>The first party or (<span>'. $company_name_english . ' '. $type_english .'</span>) is not responsible for any natural disaster, any fire, or any undesirable accident</td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: ltr; text-align: left;"><span class="contract_numbering_text">14th clause: </span>Upon the expiration of the term of this contract, if the second party is not willing to renew this contract or vacate the property, The second party will be fined an amount of (<span class="span_number">' . $late_payment_fine . '</span>) <span>' . $currencyLabel_english . '</span> daily in addition to the monthly rent</td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: ltr; text-align: left;"><span class="contract_numbering_text">15th clause: </span>Payment of water, electricity, annual income tax, and advertising banners and any other services will be the responsibility of the second party during the term of this contract, and the second party must visit the Electricity Department and give a copy of the receipt paid to (<span>'. $type_english .' '. $company_name_english . '</span>) during the term of this contract</td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: ltr; text-align: left;"><span class="contract_numbering_text">16th clause: </span>The second party must notify the first party or (<spa>'. $company_name_english .  ' '. $type_english .'</span>) one month before vacating the property, otherwise it must pay one month rent to the first party</td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: ltr; text-align: left;"><span class="contract_numbering_text">17th clause: </span>If the first party demands the property for any reason or to sale, the second party can remain in the property until the end of the term of this contract</td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: ltr; text-align: left;"><span class="contract_numbering_text">18th clause: </span>In the event of any dispute occurring between the two parties (<span>'. $company_name_english .  ' '. $type_english .'</span>) is not responsible. Otherwise, it will assist in resolving the dispute during the term of this contract according to its ability</td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: ltr; text-align: left;"><span class="contract_numbering_text">19th clause: </span>The two parties are committed to paying half a month’s rent to (<span>'. $company_name_english .  ' '. $type_english .'</span>) In exchange for organizing this contract, and any withdrawal from either party, the half-month’s rent will be entitled to (<span>'. $company_name_english .  ' '. $type_english .'</span>) and it will not be returned at all</td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: ltr; text-align: left;"><span class="contract_numbering_text">20th clause: </span>If the term of this contract expires, the contract will be renewed with the approval of both parties. At the price on the day of renewal, each party is obligated to pay an amount of half a month’s rent to (<span>'. $company_name_english .  ' '. $type_english .'</span>)</td>
    </tr>
    ';
    if(!empty($extra_clause)){
        echo '<tr id="conditional_row">
        <td style="unicode-bidi: embed; direction: ltr; text-align: left;"><span class="contract_numbering_text">21st clause: </span><span id="c_extra_clause_value">' .$extra_clause. '</span></td>
    </tr>';
    } else {
        
    }
    echo '
    <tr>
        <td style="unicode-bidi: embed; direction: ltr; text-align: left;"><span class="contract_numbering_text">note: </span><span>' . nl2br($row['note']) . '</span></td>
    </tr>
</tbody>
</table>
     

<table class="contract_signature">
<tbody>
    <tr>
        <td class="tenant_name_signature" style="unicode-bidi: embed; direction: ltr; text-align: center;">Second party (tenant)</td>
        <td class="landlord_name_signature" style="unicode-bidi: embed; direction: ltr; text-align: center;">First party (landlord)</td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: rtl; text-align: center; padding-bottom: 40px;"><span>' . $row['tenant_name'] . '</span></td>
        <td style="unicode-bidi: embed; direction: rtl; text-align: center; padding-bottom: 40px;"><span>' . $row['landlord_name'] . '</span></td>
    </tr>
    <tr>
        <td colspan="2" class="c_contractor_name_value" style="unicode-bidi: embed; direction: ltr;">Contract coordinator: <span>'. $company_name_english . ' '. $type_english .'</span></td>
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
              <li><a href='rent_contract_search.php'>گەڕانەوە</a></li>
              </ul>
         </div>

         <p class = 'error_message' style='unicode-bidi: embed; direction: rtl;'> ناتوانی گرێبەستی هەڵوەشاوە چاپ بکەیتەوە </p>


";
}

$conn->close();
?>
