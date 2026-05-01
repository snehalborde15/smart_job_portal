<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'config/db.php';
include 'includes/header.php';

if(isset($_POST['register'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $pass = $_POST['password'];
    $skills = $_POST['skills'];

    // check duplicate email
    $check = $conn->prepare("SELECT * FROM users WHERE email=?");
    $check->bind_param("s", $email);
    $check->execute();
    $result = $check->get_result();

    if($result->num_rows > 0){
        echo "<div class='alert alert-danger text-center'>Email already exists</div>";
    } else {
        $stmt = $conn->prepare("INSERT INTO users(name,email,password,skills) VALUES (?,?,?,?)");
        $stmt->bind_param("ssss", $name, $email, $pass, $skills);
        $stmt->execute();

        echo "<script>alert('Registered Successfully'); window.location='login.php';</script>";
    }
}
?>

<h2 class="text-center">Register</h2>

<div class="col-md-6 mx-auto shadow p-4 bg-white mt-4 rounded">

<form method="POST">
    <input type="text" name="name" class="form-control mb-3" placeholder="Name" required>

    <input type="email" name="email" class="form-control mb-3" placeholder="Email" required>

    <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>

    <textarea name="skills" class="form-control mb-3" placeholder="Skills (e.g. php, html, css)"></textarea>

    <button name="register" class="btn btn-primary w-100">Register</button>
</form>

</div>

<?php include 'includes/footer.php'; ?>