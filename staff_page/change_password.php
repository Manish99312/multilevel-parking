<?php
include("../db.php");
include("../staff_page/header.php");


if (!isset($_SESSION['staff_id'])) {
    header("Location:../login.php");
    exit();
}


$login_id = $_SESSION['id'];

if (isset($_POST['change'])) {


    $old_password = $_POST['old_password'];
    $new_password = mysqli_real_escape_string($conn, $_POST['new_password']);
    $confirm_password = $_POST['confirm_password'];


    // check old password

    $check = mysqli_query($conn, "
SELECT * FROM login 
WHERE id='$login_id'
");


    $row = mysqli_fetch_assoc($check);


    if ($row['password'] != $old_password) {

        echo "
        <script>
        alert('Old password is incorrect');
        </script>
        ";
    } else if ($new_password != $confirm_password) {

        echo "
        <script>
        alert('New password and confirm password not match');
        </script>
        ";
    } else {


        $update = mysqli_query($conn, "
        UPDATE login 
        SET password='$new_password'
        WHERE id='$login_id'
        ");


        if ($update) {

            echo "
            <script>
            alert('Password Changed Successfully');
            window.location='dashboard.php';
            </script>
            ";
        }
    }
}

?>


<div class="container mt-4">


    <div class="card shadow">

        <div class="card-header bg-primary text-white">

            <h4>
                <i class="fa-solid fa-key"></i>
                Change Password
            </h4>

        </div>


        <div class="card-body">


            <form method="POST">


                <div class="mb-3">

                    <label>
                        Old Password
                    </label>

                    <input type="password"
                        name="old_password"
                        class="form-control"
                        required>

                </div>



                <div class="mb-3">

                    <label>
                        New Password
                    </label>

                    <input type="password"
                        name="new_password"
                        class="form-control"
                        required>

                </div>



                <div class="mb-3">

                    <label>
                        Confirm Password
                    </label>

                    <input type="password"
                        name="confirm_password"
                        class="form-control"
                        required>

                </div>



                <button type="submit"
                    name="change"
                    class="btn btn-success">

                    Change Password

                </button>


            </form>


        </div>

    </div>


</div>


<?php
include("../staff_page/footer.php");
?>