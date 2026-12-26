<?php
include("../../db.php");
include("../../includes/header.php");
include("../../includes/sidebar.php");
?>

<style>

.container{
    margin-left:260px;
   
    padding:20px;
}

.card{
    width:600px;
    background:#fff;
    padding:25px;
    border-radius:10px;
    box-shadow:0 0 10px rgba(0,0,0,.2);
}

.form-group{
    margin-bottom:15px;
}

label{
    font-weight:bold;
    display:block;
    margin-bottom:5px;
}

input,select{
    width:100%;
    padding:10px;
}

button{
    background:#198754;
    color:white;
    border:none;
    padding:12px 25px;
    cursor:pointer;
}

</style>

<div class="container">

<div class="card">

<h2>Add Price</h2>

<form action="price_insert.php" method="POST">

<div class="form-group">

<label>Vehicle Type</label>

<select name="vehicle_type" required>

<option value="">Select</option>
<option value="Bike">Bike</option>
<option value="Car">Car</option>

</select>

</div>

<div class="form-group">

<label>Charge Type</label>

<select name="charge_type" required>

<option value="">Select</option>
<option value="Hourly">Hourly</option>
<option value="Daily">Daily</option>

</select>

</div>

<div class="form-group">

<label>Price (₹)</label>

<input type="number"
name="price"
required>

</div>

<div class="form-group">

<label>Status</label>

<select name="status">

<option value="Active">Active</option>
<option value="Inactive">Inactive</option>

</select>

</div>

<button type="submit" name="submit">

Save Price

</button>

</form>

</div>

</div>

<?php
include("../../includes/footer.php");
?>