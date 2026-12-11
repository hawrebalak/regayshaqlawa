<?php
session_start();
ob_start();
date_default_timezone_set('Asia/Baghdad');
if (!isset($_SESSION['username'])) {
  header("Location: index.php");
  exit();
}
?>

<?php
if(!empty($_POST)) {
  require_once('special/database_connection.php');
  $conn = mysqli_connect($config['db']['host'], $config['db']['username'], $config['db']['password'], $config['db']['database']);
  mysqli_set_charset($conn, "utf8");
  // Check connection
  if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
  }

  // Escape user input for security
  $username = $conn->real_escape_string($_SESSION['username']);
  $username_kurdish = $conn->real_escape_string($_SESSION['username_kurdish']);
  $branch = $conn->real_escape_string($_SESSION['branch']);
  $contractor_phone_number = $conn->real_escape_string($_SESSION['contractor_phone_number']);
  $date = $_SESSION['date'] = date('Y-m-d');
  $time = date('H:i:s');
  $police_station = $conn->real_escape_string($_POST['police_station']);
  $location = $conn->real_escape_string($_POST['location']);
  $type = $conn->real_escape_string($_POST['type']);
  $realestate_number = $conn->real_escape_string($_POST['realestate_number']);
  $tenant_name = $conn->real_escape_string($_POST['tenant_name']);
  $tenant_nationality = $conn->real_escape_string($_POST['tenant_nationality']);
  $tenant_location = $conn->real_escape_string($_POST['tenant_location']);
  $tenant_phone_number = $conn->real_escape_string($_POST['tenant_phone_number']);
  $old_tenant_name = $conn->real_escape_string($_POST['old_tenant_name']);
  $old_tenant_nationality = $conn->real_escape_string($_POST['old_tenant_nationality']);
  $old_tenant_new_location = $conn->real_escape_string($_POST['old_tenant_new_location']);
  $old_tenant_phone_number = $conn->real_escape_string($_POST['old_tenant_phone_number']);
  $landlord_name = $conn->real_escape_string($_POST['landlord_name']);
  $landlord_nationality = $conn->real_escape_string($_POST['landlord_nationality']);
  $landlord_location = $conn->real_escape_string($_POST['landlord_location']);
  $landlord_phone_number = $conn->real_escape_string($_POST['landlord_phone_number']);
  $note = $conn->real_escape_string($_POST['note']);

  // Insert the value into the database
  $sql = "INSERT INTO police (username, username_kurdish, branch, contractor_phone_number, date, time, police_station, location, type, realestate_number, tenant_name, tenant_nationality, tenant_location, tenant_phone_number, old_tenant_name, old_tenant_nationality, old_tenant_new_location, old_tenant_phone_number, landlord_name, landlord_nationality, landlord_location, landlord_phone_number, note)
  VALUES ('$username', '$username_kurdish', '$branch', '$contractor_phone_number', '$date', '$time', '$police_station', '$location', '$type', '$realestate_number', '$tenant_name', '$tenant_nationality', '$tenant_location', '$tenant_phone_number', '$old_tenant_name', '$old_tenant_nationality', '$old_tenant_new_location', '$old_tenant_phone_number', '$landlord_name', '$landlord_nationality', '$landlord_location', '$landlord_phone_number', '$note')";
 
 if ($conn->query($sql) === TRUE) {
  // Redirect to another PHP file
  header("Location: police_print.php");
  exit(); // Ensure the current script stops executing after the redirect
} else {
  echo "Error: " . $sql . "<br>" . $conn->error;
}

// Close the database connection
$conn->close();

}
?>
