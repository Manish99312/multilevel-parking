<?php

include("../../db.php");
include("../../includes/header.php");
include("../../includes/sidebar.php");

if(!isset($_GET['id']))
{
    header("Location:price_list.php");
    exit();
}

$id = $_GET['id'];

$sql = mysqli_query($conn,"SELECT * FROM price WHERE price_id='$id'");

$row = mysqli_fetch_assoc($sql);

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

.form-group{
    margin-bottom:15px;
}

label{
    display:block;
    margin-bottom:5px;
    font-weight:bold;
}

input,
select{
    width:100%;
    padding:10px;
}

button{
    background:#0d6efd;
    color:#fff;
    border:none;
    padding:12px 25px;
    cursor:pointer;
    border-radius:5px;
}

button:hover{
    background:#0b5ed7;
}

</style>

<div class="container">

<div class="card">

<h2>Edit Price</h2>

<form action="price_update.php" method="POST">

<input type="hidden"
name="price_id"
value="<?php echo $row['price_id']; ?>">

<div class="form-group">

<label>Vehicle Type</label>

<select name="vehicle_type">

<option value="Bike"
<?php if($row['vehicle_type']=="Bike") echo "selected"; ?>>
Bike
</option>

<option value="Car"
<?php if($row['vehicle_type']=="Car") echo "selected"; ?>>
Car
</option>

</select>

</div>

<div class="form-group">

<label>Charge Type</label>

<select name="charge_type">

<option value="Hourly"
<?php if($row['charge_type']=="Hourly") echo "selected"; ?>>
Hourly
</option>

<option value="Daily"
<?php if($row['charge_type']=="Daily") echo "selected"; ?>>
Daily
</option>

</select>

</div>

<div class="form-group">

<label>Price (₹)</label>

<input
type="number"
name="price"
value="<?php echo $row['price']; ?>"
required>

</div>

<div class="form-group">

<label>Status</label>

<select name="status">

<option value="Active"
<?php if($row['status']=="Active") echo "selected"; ?>>
Active
</option>

<option value="Inactive"
<?php if($row['status']=="Inactive") echo "selected"; ?>>
Inactive
</option>

</select>

</div>

<button type="submit" name="update">

Update Price

</button>

</form>

</div>

</div>

<?php

include("../../includes/footer.php");

?>