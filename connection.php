<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "database 1";
$myport = 3306;
// Create connection
$conn = new mysqli($servername, $username, $password, $dbname, $myport);
// Check connection
if ($conn->connect_error) {
    die("Connection failed: ".$conn->connect_error);
}
// echo "Connected successfully";
    echo "";
?>