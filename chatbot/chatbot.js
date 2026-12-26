const messageInput = document.getElementById("messageInput");
const sendBtn = document.getElementById("sendBtn");
const chatBody = document.getElementById("chatBody");

// Add Message to DOM
function addMessage(message, type) {
    const messageDiv = document.createElement("div");
    messageDiv.classList.add("message");

    if (type === "user") {
        messageDiv.classList.add("user-message");
    } else {
        messageDiv.classList.add("bot-message");
    }

    const textDiv = document.createElement("div");
    textDiv.classList.add("message-text");
    textDiv.textContent = message;

    messageDiv.appendChild(textDiv);
    chatBody.appendChild(messageDiv);

    chatBody.scrollTop = chatBody.scrollHeight;
}

// Send Message
async function sendMessage() {
    const message = messageInput.value.trim();

    if (message === "") {
        return;
    }

    // Display user message
    addMessage(message, "user");
    messageInput.value = "";

    // Disable input controls during API request
    sendBtn.disabled = true;
    sendBtn.textContent = "Sending...";

    try {
        const response = await fetch("chatbot_api.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify({ message: message })
        });

        if (!response.ok) {
            throw new Error(`HTTP Error: ${response.status}`);
        }

        const data = await response.json();

        if (data.success) {
            addMessage(data.message, "bot");
        } else {
            addMessage("Error: " + data.message, "bot");
        }
    } catch (error) {
        console.error("Chatbot Error:", error);
        addMessage("Server se response nahi aa raha hai.", "bot");
    } finally {
        sendBtn.disabled = false;
        sendBtn.textContent = "Send";
        messageInput.focus();
    }
}

// Event Listeners
sendBtn.addEventListener("click", sendMessage);

messageInput.addEventListener("keydown", function (event) {
    if (event.key === "Enter") {
        event.preventDefault();
        sendMessage();
    }
});