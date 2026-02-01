<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Http\Requests\CheckoutRequest;
use App\Services\CartService;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    protected $cartService;
    protected $orderService;

    public function __construct(CartService $cartService, OrderService $orderService)
    {
        $this->cartService = $cartService;
        $this->orderService = $orderService;
    }

    public function show(): View
    {
        $cartItems = $this->cartService->getCartWithDetails();
        $total = $this->cartService->getCartTotal();

        if (empty($cartItems)) {
            return redirect()->route('customer.cart.index')
                ->with('error', 'Your cart is empty.');
        }

        return view('customer.checkout.show', compact('cartItems', 'total'));
    }

    public function store(CheckoutRequest $request): RedirectResponse
    {
        $cartItems = $this->cartService->getCartWithDetails();
        $total = $this->cartService->getCartTotal();

        if (empty($cartItems)) {
            return redirect()->route('customer.cart.index')
                ->with('error', 'Your cart is empty.');
        }

        try {
            $order = $this->orderService->createOrder(
                auth()->id(),
                $cartItems,
                $total
            );

            $this->cartService->clearCart();

            return redirect()->route('customer.orders.show', $order)
                ->with('success', 'Order placed successfully!');
        } catch (\Exception $e) {
            return redirect()->route('customer.checkout.show')
                ->with('error', $e->getMessage());
        }
    }
}
