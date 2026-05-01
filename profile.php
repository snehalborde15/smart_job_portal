<?php
include 'config/db.php';
include 'includes/header.php';

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

$user = $_SESSION['user'];

// UPDATE PROFILE
if(isset($_POST['update'])){
    $name = $_POST['name'];
    $skills = $_POST['skills'];
    $id = $user['id'];

    $stmt = $conn->prepare("UPDATE users SET name=?, skills=? WHERE id=?");
    $stmt->bind_param("ssi", $name, $skills, $id);
    $stmt->execute();

    // update session
    $_SESSION['user']['name'] = $name;
    $_SESSION['user']['skills'] = $skills;

    echo "<div class='alert alert-success'>Profile Updated</div>";
}
?>

<h2>My Profile</h2>

<div class="col-md-6">
<form method="POST" class="card p-4 shadow">

    <label>Name</label>
    <input type="text" name="name" class="form-control mb-3" 
    value="<?php echo $user['name']; ?>" required>

    <label>Email (cannot change)</label>
    <input type="email" class="form-control mb-3" 
    value="<?php echo $user['email']; ?>" disabled>

    <label>Skills</label>
    <textarea name="skills" class="form-control mb-3"><?php echo $user['skills']; ?></textarea>

    <button name="update" class="btn btn-primary w-100">Update Profile</button>

</form>
</div>

<?php include 'includes/footer.php'; ?>