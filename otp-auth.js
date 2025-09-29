import { auth } from "./firebase-config.js";
import { RecaptchaVerifier, signInWithPhoneNumber } from "https://www.gstatic.com/firebasejs/10.5.2/firebase-auth.js";

// ✅ Ensure Firebase is initialized before using RecaptchaVerifier
if (!window.recaptchaVerifier) {
    window.recaptchaVerifier = new RecaptchaVerifier(auth, 'recaptcha-container', {
        size: 'invisible',
        callback: function (response) {
            sendOTP();
        }
    });
}

// ✅ Function to send OTP
function sendOTP() {
    let phoneNumber = document.getElementById("phoneNumber").value;
    console.log("Phone Number Entered:", phoneNumber); // Debugging

    if (!phoneNumber.startsWith("+")) {
        document.getElementById("status").innerText = "Please enter phone number with country code (e.g., +91)";
        console.log("Invalid phone number format");
        return;
    }

    console.log("Initializing OTP sending...");

    signInWithPhoneNumber(auth, phoneNumber, window.recaptchaVerifier)
        .then(function (confirmationResult) {
            window.confirmationResult = confirmationResult;
            document.getElementById("otpSection").style.display = "block";
            document.getElementById("status").innerText = "OTP sent successfully!";
            console.log("OTP sent successfully!");
        }).catch(function (error) {
            document.getElementById("status").innerText = "Error sending OTP: " + error.message;
            console.log("Error:", error);
        });
}

// ✅ Function to verify OTP
function verifyOTP() {
    let otpCode = document.getElementById("otpCode").value;

    window.confirmationResult.confirm(otpCode)
        .then(function (result) {
            let user = result.user;
            document.getElementById("status").innerText = "OTP verified! Redirecting...";
            storeUserInDatabase(user);
        }).catch(function (error) {
            document.getElementById("status").innerText = "Invalid OTP. Please try again.";
        });
}

export { sendOTP, verifyOTP };
