<?php
include("../config.php");

$id = $_GET['id'];

// Fetch event data
$res = mysqli_query($conn,"SELECT * FROM events WHERE id='$id'");
$row = mysqli_fetch_assoc($res);

// Update event
if(isset($_POST['update'])){
    $name = $_POST['name'];
    $date = $_POST['date'];
    $time = $_POST['time'];
    $place = $_POST['place'];
    $roles = $_POST['roles'];

    mysqli_query($conn,"
    UPDATE events SET 
    event_name='$name',
    event_date='$date',
    event_time='$time',
    event_place='$place',
    roles='$roles'
    WHERE id='$id'
    ");

    header("Location: manage_events.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Event</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    background: linear-gradient(135deg,#36d1dc,#5b86e5);
}

.card {
    border-radius: 20px;
}
</style>

</head>

<body>

<div class="container mt-5">

<div class="card p-4">

<h3 class="text-center">✏️ Edit Event</h3>

<form method="POST">

<input type="text" name="name" class="form-control mb-2"
value="<?php echo $row['event_name']; ?>" required>

<input type="date" name="date" class="form-control mb-2"
value="<?php echo $row['event_date']; ?>" required>

<input type="time" name="time" class="form-control mb-2"
value="<?php echo $row['event_time']; ?>" required>

<input type="text" name="place" class="form-control mb-2"
value="<?php echo $row['event_place']; ?>" required>

<!-- 🔥 ROLES EDIT -->
<input type="text" name="roles" class="form-control mb-3"
value="<?php echo $row['roles']; ?>"
placeholder="Roles (ex: singing,dance,volunteer)" required>

<button name="update" class="btn btn-success w-100">Update Event</button>

</form>

</div>

</div>

</body>
</html>