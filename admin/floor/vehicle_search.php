<?php
include("../../db.php");

include("../../includes/header.php");

include("../../includes/sidebar.php");
?>

<style>
    .container {
        margin-left: 270px;

        margin-top: 00px;

        padding: 20px;
    }

    input[type=text] {
        width: 300px;
        padding: 10px;
        align-items: end;
    }

    button {
        padding: 10px 20px;
        background: green;
        color: white;
        border: none;
        cursor: pointer;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
        background: white;
    }

    table,
    th,
    td {
        border: 1px solid #ccc;
    }

    th,
    td {
        padding: 10px;
        text-align: center;
    }

    th {
        background: #007bff;
        color: white;
    }
</style>


<div class="container">

    <h2>Vehicle Search</h2>

    <form method="GET">

        <input type="text" name="search"
            placeholder="Enter Vehicle Number"
            value="<?php echo isset($_GET['search']) ? $_GET['search'] : ''; ?>">

        <button type="submit">Search</button>

    </form>

    <?php

    if (isset($_GET['search'])) {
        $search = $_GET['search'];

        $sql = mysqli_query($conn, "
SELECT
    vehicle_entry.*,
    floor.floor_name,
    slot.slot_name
FROM vehicle_entry

LEFT JOIN floor
ON vehicle_entry.floor_id = floor.floor_id

LEFT JOIN slot
ON vehicle_entry.slot_id = slot.slot_id

LEFT JOIN staff
ON vehicle_entry.staff_id = staff.staff_id

WHERE vehicle_entry.vehicle_number LIKE '%$search%'
");

        if (mysqli_num_rows($sql) > 0) {
            echo "<table>";

            echo "<tr>
        <th>ID</th>
        <th>Vehicle No.</th>
        <th>Owner</th>
        <th>Mobile</th>
        <th>Vehicle Type</th>
        <th>Floor</th>
        <th>Slot</th>
        <th>Staff id</th>
        <th>Entry Time</th>
        <th>Exit Time</th>
        <th>Status</th>
        </tr>";

            while ($row = mysqli_fetch_assoc($sql)) {
                echo "<tr>";

                echo "<td>" . $row['id'] . "</td>";
                echo "<td>" . $row['vehicle_number'] . "</td>";
                echo "<td>" . $row['owner_name'] . "</td>";
                echo "<td>" . $row['mobile'] . "</td>";
                echo "<td>" . $row['vehicle_type'] . "</td>";
                echo "<td>" . $row['floor_name'] . "</td>";
                echo "<td>" . $row['slot_name'] . "</td>";
                echo "<td>" . $row['staff_id'] . "</td>";
                echo "<td>" . $row['entry_time'] . "</td>";
                echo "<td>" . $row['exit_time'] . "</td>";
                echo "<td>" . $row['status'] . "</td>";

                echo "</tr>";
            }

            echo "</table>";
        } else {
            echo "<h3 style='color:red;'>Vehicle Not Found</h3>";
        }
    }

    ?>

</div>

<?php

include("../../includes/footer.php");

?>