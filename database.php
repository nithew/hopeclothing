<?php
$servername = "db4free.net";
$user = "rewer_admin"; // default XAMPP username
$pass = "8590864611.nm"; // default XAMPP password is blank
$dbname = "rewerdb";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>