<?php

namespace App\Controllers;


use App\Models\Cart;
use App\Models\Product;
use App\Helpers\Auth;

/**
 * Cart Controller
 */
class CartController extends Controller
{

    /**
     * Get current cart
     * @return array
     */
    private function getCart(): array
    {
        $userId = Auth::id();
        $sessionId = session_id();
        return Cart::getOrCreate($userId, $sessionId);
    }

    /**
     * View cart
     */
    public function index(): void
    {
        $cart = $this->getCart();
        $cartData = Cart::getSummary($cart['id']);

        $this->view('cart.index', [
            'cart' => $cartData,
            'pageTitle' => 'Shopping Cart'
        ]);
    }

    /**
     * Add to cart
     */
    public function add(): void
    {
        $productId = (int)$this->input('product_id');
        $quantity = (int)($this->input('quantity') ?? 1);

        if ($quantity < 1) $quantity = 1;

        $cart = $this->getCart();
        $success = Cart::addItem($cart['id'], $productId, $quantity);

        if (isAjax()) {
            if ($success) {
                $this->json([
                    'success' => true,
                    'count' => Cart::itemCount($cart['id']),
                    'message' => 'Product added to cart'
                ]);
            } else {
                $this->json(['success' => false, 'error' => 'Could not add to cart'], 400);
            }
        }

        if ($success) {
            flash('success', 'Product added to cart!');
        } else {
            flash('error', 'Could not add product to cart');
        }

        redirect('cart');
    }

    /**
     * Update cart item quantity
     */
    public function update(): void
    {
        $productId = (int)$this->input('product_id');
        $quantity = (int)$this->input('quantity');

        $cart = $this->getCart();
        $success = Cart::updateItem($cart['id'], $productId, $quantity);

        if (isAjax()) {
            $cartData = Cart::getSummary($cart['id']);
            $this->json([
                'success' => $success,
                'cart' => $cartData
            ]);
        }

        redirect('cart');
    }

    /**
     * Remove item from cart
     */
    public function remove(): void
    {
        $productId = (int)$this->input('product_id');

        $cart = $this->getCart();
        Cart::removeItem($cart['id'], $productId);

        if (isAjax()) {
            $cartData = Cart::getSummary($cart['id']);
            $this->json([
                'success' => true,
                'cart' => $cartData
            ]);
        }

        flash('success', 'Item removed from cart');
        redirect('cart');
    }

    /**
     * Clear cart
     */
    public function clear(): void
    {
        $cart = $this->getCart();
        Cart::clear($cart['id']);

        if (isAjax()) {
            $this->json(['success' => true]);
        }

        flash('success', 'Cart cleared');
        redirect('cart');
    }
}
