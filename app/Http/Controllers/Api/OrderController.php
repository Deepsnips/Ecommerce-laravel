<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\OrderResource;
use App\Models\Order;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        $orders = Order::where('user_id', auth()->id())
            ->with(['user', 'orderItems.product'])
            ->latest()
            ->paginate(15);

        return OrderResource::collection($orders);
    }

    public function show(Order $order): JsonResource
    {
        if ($order->user_id !== auth()->id()) {
            abort(403, 'Unauthorized');
        }

        $order->load(['user', 'orderItems.product']);

        return new OrderResource($order);
    }
}
