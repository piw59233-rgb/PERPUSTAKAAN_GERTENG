<?php
$root = "localhost";
$username = "root";
$password = "";
$database = "takaan";

$conn = mysqli_connect($root, $username, $password, $database);
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

$konek = $conn; // alias for legacy pages that use $konek

