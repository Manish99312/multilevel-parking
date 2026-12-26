<?php

session_start();

if (!isset($_SESSION['id']) || $_SESSION['role'] != "admin") {
    header("Location: ../../login.php");
    exit();
}

include("../../includes/header.php");
include("../../includes/sidebar.php");

?>

<style>

.card{
    border:none;
    border-radius:15px;
    box-shadow:0px 5px 15px rgba(0,0,0,.15);
}

.page-title{
    font-weight:bold;
    margin-bottom:20px;
}

</style>

<div class="content">

    <div class="container-fluid">

        <h3 class="page-title">
            <i class="fa-solid fa-building"></i>
            Add New Floor
        </h3>

        <div class="row justify-content-center">

            <div class="col-md-7">

                <div class="card">

                    <div class="card-header bg-primary text-white">

                        <h4>
                            <i class="fa-solid fa-building"></i>
                            Add Floor
                        </h4>

                    </div>

                    <div class="card-body">

                        <form action="insert_floor.php" method="POST">

                            <div class="mb-3">

                                <label class="form-label">
                                    Floor Name
                                </label>

                                <input
                                    type="text"
                                    name="floor_name"
                                    class="form-control"
                                    placeholder="Enter Floor Name"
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
                                    placeholder="Enter Total Slots"
                                    min="1"
                                    required>

                            </div>

                            <div class="mb-3">

                                <label class="form-label">
                                    Vehicle Type
                                </label>

                                <select
                                    name="vehicle_type"
                                    class="form-select"
                                    required>

                                    <option value="">Select Vehicle Type</option>

                                    <option value="Bike">Bike</option>

                                    <option value="Car">Car</option>

                                    <option value="Both">Both</option>

                                </select>

                            </div>

                            <div class="mb-3">

                                <label class="form-label">
                                    Floor Status
                                </label>

                                <select
                                    name="floor_status"
                                    class="form-select"
                                    required>

                                    <option value="Active">Active</option>

                                    <option value="Inactive">Inactive</option>

                                    <option value="Maintenance">Maintenance</option>

                                </select>

                            </div>

                            <button
                                type="submit"
                                name="save"
                                class="btn btn-success">

                                <i class="fa-solid fa-floppy-disk"></i>

                                Save Floor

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

</div>

<?php

include("../../includes/footer.php");

?>