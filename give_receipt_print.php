<?php
session_start();
date_default_timezone_set('Asia/Baghdad');
if (!isset($_SESSION['username'])) {
  header("Location: index.php");
  exit();
}

require_once '../vendor/autoload.php';
use NumberToWords\NumberToWords;
$numberToWords = new NumberToWords();

require_once('css/css_version.php');
require_once('special/database_connection.php');
$conn = mysqli_connect($config['db']['host'], $config['db']['username'], $config['db']['password'], $config['db']['database']);
mysqli_set_charset($conn, "utf8");
if (!$conn) {
  die('Connection failed: ' . mysqli_connect_error());
}

include_once 'languages.php';
$language = isset($_SESSION['language']) ? $_SESSION['language'] : 'KU';

if (isset($_GET['lang'])) {
    $language = ($_GET['lang'] === 'AR' || $_GET['lang'] === 'KU') ? $_GET['lang'] : 'KU';
    $_SESSION['language'] = $language;
}
$translations = $languages[$language];

$kurdishHidden = $language === 'AR' ? 'hidden' : '';
$arabicHidden = $language === 'KU' ? 'hidden' : '';

$numberTransformer_kurdish = $numberToWords->getNumberTransformer('ku');
$numberTransformer_arabic = $numberToWords->getNumberTransformer('ar');

$query = "SELECT * FROM company_details";
$result = mysqli_query($conn, $query);

while ($row = mysqli_fetch_assoc($result)) {
    $type_kurdish = $row['type_kurdish'];
    $type_arabic = $row['type_arabic'];
    $company_name = $row['company_name'];
    $company_name_arabic = $row['company_name_arabic'];
    $company_website = $row['company_website'];
    $company_phone_number = $row['company_phone_number'];
    $company_job_kurdish = $row['company_job_kurdish'];
    $company_job_arabic = $row['company_job_arabic'];
}


mysqli_close($conn);
?>


