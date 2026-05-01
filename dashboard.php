<?php
include 'config/db.php';
include 'includes/header.php';

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}


$total_jobs = $conn->query("SELECT COUNT(*) as c FROM jobs")->fetch_assoc()['c'];
$total_users = $conn->query("SELECT COUNT(*) as c FROM users")->fetch_assoc()['c'];
$total_apps = $conn->query("SELECT COUNT(*) as c FROM applications")->fetch_assoc()['c'];
?>

<div class="container mt-4">

  
    <div class="mb-4">
        <h3>Welcome, <?php echo $_SESSION['user']['name']; ?></h3>
        <p class="text-muted">Here’s your activity overview</p>
    </div>

 
    <div class="row">

        <div class="col-md-4">
            <div class="clean-card">
                <h6>Total Jobs</h6>
                <h3><?php echo $total_jobs; ?></h3>
            </div>
        </div>

        <div class="col-md-4">
            <div class="clean-card">
                <h6>Total Users</h6>
                <h3><?php echo $total_users; ?></h3>
            </div>
        </div>

        <div class="col-md-4">
            <div class="clean-card">
                <h6>Applications</h6>
                <h3><?php echo $total_apps; ?></h3>
            </div>
        </div>

    </div>

   
    <div class="mt-5">

        <h5 class="mb-3">Quick Actions</h5>

        <div class="d-flex flex-wrap gap-2">

            <a href="jobs.php" class="btn btn-outline-primary">Browse Jobs</a>
            <a href="recommend.php" class="btn btn-outline-info">Recommended</a>
            <a href="resume_analyzer.php" class="btn btn-outline-dark">Analyze Resume</a>
            <a href="my_applications.php" class="btn btn-outline-secondary">Applications</a>
            <a href="profile.php" class="btn btn-outline-dark">Profile</a>

            <?php if($_SESSION['user']['role'] == 'admin'): ?>
                <a href="admin.php" class="btn btn-outline-warning">Admin Panel</a>
            <?php endif; ?>

        </div>

    </div>

</div>

<?php include 'includes/footer.php'; ?>