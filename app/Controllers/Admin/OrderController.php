<?php

namespace App\Controllers\Admin;


use App\Controllers\Controller;
use App\Models\Order;

/**
 * Admin Order Controller
 */
class OrderController extends Controller
{

    public function __construct()
    {
        $this->requireAdmin();
    }

    /**
     * List all orders
     */
    public function index(): void
    {
        $page = (int)($this->query('page') ?? 1);
        $filters = [
            'search' => $this->query('search'),
            'status' => $this->query('status')
        ];

        $orders = Order::paginate($page, 20, $filters);

        $this->adminView('orders.index', [
            'orders' => $orders,
            'filters' => $filters,
            'pageTitle' => 'Manage Orders'
        ]);
    }

    /**
     * View order details
     */
    public function show(): void
    {
        $id = (int)$this->query('id');
        $order = Order::find($id);

        if (!$order) {
            flash('error', 'Order not found');
            redirect('admin/orders');
        }

        $orderItems = Order::getItems($id);

        $this->adminView('orders.show', [
            'order' => $order,
            'orderItems' => $orderItems,
            'pageTitle' => 'Order ' . $order['order_number']
        ]);
    }

    /**
     * Update order status
     */
    public function updateStatus(): void
    {
        $this->validateCsrf();

        $id = (int)$this->input('id');
        $status = $this->input('status');

        if (Order::updateStatus($id, $status)) {
            flash('success', 'Order status updated');
        } else {
            flash('error', 'Failed to update order status');
        }

        redirect('admin/orders/show?id=' . $id);
    }
}
