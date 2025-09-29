document.addEventListener("DOMContentLoaded", function () {
    document.getElementById("payNow").addEventListener("click", function () {
        let product_id = document.getElementById("product_id").value;
        let amount = document.getElementById("product_price").value * 100;
        let user_name = document.getElementById("user_name").value;
        let email = document.getElementById("email").value;
        let address = document.getElementById("address").value;
        let quantity = document.getElementById("quantity").value;

        if (!user_name || !email || !address) {
            alert("Please fill in all required fields.");
            return;
        }

        fetch("create_order.php", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({
                product_id: product_id,
                amount: amount,
                quantity: quantity
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.error) {
                alert("Error: " + data.error);
                return;
            }

            let options = {
                "key": "rzp_test_6YSRvlHy6dDn8k",
                "amount": data.amount,
                "currency": "INR",
                "name": "Beauty Salon",
                "description": "Product Payment",
                "order_id": data.id,
                "handler": function (response) {
                    alert("Payment successful! Transaction ID: " + response.razorpay_payment_id);
                    window.location.href = "order_success.php";
                },
                "prefill": {
                    "name": user_name,
                    "email": email
                },
                "theme": { "color": "#3399cc" }
            };
            let rzp = new Razorpay(options);
            rzp.open();
        })
        .catch(error => console.error("Error:", error));
    });

    document.getElementById("codNow").addEventListener("click", function () {
        let formData = new FormData(document.getElementById("checkoutForm"));
        formData.append("payment_type", "cod");

        fetch("order_payment.php", {
            method: "POST",
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            alert(data.message);
            if (data.status === "success") {
                window.location.href = "order_success.php";
            }
        })
        .catch(error => console.error("Error:", error));
    });
});
