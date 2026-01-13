<?php
// src/config/database.php

// PENTING: Di dalam Docker, hostnya adalah nama service database, yaitu 'db'
$host = 'db';
$user = 'root';
$pass = 'root';
$db   = 'parking_db';

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    // Tampilkan error kalau gagal konek
    die("KONEKSI DATABASE MATI: " . $conn->connect_error);
}
