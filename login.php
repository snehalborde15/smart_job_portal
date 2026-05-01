<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'config/db.php';
include 'includes/header.php';

// if already logged in
if(isset($_SESSION['user'])){
    header("Location: dashboard.php");
    exit();
}

if(isset($_POST['login'])){
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if($user = $result->fetch_assoc()){

        // simple password check (plain text)
        if($password == $user['password']){
            $_SESSION['user'] = $user;
            header("Location: dashboard.php");
            exit();
        } else {
            echo "<div class='alert alert-danger text-center'>Wrong Password</div>";
        }

    } else {
        echo "<div class='alert alert-danger text-center'>User not found</div>";
    }
}
?>

<h2 class="text-center">Login</h2>

<div class="col-md-6 mx-auto shadow p-4 bg-white mt-4 rounded">

<form method="POST">

    <label>Email</label>
    <input type="email" name="email" class="form-control mb-3" placeholder="Enter your email" required>

    <label>Password</label>
    <input type="password" name="password" class="form-control mb-3" placeholder="Enter your password" required>

    <button name="login" class="btn btn-success w-100">Login</button>

</form>

</div>

<?php include 'includes/footer.php'; ?>