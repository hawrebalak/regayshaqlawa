<?php
session_start();
date_default_timezone_set('Asia/Baghdad');
if (!isset($_SESSION['username']) || $_SESSION['contract_add'] !== 1) {
  header("Location: user_database.php");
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
    $type_kurdish =$row['type_kurdish'];
    $type_arabic =$row['type_arabic'];
}
mysqli_close($conn);

include_once 'languages.php';
$language = isset($_SESSION['language']) ? $_SESSION['language'] : 'KU';
$language = isset($_SESSION['language']) ? $_SESSION['language'] : 'KU';
if (isset($_GET['lang'])) {
    $language = ($_GET['lang'] === 'AR' || $_GET['lang'] === 'KU') ? $_GET['lang'] : 'KU';
    $_SESSION['language'] = $language;
}
$translations = $languages[$language];
?>

<!DOCTYPE html>
<html>
<head>
    <title><?php echo $translations['sell']; ?></title>
    <?php require_once('css/css_version.php'); ?>
  <link rel="stylesheet" href="css/sell_contract_style.css?v=<?php echo $css_version; ?>">
  <meta charset="UTF-8">
  
</head>


<body>
<div class="header">
    <h1><?php echo $translations['sell']; ?></h1>
</div>
    
<ul class="navbar">
    <li><a href="logout.php"><?php echo $translations['logout']; ?></a></li>
    <li><a href="user_database.php"><?php echo $translations['back']; ?></a></li>
    <li><a href="#" onclick="checkInput(); return false;"><?php echo $translations['print']; ?></a></li>
</ul> 

<form class="sell_form" id="sell_contract_form" action="sell_contract_save.php" method="POST">

