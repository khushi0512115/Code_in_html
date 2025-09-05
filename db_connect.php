<!-- db_connect.php -->
<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
$servername = "srv1258.hstgr.io";
$username = "u104817117_wt";
$password = "Hitler@123";
$dbname = "u104817117_user_w";
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
else{
    echo "sucessful";
}
?>