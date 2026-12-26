<?php

include("../../db.php");

if(isset($_POST['submit']))
{

$vehicle=$_POST['vehicle_type'];

$charge=$_POST['charge_type'];

$price=$_POST['price'];

$status=$_POST['status'];

mysqli_query($conn,"INSERT INTO price
(vehicle_type,charge_type,price,status)

VALUES

('$vehicle','$charge','$price','$status')");

echo "<script>

alert('Price Added Successfully');

window.location='price_list.php';

</script>";

}

?>