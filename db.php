<?php
$host = "sql111.infinityfree.com";
$user = "if0_41934755";
$pass = "yZiz4mxzzYTj2rO";
$db   = "if0_41934755_luvlaundry";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
