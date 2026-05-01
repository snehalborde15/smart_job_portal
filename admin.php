<?php 
include 'config/db.php'; 
include 'includes/header.php';


if(!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin'){
    echo "<h3>No access</h3>";
    exit;
}


if(isset($_GET['delete'])){
    $id = $_GET['delete'];

    $stmt = $conn->prepare("DELETE FROM jobs WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    echo "<script>alert('Job Deleted'); window.location='admin.php';</script>";
}


if(isset($_GET['status']) && isset($_GET['appid'])){
    $id = $_GET['appid'];
    $status = $_GET['status'];

    $stmt = $conn->prepare("UPDATE applications SET status=? WHERE id=?");
    $stmt->bind_param("si", $status, $id);
    $stmt->execute();
}


$editData = null;
if(isset($_GET['edit'])){
    $id = $_GET['edit'];
    $res = $conn->query("SELECT * FROM jobs WHERE id=$id");
    $editData = $res->fetch_assoc();
}


if(isset($_POST['update'])){
    $stmt = $conn->prepare("UPDATE jobs SET title=?, company=?, skills=?, description=? WHERE id=?");
    $stmt->bind_param("ssssi", $_POST['title'], $_POST['company'], $_POST['skills'], $_POST['desc'], $_POST['id']);
    $stmt->execute();

    echo "<script>alert('Job Updated'); window.location='admin.php';</script>";
}


if(isset($_POST['post'])){
    $stmt = $conn->prepare("INSERT INTO jobs(title,company,skills,description) VALUES (?,?,?,?)");
    $stmt->bind_param("ssss", $_POST['title'], $_POST['company'], $_POST['skills'], $_POST['desc']);
    $stmt->execute();

    echo "<div class='alert alert-success'>Job Posted!</div>";
}
?>

<h2>Admin Panel</h2>


<form method="POST" class="col-md-6 shadow p-4 bg-white rounded">

    <input type="hidden" name="id" value="<?php echo $editData['id'] ?? ''; ?>">

    <input name="title" value="<?php echo $editData['title'] ?? ''; ?>" placeholder="Job Title" class="form-control mb-2" required>

    <input name="company" value="<?php echo $editData['company'] ?? ''; ?>" placeholder="Company" class="form-control mb-2" required>

    <input name="skills" value="<?php echo $editData['skills'] ?? ''; ?>" placeholder="Skills" class="form-control mb-2" required>

    <textarea name="desc" class="form-control mb-2"><?php echo $editData['description'] ?? ''; ?></textarea>

    <button name="<?php echo $editData ? 'update' : 'post'; ?>" class="btn btn-primary w-100">
        <?php echo $editData ? 'Update Job' : 'Post Job'; ?>
    </button>

</form>

<h3 class="mt-4">All Jobs</h3>

<?php
$result = $conn->query("SELECT * FROM jobs");

if($result->num_rows > 0){
    while($row = $result->fetch_assoc()){
        echo "<div class='card p-3 mb-2'>";
        echo "<b>{$row['title']}</b> - {$row['company']}<br>";
        echo "Skills: {$row['skills']}<br>";

        echo "<a href='admin.php?edit={$row['id']}' class='btn btn-warning btn-sm mt-2'>Edit</a> ";
        
        echo "<a href='admin.php?delete={$row['id']}' 
        onclick=\"return confirm('Are you sure?')\" 
        class='btn btn-danger btn-sm mt-2'>Delete</a>";

        echo "</div>";
    }
} else {
    echo "<div class='alert alert-warning'>No jobs posted yet</div>";
}
?>

<hr>

<h3>Job Applications</h3>

<?php
$app = $conn->query("
SELECT applications.id, users.name, users.email, jobs.title, applications.resume, applications.status 
FROM applications
JOIN users ON users.id = applications.user_id
JOIN jobs ON jobs.id = applications.job_id
");

if($app->num_rows > 0){
    while($row = $app->fetch_assoc()){
        echo "<div class='card p-3 mb-2'>";
        echo "<b>User:</b> {$row['name']} ({$row['email']})<br>";
        echo "<b>Job:</b> {$row['title']}<br>";

 
        $color = ($row['status'] == 'Approved') ? 'green' : (($row['status'] == 'Rejected') ? 'red' : 'orange');

        echo "<b>Status:</b> <span style='color:$color'>{$row['status']}</span><br>";

        echo "<a href='uploads/{$row['resume']}' target='_blank' 
        class='btn btn-info btn-sm mt-2'>Resume</a><br>";

        echo "<a href='admin.php?appid={$row['id']}&status=Approved' class='btn btn-success btn-sm mt-2'>Approve</a> ";
        echo "<a href='admin.php?appid={$row['id']}&status=Rejected' class='btn btn-danger btn-sm mt-2'>Reject</a>";

        echo "</div>";
    }
} else {
    echo "<div class='alert alert-warning'>No applications yet</div>";
}
?>

<hr>


<h3>All Users</h3>

<?php
$users = $conn->query("SELECT name, email, skills, role FROM users");

while($u = $users->fetch_assoc()){
    echo "<div class='card p-2 mb-2'>";
    echo "<b>{$u['name']}</b> ({$u['email']})<br>";
    echo "Skills: {$u['skills']}<br>";
    echo "Role: {$u['role']}";
    echo "</div>";
}
?>

<?php include 'includes/footer.php'; ?>