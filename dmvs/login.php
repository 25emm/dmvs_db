<?php
include "db.php";
session_start();

if (isset($_GET['registered'])) {
    echo "<p style='color:green;text-align:center;'>Account created successfully. Please login.</p>";
}

if (isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $result = $conn->query("SELECT * FROM users WHERE email='$email'");

    if ($result && $result->num_rows == 1) {
        $row = $result->fetch_assoc();

        if (password_verify($password, $row['password'])) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['username'] = $row['username'];
            $_SESSION['role'] = $row['role'];

            header("Location: vote.php");
            exit();
        } else {
            echo "<p style='color:red;text-align:center;'>Wrong password!</p>";
        }
    } else {
        echo "<p style='color:red;text-align:center;'>User not found!</p>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>Login</h2>

    <form method="POST">
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" name="login">Login</button>
    </form>

    <p style="text-align:center;">No account? <a href="register.php">Register</a></p>
</div>

</body>
</html>