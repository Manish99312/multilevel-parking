<?php
include("../staff_page/header.php");
include("../db.php");

// if (!isset($_SESSION['staff_id'])) {
//     header("Location: ../login.php");
//     exit();
// }
?>

<div class="container mt-4">

    <div class="card shadow">

        <div class="card-header bg-danger text-white">
            <h4 class="mb-0">
                <i class="fa-solid fa-right-from-bracket"></i>
                Vehicle Exit
            </h4>
        </div>

        <div class="card-body">

            <form action="search_exit_vehicle.php" method="POST">

                <div class="row">

                    <div class="col-md-8">

                        <label class="form-label">
                            Vehicle Number
                        </label>

                        <input
                            type="text"
                            name="vehicle_number"
                            class="form-control"
                            placeholder="Enter Vehicle Number"
                            style="text-transform:uppercase;"
                            required>

                    </div>

                    <div class="col-md-4 d-flex align-items-end">

                        <button
                            type="submit"
                            name="search"
                            class="btn btn-primary w-100">

                            <i class="fa-solid fa-magnifying-glass"></i>
                            Search Vehicle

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