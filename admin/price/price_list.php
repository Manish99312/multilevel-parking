<?php

include("../../db.php");
include("../../includes/header.php");
include("../../includes/sidebar.php");

$sql=mysqli_query($conn,"SELECT * FROM price ORDER BY price_id DESC");

?>

<style>

.container{
    margin-left:260px;
    padding:20px;
}

.card{
    background:#fff;
    width: 900px;
    padding:10px;
    border-radius:10px;
    box-shadow:0px 0px 10px rgba(0,0,0,.2);
}

.top-bar{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:20px;
}

.btn-add{
    background:#198754;
    color:#fff;
    padding:10px 15px;
    text-decoration:none;
    border-radius:5px;
}

table{
    width:100%;
    border-collapse:collapse;
}

table th,
table td{
    border:1px solid #ddd;
    padding:12px;
    text-align:center;
}

table th{
    background:#0d6efd;
    color:white;
}

.active{
    color:green;
    font-weight:bold;
}

.inactive{
    color:red;
    font-weight:bold;
}

.edit{
    background:#ffc107;
    color:black;
    padding:6px 10px;
    text-decoration:none;
    border-radius:5px;
}

.delete{
    background:red;
    color:white;
    padding:6px 10px;
    text-decoration:none;
    border-radius:5px;
}

</style>

<div class="container">

<div class="card">

<div class="top-bar">

<h2>Price Management</h2>

<a href="add_price.php" class="btn-add">
<i class="fa-solid fa-plus"></i>
Add Price
</a>

</div>

<table>

<tr>

<th>S.No</th>
<th>Vehicle Type</th>
<th>Charge Type</th>
<th>Price (₹)</th>
<th>Status</th>
<th>Action</th>

</tr>

<?php

$i=1;

while($row=mysqli_fetch_assoc($sql))
{

?>

<tr>

<td><?php echo $i++; ?></td>

<td><?php echo $row['vehicle_type']; ?></td>

<td><?php echo $row['charge_type']; ?></td>

<td>₹ <?php echo $row['price']; ?></td>

<td>

<?php

if($row['status']=="Active")
{
    echo "<span class='active'>Active</span>";
}
else
{
    echo "<span class='inactive'>Inactive</span>";
}

?>

</td>

<td>

<a class="edit"
href="price_edit.php?id=<?php echo $row['price_id']; ?>">
<i class="fa-solid fa-pen"></i>
</a>

<a class="delete"
href="price_delete.php?id=<?php echo $row['price_id']; ?>"
onclick="return confirm('Delete this price?')">

<i class="fa-solid fa-trash"></i>

</a>

</td>

</tr>

<?php

}

?>

</table>

</div>

</div>

<?php

include("../../includes/footer.php");

?>