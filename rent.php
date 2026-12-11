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
    $type_kurdish = $row['type_kurdish'];
    $type_arabic = $row['type_arabic'];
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
    <title><?php echo $translations['rent']; ?></title>
    <?php require_once('css/css_version.php'); ?>
  <link rel="stylesheet" href="/css/rent_contract_style.css?v=<?php echo $css_version; ?>">
  <meta charset="UTF-8">
</head>


<body>
    
<div class="header">
    <h1><?php echo $translations['rent']; ?></h1>
</div>
    

<ul class="navbar">
    <li><a href="logout.php"><?php echo $translations['logout']; ?></a></li>
    <li><a href="user_database.php"><?php echo $translations['back']; ?></a></li>
    <li><a href="#" onclick="checkInput(); return false;"><?php echo $translations['print']; ?></a></li>
</ul> 

<form class="rent_form" id="rent_contract_form" action="rent_contract_save.php" method="POST">
    <table class="rent_contract_table">
        <tbody>
            <tr>
                <td class="pay_frequency"><select id="pay_frequency" name="pay_frequency">
                        <option value="" disabled selected hidden><?php echo $translations['pay_frequency']; ?></option>
                        <option value="<?php echo $translations['1_month']; ?>"><?php echo $translations['rent_1_month']; ?></option>
                        <option value="<?php echo $translations['2_month']; ?>"><?php echo $translations['rent_2_month']; ?></option>
                        <option value="<?php echo $translations['3_month']; ?>"><?php echo $translations['rent_3_month']; ?></option>
                        <option value="<?php echo $translations['4_month']; ?>"><?php echo $translations['rent_4_month']; ?></option>
                        <option value="<?php echo $translations['6_month']; ?>"><?php echo $translations['rent_6_month']; ?></option>
                        <option value="<?php echo $translations['1_year']; ?>"><?php echo $translations['rent_1_year']; ?></option>
                        <option value="<?php echo $translations['2_year']; ?>"><?php echo $translations['rent_2_year']; ?></option>
                    </select>
                </td>
                <td class="money_type"><select id="usd_iqd" name="usd_iqd" onchange="handleCurrencyChange()">
                        <option value="" disabled selected hidden><?php echo $translations['choose_currency']; ?></option>
                        <option value="usd"><?php echo $translations['usd']; ?></option>
                        <option value="iqd"><?php echo $translations['iqd']; ?></option>
                    </select>
                </td>
                <td><input type="text" name="location" placeholder="<?php echo $translations['location']; ?>" id="location" autocomplete="off" onkeydown="javascript:if (event.keyCode == 13) document.getElementById('block_number').focus()" style="unicode-bidi: embed; direction: rtl;"></td>
                <td><input type="text" name="landlord_name" placeholder="<?php echo $translations['landlord_name']; ?>" id="landlord_name" autocomplete="off" onkeydown="javascript:if (event.keyCode == 13) document.getElementById('landlord_national_id_number').focus()" style="unicode-bidi: embed; direction: rtl;"></td>
            </tr>
            <tr>
                <td><input type="text" name="duration" placeholder="<?php echo $translations['rent_duration']; ?>" id="duration" autocomplete="off"></td>
                <td><input type="text" name="price" placeholder="" id="price" autocomplete="off" oninput="this.value = this.value.replace(/[^0-9]/g, '');" onkeydown="javascript:if (event.keyCode == 13) document.getElementById('paid').focus()"></td>
                <td class="type"><select name="type" id="type" onchange="handleChange(this)">
                    <option value="" disabled selected hidden><?php echo $translations['type']; ?></option>
                    <option value="<?php echo $translations['house']; ?>"><?php echo $translations['house']; ?></option>
                    <option value="<?php echo $translations['apartment']; ?>"><?php echo $translations['apartment']; ?></option>
                    <option value="<?php echo $translations['shop']; ?>"><?php echo $translations['shop']; ?></option>
                    <option value="<?php echo $translations['land']; ?>"><?php echo $translations['land']; ?></option>
                    <option value="<?php echo $translations['building']; ?>"><?php echo $translations['building']; ?></option>
                    <option value="<?php echo $translations['farm']; ?>"><?php echo $translations['farm']; ?></option>
                    <option value="<?php echo $translations['other']; ?>"><?php echo $translations['other']; ?></option>
                    </select></td>
                <td><input type="text" name="landlord_national_id_number" placeholder="<?php echo $translations['landlord_national_id']; ?>" id="landlord_national_id_number" autocomplete="off" onkeydown="javascript:if (event.keyCode == 13) document.getElementById('landlord_phone_number').focus()" style="unicode-bidi: embed; direction: rtl;"></td>
            </tr>
            <tr>
                <td><span class = 'span_input_title'><?php echo $translations['rent_start_date']; ?></span><br></td>
                <td><input class="paid_month" type="text" name="paid_month" placeholder="<?php echo $translations['paid_months']; ?>" id="paid_month" autocomplete="off" onkeydown="javascript:if (event.keyCode == 13) document.getElementById('security_deposit').focus()"><input type="text" class="paid" name="paid" placeholder="" id="paid" autocomplete="off" oninput="this.value = this.value.replace(/[^0-9]/g, '');" onkeydown="javascript:if (event.keyCode == 13) document.getElementById('paid_month').focus()"></td>
                <td><input type="text" name="custom_text" id="custom_text" style="display: none;" placeholder="<?php echo $translations['type_other']; ?>" autocomplete="off" style="unicode-bidi: embed; direction: rtl;"></td>
                <td><input type="text" name="landlord_phone_number" placeholder="<?php echo $translations['landlord_phone_number']; ?>" id="landlord_phone_number" oninput="this.value = this.value.replace(/[^0-9]/g, '')" autocomplete="off" onkeydown="javascript:if (event.keyCode == 13) document.getElementById('tenant_name').focus()"></td>
            </tr>
            <tr>
                <td><input type="date" name="start_date" id="start_date" autocomplete="off"></td>
                <td><input type="text" name="security_deposit" placeholder="" id="security_deposit" autocomplete="off" oninput="this.value = this.value.replace(/[^0-9]/g, '');" onkeydown="javascript:if (event.keyCode == 13) document.getElementById('late_payment_fine').focus()"></td>
                <td><input type="text" name="block_number" placeholder="<?php echo $translations['block_number']; ?>" id=block_number autocomplete="off" onkeydown="javascript:if (event.keyCode == 13) document.getElementById('part_number').focus()" style="unicode-bidi: embed; direction: rtl;"></td>

                <td><input type="text" name="tenant_name" placeholder="<?php echo $translations['tenant_name']; ?>" id="tenant_name" autocomplete="off" onkeydown="javascript:if (event.keyCode == 13) document.getElementById('tenant_national_id_number').focus()" style="unicode-bidi: embed; direction: rtl;"></td>
            </tr>
            <tr>
                <td><span class = 'span_input_title'><?php echo $translations['rent_end_date']; ?></span><br></td>
                <td><input type="text" name="late_payment_fine" placeholder="" id="late_payment_fine" autocomplete="off" oninput="this.value = this.value.replace(/[^0-9]/g, '');" onkeydown="javascript:if (event.keyCode == 13) document.getElementById('realestate_use').focus()"></td>
                <td><input type="text" name="part_number" placeholder="<?php echo $translations['part_number']; ?>" id=part_number autocomplete="off" onkeydown="javascript:if (event.keyCode == 13) document.getElementById('realestate_number').focus()" style="unicode-bidi: embed; direction: rtl;"></td>
                <td><input type="text" name="tenant_national_id_number" placeholder="<?php echo $translations['tenant_national_id']; ?>" id="tenant_national_id_number" autocomplete="off" onkeydown="javascript:if (event.keyCode == 13) document.getElementById('tenant_phone_number').focus()" style="unicode-bidi: embed; direction: rtl;"></td>
            </tr>
            <tr>
                <td><input type="date" name="end_date" id="end_date" autocomplete="off"></td>
                <td><input type="text" name="realestate_use" placeholder="<?php echo $translations['realestate_use']; ?>" id="realestate_use" autocomplete="off" style="unicode-bidi: embed; direction: rtl;"></td>
                <td><input type="text" name="realestate_number" placeholder="<?php echo $translations['realestate_number']; ?>" id="realestate_number" autocomplete="off" onkeydown="javascript:if (event.keyCode == 13) document.getElementById('area').focus()" style="unicode-bidi: embed; direction: rtl;"></td>
                <td><input type="text" name="tenant_phone_number" placeholder="<?php echo $translations['tenant_phone_number']; ?>" id="tenant_phone_number" autocomplete="off" oninput="this.value = this.value.replace(/[^0-9]/g, '')" onkeydown="javascript:if (event.keyCode == 13) document.getElementById('location').focus()"></td>
            </tr>
            <tr>
                <td></td>
                <td></td>
                <td><input type="text" name="area" placeholder="<?php echo $translations['area']; ?>" id="area" autocomplete="off" oninput="this.value = this.value.replace(/[^0-9]/g, '');" onkeydown="javascript:if (event.keyCode == 13) document.getElementById('condition').focus()" style="unicode-bidi: embed; direction: rtl;"></td>
                <td></td>
            </tr>
            <tr>
                <td><!--<span class = 'span_input_title'><?php echo $translations['external_contract_checkbox']; ?></span><br>
                <input style="margin: 0px; width: 25px; height: 25px; border: 2px solid black;" type="checkbox" id="externalContractCheckbox" name = "external_contract" value = '1'>
                --></td>
                <td></td>
                <td><input type="text" name="condition" placeholder="<?php echo $translations['condition']; ?>" id="condition" autocomplete="off" onkeydown="javascript:if (event.keyCode == 13) document.getElementById('price').focus()" style="unicode-bidi: embed; direction: rtl;"></td>
                <td></td>
            </tr>
            <tr>
                <td colspan="4" class="note"><textarea name="extra_clause" id="extra_clause" placeholder="<?php echo $translations['extra_clause']; ?>" autocomplete="off" style="unicode-bidi: embed; direction: rtl;"></textarea></td>
            </tr>
            <tr>
                <td colspan="4" class="note"><textarea name="note" id="note" placeholder="<?php echo $translations['note']; ?>" autocomplete="off" style="unicode-bidi: embed; direction: rtl;"></textarea></td>
            </tr>
        </tbody>
    </table>
