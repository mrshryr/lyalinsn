import { initializeApp } from "firebase/app";
import { getAnalytics } from "firebase/analytics";
import { getDatabase, ref, set, onValue } from "firebase/database";


// Your Firebase configuration object
const firebaseConfig = {
  apiKey: "AIzaSyArHBRSWsGBW2eDBBIok6ZUbqCVjK9SAQk",
  authDomain: "chat-messages-3a43e.firebaseapp.com",
  databaseURL: "https://chat-messages-3a43e-default-rtdb.firebaseio.com",
  projectId: "chat-messages-3a43e",
  storageBucket: "chat-messages-3a43e.appspot.com",
  messagingSenderId: "792163504568",
  appId: "1:792163504568:web:52cce839644eba46ed7f4d",
  measurementId: "G-B6987LS86L",
};



// Initialize Firebase
const app = initializeApp(firebaseConfig);
const database = getDatabase(app);

// Function to add a new chat message to Firebase
function addMessage(userId, messageText) {
  const messageId = Date.now();
  return set(ref(database, `messages/${messageId}`), {
    userId,
    messageText,
    timestamp: messageId,
  });
}

// Function to listen for new messages in Firebase
function listenForMessages(callback) {
  const messagesRef = ref(database, "messages/");
  onValue(messagesRef, (snapshot) => {
    const messages = snapshot.val();
    if (messages) {
      callback(messages);
    }
  });
}

export { addMessage, listenForMessages };
