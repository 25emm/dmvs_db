<?php
session_start();

if (!isset($_SESSION['admin']) || $_SESSION['admin'] !== true) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-dark px-3">
    <span class="navbar-brand">Admin Dashboard</span>
    <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
</nav>

<div class="container mt-5 text-center">

    <h2 class="mb-4">Manage Voting System</h2>

    <a href="add_candidate.php" class="btn btn-primary m-2">➕ Add Candidate</a>
    <a href="manage_candidates.php" class="btn btn-warning m-2">✏️ Edit/Delete Candidates</a>
    <a href="view_votes.php" class="btn btn-success m-2">📊 View Votes</a>
    <a href="reset_votes.php" class="btn btn-danger m-2">🔄 Reset Votes</a>

</div>

</body>
</html>