</form>


<!-- c = means contract text -->

<?php if ($language === 'KU'){
echo '
<div class="contract_show">
<table class="contract_header">
<tbody>
    <tr>
        <td colspan="2" class="c_title">گرێبەستی کرێ</td>
    </tr>
    <tr>
        <td class="c_contract_number" style="unicode-bidi: embed; direction: rtl; text-align: right;">ژمارەی گرێبەست: <span id="c_contract_number_value"></span></td>
        <td class="c_branch" style="unicode-bidi: embed; direction: rtl; text-align: right;">لقی: <span>'.($_SESSION["branch"]).'</span></td>
    </tr>
    <tr>
        <td class="c_date" style="unicode-bidi: embed; direction: rtl; text-align: right;">بەرواری گرێبەست: <span>'.$currentDate = date("Y-m-d").' '.$currentDate.'</span></td>
        <td></td>
    </tr>
    <tr>
        <td class="c_type" style="unicode-bidi: embed; direction: rtl; text-align: right;">جۆری موڵک: <span id="c_type_value"></span></td>
        <td class="c_landlord_name" style="unicode-bidi: embed; direction: rtl; text-align: right;">لایەنی یەکەم(خاوەن موڵک): <span id="c_landlord_name_value_1"></span></td>
    </tr>
    <tr>
        <td class="c_area" style="unicode-bidi: embed; direction: rtl; text-align: right;">ڕووبەری موڵک: <span id="c_area_value"></span> '.$translations["area_unit"].'</td>
        <td class="c_tenant_name" style="unicode-bidi: embed; direction: rtl; text-align: right;">لایەنی دووەم(کرێچی): <span id="c_tenant_name_value_1"></span></td>
    </tr>
    <tr>
        <td class="c_realestate_number" style="unicode-bidi: embed; direction: rtl; text-align: right;">ژمارەی موڵک: <span id="c_block_number_value"></span>\<span id="c_realestate_number_value"></span>\<span id="c_part_number_value"></span></td>
        <td class="c_location" style="unicode-bidi: embed; direction: rtl; text-align: right;">پڕۆژە_گەڕەگ: <span id="c_location_value"></span></td>
    </tr>
    <tr>
        <td></td>
        <td class="c_condition" style="unicode-bidi: embed; direction: rtl; text-align: right;">حاڵەتی موڵک: <span id="c_condition_value"></span></td>
    </tr>
    <tr>
        <td class="c_end_date" style="unicode-bidi: embed; direction: rtl; text-align: right;">بەرواری کۆتایی کرێ: (<span id="c_end_date_value"></span>)</td>
        <td class="c_start_date" style="unicode-bidi: embed; direction: rtl; text-align: right;">بەرواری دەستپێکی کرێ: (<span id="c_start_date_value"></span>)</td>
    </tr>
  </tbody>
</table>






<table class="contract_text">
<tbody>
    <tr>
        <td class="contract_text_title"> :ئەم گرێبەستە پێک دێت لە (٢٠) بەند هەردوو لا لەسەری ڕێککەوتن</td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: rtl; text-align: right;"><span class="contract_numbering_text">بەندی یەکەم: </span> لایەنی یەکەم ڕەزامەندە بۆ بەکرێ دانی ئەم موڵکە بە لایەنی دووەم بۆ ماوەی (<span id="c_duration_value"></span>)</td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: rtl; text-align: right;"><span class="contract_numbering_text">بەندی دووەم: </span> هەردوو لایەن ڕێککەوتن وە ڕەزامەندن لەسەر کرێی مانگانەی (<span id="c_price_value" class="span_number"></span>) <span id="c_money_type_value_1"></span> </td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: rtl; text-align: right;"><span class="contract_numbering_text">بەندی سێیەم: </span> من لایەنی دووەم پابەندم بە پێدانی کرێی پێشەکی (<span id="c_paid_value" class="span_number"></span>) <span id="c_money_type_value_2"></span> کە دەکاتە کرێی (<span id="c_paid_month_value"></span>) </td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: rtl; text-align: right;"><span class="contract_numbering_text">بەندی چوارەم: </span>دوای پێشەکی هەموو کات کرێیەکە بەم شێوەیە دەدرێت (<span id="c_pay_frequency_value" style="display: inline-block;"></span>) جارێک</td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: rtl; text-align: right;"><span class="contract_numbering_text">بەندی پێنجەم: </span>لایەنی دووەم پابەندە بە پێدانی بڕی (<span id="c_security_deposit_value" class="span_number"></span>) <span id="c_money_type_value_3"></span> بە ('.$type_kurdish.' '.$company_name.') وەکو دڵنیایی (تآمینات) تا کۆتایی وادەی هاتنی ئەم گرێبەستە</td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: rtl; text-align: right;"><span class="contract_numbering_text">بەندی شەشەم: </span>لایەنی دووەم پابەندە بە هێنانی کرێیەیکە لە رێککەوتی دیاریکراودا کە لەم گرێبەستە ئاماژەی پێکراوە بۆ ('.$type_kurdish.' '.$company_name.')، بە پێچەوانەوە ئەگەر لە (5) ڕۆژ زیاتر دواکەوت لە وادەی خۆی دەبێت پابەند بێت بە پێدانی پێبژاردن (غرامە) بە لایەنی یەکەم بە بڕی (<span id="c_late_payment_fine_value_1" class="span_number"></span>) <span id="c_money_type_value_4"></span> بۆ هەر ڕۆژێک دواکەوتن جگە لە کرێی مانگانە </td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: rtl; text-align: right;"><span class="contract_numbering_text">بەندی حەوتەم: </span>لایەنی دووەم پێویستە ئەم موڵکە بەکار بهێنێت تەنیا بە مەبەستی (<span id="c_realestate_use_value"></span>) بە پێچەوانەوە بۆ هەر مەبەستێکی تر بەکاری بهێنێت پێویستە ئاگاداری ('.$type_kurdish.' '.$company_name.') بکاتەوە یان ڕەزامەندی لایەنی یەکەم وەربگرێت بە نووسراوێک</td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: rtl; text-align: right;"><span class="contract_numbering_text">بەندی هەشتەم: </span>لایەنی دووەم بۆی نیە بە هیچ شێوەیەک ئەم موڵکە یان بەشێکی بە کرێ بداتەوە بە لایەنی تر</td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: rtl; text-align: right;"><span class="contract_numbering_text">بەندی نۆیەم: </span>لایەنی دووەم بۆی نیە هیچ جۆرە گۆڕانکاریەک لە ناوەوە یان دەرەوەی ئەم موڵکە بکات بەبێ ڕەزامەندی لایەنی یەکەم</td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: rtl; text-align: right;"><span class="contract_numbering_text">بەندی دەیەم: </span>لەکاتی تەواو بوونی گرێبەستەکە یان چۆڵ کردنی ئەم موڵکە، لایەنی دووەم بۆی نیە داوای پارەی تێچووی گۆڕانکاریەکان بکاتەوە لە لایەنی یەکەم و دەبێت گۆڕانکاریەکان وەک خۆی جێ بهێلێت بۆ لایەنی یەکەم</td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: rtl; text-align: right;"><span class="contract_numbering_text">بەندی یازدەهەم: </span>لایەنی دووەم بۆی نیە داوای کرێی دراو بکاتەوە پاش واژوو کردنی ئەم گرێبەستە بە هیچ شێوەیەک</td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: rtl; text-align: right;"><span class="contract_numbering_text">بەندی دوازدەهەم: </span>لایەنی دووەم ناتوانێت کلیلی ئەم موڵکە وەربگرێت بۆ هەر مەبەستێک تا ڕێپێدان لەلایەنی پەیوەندی دار یان ئاسایش وەرنەگرێت</td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: rtl; text-align: right;"><span class="contract_numbering_text">بەندی سێزدەهەم: </span>لایەنی یەکەم یان  ('.$type_kurdish.' '.$company_name.') بەرپرس نینە لە ڕوودانی هەر کارەساتێکی سروشتی یان هەر ئاگر کەوتنەوەیەک یان هەر ڕووداوێکی نەخوازراو</td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: rtl; text-align: right;"><span class="contract_numbering_text">بەندی چواردەهەم: </span>لەکاتی تەواو بوونی وادەی ئەم گرێبەستە ئەگەر لایەنی دووەم ئامادە نەبێت بە نوێکردنەوەی گرێبەست یان چۆڵکردنی موڵکەکە ئەوا ڕۆژانە بە بڕی (<span id="c_late_payment_fine_value_2" class="span_number"></span>) <span id="c_money_type_value_5"></span> غرامە بۆ هەر ڕۆژێک لەسەری دەکەوێت جگە لە کرێی مانگانە </td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: rtl; text-align: right;"><span class="contract_numbering_text">بەندی پازدەهەم: </span>پێدانی پارەی مانگانەی ئاو و کارەباو باجی ساڵانەی تابلۆو خۆڵ و خاشاک و هەر خزمەتگوزاریەکی تر دەکەوێتە ئەستۆی لایەنی دووەم لە ماوەی ئەم گرێبەستە، وە لایەنی دووەم بەرپرسە لە پێدانی پارەی ئاو و کارەبای نیشتیمانی وە پێویستە سەردانی بەڕێوەبەرایەتی کارەبا بکات وە کۆپی پسوولەکە بدات بە ('. $type_kurdish.' '. $company_name.')</td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: rtl; text-align: right;"><span class="contract_numbering_text">بەندی شازدەهەم: </span>لەسەر لایەنی دووەم پێویستە لایەنی یەکەم یان ('.$type_kurdish.' '.$company_name.') ئاگادار بکاتەوە مانگێک پێش دەرچوون یان کۆتایی هاتنی گرێبەستەکە بە پێچەوانەوە دەبێت کرێی یەک مانگ بدات بە لایەنی یەکەم</td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: rtl; text-align: right;"><span class="contract_numbering_text">بەندی حەڤدەهەم: </span>ئەگەر لایەنی یەکەم داوای موڵکەکە بکاتەوە بە هەر هۆیەک بێت یان بیفرۆشێت ئەوا لایەنی دووەم دەتوانێت لە ناو موڵکەکە بمێنێتەوە تا تەواو بوونی وادەی گرێبەستەکە</td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: rtl; text-align: right;"><span class="contract_numbering_text">بەندی هەژدەهەم: </span>لەکاتی دروستبوونی هەر کێشەیەک لە نێوان لایەنی یەکەم و دووەم ئەوا ('.$type_kurdish.' '.$company_name.') بەرپرس نیە بە پێچەوانەوە هاوکار دەبێت لەماوەی گرێبەستەکە بەپێی توانا</td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: rtl; text-align: right;"><span class="contract_numbering_text">بەندی نۆزدەهەم: </span>هەردوو لایەن پابەندن بە پێدانی کرێی نیو مانگ بە ('.$type_kurdish.' '.$company_name.') لە بەرامبەر ڕێکخستنی ئەم گرێبەستە، وە هەر پاشگەزبوونەوەیەک لە هەر لایەنێک ڕووبدات ئەوا کرێی نیو مانگەکە دەبێتە مافی ('.$type_kurdish.' '.$company_name.')، وە بە هیچ شێوەیەک ناگەڕێندرێتەوە</td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: rtl; text-align: right;"><span class="contract_numbering_text">بەندی بیستەم: </span>لەکاتی تەواو بوونی وادەی ئەم گرێبەستە بە ڕەزامەندی هەردوو لا وە بە نرخی ڕۆژ نوێدەکرێتەوە وە هەرلایەنێک پابەندە بە پێدانی کرێی نیو مانگ بە ('.$type_kurdish.' '.$company_name.')</td>
    </tr>
    <tr id="conditional_row">
        <td style="unicode-bidi: embed; direction: rtl; text-align: right;"><span class="contract_numbering_text">بەندی بیست و یەکەم: </span><span id="c_extra_clause_value"></span></td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: rtl; text-align: right;"><span class="contract_numbering_text">تێبینی: </span><span id="c_note_value"></span></td>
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
        <td style="unicode-bidi: embed; direction: rtl; text-align: center; padding-bottom: 40px;"><span id="c_tenant_name_value_2"></span></td>
        <td style="unicode-bidi: embed; direction: rtl; text-align: center; padding-bottom: 40px;"><span id="c_landlord_name_value_2"></span></td>
    </tr>
    <tr>
        <td colspan="2" class="c_contractor_name_value" style="unicode-bidi: embed; direction: rtl;">ڕێکخەری گرێبەست: '.$type_kurdish.' '.$company_name.'</td>
    </tr>
    <tr>
        <td colspan="2" class="contractor_name_value">'.($_SESSION["username_kurdish"]).'</td>
    </tr>
    <tr>
        <td colspan="2" class="contractor_name_value">'.($_SESSION["contractor_phone_number"]).'</td>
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
        <td colspan="2" class="c_title">عقد الآیجار</td>
    </tr>
    <tr>
        <td class="c_contract_number" style="unicode-bidi: embed; direction: rtl; text-align: right;">رقم العقد: <span id="c_contract_number_value"></span></td>
        <td class="c_branch" style="unicode-bidi: embed; direction: rtl; text-align: right;">فرع: <span>'.($_SESSION["branch"]).'</span></td>
    </tr>
    <tr>
        <td class="c_date" style="unicode-bidi: embed; direction: rtl; text-align: right;">تاریخ العقد: <span>'.$currentDate = date("Y-m-d").' '.$currentDate.'</span></td>
        <td></td>
    </tr>
    <tr>
        <td class="c_type" style="unicode-bidi: embed; direction: rtl; text-align: right;">نوع العقار: <span id="c_type_value"></span></td>
        <td class="c_landlord_name" style="unicode-bidi: embed; direction: rtl; text-align: right;">الطرف الأول (صاحب الملک): <span id="c_landlord_name_value_1"></span></td>
    </tr>
    <tr>
        <td class="c_area" style="unicode-bidi: embed; direction: rtl; text-align: right;">مساحة العقار: <span id="c_area_value"></span> '.$translations["area_unit"].'</td>
        <td class="c_tenant_name" style="unicode-bidi: embed; direction: rtl; text-align: right;">الطرف الثاني (المؤجر): <span id="c_tenant_name_value_1"></span></td>
    </tr>
    <tr>
        <td class="c_realestate_number" style="unicode-bidi: embed; direction: rtl; text-align: right;">رقم العقار: <span id="c_block_number_value"></span>\<span id="c_realestate_number_value"></span>\<span id="c_part_number_value"></span></td>
        <td class="c_location" style="unicode-bidi: embed; direction: rtl; text-align: right;">مشروع - محلة: <span id="c_location_value"></span></td>
    </tr>
    <tr>
        <td></td>
        <td class="c_condition" style="unicode-bidi: embed; direction: rtl; text-align: right;">حالة العقار: <span id="c_condition_value"></span></td>
    </tr>
    <tr>
        <td class="c_end_date" style="unicode-bidi: embed; direction: rtl; text-align: right;">تاریخ انتهاء الأیجار: (<span id="c_end_date_value"></span>)</td>
        <td class="c_start_date" style="unicode-bidi: embed; direction: rtl; text-align: right;">تاریخ بدء الأیجار: (<span id="c_start_date_value"></span>)</td>
    </tr>
  </tbody>
</table>






<table class="contract_text">
<tbody>
    <tr>
        <td class="contract_text_title"> :یتکون هذا العقد من (٢٠) بنداً إتفق الطرفان علیەِ</td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: rtl; text-align: right;"><span class="contract_numbering_text">البند الأول: </span>وافق الطرف الأول بأیجار هذا الملك للطرف الثاني لمدة (<span id="c_duration_value"></span>)</td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: rtl; text-align: right;"><span class="contract_numbering_text">البند الثاني: </span>وافق الطرفان علی إیجار شهري قدرە (<span id="c_price_value" class="span_number"></span>) <span id="c_money_type_value_1"></span> </td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: rtl; text-align: right;"><span class="contract_numbering_text">البند الثالث: </span>أنا الطرف الثاني ملتزم بدفع مقدمة الأیجار و قدرە (<span id="c_paid_value" class="span_number"></span>) <span id="c_money_type_value_2"></span> وذلك عن إیجار (<span id="c_paid_month_value"></span>) </td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: rtl; text-align: right;"><span class="contract_numbering_text">البند الرابع: </span>عد دفع المقدمة یکون دفع الأیجار دائماً بهذا الشکل کل (<span id="c_pay_frequency_value" style="display: inline-block;"></span>) مرة</td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: rtl; text-align: right;"><span class="contract_numbering_text">البند الخامس: </span>الطرف الثاني ملتزم بدفع مبلغ و قدرە (<span id="c_security_deposit_value" class="span_number"></span>) <span id="c_money_type_value_3"></span> الی ('.$type_arabic.' '.$company_name_arabic.') کتأمینات حتی انتهاء مدة هذا العقد</td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: rtl; text-align: right;"><span class="contract_numbering_text">البند السادس: </span>الطرف الثاني ملتزم بجلب الأیجار في الموعد المحدد المذکور في هذا العقد الی ('.$type_arabic.' '.$company_name_arabic.')، اذا تأخر الأیجار أکثر من (5) أیام من الموعد المقرر یجب دفع غرامة وقدرە (<span id="c_late_payment_fine_value_1" class="span_number"></span>) <span id="c_money_type_value_4"></span> الی الطرف الأول عن کل یوم تأخیر بالأضافة الی الأیجار الشهري </td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: rtl; text-align: right;"><span class="contract_numbering_text">البند السابع: </span>الطرف الثاني ملتزم أن یستعمل هذا العقار لغرض (<span id="c_realestate_use_value"></span>) وبخلاف ذلك إذا أراد ان یستعمل هذە العقار لأي غرض أخر یجب أن یبلغ ('.$type_arabic.' '.$company_name_arabic.') أو أن یأخذ موافقة الطرف الأول کتابتةً</td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: rtl; text-align: right;"><span class="contract_numbering_text">البند الثامن: </span> یمکن للطرف الثاني أن یؤجر هذا العقار أو جزأً منها الی طرف ثالث</td>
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
        <td style="unicode-bidi: embed; direction: rtl; text-align: right;"><span class="contract_numbering_text">البند الثالث عشر: </span>الطرف الأول أو ('.$type_arabic.' '.$company_name_arabic.') غیر مسؤلة عن أی کارثة طبیعیة أو أي حریق أو أي حادث غیر مرغوب فیەِ</td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: rtl; text-align: right;"><span class="contract_numbering_text">البند الرابع عشر: </span>عند إنتهاء مدة هذا العقد، إذا الطرف الثاني لم یکون مستعداً لتجدید هذا العقد أو إخلاء العقار فسیتم تغریمة بمبلغ و قدرە (<span id="c_late_payment_fine_value_2" class="span_number"></span>) <span id="c_money_type_value_5"></span> یومیا بالأضافة الی الأیجار الشهری </td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: rtl; text-align: right;"><span class="contract_numbering_text">البند الخامس عشر: </span>دفع أجور المیاه و الکهرباء و ضریبة الدخل السنوی ولافتات الأعلانات السنویة وأی خدمات اخری سیکون علی عاتق الطرف الثاني في مدة هذا العقد و یجب علیەِ مراجعة دائرة الکهرباء و إعطاء نسخة من الأیصال المدفوع الی ('.$type_arabic.' '.$company_name_arabic.') خلال مدة هذا العقد</td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: rtl; text-align: right;"><span class="contract_numbering_text">البند السادس عشر: </span>یجب علی الطرف الثاني إخطار الطرف الأول أو ('.$type_arabic.' '.$company_name_arabic.') قبل شهر من إخلاء العقار وإلا فعلیها دفع إیجار شهر واحد للطرف الاول</td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: rtl; text-align: right;"><span class="contract_numbering_text">البند السابع عشر: </span>اذا طالب الطرف الأول بالعقار لأی سبب من الأسباب أو قام ببیعة، فیمکن للطرف الثاني البقاء في العقار حتی انتهاء مدة هذا العقد</td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: rtl; text-align: right;"><span class="contract_numbering_text">البند الثامن عشر: </span>في حال حدوث أي نزاع بین الطرفین ('.$type_arabic.' '.$company_name_arabic.') لیست مسؤلة وبخلاف ذلک، فأنە سوف یساعد في حل النزاع خلال مدة هذا العقد وفقا لقدرتە</td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: rtl; text-align: right;"><span class="contract_numbering_text">البند التاسع عشر: </spanیلتزم الطرفان بدفع إیجار نصف شهر ل('.$type_arabic.' '.$company_name_arabic.') مقابل تنظیم هذا العقد، وأي إنسحاب من أي الطرفین فأن إیجار نصف الشهر سیکون من حق ('.$type_arabic.' '.$company_name_arabic.') لا یرد بتاتاً</td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: rtl; text-align: right;"><span class="contract_numbering_text">البند العشرین: </span>في حال انتهاء مدة هذا العقد سیتم تجدید العقد بموافقة الطرفین و بسعر یوم التجدید و کل طرف ملزم بدفع مبلغ قدرە نصف إیجار شهر إلی ('.$type_arabic.' '.$company_name_arabic.')</td>
    </tr>
    <tr id="conditional_row">
        <td style="unicode-bidi: embed; direction: rtl; text-align: right;"><span class="contract_numbering_text">الحادية والعشرون: </span><span id="c_extra_clause_value"></span></td>
    </tr>
    <tr>
        <td style="unicode-bidi: embed; direction: rtl; text-align: right;"><span class="contract_numbering_text">ملاحطة: </span><span id="c_note_value"></span></td>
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
        <td style="unicode-bidi: embed; direction: rtl; text-align: center; padding-bottom: 40px;"><span id="c_tenant_name_value_2"></span></td>
        <td style="unicode-bidi: embed; direction: rtl; text-align: center; padding-bottom: 40px;"><span id="c_landlord_name_value_2"></span></td>
    </tr>    
    <tr>
        <td colspan="2" class="c_contractor_name_value" style="unicode-bidi: embed; direction: rtl;">منظم العقد: '.$type_arabic.' '.$company_name_arabic.'</td>
    </tr>
    <tr>
        <td colspan="2" class="contractor_name_value">'.($_SESSION["username_kurdish"]).'</td>
    </tr>
    <tr>
        <td colspan="2" class="contractor_name_value">'.($_SESSION["contractor_phone_number"]).'</td>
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
    var priceInput = document.getElementById("price");
    var paidInput = document.getElementById("paid");
    var depositInput = document.getElementById("security_deposit");
    var latepaymentfineInput = document.getElementById("late_payment_fine");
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
        
        priceInput.placeholder = "($) <?php echo $translations['monthly_rent']; ?>";
        priceInput.setAttribute("data-type", "usd");
        priceInput.value = "";

        paidInput.placeholder = "($) <?php echo $translations['paid_rent']; ?>";
        paidInput.setAttribute("data-type", "usd");
        paidInput.value = "";

        depositInput.placeholder = "($) <?php echo $translations['security_deposit']; ?>";
        depositInput.setAttribute("data-type", "usd");
        depositInput.value = "";
        
        latepaymentfineInput.placeholder = "($) <?php echo $translations['late_payment_fine_rent']; ?>";
        latepaymentfineInput.setAttribute("data-type", "usd");
        latepaymentfineInput.value = "";
        
    } else if (selectedCurrency === "iqd") {
        money_1TypeSpan.textContent = "<?php echo $translations['iqd_text']; ?>";
        money_2TypeSpan.textContent = "<?php echo $translations['iqd_text']; ?>";
        money_3TypeSpan.textContent = "<?php echo $translations['iqd_text']; ?>";
        money_4TypeSpan.textContent = "<?php echo $translations['iqd_text']; ?>";
        money_5TypeSpan.textContent = "<?php echo $translations['iqd_text']; ?>";
        
        
        priceInput.placeholder = "<?php echo $translations['monthly_rent']; ?> (<?php echo $translations['iqd']; ?>)";
        priceInput.setAttribute("data-type", "iqd");
        priceInput.value = "";

        paidInput.placeholder = "<?php echo $translations['paid_rent']; ?> (<?php echo $translations['iqd']; ?>)";
        paidInput.setAttribute("data-type", "iqd");
        paidInput.value = "";

        depositInput.placeholder = "<?php echo $translations['security_deposit']; ?> (<?php echo $translations['iqd']; ?>)";
        depositInput.setAttribute("data-type", "iqd");
        depositInput.value = "";
        
        latepaymentfineInput.placeholder = "<?php echo $translations['late_payment_fine_rent']; ?> (<?php echo $translations['iqd']; ?>)";
        latepaymentfineInput.setAttribute("data-type", "iqd");
        latepaymentfineInput.value = "";
    }
}

