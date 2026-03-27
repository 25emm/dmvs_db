<?php
$conn = new mysqli("localhost", "root", "");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$db_selected = $conn->select_db("dmvs_db");

if (!$db_selected) {
    die("Database 'dmvs' not found. Please check phpMyAdmin.");
}
?>