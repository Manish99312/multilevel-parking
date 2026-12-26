<?php

session_start();
include("../../db.php");

// Admin Login Check
if (!isset($_SESSION['id']) || $_SESSION['role'] != "admin") {
    header("Location: ../../login.php");
    exit();
}

// Check ID
if(isset($_GET['id']))
{
    $id = $_GET['id'];

    // Delete vehicle entries of this floor
    mysqli_query($conn,"
        DELETE FROM vehicle_entry
        WHERE floor_id='$id'
    ");

    // Delete all slots of this floor
    mysqli_query($conn,"
        DELETE FROM slot
        WHERE floor_id='$id'
    ");

    // Delete floor
    $sql = mysqli_query($conn,"
        DELETE FROM floor
        WHERE floor_id='$id'
    ");

    if($sql)
    {
        echo "<script>
            alert('Floor Deleted Successfully');
            window.location='floor_list.php';
        </script>";
    }
    else
    {
        echo "<script>
            alert('Unable to Delete Floor');
            window.location='floor_list.php';
        </script>";
    }

}
else
{
    header("Location: floor_list.php");
    exit();
}

?>