function validateInput() {
    var priceInput = document.getElementById("price");
    var paidInput = document.getElementById("paid");
    var depositInput = document.getElementById("security_deposit");
    var latepaymentfineInput = document.getElementById("late_payment_fine");

    priceInput.addEventListener("input", function() {
        var inputType = priceInput.getAttribute("data-type");
        var inputValue = priceInput.value;

        if (inputType === "usd") {
            // Allow only numbers and dot (decimal point)
            inputValue = inputValue.replace(/[^0-9]/g, "");
            priceInput.value = inputValue;
        } else if (inputType === "iqd") {
            // Allow only numbers
            inputValue = inputValue.replace(/[^0-9]/g, "");
            priceInput.value = inputValue;
        }
    });

    paidInput.addEventListener("input", function() {
        var inputType = paidInput.getAttribute("data-type");
        var inputValue = paidInput.value;

        if (inputType === "usd") {
            // Allow only numbers and dot (decimal point)
            inputValue = inputValue.replace(/[^0-9]/g, "");
            paidInput.value = inputValue;
        } else if (inputType === "iqd") {
            // Allow only numbers
            inputValue = inputValue.replace(/[^0-9]/g, "");
            paidInput.value = inputValue;
        }
    });

    depositInput.addEventListener("input", function() {
        var inputType = depositInput.getAttribute("data-type");
        var inputValue = depositInput.value;

        if (inputType === "usd") {
            // Allow only numbers and dot (decimal point)
            inputValue = inputValue.replace(/[^0-9]/g, "");
            depositInput.value = inputValue;
        } else if (inputType === "iqd") {
            // Allow only numbers
            inputValue = inputValue.replace(/[^0-9]/g, "");
            depositInput.value = inputValue;
        }
    });

    latepaymentfineInput.addEventListener("input", function() {
        var inputType = latepaymentfineInput.getAttribute("data-type");
        var inputValue = latepaymentfineInput.value;

        if (inputType === "usd") {
            // Allow only numbers and dot (decimal point)
            inputValue = inputValue.replace(/[^0-9]/g, "");
            latepaymentfineInput.value = inputValue;
        } else if (inputType === "iqd") {
            // Allow only numbers
            inputValue = inputValue.replace(/[^0-9]/g, "");
            latepaymentfineInput.value = inputValue;
        }
    });
}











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
  
  
  
  
  
  
 
    
    

