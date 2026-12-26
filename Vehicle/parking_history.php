<?php
include("../db.php");
include("../staff_page/header.php");

if (!isset($_SESSION['staff_id'])) {
    header("location:../login.php");
    exit();
}

$staff_id  = $_SESSION['staff_id'];
$search    = "";
$from_date = "";
$to_date   = "";

/*
  entry_staff_id -> new entries
  exit_staff_id  -> exits
  staff_id       -> old records compatibility
*/
$where = "WHERE (
            vehicle_entry.staff_id='$staff_id'
            OR vehicle_entry.entry_staff_id='$staff_id'
            OR vehicle_entry.exit_staff_id='$staff_id'
          )";

if (!empty($_GET['search'])) {
    $search = mysqli_real_escape_string($conn, $_GET['search']);
    $where .= " AND vehicle_entry.vehicle_number LIKE '%$search%'";
}

if (!empty($_GET['from_date']) && !empty($_GET['to_date'])) {

    $from_date = $_GET['from_date'];
    $to_date   = $_GET['to_date'];

    $where .= " AND DATE(vehicle_entry.entry_time)
               BETWEEN '$from_date' AND '$to_date'";
}

$query = "
SELECT
    vehicle_entry.*,
    floor.floor_name,
    slot.slot_name
FROM vehicle_entry
LEFT JOIN floor
    ON vehicle_entry.floor_id = floor.floor_id
LEFT JOIN slot
    ON vehicle_entry.slot_id = slot.slot_id
$where
ORDER BY vehicle_entry.id DESC
";

$result = mysqli_query($conn, $query);
?>

<div class="container-fluid mt-4">

    <div class="card shadow">

        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Parking History</h4>
        </div>

        <div class="card-body">

            <form method="GET" class="row g-3 mb-4">

                <div class="col-md-3">
                    <input type="text"
                        name="search"
                        class="form-control"
                        placeholder="Search Vehicle Number"
                        value="<?php echo htmlspecialchars($search); ?>">
                </div>

                <div class="col-md-3">
                    <input type="date"
                        name="from_date"
                        class="form-control"
                        value="<?php echo $from_date; ?>">
                </div>

                <div class="col-md-3">
                    <input type="date"
                        name="to_date"
                        class="form-control"
                        value="<?php echo $to_date; ?>">
                </div>

                <div class="col-md-3">

                    <button type="submit" class="btn btn-primary">
                        <i class="fa fa-search"></i> Search
                    </button>

                    <a href="parking_history.php" class="btn btn-secondary">
                        Reset
                    </a>

                </div>

            </form>

            <div class="table-responsive">

                <table class="table table-bordered table-hover table-striped">

                    <thead class="table-dark">

                        <tr>
                            <th>S.No</th>
                            <th>Vehicle No</th>
                            <th>Owner Name</th>
                            <th>Mobile</th>
                            <th>Vehicle Type</th>
                            <th>Floor</th>
                            <th>Slot</th>
                            <th>Entry Time</th>
                            <th>Exit Time</th>
                            <th>Amount</th>
                            <th>Status</th>
                        </tr>

                    </thead>

                    <tbody>

                        <?php

                        if (mysqli_num_rows($result) > 0) {
                            $i = 1;

                            while ($row = mysqli_fetch_assoc($result)) {
                        ?>

                                <tr>

                                    <td><?php echo $i++; ?></td>

                                    <td>
                                        <strong><?php echo $row['vehicle_number']; ?></strong>
                                    </td>

                                    <td><?php echo $row['owner_name']; ?></td>

                                    <td><?php echo $row['mobile']; ?></td>

                                    <td><?php echo $row['vehicle_type']; ?></td>

                                    <td>
                                        <?php
                                        echo !empty($row['floor_name']) ? $row['floor_name'] : "-";
                                        ?>
                                    </td>

                                    <td>
                                        <?php
                                        echo !empty($row['slot_name']) ? $row['slot_name'] : "-";
                                        ?>
                                    </td>

                                    <td>
                                        <?php echo date("d-m-Y h:i A", strtotime($row['entry_time'])); ?>
                                    </td>

                                    <td>

                                        <?php
                                        if (!empty($row['exit_time'])) {
                                            echo date("d-m-Y h:i A", strtotime($row['exit_time']));
                                        } else {
                                            echo "<span class='text-warning fw-bold'>Not Exit</span>";
                                        }
                                        ?>

                                    </td>

                                    <td>
                                        <?php
                                        if ($row['amount'] > 0) {
                                            echo "₹ " . number_format($row['amount'], 2);
                                        } else {
                                            echo "<span class='text-muted'>₹ 0.00</span>";
                                        }
                                        ?>
                                    </td>

                                    <td>

                                        <?php
                                        if ($row['status'] == "IN") {
                                            echo "<span class='badge bg-success'>IN</span>";
                                        } else {
                                            echo "<span class='badge bg-danger'>OUT</span>";
                                        }
                                        ?>

                                    </td>

                                </tr>

                            <?php
                            }
                        } else {
                            ?>

                            <tr>
                                <td colspan="10" class="text-center text-danger fw-bold">
                                    No Record Found
                                </td>
                            </tr>

                        <?php
                        }
                        ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

<?php
include("../staff_page/footer.php");
?>