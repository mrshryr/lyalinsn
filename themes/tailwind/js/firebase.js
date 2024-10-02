import { initializeApp } from "firebase/app";
import { getDatabase, ref, set, push, onChildAdded, onValue } from "firebase/database";
import { getAnalytics } from "firebase/analytics";

// Your Firebase configuration object
const firebaseConfig = {
  apiKey: "AIzaSyCazZArB-3kIvJudpx2UrQzJyExdXt88zA",
  authDomain: "messages-f341a.firebaseapp.com",
  databaseURL: "https://messages-f341a-default-rtdb.asia-southeast1.firebasedatabase.app",
  projectId: "messages-f341a",
  storageBucket: "messages-f341a.appspot.com",
  messagingSenderId: "689488433101",
  appId: "1:689488433101:web:b9b8f4808cefe597df3e84",
  measurementId: "G-4XW3HQ5J06"
};


const app = initializeApp(firebaseConfig);
const database = getDatabase(app);
const analytics = getAnalytics(app);

export { database, ref, push, onChildAdded, set, onValue };
