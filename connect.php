<?php
$servername = "127.0.0.6";
$porta = "3306";
$username = "root";
$password = "";
$dbname = "biblioteca_asr";
$conn = new mysqli($servername, $username, $password, $dbname, port: $porta);
if ($conn->connect_error) {
    die("Conexão falhou: " . $conn->connect_error);
}
?>
