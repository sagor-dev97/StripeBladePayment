<?php

namespace App\Http\Controllers\Stripe;

use App\Models\Payment;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class StripeController extends Controller
{
    public function payment(Request $request)
    {
        $request->validate([
        'stripeToken' => 'required|string',
        'price' => 'required|numeric',
    ]);

    $products = [
        1000 => 'Product A',
        1500 => 'Product B',
        2000 => 'Product C',
    ];

    if (!array_key_exists($request->price, $products)) {
        return redirect()->back()->with('error', 'Invalid product selected.');
    }

    $stripe = new \Stripe\StripeClient(env('STRIPE_SECRET'));

    try {
        $charge = $stripe->charges->create([
            'amount' => $request->price,
            'currency' => 'usd',
            'source' => $request->stripeToken,
            'description' => 'Payment for ' . $products[$request->price],
        ]);

        // Store in database
        Payment::create([
            'product_name' => $products[$request->price],
            'amount' => $request->price,
            'currency' => 'usd',
            'stripe_charge_id' => $charge->id,
            'status' => $charge->status,
        ]);

        return redirect()->back()->with('success', 'Payment successful!');
    } catch (\Exception $e) {
        return redirect()->back()->with('error', 'Payment failed: ' . $e->getMessage());
    }

    }
}
