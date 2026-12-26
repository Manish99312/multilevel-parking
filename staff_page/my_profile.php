<?php

include("../db.php");
include("../staff_page/header.php");

if (!isset($_SESSION['staff_id'])) {
    header("Location: ../login.php");
    exit();
}

$staff_id = $_SESSION['staff_id'];

$query = mysqli_query($conn, "SELECT * FROM staff WHERE staff_id='$staff_id'");
$row = mysqli_fetch_assoc($query);
?>

<div class="container mt-4">

    <div class="card shadow">

        <div class="card-header bg-primary text-white">
            <h4>My Profile</h4>
        </div>

        <div class="card-body">

            <div class="row">

                <div class="col-md-4 text-center">

                    <div class="col-md-4 text-center">

                        <?php
                        if (!empty($row['photo'])) {
                        ?>

                            <img src="../upload/<?php echo $row['photo']; ?>"
                                class="img-fluid rounded-circle"
                                width="180"
                                height="180">

                        <?php
                        } else {
                        ?>

                            <img src="../images/default.png"
                                class="img-fluid rounded-circle"
                                width="180">

                        <?php
                        }
                        ?>

                    </div>




                </div>

                <div class="col-md-8">

                    <table class="table table-bordered">

                        <tr>
                            <th>Name</th>
                            <td><?php echo $row['staff_name']; ?></td>
                        </tr>

                        <tr>
                            <th>Mobile</th>
                            <td><?php echo $row['mobile']; ?></td>
                        </tr>

                        <tr>
                            <th>Email</th>
                            <td><?php echo $row['email']; ?></td>
                        </tr>

                        <tr>
                            <th>Address</th>
                            <td><?php echo $row['address']; ?></td>
                        </tr>

                        <tr>
                            <th>Salary</th>
                            <td>₹<?php echo number_format($row['salary'], 2); ?></td>
                        </tr>

                        <tr>
                            <th>Joining Date</th>
                            <td><?php echo $row['joining_date']; ?></td>
                        </tr>

                    </table>

                </div>

            </div>

        </div>

    </div>

</div>

<?php include("../staff_page/footer.php"); ?>