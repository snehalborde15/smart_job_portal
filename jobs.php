<?php
include 'config/db.php';
include 'includes/header.php';

$search = $_GET['search'] ?? '';
$company = $_GET['company'] ?? '';

$result = $conn->query("
SELECT * FROM jobs 
WHERE (title LIKE '%$search%' OR skills LIKE '%$search%')
AND (company LIKE '%$company%')
");
?>

<h2>Available Jobs</h2>

<form method="GET" class="row mb-3">
    <div class="col-md-6">
        <input type="text" name="search" placeholder="Search job or skill" class="form-control">
    </div>
    <div class="col-md-4">
        <select name="company" class="form-control">
            <option value="">All Companies</option>
            <option>TCS</option>
            <option>Infosys</option>
            <option>Wipro</option>
        </select>
    </div>
    <div class="col-md-2">
        <button class="btn btn-primary w-100">Filter</button>
    </div>
</form>

<?php
if($result->num_rows > 0){
    while($row = $result->fetch_assoc()){
        echo "<div class='card p-3 mb-3'>";
        echo "<h5>{$row['title']}</h5>";
        echo "<p><b>Company:</b> {$row['company']}</p>";
        echo "<p><b>Skills:</b> {$row['skills']}</p>";

        echo "<a href='apply_job.php?id={$row['id']}' class='btn btn-success'>Apply</a>";

        echo "</div>";
    }
} else {
    echo "<div class='alert alert-warning'>No jobs found</div>";
}

include 'includes/footer.php';
?>