<?php

namespace App\Controllers;

require_once APP_PATH . '/Models/Order.php';
require_once APP_PATH . '/Helpers/Auth.php';

use App\Models\Order;
use App\Helpers\Auth;

/**
 * Order Controller (Customer)
 */
class OrderController extends Controller
{

    public function __construct()
    {
        $this->requireAuth();
    }

    /**
     * List user orders
     */
    public function index(): void
    {
        $page = (int)($this->query('page') ?? 1);
        $orders = Order::userOrders(Auth::id(), $page);

        $this->view('orders.index', [
            'orders' => $orders,
            'pageTitle' => 'My Orders'
        ]);
    }

    /**
     * View order details
     */
    public function show(): void
    {
        $orderNumber = $this->query('order');
        $order = Order::findByOrderNumber($orderNumber);

        if (!$order || $order['user_id'] !== Auth::id()) {
            flash('error', 'Order not found');
            redirect('orders');
        }

        $orderItems = Order::getItems($order['id']);

        $this->view('orders.show', [
            'order' => $order,
            'orderItems' => $orderItems,
            'pageTitle' => 'Order ' . $order['order_number']
        ]);
    }
}
