<?php
include "db.php";

if (isset($_POST['add'])) {
    $name = $_POST['name'];

    $stmt = $conn->prepare("INSERT INTO candidates (name, votes) VALUES (?, 0)");
    $stmt->bind_param("s", $name);
    $stmt->execute();

    $msg = "Candidate added!";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Candidate</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

<div class="card p-4 shadow">

<h3>Add Candidate</h3>

<?php if(isset($msg)) { ?>
<div class="alert alert-success"><?= $msg; ?></div>
<?php } ?>

<form method="POST">
<input class="form-control mb-2" name="name" placeholder="Candidate Name" required>
<button class="btn btn-primary" name="add">Add</button>
</form>

</div>

</div>

</body>
</html>