<?php
include "db.php";

if (isset($_POST['register'])) {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $check = $conn->query("SELECT * FROM users WHERE email='$email' OR username='$username'");

    if ($check->num_rows > 0) {
        echo "<p style='color:red;text-align:center;'>User already exists!</p>";
    } else {
        $conn->query("INSERT INTO users (username, email, password, role) 
                      VALUES ('$username', '$email', '$password', 'user')");

        header("Location: login.php?registered=1");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>Register</h2>

    <form method="POST">
        <input type="text" name="username" placeholder="Username" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" name="register">Register</button>
    </form>

    <p style="text-align:center;">Already have an account? <a href="login.php">Login</a></p>
</div>

</body>
</html>