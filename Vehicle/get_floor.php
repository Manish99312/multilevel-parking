<?php
include("../db.php");

if(isset($_POST['vehicle_type']))
{
    $vehicle_type = $_POST['vehicle_type'];

    $floor = mysqli_query($conn,"
        SELECT *
        FROM floor
        WHERE vehicle_type='$vehicle_type'
        AND floor_status='Active'
    ");

    echo "<option value=''>Select Floor</option>";

    while($row = mysqli_fetch_assoc($floor))
    {
        echo "<option value='".$row['floor_id']."'>".$row['floor_name']."</option>";
    }
}
?>