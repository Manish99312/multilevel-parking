<?php

session_start();
include("../../db.php");

if (!isset($_SESSION['id']) || $_SESSION['role'] != "admin") {
    header("Location: ../../login.php");
    exit();
}
if (isset($_POST['update'])) {

    $floor_id = $_POST['floor_id'];
    $floor_name = $_POST['floor_name'];
    $total_slots = $_POST['total_slots'];
    $vehicle_type = $_POST['vehicle_type'];
    $floor_status = $_POST['floor_status'];

    // Old Floor Data
    $old = mysqli_query($conn, "
        SELECT total_slots, available_slots
        FROM floor
        WHERE floor_id='$floor_id'
    ");

    $floor = mysqli_fetch_assoc($old);

    // Occupied Slots
    $occupied_slots = $floor['total_slots'] - $floor['available_slots'];

    // Validation
    if ($total_slots < $occupied_slots) {

        echo "<script>
        alert('Total Slots cannot be less than Occupied Slots ($occupied_slots)');
        window.history.back();
        </script>";
        exit();
    }

    // New Available Slots
    $new_available_slots = $total_slots - $occupied_slots;

    // Update
    $sql = "UPDATE floor SET

        floor_name='$floor_name',
        total_slots='$total_slots',
        available_slots='$new_available_slots',
        vehicle_type='$vehicle_type',
        floor_status='$floor_status'

        WHERE floor_id='$floor_id'";

    if (mysqli_query($conn, $sql)) {

        echo "<script>
        alert('Floor Updated Successfully');
        window.location='floor_list.php';
        </script>";
    } else {

        echo "<script>
        alert('Update Failed');
        window.location='floor_list.php';
        </script>";
    }
} {

    header("Location: floor_list.php");
    exit();
}
