<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Product Selection</title>
    <script src="https://js.stripe.com/v3/"></script>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 40px;
            background-color: #f5f5f5;
        }

        h1 {
            text-align: center;
            margin-bottom: 30px;
        }

        form {
            max-width: 900px;
            margin: 0 auto;
        }

        .product-list {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
            justify-content: center;
            margin-bottom: 30px;
        }

        .product-card {
            border: 1px solid #ccc;
            border-radius: 8px;
            padding: 15px;
            width: 200px;
            text-align: center;
            background-color: white;
            cursor: pointer;
            transition: border 0.3s ease;
        }

        .product-card:hover {
            border-color: #007bff;
        }

        .product-card input[type="radio"] {
            margin-bottom: 10px;
        }

        #card-element {
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 5px;
            background-color: white;
            margin-bottom: 20px;
        }

        .submit-btn {
            margin-top: 20px;
            display: block;
            padding: 12px 24px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
        }

        .submit-btn:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>

    <h1>Select a Product</h1>
    {{-- Alert messages --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-error">{{ session('error') }}</div>
    @endif

    <form method="POST" action="{{ route('stripe.payment') }}" id="payment-form">
        @csrf
        <input type="hidden" name="stripeToken" id="stripeToken" value="">

        {{-- Product Selection (moved inside form) --}}
        <div class="product-list">
            @php
                $products = [
                    ['id' => 1, 'name' => 'Product A', 'price' => 1000],
                    ['id' => 2, 'name' => 'Product B', 'price' => 1500],
                    ['id' => 3, 'name' => 'Product C', 'price' => 2000],
                ];
            @endphp

            @foreach ($products as $product)
                <label class="product-card">
                    <input
                        type="radio"
                        name="price"
                        value="{{ $product['price'] }}"
                        required
                    >
                    <h3>{{ $product['name'] }}</h3>
                    <p><strong>${{ number_format($product['price'] / 100, 2) }}</strong></p>
                </label>
            @endforeach
        </div>

        {{-- Stripe Card Input --}}
        <label for="card-element">Card Details</label>
        <div id="card-element"></div>

        <button type="button" class="submit-btn" onclick="createToken()">Continue to Payment</button>
    </form>

   <script src="https://js.stripe.com/clover/stripe.js"></script>

<script>
    var stripe = Stripe('{{ env('STRIPE_KEY') }}');
  var elements = stripe.elements();
  var cardElement = elements.create('card');
    cardElement.mount('#card-element');
    function createToken() {
        stripe.createToken(cardElement).then(function(result) {
  console.log(result);
  if (result.token) {
    document.getElementById('stripeToken').value = result.token.id;
    document.getElementById('payment-form').submit();
    
  }
});
    }
</script>
</body>
</html>
