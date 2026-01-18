<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "ashsad_db";

$conn = new mysqli($servername, $username, $password, $dbname);

$email = $_GET['email'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $target_dir = "uploads/";
    if (!is_dir($target_dir)) {
        mkdir($target_dir);
    }
    $target_file = $target_dir . basename($_FILES["photo"]["name"]);
    
    if (move_uploaded_file($_FILES["photo"]["tmp_name"], $target_file)) {
        $sql = "UPDATE users SET photo='$target_file' WHERE email='$email'";
        $conn->query($sql);
        echo "<h2>Photo uploaded successfully!</h2>";
        echo "<img src='$target_file' width='300'>";
    } else {
        echo "Error uploading file.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Upload Photo</title>
</head>
<body>
  <h1>Upload your photo</h1>
  <form action="" method="POST" enctype="multipart/form-data">
    <input type="file" name="photo" accept="image/*" required><br>
    <button type="submit">Upload</button>
  </form>
</body>
</html>