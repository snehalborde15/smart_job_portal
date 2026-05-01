<?php
include 'config/db.php';
include 'includes/header.php';

$user = $_SESSION['user'];

$userSkills = explode(",", strtolower($user['skills']));

$result = $conn->query("SELECT * FROM jobs");

echo "<h3>Recommended Jobs</h3>";

$found = false;

while($job = $result->fetch_assoc()){

    $jobSkills = explode(",", strtolower($job['skills']));

    $match = count(array_intersect($userSkills, $jobSkills));

    if($match > 0){
        $found = true;

        echo "<div class='card p-3 mb-2'>";
        echo "<h5>{$job['title']}</h5>";
        echo "<p>{$job['company']}</p>";
        echo "<p>Skills: {$job['skills']}</p>";
        echo "<span class='badge bg-success'>Match Found</span>";
        echo "</div>";
    }
}

if(!$found){
    echo "<div class='alert alert-warning'>No matching jobs found</div>";
}

include 'includes/footer.php';
?>