<?php

session_start();
include("../../db.php");

if (!isset($_SESSION['id']) || $_SESSION['role'] != "admin") {
    header("Location: ../../login.php");
    exit();
}

if (isset($_POST['update'])) {

    $staff_id = $_POST['staff_id'];
    $login_id = $_POST['login_id'];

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

    $old_photo = $_POST['old_photo'];

    // Photo Upload
    if ($_FILES['photo']['name'] != "") {

        $photo = $_FILES['photo']['name'];
        $tmp = $_FILES['photo']['tmp_name'];

        move_uploaded_file($tmp, "../../upload/" . $photo);

        if ($old_photo != "" && file_exists("../upload/" . $old_photo)) {
            unlink("../../upload/" . $old_photo);
        }

    } else {

        $photo = $old_photo;

    }

    // Staff Table Update
    mysqli_query($conn, "
        UPDATE staff SET
        staff_name='$staff_name',
        mobile='$mobile',
        email='$email',
        address='$address',
        salary='$salary',
        joining_date='$joining_date',
        photo='$photo'
        WHERE staff_id='$staff_id'
    ");

    // Login Table Update
    if ($password == "") {

        mysqli_query($conn, "
            UPDATE login SET
            username='$username',
            role='$role',
            status='$status'
            WHERE id='$login_id'
        ");

    } else {

        mysqli_query($conn, "
            UPDATE login SET
            username='$username',
            password='$password',
            role='$role',
            status='$status'
            WHERE id='$login_id'
        ");

    }

    echo "<script>
        alert('Staff Updated Successfully');
        window.location='staff_list.php';
    </script>";

} else {

    header("Location:staff_list.php");
}

?>