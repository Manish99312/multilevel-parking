<?php require_once __DIR__ . '/../config.php'; ?>
<div class="sidebar">

    <h3>
        <i class="fa-solid fa-square-parking"></i>
        Parking System
    </h3>

    <a href="<?= BASE ?>/admin/dashboard.php"><i class="fa-solid fa-house"></i> Dashboard</a>

    <a href="<?= BASE ?>/admin/floor/floor_list.php"><i class="fa-solid fa-building"></i> Floor Management</a>

    <a href="<?= BASE ?>/admin/staff/staff_list.php">
        <i class="fa-solid fa-users"></i> Staff Management
    </a>
    <a href="<?= BASE ?>/admin/floor/vehicle_search.php"><i class="fa-solid fa-car"></i> Vehicle Search</a>

    <a href="<?= BASE ?>/admin/available_slots.php"><i class="fa-solid fa-square-parking"></i> Available Slots</a>

    <a href="<?= BASE ?>/admin/price/price_list.php"><i class="fa-solid fa-indian-rupee-sign"></i> Price Management</a>

    <a href="<?= BASE ?>/admin/reports.php"><i class="fa-solid fa-chart-column"></i> Reports</a>

    <a href="<?= BASE ?>/admin/floor/staff_performance.php"><i class="fa-solid fa-user-check"></i> Staff Performance</a>

    <a href="<?= BASE ?>/admin/floor/admin_parking_history.php">
        <i class="fa-solid fa-clock-rotate-left"></i> Parking History
    </a>
    <!-- <a href="#"><i class="fa-solid fa-money-bill"></i> Payment History</a>

    <a href="#"><i class="fa-solid fa-qrcode"></i> QR Logs</a> -->

    <!-- <a href="<?= BASE ?>/admin/profile.php"><i class="fa-solid fa-user"></i> Profile</a> -->

    <a href="<?= BASE ?>/logout.php"
        onclick="return confirm('Are you sure you want to logout?')">
        <i class="fa-solid fa-right-from-bracket"></i> Logout
    </a>

</div>