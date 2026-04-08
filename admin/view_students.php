<?php
include("../config.php");

error_reporting(E_ALL);
ini_set('display_errors', 1);

// Get all events
$events = mysqli_query($conn, "SELECT * FROM events");

// Get selected event id safely
$event_id = isset($_GET['event_id']) ? $_GET['event_id'] : '';

// If event selected, fetch students
$students = null;
if($event_id){
    $students = mysqli_query($conn, "
    SELECT students.*, registrations.role 
    FROM students
    JOIN registrations ON students.id = registrations.student_id
    WHERE registrations.event_id = '$event_id'
    ");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>View Students</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    background: linear-gradient(135deg,#ff9a9e,#fad0c4);
}

.card {
    border-radius: 20px;
}

.btn {
    border-radius: 20px;
}
</style>

</head>

<body>

<div class="container mt-5">

<div class="card p-4">

<h2 class="text-center">🎓 View Students</h2>

<!-- Select Event -->
<form method="GET" class="mb-3">

<select name="event_id" class="form-control mb-2" required>
<option value="">Select Event</option>

<?php while($e = mysqli_fetch_assoc($events)) { ?>
<option value="<?php echo $e['id']; ?>" 
<?php if($event_id == $e['id']) echo "selected"; ?>>

<?php echo $e['event_name']; ?>

</option>
<?php } ?>

</select>

<button class="btn btn-dark w-100">Show Students</button>

</form>

<?php if($event_id){ ?>

<!-- 🎯 ROLE EXPORT BUTTONS -->
<?php 
$event = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM events WHERE id='$event_id'"));

if($event && $event['roles']){
    $roles = explode(",", $event['roles']);
?>

<div class="mb-3 text-center">

<?php foreach($roles as $r){ ?>
<a href="export_role.php?event_id=<?php echo $event_id; ?>&role=<?php echo trim($r); ?>" 
class="btn btn-primary m-1">

Download <?php echo ucfirst(trim($r)); ?>

</a>
<?php } ?>

</div>

<?php } ?>

<!-- 📊 STUDENT TABLE -->
<table class="table table-bordered table-striped bg-white">

<tr>
<th>Name</th>
<th>Email</th>
<th>Roll No</th>
<th>Class</th>
<th>Section</th>
<th>Phone</th>
<th>Role</th>
</tr>

<?php while($s = mysqli_fetch_assoc($students)) { ?>
<tr>
<td><?php echo $s['name']; ?></td>
<td><?php echo $s['email']; ?></td>
<td><?php echo $s['roll_no']; ?></td>
<td><?php echo $s['class']; ?></td>
<td><?php echo $s['section']; ?></td>
<td><?php echo $s['phone']; ?></td>
<td><b><?php echo ucfirst($s['role']); ?></b></td>
</tr>
<?php } ?>

</table>

<?php } ?>

</div>

</div>

</body>
</html>