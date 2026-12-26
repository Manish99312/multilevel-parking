<?php
session_start();

include("../db.php");

if (!isset($_GET['id'])) {
    header("Location: vehicle_entry.php");
    exit();
}

$id = $_GET['id'];

$sql = mysqli_query($conn, "
SELECT
vehicle_entry.*,
floor.floor_name,
slot.slot_name,
staff.staff_name

FROM vehicle_entry

LEFT JOIN floor
ON vehicle_entry.floor_id = floor.floor_id

LEFT JOIN slot
ON vehicle_entry.slot_id = slot.slot_id

LEFT JOIN staff
ON vehicle_entry.staff_id = staff.staff_id

WHERE vehicle_entry.id='$id'
");


if (mysqli_num_rows($sql) == 0) {

    echo "Record Not Found";
    exit();
}


$row = mysqli_fetch_assoc($sql);


// WhatsApp Number
$whatsapp_number = "91" . preg_replace('/[^0-9]/', '', $row['mobile']);


// WhatsApp Message

$message =
    "MULTILEVEL PARKING

Vehicle Entry Slip

Slip ID: " . $row['id'] . "
Vehicle No: " . $row['vehicle_number'] . "
Owner: " . $row['owner_name'] . "
Mobile: " . $row['mobile'] . "
Vehicle Type: " . $row['vehicle_type'] . "
Floor: " . $row['floor_name'] . "
Slot: " . $row['slot_name'] . "
Entry Time: " . date("d-m-Y h:i A", strtotime($row['entry_time'])) . "

Thank You!
Visit Again";

?>

<!DOCTYPE html>
<html>

<head>

    <meta charset="UTF-8">

    <title>Parking Entry Slip</title>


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

        <h4>Vehicle Entry Slip</h4>


        <hr>



        <table>


            <tr>

                <td><b>Slip ID</b></td>

                <td><?php echo $row['id']; ?></td>

            </tr>



            <tr>

                <td><b>Vehicle No</b></td>

                <td><?php echo $row['vehicle_number']; ?></td>

            </tr>



            <tr>

                <td><b>Owner</b></td>

                <td><?php echo $row['owner_name']; ?></td>

            </tr>



            <tr>

                <td><b>Mobile</b></td>

                <td><?php echo $row['mobile']; ?></td>

            </tr>



            <tr>

                <td><b>Vehicle</b></td>

                <td><?php echo $row['vehicle_type']; ?></td>

            </tr>



            <tr>

                <td><b>Floor</b></td>

                <td><?php echo $row['floor_name']; ?></td>

            </tr>



            <tr>

                <td><b>Slot</b></td>

                <td><?php echo $row['slot_name']; ?></td>

            </tr>



            <tr>

                <td><b>Entry Time</b></td>

                <td>

                    <?php echo date("d-m-Y h:i A", strtotime($row['entry_time'])); ?>

                </td>

            </tr>



            <tr>

                <td><b>Entry Staff</b></td>

                <td><?php echo $row['staff_name']; ?></td>

            </tr>



            <tr>

                <td><b>Status</b></td>

                <td><?php echo $row['status']; ?></td>

            </tr>


        </table>



        <hr>


        <div class="buttons">


            <button class="print" onclick="printSlip()">
                Print Slip
            </button>
            <button>
                <a href="https://wa.me/<?php echo $whatsapp_number; ?>?text=<?php echo urlencode($message); ?>"
                    target="_blank"
                    class="whatsapp"
                    onclick="setTimeout(() => window.location.href='vehicle_entry.php', 1000)">
                    Send WhatsApp
                </a>
            </button>
        </div>


        <div style="text-align:center;margin-top:15px;font-weight:bold;">

            Thank You!<br>
            Visit Again

        </div>



    </div>

    <script>
        function printSlip() {

            window.print();

            setTimeout(function() {
                window.location.href = "vehicle_entry.php";
            }, 1000);



        }
    </script>
</body>

</html>