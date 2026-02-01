<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class OrderService
{
    /**
     * Generate unique order number
     */
    public function generateOrderNumber(): string
    {
        $year = date('Y');
        $lastOrder = Order::where('order_number', 'like', "ORD-{$year}-%")
            ->orderBy('order_number', 'desc')
            ->first();

        if ($lastOrder) {
            $lastNumber = (int) substr($lastOrder->order_number, -4);
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }

        return sprintf('ORD-%s-%04d', $year, $newNumber);
    }

    /**
     * Create order from cart
     */
    public function createOrder(int $userId, array $cartItems, float $totalAmount): Order
    {
        return DB::transaction(function () use ($userId, $cartItems, $totalAmount) {
            $order = Order::create([
                'order_number' => $this->generateOrderNumber(),
                'user_id' => $userId,
                'total_amount' => $totalAmount,
                'status' => 'pending',
            ]);

            foreach ($cartItems as $item) {
                $product = Product::findOrFail($item['product']->id);

                if ($product->stock_quantity < $item['quantity']) {
                    throw new \Exception("Insufficient stock for product: {$product->name}");
                }

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'price' => $product->price,
                    'subtotal' => $product->price * $item['quantity'],
                ]);

                $this->reduceStock($product->id, $item['quantity']);
            }

            return $order->load('orderItems.product');
        });
    }

    /**
     * Reduce product stock
     */
    public function reduceStock(int $productId, int $quantity): void
    {
        $product = Product::findOrFail($productId);
        
        if ($product->stock_quantity < $quantity) {
            throw new \Exception("Insufficient stock for product: {$product->name}");
        }

        $product->decrement('stock_quantity', $quantity);
    }

    /**
     * Update order status
     */
    public function updateOrderStatus(Order $order, string $status): void
    {
        $validStatuses = ['pending', 'confirmed', 'shipped', 'delivered'];
        
        if (!in_array($status, $validStatuses)) {
            throw new \Exception('Invalid order status.');
        }

        $order->update(['status' => $status]);
    }
}
