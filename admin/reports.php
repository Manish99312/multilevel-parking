<?php
session_start();

if (!isset($_SESSION['id']) || $_SESSION['role'] != "admin") {
    header("Location: ../login.php");
    exit();
}

include("../db.php");
include("../includes/header.php");
include("../includes/sidebar.php");

// Default Values
$from_date = "";
$to_date   = "";
$status    = "ALL";

$total_vehicle = 0;
$total_amount  = 0;

$result = null;

// Search
if (isset($_GET['search'])) {

    $from_date = mysqli_real_escape_string($conn, $_GET['from_date']);
    $to_date   = mysqli_real_escape_string($conn, $_GET['to_date']);
    $status    = mysqli_real_escape_string($conn, $_GET['status']);

    $where = "";

    if ($from_date != "" && $to_date != "") {

        $where .= " AND (
            DATE(entry_time) BETWEEN '$from_date' AND '$to_date'
            OR
            DATE(exit_time) BETWEEN '$from_date' AND '$to_date'
        )";
    }

    if ($status != "ALL") {
        $where .= " AND status='$status'";
    }

    // Vehicle List
    $sql = "
        SELECT *
        FROM vehicle_entry
        WHERE 1=1
        $where
        ORDER BY id DESC
    ";

    $result = mysqli_query($conn, $sql);

    $total_vehicle = mysqli_num_rows($result);

    // Revenue
    if ($status == "IN") {

        $total_amount = 0;
    } else {

        $rev_sql = "
            SELECT IFNULL(SUM(amount),0) AS total
            FROM vehicle_entry
            WHERE status='OUT'
        ";

        if ($from_date != "" && $to_date != "") {

            $rev_sql .= "
            AND DATE(exit_time)
            BETWEEN '$from_date'
            AND '$to_date'
            ";
        }

        if ($status == "OUT") {
            $rev_sql .= " AND status='OUT'";
        }

        $rev = mysqli_query($conn, $rev_sql);
        $row = mysqli_fetch_assoc($rev);

        $total_amount = $row['total'];
    }
}
?>

<style>
    .container-fluid {
        margin-left: 260px;
        padding: 25px;
    }

    .card {
        border-radius: 12px;
    }

    .summary-card {
        border: none;
        border-radius: 12px;
        color: #fff;
    }

    .summary-card h2 {
        font-weight: bold;
    }
</style>

<div class="container-fluid">

    <div class="card shadow">

        <div class="card-header bg-primary text-white">

            <h4 class="mb-0">
                Parking Reports
            </h4>

        </div>

        <div class="card-body">

            <form method="GET">

                <div class="row">

                    <div class="col-md-2 mb-2">

                        <label class="form-label">
                            From Date
                        </label>

                        <input
                            type="date"
                            name="from_date"
                            class="form-control"
                            value="<?php echo $from_date; ?>">

                    </div>

                    <div class="col-md-2 mb-2">

                        <label class="form-label">
                            To Date
                        </label>

                        <input
                            type="date"
                            name="to_date"
                            class="form-control"
                            value="<?php echo $to_date; ?>">

                    </div>

                    <div class="col-md-2 mb-2">

                        <label class="form-label">
                            Status
                        </label>

                        <select
                            name="status"
                            class="form-select">

                            <option value="ALL"
                                <?php if ($status == "ALL") echo "selected"; ?>>
                                All
                            </option>

                            <option value="IN"
                                <?php if ($status == "IN") echo "selected"; ?>>
                                IN
                            </option>

                            <option value="OUT"
                                <?php if ($status == "OUT") echo "selected"; ?>>
                                OUT
                            </option>

                        </select>

                    </div>

                    <div class="col-md-3 mb-3 d-flex align-items-end">

                        <button
                            type="submit"
                            name="search"
                            class="btn btn-success w-100">

                            Search Report

                        </button>

                    </div>

                </div>

            </form>

            <?php if (isset($_GET['search'])) { ?>

                <div class="row mb-4">

                    <div class="col-md-6">

                        <div class="card summary-card bg-primary">

                            <div class="card-body text-center">

                                <h2>
                                    <?php echo $total_vehicle; ?>
                                </h2>

                                <h5>
                                    Total Vehicles
                                </h5>

                            </div>

                        </div>

                    </div>

                    <div class="col-md-6">

                        <div class="card summary-card bg-danger">

                            <div class="card-body text-center">

                                <h2>

                                    ₹ <?php echo $total_amount; ?>

                                </h2>

                                <h5>

                                    Total Revenue

                                </h5>

                            </div>

                        </div>

                    </div>

                </div>
                <div class="table-responsive">

                    <table class="table table-bordered table-hover table-striped align-middle">

                        <thead class="table-dark">

                            <tr>

                                <th>S.No</th>
                                <th>Vehicle No</th>
                                <th>Owner Name</th>
                                <th>Mobile</th>
                                <th>Vehicle Type</th>
                                <th>Entry Time</th>
                                <th>Exit Time</th>
                                <th>Status</th>
                                <th>Amount</th>

                            </tr>

                        </thead>

                        <tbody>

                            <?php

                            $i = 1;

                            if (mysqli_num_rows($result) > 0) {

                                while ($data = mysqli_fetch_assoc($result)) {

                            ?>

                                    <tr>

                                        <td><?php echo $i++; ?></td>

                                        <td><?php echo $data['vehicle_number']; ?></td>

                                        <td><?php echo $data['owner_name']; ?></td>

                                        <td><?php echo $data['mobile']; ?></td>

                                        <td><?php echo $data['vehicle_type']; ?></td>

                                        <td>

                                            <?php

                                            echo date(
                                                "d-m-Y h:i A",
                                                strtotime($data['entry_time'])
                                            );

                                            ?>

                                        </td>

                                        <td>

                                            <?php

                                            if ($data['exit_time'] == "") {

                                                echo "-";
                                            } else {

                                                echo date(
                                                    "d-m-Y h:i A",
                                                    strtotime($data['exit_time'])
                                                );
                                            }

                                            ?>

                                        </td>

                                        <td>

                                            <?php

                                            if ($data['status'] == "IN") {

                                            ?>

                                                <span class="badge bg-success">

                                                    IN

                                                </span>

                                            <?php

                                            } else {

                                            ?>

                                                <span class="badge bg-danger">

                                                    OUT

                                                </span>

                                            <?php

                                            }

                                            ?>

                                        </td>

                                        <td>

                                            <?php

                                            if ($data['status'] == "OUT") {

                                                echo "₹ " . number_format($data['amount'], 2);
                                            } else {

                                                echo "₹ 0";
                                            }

                                            ?>

                                        </td>

                                    </tr>

                                <?php

                                }
                            } else {

                                ?>

                                <tr>

                                    <td colspan="9" class="text-center text-danger fw-bold">

                                        No Record Found

                                    </td>

                                </tr>

                            <?php

                            }

                            ?>

                        </tbody>

                    </table>

                </div>

            <?php

            }

            ?>

        </div>

    </div>

</div>

<?php

include("../includes/footer.php");

?>