<table class="sell_contract_table">
        <tbody>
            <tr>
                <td class="money_type"><select id="usd_iqd" name="usd_iqd" onchange="handleCurrencyChange()">
                        <option value="" disabled selected hidden><?php echo $translations['choose_currency']; ?></option>
                        <option value="usd"><?php echo $translations['usd']; ?></option>
                        <option value="iqd"><?php echo $translations['iqd']; ?></option>
                    </select>
                </td>
                <td><input type="text" name="location" placeholder="<?php echo $translations['location']; ?>" id="location" autocomplete="off" onkeydown="javascript:if (event.keyCode == 13) document.getElementById('block_number').focus()" style="unicode-bidi: embed; direction: rtl;"></td>
                <td><input type="text" name="seller_name" placeholder="<?php echo $translations['seller_name']; ?>" id="seller_name" autocomplete="off" onkeydown="javascript:if (event.keyCode == 13) document.getElementById('seller_national_id_number').focus()" style="unicode-bidi: embed; direction: rtl;"></td>
            </tr>
            <tr>
                <td><input type="text" name="price" id="price" oninput="this.value = this.value.replace(/[^0-9]/g, '');" autocomplete="off" onkeydown="javascript:if (event.keyCode == 13) document.getElementById('paid').focus()"></td>
                <td class="type"><select name="type" id="type" onchange="handleChange(this)">
                    <option value="" disabled selected hidden><?php echo $translations['type']; ?></option>
                    <option value="<?php echo $translations['house']; ?>"><?php echo $translations['house']; ?></option>
                    <option value="<?php echo $translations['apartment']; ?>"><?php echo $translations['apartment']; ?></option>
                    <option value="<?php echo $translations['land']; ?>"><?php echo $translations['land']; ?></option>
                    <option value="<?php echo $translations['shop']; ?>"><?php echo $translations['shop']; ?></option>
                    <option value="<?php echo $translations['building']; ?>"><?php echo $translations['building']; ?></option>
                    <option value="<?php echo $translations['farm']; ?>"><?php echo $translations['farm']; ?></option>
                    <option value="<?php echo $translations['other']; ?>"><?php echo $translations['other']; ?></option>
                    </select></td>
                <td><input type="text" name="seller_national_id_number" id="seller_national_id_number" placeholder="<?php echo $translations['seller_national_id']; ?>" autocomplete="off" onkeydown="javascript:if (event.keyCode == 13) document.getElementById('seller_phone_number').focus()" style="unicode-bidi: embed; direction: rtl;"></td>
            </tr>
            <tr>
                <td><input type="text" name="paid" oninput="this.value = this.value.replace(/[^0-9]/g, '');" id="paid" autocomplete="off" onkeydown="javascript:if (event.keyCode == 13) document.getElementById('cancelation_fine').focus()"></td>
                <td><input type="text" name="custom_text" id="custom_text" style="display: none;" placeholder="<?php echo $translations['type_other']; ?>" autocomplete="off" style="unicode-bidi: embed; direction: rtl;"></td>
                <td><input type="text" name="seller_phone_number" id="seller_phone_number" placeholder="<?php echo $translations['seller_phone_number']; ?>" autocomplete="off" onkeydown="javascript:if (event.keyCode == 13) document.getElementById('buyer_name').focus()" oninput="this.value = this.value.replace(/[^0-9]/g, '')"></td>
            </tr>
            <tr>
                <td><input type="text" name="cancelation_fine" oninput="this.value = this.value.replace(/[^0-9]/g, '');" id="cancelation_fine" autocomplete="off" onkeydown="javascript:if (event.keyCode == 13) document.getElementById('late_payment_fine').focus()"></td>
                <td><input type="text" name="block_number" placeholder="<?php echo $translations['block_number']; ?>" id=block_number autocomplete="off" onkeydown="javascript:if (event.keyCode == 13) document.getElementById('part_number').focus()" style="unicode-bidi: embed; direction: rtl;"></td>
                <td><input type="text" name="buyer_name" placeholder="<?php echo $translations['buyer_name']; ?>" id="buyer_name" autocomplete="off" onkeydown="javascript:if (event.keyCode == 13) document.getElementById('buyer_national_id_number').focus()" style="unicode-bidi: embed; direction: rtl;"></td>
            </tr>
            <tr>
                <td><input type="text" name="late_payment_fine" oninput="this.value = this.value.replace(/[^0-9]/g, '');" id="late_payment_fine" autocomplete="off"></td>
                <td><input type="text" name="part_number" placeholder="<?php echo $translations['part_number']; ?>" id=part_number autocomplete="off" onkeydown="javascript:if (event.keyCode == 13) document.getElementById('realestate_number').focus()" style="unicode-bidi: embed; direction: rtl;"></td>
                <td><input type="text" name="buyer_national_id_number" id="buyer_national_id_number" placeholder="<?php echo $translations['buyer_national_id']; ?>" autocomplete="off" onkeydown="javascript:if (event.keyCode == 13) document.getElementById('buyer_phone_number').focus()" style="unicode-bidi: embed; direction: rtl;"></td>
            </tr>
            <tr>
                <td></td>
                <td><input type="text" name="realestate_number" placeholder="<?php echo $translations['realestate_number']; ?>" id=realestate_number autocomplete="off" onkeydown="javascript:if (event.keyCode == 13) document.getElementById('area').focus()" style="unicode-bidi: embed; direction: rtl;"></td>
                <td><input type="text" name="buyer_phone_number" id="buyer_phone_number" placeholder="<?php echo $translations['buyer_phone_number']; ?>" autocomplete="off" onkeydown="javascript:if (event.keyCode == 13) document.getElementById('lawyer_name').focus()" oninput="this.value = this.value.replace(/[^0-9]/g, '')"></td>
            
            </tr>
            <tr>
                <td><span class = 'span_input_title'><?php echo $translations['providing_date']; ?></span><br><input type="date" name="providing_date" id="providing_date" ></td>
                <td><input type="text" name="area" placeholder="<?php echo $translations['area']; ?>" id=area autocomplete="off" oninput="this.value = this.value.replace(/[^0-9]/g, '');" onkeydown="javascript:if (event.keyCode == 13) document.getElementById('price').focus()" style="unicode-bidi: embed; direction: rtl;"></td>
                <td><input type="text" name="lawyer_name" placeholder="<?php echo $translations['lawyer_name']; ?>" id="lawyer_name" autocomplete="off" onkeydown="javascript:if (event.keyCode == 13) document.getElementById('location').focus()"></td>
            </tr>
            <tr>
                <td><span class = 'span_input_title'><?php echo $translations['external_contract_checkbox']; ?></span><br>
                <input style="margin: 0px; width: 25px; height: 25px; border: 2px solid black;" type="checkbox" id="externalContractCheckbox" name = "external_contract" value = '1'>
                </td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td colspan="3" class="note"><textarea name="extra_clause" id="extra_clause" placeholder="<?php echo $translations['extra_clause']; ?>" autocomplete="off" style="unicode-bidi: embed; direction: rtl;"></textarea></td>
            </tr>
            <tr>
                <td colspan="3" class="note"><textarea name="note" id="note" placeholder="<?php echo $translations['note']; ?>" autocomplete="off" style="unicode-bidi: embed; direction: rtl;"></textarea></td>
            </tr>
        </tbody>
    </table>
