<?php

const DB_HOST = "";
const DB_NAME = "";
const DB_USER = "";
const DB_PASS = "";

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($conn->connect_error) {

    die("Veritabanı Bağlantı Hatası: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");
?>