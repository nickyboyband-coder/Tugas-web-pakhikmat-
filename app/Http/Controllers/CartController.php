<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Payment;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    private function getActiveCart()
    {
        return Cart::firstOrCreate(
            ['user_id' => Auth::id(), 'status' => 'active'],
            ['subtotal' => 0, 'total' => 0]
        );
    }

    private function recalcCart(Cart $cart): void
    {
        $subtotal = 0;
        $items = $cart->items()->get();
        foreach ($items as $it) {
            $subtotal += ($it->quantity * $it->price);
        }

        $cart->subtotal = $subtotal;
        $cart->total = $subtotal;
        $cart->save();
    }

    public function index()
    {
        $cart = $this->getActiveCart();
        $items = $cart->items()->with('product')->get();

        return view('cart.index', compact('cart', 'items'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|integer|exists:products,id',
            'quantity' => 'required|integer|min:1|max:99',
        ]);

        $cart = $this->getActiveCart();

        $product = Product::findOrFail($request->product_id);
        $quantity = (int) $request->quantity;

        $item = CartItem::where('cart_id', $cart->id)
            ->where('product_id', $product->id)
            ->first();

        if ($item) {
            $item->quantity += $quantity;
            $item->price = (int) $product->price;
            $item->save();
        } else {
            CartItem::create([
                'cart_id' => $cart->id,
                'product_id' => $product->id,
                'quantity' => $quantity,
                'price' => (int) $product->price,
            ]);
        }

        $this->recalcCart($cart);

        // setelah add item, langsung arahkan ke menu pembayaran
        return redirect('/cart/checkout')->with('success', 'Item ditambahkan. Lanjut ke pembayaran');

    }

    public function update(Request $request, CartItem $item)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1|max:99',
        ]);

        $cart = $this->getActiveCart();

        if ($item->cart_id !== $cart->id) {
            abort(403);
        }

        $item->quantity = (int) $request->quantity;
        $item->save();

        $this->recalcCart($cart);

        return redirect('/cart')->with('success', 'Cart diperbarui');
    }

    public function destroy(CartItem $item)
    {
        $cart = $this->getActiveCart();

        if ($item->cart_id !== $cart->id) {
            abort(403);
        }

        $item->delete();
        $this->recalcCart($cart);

        return redirect('/cart')->with('success', 'Item dihapus');
    }

    public function checkout()
    {
        $cart = $this->getActiveCart();
        $items = $cart->items()->get();

        if ($items->isEmpty()) {
            return redirect('/cart')->with('error', 'Cart masih kosong');
        }

        return view('payment.form', compact('cart'));
    }
}