</form>
    
    
<?php if ($language === 'KU'){
echo '
<div class="contract_show">
<table class="contract_header">
<tbody>
    <tr>
        <td colspan="2" class="c_title">'.$translations["sell"].'</td>
    </tr>
    <tr>
        <td class="c_contract_number" >:ژمارەی گرێبەست</td>
        <td class="c_branch" style="unicode-bidi: embed; direction: rtl; text-align: right;">لقی: <span>'.$_SESSION["branch"].'</span></td>
    </tr>
    <tr>
        <td class="c_date" style="unicode-bidi: embed; direction: rtl; text-align: right;">بەرواری گرێبەست: <span id="c_date_value">'.$currentDate = date("Y-m-d").' '.$currentDate.'</span></td>
        <td></td>
    </tr>
    <tr>
        <td class="c_type" style="unicode-bidi: embed; direction: rtl; text-align: right;">جۆری موڵک: <span id="c_type_value"></span></td>
        <td class="c_seller_name" style="unicode-bidi: embed; direction: rtl; text-align: right;">لایەنی یەکەم(فرۆشیار): <span id="c_seller_name_value_1"></span></td>
    </tr>
    <tr>
        <td class="c_area" style="unicode-bidi: embed; direction: rtl; text-align: right;">ڕووبەری موڵک: <span id="c_area_value"></span> '.$translations["area_unit"].'</td>
        <td class="c_buyer_name" style="unicode-bidi: embed; direction: rtl; text-align: right;">لایەنی دووەم(کڕیار): <span id="c_buyer_name_value_1"></span></td>
    </tr>
    <tr>
        <td class="c_realestate_number" style="unicode-bidi: embed; direction: rtl; text-align: right;">ژمارەی موڵک: <span id="c_block_number_value"></span>\<span id="c_realestate_number_value"></span>\<span id="c_part_number_value"></span></td>
        <td class="c_location" style="unicode-bidi: embed; direction: rtl; text-align: right;">پڕۆژە_گەڕەک: <span id="c_location_value"></span></td>
    </tr>
  </tbody>
</table>


<table class="contract_text">
<tbody>
    <tr>
        <td class="contract_text_title" style="unicode-bidi: embed; direction: rtl;"> ئەم گرێبەستە پێک دێت لە (١٠) بەند کە هەردوو لا لەسەری ڕێککەوتن:</td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: rtl;"><span class="contract_numbering_text">بەندی یەکەم: </span>من لایەنی یەکەم ڕەزامەندم بە فرۆشتنی ئەم موڵکەی لەسەرەوە ئاماژەی پێکراوە بە لایەنی دووەم بە بڕی (<span id="c_price_value_1"></span>)  <span id="c_money_type_value_1"></span></td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: rtl;"><span class="contract_numbering_text">بەندی دووەم: </span>من لایەنی دووەم ڕەزامەندم بە کڕینی ئەم موڵکەی لەسەرەوە ئاماژەی پێکراوە لە لایەنی یەکەم بە بڕی (<span id="c_price_value_2"></span>) <span id="c_money_type_value_2"></span></td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: rtl;"><span class="contract_numbering_text">بەندی سێیەم: </span>من لایەنی یەکەم بڕی (<span id="c_paid_value"></span>) <span id="c_money_type_value_3"></span> وەرم گرت لەکاتی واژۆکردنی ئەم گرێبەستە</td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: rtl;"><span class="contract_numbering_text" >بەندی چوارەم: </span>لەسەر لایەنی یەکەم پێویستە ئەم موڵکە رادەستی لایەنی دووەم بکات تا ڕێککەوتی (<span id="c_providing_date_value" style="white-space: nowrap;"></span>)  </td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: rtl;"><span class="contract_numbering_text">بەندی پێنجەم: </span>ئەگەر هاتوو لایەنی یەکەم ئەم موڵکەی رادەستی لایەنی دووەم نەکرد لەکاتی دیاریکراو دا ئەوا دەبێت پابەند بێت بە پێدانی بڕی (<span id="c_late_payment_fine_value"></span>) <span id="c_money_type_value_4"></span> وەکو پێببژاردن(غرامە) بۆ هەر ڕۆژێک دواکەوتن</td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: rtl;"><span class="contract_numbering_text">بەندی شەشەم: </span>ئەگەر هاتوو هەر لایەنێک پاشگەزبێتەوە بە هەرهۆیەک لەم گرێبەستە دەبێت پابەند بێت بە پێدانی بڕی (<span id="c_cancelation_fine_value"></span>) <span id="c_money_type_value_5"></span> وەکو پێبژاردن(غرامە) بە لایەنەکەی دیکە بەبێ ئاگادارکردنەوەی لایەنی فەرمی</td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: rtl;"><span class="contract_numbering_text">بەندی حەوتەم: </span>ڕسوماتی فرۆشتن و گواستنەوە و جیاکردنەوە و یەکخستن و ڕاستکردنەوە و باجی خانووبەرە لەسەر لایەنی یەکەمە بیدات بە پێی یاسا ئەگەر تاپۆ بوو، وە ئەگەر تاپۆ نەبوو ئەوا لایەنی یەکەم و دووەم پابەندن بە پێدانی بڕی پارەی بەناو کردن</td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: rtl;"><span class="contract_numbering_text">بەندی هەشتەم: </span>رسوماتی کەشف و تۆماری عقاری دەکەوێتە سەر لایەنی دووەم بەپێی یاسا ئەگەر موڵکەکە تاپۆ بوو، وە ئەگەر تاپۆ نەبوو ئەوا لایەنی یەکەم و دووەم پابەندن بە پێدانی بڕی پارەی بەناوکردن</td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: rtl;"><span class="contract_numbering_text">بەندی نۆیەم: </span>لەسەر لایەنی یەکەم پێویستە دەسەڵات بدات بە بریکارنامەی تایبەت بەم مولکە لە فەرمانگەی دادنووس بە پارێزەر (<span id="c_lawyer_name_value"></span>) بە مەبەستی راییکردنی مامەلەکانی بەناوکردنی ئەم مولکە لە بەرێوەبەرایەتی خانووبەرە لۆ لایەنی دووەم</td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: rtl;"><span class="contract_numbering_text">بەندی دەیەم: </span>هەردوو لایەن پابەندن بە پێدانی ڕێژەی 1% لە نرخی ئەم مولکەی لەسەرەوە ئاماژەی پێکراوە بە ('.$type_kurdish.' '.$company_name.') لە بەرامبەر فرۆشتنی ئەم مولکە، وە هەر پاشگەزبوونەوەیەک لە هەر لایەنێک رووبدات بە هەر هۆیەک رێژەی 1% ناگەڕێتەوە بە هیچ شێوەیەک ئەبێتە مافی ('.$type_kurdish.' '.$company_name.')</td>
    </tr>
    <tr id="conditional_row">
        <td style="unicode-bidi: embed; direction: rtl; text-align: right;"><span class="contract_numbering_text">بەندی یازدەهەم: </span><span id="c_extra_clause_value"></span></td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: rtl; text-align: right;"><span class="contract_numbering_text">تێبینی: </span><span id="c_note_value"></span></td>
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
        <td style="unicode-bidi: embed; direction: rtl; text-align: center; padding-bottom: 40px;"><span id="c_buyer_name_value_2"></span></td>
        <td style="unicode-bidi: embed; direction: rtl; text-align: center; padding-bottom: 40px;"><span id="c_seller_name_value_2"></span></td>
    </tr>
    <tr>
        <td colspan="2" class="c_contractor_name_value" style="unicode-bidi: embed; direction: rtl;">ڕێکخەری گرێبەست: '.$type_kurdish.' '.$company_name.'</td>
    </tr>
    <tr>
        <td colspan="2" class="c_contractor_name_value">'.$_SESSION['username_kurdish'].'</td>
    </tr>
    <tr>
        <td colspan="2" class="c_contractor_phone_number_value">'.$_SESSION["contractor_phone_number"].'</td>
    </tr>
</tbody>
</table>
</div> 
'; } else {
    echo '
<div class="contract_show">
<table class="contract_header">
<tbody>
    <tr>
        <td colspan="2" class="c_title">'.$translations["sell"].'</td>
    </tr>
    <tr>
        <td class="c_contract_number" >:رقم العقد</td>
        <td class="c_branch" style="unicode-bidi: embed; direction: rtl; text-align: right;">فرع: <span>'.$_SESSION["branch"].'</span></td>
    </tr>
    <tr>
        <td class="c_date" style="unicode-bidi: embed; direction: rtl; text-align: right;">التاریخ: <span id="c_date_value">'.$currentDate = date("Y-m-d").' '.$currentDate.'</span></td>
        <td></td>
    </tr>
    <tr>
        <td class="c_type" style="unicode-bidi: embed; direction: rtl; text-align: right;">نوع العقار: <span id="c_type_value"></span></td>
        <td class="c_seller_name" style="unicode-bidi: embed; direction: rtl; text-align: right;">الطرف الاول(البائع): <span id="c_seller_name_value_1"></span></td>
    </tr>
    <tr>
        <td class="c_area" style="unicode-bidi: embed; direction: rtl; text-align: right;">مساحة العقار: <span id="c_area_value"></span> '.$translations["area_unit"].'</td>
        <td class="c_buyer_name" style="unicode-bidi: embed; direction: rtl; text-align: right;">الطرف الثانی(المشتری): <span id="c_buyer_name_value_1"></span></td>
    </tr>
    <tr>
        <td class="c_realestate_number" style="unicode-bidi: embed; direction: rtl; text-align: right;">رقم العقار: <span id="c_block_number_value"></span>\<span id="c_realestate_number_value"></span>\<span id="c_part_number_value"></span></td>
        <td class="c_location" style="unicode-bidi: embed; direction: rtl; text-align: right;">مشروع-حی: <span id="c_location_value"></span></td>
    </tr>
  </tbody>
</table>


<table class="contract_text">
<tbody>
    <tr>
        <td class="contract_text_title" style="unicode-bidi: embed; direction: rtl;">يتكون هذا العقد من 10 بندا اتفق عليه الطرفان:</td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: rtl;"><span class="contract_numbering_text">البند الاول: </span>وافق الطرف الاول ببیع العقار المذکور اعلاە للطرف الثانی بمبلغ قدرە (<span id="c_price_value_1"></span>) <span id="c_money_type_value_1"></span></td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: rtl;"><span class="contract_numbering_text">البند الثانی: </span>وافق الطرف الثانی بشراء العقار المذکور اعلاە من الطرف الاول بمبلغ قدرە (<span id="c_price_value_2"></span>) <span id="c_money_type_value_2"></span></td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: rtl;"><span class="contract_numbering_text">البند الثالث: </span>استلم الطرف الاول مبلغاوقدرە (<span id="c_paid_value"></span>) <span id="c_money_type_value_3"></span> مع توقیع هذ العقد</td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: rtl;"><span class="contract_numbering_text" >البند الرابع: </span>یتعهد الطرف الاول بتسلیم العقار للطرف الثانی فی تاریخ (<span id="c_providing_date_value" style="white-space: nowrap;"></span>)  </td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: rtl;"><span class="contract_numbering_text">البند الخامس: </span> فی حال غدم تسلیم العقار من قبل الطرف الاول فی الموعد المحدد علیە الالتزام بدفع غرامة وقدرە (<span id="c_late_payment_fine_value"></span>) <span id="c_money_type_value_4"></span> للطرف الثانی عن کل یوم تأخیر</td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: rtl;"><span class="contract_numbering_text">البند السادس: </span> اذا تراجع احد الطرفین عن العقد بأی سبب کان علیە دفع مبلغ (<span id="c_cancelation_fine_value"></span>) <span id="c_money_type_value_5"></span> للطرف الاخر</td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: rtl;"><span class="contract_numbering_text">البند السابع: </span>مصاریف رسومات البیع و التحویل والفرز و الدمج و التصحیح و ضریبە العقار غلی الطرف الاول حسب القانون اذا کان العقار طابو، فی حال عدم وجود طابو للعقار یقع المصاریف علی عاتق الطرفین</td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: rtl;"><span class="contract_numbering_text">البند الثامن: </span>مصاریف رسومات الکشف والتسجیل العقاری علی الطرف الثانی اذا کان العقار طابو، فی حال عدم وجود طابو للعقار یقع المصاریف علی الطرفین مناصفە</td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: rtl;"><span class="contract_numbering_text">البند التاسع: </span>لعلی الطرف الاول ان یعطي الصلاحیة للوکیل (<span id="c_lawyer_name_value"></span>) عن طریق وکالة خاصة بهاذا العقار صادرة من احدی دوائر العدلیة لغرض تمشیة المعاملات و التسجیل فی دائرة التسجیل العقاری للطرف الثانی</td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: rtl;"><span class="contract_numbering_text">البند العاشر: </span>یلتزم کلا الطرفین بدفع مبلغ ١% من قیمة هذا العقار ل ('.$type_arabic.' '.$company_name_arabic.') قبال تنظیم هذا العقد و ای تراجع من ای طرف و بأی سبب المبلغ ١% لن یرجع ویکون حق من حقوق ('.$type_arabic.' '.$company_name_arabic.')</td>
    </tr>
    <tr id="conditional_row">
        <td style="unicode-bidi: embed; direction: rtl; text-align: right;"><span class="contract_numbering_text">البند الحادي عشر: </span><span id="c_extra_clause_value"></span></td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: rtl; text-align: right;"><span class="contract_numbering_text">الملاحظة: </span><span id="c_note_value"></span></td>
    </tr>
</tbody>
</table>
     

<table class="contract_signature">
<tbody>
    <tr>
        <td class="c_buyer_name_signature" style="unicode-bidi: embed; direction: rtl; text-align: right;">الطرف الثانی(المشتری)</td>
        <td class="c_seller_name_signature" style="unicode-bidi: embed; direction: rtl; text-align: right;">الطرف الاول(البائع)</td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: rtl; text-align: center; padding-bottom: 40px;"><span id="c_buyer_name_value_2"></span></td>
        <td style="unicode-bidi: embed; direction: rtl; text-align: center; padding-bottom: 40px;"><span id="c_seller_name_value_2"></span></td>
    </tr>
    <tr>
        <td colspan="2" class="c_contractor_name_value" style="unicode-bidi: embed; direction: rtl;">منسق العقد: '.$type_arabic.' '.$company_name_arabic.'</td>
    </tr>
    <tr>
        <td colspan="2" class="c_contractor_name_value">'.$_SESSION['username_kurdish'].'</td>
    </tr>
    <tr>
        <td colspan="2" class="c_contractor_phone_number_value">'.$_SESSION["contractor_phone_number"].'</td>
    </tr>
</tbody>
</table>
</div> 
';
}

