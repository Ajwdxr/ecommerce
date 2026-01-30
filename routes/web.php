<?php

/**
 * Web Routes Configuration
 */

return [
    // Public routes
    '' => ['HomeController', 'index'],
    'products' => ['ProductController', 'index'],
    'products/show' => ['ProductController', 'show'],
    'products/search' => ['ProductController', 'search'],
    'products/category' => ['ProductController', 'category'],

    // Authentication
    'login' => ['AuthController', 'loginForm'],
    'login/submit' => ['AuthController', 'login'],
    'register' => ['AuthController', 'registerForm'],
    'register/submit' => ['AuthController', 'register'],
    'logout' => ['AuthController', 'logout'],
    'forgot-password' => ['AuthController', 'forgotPasswordForm'],
    'forgot-password/submit' => ['AuthController', 'forgotPassword'],
    'reset-password' => ['AuthController', 'resetPasswordForm'],
    'reset-password/submit' => ['AuthController', 'resetPassword'],
    'verify-email' => ['AuthController', 'verifyEmail'],

    // Cart
    'cart' => ['CartController', 'index'],
    'cart/add' => ['CartController', 'add'],
    'cart/update' => ['CartController', 'update'],
    'cart/remove' => ['CartController', 'remove'],
    'cart/clear' => ['CartController', 'clear'],

    // Checkout
    'checkout' => ['CheckoutController', 'index'],
    'checkout/process' => ['CheckoutController', 'process'],
    'checkout/success' => ['CheckoutController', 'success'],

    // Customer Orders
    'orders' => ['OrderController', 'index'],
    'orders/show' => ['OrderController', 'show'],

    // Customer Profile
    'profile' => ['ProfileController', 'index'],
    'profile/update' => ['ProfileController', 'update'],
    'profile/addresses' => ['ProfileController', 'addresses'],
    'profile/addresses/add' => ['ProfileController', 'addAddress'],
    'profile/addresses/delete' => ['ProfileController', 'deleteAddress'],

    // Admin routes
    'admin' => ['Admin\\DashboardController', 'index'],
    'admin/dashboard' => ['Admin\\DashboardController', 'index'],

    // Admin Products
    'admin/products' => ['Admin\\ProductController', 'index'],
    'admin/products/create' => ['Admin\\ProductController', 'create'],
    'admin/products/store' => ['Admin\\ProductController', 'store'],
    'admin/products/edit' => ['Admin\\ProductController', 'edit'],
    'admin/products/update' => ['Admin\\ProductController', 'update'],
    'admin/products/delete' => ['Admin\\ProductController', 'delete'],
    'admin/products/upload-image' => ['Admin\\ProductController', 'uploadImage'],
    'admin/products/delete-image' => ['Admin\\ProductController', 'deleteImage'],

    // Admin Categories
    'admin/categories' => ['Admin\\CategoryController', 'index'],
    'admin/categories/create' => ['Admin\\CategoryController', 'create'],
    'admin/categories/store' => ['Admin\\CategoryController', 'store'],
    'admin/categories/edit' => ['Admin\\CategoryController', 'edit'],
    'admin/categories/update' => ['Admin\\CategoryController', 'update'],
    'admin/categories/delete' => ['Admin\\CategoryController', 'delete'],

    // Admin Orders
    'admin/orders' => ['Admin\\OrderController', 'index'],
    'admin/orders/show' => ['Admin\\OrderController', 'show'],
    'admin/orders/update-status' => ['Admin\\OrderController', 'updateStatus'],

    // Admin Customers
    'admin/customers' => ['Admin\\CustomerController', 'index'],
    'admin/customers/show' => ['Admin\\CustomerController', 'show'],

    // API routes (for AJAX)
    'api/cart/count' => ['Api\\CartController', 'count'],
    'api/products/search' => ['Api\\ProductController', 'search'],
];
