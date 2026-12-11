<?php
session_start();
date_default_timezone_set('Asia/Baghdad');
if (!isset($_SESSION['username']) || $_SESSION['username'] === 'admin') {
  header("Location: index.php");
  exit();
  
if ($_SESSION['username'] === 'admin') {
  header("Location: admin_database.php");
  exit();
}
}

require_once('special/database_connection.php');
$conn = mysqli_connect($config['db']['host'], $config['db']['username'], $config['db']['password'], $config['db']['database']);
mysqli_set_charset($conn, "utf8");
if (!$conn) {
  die('Connection failed: ' . mysqli_connect_error());
}

include_once 'languages.php';
$language = isset($_SESSION['language']) ? $_SESSION['language'] : 'KU';
$language = isset($_SESSION['language']) ? $_SESSION['language'] : 'KU';
if (isset($_GET['lang'])) {
    $language = ($_GET['lang'] === 'AR' || $_GET['lang'] === 'KU') ? $_GET['lang'] : 'KU';
    $_SESSION['language'] = $language;
}
$translations = $languages[$language];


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

$username = $_SESSION['username'];

$contracts_query = "SELECT COUNT(*) AS total_contracts FROM sell_contract JOIN rent_contract ON sell_contract.username = rent_contract.username WHERE sell_contract.username = '$username' AND sell_contract.deleted = 0 AND rent_contract.deleted = 0";
$contracts_result = mysqli_query($conn, $contracts_query);
$total_contracts_row = mysqli_fetch_assoc($contracts_result);
$total_contracts = $total_contracts_row['total_contracts'];

if($total_contracts <= 0){
    $total_contracts = 0;
}

$receipts_query = "SELECT COUNT(*) AS total_receipts FROM receipt WHERE username = '$username' AND deleted = 0";
$receipts_result = mysqli_query($conn, $receipts_query);
$total_receipts_row = mysqli_fetch_assoc($receipts_result);
$total_receipts = $total_receipts_row['total_receipts'];

if($total_receipts <= 0){
    $total_receipts = 0;
}

$revenue_query = "SELECT SUM(amount_usd) AS total_revenue FROM receipt WHERE username = '$username' AND deleted = 0 AND type = 'commission'";
$revenue_result = mysqli_query($conn, $revenue_query);
$total_revenue_row = mysqli_fetch_assoc($revenue_result);
$total_revenue = $total_revenue_row['total_revenue'];

if($total_revenue <= 0){
    $total_revenue = 0;
}

$currentMonth = date('m');
$currentYear = date('Y');
$monthly_revenue_query = "SELECT SUM(amount_usd) AS monthly_revenue FROM receipt WHERE username = '$username' AND MONTH(date) = $currentMonth AND YEAR(date) = $currentYear AND deleted = 0 AND type = 'commission'";
$monthly_revenue_result = mysqli_query($conn, $monthly_revenue_query);
$monthly_revenue_row = mysqli_fetch_assoc($monthly_revenue_result);
$monthly_revenue = $monthly_revenue_row['monthly_revenue'];

if($monthly_revenue <= 0){
    $monthly_revenue = 0;
}

mysqli_close($conn);
?>




<!DOCTYPE html>
<html lang="<?php echo strtolower($language); ?>">
<head>
    <meta charset="UTF-8">
    <title>Employee Database</title>
    <?php require_once('css/css_version.php'); ?>
    <link rel="stylesheet" href="/css/homestyle.css?v=<?php echo $css_version; ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</head>


<body>
<!-- <table class = "header">
        <tbody>
            <tr>
                <td style="padding: 0; margin: 0"><img src="special/logo.png" alt="Company Logo" style="max-width: 120px; height: auto;"></td>
            <td><?php if($language === 'KU') {
            echo $company_job_kurdish;
            } else {
            echo $company_job_arabic;}?></td>
            </tr>
        </tbody>
</table> -->

