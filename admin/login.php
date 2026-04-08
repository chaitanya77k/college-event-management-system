<?php
session_start();
include("../config.php");

if(isset($_POST['login'])){
    $email = $_POST['email'];
    $password = $_POST['password'];

    $res = mysqli_query($conn,"SELECT * FROM admin WHERE email='$email'");
    if(mysqli_num_rows($res) > 0){
        $admin = mysqli_fetch_assoc($res);
        if($admin['password'] === $password){
            $_SESSION['admin_id'] = $admin['id'];
            header("Location: dashboard.php");
            exit();
        } else { $error = "Incorrect password"; }
    } else { $error = "Email not found"; }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Admin Login</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
    background: url('../images/admin-bg.jpg') no-repeat center center fixed;
    background-size: cover;
}
.card { backdrop-filter: blur(10px); background-color: rgba(255,255,255,0.85);}
.logo { display:block; margin:0 auto 20px; max-width:150px;}
</style>
</head>
<body>
<div class="container mt-5">
<div class="card p-4 shadow mx-auto" style="max-width:400px;">
<img src="../images/college-logo.png" class="logo" alt="College Logo">
<h3 class="text-center mb-4">Admin Login</h3>
<?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
<form method="POST">
<input type="email" name="email" class="form-control mb-3" placeholder="Email" required>
<input type="password" name="password" class="form-control mb-3" placeholder="Password" required>
<button type="submit" name="login" class="btn btn-success w-100">Login</button>
</form>
</div>
</div>
</body>
</html>