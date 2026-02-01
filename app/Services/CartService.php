<?php

namespace App\Services;

use App\Models\Product;

class CartService
{
    /**
     * Get cart from session
     */
    public function getCart(): array
    {
        return session('cart', []);
    }

    /**
     * Add product to cart
     */
    public function addToCart(int $productId, int $quantity = 1): void
    {
        $cart = $this->getCart();
        $product = Product::findOrFail($productId);

        if ($product->status !== 'active') {
            throw new \Exception('Product is not available.');
        }

        if ($product->stock_quantity < $quantity) {
            throw new \Exception('Insufficient stock.');
        }

        if (isset($cart[$productId])) {
            $newQuantity = $cart[$productId]['quantity'] + $quantity;
            
            if ($newQuantity > $product->stock_quantity) {
                throw new \Exception('Insufficient stock.');
            }

            $cart[$productId]['quantity'] = $newQuantity;
        } else {
            $cart[$productId] = [
                'id' => $product->id,
                'name' => $product->name,
                'price' => $product->price,
                'quantity' => $quantity,
                'image' => $product->image_url,
            ];
        }

        session(['cart' => $cart]);
    }

    /**
     * Update cart item quantity
     */
    public function updateCart(int $productId, int $quantity): void
    {
        $cart = $this->getCart();
        $product = Product::findOrFail($productId);

        if ($quantity <= 0) {
            $this->removeFromCart($productId);
            return;
        }

        if ($product->stock_quantity < $quantity) {
            throw new \Exception('Insufficient stock.');
        }

        if (isset($cart[$productId])) {
            $cart[$productId]['quantity'] = $quantity;
            session(['cart' => $cart]);
        }
    }

    /**
     * Remove product from cart
     */
    public function removeFromCart(int $productId): void
    {
        $cart = $this->getCart();
        unset($cart[$productId]);
        session(['cart' => $cart]);
    }

    /**
     * Get cart total
     */
    public function getCartTotal(): float
    {
        $cart = $this->getCart();
        $total = 0;

        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        return $total;
    }

    /**
     * Get cart items count
     */
    public function getCartItemsCount(): int
    {
        $cart = $this->getCart();
        $count = 0;

        foreach ($cart as $item) {
            $count += $item['quantity'];
        }

        return $count;
    }

    /**
     * Clear cart
     */
    public function clearCart(): void
    {
        session()->forget('cart');
    }

    /**
     * Get cart with product details
     */
    public function getCartWithDetails(): array
    {
        $cart = $this->getCart();
        $items = [];

        foreach ($cart as $productId => $item) {
            $product = Product::find($productId);
            if ($product) {
                $items[] = [
                    'product' => $product,
                    'quantity' => $item['quantity'],
                    'subtotal' => $product->price * $item['quantity'],
                ];
            }
        }

        return $items;
    }
}