?>

<script>

window.onload = function() {
    handleCurrencyChange();
    updateConditionalRow();
};

function handleCurrencyChange() {
    var currencySelect = document.getElementById("usd_iqd");
    var price_input = document.getElementById("price");
    var paid_input = document.getElementById("paid");
    var late_payment_fine_input = document.getElementById("late_payment_fine");
    var cancelation_fine_input = document.getElementById("cancelation_fine");
    
    var money_1TypeSpan = document.getElementById("c_money_type_value_1");
    var money_2TypeSpan = document.getElementById("c_money_type_value_2");
    var money_3TypeSpan = document.getElementById("c_money_type_value_3");
    var money_4TypeSpan = document.getElementById("c_money_type_value_4");
    var money_5TypeSpan = document.getElementById("c_money_type_value_5");
    
    var selectedCurrency = currencySelect.value;

    if (selectedCurrency === "usd") {
        money_1TypeSpan.textContent = "<?php echo $translations['usd_text']; ?>";
        money_2TypeSpan.textContent = "<?php echo $translations['usd_text']; ?>";
        money_3TypeSpan.textContent = "<?php echo $translations['usd_text']; ?>";
        money_4TypeSpan.textContent = "<?php echo $translations['usd_text']; ?>";
        money_5TypeSpan.textContent = "<?php echo $translations['usd_text']; ?>";
        
        price_input.placeholder = "($) <?php echo $translations['sell_price']; ?>";
        price_input.setAttribute("data-type", "usd");
        price_input.value = "";

        paid_input.placeholder = "($) <?php echo $translations['sell_paid']; ?>";
        paid_input.setAttribute("data-type", "usd");
        paid_input.value = "";

        late_payment_fine_input.placeholder = "($) <?php echo $translations['late_payment_fine']; ?>";
        late_payment_fine_input.setAttribute("data-type", "usd");
        late_payment_fine_input.value = "";
        
        cancelation_fine_input.placeholder = "($) <?php echo $translations['cancelation_fine']; ?>";
        cancelation_fine_input.setAttribute("data-type", "usd");
        cancelation_fine_input.value = "";
        
    } else if (selectedCurrency === "iqd") {
        money_1TypeSpan.textContent = "<?php echo $translations['iqd_text']; ?>";
        money_2TypeSpan.textContent = "<?php echo $translations['iqd_text']; ?>";
        money_3TypeSpan.textContent = "<?php echo $translations['iqd_text']; ?>";
        money_4TypeSpan.textContent = "<?php echo $translations['iqd_text']; ?>";
        money_5TypeSpan.textContent = "<?php echo $translations['iqd_text']; ?>";
        
        price_input.placeholder = "<?php echo $translations['sell_price']; ?> (<?php echo $translations['iqd']; ?>)";
        price_input.setAttribute("data-type", "iqd");
        price_input.value = "";

        paid_input.placeholder = "<?php echo $translations['sell_paid']; ?> (<?php echo $translations['iqd']; ?>)";
        paid_input.setAttribute("data-type", "iqd");
        paid_input.value = "";

        late_payment_fine_input.placeholder = "<?php echo $translations['late_payment_fine']; ?> (<?php echo $translations['iqd']; ?>)";
        late_payment_fine_input.setAttribute("data-type", "iqd");
        late_payment_fine_input.value = "";
        
        cancelation_fine_input.placeholder = "<?php echo $translations['cancelation_fine']; ?> (<?php echo $translations['iqd']; ?>)";
        cancelation_fine_input.setAttribute("data-type", "iqd");
        cancelation_fine_input.value = "";
    }
}