<?php
require_once('special/database_connection.php');
$conn = mysqli_connect($config['db']['host'], $config['db']['username'], $config['db']['password'], $config['db']['database']);
mysqli_set_charset($conn, "utf8");
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
$sql = "SELECT * FROM receipt WHERE username = '" . $_SESSION['username'] . "' ORDER BY id DESC LIMIT 1";
$result = $conn->query($sql);
if ($result->num_rows > 0) {
    // Output the records in HTML format
    while ($row = $result->fetch_assoc()) {
        
        $amount_usd = $row['amount_usd'];
        $amount_iqd = $row['amount_iqd'];
        
        if ($amount_usd === '0.0') {
            $amount = $amount_iqd;
        } elseif ($amount_usd !== '0.0'){
            $amount = $amount_usd;
        }
          
          $amount_text_kurdish = $numberTransformer_kurdish->toWords($amount);
          $amount_text_arabic = $numberTransformer_arabic->toWords($amount);
        
          $currencylabel = '';
           
           if ($amount === $amount_usd){
            $currencylabel_ku = $languages['KU']['usd_text'];
            $currencylabel_ar = $languages['AR']['usd_text'];
        } else {
            $currencylabel_ku = $languages['KU']['iqd_text'];
            $currencylabel_ar = $languages['AR']['iqd_text'];
        }
           
           
           $amount = floatval($amount);
           $integer_amount = ($amount == intval($amount)) ? number_format($amount, 0) : number_format($amount, 1);


           
           
           $type = '';
           
           if ($row['type'] == 'sell') {
            $type_ku = $languages['KU']['sell_receipt'];
            $type_ar = $languages['AR']['sell_receipt'];
        } elseif ($row['type'] == 'rent') {
            $type_ku = $languages['KU']['rent_receipt'];
            $type_ar = $languages['AR']['rent_receipt'];
        } elseif ($row['type'] == 'other') {
            $type_ku = $languages['KU']['other_receipt'];
            $type_ar = $languages['AR']['other_receipt'];
        } elseif ($row['type'] == 'security_deposit') {
            $type_ku = $languages['KU']['security_deposit_receipt'];
            $type_ar = $languages['AR']['security_deposit_receipt'];
        } elseif ($row['type'] == 'commission') {
            $type_ku = $languages['KU']['commission_receipt'];
            $type_ar = $languages['AR']['commission_receipt'];
        } elseif ($row['type'] == 'expenses') {
            $type_ku = $languages['KU']['expenses'];
            $type_ar = $languages['AR']['expenses'];
        }
       
if ($_SESSION['username'] === 'admin'){
    if ($row['type'] === 'expenses'){
    echo '
<html>
<head>
    <title>'.$translations['print'].'</title>
    <link rel="stylesheet" href="/css/receipt_print_style.css?v='.$css_version.'">
    <meta charset="UTF-8">
</head>

<body>
    
<div class="nav">
      <ul class="navbar">
      <li><a href="admin_give_receipt.php">'.$translations['back'].'</a></li>
        <div class="dropdown">
        <button class="dropbtn">'.$translations['print'].'</button>
        <div class="dropdown-content">
        <a href="#" onclick="selectKurdish()">کوردی</a>
        <a href="#" onclick="selectArabic()">عربي</a>
        </div>
        </div>
      </ul>
</div>

<div id="kurdish_contract" class="' . $kurdishHidden . '">
<div class="receipt_show">
<table class="receipt_show_table1">
<tbody>
    <tr>
        <td colspan = "2" style = "height: 120px;"></td>
    </tr>
    <tr>
        <td class="r_receipt_number">'.$languages['KU']['receipt_number'].': <span>' . $row['receipt_number'] . '</span></td>
        <td class="r_type" colspan = "2">'.$languages['KU']['receipt_type'].': '.$languages['KU']['give'].'</td>
    </tr>
    <tr class = "dashed_line">
        <td class="r_date">'.$languages['KU']['date'].': <span>' . $row['date'] . '</span></td>
        <td colspan = "2" class="r_branch" style="unicode-bidi: embed; direction: rtl; text-align: right;"></td>
        <td></td>
    </tr>
    <tr>
        <td colspan="2" class="r_name" style="unicode-bidi: embed; direction: rtl; text-align: right;">'.$languages['KU']['given_to'].': <span id="r_name_value_1" class = "dotted_line">' . $row['name'] . '</span></td>
    </tr>
    <tr>
        <td colspan="2" class="r_amount" style="unicode-bidi: embed; direction: rtl; text-align: right;">'.$languages['KU']['receipt_amount'].': (<span class="span_number" id="r_amount_value">' . $integer_amount . '</span>)  <span  id="r_money_type_value" class = "dotted_line">' .$amount_text_kurdish. ' ' . $currencylabel_ku . '</span></td>
    </tr>
    <tr>
        <td colspan="2" class="r_cause" style="unicode-bidi: embed; direction: rtl; text-align: right;">'.$languages['KU']['receipt_cause'].': <span id="r_cause_value" class = "dotted_line">' . $row['cause'] . '</span></td>
    </tr>
    <tr>
        <td colspan="2" class="r_note" style="unicode-bidi: embed; direction: rtl; text-align: right;">'.$languages['KU']['note'].': <span id="r_note_value" class = "dotted_line">' . $row['note'] . '</span></td>
    </tr>
    <tr>
        <td colspan = "2" style = "height: 30px;"></td>
    </tr>
    <tr>
        <td class="r_name" style="unicode-bidi: embed; direction: rtl; text-align: center; min-width: 390px; ">'.$languages['KU']['receipt_receiver_name'].': <span id="r_name_value_2">' . $row['name'] . '</span></td>
        <td class="r_name" style="unicode-bidi: embed; direction: rtl; text-align: center; min-width: 390px; ">'.$languages['KU']['ceo'].': <span id="r_name_value_2">' . $row['username_kurdish'] . '</span></td>
    </tr>
    <tr>
        <td colspan = "2" style = "height: 100px;"></td>
    </tr>
  </tbody>
</table>


<table class="receipt_show_table2">
<tbody>
    <tr>
        <td colspan = "2" style = "height: 120px;"></td>
    </tr>
    <tr>
        <td class="r_receipt_number">'.$languages['KU']['receipt_number'].': <span>' . $row['receipt_number'] . '</span></td>
        <td class="r_type" colspan = "2">'.$languages['KU']['receipt_type'].': '.$languages['KU']['give'].'</td>
    </tr>
    <tr class = "dashed_line">
        <td class="r_date">'.$languages['KU']['date'].': <span>' . $row['date'] . '</span></td>
        <td colspan = "2" class="r_branch" style="unicode-bidi: embed; direction: rtl; text-align: right;"></td>
        <td></td>
    </tr>
    <tr>
        <td colspan="2" class="r_name" style="unicode-bidi: embed; direction: rtl; text-align: right;">'.$languages['KU']['given_to'].': <span id="r_name_value_1" class = "dotted_line">' . $row['name'] . '</span></td>
    </tr>
    <tr>
        <td colspan="2" class="r_amount" style="unicode-bidi: embed; direction: rtl; text-align: right;">'.$languages['KU']['receipt_amount'].': (<span class="span_number" id="r_amount_value">' . $integer_amount . '</span>)  <span  id="r_money_type_value" class = "dotted_line">' .$amount_text_kurdish. ' ' . $currencylabel_ku . '</span></td>
    </tr>
    <tr>
        <td colspan="2" class="r_cause" style="unicode-bidi: embed; direction: rtl; text-align: right;">'.$languages['KU']['receipt_cause'].': <span id="r_cause_value" class = "dotted_line">' . $row['cause'] . '</span></td>
    </tr>
    <tr>
        <td colspan="2" class="r_note" style="unicode-bidi: embed; direction: rtl; text-align: right;">'.$languages['KU']['note'].': <span id="r_note_value" class = "dotted_line">' . $row['note'] . '</span></td>
    </tr>
    <tr>
        <td colspan = "2" style = "height: 30px;"></td>
    </tr>
    <tr>
        <td class="r_name" style="unicode-bidi: embed; direction: rtl; text-align: center; min-width: 390px; ">'.$languages['KU']['receipt_receiver_name'].': <span id="r_name_value_2">' . $row['name'] . '</span></td>
        <td class="r_name" style="unicode-bidi: embed; direction: rtl; text-align: center; min-width: 390px; ">'.$languages['KU']['ceo'].': <span id="r_name_value_2">' . $row['username_kurdish'] . '</span></td>
    </tr>
    <tr>
        <td colspan = "2" style = "height: 100px;"></td>
    </tr>
  </tbody>
</table>
</div>
</div>


<div id="arabic_contract" class="' . $arabicHidden . '">
<div class="receipt_show">
<table class="receipt_show_table1">
<tbody>
    <tr>
        <td colspan = "2" style = "height: 120px;"></td>
    </tr>
    <tr>
        <td class="r_receipt_number">'.$languages['AR']['receipt_number'].': <span>' . $row['receipt_number'] . '</span></td>
        <td class="r_type" colspan = "2">'.$languages['AR']['receipt_type'].': '.$languages['AR']['give'].'</td>
    </tr>
    <tr class = "dashed_line">
        <td class="r_date">'.$languages['AR']['date'].': <span>' . $row['date'] . '</span></td>
        <td colspan = "2" class="r_branch" style="unicode-bidi: embed; direction: rtl; text-align: right;"></td>
        <td></td>
    </tr>
    <tr>
        <td colspan="2" class="r_name" style="unicode-bidi: embed; direction: rtl; text-align: right;">'.$languages['AR']['given_to'].': <span id="r_name_value_1" class = "dotted_line">' . $row['name'] . '</span></td>
    </tr>
    <tr>
        <td colspan="2" class="r_amount" style="unicode-bidi: embed; direction: rtl; text-align: right;">'.$languages['AR']['receipt_amount'].': (<span class="span_number" id="r_amount_value">' . $integer_amount . '</span>)  <span  id="r_money_type_value" class = "dotted_line">' .$amount_text_arabic. ' ' . $currencylabel_ar . '</span></td>
    </tr>
    <tr>
        <td colspan="2" class="r_cause" style="unicode-bidi: embed; direction: rtl; text-align: right;">'.$languages['AR']['receipt_cause'].': <span id="r_cause_value" class = "dotted_line">' . $row['cause'] . '</span></td>
    </tr>
    <tr>
        <td colspan="2" class="r_note" style="unicode-bidi: embed; direction: rtl; text-align: right;">'.$languages['AR']['note'].': <span id="r_note_value" class = "dotted_line">' . $row['note'] . '</span></td>
    </tr>
    <tr>
        <td colspan = "2" style = "height: 30px;"></td>
    </tr>
    <tr>
        <td class="r_name" style="unicode-bidi: embed; direction: rtl; text-align: center; min-width: 390px; ">'.$languages['AR']['receipt_receiver_name'].': <span id="r_name_value_2">' . $row['name'] . '</span></td>
        <td class="r_name" style="unicode-bidi: embed; direction: rtl; text-align: center; min-width: 390px; ">'.$languages['AR']['ceo'].': <span id="r_name_value_2">' . $row['username_kurdish'] . '</span></td>
    </tr>
    <tr>
        <td colspan = "2" style = "height: 100px;"></td>
    </tr>
  </tbody>
</table>

<table class="receipt_show_table2">
<tbody>
    <tr>
        <td colspan = "2" style = "height: 120px;"></td>
    </tr>
    <tr>
        <td class="r_receipt_number">'.$languages['AR']['receipt_number'].': <span>' . $row['receipt_number'] . '</span></td>
        <td class="r_type" colspan = "2">'.$languages['AR']['receipt_type'].': '.$languages['AR']['give'].'</td>
    </tr>
    <tr class = "dashed_line">
        <td class="r_date">'.$languages['AR']['date'].': <span>' . $row['date'] . '</span></td>
        <td colspan = "2" class="r_branch" style="unicode-bidi: embed; direction: rtl; text-align: right;"></td>
        <td></td>
    </tr>
    <tr>
        <td colspan="2" class="r_name" style="unicode-bidi: embed; direction: rtl; text-align: right;">'.$languages['AR']['given_to'].': <span id="r_name_value_1" class = "dotted_line">' . $row['name'] . '</span></td>
    </tr>
    <tr>
        <td colspan="2" class="r_amount" style="unicode-bidi: embed; direction: rtl; text-align: right;">'.$languages['AR']['receipt_amount'].': (<span class="span_number" id="r_amount_value">' . $integer_amount . '</span>)  <span  id="r_money_type_value" class = "dotted_line">' .$amount_text_arabic. ' ' . $currencylabel_ar . '</span></td>
    </tr>
    <tr>
        <td colspan="2" class="r_cause" style="unicode-bidi: embed; direction: rtl; text-align: right;">'.$languages['AR']['receipt_cause'].': <span id="r_cause_value" class = "dotted_line">' . $row['cause'] . '</span></td>
    </tr>
    <tr>
        <td colspan="2" class="r_note" style="unicode-bidi: embed; direction: rtl; text-align: right;">'.$languages['AR']['note'].': <span id="r_note_value" class = "dotted_line">' . $row['note'] . '</span></td>
    </tr>
    <tr>
        <td colspan = "2" style = "height: 30px;"></td>
    </tr>
    <tr>
        <td class="r_name" style="unicode-bidi: embed; direction: rtl; text-align: center; min-width: 390px; ">'.$languages['AR']['receipt_receiver_name'].': <span id="r_name_value_2">' . $row['name'] . '</span></td>
        <td class="r_name" style="unicode-bidi: embed; direction: rtl; text-align: center; min-width: 390px; ">'.$languages['AR']['ceo'].': <span id="r_name_value_2">' . $row['username_kurdish'] . '</span></td>
    </tr>
    <tr>
        <td colspan = "2" style = "height: 100px;"></td>
    </tr>
  </tbody>
</table>
</div>
</div>

<script>
  function selectKurdish() {
    document.getElementById(\'kurdish_contract\').classList.remove(\'hidden\');
      document.getElementById(\'arabic_contract\').classList.add(\'hidden\');
      window.print();
  }
  function selectArabic() {
    document.getElementById(\'kurdish_contract\').classList.add(\'hidden\');
      document.getElementById(\'arabic_contract\').classList.remove(\'hidden\');
      window.print();
  }
  </script> 


';


} else {
echo '
<html>
<head>
    <title>'.$translations['print'].'</title>
    <link rel="stylesheet" href="/css/receipt_print_style.css?v='.$css_version.'">
    <meta charset="UTF-8">
</head>

<body>
    
<div class="nav">
      <ul class="navbar">
      <li><a href="admin_give_receipt.php">'.$translations['back'].'</a></li>
        <div class="dropdown">
        <button class="dropbtn">'.$translations['print'].'</button>
        <div class="dropdown-content">
        <a href="#" onclick="selectKurdish()">کوردی</a>
        <a href="#" onclick="selectArabic()">عربي</a>
        </div>
        </div>
      </ul>
</div>

<div id="kurdish_contract" class="' . $kurdishHidden . '">
<div class="receipt_show">
<table class="receipt_show_table1">
<tbody>
    <tr>
        <td colspan = "2" style = "height: 120px;"></td>
    </tr>
    <tr>
        <td class="r_receipt_number">'.$languages['KU']['receipt_number'].': <span>' . $row['receipt_number'] . '</span></td>
        <td class="r_type" colspan = "2">'.$languages['KU']['receipt_type'].': '.$languages['KU']['give'].'</td>
    </tr>
    <tr class = "dashed_line">
        <td class="r_date">'.$languages['KU']['date'].': <span>' . $row['date'] . '</span></td>
        <td colspan = "2" class="r_branch" style="unicode-bidi: embed; direction: rtl; text-align: right;"></td>
        <td></td>
    </tr>
    <tr>
        <td colspan="2" class="r_name" style="unicode-bidi: embed; direction: rtl;">'.$languages['KU']['given_to'].' : <span id="r_name_value_1" class = "dotted_line">' . $row['name'] . '</span></td>
    </tr>
    <tr>
        <td colspan="2" class="r_amount" style="unicode-bidi: embed; direction: rtl;">'.$languages['KU']['receipt_amount'].': (<span class="span_number" id="r_amount_value">' . $integer_amount . '</span>)  <span  id="r_money_type_value" class = "dotted_line">' .$amount_text_kurdish. ' ' . $currencylabel_ku . '</span></td>
    </tr>
    <tr>
        <td colspan="2" class="r_cause" style="unicode-bidi: embed; direction: rtl;">'.$languages['KU']['receipt_cause'].': <span id="r_cause_value" class = "dotted_line">' . $row['cause'] . '</span></td>
    </tr>
    <tr>
        <td colspan="2" class="r_note" style="unicode-bidi: embed; direction: rtl;">'.$languages['KU']['note'].': <span id="r_note_value" class = "dotted_line">' . $row['note'] . '</span></td>
    </tr>
    <tr>
        <td colspan = "2" style = "height: 30px;"></td>
    </tr>
    <tr>
        <td class="r_name" style="unicode-bidi: embed; direction: rtl; text-align: center; min-width: 390px; ">'.$languages['KU']['receipt_receiver_name_one'].': <span id="r_name_value_2">' . $row['name'] . '</span></td>
        <td class="r_receiver_name" style="unicode-bidi: embed; direction: rtl; text-align: center; min-width: 390px; ">'.$languages['KU']['ceo'].': <span>' . $row['username_kurdish'] . '</span></td>
    </tr>
    <tr>
        <td colspan = "2" style = "height: 100px;"></td>
    </tr>
  </tbody>
</table>


<table class="receipt_show_table2">
<tbody>
    <tr>
        <td colspan = "2" style = "height: 120px;"></td>
    </tr>
    <tr>
        <td class="r_receipt_number">'.$languages['KU']['receipt_number'].': <span>' . $row['receipt_number'] . '</span></td>
        <td class="r_type" colspan = "2">'.$languages['KU']['receipt_type'].': '.$languages['KU']['give'].'</td>
    </tr>
    <tr class = "dashed_line">
        <td class="r_date">'.$languages['KU']['date'].': <span>' . $row['date'] . '</span></td>
        <td colspan = "2" class="r_branch" style="unicode-bidi: embed; direction: rtl; text-align: right;"></td>
        <td></td>
    </tr>
    <tr>
        <td colspan="2" class="r_name" style="unicode-bidi: embed; direction: rtl;">'.$languages['KU']['given_to'].' : <span id="r_name_value_1" class = "dotted_line">' . $row['name'] . '</span></td>
    </tr>
    <tr>
        <td colspan="2" class="r_amount" style="unicode-bidi: embed; direction: rtl;">'.$languages['KU']['receipt_amount'].': (<span class="span_number" id="r_amount_value">' . $integer_amount . '</span>)  <span  id="r_money_type_value" class = "dotted_line">' .$amount_text_kurdish. ' ' . $currencylabel_ku . '</span></td>
    </tr>
    <tr>
        <td colspan="2" class="r_cause" style="unicode-bidi: embed; direction: rtl;">'.$languages['KU']['receipt_cause'].': <span id="r_cause_value" class = "dotted_line">' . $row['cause'] . '</span></td>
    </tr>
    <tr>
        <td colspan="2" class="r_note" style="unicode-bidi: embed; direction: rtl;">'.$languages['KU']['note'].': <span id="r_note_value" class = "dotted_line">' . $row['note'] . '</span></td>
    </tr>
    <tr>
        <td colspan = "2" style = "height: 30px;"></td>
    </tr>
    <tr>
        <td class="r_name" style="unicode-bidi: embed; direction: rtl; text-align: center; min-width: 390px; ">'.$languages['KU']['receipt_receiver_name_one'].': <span id="r_name_value_2">' . $row['name'] . '</span></td>
        <td class="r_receiver_name" style="unicode-bidi: embed; direction: rtl; text-align: center; min-width: 390px; ">'.$languages['KU']['ceo'].': <span>' . $row['username_kurdish'] . '</span></td>
    </tr>
    <tr>
        <td colspan = "2" style = "height: 100px;"></td>
    </tr>
  </tbody>
</table>
</div>
</div>


<div id="arabic_contract" class="' . $arabicHidden . '">
<div class="receipt_show">
<table class="receipt_show_table1">
<tbody>
    <tr>
        <td colspan = "2" style = "height: 120px;"></td>
    </tr>
    <tr>
        <td class="r_receipt_number">'.$languages['AR']['receipt_number'].': <span>' . $row['receipt_number'] . '</span></td>
        <td class="r_type" colspan = "2">'.$languages['AR']['receipt_type'].': '.$languages['AR']['give'].'</td>
    </tr>
    <tr class = "dashed_line">
        <td class="r_date">'.$languages['AR']['date'].': <span>' . $row['date'] . '</span></td>
        <td colspan = "2" class="r_branch" style="unicode-bidi: embed; direction: rtl; text-align: right;"></td>
        <td></td>
    </tr>
    <tr>
        <td colspan="2" class="r_name" style="unicode-bidi: embed; direction: rtl;">'.$languages['AR']['given_to'].' : <span id="r_name_value_1" class = "dotted_line">' . $row['name'] . '</span></td>
    </tr>
    <tr>
        <td colspan="2" class="r_amount" style="unicode-bidi: embed; direction: rtl;">'.$languages['AR']['receipt_amount'].': (<span class="span_number" id="r_amount_value">' . $integer_amount . '</span>)  <span  id="r_money_type_value" class = "dotted_line">' .$amount_text_arabic. ' ' . $currencylabel_ar . '</span></td>
    </tr>
    <tr>
        <td colspan="2" class="r_cause" style="unicode-bidi: embed; direction: rtl;">'.$languages['AR']['receipt_cause'].': <span id="r_cause_value" class = "dotted_line">' . $row['cause'] . '</span></td>
    </tr>
    <tr>
        <td colspan="2" class="r_note" style="unicode-bidi: embed; direction: rtl;">'.$languages['AR']['note'].': <span id="r_note_value" class = "dotted_line">' . $row['note'] . '</span></td>
    </tr>
    <tr>
        <td colspan = "2" style = "height: 30px;"></td>
    </tr>
    <tr>
        <td class="r_name" style="unicode-bidi: embed; direction: rtl; text-align: center; min-width: 390px; ">'.$languages['AR']['receipt_receiver_name_one'].': <span id="r_name_value_2">' . $row['name'] . '</span></td>
        <td class="r_receiver_name" style="unicode-bidi: embed; direction: rtl; text-align: center; min-width: 390px; ">'.$languages['AR']['ceo'].': <span>' . $row['username_kurdish'] . '</span></td>
    </tr>
    <tr>
        <td colspan = "2" style = "height: 100px;"></td>
    </tr>
  </tbody>
</table>

<table class="receipt_show_table2">
<tbody>
    <tr>
        <td colspan = "2" style = "height: 120px;"></td>
    </tr>
    <tr>
        <td class="r_receipt_number">'.$languages['AR']['receipt_number'].': <span>' . $row['receipt_number'] . '</span></td>
        <td class="r_type" colspan = "2">'.$languages['AR']['receipt_type'].': '.$languages['AR']['give'].'</td>
    </tr>
    <tr class = "dashed_line">
        <td class="r_date">'.$languages['AR']['date'].': <span>' . $row['date'] . '</span></td>
        <td colspan = "2" class="r_branch" style="unicode-bidi: embed; direction: rtl; text-align: right;"></td>
        <td></td>
    </tr>
    <tr>
        <td colspan="2" class="r_name" style="unicode-bidi: embed; direction: rtl;">'.$languages['AR']['given_to'].' : <span id="r_name_value_1" class = "dotted_line">' . $row['name'] . '</span></td>
    </tr>
    <tr>
        <td colspan="2" class="r_amount" style="unicode-bidi: embed; direction: rtl;">'.$languages['AR']['receipt_amount'].': (<span class="span_number" id="r_amount_value">' . $integer_amount . '</span>)  <span  id="r_money_type_value" class = "dotted_line">' .$amount_text_arabic. ' ' . $currencylabel_ar . '</span></td>
    </tr>
    <tr>
        <td colspan="2" class="r_cause" style="unicode-bidi: embed; direction: rtl;">'.$languages['AR']['receipt_cause'].': <span id="r_cause_value" class = "dotted_line">' . $row['cause'] . '</span></td>
    </tr>
    <tr>
        <td colspan="2" class="r_note" style="unicode-bidi: embed; direction: rtl;">'.$languages['AR']['note'].': <span id="r_note_value" class = "dotted_line">' . $row['note'] . '</span></td>
    </tr>
    <tr>
        <td colspan = "2" style = "height: 30px;"></td>
    </tr>
    <tr>
        <td class="r_name" style="unicode-bidi: embed; direction: rtl; text-align: center; min-width: 390px; ">'.$languages['AR']['receipt_receiver_name_one'].': <span id="r_name_value_2">' . $row['name'] . '</span></td>
        <td class="r_receiver_name" style="unicode-bidi: embed; direction: rtl; text-align: center; min-width: 390px; ">'.$languages['AR']['ceo'].': <span>' . $row['username_kurdish'] . '</span></td>
    </tr>
    <tr>
        <td colspan = "2" style = "height: 100px;"></td>
    </tr>
  </tbody>
</table>

</div>
</div>

<script>
  function selectKurdish() {
    document.getElementById(\'kurdish_contract\').classList.remove(\'hidden\');
      document.getElementById(\'arabic_contract\').classList.add(\'hidden\');
      window.print();
  }
  function selectArabic() {
    document.getElementById(\'kurdish_contract\').classList.add(\'hidden\');
      document.getElementById(\'arabic_contract\').classList.remove(\'hidden\');
      window.print();
  }
  </script> 

';
}



} else {
    if ($row['type'] === 'expenses'){
    echo '
<html>
<head>
    <title>'.$translations['print'].'</title>
    <link rel="stylesheet" href="/css/receipt_print_style.css?v='.$css_version.'">
    <meta charset="UTF-8">
</head>

<body>
    
<div class="nav">
      <ul class="navbar">
      <li><a href="give_receipt.php">'.$translations['back'].'</a></li>
        <div class="dropdown">
        <button class="dropbtn">'.$translations['print'].'</button>
        <div class="dropdown-content">
        <a href="#" onclick="selectKurdish()">کوردی</a>
        <a href="#" onclick="selectArabic()">عربي</a>
        </div>
        </div>
      </ul>
</div>

<div id="kurdish_contract" class="' . $kurdishHidden . '">
<div class="receipt_show">
<table class="receipt_show_table1">
<tbody>
    <tr>
        <td colspan = "2" style = "height: 120px;"></td>
    </tr>
    <tr>
        <td class="r_receipt_number">'.$languages['KU']['receipt_number'].': <span>' . $row['receipt_number'] . '</span></td>
        <td class="r_type" colspan = "2">'.$languages['KU']['receipt_type'].': '.$languages['KU']['give'].' (<span id="r_type">' . $type_ku . '</span>)</td>
    </tr>
    <tr class = "dashed_line">
        <td class="r_date">'.$languages['KU']['date'].': <span>' . $row['date'] . '</span></td>
        <td colspan = "2" class="r_branch" style="unicode-bidi: embed; direction: rtl; text-align: right;">ناوی لق / فرع: <span>' . $row['branch'] . '</span></td>
        <td></td>
    </tr>
    <tr>
        <td colspan="2" class="r_name" style="unicode-bidi: embed; direction: rtl; text-align: right;">'.$languages['KU']['name'].' '.$languages['KU']['or'].' '.$languages['KU']['expenses_receipt_number'].': <span id="r_name_value_1" class = "dotted_line">' . $row['name'] . '</span></td>
    </tr>
    <tr>
        <td colspan="2" class="r_amount" style="unicode-bidi: embed; direction: rtl; text-align: right;">'.$languages['KU']['expenses_amount'].': (<span class="span_number" id="r_amount_value">' . $integer_amount . '</span>) <span class = "dotted_line"><span  id="r_money_type_value" class = "dotted_line">' .$amount_text_kurdish. ' ' . $currencylabel_ku . '</span></td>
    </tr>
    <tr>
        <td colspan="2" class="r_cause" style="unicode-bidi: embed; direction: rtl; text-align: right;">'.$languages['KU']['receipt_cause'].': <span id="r_cause_value" class = "dotted_line">' . $row['cause'] . '</span></td>
    </tr>
    <tr>
        <td colspan="2" class="r_note" style="unicode-bidi: embed; direction: rtl; text-align: right;">'.$languages['KU']['note'].': <span id="r_note_value" class = "dotted_line">' . $row['note'] . '</span></td>
    </tr>
     <tr>
        <td colspan = "2" style = "height: 30px;"></td>
    </tr>
    <tr>
        <td colspan = "2" class="r_giver_name" style="unicode-bidi: embed; direction: rtl; text-align: center; min-width: 390px; ">'.$languages['KU']['receipt_employee'].': <span>' . $row['username_kurdish'] . '</span></td>
    </tr>
    <tr>
        <td colspan = "2" style = "height: 100px;"></td>
    </tr>
  </tbody>
</table>

<table class="receipt_show_table2">
<tbody>
    <tr>
        <td colspan = "2" style = "height: 120px;"></td>
    </tr>
    <tr>
        <td class="r_receipt_number">'.$languages['KU']['receipt_number'].': <span>' . $row['receipt_number'] . '</span></td>
        <td class="r_type" colspan = "2">'.$languages['KU']['receipt_type'].': '.$languages['KU']['give'].' (<span id="r_type">' . $type_ku . '</span>)</td>
    </tr>
    <tr class = "dashed_line">
        <td class="r_date">'.$languages['KU']['date'].': <span>' . $row['date'] . '</span></td>
        <td colspan = "2" class="r_branch" style="unicode-bidi: embed; direction: rtl; text-align: right;">ناوی لق / فرع: <span>' . $row['branch'] . '</span></td>
        <td></td>
    </tr>
    <tr>
        <td colspan="2" class="r_name" style="unicode-bidi: embed; direction: rtl; text-align: right;">'.$languages['KU']['name'].' '.$languages['KU']['or'].' '.$languages['KU']['expenses_receipt_number'].': <span id="r_name_value_1" class = "dotted_line">' . $row['name'] . '</span></td>
    </tr>
    <tr>
        <td colspan="2" class="r_amount" style="unicode-bidi: embed; direction: rtl; text-align: right;">'.$languages['KU']['expenses_amount'].': (<span class="span_number" id="r_amount_value">' . $integer_amount . '</span>) <span class = "dotted_line"><span  id="r_money_type_value" class = "dotted_line">' .$amount_text_kurdish. ' ' . $currencylabel_ku . '</span></td>
    </tr>
    <tr>
        <td colspan="2" class="r_cause" style="unicode-bidi: embed; direction: rtl; text-align: right;">'.$languages['KU']['receipt_cause'].': <span id="r_cause_value" class = "dotted_line">' . $row['cause'] . '</span></td>
    </tr>
    <tr>
        <td colspan="2" class="r_note" style="unicode-bidi: embed; direction: rtl; text-align: right;">'.$languages['KU']['note'].': <span id="r_note_value" class = "dotted_line">' . $row['note'] . '</span></td>
    </tr>
     <tr>
        <td colspan = "2" style = "height: 30px;"></td>
    </tr>
    <tr>
        <td colspan = "2" class="r_giver_name" style="unicode-bidi: embed; direction: rtl; text-align: center; min-width: 390px; ">'.$languages['KU']['receipt_employee'].': <span>' . $row['username_kurdish'] . '</span></td>
    </tr>
    <tr>
        <td colspan = "2" style = "height: 100px;"></td>
    </tr>
  </tbody>
</table>
</div>
</div>

<div id="arabic_contract" class="' . $arabicHidden . '">
<div class="receipt_show">
<table class="receipt_show_table1">
<tbody>
    <tr>
        <td colspan = "2" style = "height: 120px;"></td>
    </tr>
    <tr>
        <td class="r_receipt_number">'.$languages['AR']['receipt_number'].': <span>' . $row['receipt_number'] . '</span></td>
        <td class="r_type" colspan = "2">'.$languages['AR']['receipt_type'].': '.$languages['AR']['give'].' (<span id="r_type">' . $type_ar . '</span>)</td>
    </tr>
    <tr class = "dashed_line">
        <td class="r_date">'.$languages['AR']['date'].': <span>' . $row['date'] . '</span></td>
        <td colspan = "2" class="r_branch" style="unicode-bidi: embed; direction: rtl; text-align: right;">ناوی لق / فرع: <span>' . $row['branch'] . '</span></td>
        <td></td>
    </tr>
    <tr>
        <td colspan="2" class="r_name" style="unicode-bidi: embed; direction: rtl; text-align: right;">'.$languages['AR']['name'].' '.$languages['AR']['or'].' '.$languages['AR']['expenses_receipt_number'].': <span id="r_name_value_1" class = "dotted_line">' . $row['name'] . '</span></td>
    </tr>
    <tr>
        <td colspan="2" class="r_amount" style="unicode-bidi: embed; direction: rtl; text-align: right;">'.$languages['AR']['expenses_amount'].': (<span class="span_number" id="r_amount_value">' . $integer_amount . '</span>) <span class = "dotted_line"><span  id="r_money_type_value" class = "dotted_line">' .$amount_text_arabic. ' ' . $currencylabel_ar . '</span></td>
    </tr>
    <tr>
        <td colspan="2" class="r_cause" style="unicode-bidi: embed; direction: rtl; text-align: right;">'.$languages['AR']['receipt_cause'].': <span id="r_cause_value" class = "dotted_line">' . $row['cause'] . '</span></td>
    </tr>
    <tr>
        <td colspan="2" class="r_note" style="unicode-bidi: embed; direction: rtl; text-align: right;">'.$languages['AR']['note'].': <span id="r_note_value" class = "dotted_line">' . $row['note'] . '</span></td>
    </tr>
    <tr>
        <td colspan = "2" style = "height: 30px;"></td>
    </tr>
    <tr>
        <td colspan = "2" class="r_giver_name" style="unicode-bidi: embed; direction: rtl; text-align: center; min-width: 390px; ">'.$languages['AR']['receipt_employee'].': <span>' . $row['username_kurdish'] . '</span></td>
    </tr>
    <tr>
        <td colspan = "2" style = "height: 100px;"></td>
    </tr>
  </tbody>
</table>

<table class="receipt_show_table2">
<tbody>
    <tr>
        <td colspan = "2" style = "height: 120px;"></td>
    </tr>
    <tr>
        <td class="r_receipt_number">'.$languages['AR']['receipt_number'].': <span>' . $row['receipt_number'] . '</span></td>
        <td class="r_type" colspan = "2">'.$languages['AR']['receipt_type'].': '.$languages['AR']['give'].' (<span id="r_type">' . $type_ar . '</span>)</td>
    </tr>
    <tr class = "dashed_line">
        <td class="r_date">'.$languages['AR']['date'].': <span>' . $row['date'] . '</span></td>
        <td colspan = "2" class="r_branch" style="unicode-bidi: embed; direction: rtl; text-align: right;">ناوی لق / فرع: <span>' . $row['branch'] . '</span></td>
        <td></td>
    </tr>
    <tr>
        <td colspan="2" class="r_name" style="unicode-bidi: embed; direction: rtl; text-align: right;">'.$languages['AR']['name'].' '.$languages['AR']['or'].' '.$languages['AR']['expenses_receipt_number'].': <span id="r_name_value_1" class = "dotted_line">' . $row['name'] . '</span></td>
    </tr>
    <tr>
        <td colspan="2" class="r_amount" style="unicode-bidi: embed; direction: rtl; text-align: right;">'.$languages['AR']['expenses_amount'].': (<span class="span_number" id="r_amount_value">' . $integer_amount . '</span>) <span class = "dotted_line"><span  id="r_money_type_value" class = "dotted_line">' .$amount_text_arabic. ' ' . $currencylabel_ar . '</span></td>
    </tr>
    <tr>
        <td colspan="2" class="r_cause" style="unicode-bidi: embed; direction: rtl; text-align: right;">'.$languages['AR']['receipt_cause'].': <span id="r_cause_value" class = "dotted_line">' . $row['cause'] . '</span></td>
    </tr>
    <tr>
        <td colspan="2" class="r_note" style="unicode-bidi: embed; direction: rtl; text-align: right;">'.$languages['AR']['note'].': <span id="r_note_value" class = "dotted_line">' . $row['note'] . '</span></td>
    </tr>
    <tr>
        <td colspan = "2" style = "height: 30px;"></td>
    </tr>
    <tr>
        <td colspan = "2" class="r_giver_name" style="unicode-bidi: embed; direction: rtl; text-align: center; min-width: 390px; ">'.$languages['AR']['receipt_employee'].': <span>' . $row['username_kurdish'] . '</span></td>
    </tr>
    <tr>
        <td colspan = "2" style = "height: 100px;"></td>
    </tr>
  </tbody>
</table>
</div>
</div>

 <script>
  function selectKurdish() {
    document.getElementById(\'kurdish_contract\').classList.remove(\'hidden\');
      document.getElementById(\'arabic_contract\').classList.add(\'hidden\');
      window.print();
  }
  function selectArabic() {
    document.getElementById(\'kurdish_contract\').classList.add(\'hidden\');
      document.getElementById(\'arabic_contract\').classList.remove(\'hidden\');
      window.print();
  }
  </script>  
  
    ';
} else {
echo '
<html>
<head>
    <title>'.$translations['print'].'</title>
    <link rel="stylesheet" href="/css/receipt_print_style.css?v='.$css_version.'">
    <meta charset="UTF-8">
</head>

<body>
    
<div class="nav">
      <ul class="navbar">
      <li><a href="give_receipt.php">'.$translations['back'].'</a></li>
        <div class="dropdown">
        <button class="dropbtn">'.$translations['print'].'</button>
        <div class="dropdown-content">
        <a href="#" onclick="selectKurdish()">کوردی</a>
        <a href="#" onclick="selectArabic()">عربي</a>
        </div>
        </div>
      </ul>
</div>

<div id="kurdish_contract" class="' . $kurdishHidden . '">
<div class="receipt_show">
<table class="receipt_show_table1">
<tbody>
    <tr>
        <td colspan = "2" style = "height: 120px;"></td>
    </tr>
    <tr>
        <td class="r_receipt_number">'.$languages['KU']['receipt_number'].': <span>' . $row['receipt_number'] . '</span></td>
        <td class="r_type" colspan = "2">'.$languages['KU']['receipt_type'].': '.$languages['KU']['give'].' (<span id="r_type">' . $type_ku . '</span>)</td>
    </tr>
    <tr class = "dashed_line">
        <td class="r_date">'.$languages['KU']['date'].': <span>' . $row['date'] . '</span></td>
        <td colspan = "2" class="r_branch" style="unicode-bidi: embed; direction: rtl; text-align: right;">ناوی لق / فرع: <span>' . $row['branch'] . '</span></td>
        <td></td>
    </tr>
    <tr>
        <td colspan="2" class="r_name" style="unicode-bidi: embed; direction: rtl;">'.$languages['KU']['given_to'].' : <span id="r_name_value_1" class = "dotted_line">' . $row['name'] . '</span></td>
    </tr>
    <tr>
        <td colspan="2" class="r_amount" style="unicode-bidi: embed; direction: rtl;">'.$languages['KU']['receipt_amount'].': (<span class="span_number" id="r_amount_value" >' . $integer_amount . '</span>) <span class = "dotted_line"><span  id="r_money_type_value" class = "dotted_line">' .$amount_text_kurdish. ' ' . $currencylabel_ku . '</span></td>
    </tr>
    <tr>
        <td colspan="2" class="r_cause" style="unicode-bidi: embed; direction: rtl;">'.$languages['KU']['receipt_cause'].': <span id="r_cause_value" class = "dotted_line">' . $row['cause'] . '</span></td>
    </tr>
    <tr>
        <td colspan="2" class="r_note" style="unicode-bidi: embed; direction: rtl;">'.$languages['KU']['note'].': <span id="r_note_value" class = "dotted_line">' . $row['note'] . '</span></td>
    </tr>
    <tr>
        <td colspan = "2" style = "height: 30px;"></td>
    </tr>
    <tr>
        <td class="r_name" style="unicode-bidi: embed; direction: rtl; text-align: center; min-width: 390px; ">'.$languages['KU']['receipt_receiver_name_one'].': <span id="r_name_value_2">' . $row['name'] . '</span></td>
        <td colspan="2" class="r_receiver_name" style="unicode-bidi: embed; direction: rtl; text-align: center; min-width: 390px; ">'.$languages['KU']['receipt_employee'].': <span>' . $row['username_kurdish'] . '</span></td>
    </tr>
    <tr>
        <td colspan = "2" style = "height: 100px;"></td>
    </tr>
  </tbody>
</table>


<table class="receipt_show_table2">
<tbody>
    <tr>
        <td colspan = "2" style = "height: 120px;"></td>
    </tr>
    <tr>
        <td class="r_receipt_number">'.$languages['KU']['receipt_number'].': <span>' . $row['receipt_number'] . '</span></td>
        <td class="r_type" colspan = "2">'.$languages['KU']['receipt_type'].': '.$languages['KU']['give'].' (<span id="r_type">' . $type_ku . '</span>)</td>
    </tr>
    <tr class = "dashed_line">
        <td class="r_date">'.$languages['KU']['date'].': <span>' . $row['date'] . '</span></td>
        <td colspan = "2" class="r_branch" style="unicode-bidi: embed; direction: rtl; text-align: right;">ناوی لق / فرع: <span>' . $row['branch'] . '</span></td>
        <td></td>
    </tr>
    <tr>
        <td colspan="2" class="r_name" style="unicode-bidi: embed; direction: rtl;">'.$languages['KU']['given_to'].' : <span id="r_name_value_1" class = "dotted_line">' . $row['name'] . '</span></td>
    </tr>
    <tr>
        <td colspan="2" class="r_amount" style="unicode-bidi: embed; direction: rtl;">'.$languages['KU']['receipt_amount'].': (<span class="span_number" id="r_amount_value" >' . $integer_amount . '</span>) <span class = "dotted_line"><span  id="r_money_type_value" class = "dotted_line">' .$amount_text_kurdish. ' ' . $currencylabel_ku . '</span></td>
    </tr>
    <tr>
        <td colspan="2" class="r_cause" style="unicode-bidi: embed; direction: rtl;">'.$languages['KU']['receipt_cause'].': <span id="r_cause_value" class = "dotted_line">' . $row['cause'] . '</span></td>
    </tr>
    <tr>
        <td colspan="2" class="r_note" style="unicode-bidi: embed; direction: rtl;">'.$languages['KU']['note'].': <span id="r_note_value" class = "dotted_line">' . $row['note'] . '</span></td>
    </tr>
    <tr>
        <td colspan = "2" style = "height: 30px;"></td>
    </tr>
    <tr>
        <td class="r_name" style="unicode-bidi: embed; direction: rtl; text-align: center; min-width: 390px; ">'.$languages['KU']['receipt_receiver_name_one'].': <span id="r_name_value_2">' . $row['name'] . '</span></td>
        <td colspan="2" class="r_receiver_name" style="unicode-bidi: embed; direction: rtl; text-align: center; min-width: 390px; ">'.$languages['KU']['receipt_employee'].': <span>' . $row['username_kurdish'] . '</span></td>
    </tr>
    <tr>
        <td colspan = "2" style = "height: 100px;"></td>
    </tr>
  </tbody>
</table>
</div>
</div>


<div id="arabic_contract" class="' . $arabicHidden . '">
<div class="receipt_show">
<table class="receipt_show_table1">
<tbody>
    <tr>
        <td colspan = "2" style = "height: 120px;"></td>
    </tr>
    <tr>
        <td class="r_receipt_number">'.$languages['AR']['receipt_number'].': <span>' . $row['receipt_number'] . '</span></td>
        <td class="r_type" colspan = "2">'.$languages['AR']['receipt_type'].': '.$languages['AR']['give'].' (<span id="r_type">' . $type_ar . '</span>)</td>
    </tr>
    <tr class = "dashed_line">
        <td class="r_date">'.$languages['AR']['date'].': <span>' . $row['date'] . '</span></td>
        <td colspan = "2" class="r_branch" style="unicode-bidi: embed; direction: rtl; text-align: right;">ناوی لق / فرع: <span>' . $row['branch'] . '</span></td>
        <td></td>
    </tr>
    <tr>
        <td colspan="2" class="r_name" style="unicode-bidi: embed; direction: rtl;">'.$languages['AR']['given_to'].' : <span id="r_name_value_1" class = "dotted_line">' . $row['name'] . '</span></td>
    </tr>
    <tr>
        <td colspan="2" class="r_amount" style="unicode-bidi: embed; direction: rtl;">'.$languages['AR']['receipt_amount'].': (<span class="span_number" id="r_amount_value">' . $integer_amount . '</span>) <span class = "dotted_line"><span  id="r_money_type_value" class = "dotted_line">' .$amount_text_arabic. ' ' . $currencylabel_ar . '</span></td>
    </tr>
    <tr>
        <td colspan="2" class="r_cause" style="unicode-bidi: embed; direction: rtl;">'.$languages['AR']['receipt_cause'].': <span id="r_cause_value" class = "dotted_line">' . $row['cause'] . '</span></td>
    </tr>
    <tr>
        <td colspan="2" class="r_note" style="unicode-bidi: embed; direction: rtl;">'.$languages['AR']['note'].': <span id="r_note_value" class = "dotted_line">' . $row['note'] . '</span></td>
    </tr>
    <tr>
        <td colspan = "2" style = "height: 30px;"></td>
    </tr>
    <tr>
        <td class="r_name" style="unicode-bidi: embed; direction: rtl; text-align: center; min-width: 390px; ">'.$languages['AR']['receipt_receiver_name_one'].': <span id="r_name_value_2">' . $row['name'] . '</span></td>
        <td colspan="2" class="r_receiver_name" style="unicode-bidi: embed; direction: rtl; text-align: center; min-width: 390px; ">'.$languages['AR']['receipt_employee'].': <span>' . $row['username_kurdish'] . '</span></td>
    </tr>
    <tr>
        <td colspan = "2" style = "height: 100px;"></td>
    </tr>
  </tbody>
</table>


<table class="receipt_show_table2">
<tbody>
    <tr>
        <td colspan = "2" style = "height: 120px;"></td>
    </tr>
    <tr>
        <td class="r_receipt_number">'.$languages['AR']['receipt_number'].': <span>' . $row['receipt_number'] . '</span></td>
        <td class="r_type" colspan = "2">'.$languages['AR']['receipt_type'].': '.$languages['AR']['give'].' (<span id="r_type">' . $type_ar . '</span>)</td>
    </tr>
    <tr class = "dashed_line">
        <td class="r_date">'.$languages['AR']['date'].': <span>' . $row['date'] . '</span></td>
        <td colspan = "2" class="r_branch" style="unicode-bidi: embed; direction: rtl; text-align: right;">ناوی لق / فرع: <span>' . $row['branch'] . '</span></td>
        <td></td>
    </tr>
    <tr>
        <td colspan="2" class="r_name" style="unicode-bidi: embed; direction: rtl;">'.$languages['AR']['given_to'].' : <span id="r_name_value_1" class = "dotted_line">' . $row['name'] . '</span></td>
    </tr>
    <tr>
        <td colspan="2" class="r_amount" style="unicode-bidi: embed; direction: rtl;">'.$languages['AR']['receipt_amount'].': (<span class="span_number" id="r_amount_value">' . $integer_amount . '</span>) <span class = "dotted_line"><span  id="r_money_type_value" class = "dotted_line">' .$amount_text_arabic. ' ' . $currencylabel_ar . '</span></td>
    </tr>
    <tr>
        <td colspan="2" class="r_cause" style="unicode-bidi: embed; direction: rtl;">'.$languages['AR']['receipt_cause'].': <span id="r_cause_value" class = "dotted_line">' . $row['cause'] . '</span></td>
    </tr>
    <tr>
        <td colspan="2" class="r_note" style="unicode-bidi: embed; direction: rtl;">'.$languages['AR']['note'].': <span id="r_note_value" class = "dotted_line">' . $row['note'] . '</span></td>
    </tr>
    <tr>
        <td colspan = "2" style = "height: 30px;"></td>
    </tr>
    <tr>
        <td class="r_name" style="unicode-bidi: embed; direction: rtl; text-align: center; min-width: 390px; ">'.$languages['AR']['receipt_receiver_name_one'].': <span id="r_name_value_2">' . $row['name'] . '</span></td>
        <td colspan="2" class="r_receiver_name" style="unicode-bidi: embed; direction: rtl; text-align: center; min-width: 390px; ">'.$languages['AR']['receipt_employee'].': <span>' . $row['username_kurdish'] . '</span></td>
    </tr>
    <tr>
        <td colspan = "2" style = "height: 100px;"></td>
    </tr>
  </tbody>
</table>
</div>
</div>

<script>
  function selectKurdish() {
    document.getElementById(\'kurdish_contract\').classList.remove(\'hidden\');
      document.getElementById(\'arabic_contract\').classList.add(\'hidden\');
      window.print();
  }
  function selectArabic() {
    document.getElementById(\'kurdish_contract\').classList.add(\'hidden\');
      document.getElementById(\'arabic_contract\').classList.remove(\'hidden\');
      window.print();
  }
  </script>  



    ';
}
}

}

} else {
    echo "No records found.";
}

$conn->close();
?>