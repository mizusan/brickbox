<!DOCTYPE html>
<html>
<head>
    <title>Subscribe Payment</title>
</head>
<body>
<h2>Subscribe for {{ $company->name }}</h2>

<label for="planSelect">Choose a Plan:</label>
<select id="planSelect">
    @foreach ($plans as $plan)
        <option value="{{ $plan->id }}" data-price="{{ $plan->price }}">
            {{ $plan->name }} - ₹{{ $plan->price }}
        </option>
    @endforeach
</select>

<br><br>
<button id="rzp-button">Pay Subscription</button>

<script src="https://checkout.razorpay.com/v1/checkout.js"></script>

<script>
document.getElementById('rzp-button').onclick = async function () {

    const selectedPlan = document.getElementById('planSelect').value;

    const res = await fetch('/company/create-order', {
        method: "POST",
        headers: {
            "X-CSRF-TOKEN": "{{ csrf_token() }}",
            "Content-Type": "application/json"
        },
        body: JSON.stringify({
            company_id: "{{ $company->id }}",
            plan_id: selectedPlan
        })
    });

    const data = await res.json();

    let options = {
        key: data.key,
        amount: data.amount,   // amount comes correctly from backend
        currency: "INR",
        name: "{{ $company->name }}",
        order_id: data.order_id,
        handler: function (response) {
            alert("Payment Successful: " + response.razorpay_payment_id);
            window.location.href = "/admin/companies";
        }
    };

    let rzp = new Razorpay(options);
    rzp.open();
};
</script>

</body>
</html>
