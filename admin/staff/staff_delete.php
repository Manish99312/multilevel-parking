<?php

session_start();
include("../../db.php");

if (!isset($_SESSION['id']) || $_SESSION['role'] != "admin") {
    header("Location: ../../login.php");
    exit();
}

if(isset($_GET['id']))
{
    $staff_id = $_GET['id'];

    // Staff Record
    $sql = mysqli_query($conn,"SELECT * FROM staff WHERE staff_id='$staff_id'");

    if(mysqli_num_rows($sql)>0)
    {
        $row = mysqli_fetch_assoc($sql);

        $login_id = $row['login_id'];
        $photo = $row['photo'];

        // Delete Photo
        if($photo!="" && file_exists("../upload/".$photo))
        {
            unlink("../upload/".$photo);
        }

        // Delete Staff
        mysqli_query($conn,"DELETE FROM staff WHERE staff_id='$staff_id'");

        // Delete Login
        mysqli_query($conn,"DELETE FROM login WHERE id='$login_id'");

        echo "<script>
        alert('Staff Deleted Successfully');
        window.location='staff_list.php';
        </script>";
    }
    else
    {
        echo "<script>
        alert('Staff Not Found');
        window.location='staff_list.php';
        </script>";
    }
}
else
{
    header("Location:staff_list.php");
}

?>