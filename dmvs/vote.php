<?php
include "db.php";
session_start();

// 🔐 protect page
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// 🚫 prevent double voting
$check = $conn->query("SELECT * FROM votes WHERE user_id='$user_id'");
if ($check && $check->num_rows > 0) {
    echo "<div class='container'>
            <h3>You have already voted!</h3>
            <a href='results.php'>View Results</a><br><br>
            <a href='logout.php'>Logout</a>
          </div>";
    exit();
}

$candidates = $conn->query("SELECT * FROM candidates");
?>



<div class="container">
    <h2>Welcome, <?php echo $_SESSION['username']; ?></h2>

    <h3>Cast Your Vote</h3>
<?php include "header.php"; ?>

<div class="main">
    <div class="card">
        <h2>Welcome, <?php echo $_SESSION['username']; ?></h2>

        <h3>Cast Your Vote</h3>

        <form method="POST" action="submit_vote.php">
            <?php while ($row = $candidates->fetch_assoc()) { ?>
                <label>
                    <input type="radio" name="candidate_id" value="<?php echo $row['id']; ?>" required>
                    <?php echo $row['name']; ?>
                </label><br><br>
            <?php } ?>

            <button type="submit">Submit Vote</button>
        </form>
    </div>
</div>
    <form method="POST" action="submit_vote.php">
        <?php while ($row = $candidates->fetch_assoc()) { ?>
            <label>
                <input type="radio" name="candidate_id" value="<?php echo $row['id']; ?>" required>
                <?php echo $row['name']; ?>
            </label><br><br>
        <?php } ?>

        <button type="submit">Submit Vote</button>
    </form>

    <br>
    <a href="logout.php">Logout</a>
</div>

</body>
</html>