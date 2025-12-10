 <?php
$servername = "database-1.cjygrgfpuzha.ap-southeast-1.rds.amazonaws.com";
$username = "admin";
$password = "sociocharge1234";
$dbName   = "2706152_sc";
 
// Create connection
$conn = new mysqli($servername, $username, $password, $dbName);
var_dump($conn);
// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
echo "Connected successfully";
?> 