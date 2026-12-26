<?php

session_start();
include("../../db.php");

if (!isset($_SESSION['id']) || $_SESSION['role'] != "admin") {
    header("Location: ../../login.php");
    exit();
}
if(!isset($_GET['id']))
{
    header("Location:staff_list.php");
    exit();
}

$staff_id = $_GET['id'];

$sql = mysqli_query($conn,"
SELECT staff.*,login.username,login.role,login.status
FROM staff
INNER JOIN login
ON staff.login_id = login.id
WHERE staff.staff_id='$staff_id'
");

$row = mysqli_fetch_assoc($sql);

?>

<!DOCTYPE html>
<html>
<head>

<meta charset="utf-8">

<title>Edit Staff</title>

<style>

.content{
    margin-left:260px;
    padding:30px;
}

.card{
    width:700px;
    background:#fff;
    padding:25px;
    border-radius:10px;
    box-shadow:0 0 10px rgba(0,0,0,.2);
}

.form-group{
    margin-bottom:15px;
}

label{
    display:block;
    font-weight:bold;
    margin-bottom:5px;
}

input,
textarea,
select{
    width:100%;
    padding:10px;
}

img{
    width:80px;
    height:80px;
    border-radius:50%;
}

button{
    padding:12px 25px;
    background:green;
    color:#fff;
    border:none;
    cursor:pointer;
}

</style>

</head>

<body>

 <?php
    include("../../includes/header.php");

    include("../../includes/sidebar.php");
    ?>

<div class="content">

<div class="card">

<h2>Edit Staff</h2>

<form action="staff_update.php" method="POST" enctype="multipart/form-data">

<input type="hidden" name="staff_id"
value="<?php echo $row['staff_id']; ?>">

<input type="hidden" name="login_id"
value="<?php echo $row['login_id']; ?>">

<input type="hidden" name="old_photo"
value="<?php echo $row['photo']; ?>">

<div class="form-group">

<label>Staff Name</label>

<input type="text"
name="staff_name"
value="<?php echo $row['staff_name']; ?>">

</div>

<div class="form-group">

<label>Mobile</label>

<input type="text"
name="mobile"
value="<?php echo $row['mobile']; ?>">

</div>

<div class="form-group">

<label>Email</label>

<input type="email"
name="email"
value="<?php echo $row['email']; ?>">

</div>

<div class="form-group">

<label>Address</label>

<textarea name="address"><?php echo $row['address']; ?></textarea>

</div>

<div class="form-group">

<label>Salary</label>

<input type="number"
name="salary"
value="<?php echo $row['salary']; ?>">

</div>

<div class="form-group">

<label>Joining Date</label>

<input type="date"
name="joining_date"
value="<?php echo $row['joining_date']; ?>">

</div>

<div class="form-group">

<label>Current Photo</label><br>

<?php

if($row['photo']!="")
{
?>

<img src="../upload/<?php echo $row['photo']; ?>">

<?php
}
?>

</div>

<div class="form-group">

<label>New Photo</label>

<input type="file" name="photo">

</div>

<hr>

<h3>Login Details</h3>

<div class="form-group">

<label>Username</label>

<input type="text"
name="username"
value="<?php echo $row['username']; ?>">

</div>

<div class="form-group">

<label>Password</label>

<input type="password"
name="password"
placeholder="Leave blank if no change">

</div>

<div class="form-group">

<label>Role</label>

<select name="role">

<option value="Admin"
<?php if($row['role']=="Admin") echo "selected"; ?>>
Admin
</option>

<option value="Staff"
<?php if($row['role']=="Staff") echo "selected"; ?>>
Staff
</option>

</select>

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

Update Staff

</button>

</form>

</div>

</div>

</body>
</html>