<?php
// Menggunakan null coalescing operator
$username = $_GET['username'] ?? 'Guest';

echo "Selamat datang, " . $username . "\n";
?>