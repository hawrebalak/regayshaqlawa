<?php
session_start();
date_default_timezone_set('Asia/Baghdad');
if (!isset($_SESSION['username']) || ($_SESSION['username'] !== 'admin' && $_SESSION['username'] !== 'accountant')) {
  header("Location: user_database.php");
  exit();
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
mysqli_close($conn);
?>


<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Admin Database</title>
    <?php require_once('css/css_version.php'); ?>
  <link rel="stylesheet" href="/css/homestyle.css?v=<?php echo $css_version; ?>">
</head>




<body>
<!--<table class = "header">
        <tbody>
            <tr>
                <td style="padding: 0; margin: 0"><img src="special/logo.png" alt="Company Logo" style="max-width: 120px; height: auto;"></td>
                
                
            <td><?php if($language === 'KU') {
            echo $company_job_kurdish;
            } else {
            echo $company_job_arabic;}?></td>
            </tr>
        </tbody>
</table>-->
    
    
<ul class="navbar">
    <li><a class = 'navbar_anchor' href="logout.php" style = 'color: red;'><?php echo $translations['logout']; ?></a></li>
    <a href="?lang=AR"><img src="/image/iraq.png" class = 'button-icon' title="عربي"></a>
    <a href="?lang=KU"><img src="/image/kurdistan.png" class = 'button-icon' title="کوردی"></a>
    <li><p id="current-time"><?php echo date('H:i'); ?></p></li>
    <li><p><?php $currentDate = date('Y-m-d'); echo $currentDate; ?></p></li>
    <li><p><?php if($_SESSION['username'] === 'admin') {echo $translations['admin'];} else { echo $translations['accountant'];}?></p></li>
    <li><a class = 'navbar_anchor' href="change_password.php"><?php echo $translations['change_password']; ?></a></li>
    <li> <img src="/image/sms_icon.png" alt="sms" style="width: 40px; height: 40px; cursor: pointer;" onclick="redirectToPage();" title="<?php echo $translations['sms_to_employee']; ?>"></li>
</ul>


<table class="content">
    <tr>
        <td><div class="button">
    <button><span class = 'button-text'><?php echo $translations['shareholders']; ?></span><img src="/image/shareholders.png" class = 'button-icon'></button>
    <div class="button_content">
        <?php if ($_SESSION['username'] !== 'accountant') { ?>
      <!--<a href="admin_add_shareholder.php"><span class = 'button-text'><?php echo $translations['shareholder_add']; ?></span><img src="/image/add.png" class = 'button-icon'></a>-->
      <!--<a href="admin_edit_shareholder.php"><span class = 'button-text'><?php echo $translations['change']; ?></span><img src="/image/edit.png" class = 'button-icon'></a>-->
      <a href="admin_shareholder_dividend.php"><span class = 'button-text'><?php echo $translations['shareholder_dividend']; ?></span><img src="/image/dividend.png" class = 'button-icon'></a>
    <?php } ?>
    </div>
    </div></td>
    
    <td><div class="button">
    <button><span class = 'button-text'><?php echo $translations['employee']; ?></span><img src="/image/employee.png" class = 'button-icon'></button>
    <div class="button_content">
        <?php if ($_SESSION['employee'] === 1) { ?>
      <a href="admin_add_employee.php"><span class = 'button-text'><?php echo $translations['employee_add']; ?></span><img src="/image/add.png" class = 'button-icon'></a>
      <a href="admin_edit_employee.php"><span class = 'button-text'><?php echo $translations['employee_edit']; ?></span><img src="/image/edit.png" class = 'button-icon'></a>
      <a href="admin_employee_salary.php"><span class = 'button-text'><?php echo $translations['employee_salary_list']; ?></span><img src="/image/salary.png" class = 'button-icon'></a>
      <a href="admin_employee_evaluation.php"><span class = 'button-text'><?php echo $translations['employee_evaluation']; ?></span><img src="/image/evaluation.png" class = 'button-icon'></a>
      <!-- <a href="admin_login_history.php">مێژووی داخل بوونی کارمەندان</a> -->
      <?php } ?>
    </div>
    </div></td>
    
    <td><div class="button">
    <button><span class = 'button-text'><?php echo $translations['receipt']; ?></span><img src="/image/receipt.png" class = 'button-icon'></button>
    <div class="button_content">
        <?php if ($_SESSION['receipt'] === 1) { ?>
      <a href="admin_receipt_search.php"><span class = 'button-text'><?php echo $translations['admin_receipt_search']; ?></span><img src="/image/receipt_list.png" class = 'button-icon'></a>
      <?php if ($_SESSION['username'] === 'admin') { ?>
      <a href="admin_receive_receipt.php"><span class = 'button-text'><?php echo $translations['receive']; ?></span><img src="/image/income.png" class = 'button-icon'></a>
      <a href="admin_give_receipt.php"><span class = 'button-text'><?php echo $translations['give']; ?></span><img src="/image/expense.png" class = 'button-icon'></a>
    <?php } ?>
    <?php } ?>
    </div>
    </div></td>
    
    <td><div class="button">
    <button><span class = 'button-text'><?php echo $translations['admin_contracts']; ?></span><img src="/image/sell_contract.png" class = 'button-icon'></button>
    <div class="button_content">
        <?php if ($_SESSION['contract'] === 1) { ?>
      <a href="admin_sell_contract_search.php"><span class = 'button-text'><?php echo $translations['buy_and_sell']; ?></span><img src="/image/sell_contract.png" class = 'button-icon'></a>
      <a href="admin_rent_contract_search.php"><span class = 'button-text'><?php echo $translations['rental']; ?></span><img src="/image/sell_contract.png" class = 'button-icon'></a>
    <?php } ?>
    </div>
    </div></td>
    </tr>
    
    <tr>
        
        <td><div class="button">
    <button><span class = 'button-text'><?php echo $translations['ask_publish']; ?></span><img src="/image/ask_publish.png" class = 'button-icon'></button>
    <div class="button_content">
        <?php if ($_SESSION['ask_publish'] === 1) { ?>
      <a href="admin_sell_publish_search.php"><span class = 'button-text'><?php echo $translations['sell_publish']; ?></span><img src="/image/ask_publish.png" class = 'button-icon'></a>
      <a href="admin_rent_publish_search.php"><span class = 'button-text'><?php echo $translations['rent_publish']; ?></span><img src="/image/ask_publish.png" class = 'button-icon'></a>
      <a href="admin_sell_ask_search.php"><span class = 'button-text'><?php echo $translations['sell_ask']; ?></span><img src="/image/ask_publish.png" class = 'button-icon'></a>
      <a href="admin_rent_ask_search.php"><span class = 'button-text'><?php echo $translations['rent_ask']; ?></span><img src="/image/ask_publish.png" class = 'button-icon'></a>
    <?php } ?>
    </div>
    </div></td>
    
       
        
        
    
        <td><div class="button">
    <button><span class = 'button-text'><?php echo $translations['rent_system']; ?></span><img src="/image/rent_system.png" class = 'button-icon'></button>
    <div class="button_content">
        <?php if ($_SESSION['rent_system'] === 1) { ?>
      <a href="admin_rent_system_search.php"><span class = 'button-text'><?php echo $translations['search']; ?></span><img src="/image/search.png" class = 'button-icon'></a>
    <?php } ?>
    </div>
    </div></td>
    
    <td><div class="button">
    <button><span class = 'button-text'><?php echo $translations['vault']; ?></span><img src="/image/vault.png" class = 'button-icon'></button>
    <div class="button_content">
        <?php if ($_SESSION['vault'] === 1) { ?>
      <a href="branch_vault_transfer.php"><span class = 'button-text'><?php echo $translations['branch_vault']; ?></span><img src="/image/vault.png" class = 'button-icon'></a>
      <a href="admin_vault.php"><span class = 'button-text'><?php echo $translations['admin_vault']; ?></span><img src="/image/vault.png" class = 'button-icon'></a>
    <?php } ?>
    </div>
    </div></td>
    
    <td><div class="button">
    <button><span class = 'button-text'><?php echo $translations['admin_profit_loss']; ?></span><img src="/image/income_expense.png" class = 'button-icon'></button>
    <div class="button_content">
        <?php if ($_SESSION['profit_loss'] === 1) { ?>
      <a href="admin_profit_loss.php"><span class = 'button-text'><?php echo $translations['profit_loss']; ?></span><img src="/image/report.png" class = 'button-icon'></a>
    <?php } ?>
    </div>
    </div></td>
    </tr>
    
    <tr>
        <td></td>
        
        <td><?php if ($_SESSION['username'] !== 'accountant') { ?><div class="button">
    <button><span class = 'button-text'><?php echo $translations['accountant']; ?></span><img src="/image/accountant.png" class = 'button-icon'></button>
    <div class="button_content">
        
      <a href="edit_user.php?username=accountant"><span class = 'button-text'><?php echo $translations['employee_edit']; ?></span><img src="/image/edit.png" class = 'button-icon'></a>
      <a href="admin_accountant_salary.php"><span class = 'button-text'><?php echo $translations['accountant_salary']; ?></span><img src="/image/salary.png" class = 'button-icon'></a>
    <?php } ?>
    </div>
    </div></td>
        
         <td><div class="button">
    <button><span class = 'button-text' style = 'font-size: 18px;'><?php echo $translations['projects']; ?></span><img src="/image/book.png" class = 'button-icon'></button>
    <div class="button_content">
        <?php if ($_SESSION['realestates'] === 1) { ?>
      <a href="admin_projects_search.php"><span class = 'button-text'><?php echo $translations['search']; ?></span><img src="/image/search.png" class = 'button-icon'></a>
    <?php } ?>
    </div>
    </div></td>
    
        <td><div class="button">
    <button><span class = 'button-text'><?php echo $translations['realestates']; ?></span><img src="/image/book.png" class = 'button-icon'></button>
    <div class="button_content">
        <?php if ($_SESSION['realestates'] === 1) { ?>
      <a href="admin_realestates_search.php"><span class = 'button-text'><?php echo $translations['search']; ?></span><img src="/image/search.png" class = 'button-icon'></a>
    <?php } ?>
    </div>
    </div></td>
    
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
            window.location.href = "sms_to_employee_search.php"; // Replace with your desired URL
        }
</script>


