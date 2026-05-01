<?php 
include 'config/db.php';
 include 'includes/header.php';

$job_id = $_GET['id'];
$user_id = $_SESSION['user']['id'];

if(isset($_POST['apply'])){
    $file = $_FILES['resume']['name'];
    move_uploaded_file($_FILES['resume']['tmp_name'], "uploads/".$file);

    $stmt = $conn->prepare("INSERT INTO applications(user_id,job_id,resume) VALUES (?,?,?)");
    $stmt->bind_param("iis", $user_id, $job_id, $file);
    $stmt->execute();

    echo "Applied!";
}
?>

<form method="POST" enctype="multipart/form-data">
    <input type="file" name="resume">
    <button name="apply">Apply</button>
</form>