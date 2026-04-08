<?php
include("../config.php");

$result = mysqli_query($conn, "SELECT * FROM events");
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Events</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="../style.css">
<style>
body {
    background: linear-gradient(135deg, #36d1dc, #5b86e5);
}
</style>
</head>

<body>

<div class="container mt-5">

<h2 class="text-center text-white">Manage Events</h2>

<table class="table table-bordered bg-white mt-4">

<tr>
<th>Name</th>
<th>Date</th>
<th>Time</th>
<th>Place</th>
<th>Actions</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)) { ?>

<tr>
<td><?php echo $row['event_name']; ?></td>
<td><?php echo $row['event_date']; ?></td>
<td><?php echo $row['event_time']; ?></td>
<td><?php echo $row['event_place']; ?></td>

<td>
<a href="edit_event.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
<a href="delete_event.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm">Delete</a>
</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>