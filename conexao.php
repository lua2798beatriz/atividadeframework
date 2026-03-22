<?php
$conn = new mysqli("localhost", "root", "", "escritorio_db");

if ($conn->connect_error) {
    die("Erro: " . $conn->connect_error);
}
?>
