<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Payment</title>
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
</head>
<body>

<h2>Complete Payment</h2>

<button id="payBtn">Pay Now</button>

<script>
var options = {
    "key": "YOUR_RAZORPAY_KEY", // replace with your key
    "amount": "50000", // amount in paise (500 = ₹500)
    "currency": "INR",
    "name": "BlueBird Hotel",
    "description": "Room Booking Payment",
    "handler": function (response){
        window.location.href = "success.php?payment_id=" + response.razorpay_payment_id;
    }
};

var rzp = new Razorpay(options);

document.getElementById('payBtn').onclick = function(e){
    rzp.open();
    e.preventDefault();
}
</script>

</body>
</html>