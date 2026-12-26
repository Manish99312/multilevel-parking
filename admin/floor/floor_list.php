<?php

session_start();

if(!isset($_SESSION['id']) || $_SESSION['role']!="admin")
{
    header("Location:../../login.php");
    exit();
}

include("../../db.php");

$sql="SELECT * FROM floor ORDER BY floor_id DESC";

$result=mysqli_query($conn,$sql);

include("../../includes/header.php");

include("../../includes/sidebar.php");

?>

<div class="content">

<div class="card">

<div class="card-header bg-primary text-white d-flex justify-content-between">

<h4>

<i class="fa-solid fa-building"></i>

Floor Management

</h4>

<a href="add_floor.php" class="btn btn-light">

<i class="fa-solid fa-plus"></i>

Add Floor

</a>

</div>

<div class="card-body">

<table class="table table-bordered table-hover text-center">

<tr>

<th>S.No</th>

<!-- <th>Floor ID</th> -->

<th>Floor Name</th>

<th>Vehicle Type</th>

<th>Total Slots</th>

<th>Available Slots</th>

<th>Status</th>

<th>Action</th>

</tr>

<?php

$sn=1;

while($row=mysqli_fetch_assoc($result))
{

?>

<tr>

<td><?= $sn++ ?></td>

<!-- <td><?= $row['floor_id'] ?></td> -->

<td><?= $row['floor_name'] ?></td>

<td><?= $row['vehicle_type'] ?></td>

<td><?= $row['total_slots'] ?></td>

<td><?= $row['available_slots'] ?></td>

<td>

<?php

if($row['floor_status']=="Active")
{
echo "<span class='badge bg-success'>Active</span>";
}
elseif($row['floor_status']=="Inactive")
{
echo "<span class='badge bg-danger'>Inactive</span>";
}
else
{
echo "<span class='badge bg-warning text-dark'>Maintenance</span>";
}

?>

</td>

<td>

<a href="edit_floor.php?id=<?= $row['floor_id'] ?>" class="btn btn-warning btn-sm">

<i class="fa-solid fa-pen"></i>

</a>

<!-- <a href="delete_floor.php?id=<?= $row['floor_id'] ?>" class="btn btn-danger btn-sm"> -->

<!-- <i class="fa-solid fa-trash"></i> -->

</a>

</td>

</tr>

<?php

}

?>

</table>

</div>

</div>

</div>

<?php

include("../../includes/footer.php");

?>