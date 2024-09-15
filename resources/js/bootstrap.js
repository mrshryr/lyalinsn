import 'bootstrap'; // Import Bootstrap for styling and components

import axios from 'axios'; // Import axios for making HTTP requests
import Echo from 'laravel-echo'; // Import Laravel Echo for real-time functionality
import Pusher from 'pusher-js'; // Import Pusher for WebSocket communication

// Configure axios
window.axios = axios;
window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

// Configure Echo and Pusher
window.Pusher = Pusher;
window.Echo = new Echo({
    broadcaster: 'pusher',
    key: 'your-pusher-key', // Replace with your Pusher app key
    cluster: 'your-pusher-cluster', // Replace with your Pusher cluster
    encrypted: true,
});

// Event listener for DOMContentLoaded to set up real-time chat
document.addEventListener('DOMContentLoaded', function () {
    // Join the chat channel
    window.Echo.channel('chat')
        .listen('MessageSent', (event) => {
            // Update the chat UI with the new message
            console.log(event.message);
            // You can append the message to your chat UI here
        });

    // Send a message
    document.getElementById('sendButton').addEventListener('click', () => {
        const message = document.getElementById('messageInput').value;
        axios.post('/send-message', { message })
            .then(response => {
                console.log('Message sent');
            })
            .catch(error => {
                console.error('Error sending message', error);
            });
    });
});
