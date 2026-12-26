<?php

include("../../db.php");

if(isset($_POST['update']))
{

    $price_id      = $_POST['price_id'];
    $vehicle_type  = $_POST['vehicle_type'];
    $charge_type   = $_POST['charge_type'];
    $price         = $_POST['price'];
    $status        = $_POST['status'];

    $update = mysqli_query($conn,"
        UPDATE price SET

        vehicle_type = '$vehicle_type',
        charge_type  = '$charge_type',
        price        = '$price',
        status       = '$status'

        WHERE price_id = '$price_id'
    ");

    if($update)
    {
        echo "<script>

        alert('Price Updated Successfully');

        window.location='price_list.php';

        </script>";
    }
    else
    {
        echo "<script>

        alert('Update Failed');

        window.location='price_edit.php?id=$price_id';

        </script>";
    }

}

?>