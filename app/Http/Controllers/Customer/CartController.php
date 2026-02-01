<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Services\CartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    protected $cartService;

    public function __construct(CartService $cartService)
    {
        $this->cartService = $cartService;
    }

    public function index(): View
    {
        $cartItems = $this->cartService->getCartWithDetails();
        $total = $this->cartService->getCartTotal();
        
        return view('customer.cart.index', compact('cartItems', 'total'));
    }

    public function add(Request $request): RedirectResponse
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'nullable|integer|min:1',
        ]);

        try {
            $this->cartService->addToCart(
                $request->product_id,
                $request->quantity ?? 1
            );

            return redirect()->back()->with('success', 'Product added to cart successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function update(Request $request, int $productId): RedirectResponse
    {
        $request->validate([
            'quantity' => 'required|integer|min:0',
        ]);

        try {
            $this->cartService->updateCart($productId, $request->quantity);
            return redirect()->route('customer.cart.index')->with('success', 'Cart updated successfully.');
        } catch (\Exception $e) {
            return redirect()->route('customer.cart.index')->with('error', $e->getMessage());
        }
    }

    public function remove(int $productId): RedirectResponse
    {
        $this->cartService->removeFromCart($productId);
        return redirect()->route('customer.cart.index')->with('success', 'Product removed from cart.');
    }
}
