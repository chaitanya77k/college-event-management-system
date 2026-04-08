<?php
session_start();
include("../config.php");

if(!isset($_SESSION['student_id'])){
    header("Location: login.php");
}

$sid = $_SESSION['student_id'];

// Fetch events
$events = mysqli_query($conn,"SELECT * FROM events");
?>

<!DOCTYPE html>
<html>
<head>
<title>Events</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    margin:0;
    background: linear-gradient(135deg,#43cea2,#185a9d);
    font-family:sans-serif;
    color:white;
}

/* HEADER */
.header {
    text-align:center;
    font-size:35px;
    font-weight:bold;
    padding:20px;
    letter-spacing:3px;
}

/* TITLE */
.title {
    text-align:center;
    font-size:30px;
    margin-bottom:20px;
}

/* EVENTS */
.events-container {
    display:flex;
    justify-content:center;
    flex-wrap:wrap;
    gap:20px;
}

/* CARD */
.card {
    width:300px;
    border-radius:20px;
    padding:15px;
    background:rgba(255,255,255,0.95);
    color:black;
}

/* BUTTONS */
.btn {
    border-radius:20px;
    width:100%;
    margin-top:5px;
}
</style>

</head>

<body>

<!-- HEADER -->
<div class="header">
    THE APOLLO UNIVERSITY
</div>

<div class="title">
    UP COMING EVENTS 🥳
</div>

<div class="events-container">

<?php while($row = mysqli_fetch_assoc($events)){ 

// ✅ Check if already registered
$check = mysqli_query($conn,"
SELECT * FROM registrations 
WHERE student_id='$sid' AND event_id='".$row['id']."'
");

$isRegistered = mysqli_num_rows($check) > 0;
?>

<div class="card">

<h4><?php echo $row['event_name']; ?></h4>

<p>📍 <?php echo $row['event_place']; ?></p>
<p>📅 <?php echo $row['event_date']; ?></p>
<p>⏰ <?php echo $row['event_time']; ?></p>

<?php if(!$isRegistered){ ?>

<!-- REGISTER FORM -->
<form method="POST" action="register_event.php">

<input type="hidden" name="event_id" value="<?php echo $row['id']; ?>">

<?php $roles = explode(",", $row['roles']); ?>

<select name="role" class="form-control mb-2" required>
<option value="">Select Role</option>

<?php foreach($roles as $r){ ?>
<option value="<?php echo trim($r); ?>">
<?php echo ucfirst(trim($r)); ?>
</option>
<?php } ?>

</select>

<button class="btn btn-success">Register</button>

</form>

<?php } else { ?>

<!-- 🎟️ DOWNLOAD TICKET -->
<a href="download_ticket.php?event_id=<?php echo $row['id']; ?>" 
class="btn btn-primary">
🎟️ Download Ticket
</a>

<?php } ?>

</div>

<?php } ?>

</div>

</body>
</html>