<ul class="navbar">
    <li><a class = 'navbar_anchor' href="logout.php" style = 'color: red;'><?php echo $translations['logout']; ?></a></li>
    <a href="?lang=AR"><img src="/image/iraq.png" class = 'button-icon' title="عربي"></a>
    <a href="?lang=KU"><img src="/image/kurdistan.png" class = 'button-icon' title="کوردی"></a>
    <li><p id="current-time" style = 'font-family: serif;'><?php echo date('H:i'); ?></p></li>
    <li><p style = 'font-family: serif;'><?php $currentDate = date('Y-m-d'); echo $currentDate; ?></p></li>
    <li><p> <?php echo ($_SESSION['username_kurdish']); ?></p></li>
    <li><p><?php echo $translations['branch_name']; ?>:<?php echo ($_SESSION['branch']);?></p></li>
    <li><a class = 'navbar_anchor' href="change_password.php"><?php echo $translations['change_password']; ?></a></li>
    <li><img src="/image/sms_icon.png" alt="sms" style="width: 40px; height: 40px; cursor: pointer;" onclick="redirectToPage();" title="<?php echo $translations['sms_to_admin']; ?>"></li>
</ul>


<table class="content">
    <tr>
        <td><div class="button">
        <button><span class = 'button-text'><?php echo $translations['police']; ?></span><img src="/image/police.png" class = 'button-icon'></button>
        <div class="button_content">
            <?php if ($_SESSION['police_add'] === 1) { ?>
                <a href="police.php"><span class = 'button-text'><?php echo $translations['police_add']; ?></span><img src="/image/add.png" class = 'button-icon'></a>
                <?php } ?>
        <a href="police_print.php"><span class = 'button-text'><?php echo $translations['print']; ?></span><img src="/image/search.png" class = 'button-icon'></a>
        </div>
        </div>
        </td>
        
    <td><div class="button">
    <button><span class = 'button-text'><?php echo $translations['receipt']; ?></span><img src="/image/receipt.png" class = 'button-icon'></button>
    <div class="button_content">
        <?php if ($_SESSION['receipt_add'] === 1) { ?>
                <a href="receive_receipt.php"><span class = 'button-text'><?php echo $translations['receive']; ?></span><img src="/image/income.png" class = 'button-icon'></a>
                <a href="give_receipt.php"><span class = 'button-text'><?php echo $translations['give']; ?></span><img src="/image/expense.png" class = 'button-icon'></a>
                <?php } ?>
      <a href="receipt_search.php"><span class = 'button-text'><?php echo $translations['receipt_search']; ?></span><img src="/image/search.png" class = 'button-icon'></a>
    </div>
    </div></td>
    
    <td><div class="button">
    <button><span class = 'button-text'><?php echo $translations['rent']; ?></span><img src="/image/sell_contract.png" class = 'button-icon'></button>
    <div class="button_content">
        <?php if ($_SESSION['contract_add'] === 1) { ?>
                <a href="rent.php"><span class = 'button-text'><?php echo $translations['new_contract']; ?></span><img src="/image/add.png" class = 'button-icon'></a>
                <?php } ?>
      
      <a href="rent_contract_search.php" style = 'font-size: 17px; '><span class = 'button-text'><?php echo $translations['contract_print_search']; ?></span><img src="/image/search.png" class = 'button-icon'></a>
    </div>
    </div></td>
    
    <td><div class="button">
        <button><span class = 'button-text'><?php echo $translations['sell']; ?></span><img src="/image/sell_contract.png" class = 'button-icon'></button>
        <div class="button_content">
            <?php if ($_SESSION['contract_add'] === 1) { ?>
                <a href="sell.php"><span class = 'button-text'><?php echo $translations['new_contract']; ?></span><img src="/image/add.png" class = 'button-icon'></a>
                <?php } ?>
        <a href="sell_contract_search.php" style = 'font-size: 17px;'><span class = 'button-text'><?php echo $translations['contract_print_search']; ?></span> <img src="/image/search.png" class = 'button-icon'></a>
        </div>
        </div>
    </td>
    </tr>
    <tr>
        
        <td><div class="button">
        <button><span class = 'button-text'><?php echo $translations['rent_ask']; ?></span><img src="/image/ask_publish.png" class = 'button-icon'></button>
        <div class="button_content">
            <?php if ($_SESSION['ask_publish_add'] === 1) { ?>
                <a href="rent_ask.php"><span class = 'button-text'><?php echo $translations['add']; ?></span><img src="/image/add.png" class = 'button-icon'></a>
                <?php } ?>
        
        <a href="rent_ask_search.php"><span class = 'button-text'><?php echo $translations['search']; ?></span><img src="/image/search.png" class = 'button-icon'></a>
        </div>
        </div>
        </td>
    
        <td><div class="button">
        <button><span class = 'button-text'><?php echo $translations['sell_ask']; ?></span><img src="/image/ask_publish.png" class = 'button-icon'></button>
        <div class="button_content">
            <?php if ($_SESSION['ask_publish_add'] === 1) { ?>
                <a href="sell_ask.php"><span class = 'button-text'><?php echo $translations['add']; ?></span><img src="/image/add.png" class = 'button-icon'></a>
                <?php } ?>
        
        <a href="sell_ask_search.php"><span class = 'button-text'><?php echo $translations['search']; ?></span><img src="/image/search.png" class = 'button-icon'></a>
        </div>
        </div>
        </td>
        
        <td><div class="button">
        <button><span class = 'button-text'><?php echo $translations['rent_publish']; ?></span><img src="/image/ask_publish.png" class = 'button-icon'></button>
        <div class="button_content">
            <?php if ($_SESSION['ask_publish_add'] === 1) { ?>
                <a href="rent_publish.php"><span class = 'button-text'><?php echo $translations['add']; ?></span><img src="/image/add.png" class = 'button-icon'></a>
                <?php } ?>
        
        <a href="rent_publish_search.php"><span class = 'button-text'><?php echo $translations['search']; ?></span><img src="/image/search.png" class = 'button-icon'></a>
        </div>
        </div>
        </td>
        
        <td><div class="button">
        <button><span class = 'button-text'><?php echo $translations['sell_publish']; ?></span><img src="/image/ask_publish.png" class = 'button-icon'></button>
        <div class="button_content">
            <?php if ($_SESSION['ask_publish_add'] === 1) { ?>
                <a href="sell_publish.php"><span class = 'button-text'><?php echo $translations['add']; ?></span><img src="/image/add.png" class = 'button-icon'></a>
                <?php } ?>
        
        <a href="sell_publish_search.php"><span class = 'button-text'><?php echo $translations['search']; ?></span><img src="/image/search.png" class = 'button-icon'></a>
        </div>
        </div>
        </td>
        
        
   </tr>
   
   <tr>
       <td><div class="button">
        <button><span class = 'button-text' style = 'font-size: 18px;'><?php echo $translations['projects']; ?></span><img src="/image/book.png" class = 'button-icon'></button>
        <div class="button_content">
                <?php if ($_SESSION['projects_add'] === 1) { ?>
                <a href="projects.php" style = 'font-size: 18px;'><span class = 'button-text'><?php echo $translations['projects_add']; ?></span><img src="/image/add.png" class = 'button-icon'></a>
                <?php } ?>
        <a href="projects_search.php"><span class = 'button-text'><?php echo $translations['search']; ?></span><img src="/image/search.png" class = 'button-icon'></a>
        </div>
        </div>
        </td>
        
       <td><div class="button">
        <button><span class = 'button-text'><?php echo $translations['realestates']; ?></span><img src="/image/book.png" class = 'button-icon'></button>
        <div class="button_content">
            <?php if ($_SESSION['realestates_add'] === 1) { ?>
                <a href="realestates.php"><span class = 'button-text'><?php echo $translations['realestates_add']; ?></span><img src="/image/add.png" class = 'button-icon'></a>
                <a href="realestates_add_new_employee_search.php"><span class = 'button-text'><?php echo $translations['realestates_add_employee']; ?></span><img src="/image/add.png" class = 'button-icon'></a>
               
            <?php } ?>
             <a href="realestates_search.php"><span class = 'button-text'><?php echo $translations['search']; ?></span><img src="/image/search.png" class = 'button-icon'></a>
                
        </div>
        </div>
        </td>
    
       <td><div class="button">
       <button><span class = 'button-text'><?php echo $translations['vault']; ?></span><img src="/image/vault.png" class = 'button-icon'></button>
       <div class="button_content">
           <?php if ($_SESSION['vault'] === 1) { ?>
                <a href="branch_vault.php"><span class = 'button-text'><?php echo $translations['vault_search']; ?></span><img src="/image/vault_search.png" class = 'button-icon'></a>
                <a href="profit_loss.php" style = 'font-size: 18px;'><span class = 'button-text'><?php echo $translations['profit_loss']; ?></span><img src="/image/report.png" class = 'button-icon'></a>
                <?php } ?>
       
       </div>
       </div></td>
       
       <td><div class="button">
       <button><span class = 'button-text'><?php echo $translations['rent_system']; ?></span><img src="/image/rent_system.png" class = 'button-icon'></button>
       <div class="button_content">
           <?php if ($_SESSION['rent_system_add'] === 1) { ?>
                <a href="rent_system_add.php"><span class = 'button-text'><?php echo $translations['rent_system_add']; ?></span><img src="/image/add.png" class = 'button-icon'></a>
                <?php } ?>
       
       <a href="rent_system_search.php"><span class = 'button-text'><?php echo $translations['search']; ?></span><img src="/image/search.png" class = 'button-icon'></a>
       </div>
       </div></td>
       
   </tr>
   <tr class = 'insights-row'>
        <td class='insights' id='monthly_revenue_cell'>
            <?php echo $translations['monthly_revenue']; ?><br>
            $<span id='monthly_revenue_value'>0</span>
        </td>
        <td class='insights' id='total_revenue_cell'>
            <?php echo $translations['total_revenue']; ?><br>
            $<span id='total_revenue_value'>0</span>
        </td>
        <td class='insights' id='all_receipts_cell'>
            <?php echo $translations['all_receipts']; ?><br>
            <span id='all_receipts_value'>0</span>
        </td>
        <td class='insights' id='all_contracts_cell'>
            <?php echo $translations['all_contracts']; ?><br>
            <span id='all_contracts_value'>0</span>
        </td>
    </tr>
