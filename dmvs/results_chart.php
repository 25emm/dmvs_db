<?php
$conn=new mysqli("localhost","root","","dmvs_db");

$res=$conn->query("
SELECT c.name, COUNT(v.id) votes
FROM candidates c
LEFT JOIN votes v ON c.id=v.candidate_id
GROUP BY c.id
ORDER BY votes DESC
");

$labels=[]; $data=[]; $total=0; $winner="";

while($r=$res->fetch_assoc()){
    $labels[]=$r['name'];
    $data[]=$r['votes'];
    $total+=$r['votes'];
    if($winner=="") $winner=$r['name'];
}
?>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<link rel="stylesheet" href="style.css">
<?php include 'header.php'; ?>

<div class="container">
<h2>Results Dashboard</h2>

<p>Total Votes: <?php echo $total; ?></p>
<p>Leader: <?php echo $winner; ?></p>

<canvas id="bar"></canvas>
<canvas id="pie"></canvas>

<a href="display_candidates.php">Back</a>
</div>

<script>
new Chart(document.getElementById('bar'),{
type:'bar',
data:{labels:<?php echo json_encode($labels); ?>,
datasets:[{data:<?php echo json_encode($data); ?>,backgroundColor:'#00ff7f'}]}
});

new Chart(document.getElementById('pie'),{
type:'pie',
data:{labels:<?php echo json_encode($labels); ?>,
datasets:[{data:<?php echo json_encode($data); ?>}]}
});
</script>