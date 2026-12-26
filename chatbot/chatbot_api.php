<?php
header("Content-Type: application/json; charset=UTF-8");

// Agar db.php parent directory me hai toh "../db.php", same directory me hai toh "db.php"
if (file_exists("../db.php")) {
    require_once "../db.php";
} elseif (file_exists("db.php")) {
    require_once "db.php";
} else {
    http_response_code(500);
    echo json_encode(["success" => false, "message" => "db.php file not found."]);
    exit;
}

// 1. Only allow POST requests
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo json_encode(["success" => false, "message" => "Only POST requests are allowed."]);
    exit;
}

// 2. Read and parse incoming JSON payload
$input = json_decode(file_get_contents("php://input"), true);
$message = trim($input["message"] ?? "");

if ($message === "") {
    http_response_code(400);
    echo json_encode(["success" => false, "message" => "Message cannot be empty."]);
    exit;
}

$lowerMsg = strtolower($message);
$botReply = "";

// =======================================================
// Intent 1: Check Vehicle by Number (e.g. UP65AB1234)
// =======================================================
$cleanNumber = strtoupper(str_replace(' ', '', $message));
if (preg_match('/[A-Z]{2}[0-9]{1,2}[A-Z]{0,3}[0-9]{4}/i', $cleanNumber, $matches)) {
    $vehicleNo = $matches[0];

    $sql = "SELECT ve.vehicle_number, ve.entry_time, f.floor_name, s.slot_name 
            FROM vehicle_entry ve
            LEFT JOIN floor f ON ve.floor_id = f.floor_id
            LEFT JOIN slot s ON ve.slot_id = s.slot_id
            WHERE UPPER(REPLACE(ve.vehicle_number, ' ', '')) = ? AND ve.status = 'IN' 
            LIMIT 1";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $vehicleNo);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($row = $res->fetch_assoc()) {
        $entryTime = date("d M, h:i A", strtotime($row['entry_time']));
        $botReply = "Vehicle **" . htmlspecialchars($row['vehicle_number']) . "** is currently parked:<br>"
            . "• Floor: **" . htmlspecialchars($row['floor_name']) . "**<br>"
            . "• Slot: **" . htmlspecialchars($row['slot_name']) . "**<br>"
            . "• Entry Time: **" . $entryTime . "**";
    } else {
        $botReply = "Vehicle **$vehicleNo** is not currently parked in the parking area (Status is not active/IN).";
    }
    $stmt->close();
}

// =======================================================
// Intent 2: Total Available Slots / Slot Status
// =======================================================
elseif (strpos($lowerMsg, "available") !== false || strpos($lowerMsg, "free slot") !== false || strpos($lowerMsg, "total slot") !== false || strpos($lowerMsg, "khali") !== false) {
    $sql = "SELECT 
                COUNT(*) AS total_slots,
                SUM(CASE WHEN status = 'Available' THEN 1 ELSE 0 END) AS free_slots,
                SUM(CASE WHEN status = 'Occupied' THEN 1 ELSE 0 END) AS occupied_slots
            FROM slot";
    $result = $conn->query($sql);

    if ($result && $row = $result->fetch_assoc()) {
        $free = (int)$row['free_slots'];
        $occupied = (int)$row['occupied_slots'];
        $total = (int)$row['total_slots'];

        $botReply = "🅿️ **Parking Slot Status:**<br>"
            . "• Total Slots: **$total**<br>"
            . "• Available (Free): **$free**<br>"
            . "• Occupied (Parked): **$occupied**";
    } else {
        $botReply = "Slot details could not be retrieved at the moment.";
    }
}

// =======================================================
// Intent 3: Floor Details & Floor-wise Availability
// =======================================================
elseif (strpos($lowerMsg, "floor") !== false) {
    $sql = "SELECT f.floor_name, f.vehicle_type, f.floor_status,
                   COUNT(s.slot_id) AS total_slots,
                   SUM(CASE WHEN s.status = 'Available' THEN 1 ELSE 0 END) AS free_slots
            FROM floor f
            LEFT JOIN slot s ON f.floor_id = s.floor_id
            WHERE f.floor_status = 'Active'
            GROUP BY f.floor_id";

    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        $botReply = "🏢 **Floor-wise Availability:**<br>";
        while ($row = $result->fetch_assoc()) {
            $botReply .= "• **" . htmlspecialchars($row['floor_name']) . "** (" . $row['vehicle_type'] . "): "
                . (int)$row['free_slots'] . " free out of " . (int)$row['total_slots'] . " slots<br>";
        }
    } else {
        $botReply = "Currently no active floors found in the system.";
    }
}

// =======================================================
// Intent 4: Parking Charges / Price Inquiry
// =======================================================
elseif (strpos($lowerMsg, "price") !== false || strpos($lowerMsg, "charge") !== false || strpos($lowerMsg, "rate") !== false || strpos($lowerMsg, "cost") !== false) {
    $sql = "SELECT vehicle_type, charge_type, price FROM price WHERE status = 'Active'";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        $botReply = "💰 **Parking Rates:**<br>";
        while ($row = $result->fetch_assoc()) {
            $botReply .= "• " . htmlspecialchars($row['vehicle_type']) . " (" . htmlspecialchars($row['charge_type']) . "): ₹" . number_format($row['price'], 2) . "<br>";
        }
    } else {
        $botReply = "Parking charges are not updated in the system.";
    }
}

// =======================================================
// Intent 5: Greetings & Help
// =======================================================
elseif (strpos($lowerMsg, "hi") !== false || strpos($lowerMsg, "hello") !== false || strpos($lowerMsg, "hey") !== false) {
    $botReply = "Hello! 👋 I am your Parking Assistant. You can ask me:<br>"
        . "• *How many slots are available?*<br>"
        . "• *Floor status or floor availability*<br>"
        . "• *Parking rates / price*<br>"
        . "• *Enter vehicle number (e.g., UP65AB1234)*";
} else {
    $botReply = "I didn't understand that. Please try asking:<br>"
        . "• **'Available slots'**<br>"
        . "• **'Floor details'**<br>"
        . "• **'Parking rates'**<br>"
        . "• Or enter a **Vehicle Number** (e.g. DL01AB1234)";
}

$conn->close();

// 3. Output Response
echo json_encode([
    "success" => true,
    "message" => $botReply
]);
exit;
