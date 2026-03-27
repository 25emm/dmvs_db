<?php
session_start();
if($_SESSION['role']!='admin') die("Access denied");

$conn=new mysqli("localhost","root","","dmvs_db");
$msg="";

if(isset($_POST['upload'])){
    $name=$_POST['name'];
    $slogan=$_POST['slogan'];
    $photo=$_FILES['photo']['name'];

    move_uploaded_file($_FILES['photo']['tmp_name'],"uploads/".$photo);

    $conn->query("INSERT INTO candidates(name,slogan,photo) VALUES('$name','$slogan','$photo')");
    $msg="Uploaded!";
}
?>

<link rel="stylesheet" href="style.css">
<?php include 'header.php'; ?>

<div class="container">
<h2>Admin Panel</h2>
<p><?php echo $msg; ?></p>

<form method="post" enctype="multipart/form-data">
<input name="name" placeholder="Name" required>
<input name="slogan" placeholder="Slogan" required>
<input type="file" name="photo" required>
<button name="upload">Upload</button>
</form>
</div>