function updateConditionalRow() {
        var extraClauseValue = document.getElementById("extra_clause").value;
        var conditionalRow = document.getElementById("conditional_row");

        if (extraClauseValue.trim() !== "") {
            document.getElementById("c_extra_clause_value").innerText = extraClauseValue;
            conditionalRow.style.display = "table-row"; // Display the row
        } else {
            conditionalRow.style.display = "none";
        }
    }
    document.getElementById("extra_clause").addEventListener("input", updateConditionalRow);


function validateInput() {
    var priceInput = document.getElementById("price");
    var paidInput = document.getElementById("paid");
    var cancelation_fineInput = document.getElementById("cancelation_fine");
    var latepaymentfineInput = document.getElementById("late_payment_fine");

    priceInput.addEventListener("input", function() {
        var inputValue = priceInput.value;
        inputValue = inputValue.replace(/[^0-9]/g, "");
        priceInput.value = inputValue === "" ? "" : inputValue;
    });

    paidInput.addEventListener("input", function() {
        var inputValue = paidInput.value;
        inputValue = inputValue.replace(/[^0-9]/g, "");
        paidInput.value = inputValue === "" ? "" : inputValue;
    });

    cancelation_fineInput.addEventListener("input", function() {
        var inputValue = cancelation_fineInput.value;
        inputValue = inputValue.replace(/[^0-9]/g, "");
        cancelation_fineInput.value = inputValue === "" ? "" : inputValue;
    });

    latepaymentfineInput.addEventListener("input", function() {
        var inputValue = latepaymentfineInput.value;
        inputValue = inputValue.replace(/[^0-9]/g, "");
        latepaymentfineInput.value = inputValue === "" ? "" : inputValue;
    });
}




