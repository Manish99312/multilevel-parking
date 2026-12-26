<?php

session_start();
$staff_id = $_SESSION['staff_id'];
include("../db.php");


if (!isset($_POST['exit_vehicle'])) {
    header("Location: vehicle_exit.php");
    exit();
}

$vehicle_id = $_POST['vehicle_id'];
$slot_id    = $_POST['slot_id'];
$floor_id   = $_POST['floor_id'];
$amount = $_POST['amount'];
$exit_staff_id = $_SESSION['staff_id'];

/* Check Vehicle */

$check = mysqli_query($conn,"
SELECT *
FROM vehicle_entry
WHERE id='$vehicle_id'
AND status='IN'
AND entry_staff_id='$staff_id'
");
if(mysqli_num_rows($check)==0)
{
    echo "<script>
    alert('You cannot exit this vehicle because it was entered by another staff.');
    window.location='vehicle_exit.php';
    </script>";
    exit();
}

/* Update Vehicle */

$update = mysqli_query($conn,"
UPDATE vehicle_entry
SET
exit_time=NOW(),
status='OUT',
amount='$amount',
exit_staff_id='$staff_id'
WHERE id='$vehicle_id'
");

if($update)
{

    /* Make Slot Available */

    mysqli_query($conn,"
    UPDATE slot
    SET status='Available'
    WHERE slot_id='$slot_id'
    ");

    /* Increase Available Slot */

    mysqli_query($conn,"
    UPDATE floor
    SET available_slots = available_slots + 1
    WHERE floor_id='$floor_id'
    ");

    echo "<script>
    alert('Vehicle Exit Successfully.');
    window.location='vehicle_exit.php';
    </script>";

}
else
{

    echo "<script>
    alert('Something Went Wrong.');
    window.history.back();
    </script>";

}

?>