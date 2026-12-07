<?php
session_start();

$host = 'localhost';
$user = 'root';
$pass = '';
$db = 'my_database';

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("koneksi database gagal: " . $conn->connect_error);
}

// helper untuk santisasi input
function sanitize_input($data) {
    return htmlspecialchars(stripslashes(trim($data)));
}
