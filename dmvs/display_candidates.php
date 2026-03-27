<?php
session_start();
if(!isset($_SESSION['user_id'])) header("Location: login.php");

$conn = new mysqli("localhost","root","","dmvs_db");

$user=$conn->query("SELECT has_voted FROM users WHERE id=".$_SESSION['user_id'])->fetch_assoc();
$candidates=$conn->query("SELECT * FROM candidates");
?>

<link rel="stylesheet" href="style.css">
<?php include 'header.php'; ?>

<div class="container">
<h2>Ballot</h2>

<?php if($user['has_voted']): ?>
<p style="color:#00ff7f;">You already voted</p>
<?php endif; ?>

<?php while($c=$candidates->fetch_assoc()): ?>
<div class="candidate-card">
<img src="uploads/<?php echo $c['photo']; ?>">
<div>
<h3><?php echo $c['name']; ?></h3>
<p><?php echo $c['slogan']; ?></p>
</div>

<?php if(!$user['has_voted']): ?>
<form method="post" action="vote.php">
<input type="hidden" name="candidate_id" value="<?php echo $c['id']; ?>">
<button>Vote</button>
</form>
<?php else: ?>
<button disabled>Voted</button>
<?php endif; ?>

</div>
<?php endwhile; ?>

<a href="results_chart.php">View Results</a>
</div>

<?php include 'footer.php'; ?>