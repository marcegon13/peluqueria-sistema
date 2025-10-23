<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'sistema_peluqueria';

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}
?>