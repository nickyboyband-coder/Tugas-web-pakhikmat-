<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::where('user_id', Auth::id())
            ->with('cart')
            ->latest()
            ->get();

        return view('payment.index', compact('payments'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'payment_method' => 'required|string|max:50',
        ]);

        $cart = Cart::where('user_id', Auth::id())
            ->where('status', 'active')
            ->firstOrFail();

        $cart->load('items');

        if ($cart->items->isEmpty()) {
            return redirect('/cart')->with('error', 'Cart masih kosong');
        }

        $amount = (int) ($cart->total ?? 0);

        Payment::create([
            'user_id' => Auth::id(),
            'cart_id' => $cart->id,
            'amount' => $amount,
            'status' => 'paid', // simulasi
            'payment_method' => $request->payment_method,
        ]);

        $cart->status = 'checked_out';
        $cart->save();

        return redirect('/payments')->with('success', 'Pembayaran berhasil (simulasi)');
    }
}