const landlordInputField = document.getElementById('landlord_name');
const landlord_name_1SpanElement = document.getElementById('c_landlord_name_value_1');
const landlord_name_2SpanElement = document.getElementById('c_landlord_name_value_2');

const tenantInputField = document.getElementById('tenant_name');
const tenant_1SpanElement = document.getElementById('c_tenant_name_value_1');
const tenant_2SpanElement = document.getElementById('c_tenant_name_value_2');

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

const conditionInputField = document.getElementById('condition');
const conditionSpanElement = document.getElementById('c_condition_value');

const priceInputField = document.getElementById('price');
const price_1SpanElement = document.getElementById('c_price_value');

const paidInputField = document.getElementById('paid');
const paidSpanElement = document.getElementById('c_paid_value');

const paid_monthInputField = document.getElementById('paid_month');
const paid_monthSpanElement = document.getElementById('c_paid_month_value');

const security_depositInputField = document.getElementById('security_deposit');
const security_depositSpanElement = document.getElementById('c_security_deposit_value');

const late_payment_fineInputField = document.getElementById('late_payment_fine');
const late_payment_fine_1SpanElement = document.getElementById('c_late_payment_fine_value_1');
const late_payment_fine_2SpanElement = document.getElementById('c_late_payment_fine_value_2');


