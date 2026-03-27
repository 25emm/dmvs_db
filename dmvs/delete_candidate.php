<?php
include "db.php";

$id = $_GET['id'];

$conn->query("DELETE FROM candidates WHERE id=$id");

header("Location: manage_candidates.php");
exit();
?>