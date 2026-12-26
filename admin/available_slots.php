<?php
session_start();

include("../db.php");

if (!isset($_SESSION['id']) || $_SESSION['role'] != "admin") {
    header("Location: ../login.php");
    exit();
}

include("../includes/header.php");
include("../includes/sidebar.php");

$floor_id = "";

if(isset($_GET['floor_id']))
{
    $floor_id = $_GET['floor_id'];
}
?>

<style>
.content{
    padding:20px;
}

.card-box{
    border-radius:10px;
    color:#fff;
    text-align:center;
    padding:20px;
    margin-bottom:20px;
}

.total{
    background:#0d6efd;
}

.available{
    background:#198754;
}

.occupied{
    background:#dc3545;
}

.card-box h2{
    margin:0;
    font-size:35px;
    font-weight:bold;
}

.card-box h5{
    margin-bottom:10px;
}

.table th{
    background:#0d6efd;
    color:#fff;
}
</style>

<div class="content">

<div class="container-fluid">

<h3 class="mb-4">
Available Parking Slot
</h3>

<form method="GET" class="row mb-4">

<div class="col-md-4">

<select name="floor_id" class="form-control" required>

<option value="">Select Floor</option>

<?php

$floor = mysqli_query($conn,"
SELECT *
FROM floor
WHERE floor_status='Active'
ORDER BY floor_name
");

while($f=mysqli_fetch_assoc($floor))
{
?>

<option
value="<?php echo $f['floor_id'];?>"

<?php
if($floor_id==$f['floor_id'])
{
    echo "selected";
}
?>

>

<?php echo $f['floor_name'];?>

</option>

<?php
}
?>

</select>

</div>

<div class="col-md-2">

<button class="btn btn-primary w-100">

Search

</button>

</div>

</form>

<?php

if($floor_id!="")
{

$summary=mysqli_query($conn,"
SELECT

COUNT(*) total_slots,

SUM(CASE
WHEN status='Available'
THEN 1
ELSE 0
END) available_slots,

SUM(CASE
WHEN status='Occupied'
THEN 1
ELSE 0
END) occupied_slots

FROM slot

WHERE floor_id='$floor_id'
");

$data=mysqli_fetch_assoc($summary);

?>

<div class="row">

<div class="col-md-4">

<div class="card-box total">

<h5>Total Slots</h5>

<h2>

<?php echo $data['total_slots'];?>

</h2>

</div>

</div>

<div class="col-md-4">

<div class="card-box available">

<h5>Available Slots</h5>

<h2>

<?php echo $data['available_slots'];?>

</h2>

</div>

</div>

<div class="col-md-4">

<div class="card-box occupied">

<h5>Occupied Slots</h5>

<h2>

<?php echo $data['occupied_slots'];?>

</h2>

</div>

</div>

</div>

<div class="card shadow">

<div class="card-header bg-success text-white">

<h5 class="mb-0">

Available Slot List

</h5>

</div>

<div class="card-body">

<table class="table table-bordered table-hover">

<thead>

<tr>

<th>S.No</th>

<th>Slot Name</th>

<th>Status</th>

</tr>

</thead>

<tbody>

<?php

$sql=mysqli_query($conn,"
SELECT *
FROM slot
WHERE floor_id='$floor_id'
AND status='Available'
ORDER BY slot_name
");

$i=1;

if(mysqli_num_rows($sql)>0)
{

while($row=mysqli_fetch_assoc($sql))
{

?>

<tr>

<td>

<?php echo $i++;?>

</td>

<td>

<?php echo $row['slot_name'];?>

</td>

<td>

<span class="badge bg-success">

<?php echo $row['status'];?>

</span>

</td>

</tr>

<?php

}

}
else
{

?>

<tr>

<td colspan="3">

No Available Slot Found

</td>

</tr>

<?php

}

?>

</tbody>

</table>

</div>

</div>

<?php

}

?>

</div>

</div>

<?php

include("../includes/footer.php");

?>