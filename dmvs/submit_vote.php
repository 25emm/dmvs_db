<?php
include "db.php";
session_start();

// 🚨 must be logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if (isset($_POST['candidate_id'])) {
    $candidate_id = $_POST['candidate_id'];

    // 🚨 check if already voted
    $check = $conn->query("SELECT * FROM votes WHERE user_id='$user_id'");
    if ($check && $check->num_rows > 0) {
        die("You have already voted!");
    }

    // ✅ insert vote record
    $conn->query("INSERT INTO votes (user_id, candidate_id) VALUES ('$user_id', '$candidate_id')");

    // ✅ update candidate vote count
    $conn->query("UPDATE candidates SET votes = votes + 1 WHERE id='$candidate_id'");

    // redirect to results
    header("Location: results.php");
    exit();

} else {
    echo "No candidate selected!";
}
?>