<?php
include 'config/db.php';
include 'includes/header.php';

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user']['id'];

$result = $conn->query("
SELECT jobs.title, jobs.company, applications.status, applications.applied_at 
FROM applications 
JOIN jobs ON jobs.id = applications.job_id 
WHERE applications.user_id = $user_id
");

echo "<h3>My Applications</h3>";

if($result->num_rows > 0){
    while($row = $result->fetch_assoc()){
        echo "<div class='card p-3 mb-2'>";
        echo "<h5>{$row['title']}</h5>";
        echo "<p>{$row['company']}</p>";
        echo "<p>Status: {$row['status']}</p>";
        echo "<small>{$row['applied_at']}</small>";
        echo "</div>";
    }
} else {
    echo "<div class='alert alert-warning'>No applications yet</div>";
}

include 'includes/footer.php';
?>