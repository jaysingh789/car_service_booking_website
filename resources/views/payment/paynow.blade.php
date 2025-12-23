<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>PayNow Payment</title>
  <script src="https://js.stripe.com/v3/"></script>
  <script>
    async function payNow() {
        const amount = document.getElementById('amount').value;
        const res = await fetch("{{ route('paynow.create') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": "{{ csrf_token() }}"
            },
            body: JSON.stringify({ amount })
        });

        const data = await res.json();
        if (data.url) window.location.href = data.url;
    }
  </script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">
  <div class="bg-white p-8 rounded-2xl shadow-lg text-center">
    <h1 class="text-2xl font-bold mb-4">Pay via PayNow</h1>
    <input id="amount" type="number" placeholder="Enter Amount (SGD)"
           class="border rounded px-4 py-2 w-full mb-4 text-center" />
    <button onclick="payNow()"
            class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2 rounded-full">
      Pay with PayNow
    </button>
  </div>
</body>
</html>