</script>

<script>
const sellerInputField = document.getElementById('seller_name');
const seller_name_1SpanElement = document.getElementById('c_seller_name_value_1');
const seller_name_2SpanElement = document.getElementById('c_seller_name_value_2');

const buyerInputField = document.getElementById('buyer_name');
const buyer_name_1SpanElement = document.getElementById('c_buyer_name_value_1');
const buyer_name_2SpanElement = document.getElementById('c_buyer_name_value_2');

const locationInputField = document.getElementById('location');
const locationSpanElement = document.getElementById('c_location_value');

const typeInputField = document.getElementById('type');
const typeSpanElement = document.getElementById('c_type_value');

const realestate_numberInputField = document.getElementById('realestate_number');
const realestate_numberSpanElement = document.getElementById('c_realestate_number_value');

const part_numberInputField = document.getElementById('part_number');
const part_numberSpanElement = document.getElementById('c_part_number_value');

const block_numberInputField = document.getElementById('block_number');
const block_numberSpanElement = document.getElementById('c_block_number_value');

const areaInputField = document.getElementById('area');
const areaSpanElement = document.getElementById('c_area_value');

const priceInputField = document.getElementById('price');
const price_1SpanElement = document.getElementById('c_price_value_1');
const price_2SpanElement = document.getElementById('c_price_value_2');

