<?php
$host = "localhost";
$dbname = "fitness_club_manager";
$username = "root";
$password = "";

// $host = "localhost";
// $dbname = "np03cs4a240256";
// $username = "np03cs4a240256";
// $password = "bnidtzOFt1";

$conn = new PDO(
    "mysql:host=$host;dbname=$dbname;charset=utf8",
    $username,
    $password
);
$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
?>
