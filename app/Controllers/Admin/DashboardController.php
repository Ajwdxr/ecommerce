<?php

namespace App\Controllers\Admin;


use App\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\User;
use App\Models\Order;

/**
 * Admin Dashboard Controller
 */
class DashboardController extends Controller
{

    public function __construct()
    {
        $this->requireAdmin();
    }

    /**
     * Dashboard index
     */
    public function index(): void
    {
        // Get statistics
        $stats = [
            'total_products' => Product::count(),
            'active_products' => Product::count('active'),
            'total_categories' => Category::count(),
            'total_customers' => User::customerCount(),
            'total_orders' => class_exists('App\Models\Order') ? Order::count() : 0,
            'total_sales' => class_exists('App\Models\Order') ? Order::totalSales() : 0,
        ];

        // Get low stock products
        $lowStock = Product::lowStock(10);

        // Get recent orders
        $recentOrders = class_exists('App\Models\Order') ? Order::recent(5) : [];

        // Get recent customers
        $recentCustomers = User::recentCustomers(5);

        $this->adminView('dashboard', [
            'stats' => $stats,
            'lowStock' => $lowStock,
            'recentOrders' => $recentOrders,
            'recentCustomers' => $recentCustomers,
            'pageTitle' => 'Dashboard'
        ]);
    }
}
