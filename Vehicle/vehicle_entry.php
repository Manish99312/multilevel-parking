<?php
include("../db.php");
include("../staff_page/header.php");
?>

<div class="container mt-4">

    <div class="card shadow">

        <div class="card-header bg-primary text-white">
            <h4>Vehicle Entry</h4>
        </div>

        <div class="card-body">

            <form action="vehicle_entry_insert.php" method="POST">

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label>Vehicle Number</label>
                        <input type="text" name="vehicle_number" class="form-control" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Owner Name</label>
                        <input type="text" name="owner_name" class="form-control" >
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Mobile</label>
                        <input type="text" name="mobile" maxlength="10" class="form-control" >
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Email</label>
                        <input type="email" name="email"  class="form-control" >
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Vehicle Type</label>

                        <select name="vehicle_type" class="form-control" id="vehicle_type" required>
                            <option value="">Select</option>
                            <option value="Car">Car</option>
                            <option value="Bike">Bike</option>
                        </select>

                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Floor</label>

                        <select name="floor_id" id="floor_id" class="form-control" required>
                            <option value="">Select Vehicle Type First</option>
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">

                        <label>Slot</label>

                        <select name="slot_id" id="slot_id" class="form-control" required>

                            <option value="">Select Slot</option>

                        </select>

                    </div>

                </div>

                <button class="btn btn-primary">
                    <i class="fa fa-save"></i>
                    Save Entry
                </button>

            </form>

        </div>

    </div>

</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script>
    $("#floor_id").change(function() {

        var floor_id = $(this).val();

        $.ajax({

            url: "get_slot.php",

            type: "POST",

            data: {
                floor_id: floor_id
            },

            success: function(data) {

                $("#slot_id").html(data);

            }

        });

    });
    $("#vehicle_type").change(function() {

        var vehicle_type = $(this).val();

        $.ajax({
            url: "get_floor.php",
            type: "POST",
            data: {
                vehicle_type: vehicle_type
            },
            success: function(data) {
                $("#floor_id").html(data);
            }
        });

    });
</script>

<?php
include("../staff_page/footer.php");
?>