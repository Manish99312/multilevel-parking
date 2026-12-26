<?php
session_start();

include("../db.php");

// Staff Login Check
if (!isset($_SESSION['staff_id'])) {
    header("Location: ../login.php");
    exit();
}

// Vehicle ID check
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Invalid Vehicle ID");
}

$id = intval($_GET['id']);


// -------------------------------------------------
// Get Vehicle Exit Details
// -------------------------------------------------

$query = mysqli_query($conn, "
    SELECT 
        ve.id,
        ve.vehicle_number,
        ve.owner_name,
        ve.mobile,
        ve.vehicle_type,
        ve.entry_time,
        ve.exit_time,
        ve.status,

        f.floor_name,

        s.slot_name,

        staff.staff_name AS staff_name

    FROM vehicle_entry ve

    LEFT JOIN floor f 
        ON ve.floor_id = f.floor_id

    LEFT JOIN slot s 
        ON ve.slot_id = s.slot_id

    LEFT JOIN staff 
        ON ve.exit_staff_id = staff.staff_id

    WHERE ve.id = '$id'

    LIMIT 1
");


if (!$query || mysqli_num_rows($query) == 0) {
    die("Vehicle record not found");
}


$row = mysqli_fetch_assoc($query);


// -------------------------------------------------
// Exit Time
// -------------------------------------------------

if (!empty($row['exit_time'])) {

    $exit_time = $row['exit_time'];

} else {

    $exit_time = date("Y-m-d H:i:s");

}


// -------------------------------------------------
// Parking Duration
// -------------------------------------------------

$entry_timestamp = strtotime($row['entry_time']);
$exit_timestamp  = strtotime($exit_time);

$total_seconds = $exit_timestamp - $entry_timestamp;

if ($total_seconds < 0) {
    $total_seconds = 0;
}

$total_minutes = floor($total_seconds / 60);

$hours = floor($total_minutes / 60);
$minutes = $total_minutes % 60;


// -------------------------------------------------
// Parking Charge
// -------------------------------------------------

$charged_hours = ceil($total_minutes / 60);

// Minimum 1 hour charge
if ($charged_hours < 1) {
    $charged_hours = 1;
}


// -------------------------------------------------
// Default Rate
// -------------------------------------------------

$price_per_hour = 20;


// -------------------------------------------------
// Get Price According To Vehicle
// -------------------------------------------------

$price_query = mysqli_query($conn, "
    SELECT price AS price_per_hour
    FROM price
    WHERE vehicle_type = '" . mysqli_real_escape_string($conn, $row['vehicle_type']) . "'
    AND charge_type = 'Hourly' LIMIT 1
");


if ($price_query && mysqli_num_rows($price_query) > 0) {

    $price_data = mysqli_fetch_assoc($price_query);

    if (isset($price_data['price_per_hour'])) {

        $price_per_hour = $price_data['price_per_hour'];

    }

}


$total_amount = $charged_hours * $price_per_hour;


// -------------------------------------------------
// WhatsApp
// -------------------------------------------------

$whatsapp_number = "91" . $row['mobile'];

$message = "
MULTILEVEL PARKING

Vehicle Exit Slip

Slip ID: " . $row['id'] . "
Vehicle No: " . $row['vehicle_number'] . "
Owner: " . $row['owner_name'] . "
Mobile: " . $row['mobile'] . "
Vehicle: " . $row['vehicle_type'] . "
Floor: " . $row['floor_name'] . "
Slot: " . $row['slot_name'] . "
Entry Time: " . date("d-m-Y h:i A", strtotime($row['entry_time'])) . "
Exit Time: " . date("d-m-Y h:i A", strtotime($exit_time)) . "
Duration: " . $hours . " Hours " . $minutes . " Minutes
Amount: ₹" . number_format($total_amount, 2) . "

Thank You!
Visit Again
";

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<title>Parking Exit Slip</title>


<style>

body {

    font-family: Arial;

    background: #f2f2f2;

}


.slip {

    width: 320px;

    margin: 20px auto;

    background: white;

    border: 2px dashed black;

    padding: 15px;

}


h2 {

    text-align: center;

    margin: 0;

}


h4 {

    text-align: center;

}


table {

    width: 100%;

    border-collapse: collapse;

}


td {

    padding: 6px 0;

    font-size: 15px;

}


.buttons {

    text-align: center;

    margin-top: 20px;

}


button {

    padding: 10px 15px;

    border: none;

    border-radius: 5px;

    cursor: pointer;

    margin: 5px;

}


.print {

    background: #333;

    color: white;

}


.whatsapp {

    background: #25D366;

    color: white;

    text-decoration: none;

    padding: 10px 15px;

    border-radius: 5px;

    display: inline-block;

}


.amount {

    font-size: 20px;

    font-weight: bold;

}


@media print {

    body {

        background: white;

    }


    .buttons {

        display: none;

    }

}

</style>

</head>


<body>


<div class="slip">


    <h2>MULTILEVEL PARKING</h2>

    <h4>Vehicle Exit Slip</h4>


    <hr>


    <table>


        <tr>

            <td><b>Slip ID</b></td>

            <td><?php echo $row['id']; ?></td>

        </tr>


        <tr>

            <td><b>Vehicle No</b></td>

            <td><?php echo htmlspecialchars($row['vehicle_number']); ?></td>

        </tr>


        <tr>

            <td><b>Owner</b></td>

            <td><?php echo htmlspecialchars($row['owner_name']); ?></td>

        </tr>


        <tr>

            <td><b>Mobile</b></td>

            <td><?php echo htmlspecialchars($row['mobile']); ?></td>

        </tr>


        <tr>

            <td><b>Vehicle</b></td>

            <td><?php echo htmlspecialchars($row['vehicle_type']); ?></td>

        </tr>


        <tr>

            <td><b>Floor</b></td>

            <td><?php echo htmlspecialchars($row['floor_name']); ?></td>

        </tr>


        <tr>

            <td><b>Slot</b></td>

            <td><?php echo htmlspecialchars($row['slot_name']); ?></td>

        </tr>


        <tr>

            <td><b>Entry Time</b></td>

            <td>

                <?php

                echo date(
                    "d-m-Y h:i A",
                    strtotime($row['entry_time'])
                );

                ?>

            </td>

        </tr>


        <tr>

            <td><b>Exit Time</b></td>

            <td>

                <?php

                echo date(
                    "d-m-Y h:i A",
                    strtotime($exit_time)
                );

                ?>

            </td>

        </tr>


        <tr>

            <td><b>Duration</b></td>

            <td>

                <?php echo $hours; ?> Hr

                <?php echo $minutes; ?> Min

            </td>

        </tr>


        <tr>

            <td><b>Charged Hours</b></td>

            <td>

                <?php echo $charged_hours; ?> Hour

            </td>

        </tr>


        <tr>

            <td><b>Rate / Hour</b></td>

            <td>

                ₹<?php echo number_format($price_per_hour, 2); ?>

            </td>

        </tr>


        <tr>

            <td><b>Total Amount</b></td>

            <td class="amount">

                ₹<?php echo number_format($total_amount, 2); ?>

            </td>

        </tr>


        <tr>

            <td><b>Exit Staff</b></td>

            <td>

                <?php echo htmlspecialchars($row['staff_name'] ?? 'Staff'); ?>

            </td>

        </tr>


        <tr>

            <td><b>Status</b></td>

            <td>

                <?php echo htmlspecialchars($row['status']); ?>

            </td>

        </tr>


    </table>


    <hr>


    <div class="buttons">


        <button
            class="print"
            onclick="printSlip()">

            Print Slip

        </button>


        <button>

            <a
                href="https://wa.me/<?php echo $whatsapp_number; ?>?text=<?php echo urlencode($message); ?>"
                target="_blank"
                class="whatsapp">

                Send WhatsApp

            </a>

        </button>


    </div>


    <div
        style="text-align:center;margin-top:15px;font-weight:bold;">

        Thank You!<br>

        Visit Again

    </div>


</div>


<script>

function printSlip() {

    window.print();

    setTimeout(function() {

        window.location.href = "exit_vehicle.php";

    }, 1000);

}

</script>


</body>

</html>