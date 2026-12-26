<?php
session_start();
include("../../db.php");

if (!isset($_SESSION['id']) || $_SESSION['role'] != "admin") {
    header("Location: ../../login.php");
    exit();
}

include("../../includes/header.php");
include("../../includes/sidebar.php");
?>

<div class="content">
    <div class="container-fluid mt-4">

        <h3 class="mb-3">Staff Performance</h3>

        <div class="card shadow">
            <div class="card-body">

                <table class="table table-bordered table-striped">

                    <thead class="table-dark">
                        <tr>

                            <th>S.No</th>
                            <th>Staff Name</th>
                            <th>Total Entries</th>
                            <th>Total Exits</th>
                            <th>Active Vehicles</th>
                            <th>Last Entry</th>

                        </tr>
                    </thead>

                    <tbody>

                        <?php

                        $query = "
SELECT
s.staff_id,
s.staff_name,

COUNT(v.id) total_entries,

SUM(CASE WHEN v.status='OUT' THEN 1 ELSE 0 END) total_exits,

SUM(CASE WHEN v.status='IN' THEN 1 ELSE 0 END) active_vehicles,

MAX(v.entry_time) last_entry

FROM staff s

LEFT JOIN vehicle_entry v
ON s.staff_id=v.staff_id

GROUP BY s.staff_id

ORDER BY total_entries DESC
";

                        $result = mysqli_query($conn, $query);

                        $i = 1;

                        while ($row = mysqli_fetch_assoc($result)) {
                        ?>

                            <tr>

                                <td><?= $i++; ?></td>

                                <td><?= $row['staff_name']; ?></td>

                                <td><?= $row['total_entries']; ?></td>

                                <td><?= $row['total_exits']; ?></td>

                                <td><?= $row['active_vehicles']; ?></td>

                                <td>
                                    <?= $row['last_entry'] ? $row['last_entry'] : "No Entry"; ?>
                                </td>

                            </tr>

                        <?php } ?>

                    </tbody>

                </table>

            </div>
        </div>

    </div>
</div>

<?php include("../../includes/footer.php"); ?>