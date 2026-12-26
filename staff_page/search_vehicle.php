<?php


include("../db.php");
include("../staff_page/header.php");


if(!isset($_SESSION['staff_id'])){
    header("Location:../login.php");
    exit();
}


$data = null;


if(isset($_POST['search'])){

    $vehicle_number = $_POST['vehicle_number'];


    $query = mysqli_query($conn,"
    SELECT 
        vehicle_entry.*,
        floor.floor_name,
        slot.slot_name

    FROM vehicle_entry

    LEFT JOIN floor
    ON vehicle_entry.floor_id = floor.floor_id

    LEFT JOIN slot
    ON vehicle_entry.slot_id = slot.slot_id

    WHERE vehicle_entry.vehicle_number='$vehicle_number'
    ");


    if(mysqli_num_rows($query)>0){

        $data = mysqli_fetch_assoc($query);

    }

}


?>


<div class="container mt-4">


<div class="card shadow">

<div class="card-header bg-primary text-white">

<h4>
<i class="fa-solid fa-magnifying-glass"></i>
Search Vehicle
</h4>

</div>


<div class="card-body">


<form method="POST" class="row">


<div class="col-md-6">

<input type="text"
name="vehicle_number"
class="form-control"
placeholder="Enter Vehicle Number"
required>

</div>


<div class="col-md-3">

<button type="submit"
name="search"
class="btn btn-success">

Search

</button>

</div>


</form>



<?php

if(isset($_POST['search'])){

if($data){

?>

<hr>


<table class="table table-bordered">


<tr>
<th>Vehicle Number</th>
<td><?php echo $data['vehicle_number']; ?></td>
</tr>


<tr>
<th>Owner Name</th>
<td><?php echo $data['owner_name']; ?></td>
</tr>


<tr>
<th>Mobile</th>
<td><?php echo $data['mobile']; ?></td>
</tr>


<tr>
<th>Vehicle Type</th>
<td><?php echo $data['vehicle_type']; ?></td>
</tr>


<tr>
<th>Floor</th>
<td><?php echo $data['floor_name']; ?></td>
</tr>


<tr>
<th>Slot</th>
<td><?php echo $data['slot_name']; ?></td>
</tr>


<tr>
<th>Entry Time</th>
<td><?php echo $data['entry_time']; ?></td>
</tr>


<tr>
<th>Exit Time</th>

<td>

<?php

if($data['exit_time']==""){
    echo "Not Exit";
}
else{
    echo $data['exit_time'];
}

?>

</td>

</tr>


<tr>
<th>Status</th>

<td>

<?php

if($data['status']=="IN"){

echo "<span class='badge bg-success'>IN</span>";

}
else{

echo "<span class='badge bg-danger'>OUT</span>";

}

?>

</td>

</tr>


</table>


<?php

}
else{

echo "
<div class='alert alert-danger mt-3'>
Vehicle Not Found
</div>
";

}

}

?>


</div>

</div>

</div>


<?php
include("../staff_page/footer.php");
?>