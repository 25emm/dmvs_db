<?php
include "db.php";

$id = $_GET['id'];

if (isset($_POST['update'])) {
    $name = $_POST['name'];

    $stmt = $conn->prepare("UPDATE candidates SET name=? WHERE id=?");
    $stmt->bind_param("si", $name, $id);
    $stmt->execute();

    header("Location: manage_candidates.php");
    exit();
}

$result = $conn->query("SELECT * FROM candidates WHERE id=$id");
$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Candidate</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

<div class="card p-4 shadow">

<h3>Edit Candidate</h3>

<form method="POST">

<input class="form-control mb-2" name="name" value="<?= $row['name']; ?>" required>

<button class="btn btn-success" name="update">Update</button>

</form>

</div>

</div>

</body>
</html>