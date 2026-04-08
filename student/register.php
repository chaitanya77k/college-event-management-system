<?php
include("../config.php");

$msg = "";

if(isset($_POST['register'])){

    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $roll = $_POST['roll_no'];
    $class = $_POST['class'];
    $section = $_POST['section'];
    $phone = $_POST['phone'];

    $check = mysqli_query($conn,"SELECT * FROM students WHERE email='$email'");

    if(mysqli_num_rows($check) > 0){
        $msg = "<div class='alert alert-danger'>❌ Email already exists!</div>";
    } else {

        mysqli_query($conn,"INSERT INTO students(name,email,password,roll_no,class,section,phone)
        VALUES('$name','$email','$password','$roll','$class','$section','$phone')");

        $msg = "<div class='alert alert-success'>✅ Registered Successfully!</div>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Register</title>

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

/* Register Box */
.box {
    position:absolute;
    top:50%;
    left:50%;
    transform:translate(-50%,-50%);
    width:400px;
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

<h3 class="text-center">Student Register</h3>

<?php echo $msg; ?>

<form method="POST">

<input type="text" name="name" class="form-control mb-2" placeholder="Name" required>
<input type="email" name="email" class="form-control mb-2" placeholder="Email" required>
<input type="password" name="password" class="form-control mb-2" placeholder="Password" required>
<input type="text" name="roll_no" class="form-control mb-2" placeholder="Roll No" required>
<input type="text" name="class" class="form-control mb-2" placeholder="Class" required>
<input type="text" name="section" class="form-control mb-2" placeholder="Section" required>
<input type="text" name="phone" class="form-control mb-3" placeholder="Phone" required>

<button name="register" class="btn btn-success w-100">Register</button>

</form>

<div class="text-center mt-3">
<a href="login.php" class="btn btn-dark">Back to Login</a>
</div>

</div>

</body>
</html>