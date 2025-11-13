<?php
 $host = 'localhost';
 $user = 'root';
 $pass = '';
 $dbname = 'restoran1';

 $conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

session_start();
?>