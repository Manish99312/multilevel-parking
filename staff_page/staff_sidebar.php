<?php require_once __DIR__ . '/../config.php'; ?>
<div class="sidebar">

    <div class="logo">
        <h3>Staff Panel</h3>
    </div>

    <ul>

        <li>
            <a href="<?= BASE ?>/staff_page/dashboard.php">
                <i class="fa-solid fa-house"></i>
                <span>Dashboard</span>
            </a>
        </li>

        <li>
            <a href="<?= BASE ?>/Vehicle/vehicle_entry.php">
                <i class="fa-solid fa-car-side"></i>
                <span>Vehicle Entry</span>
            </a>
        </li>

        <li>
            <a href="<?= BASE ?>/Vehicle/vehicle_exit.php">
                <i class="fa-solid fa-right-from-bracket"></i>
                <span>Exit Vehicle</span>
            </a>
        </li>

        <li>
            <a href="<?= BASE ?>/staff_page/search_vehicle.php">
                <i class="fa-solid fa-magnifying-glass"></i>
                <span>Search Vehicle</span>
            </a>
        </li>

        <li>
            <a href="<?= BASE ?>/Vehicle/available_slot.php">
                <i class="fa-solid fa-square-parking"></i>
                <span>Available Slot</span>
            </a>
        </li>

        <li>
            <a href="<?= BASE ?>/Vehicle/parking_history.php">
                <i class="fa-solid fa-clock-rotate-left"></i>
                <span>Parking History</span>
            </a>
        </li>

        <li>
            <a href="<?= BASE ?>/staff_page/my_profile.php">
                <i class="fa-solid fa-user"></i>
                <span>My Profile</span>
            </a>
        </li>

        <li>
            <a href="<?= BASE ?>/staff_page/change_password.php">
                <i class="fa-solid fa-key"></i>
                <span>Change Password</span>
            </a>
        </li>

        <li>
            <a href="../logout.php">
                <i class="fa-solid fa-right-from-bracket"></i>
                <span>Logout</span>
            </a>
        </li>

    </ul>

</div>