const start_dateInputField = document.getElementById('start_date');
const start_dateSpanElement = document.getElementById('c_start_date_value');

const end_dateInputField = document.getElementById('end_date');
const end_dateSpanElement = document.getElementById('c_end_date_value');

const realestate_useInputField = document.getElementById('realestate_use');
const realestate_useSpanElement = document.getElementById('c_realestate_use_value');

const durationInputField = document.getElementById('duration');
const durationSpanElement = document.getElementById('c_duration_value');

const pay_frequencyInputField = document.getElementById('pay_frequency');
const pay_frequencySpanElement = document.getElementById('c_pay_frequency_value');

const noteInputField = document.getElementById('note');
const noteSpanElement = document.getElementById('c_note_value');

const extra_clauseInputField = document.getElementById('extra_clause');
const extra_clauseSpanElement = document.getElementById('c_extra_clause_value');

landlordInputField.addEventListener('input', function() {
  landlord_name_1SpanElement.textContent = landlordInputField.value;
  landlord_name_2SpanElement.textContent = landlordInputField.value;
});

tenantInputField.addEventListener('input', function() {
  tenant_1SpanElement.textContent = tenantInputField.value;
  tenant_2SpanElement.textContent = tenantInputField.value;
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

conditionInputField.addEventListener('input', function() {
  conditionSpanElement.textContent = conditionInputField.value;
});

durationInputField.addEventListener('input', function() {
  durationSpanElement.textContent = durationInputField.value;
});

pay_frequencyInputField.addEventListener('input', function() {
  pay_frequencySpanElement.textContent = pay_frequencyInputField.value;
});

paid_monthInputField.addEventListener('input', function() {
  paid_monthSpanElement.textContent = paid_monthInputField.value;
});

security_depositInputField.addEventListener('input', function() {
  security_depositSpanElement.textContent = security_depositInputField.value;
});

realestate_useInputField.addEventListener('input', function() {
  realestate_useSpanElement.textContent = realestate_useInputField.value;
});

priceInputField.addEventListener('input', function() {
  price_1SpanElement.textContent = priceInputField.value;
  price_2SpanElement.textContent = priceInputField.value;
});

paidInputField.addEventListener('input', function() {
  paidSpanElement.textContent = paidInputField.value;
});

late_payment_fineInputField.addEventListener('input', function() {
  late_payment_fine_1SpanElement.textContent = late_payment_fineInputField.value;
  late_payment_fine_2SpanElement.textContent = late_payment_fineInputField.value;

});

start_dateInputField.addEventListener('input', function() {
  start_dateSpanElement.textContent = start_dateInputField.value;
});

end_dateInputField.addEventListener('input', function() {
  end_dateSpanElement.textContent = end_dateInputField.value;
});

extra_clauseInputField.addEventListener('input', function() {
  extra_clauseSpanElement.textContent = extra_clauseInputField.value;
});

noteInputField.addEventListener('input', function() {
    var formattedText = noteInputField.value.replace(/\n/g, '<br>');
    noteSpanElement.innerHTML = formattedText;
});
    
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
 
    

function checkInput() {
  var landlord_name = document.getElementById('landlord_name').value;
  var tenant_name = document.getElementById('tenant_name').value;
  var landlord_phone_number = document.getElementById('landlord_phone_number').value;
  var tenant_phone_number = document.getElementById('tenant_phone_number').value;
  var location = document.getElementById('location').value;
  var realestate_number = document.getElementById('realestate_number').value;
  var area = document.getElementById('area').value;
  var price = document.getElementById('price').value;
  var type = document.getElementById('type').value;
  var pay_frequency = document.getElementById('pay_frequency').value;
  var custom_text = document.getElementById('custom_text').value;
  
  var emptyInputs = [];

  if (type === '<?php echo $translations['other']; ?>') {
    if (custom_text === '') {
      emptyInputs.push('(<?php echo $translations['type_other']; ?>)');
    }
  }

  if (landlord_name === '') {
    emptyInputs.push('(<?php echo $translations['landlord_name']; ?>)');
  }

  if (tenant_name === '') {
    emptyInputs.push('(<?php echo $translations['tenant_name']; ?>)');
  }

  if (landlord_phone_number === '') {
    emptyInputs.push('(<?php echo $translations['landlord_phone_number']; ?>)');
  }

  if (tenant_phone_number === '') {
    emptyInputs.push('(<?php echo $translations['tenant_phone_number']; ?>)');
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
    emptyInputs.push('(<?php echo $translations['monthly_rent']; ?>)');
  }
  
  if (pay_frequency === '') {
    emptyInputs.push('(<?php echo $translations['pay_frequency']; ?>)');
  }

  if (emptyInputs.length === 0) {
    document.getElementById('rent_contract_form').submit();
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
}


    



    
</script>
    