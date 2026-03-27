<?php
include "db.php";
session_start();

/* CHECK ADMIN LOGIN */
if (!isset($_SESSION['admin']) || $_SESSION['admin'] !== true) {
    header("Location: login.php");
    exit();
}

/* RESET VOTES */
$conn->query("UPDATE candidates SET votes = 0");

/* OPTIONAL: also clear vote records */
$conn->query("DELETE FROM votes");

header("Location: admin.php?reset=success");
exit();
?>