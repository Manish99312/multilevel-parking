<?php
include("header.php");
include("../db.php");

$staff_id = $_SESSION['staff_id'];

/* Today's Entry */
$entry = mysqli_query($conn, "
SELECT COUNT(*) AS total
FROM vehicle_entry
WHERE DATE(entry_time)=CURDATE()
AND staff_id='$staff_id'
");
$entry = mysqli_fetch_assoc($entry);

/* Today's Exit */
$exit = mysqli_query($conn, "
SELECT COUNT(*) AS total
FROM vehicle_entry
WHERE DATE(exit_time)=CURDATE()
AND staff_id='$staff_id'
");
$exit = mysqli_fetch_assoc($exit);

/* Active Parking */
$active = mysqli_query($conn, "
SELECT COUNT(*) AS total
FROM vehicle_entry
WHERE status='IN'
");
$active = mysqli_fetch_assoc($active);

/* Available Slot */
$slot = mysqli_query($conn, "
SELECT COUNT(*) AS total
FROM slot
WHERE status='Available'
");
$slot = mysqli_fetch_assoc($slot);

/* Total Revenue (Logged In Staff) */
$revenue = mysqli_query($conn, "
SELECT IFNULL(SUM(amount),0) AS total
FROM vehicle_entry
WHERE exit_staff_id='$staff_id'
AND status='OUT'
");
$revenue = mysqli_fetch_assoc($revenue);
?>

<!-- ========================================== -->
<!-- Compact Chatbot Styles                     -->
<!-- ========================================== -->
<style>
    /* Floating Toggle Button */
    .chat-toggle-btn {
        position: fixed;
        bottom: 25px;
        right: 25px;
        background: #0d6efd;
        color: white;
        border: none;
        border-radius: 50%;
        width: 52px;
        height: 52px;
        font-size: 24px;
        cursor: pointer;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.25);
        z-index: 9999;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: transform 0.2s ease, background 0.2s;
    }

    .chat-toggle-btn:hover {
        background: #0b5ed7;
        transform: scale(1.05);
    }

    /* Floating Chat Container (Compact Size) */
    .chatbot-widget {
        position: fixed;
        bottom: 85px;
        right: 25px;
        width: 320px;
        height: 430px;
        background: #ffffff;
        border-radius: 12px;
        box-shadow: 0 6px 25px rgba(0, 0, 0, 0.2);
        overflow: hidden;
        display: flex;
        flex-direction: column;
        z-index: 9999;
        font-family: Arial, sans-serif;
    }

    .chatbot-widget.hidden {
        display: none !important;
    }

    /* Header */
    .chatbot-header {
        background: #0d6efd;
        color: white;
        padding: 10px 14px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .chatbot-header h6 {
        margin: 0;
        font-size: 14px;
        font-weight: bold;
    }

    .chatbot-header small {
        font-size: 11px;
        opacity: 0.85;
    }

    .chatbot-header .close-btn {
        background: transparent;
        border: none;
        color: white;
        font-size: 20px;
        line-height: 1;
        cursor: pointer;
        opacity: 0.9;
    }

    .chatbot-header .close-btn:hover {
        opacity: 1;
    }

    /* Message Body */
    .chatbot-body {
        flex: 1;
        padding: 12px;
        overflow-y: auto;
        background: #f8f9fa;
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .chat-msg {
        display: flex;
        width: 100%;
    }

    .bot-msg {
        justify-content: flex-start;
    }

    .user-msg {
        justify-content: flex-end;
    }

    .msg-bubble {
        max-width: 82%;
        padding: 8px 11px;
        border-radius: 10px;
        font-size: 12.5px;
        line-height: 1.4;
        word-break: break-word;
    }

    .bot-msg .msg-bubble {
        background: #e9ecef;
        color: #212529;
        border-bottom-left-radius: 2px;
    }

    .user-msg .msg-bubble {
        background: #0d6efd;
        color: white;
        border-bottom-right-radius: 2px;
    }

    /* Footer / Input */
    .chatbot-footer {
        padding: 8px 10px;
        background: #ffffff;
        border-top: 1px solid #dee2e6;
        display: flex;
        gap: 6px;
    }

    #chatInput {
        flex: 1;
        padding: 6px 10px;
        border: 1px solid #ced4da;
        border-radius: 6px;
        font-size: 12.5px;
        outline: none;
    }

    #chatInput:focus {
        border-color: #0d6efd;
    }

    #chatSendBtn {
        padding: 6px 12px;
        border: none;
        background: #0d6efd;
        color: white;
        border-radius: 6px;
        font-size: 12.5px;
        cursor: pointer;
    }

    #chatSendBtn:disabled {
        background: #6c757d;
        cursor: not-allowed;
    }
</style>

<div class="container-fluid">

    <h3 class="mb-4">
        Welcome, <?php echo htmlspecialchars($_SESSION['staff_name'] ?? 'Staff'); ?>
    </h3>

    <div class="row">

        <div class="col-md-3 mb-3">
            <div class="card shadow border-0 bg-primary text-white">
                <div class="card-body text-center">
                    <i class="fa-solid fa-car fa-2x mb-2"></i>
                    <h5>Today's Entry</h5>
                    <h2><?php echo $entry['total']; ?></h2>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card shadow border-0 bg-success text-white">
                <div class="card-body text-center">
                    <i class="fa-solid fa-right-from-bracket fa-2x mb-2"></i>
                    <h5>Today's Exit</h5>
                    <h2><?php echo $exit['total']; ?></h2>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card shadow border-0 bg-warning text-dark">
                <div class="card-body text-center">
                    <i class="fa-solid fa-square-parking fa-2x mb-2"></i>
                    <h5>Active Parking</h5>
                    <h2><?php echo $active['total']; ?></h2>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card shadow border-0 bg-danger text-white">
                <div class="card-body text-center">
                    <i class="fa-solid fa-layer-group fa-2x mb-2"></i>
                    <h5>Available Slot</h5>
                    <h2><?php echo $slot['total']; ?></h2>
                </div>
            </div>
        </div>

    </div>

    <div class="row mt-4">

        <div class="col-md-12">

            <h4 class="mb-3">Quick Actions</h4>

            <a href="../Vehicle/vehicle_entry.php" class="btn btn-primary me-2 mb-2">
                <i class="fa-solid fa-plus"></i> Vehicle Entry
            </a>

            <a href="../Vehicle/vehicle_exit.php" class="btn btn-success me-2 mb-2">
                <i class="fa-solid fa-right-from-bracket"></i> Exit Vehicle
            </a>

            <a href="../staff_page/search_vehicle.php" class="btn btn-warning me-2 mb-2">
                <i class="fa-solid fa-magnifying-glass"></i> Search Vehicle
            </a>

            <a href="../Vehicle/available_slot.php" class="btn btn-info text-white mb-2">
                <i class="fa-solid fa-square-parking"></i> Available Slot
            </a>

            <div class="row mt-3">
                <div class="col-md-3 mb-3">
                    <div class="card shadow border-0 bg-danger text-white">
                        <div class="card-body text-center">
                            <i class="fa-solid fa-indian-rupee-sign fa-2x mb-2"></i>
                            <h5>Total Revenue</h5>
                            <h2>₹ <?php echo $revenue['total']; ?></h2>
                        </div>
                    </div>
                </div>
            </div>

        </div>

    </div>

    <div class="card shadow mt-4 mb-5">

        <div class="card-header bg-dark text-white">
            Recent Vehicle Entries
        </div>

        <div class="card-body table-responsive">

            <table class="table table-bordered table-hover">

                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Vehicle No</th>
                        <th>Vehicle Type</th>
                        <th>Floor</th>
                        <th>Slot</th>
                        <th>Entry Time</th>
                        <th>Status</th>
                        <th>Payment</th>
                    </tr>
                </thead>

                <tbody>

                    <?php
                    $i = 1;
                    $recent = mysqli_query($conn, "
                        SELECT
                            vehicle_entry.*,
                            floor.floor_name,
                            slot.slot_name
                        FROM vehicle_entry
                        LEFT JOIN floor ON vehicle_entry.floor_id = floor.floor_id
                        LEFT JOIN slot ON vehicle_entry.slot_id = slot.slot_id
                        WHERE vehicle_entry.exit_staff_id='$staff_id'
                        OR vehicle_entry.entry_staff_id='$staff_id'
                        ORDER BY vehicle_entry.entry_time DESC
                        LIMIT 10
                    ");

                    while ($row = mysqli_fetch_assoc($recent)) {
                    ?>
                        <tr>
                            <td><?php echo $i++; ?></td>
                            <td><?php echo htmlspecialchars($row['vehicle_number']); ?></td>
                            <td><?php echo htmlspecialchars($row['vehicle_type']); ?></td>
                            <td><?php echo htmlspecialchars($row['floor_name'] ?? '-'); ?></td>
                            <td><?php echo htmlspecialchars($row['slot_name'] ?? '-'); ?></td>
                            <td><?php echo date("d M, h:i A", strtotime($row['entry_time'])); ?></td>
                            <td>
                                <?php
                                if ($row['status'] == "IN") {
                                    echo "<span class='badge bg-success'>IN</span>";
                                } elseif ($row['status'] == "OUT") {
                                    echo "<span class='badge bg-danger'>OUT</span>";
                                } else {
                                    echo "<span class='badge bg-secondary'>Unknown</span>";
                                }
                                ?>
                            </td>
                            <td>
                                <?php
                                if ($row['status'] == "OUT") {
                                    echo "₹ " . $row['amount'];
                                } else {
                                    echo "-";
                                }
                                ?>
                            </td>
                        </tr>
                    <?php
                    }
                    ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

<!-- ========================================== -->
<!-- Chatbot Floating UI                        -->
<!-- ========================================== -->
<button class="chat-toggle-btn" id="chatToggleBtn" title="Ask Assistant">🤖</button>

<div class="chatbot-widget hidden" id="chatbotWidget">
    <div class="chatbot-header">
        <div>
            <h6>🤖 Parking Assistant</h6>
            <small>Live Quick Lookup</small>
        </div>
        <button class="close-btn" id="chatCloseBtn">&times;</button>
    </div>

    <div class="chatbot-body" id="chatBody">
        <div class="chat-msg bot-msg">
            <div class="msg-bubble">
                Hello Staff! 👋<br>
                Ask about available slots, floors, rates, or enter a vehicle number.
            </div>
        </div>
    </div>

    <div class="chatbot-footer">
        <input type="text" id="chatInput" placeholder="Ask or enter vehicle no..." autocomplete="off">
        <button id="chatSendBtn">Send</button>
    </div>
</div>

<!-- ========================================== -->
<!-- Chatbot JavaScript                         -->
<!-- ========================================== -->
<script>
document.addEventListener("DOMContentLoaded", () => {
    const chatToggleBtn = document.getElementById("chatToggleBtn");
    const chatCloseBtn = document.getElementById("chatCloseBtn");
    const chatbotWidget = document.getElementById("chatbotWidget");
    const chatInput = document.getElementById("chatInput");
    const chatSendBtn = document.getElementById("chatSendBtn");
    const chatBody = document.getElementById("chatBody");

    // Toggle Chatbot Window
    chatToggleBtn.addEventListener("click", () => {
        chatbotWidget.classList.toggle("hidden");
        if (!chatbotWidget.classList.contains("hidden")) {
            chatInput.focus();
        }
    });

    chatCloseBtn.addEventListener("click", () => {
        chatbotWidget.classList.add("hidden");
    });

    function appendMessage(message, type) {
        const msgDiv = document.createElement("div");
        msgDiv.className = `chat-msg ${type === "user" ? "user-msg" : "bot-msg"}`;

        const bubble = document.createElement("div");
        bubble.className = "msg-bubble";
        bubble.innerHTML = message;

        msgDiv.appendChild(bubble);
        chatBody.appendChild(msgDiv);
        chatBody.scrollTop = chatBody.scrollHeight;
    }

    async function handleSendMessage() {
        const query = chatInput.value.trim();
        if (!query) return;

        appendMessage(query, "user");
        chatInput.value = "";

        chatSendBtn.disabled = true;
        chatSendBtn.innerText = "...";

        try {
            // Points to chatbot_api.php (relative to your current staff folder structure)
            const response = await fetch("../chatbot/chatbot_api.php", {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify({ message: query })
            });

            const data = await response.json();

            if (data.success) {
                appendMessage(data.message, "bot");
            } else {
                appendMessage("Error: " + data.message, "bot");
            }
        } catch (err) {
            console.error(err);
            appendMessage("Server se response nahi aa raha hai.", "bot");
        } finally {
            chatSendBtn.disabled = false;
            chatSendBtn.innerText = "Send";
            chatInput.focus();
        }
    }

    chatSendBtn.addEventListener("click", handleSendMessage);

    chatInput.addEventListener("keydown", (e) => {
        if (e.key === "Enter") {
            e.preventDefault();
            handleSendMessage();
        }
    });
});
</script>

<?php
include("footer.php");
?>