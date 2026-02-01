<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    protected $orderService;

    public function __construct(OrderService $orderService)
    {
        $this->orderService = $orderService;
    }

    public function index(): View
    {
        $orders = Order::with('user', 'orderItems.product')
            ->latest()
            ->paginate(15);

        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order): View
    {
        $order->load('user', 'orderItems.product');
        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $request->validate([
            'status' => 'required|in:pending,confirmed,shipped,delivered',
        ]);

        try {
            $this->orderService->updateOrderStatus($order, $request->status);
            return redirect()->route('admin.orders.show', $order)
                ->with('success', 'Order status updated successfully.');
        } catch (\Exception $e) {
            return redirect()->route('admin.orders.show', $order)
                ->with('error', $e->getMessage());
        }
    }
}
