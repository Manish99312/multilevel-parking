<?php
session_start();
include("../db.php");

if (!isset($_SESSION['id']) || $_SESSION['role'] != "admin") {
    header("Location: ../login.php");
    exit();
}

include("../includes/header.php");

include("../includes/sidebar.php");

$floor_query = mysqli_query($conn, "SELECT COUNT(*) AS total_floor FROM floor");
$floor_data = mysqli_fetch_assoc($floor_query);
$total_floor = $floor_data['total_floor'];

$available_query = mysqli_query($conn, "
    SELECT COUNT(*) AS total_available
    FROM slot
    WHERE status='Available'
");

$available_data = mysqli_fetch_assoc($available_query);
$total_available = $available_data['total_available'];

$occupied_query = mysqli_query($conn, "
    SELECT COUNT(*) AS total_occupied
    FROM slot
    WHERE status='Occupied'
");

$occupied_data = mysqli_fetch_assoc($occupied_query);
$total_occupied = $occupied_data['total_occupied'];


// Total Staff
$staff_query = mysqli_query($conn, "SELECT COUNT(*) AS total_staff FROM staff");
$staff_data = mysqli_fetch_assoc($staff_query);
$total_staff = $staff_data['total_staff'];
?>


<div class="content">

    <div class="topbar d-flex justify-content-between">

        <h4>Admin Dashboard</h4>

        <h5>

            Welcome,

            <?php echo $_SESSION['username']; ?>

        </h5>

    </div>

    <div class="container-fluid mt-4">

        <div class="row">

            <div class="col-md-3 mb-4">

                <div class="card p-3 text-center">

                    <i class="fa-solid fa-building text-primary"></i>
                    <h5 class="mt-3">Total Floors</h5>

                    <h2><?php echo $total_floor; ?></h2>


                </div>

            </div>

            <div class="col-md-3 mb-4">

                <div class="card p-3 text-center">

                    <i class="fa-solid fa-square-parking text-success"></i>

                    <h5 class="mt-3">Available Slots</h5>
                    <h2><?php echo $total_available; ?></h2>
                </div>

            </div>

            <div class="col-md-3 mb-4">

                <div class="card p-3 text-center">

                    <i class="fa-solid fa-car text-danger"></i>

                    <h5 class="mt-3">Occupied Slots</h5>

                    <h2><?php echo $total_occupied; ?></h2>

                </div>

            </div>

            <div class="col-md-3 mb-4">

                <div class="card p-3 text-center">

                    <i class="fa-solid fa-users text-warning"></i>

                    <h5 class="mt-3">Total Staff</h5>

                    <h2><?php echo $total_staff; ?></h2>

                </div>

            </div>

        </div>

        <div class="row">

            <div class="col-md-12">

                <div class="card p-4">

                    <h4>Welcome to Multilevel Parking System</h4>

                    <p>

                        Use the left sidebar to manage floors, staff, reports,
                        parking history, price management and other modules.

                    </p>

                </div>

            </div>

        </div>

    </div>

</div>
<?php

include("../includes/footer.php");

?>