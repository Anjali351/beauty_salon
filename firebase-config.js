import { initializeApp } from "https://www.gstatic.com/firebasejs/10.5.2/firebase-app.js";
import { getAuth } from "https://www.gstatic.com/firebasejs/10.5.2/firebase-auth.js";

// ✅ Firebase configuration
const firebaseConfig = {
    apiKey: "AIzaSyDaJdIku17GJ1o95afOQ7f5Pxg2OUQZ_RY",
    authDomain: "beautysalon-633cb.firebaseapp.com",
    projectId: "beautysalon-633cb",
    storageBucket: "beautysalon-633cb.appspot.com",
    messagingSenderId: "421149068961",
    appId: "1:421149068961:web:4244189d63bc2fe7302ae0",
    measurementId: "G-0FV632QYYE"
};

// ✅ Initialize Firebase
const app = initializeApp(firebaseConfig);
const auth = getAuth(app);

export { app, auth };
