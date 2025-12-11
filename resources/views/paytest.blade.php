<!DOCTYPE html>
<html>
<head>
    <title>Razorpay Test Payment</title>
</head>
<body>
<button id="rzp-button">Pay Test ₹100</button>

<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
document.getElementById('rzp-button').onclick = async function () {
    const res = await fetch('/test/create-order', { method: "POST", headers: { "X-CSRF-TOKEN": "{{ csrf_token() }}" } });
    const data = await res.json();

    let options = {
        key: data.key,
        amount: 100 * 100,
        currency: "INR",
        name: "Test Order",
        order_id: data.order_id,
        handler: function (response) {
            alert("Payment Successful: " + response.razorpay_payment_id);
        }
    };

    let rzp = new Razorpay(options);
    rzp.open();
};
</script>
</body>
</html>
