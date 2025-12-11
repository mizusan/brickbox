window.payNow = function (planId) {
    console.log("Clicked");

    fetch("/company/create-order", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": document.querySelector("meta[name='csrf-token']").content,
        },
        body: JSON.stringify({
            company_id: window.companyId,
            plan_id: planId
        }),
    })
        .then(res => res.json())
        .then(data => {
            const rzp = new Razorpay({
                key: data.key,
                amount: data.amount,
                currency: "INR",
                name: window.companyName,
                order_id: data.order_id,
                handler: () => window.location.href = window.redirectUrl,
            });
            rzp.open();
        });
};
