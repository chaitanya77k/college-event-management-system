<?php
include("../config.php");

if(isset($_POST['create'])){
    $name = $_POST['name'];
    $date = $_POST['date'];
    $time = $_POST['time'];
    $place = $_POST['place'];
    $roles = $_POST['roles'];

    mysqli_query($conn,"INSERT INTO events(event_name,event_date,event_time,event_place,roles)
    VALUES('$name','$date','$time','$place','$roles')");

    $msg = "Event Created!";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Create Event</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {background:linear-gradient(135deg,#ff9966,#ff5e62);}
.card {border-radius:20px;}
</style>

</head>
<body>

<div class="container mt-5">

<div class="card p-4">

<h3>Create Event</h3>

<?php if(isset($msg)) echo "<div class='alert alert-success'>$msg</div>"; ?>

<form method="POST">

<input type="text" name="name" class="form-control mb-2" placeholder="Event Name" required>
<input type="date" name="date" class="form-control mb-2" required>
<input type="time" name="time" class="form-control mb-2" required>
<input type="text" name="place" class="form-control mb-2" placeholder="Place" required>

<input type="text" name="roles" class="form-control mb-3"
placeholder="Roles (ex: singing,dance,volunteer,audience)" required>

<button name="create" class="btn btn-success w-100">Create Event</button>

</form>

</div>

</div>

</body>
</html>