<?php
include "db.php";

$sql = "SELECT candidates.name, COUNT(votes.id) as total
        FROM candidates
        LEFT JOIN votes ON candidates.id = votes.candidate_id
        GROUP BY candidates.id";

$result = $conn->query($sql);
?>

<h2>All Votes</h2>

<?php while ($row = $result->fetch_assoc()) { ?>
    <?= $row['name']; ?> - <?= $row['total']; ?> votes<br>
<?php } ?>