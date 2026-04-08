<?php
include("../config.php");

$id = $_GET['id'];

// ❗ First delete registrations
mysqli_query($conn, "DELETE FROM registrations WHERE event_id='$id'");

// ❗ Then delete event
mysqli_query($conn, "DELETE FROM events WHERE id='$id'");

header("Location: dashboard.php");
?>