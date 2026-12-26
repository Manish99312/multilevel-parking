<?php

session_start();
include("../../db.php");

if (!isset($_SESSION['id']) || $_SESSION['role'] != "admin") {
    header("Location: ../../login.php");
    exit();
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $sql = "SELECT * FROM floor WHERE floor_id='$id'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);
    } else {
        header("Location: floor_list.php");
        exit();
    }
} else {
    header("Location: floor_list.php");
    exit();
}

include("../../includes/header.php");
include("../../includes/sidebar.php");

?>

?>



    <style>
        body {

            background: #f4f6f9;

        }

        .card {

            border: none;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, .15);

        }
    </style>

</head>

<body>

    <div class="container mt-5">

        <div class="row justify-content-center">

            <div class="col-md-7">

                <div class="card">

                    <div class="card-header bg-warning">

                        <h4>

                            <i class="fa-solid fa-pen-to-square"></i>

                            Edit Floor

                        </h4>

                    </div>

                    <div class="card-body">

                        <form action="update_floor.php" method="POST">

                            <input
                                type="hidden"
                                name="floor_id"
                                value="<?= $row['floor_id']; ?>">

                            <div class="mb-3">

                                <label class="form-label">

                                    Floor Name

                                </label>

                                <input
                                    type="text"
                                    name="floor_name"
                                    class="form-control"
                                    value="<?= $row['floor_name']; ?>"
                                    required>

                            </div>

                            <div class="mb-3">

                                <label class="form-label">

                                    Total Slots

                                </label>

                                <input
                                    type="number"
                                    name="total_slots"
                                    class="form-control"
                                    value="<?= $row['total_slots']; ?>"
                                    required>

                            </div>

                            <div class="mb-3">

                                <label class="form-label">

                                    Vehicle Type

                                </label>

                                <select
                                    name="vehicle_type"
                                    class="form-select">

                                    <option
                                        value="Bike"
                                        <?= ($row['vehicle_type'] == "Bike") ? "selected" : ""; ?>>

                                        Bike

                                    </option>

                                    <option
                                        value="Car"
                                        <?= ($row['vehicle_type'] == "Car") ? "selected" : ""; ?>>

                                        Car

                                    </option>

                                    <option
                                        value="Both"
                                        <?= ($row['vehicle_type'] == "Both") ? "selected" : ""; ?>>

                                        Both

                                    </option>

                                </select>

                            </div>

                            <div class="mb-3">

                                <label class="form-label">

                                    Floor Status

                                </label>

                                <select
                                    name="floor_status"
                                    class="form-select">

                                    <option
                                        value="Active"
                                        <?= ($row['floor_status'] == "Active") ? "selected" : ""; ?>>

                                        Active

                                    </option>

                                    <option
                                        value="Inactive"
                                        <?= ($row['floor_status'] == "Inactive") ? "selected" : ""; ?>>

                                        Inactive

                                    </option>

                                    <option
                                        value="Maintenance"
                                        <?= ($row['floor_status'] == "Maintenance") ? "selected" : ""; ?>>

                                        Maintenance

                                    </option>

                                </select>

                            </div>

                            <button
                                type="submit"
                                name="update"
                                class="btn btn-success">

                                <i class="fa-solid fa-floppy-disk"></i>

                                Update Floor

                            </button>

                            <a
                                href="floor_list.php"
                                class="btn btn-secondary">

                                <i class="fa-solid fa-arrow-left"></i>

                                Back

                            </a>

                        </form>

                    </div>

                </div>

            </div>

        </div>

    </div>
<?php

include("../../includes/footer.php");

?>