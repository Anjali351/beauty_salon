document.addEventListener("DOMContentLoaded", function () {
    // Populate query parameters into the form
    function getQueryParams() {
        const params = new URLSearchParams(window.location.search);

        const serviceName = params.get('service') || "Service Not Selected";
        const price = parseFloat(params.get('price')) || 0;
        const discount = parseFloat(params.get('discount')) || 0;

        document.getElementById('service-name').value = serviceName;
        document.getElementById('price').value = price.toFixed(2);
        document.getElementById('discounted-price').value = discount.toFixed(2);

        // Calculate discount percentage
        if (price > 0 && discount > 0) {
            const discountPercent = Math.round(((price - discount) / price) * 100);
            document.getElementById('discount-percent').value = `${discountPercent}% off`;
        } else {
            document.getElementById('discount-percent').value = "No Discount";
        }

        // Disable past dates in the date input
        const dateInput = document.getElementById("appointment-date");
        const today = new Date().toISOString().split("T")[0];
        dateInput.setAttribute("min", today);

        // Restrict time input between 10:00 AM and 10:00 PM
        const timeInput = document.getElementById("appointment-time");
        timeInput.setAttribute("min", "10:00");
        timeInput.setAttribute("max", "22:00");
    }

    getQueryParams();

    // Razorpay Payment Integration
    document.getElementById('payment-button').onclick = function (e) {
        e.preventDefault();

        const discountedPrice = parseFloat(document.getElementById('discounted-price').value) || 0;

        if (discountedPrice <= 0) {
            alert("Invalid discounted price. Please try again.");
            return;
        }

        const options = {
            "key": "rzp_test_6YSRvlHy6dDn8k", // Replace with your Razorpay Sandbox Key ID
            "amount": discountedPrice * 100, // Amount in paise
            "currency": "INR",
            "name": "Your Beauty Salon",
            "description": "Service Booking Payment",
            "image": "https://example.com/logo.png", // Optional logo URL
            "handler": function (response) {
                alert("Payment successful! Payment ID: " + response.razorpay_payment_id);

                // Add the Razorpay payment ID to the form and submit it
                document.getElementById('razorpay_payment_id').value = response.razorpay_payment_id;
                document.getElementById('booking-form').submit();
            },
            "prefill": {
                "name": document.getElementById('client-name').value,
                "email": document.getElementById('email').value,
                "contact": "1234567890" // Optional: Add a phone input for contact
            },
            "theme": {
                "color": "#F37254"
            }
        };

        const rzp1 = new Razorpay(options);
        rzp1.open();
    };
});
