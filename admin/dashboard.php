<?php
session_start();
include("../config.php");

// ✅ TOTAL STUDENTS
$students = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM students"));

// ✅ TOTAL EVENTS
$events = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM events"));

// ✅ TOTAL REGISTRATIONS (ONLY VALID EVENTS)
$registrations = mysqli_num_rows(mysqli_query($conn,"
SELECT registrations.* 
FROM registrations
JOIN events ON registrations.event_id = events.id
"));
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    margin:0;
    height:100vh;
    background: linear-gradient(135deg, #ff758c, #ff7eb3);
    font-family:sans-serif;
}

/* Header */
.header {
    text-align:center;
    font-size:35px;
    font-weight:bold;
    color:white;
    padding-top:20px;
}

/* Cards */
.card-box {
    padding:30px;
    border-radius:20px;
    color:white;
    text-align:center;
    font-size:20px;
    font-weight:bold;
    transition:0.3s;
}

.card-box:hover {
    transform:scale(1.05);
}

.blue {background: linear-gradient(45deg,#36d1dc,#5b86e5);}
.green {background: linear-gradient(45deg,#56ab2f,#a8e063);}
.yellow {background: linear-gradient(45deg,#f7971e,#ffd200);}

/* Buttons */
.btn-custom {
    margin:10px;
    padding:12px 25px;
    border:none;
    border-radius:25px;
    color:white;
    font-weight:bold;
    transition:0.3s;
}

.btn-custom:hover {
    transform:scale(1.1);
}

.create {background:white; color:black;}
.manage {background:#6c5ce7;}
.view {background:#00b894;}
.logout {background:red;}

</style>

</head>

<body>

<!-- 🎓 TITLE -->
<div class="header">
    THE APOLLO UNIVERSITY <br>
    Admin Dashboard
</div>

<div class="container mt-5">

<!-- 📊 CARDS -->
<div class="row text-center">

<div class="col-md-4 mb-3">
<div class="card-box blue">
<h1><?php echo $students; ?></h1>
Total Students
</div>
</div>

<div class="col-md-4 mb-3">
<div class="card-box green">
<h1><?php echo $events; ?></h1>
Total Events
</div>
</div>

<div class="col-md-4 mb-3">
<div class="card-box yellow">
<h1><?php echo $registrations; ?></h1>
Total Registrations
</div>
</div>

</div>

<!-- ⚙️ BUTTONS -->
<div class="text-center mt-4">

<a href="create_event.php">
<button class="btn-custom create">➕ Create Event</button>
</a>

<a href="manage_events.php">
<button class="btn-custom manage">⚙ Manage Events</button>
</a>

<a href="view_students.php">
<button class="btn-custom view">📋 View Students</button>
</a>

<a href="logout.php">
<button class="btn-custom logout">🚪 Logout</button>
</a>

</div>

</div>

</body>
</html>