const paidInputField = document.getElementById('paid');
const paidSpanElement = document.getElementById('c_paid_value');

const cancelation_fineInputField = document.getElementById('cancelation_fine');
const cancelation_fineSpanElement = document.getElementById('c_cancelation_fine_value');

const late_payment_fineInputField = document.getElementById('late_payment_fine');
const late_payment_fineSpanElement = document.getElementById('c_late_payment_fine_value');

const providing_dateInputField = document.getElementById('providing_date');
const providing_dateSpanElement = document.getElementById('c_providing_date_value');

const laywer_nameInputField = document.getElementById('lawyer_name');
const laywer_nameSpanElement = document.getElementById('c_lawyer_name_value');

const noteInputField = document.getElementById('note');
const noteSpanElement = document.getElementById('c_note_value');

const extra_clauseInputField = document.getElementById('extra_clause');
const extra_clauseSpanElement = document.getElementById('c_extra_clause_value');

sellerInputField.addEventListener('input', function() {
  seller_name_1SpanElement.textContent = sellerInputField.value;
  seller_name_2SpanElement.textContent = sellerInputField.value;
});

buyerInputField.addEventListener('input', function() {
  buyer_name_1SpanElement.textContent = buyerInputField.value;
  buyer_name_2SpanElement.textContent = buyerInputField.value;
});

locationInputField.addEventListener('input', function() {
  locationSpanElement.textContent = locationInputField.value;
});

typeInputField.addEventListener('input', function() {
  typeSpanElement.textContent = typeInputField.value;
});

realestate_numberInputField.addEventListener('input', function() {
  realestate_numberSpanElement.textContent = realestate_numberInputField.value;
});

part_numberInputField.addEventListener('input', function() {
  part_numberSpanElement.textContent = part_numberInputField.value;
});

block_numberInputField.addEventListener('input', function() {
  block_numberSpanElement.textContent = block_numberInputField.value;
});

areaInputField.addEventListener('input', function() {
  areaSpanElement.textContent = areaInputField.value;
});

priceInputField.addEventListener('input', function() {
  price_1SpanElement.textContent = priceInputField.value;
  price_2SpanElement.textContent = priceInputField.value;
});

paidInputField.addEventListener('input', function() {
  paidSpanElement.textContent = paidInputField.value;
});
cancelation_fineInputField.addEventListener('input', function() {
  cancelation_fineSpanElement.textContent = cancelation_fineInputField.value;
});

late_payment_fineInputField.addEventListener('input', function() {
  late_payment_fineSpanElement.textContent = late_payment_fineInputField.value;
});
providing_dateInputField.addEventListener('input', function() {
  providing_dateSpanElement.textContent = providing_dateInputField.value;
});

laywer_nameInputField.addEventListener('input', function() {
  laywer_nameSpanElement.textContent = laywer_nameInputField.value;
});

