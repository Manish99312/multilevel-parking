<?php

session_start();
include("db.php");

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    $sql = "SELECT * FROM login
            WHERE username='$username'
            AND password='$password'
            AND status='active'";

    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);

        $_SESSION['id']       = $row['id'];
        $_SESSION['username'] = $row['username'];
        $_SESSION['role']     = $row['role'];

        // Also set staff-specific session keys for legacy staff pages
        if ($row['role'] == "staff") {

    $login_id = $row['id'];

    $staffQuery = mysqli_query($conn, "
        SELECT * FROM staff
        WHERE login_id='$login_id'
    ");

    if(mysqli_num_rows($staffQuery) > 0){

        $staff = mysqli_fetch_assoc($staffQuery);
        $_SESSION['staff_id']   = $staff['staff_id'];   // 3
        $_SESSION['staff_name'] = $staff['staff_name'];

        header("Location: staff_page/dashboard.php");
        exit();

    }else{

        echo "<script>
        alert('Staff record not found.');
        window.location='login.php';
        </script>";
        exit();
    }

        } else if ($row['role'] == "admin") {
            header("Location: admin/dashboard.php");
            exit();
        }
    } else {
        echo "<script>
                alert('Invalid Username or Password');
                window.location='login.php';
              </script>";
    }
} else {
    header("Location: login.php");
    exit();
}
