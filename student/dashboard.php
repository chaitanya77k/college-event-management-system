<?php
session_start();
include("../config.php");

if(!isset($_SESSION['student_id'])){
    header("Location: login.php");
}

$id = $_SESSION['student_id'];
$s = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM students WHERE id='$id'"));
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- 🎆 Confetti Library -->
<script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>

<style>
body {
    margin:0;
    height:100vh;
    background: linear-gradient(135deg,#667eea,#764ba2);
    font-family: sans-serif;
    color:white;
    overflow:hidden;
}

/* 🔥 Welcome Screen */
#welcome-screen {
    position: fixed;
    width:100%;
    height:100%;
    background: linear-gradient(135deg,#000000,#434343);
    display:flex;
    justify-content:center;
    align-items:center;
    flex-direction:column;
    z-index:9999;
}

.welcome-text {
    font-size:50px;
    font-weight:bold;
    text-shadow:0 0 20px #00c6ff;
    animation: zoom 1s ease;
}

/* 🎯 Main Content */
#main-content {
    display:none;
}

/* Header */
.header {
    text-align:center;
    font-size:30px;
    font-weight:bold;
    padding:15px;
}

/* Center layout */
.main {
    height:80vh;
    display:flex;
    flex-direction:column;
    justify-content:center;
    align-items:center;
}

/* Hello text */
.hello {
    font-size:40px;
    font-weight:bold;
    margin-bottom:20px;

    background: linear-gradient(45deg,#ff9a9e,#fad0c4,#00c6ff);
    -webkit-background-clip:text;
    color:transparent;
}

/* Card */
.card {
    background:rgba(255,255,255,0.9);
    color:black;
    padding:20px;
    border-radius:20px;
    width:350px;
    text-align:left;
}

/* Buttons */
.btn-custom {
    margin:10px;
    padding:10px 20px;
    border:none;
    border-radius:20px;
    color:white;
}

.btn-register { background:#ffc107; }
.btn-logout { background:#dc3545; }

/* Animation */
@keyframes zoom {
    from {transform:scale(0.5);opacity:0;}
    to {transform:scale(1);opacity:1;}
}
</style>

</head>

<body>

<!-- 🎉 WELCOME SCREEN -->
<div id="welcome-screen">
    <div class="welcome-text">
        🎉 Welcome <?php echo $s['name']; ?> 🎉
    </div>
</div>

<!-- MAIN DASHBOARD -->
<div id="main-content">

<div class="header">
    THE APOLLO UNIVERSITY
</div>

<div class="main">

<div class="hello" id="typing"></div>

<div class="card">

<h4 class="text-center">Student Details</h4>

<p><b>Name:</b> <?php echo $s['name']; ?></p>
<p><b>Email:</b> <?php echo $s['email']; ?></p>
<p><b>Roll No:</b> <?php echo $s['roll_no']; ?></p>
<p><b>Class:</b> <?php echo $s['class']; ?></p>
<p><b>Phone:</b> <?php echo $s['phone']; ?></p>

</div>

<div>

<a href="events.php">
<button class="btn-custom btn-register">Register for Events</button>
</a>

<a href="my_tickets.php">
<button class="btn-custom" style="background:purple;">My Tickets</button>
</a>

<a href="logout.php">
<button class="btn-custom btn-logout">Logout</button>
</a>

</div>
    
   
</div>

</div>

<script>
// 🎆 CRACKER BLAST EFFECT
function blast() {
    var duration = 2500;
    var end = Date.now() + duration;

    (function frame() {
        confetti({
            particleCount: 10,
            spread: 120,
            origin: { y: 0.6 }
        });

        if (Date.now() < end) {
            requestAnimationFrame(frame);
        }
    })();
}

// ✨ Typing Hello
let text = "Hello <?php echo $s['name']; ?> 👋";
let i = 0;

function typeEffect() {
    if (i < text.length) {
        document.getElementById("typing").innerHTML += text.charAt(i);
        i++;
        setTimeout(typeEffect, 70);
    }
}

// 🚀 RUN EFFECTS
blast();

setTimeout(() => {
    document.getElementById("welcome-screen").style.display = "none";
    document.getElementById("main-content").style.display = "block";
    typeEffect();
}, 3000);

</script>

</body>
</html>