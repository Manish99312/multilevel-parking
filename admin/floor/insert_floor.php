<?php

include("../../db.php");

if (isset($_POST['save'])) {

    $floor_name = $_POST['floor_name'];

    $total_slots = $_POST['total_slots'];

    $available_slots = $total_slots;

    $vehicle_type = $_POST['vehicle_type'];

    $floor_status = $_POST['floor_status'];

    $sql = "INSERT INTO floor
    (floor_name,total_slots,available_slots,vehicle_type,floor_status)

    VALUES

    ('$floor_name','$total_slots','$available_slots','$vehicle_type','$floor_status')";

    if (mysqli_query($conn, $sql)) {

        // Last Inserted Floor ID
        $floor_id = mysqli_insert_id($conn);

        // Slot Prefix
        if ($floor_name == "Ground Floor") {
            $prefix = "G";
        } else if ($floor_name == "First Floor") {
            $prefix = "F";
        } else if ($floor_name == "Second Floor") {
            $prefix = "S";
        } else if ($floor_name == "Third Floor") {
            $prefix = "T";
        } else {
            $prefix = strtoupper(substr($floor_name, 0, 1));
        }

        // Auto Create Slots
        for ($i = 1; $i <= $total_slots; $i++) {
            $slot_name = $prefix . "-" . str_pad($i, 2, "0", STR_PAD_LEFT);

            mysqli_query($conn, "
            INSERT INTO slot
            (
                floor_id,
                slot_name,
                status
            )
            VALUES
            (
                '$floor_id',
                '$slot_name',
                'Available'
            )
        ");
        }

        echo "<script>
        alert('Floor Added Successfully');
        window.location='floor_list.php';
    </script>";
    } else {

        echo "Error : " . mysqli_error($conn);
    }
}
