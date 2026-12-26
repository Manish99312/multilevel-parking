<?php
include("../staff_page/header.php");
include("../db.php");

// date_default_timezone_set("Asia/Kolkata");

// echo "Current Time : ".date("Y-m-d H:i:s");
// exit;

if (!isset($_SESSION['staff_id'])) {
    header("Location: ../login.php");
    exit();
}

if (!isset($_POST['search'])) {
    header("Location: vehicle_exit.php");
    exit();
}

$vehicle_number = strtoupper(trim($_POST['vehicle_number']));

$sql = mysqli_query($conn, "
SELECT
vehicle_entry.*,
floor.floor_name,
slot.slot_name

FROM vehicle_entry

INNER JOIN floor
ON vehicle_entry.floor_id = floor.floor_id

INNER JOIN slot
ON vehicle_entry.slot_id = slot.slot_id

WHERE vehicle_entry.vehicle_number='$vehicle_number'
AND vehicle_entry.status='IN'
");

if (mysqli_num_rows($sql) == 0) {
    echo "<script>
    alert('Vehicle Not Found Or Already Exited');
    window.location='vehicle_exit.php';
    </script>";
    exit();
}

$row = mysqli_fetch_assoc($sql);

/* Entry Time */
/* Entry Time */
$entry_time = strtotime($row['entry_time']);
$exit_time  = time();

$seconds = $exit_time - $entry_time;

/* Total Hours */
$total_hours = ceil($seconds / 3600);

$days  = floor($total_hours / 24);
$hours = $total_hours % 24;

/* Daily Price */
$dailyPrice = mysqli_query($conn, "
SELECT price
FROM price
WHERE vehicle_type='" . $row['vehicle_type'] . "'
AND charge_type='Daily'
AND status='Active'
");

$dailyData = mysqli_fetch_assoc($dailyPrice);
$dailyRate = $dailyData['price'];

/* Hourly Price */
$hourlyPrice = mysqli_query($conn, "
SELECT price
FROM price
WHERE vehicle_type='" . $row['vehicle_type'] . "'
AND charge_type='Hourly'
AND status='Active'
");

$hourlyData = mysqli_fetch_assoc($hourlyPrice);
$hourlyRate = $hourlyData['price'];

/* Charge Calculation */

if ($total_hours <= 24) {
    $total_amount = $total_hours * $hourlyRate;
} else {
    $total_amount = ($days * $dailyRate) + ($hours * $hourlyRate);
}
?>

<div class="container mt-4">

    <div class="card shadow">

        <div class="card-header bg-success text-white">

            <h4>
                Vehicle Exit Details
            </h4>

        </div>

        <div class="card-body">

            <form action="vehicle_exit_insert.php" method="POST">

                <input type="hidden" name="vehicle_id" value="<?php echo $row['id']; ?>">
                <input type="hidden" name="slot_id" value="<?php echo $row['slot_id']; ?>">
                <input type="hidden" name="floor_id" value="<?php echo $row['floor_id']; ?>">
                <input type="hidden" name="amount" value="<?php echo $total_amount; ?>">

                <div class="row">

                    <div class="col-md-6 mb-3">

                        <label>Vehicle Number</label>

                        <input type="text"
                            class="form-control"
                            value="<?php echo $row['vehicle_number']; ?>"
                            readonly>

                    </div>

                    <div class="col-md-6 mb-3">

                        <label>Owner Name</label>

                        <input type="text"
                            class="form-control"
                            value="<?php echo $row['owner_name']; ?>"
                            readonly>

                    </div>

                    <div class="col-md-6 mb-3">

                        <label>Mobile</label>

                        <input type="text"
                            class="form-control"
                            value="<?php echo $row['mobile']; ?>"
                            readonly>

                    </div>

                    <div class="col-md-6 mb-3">

                        <label>Vehicle Type</label>

                        <input type="text"
                            class="form-control"
                            value="<?php echo $row['vehicle_type']; ?>"
                            readonly>

                    </div>

                    <div class="col-md-6 mb-3">

                        <label>Floor</label>

                        <input type="text"
                            class="form-control"
                            value="<?php echo $row['floor_name']; ?>"
                            readonly>

                    </div>

                    <div class="col-md-6 mb-3">

                        <label>Slot</label>

                        <input type="text"
                            class="form-control"
                            value="<?php echo $row['slot_name']; ?>"
                            readonly>

                    </div>

                    <div class="col-md-6 mb-3">

                        <label>Entry Time</label>

                        <input type="text"
                            class="form-control"
                            value="<?php echo $row['entry_time']; ?>"
                            readonly>

                    </div>

                    <div class="col-md-6 mb-3">

                        <label>Exit Time</label>

                        <input type="text"
                            class="form-control"
                            value="<?php echo date("Y-m-d H:i:s"); ?>"
                            readonly>
                            

                    </div>

                    <div class="col-md-6 mb-3">

                        <label>Total Hours</label>

                        <input type="text"
                            class="form-control"
                            value="<?php echo $total_hours; ?>"
                            readonly>

                    </div>

                    <div class="col-md-6 mb-3">

                        <label>Total Days</label>

                        <input type="text"
                            class="form-control"
                            value="<?php echo $days; ?>"
                            readonly>

                    </div>

                    <div class="col-md-6 mb-3">

                        <label>Parking Charge</label>

                        <input type="text"
                            class="form-control"
                            value="₹ <?php echo $total_amount; ?>"
                            readonly>

                    </div>

                    <div class="col-md-12 text-center">

                        <button
                            type="submit"
                            name="exit_vehicle"
                            class="btn btn-danger btn-lg">

                            <i class="fa-solid fa-right-from-bracket"></i>

                            Exit Vehicle

                        </button>

                    </div>

                </div>

            </form>

        </div>

    </div>

</div>

<?php
include("../staff_page/footer.php");
?>