</table>

</body>
<footer>
    <p class="footer p"><?php echo date("Y"); ?> &#169 E.M.S (Entity Management System Co.). all rights reserved.</p>
</footer>
</html>


<script>
    
    
    setInterval(function() {
      var currentTime = new Date().toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'});
      document.getElementById("current-time").innerHTML = currentTime;
    }, 1000);
    
    
        function redirectToPage() {
            window.location.href = "sms_to_admin.php"; // Replace with your desired URL
        }
        
        
        
        function animateValue(id, start, end, duration) {
        // Calculate the range of values
        var range = end - start;
        // Calculate the increment value for each step
        var increment = range / duration;
        // Initialize the current value at the starting point
        var current = start;
        // Get the target element
        var element = document.getElementById(id);
        // Create an interval to update the value every 1 millisecond
        var timer = setInterval(function() {
            // Update the current value by the increment
            current += increment;
            // Round the current value to avoid decimal issues
            element.textContent = Math.round(current);
            // If the current value reaches or exceeds the end value, stop the interval
            if (current >= end) {
                clearInterval(timer);
                element.textContent = end; // Ensure the final value is accurate
            }
        }, 1);
    }

    // Call the animateValue function for each element
    animateValue('monthly_revenue_value', 0, <?php echo $monthly_revenue ?>, 300); // Example parameters: start from 0, end at 1000, duration 5 seconds (5000 milliseconds)
    animateValue('total_revenue_value', 0, <?php echo $total_revenue ?>, 300); // Example parameters: start from 0, end at 5000, duration 10 seconds (10000 milliseconds)
    animateValue('all_receipts_value', 0, <?php echo $total_receipts ?>, 300); // Example parameters: start from 0, end at 2000, duration 8 seconds (8000 milliseconds)
    animateValue('all_contracts_value', 0, <?php echo $total_contracts ?>, 300); // Example parameters: start from 0, end at 3000, duration 6 seconds (6000 milliseconds)

</script>
