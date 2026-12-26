<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Parking AI Assistant</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f4f6f8;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .chatbot {
            width: 400px;
            height: 600px;
            background: #ffffff;
            border-radius: 15px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.15);
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

        .chat-header {
            background: #0d6efd;
            color: white;
            padding: 18px;
        }

        .chat-header h2 {
            font-size: 20px;
        }

        .chat-header p {
            font-size: 13px;
            margin-top: 5px;
            opacity: 0.9;
        }

        .chat-body {
            flex: 1;
            padding: 15px;
            overflow-y: auto;
            background: #f8f9fa;
        }

        .message {
            margin-bottom: 12px;
            display: flex;
        }

        .bot-message {
            justify-content: flex-start;
        }

        .user-message {
            justify-content: flex-end;
        }

        .message-text {
            max-width: 75%;
            padding: 10px 14px;
            border-radius: 12px;
            font-size: 14px;
            line-height: 1.4;
        }

        .bot-message .message-text {
            background: #e9ecef;
            color: #212529;
            border-bottom-left-radius: 3px;
        }

        .user-message .message-text {
            background: #0d6efd;
            color: white;
            border-bottom-right-radius: 3px;
        }

        .chat-footer {
            padding: 12px;
            background: white;
            border-top: 1px solid #ddd;
            display: flex;
            gap: 8px;
        }

        #messageInput {
            flex: 1;
            padding: 11px;
            border: 1px solid #ccc;
            border-radius: 8px;
            outline: none;
        }

        #messageInput:focus {
            border-color: #0d6efd;
        }

        #sendBtn {
            padding: 10px 18px;
            border: none;
            background: #0d6efd;
            color: white;
            border-radius: 8px;
            cursor: pointer;
        }

        #sendBtn:hover {
            background: #0b5ed7;
        }
        
        #sendBtn:disabled {
            background: #6c757d;
            cursor: not-allowed;
        }
    </style>
</head>
<body>

<div class="chatbot">
    <div class="chat-header">
        <h2>🤖 Parking AI Assistant</h2>
        <p>Ask anything about the parking system</p>
    </div>

    <div class="chat-body" id="chatBody">
        <div class="message bot-message">
            <div class="message-text">
                Hello! 👋<br>
                I am your Parking Assistant.<br><br>
                You can ask me things like:<br>
                • How many slots are available?<br>
                • Is vehicle UP65AB1234 parked?<br>
                • Which floor has free slots?
            </div>
        </div>
    </div>

    <div class="chat-footer">
        <input
            type="text"
            id="messageInput"
            placeholder="Type your message..."
            autocomplete="off"
        >
        <button id="sendBtn">Send</button>
    </div>
</div>

<script src="chatbot.js"></script>
</body>
</html>