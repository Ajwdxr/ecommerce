<?php

namespace App\Controllers;


use App\Models\Cart;
use App\Models\Order;
use App\Helpers\Auth;
use App\Helpers\Validator;

/**
 * Checkout Controller
 */
class CheckoutController extends Controller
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
     * Checkout page
     */
    public function index(): void
    {
        $this->requireAuth();

        $cart = $this->getCart();
        $cartData = Cart::getSummary($cart['id']);

        if (empty($cartData['items'])) {
            flash('error', 'Your cart is empty');
            redirect('cart');
        }

        // Get user's saved addresses (if model exists)
        $addresses = [];

        $this->view('checkout.index', [
            'cart' => $cartData,
            'addresses' => $addresses,
            'user' => Auth::user(),
            'pageTitle' => 'Checkout'
        ]);
    }

    /**
     * Process checkout
     */
    public function process(): void
    {
        $this->requireAuth();
        $this->validateCsrf();

        $validator = new Validator($_POST);
        $validator
            ->required('shipping_name')->min('shipping_name', 2)
            ->required('shipping_phone')
            ->required('shipping_address')
            ->required('shipping_city')
            ->required('shipping_state')
            ->required('shipping_postcode');

        if ($validator->fails()) {
            flash('error', $validator->firstError());
            flash('old', $_POST);
            redirect('checkout');
        }

        $cart = $this->getCart();
        $cartData = Cart::getSummary($cart['id']);

        if (empty($cartData['items'])) {
            flash('error', 'Your cart is empty');
            redirect('cart');
        }

        // Calculate shipping (simplified - flat rate)
        $shippingFee = $cartData['subtotal'] >= 100 ? 0 : 10; // Free shipping over RM100

        try {
            $orderId = Order::createFromCart($cart['id'], [
                'user_id' => Auth::id(),
                'shipping_name' => $this->input('shipping_name'),
                'shipping_phone' => $this->input('shipping_phone'),
                'shipping_address' => $this->input('shipping_address'),
                'shipping_city' => $this->input('shipping_city'),
                'shipping_state' => $this->input('shipping_state'),
                'shipping_postcode' => $this->input('shipping_postcode'),
                'shipping_fee' => $shippingFee,
                'notes' => $this->input('notes')
            ]);

            $order = Order::find($orderId);

            // Store order in session for success page
            $_SESSION['last_order'] = $order;

            flash('success', 'Order placed successfully!');
            redirect('checkout/success?order=' . $order['order_number']);
        } catch (\Exception $e) {
            flash('error', 'Failed to process order: ' . $e->getMessage());
            redirect('checkout');
        }
    }

    /**
     * Order success page
     */
    public function success(): void
    {
        $orderNumber = $this->query('order');
        $order = null;

        if ($orderNumber) {
            $order = Order::findByOrderNumber($orderNumber);
            $orderItems = $order ? Order::getItems($order['id']) : [];
        }

        $this->view('checkout.success', [
            'order' => $order,
            'orderItems' => $orderItems ?? [],
            'pageTitle' => 'Order Confirmed'
        ]);
    }
}
