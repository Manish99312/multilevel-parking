<?php
session_start();

include("../db.php");


if (!isset($_SESSION['staff_id'])) {

    header("Location: ../login.php");
    exit();

}


if (isset($_POST['vehicle_number'])) {


    $vehicle_number = strtoupper(trim($_POST['vehicle_number']));
    $owner_name     = trim($_POST['owner_name']);
    $mobile         = trim($_POST['mobile']);
    $vehicle_type   = $_POST['vehicle_type'];
    $floor_id       = $_POST['floor_id'];
    $slot_id        = $_POST['slot_id'];

    $staff_id = $_SESSION['staff_id'];



    /* Duplicate Vehicle Check */

    $check = mysqli_query($conn,"
        SELECT id 
        FROM vehicle_entry
        WHERE vehicle_number='$vehicle_number'
        AND status='IN'
    ");


    if(mysqli_num_rows($check) > 0){

        echo "
        <script>
        alert('This vehicle is already parked.');
        window.history.back();
        </script>";

        exit();

    }



    /* Floor Vehicle Type Check */

    $checkFloor = mysqli_query($conn,"
        SELECT *
        FROM floor
        WHERE floor_id='$floor_id'
        AND vehicle_type='$vehicle_type'
        AND floor_status='Active'
    ");



    if(mysqli_num_rows($checkFloor)==0){


        echo "
        <script>
        alert('Selected floor is not allowed for $vehicle_type.');
        window.history.back();
        </script>";

        exit();

    }


    $floorData = mysqli_fetch_assoc($checkFloor);





    /* Slot Availability Check */


    $checkSlot = mysqli_query($conn,"
        SELECT *
        FROM slot
        WHERE slot_id='$slot_id'
        AND floor_id='$floor_id'
        AND status='Available'
    ");



    if(mysqli_num_rows($checkSlot)==0){


        echo "
        <script>
        alert('Selected slot is not available.');
        window.history.back();
        </script>";

        exit();

    }






    /* Floor Capacity Check */


    if($floorData['available_slots'] <= 0){


        echo "
        <script>
        alert('No available slots on this floor.');
        window.history.back();
        </script>";

        exit();

    }






    /* Insert Vehicle Entry */


    $insert = mysqli_query($conn,"
    
        INSERT INTO vehicle_entry
        (
            vehicle_number,
            owner_name,
            mobile,
            vehicle_type,
            floor_id,
            slot_id,
            staff_id,
            entry_staff_id,
            entry_time,
            status
        )

        VALUES

        (

            '$vehicle_number',
            '$owner_name',
            '$mobile',
            '$vehicle_type',
            '$floor_id',
            '$slot_id',
            '$staff_id',
            '$staff_id',
            NOW(),
            'IN'

        )

    ");





    if($insert){


        // Get inserted vehicle id
        $vehicle_id = mysqli_insert_id($conn);





        /* Update Slot Status */


        mysqli_query($conn,"
            UPDATE slot
            SET status='Occupied'
            WHERE slot_id='$slot_id'
        ");





        /* Reduce Floor Available Slot */


        mysqli_query($conn,"
            UPDATE floor
            SET available_slots = available_slots - 1
            WHERE floor_id='$floor_id'
        ");






        echo "
        <script>

        alert('Vehicle Entry Successfully.');

        window.location='entry_slip.php?id=$vehicle_id';

        </script>";



    }
    else{


        echo "
        <script>

        alert('Something Went Wrong.');

        window.history.back();

        </script>";

    }



}
else{


    header("Location: vehicle_entry.php");

    exit();

}

?>