<?php require_once __DIR__ . '/../config.php'; ?>
<?php
session_start();

if (!isset($_SESSION['staff_id'])) {
    header("Location: ../login.php");
    exit();
}

include("../db.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Staff Dashboard</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="\Multilevel_Parking\staff_page\style.css">

</head>

<style>
    *{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial, Helvetica, sans-serif;
}

.sidebar{
    position:fixed;
    top:0;
    left:0;
    width:250px;
    height:100vh;
    background:#1e293b;
    overflow-y:auto;
}

.logo{
    padding:20px;
    text-align:center;
    color:#fff;
    background:#0f172a;
    border-bottom:1px solid #334155;
}

.sidebar ul{
    list-style:none;
}

.sidebar ul li{
    border-bottom:1px solid rgba(255,255,255,.08);
}

.sidebar ul li a{
    display:flex;
    align-items:center;
    gap:15px;
    color:#fff;
    text-decoration:none;
    padding:15px 20px;
    transition:.3s;
}

.sidebar ul li a:hover{
    background:#2563eb;
    padding-left:28px;
}

.sidebar ul li a i{
    width:20px;
    text-align:center;
    font-size:18px;
}
.main-content{
    margin-left: 250px;
    padding: 20px;
}
</style>

<body>

<div class="main-container">

    <!-- Sidebar Include -->
    <?php include("staff_sidebar.php"); ?>

    <!-- Main Content -->
    <div class="main-content">

        <!-- Top Navbar -->
        <nav class="navbar navbar-expand-lg bg-white shadow-sm px-4">

            <div class="container-fluid">

                <h4 class="mb-0">
                    <i class="fa-solid fa-car-side"></i>
                    Staff Dashboard
                </h4>

                <div class="ms-auto">

                    <span class="me-3">
                        <i class="fa-solid fa-user"></i>

                        <?php
                        if(isset($_SESSION['staff_name']))
                        {
                            echo $_SESSION['staff_name'];
                        }
                        ?>
                    </span>

                    <a href="<?= BASE ?>/logout.php"
                       class="btn btn-danger btn-sm">
                        <i class="fa-solid fa-right-from-bracket"></i>
                        Logout
                    </a>

                </div>

            </div>

        </nav>

        <div class="container-fluid mt-4">