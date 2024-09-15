<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chat with {{ $friend->name }}</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/css/toastr.min.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/laravel-echo@latest/dist/echo.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/pusher-js@latest/dist/pusher.min.js"></script>
    <script src="{{ asset('js/app.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>

    <style>
        .message-container {
            height: 300px;
            overflow-y: scroll;
            border: 1px solid #ccc;
            padding: 10px;
            background-color: #f9f9f9;
        }
        .message {
            margin: 5px 0;
            padding: 10px;
            border-radius: 10px;
            max-width: 80%;
            word-wrap: break-word;
        }
        .sent {
            background-color: #dcf8c6;
            align-self: flex-end;
            text-align: right;
        }
        .received {
            background-color: #ececec;
            align-self: flex-start;
            text-align: left;
        }
        .message-time {
            font-size: 0.75rem;
            color: #666;
            display: block;
        }
        .message-sender {
            font-weight: bold;
        }
        #message-form {
            margin-top: 10px;
            display: flex;
        }
        #message-input {
            flex: 1;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        #send-button {
            padding: 10px;
            margin-left: 5px;
            border: none;
            border-radius: 5px;
            background-color: #007bff;
            color: white;
        }
    </style>
</head>
<body>
    <h1>Chat with {{ $friend->name }}</h1>
    <div id="messages" class="message-container"></div>

    <form id="message-form">
        <input type="text" id="message-input" placeholder="Type a message" />
        <button type="submit" id="send-button">Send</button>
    </form>

    <script>
        const userId = {{ auth()->id() }};
        const friendId = {{ $friend->id }};
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        function loadMessages() {
            axios.get(`/messages/${friendId}`)
                .then(response => {
                    const messagesDiv = document.getElementById('messages');
                    messagesDiv.innerHTML = '';
                    response.data.forEach(message => {
                        appendMessage(message.sender.id, message.sender.name, message.text, message.created_at);
                    });
                })
                .catch(error => console.error('Error loading messages:', error));
        }

        loadMessages();

        document.getElementById('message-form').addEventListener('submit', function (event) {
            event.preventDefault();
            const message = document.getElementById('message-input').value;
            if (message.trim() === '') return; // Avoid sending empty messages

            axios.post(`/messages/${friendId}`, {
                message: message,
                _token: csrfToken
            })
            .then(() => {
                document.getElementById('message-input').value = '';
                loadMessages(); // Optionally reload messages to include the new one
            })
            .catch(error => console.error('Error sending message:', error));
        });

        window.Echo = new Echo({
            broadcaster: 'pusher',
            key: 'your-pusher-app-key',
            cluster: 'your-pusher-cluster',
            encrypted: true
        });

        window.Echo.private(`chat.${userId}.${friendId}`)
            .listen('MessageSent', (event) => {
                appendMessage(event.sender.id, event.sender.name, event.message, event.time);
                toastr.success('New message received'); // Notify the user
            });

        function appendMessage(senderId, senderName, message, time) {
            const messagesDiv = document.getElementById('messages');
            const messageClass = senderId === userId ? 'sent' : 'received';
            const messageAlignment = senderId === userId ? 'right' : 'left';

            const messageBubble = `
                <div class="message ${messageClass}" style="text-align: ${messageAlignment};">
                    <span class="message-sender">${senderName}</span>
                    <p>${message}</p>
                    <span class="message-time">${time}</span>
                </div>`;
            
            messagesDiv.innerHTML += messageBubble;
            messagesDiv.scrollTop = messagesDiv.scrollHeight;
        }
    </script>
</body>
</html>
