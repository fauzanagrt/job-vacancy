<?php
/**
 * config/db.php
 * Koneksi database dan konstanta path dasar.
 */

// Mendefinisikan path dasar project (mengarah ke folder job-vacancy/)
define('BASE_PATH', dirname(__DIR__) . DIRECTORY_SEPARATOR);

$host = 'localhost';
$username = 'root';
$password = '';
$database = 'jobdb';

$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    die('Koneksi database gagal: ' . $conn->connect_error);
}

$conn->set_charset('utf8mb4');
