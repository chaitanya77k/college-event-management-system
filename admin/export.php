<?php
include("../config.php");

$event_id = $_GET['event_id'];

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=event_students.xls");

echo "Name\tEmail\tRoll No\tClass\tSection\n";

$query = mysqli_query($conn, "
SELECT students.* FROM students
JOIN registrations ON students.id = registrations.student_id
WHERE registrations.event_id = '$event_id'
");

while($row = mysqli_fetch_assoc($query)){
    echo $row['name']."\t".$row['email']."\t".$row['roll_no']."\t".$row['class']."\t".$row['section']."\n";
}
?>