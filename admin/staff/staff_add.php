<?php
include("../../db.php");
session_start();

// Admin login check
if (!isset($_SESSION['id']) || $_SESSION['role'] != "admin") {
    header("Location: ../../login.php");
    exit();
}


include("../../includes/header.php");

include("../../includes/sidebar.php");
?>

<style>
    .content {
        margin-left: 260px;
        padding: 30px;
    }

    .card {
        width: 700px;
        background: #fff;
        padding: 25px;
        border-radius: 10px;
        box-shadow: 0px 0px 10px rgba(0, 0, 0, .2);
    }

    .card h2 {
        margin-bottom: 20px;
        color: #0d6efd;
    }

    .form-group {
        margin-bottom: 15px;
    }

    label {
        display: block;
        font-weight: bold;
        margin-bottom: 5px;
    }

    input,
    textarea,
    select {
        width: 100%;
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 5px;
        font-size: 15px;
    }

    button {
        background: #198754;
        color: white;
        border: none;
        padding: 12px 30px;
        border-radius: 5px;
        cursor: pointer;
        font-size: 16px;
    }

    button:hover {
        background: #157347;
    }
</style>

</head>

<div class="content">

    <div class="card">

        <h2><i class="fa-solid fa-user-plus"></i> Add Staff</h2>

<form action="staff_insert.php" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label>Staff Name</label>
                <input type="text" name="staff_name" required>
            </div>

            <div class="form-group">
                <label>Mobile Number</label>
                <input type="text" name="mobile" maxlength="10" required>
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email">
            </div>

            <div class="form-group">
                <label>Address</label>
                <textarea name="address"></textarea>
            </div>

            <div class="form-group">
                <label>Salary</label>
                <input type="number" name="salary">
            </div>

            <div class="form-group">
                <label>Joining Date</label>
                <input type="date" name="joining_date">
            </div>

            <div class="form-group">
                <label>Photo</label>
                <input type="file" name="photo">
            </div>

            <hr>

            <h3>Login Details</h3>

            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" required>
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>

            <div class="form-group">
                <label>Role</label>

                <select name="role">

                    <option value="Staff">Staff</option>

                    <option value="Admin">Admin</option>

                </select>

            </div>

            <div class="form-group">

                <label>Status</label>

                <select name="status">

                    <option value="Active">Active</option>

                    <option value="Inactive">Inactive</option>

                </select>

            </div>

            <button type="submit" name="submit">
                <i class="fa-solid fa-floppy-disk"></i>
                Save Staff
            </button>

        </form>

    </div>

</div>

<?php

include("../../includes/footer.php");

?>