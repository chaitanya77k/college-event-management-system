<?php
include("../config.php");

$event_id = $_GET['event_id'];
$role = $_GET['role'];

header("Content-Type: application/xls");
header("Content-Disposition: attachment; filename=$role.xls");

echo "Name\tEmail\tRoll\tClass\tPhone\tRole\n";

$res = mysqli_query($conn,"
SELECT students.*, registrations.role 
FROM students
JOIN registrations ON students.id = registrations.student_id
WHERE registrations.event_id='$event_id' 
AND registrations.role='$role'
");

while($row=mysqli_fetch_assoc($res)){
    echo $row['name']."\t".$row['email']."\t".$row['roll_no']."\t".$row['class']."\t".$row['phone']."\t".$row['role']."\n";
}
?>