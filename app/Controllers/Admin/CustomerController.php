<?php

namespace App\Controllers\Admin;


use App\Controllers\Controller;
use App\Models\User;

/**
 * Admin Customer Controller
 */
class CustomerController extends Controller
{

    public function __construct()
    {
        $this->requireAdmin();
    }

    /**
     * List all customers
     */
    public function index(): void
    {
        $page = (int)($this->query('page') ?? 1);
        $search = $this->query('search');

        $customers = User::paginate($page, 20, 'customer');

        $this->adminView('customers.index', [
            'customers' => $customers,
            'search' => $search,
            'pageTitle' => 'Manage Customers'
        ]);
    }

    /**
     * View customer details
     */
    public function show(): void
    {
        $id = (int)$this->query('id');
        $customer = User::find($id);

        if (!$customer || $customer['role'] !== 'customer') {
            flash('error', 'Customer not found');
            redirect('admin/customers');
        }

        // Get customer's orders
        $orders = \App\Models\Order::userOrders($id, 1, 10);

        $this->adminView('customers.show', [
            'customer' => $customer,
            'orders' => $orders,
            'pageTitle' => 'Customer: ' . $customer['name']
        ]);
    }
}
