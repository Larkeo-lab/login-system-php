<?php
$dbhostname = "localhost";
$dbusername = "root";
$dbpassword =
"";

$dbname =

"php-login-system";

$dbport =

"3306";

$conn = new mysqli($dbhostname, $dbusername,
$dbpassword, $dbname, $dbport);

if ($conn->connect_error) {
die("Connection failed: " . $conn->connect_error);
}