<?php

$host = "localhost";
$user = "root";
$password = "Bakang@4";
$database = "exchangehub";

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
