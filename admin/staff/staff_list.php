<?php
session_start();
include("../../db.php");


if (!isset($_SESSION['id']) || $_SESSION['role'] != "admin") {
    header("Location: ../../login.php");
    exit();
}

$sql = mysqli_query($conn, "
SELECT staff.*, login.username, login.role, login.status
FROM staff
INNER JOIN login
ON staff.login_id = login.id
");
?>

<!DOCTYPE html>
<html>

<head>

    <meta charset="utf-8">
    <title>Staff List</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        .content {
            margin-left: 260px;
            padding: 30px;
        }

        .card {
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, .2);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        table th,
        table td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: center;
        }

        table th {
            background: #0d6efd;
            color: white;
        }

        img {
            width: 60px;
            height: 60px;
            border-radius: 50%;
        }

        .btn-add {
            background: green;
            color: white;
            padding: 10px 15px;
            text-decoration: none;
            border-radius: 5px;
        }

        .btn-edit {
            background: orange;
            color: white;
            padding: 6px 10px;
            text-decoration: none;
            border-radius: 4px;
        }

        .btn-delete {
            background: red;
            color: white;
            padding: 6px 10px;
            text-decoration: none;
            border-radius: 4px;
        }
    </style>

</head>

<body>

    <?php
    include("../../includes/header.php");

    include("../../includes/sidebar.php");
    ?>

    <div class="content">

        <div class="card">

            <h2>
                <i class="fa-solid fa-users"></i>
                Staff Management
            </h2>

            <br>

            <a href="./staff_add.php" class="btn-add">
                <i class="fa-solid fa-plus"></i>
                Add Staff
            </a>

            <table>

                <tr>

                    <th>S.No</th>
                    <th>Photo</th>
                    <th>Name</th>
                    <th>Username</th>
                    <th>Mobile</th>
                    <th>Email</th>
                    <th>Salary</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Action</th>

                </tr>

                <?php

                $i = 1;

                while ($row = mysqli_fetch_assoc($sql)) {

                ?>

                    <tr>

                        <td><?php echo $i++; ?></td>

                        <td>

                            <img src="../../upload/<?php echo $row['photo']; ?>"
                                class="img-fluid rounded-circle"
                                width="180"
                                height="180">
                        </td>

                        <td><?php echo $row['staff_name']; ?></td>

                        <td><?php echo $row['username']; ?></td>

                        <td><?php echo $row['mobile']; ?></td>

                        <td><?php echo $row['email']; ?></td>

                        <td>₹ <?php echo $row['salary']; ?></td>

                        <td><?php echo $row['role']; ?></td>

                        <td><?php echo $row['status']; ?></td>

                        <td>

                            <a class="btn-edit"
                                href="staff_edit.php?id=<?php echo $row['staff_id']; ?>">
                                <i class="fa-solid fa-pen"></i>
                            </a>

                            <!-- <a class="btn-delete"
                                href="staff_delete.php?id=<?php echo $row['staff_id']; ?>"
                                onclick="return confirm('Delete this staff?')">
                                <i class="fa-solid fa-trash"></i>
                            </a> -->

                        </td>

                    </tr>

                <?php
                }
                ?>

            </table>

        </div>

    </div>

</body>

</html>