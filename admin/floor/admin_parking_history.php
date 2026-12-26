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

        <h3 class="mb-3">Parking History</h3>

        <div class="card shadow">
            <div class="card-body">

                <form method="GET" class="row mb-3">
                    <div class="col-md-4">
                        <input type="text"
                            name="search"
                            class="form-control"
                            placeholder="Search Vehicle Number"
                            value="<?php echo isset($_GET['search']) ? $_GET['search'] : ''; ?>">
                    </div>

                    <div class="col-md-2">
                        <button class="btn btn-primary">
                            Search
                        </button>
                    </div>
                </form>

                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>S.No</th>
                            <th>Vehicle Number</th>
                            <th>Owner Name</th>
                            <th>Mobile</th>
                            <th>Vehicle Type</th>
                            <th>Floor</th>
                            <th>Slot</th>
                            <th>Entry Time</th>
                            <th>Exit Time</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php

                    $search = "";

                    if(isset($_GET['search'])){
                        $search = mysqli_real_escape_string($conn,$_GET['search']);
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

                    WHERE vehicle_entry.vehicle_number LIKE '%$search%'

                    ORDER BY vehicle_entry.id DESC
                    ";

                    $result = mysqli_query($conn,$query);

                    $i=1;

                    while($row=mysqli_fetch_assoc($result))
                    {
                    ?>

                        <tr>

                            <td><?php echo $i++; ?></td>

                            <td><?php echo $row['vehicle_number']; ?></td>

                            <td><?php echo $row['owner_name']; ?></td>

                            <td><?php echo $row['mobile']; ?></td>

                            <td><?php echo $row['vehicle_type']; ?></td>

                            <td><?php echo $row['floor_name']; ?></td>

                            <td><?php echo $row['slot_name']; ?></td>

                            <td><?php echo $row['entry_time']; ?></td>

                            <td>
                                <?php
                                if(empty($row['exit_time']))
                                {
                                    echo "Not Exit";
                                }
                                else
                                {
                                    echo $row['exit_time'];
                                }
                                ?>
                            </td>

                            <td>
                                <?php
                                if($row['status']=="IN")
                                {
                                    echo "<span class='badge bg-success'>IN</span>";
                                }
                                else
                                {
                                    echo "<span class='badge bg-danger'>OUT</span>";
                                }
                                ?>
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
include("../../includes/footer.php");
?>