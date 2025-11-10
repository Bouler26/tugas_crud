<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "tugas_crud"; // Database Saya

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die(json_encode(["error" => $conn->connect_error]));
}
?>