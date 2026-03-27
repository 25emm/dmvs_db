<?php
session_start();

// For simplicity, skipping admin authentication here. In production, check for admin login.
$conn = new mysqli("localhost","root","","dmvs_db");
if($conn->connect_error){ die("Connection failed: ".$conn->connect_error); }

if(isset($_POST['upload'])){
    $name = $_POST['name'];
    $slogan = $_POST['slogan'] ?? ''; // Optional slogan

    // Upload photo
    $photo = $_FILES['photo']['name'];
    if($photo != "") move_uploaded_file($_FILES['photo']['tmp_name'], "uploads/".$photo);

    // Upload video
    $video = $_FILES['video']['name'];
    if($video != "") move_uploaded_file($_FILES['video']['tmp_name'], "uploads/".$video);

    // Upload audio
    $audio = $_FILES['audio']['name'];
    if($audio != "") move_uploaded_file($_FILES['audio']['tmp_name'], "uploads/".$audio);

    // Insert into database
    $stmt = $conn->prepare("INSERT INTO candidates (name, photo, video, audio, slogan) VALUES (?,?,?,?,?)");
    $stmt->bind_param("sssss", $name, $photo, $video, $audio, $slogan);

    if($stmt->execute()){
        echo "<p style='color:green;'>Candidate uploaded successfully!</p>";
    }else{
        echo "<p style='color:red;'>Error: " . $stmt->error . "</p>";
    }
    $stmt->close();
}

// Optional: Display all candidates for admin reference
$cand_result = $conn->query("SELECT * FROM candidates");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel - Upload Candidates</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        h2 { text-align: center; }
        form { max-width: 500px; margin: auto; }
        input[type=text], input[type=file] { width: 100%; padding: 8px; margin-bottom: 10px; }
        input[type=submit] { padding: 10px 15px; background-color: #007bff; color: #fff; border: none; cursor: pointer; border-radius: 5px; width: 100%; }
        table { margin: 20px auto; border-collapse: collapse; width: 90%; }
        table, th, td { border: 1px solid #ccc; }
        th, td { padding: 10px; text-align: left; }
    </style>
</head>
<body>
<h2>Admin Panel: Add Candidate</h2>
<form method="post" enctype="multipart/form-data">
    Candidate Name: <input type="text" name="name" required><br>
    Slogan/Description: <input type="text" name="slogan" placeholder="Optional slogan"><br>
    Photo: <input type="file" name="photo" accept="image/*"><br>
    Video: <input type="file" name="video" accept="video/*"><br>
    Audio: <input type="file" name="audio" accept="audio/*"><br>
    <input type="submit" name="upload" value="Upload Candidate">
</form>

<h3 style="text-align:center;">Current Candidates</h3>
<table>
<tr>
    <th>ID</th><th>Name</th><th>Slogan</th><th>Photo</th><th>Video</th><th>Audio</th>
</tr>
<?php
if($cand_result->num_rows > 0){
    while($c = $cand_result->fetch_assoc()){
        echo "<tr>
                <td>".$c['id']."</td>
                <td>".$c['name']."</td>
                <td>".$c['slogan']."</td>
                <td>".($c['photo'] ? $c['photo'] : "-")."</td>
                <td>".($c['video'] ? $c['video'] : "-")."</td>
                <td>".($c['audio'] ? $c['audio'] : "-")."</td>
              </tr>";
    }
}else{
    echo "<tr><td colspan='6'>No candidates uploaded yet.</td></tr>";
}
?>
</table>

<p style="text-align:center;"><a href="results_chart.php">View Results</a></p>
</body>
</html>