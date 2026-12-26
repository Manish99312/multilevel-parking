<?php

session_start();
include("../../db.php");

if(isset($_POST['submit']))
{

    $staff_name = $_POST['staff_name'];
    $mobile = $_POST['mobile'];
    $email = $_POST['email'];
    $address = $_POST['address'];
    $salary = $_POST['salary'];
    $joining_date = $_POST['joining_date'];

    $username = $_POST['username'];
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $role = $_POST['role'];
    $status = $_POST['status'];

    // Photo Upload

    $photo = $_FILES['photo']['name'];
    $tmp = $_FILES['photo']['tmp_name'];

    if($photo!="")
    {
        move_uploaded_file($tmp,"../../upload/".$photo);
    }

    // Username Already Exists

    $check = mysqli_query($conn,"SELECT * FROM login WHERE username='$username'");

    if(mysqli_num_rows($check)>0)
    {
        echo "<script>
        alert('Username Already Exists');
        window.location='staff_add.php';
        </script>";
        exit();
    }

    // Insert Login

    mysqli_query($conn,"
    INSERT INTO login(username,password,role,status)
    VALUES('$username','$password','$role','$status')
    ");

    $login_id = mysqli_insert_id($conn);

    // Insert Staff

    mysqli_query($conn,"
    INSERT INTO staff
    (
        login_id,
        staff_name,
        mobile,
        email,
        address,
        salary,
        joining_date,
        photo
    )

    VALUES
    (
        '$login_id',
        '$staff_name',
        '$mobile',
        '$email',
        '$address',
        '$salary',
        '$joining_date',
        '$photo'
    )
    ");

    echo "<script>

    alert('Staff Added Successfully');

    window.location='staff_list.php';

    </script>";

}

?>