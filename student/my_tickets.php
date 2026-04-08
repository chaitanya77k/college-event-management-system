<?php
session_start();
include("../config.php");

$sid = $_SESSION['student_id'];

$res = mysqli_query($conn,"
SELECT events.* FROM events
JOIN registrations ON events.id = registrations.event_id
WHERE registrations.student_id='$sid'
");
?>

<!DOCTYPE html>
<html>
<head>
<title>My Tickets</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    background:linear-gradient(135deg,#ff9a9e,#fad0c4);
}
.card {
    border-radius:20px;
}
</style>

</head>
<body>

<div class="container mt-5">

<h2 class="text-center">🎟 My Tickets</h2>

<div class="row">

<?php while($row=mysqli_fetch_assoc($res)){ ?>

<div class="col-md-4 mb-3">
<div class="card p-3">

<h4><?php echo $row['event_name']; ?></h4>

<a href="download_ticket.php?event_id=<?php echo $row['id']; ?>" class="btn btn-success">
Download Ticket
</a>

</div>
</div>

<?php } ?>

</div>

</div>

</body>
</html>