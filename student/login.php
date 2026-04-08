<?php
session_start();
include("../config.php");

$msg = "";

if(isset($_POST['login'])){

    $email = $_POST['email'];
    $password = $_POST['password'];

    $res = mysqli_query($conn,"SELECT * FROM students WHERE email='$email' AND password='$password'");

    if(mysqli_num_rows($res) > 0){

        $row = mysqli_fetch_assoc($res);
        $_SESSION['student_id'] = $row['id'];

        header("Location: dashboard.php");

    } else {
        $msg = "<div class='alert alert-danger'>❌ Invalid email or password!</div>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    margin:0;
    height:100vh;
    background: url('../images/student-bg.jpg') no-repeat center center/cover;
    font-family:sans-serif;
}

/* Overlay */
.overlay {
    position:fixed;
    width:100%;
    height:100%;
    background: rgba(0,0,0,0.5);
}

/* Header */
.header {
    position:absolute;
    top:20px;
    width:100%;
    text-align:center;
    font-size:30px;
    font-weight:bold;
    color:white;
    letter-spacing:2px;
}

/* Login Box */
.box {
    position:absolute;
    top:50%;
    left:50%;
    transform:translate(-50%,-50%);
    width:350px;
    background: rgba(255,255,255,0.95);
    padding:25px;
    border-radius:15px;
}
</style>

</head>

<body>

<div class="overlay"></div>

<!-- 🎓 COLLEGE NAME -->
<div class="header">
    THE APOLLO UNIVERSITY
</div>

<div class="box">

<h3 class="text-center">Student Login</h3>

<?php echo $msg; ?>

<form method="POST">

<input type="email" name="email" class="form-control mb-2" placeholder="Email" required>
<input type="password" name="password" class="form-control mb-3" placeholder="Password" required>

<button name="login" class="btn btn-primary w-100">Login</button>

</form>

<!-- 🔗 REGISTER -->
<div class="text-center mt-3">
<a href="register.php" class="btn btn-success">Don't have account? Register</a>
</div>

</div>

</body>
</html>