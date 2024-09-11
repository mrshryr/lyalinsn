<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chat with {{ $friend->name }}</title>
    <script src="https://js.pusher.com/7.0/pusher.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
</head>
<body>
    <h1>Chat with {{ $friend->name }}</h1>
    <div id="messages"></div>

    <form id="message-form">
        <input type="text" id="message-input" placeholder="Type a message" />
        <button type="submit">Send</button>
    </form>

    <script>
        const userId = {{ auth()->id() }};
        const friendId = {{ $friend->id }};
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        // Load existing messages
        function loadMessages() {
            axios.get(`/messages/${friendId}`)
                .then(response => {
                    const messagesDiv = document.getElementById('messages');
                    messagesDiv.innerHTML = '';
                    response.data.forEach(message => {
                        const sender = message.sender_id === userId ? 'You' : message.sender.name;
                        messagesDiv.innerHTML += `<p><strong>${sender}</strong>: ${message.text}</p>`;
                    });
                });
        }

        loadMessages();

        // Handle form submission
        document.getElementById('message-form').addEventListener('submit', function (event) {
            event.preventDefault();
            const message = document.getElementById('message-input').value;
            axios.post(`/messages/${friendId}`, {
                message: message,
                _token: csrfToken
            }).then(() => {
                document.getElementById('message-input').value = '';
                loadMessages(); // Reload the messages after sending a new one
            });
        });

        // Enable Pusher for real-time message listening
        Pusher.logToConsole = true;

        const pusher = new Pusher('{{ env('PUSHER_APP_KEY') }}', {
            cluster: '{{ env('PUSHER_APP_CLUSTER') }}',
            encrypted: true
        });

        const channel = pusher.subscribe(`private-chat.${friendId}`);
        channel.bind('App\\Events\\MessageSent', function(data) {
            loadMessages(); // Load messages when a new one is broadcasted
        });
    </script>
</body>
</html>
