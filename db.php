<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "struk_listrik";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>
