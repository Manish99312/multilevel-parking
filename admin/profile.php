<?php
session_start();

if (!isset($_SESSION['id']) || $_SESSION['role'] != "admin") {
    header("Location: ../login.php");
    exit();
}

include("../db.php");
include("../includes/header.php");
include("../includes/sidebar.php");

$login_id = $_SESSION['id'];

$sql = mysqli_query($conn,"
SELECT staff.*, login.username
FROM staff
INNER JOIN login
ON staff.login_id = login.id
WHERE login.id = '$.id'
");

$row = mysqli_fetch_assoc($sql);

?>

<style>
    .container {
        margin-left: 260px;
        padding: 10px;
    }

    .card {
        width: 700px;
        background: #fff;
        padding: 25px;
        border-radius: 10px;
        box-shadow: 0 0 10px rgba(0, 0, 0, .2);
    }

    .form-group {
        margin-bottom: 15px;
    }

    label {
        font-weight: bold;
        display: block;
        margin-bottom: 5px;
    }

    input {
        width: 100%;
        padding: 10px;
    }

    img {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        border: 2px solid #ccc;
        margin-bottom: 15px;
    }

    button {
        background: #198754;
        color: #fff;
        border: none;
        padding: 12px 25px;
        border-radius: 5px;
        cursor: pointer;
    }
</style>

<div class="container">

    <div class="card">

        <h2>My Profile</h2>

        <form action="profile_update.php"
            method="POST"
            enctype="multipart/form-data">

            <input type="hidden"
                name="staff_id"
                value="<?php echo $row['staff_id']; ?>">

            <input type="hidden"
                name="login_id"
                value="<?php echo $row['login_id']; ?>">

            <input type="hidden"
                name="old_photo"
                value="<?php echo $row['photo']; ?>">

            <img src="../../upload/<?php echo $row['photo']; ?>">

            <div class="form-group">

                <label>Name</label>

                <input type="text"
                    name="staff_name"
                    value="<?php echo $row['staff_name']; ?>">

            </div>

            <div class="form-group">

                <label>Username</label>

                <input type="text"
                    name="username"
                    value="<?php echo $row['username']; ?>">

            </div>

            <div class="form-group">

                <label>Mobile</label>

                <input type="text"
                    name="mobile"
                    value="<?php echo $row['mobile']; ?>">

            </div>

            <div class="form-group">

                <label>Email</label>

                <input type="email"
                    name="email"
                    value="<?php echo $row['email']; ?>">

            </div>

            <div class="form-group">

                <label>New Photo</label>

                <input type="file"
                    name="photo">

            </div>

            <div class="form-group">

                <label>New Password</label>

                <input type="password"
                    name="password"
                    placeholder="Leave blank if no change">

            </div>

            <button type="submit" name="update">

                Update Profile

            </button>

        </form>

    </div>

</div>

<?php
include("../includes/footer.php");
?>