noteInputField.addEventListener('input', function() {
    var formattedText = noteInputField.value.replace(/\n/g, '<br>');
    noteSpanElement.innerHTML = formattedText;
});

extra_clauseInputField.addEventListener('input', function() {
  extra_clauseSpanElement.textContent = extra_clauseInputField.value;
});

</script>

<script>
function handleChange(select) {
  var selectedOption = select.options[select.selectedIndex].value;
  var customInput = document.getElementById('custom_text');
  var spanElement = document.getElementById('c_type_value');
  var realestate_number_input = document.getElementById('realestate_number');
  var part_number_input = document.getElementById('part_number');
  var block_number_input = document.getElementById('block_number');

  if (selectedOption === '<?php echo $translations['other']; ?>') {
    customInput.style.display = 'inline-block';
    customInput.required = true;
    spanElement.textContent = customInput.value;
    realestate_number_input.placeholder = '<?php echo $translations['realestate_number']; ?>';
    part_number_input.placeholder = '<?php echo $translations['part_number']; ?>';
    block_number_input.placeholder = '<?php echo $translations['block_number']; ?>';

  } else {
    customInput.style.display = 'none';
    customInput.required = false;
    spanElement.textContent = selectedOption;
    
    if (selectedOption === '<?php echo $translations['apartment']; ?>') {
        realestate_number_input.placeholder = '<?php echo $translations['apartment_number']; ?>';
        part_number_input.placeholder = '<?php echo $translations['apartment_building']; ?>';
        block_number_input.placeholder = '<?php echo $translations['apartment_floor']; ?>';
    } else {
        realestate_number_input.placeholder = '<?php echo $translations['realestate_number']; ?>';
        part_number_input.placeholder = '<?php echo $translations['part_number']; ?>';
        block_number_input.placeholder = '<?php echo $translations['block_number']; ?>';
    }
    
  }
}

var customInput = document.getElementById('custom_text');
customInput.addEventListener('input', function() {
  var spanElement = document.getElementById('c_type_value');
  var selectedValueInput = document.getElementById('selected_value');
  spanElement.textContent = customInput.value;
  selectedValueInput.value = customInput.value;
});


function checkInput() {
  var seller_name = document.getElementById('seller_name').value;
  var buyer_name = document.getElementById('buyer_name').value;
  var seller_phone_number = document.getElementById('seller_phone_number').value;
  var buyer_phone_number = document.getElementById('buyer_phone_number').value;
  var location = document.getElementById('location').value;
  var realestate_number = document.getElementById('realestate_number').value;
  var area = document.getElementById('area').value;
  var price = document.getElementById('price').value;
  var type = document.getElementById('type').value;
  var custom_text = document.getElementById('custom_text').value;

  var emptyInputs = [];

  if (type === '<?php echo $translations['other']; ?>') {
    if (custom_text === '') {
      emptyInputs.push('(<?php echo $translations['type_other']; ?>)');
    }
  }

  if (seller_name === '') {
    emptyInputs.push('(<?php echo $translations['seller_name']; ?>)');
  }

  if (buyer_name === '') {
    emptyInputs.push('(<?php echo $translations['buyer_name']; ?>)');
  }

  if (seller_phone_number === '') {
    emptyInputs.push('(<?php echo $translations['seller_phone_number']; ?>)');
  }

  if (buyer_phone_number === '') {
    emptyInputs.push('(<?php echo $translations['buyer_phone_number']; ?>)');
  }
  
  if (type === '') {
    emptyInputs.push('(<?php echo $translations['type']; ?>)');
  }
  
  if (location === '') {
    emptyInputs.push('(<?php echo $translations['location']; ?>)');
  }

  if (realestate_number === '') {
    emptyInputs.push('(<?php echo $translations['realestate_number']; ?>)');
  }
  
  if (area === '') {
    emptyInputs.push('(<?php echo $translations['area']; ?>)');
  }

  if (price === '') {
    emptyInputs.push('(<?php echo $translations['sell_price']; ?>)');
  }

  if (emptyInputs.length === 0) {
    document.getElementById('sell_contract_form').submit();
  } else {
    var alertMessage = '<?php echo $translations['please_fill_these_inputs']; ?>:\n' + emptyInputs.join(', ');
    alert(alertMessage);
  }
}

function formatAmount(input) {
    // Remove non-numeric characters and leading zeros
    let value = input.value.replace(/[^0-9]/g, '').replace(/^0+/, '');

    // Format the value with commas
    value = Number(value).toLocaleString('en-US');

    // Update the input field with the formatted value
    input.value = value;
    
    document.getElementById('price').placeholder = '<?php echo $translations['sell_price']; ?>';
document.getElementById('paid').placeholder = '<?php echo $translations['sell_paid']; ?>';
}


   
</script>


</body>
<footer>
    
</footer>
</html>

