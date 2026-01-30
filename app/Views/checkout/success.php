<?php $pageTitle = 'Order Confirmed - ' . APP_NAME; ?>
<div class="container">
    <div class="success-page">
        <div class="success-card">
            <div class="success-icon text-success"><i data-feather="check-circle" width="80" height="80"></i></div>
            <h1>Order Confirmed!</h1>
            <p class="success-message">Thank you for your order. We've received your order and will process it soon.</p>

            <?php if ($order): ?>
                <div class="order-details">
                    <div class="order-number">
                        <span class="label">Order Number</span>
                        <span class="value"><?= e($order['order_number']) ?></span>
                    </div>

                    <div class="order-info-grid">
                        <div class="info-item">
                            <span class="label">Order Date</span>
                            <span class="value"><?= date('d M Y, h:i A', strtotime($order['created_at'])) ?></span>
                        </div>
                        <div class="info-item">
                            <span class="label">Status</span>
                            <span class="badge badge-warning"><?= ucfirst($order['status']) ?></span>
                        </div>
                        <div class="info-item">
                            <span class="label">Total Amount</span>
                            <span class="value amount"><?= formatPrice($order['total_amount']) ?></span>
                        </div>
                    </div>

                    <div class="shipping-info">
                        <h4><i data-feather="package" width="18" height="18" style="vertical-align: middle; margin-right: 5px;"></i> Shipping To</h4>
                        <p>
                            <strong><?= e($order['shipping_name']) ?></strong><br>
                            <?= e($order['shipping_phone']) ?><br>
                            <?= e($order['shipping_address']) ?><br>
                            <?= e($order['shipping_postcode']) ?> <?= e($order['shipping_city']) ?>, <?= e($order['shipping_state']) ?>
                        </p>
                    </div>

                    <?php if (!empty($orderItems)): ?>
                        <div class="order-items-summary">
                            <h4><i data-feather="shopping-bag" width="18" height="18" style="vertical-align: middle; margin-right: 5px;"></i> Order Items</h4>
                            <table class="items-table">
                                <thead>
                                    <tr>
                                        <th>Product</th>
                                        <th>Qty</th>
                                        <th>Price</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($orderItems as $item): ?>
                                        <tr>
                                            <td><?= e($item['product_name']) ?></td>
                                            <td><?= $item['quantity'] ?></td>
                                            <td><?= formatPrice($item['total']) ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="2">Subtotal</td>
                                        <td><?= formatPrice($order['subtotal']) ?></td>
                                    </tr>
                                    <tr>
                                        <td colspan="2">Shipping</td>
                                        <td><?= $order['shipping_fee'] > 0 ? formatPrice($order['shipping_fee']) : 'FREE' ?></td>
                                    </tr>
                                    <tr class="total-row">
                                        <td colspan="2"><strong>Total</strong></td>
                                        <td><strong><?= formatPrice($order['total_amount']) ?></strong></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <div class="success-actions">
                <a href="<?= url('orders') ?>" class="btn btn-primary">View My Orders</a>
                <a href="<?= url('products') ?>" class="btn btn-secondary">Continue Shopping</a>
            </div>
        </div>
    </div>
</div>

<style>
    .success-page {
        max-width: 700px;
        margin: 0 auto;
        padding: var(--spacing-8) 0;
    }

    .success-card {
        background: var(--white);
        border-radius: var(--radius-xl);
        padding: var(--spacing-10);
        box-shadow: var(--shadow-lg);
        text-align: center;
    }

    .success-icon {
        margin-bottom: var(--spacing-4);
        display: flex;
        justify-content: center;
    }

    .success-card h1 {
        font-size: var(--font-size-3xl);
        color: var(--success);
        margin-bottom: var(--spacing-2);
    }

    .success-message {
        color: var(--gray-600);
        margin-bottom: var(--spacing-8);
    }

    .order-details {
        text-align: left;
        background: var(--gray-50);
        border-radius: var(--radius-lg);
        padding: var(--spacing-6);
        margin-bottom: var(--spacing-6);
    }

    .order-number {
        text-align: center;
        padding-bottom: var(--spacing-4);
        border-bottom: 1px solid var(--gray-200);
        margin-bottom: var(--spacing-4);
    }

    .order-number .label {
        display: block;
        color: var(--gray-500);
        font-size: var(--font-size-sm);
    }

    .order-number .value {
        font-size: var(--font-size-2xl);
        font-weight: 700;
        color: var(--primary);
    }

    .order-info-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: var(--spacing-4);
        margin-bottom: var(--spacing-6);
    }

    .info-item .label {
        display: block;
        color: var(--gray-500);
        font-size: var(--font-size-sm);
        margin-bottom: var(--spacing-1);
    }

    .info-item .value {
        font-weight: 600;
    }

    .info-item .amount {
        color: var(--primary);
        font-size: var(--font-size-lg);
    }

    .shipping-info,
    .order-items-summary {
        padding-top: var(--spacing-4);
        border-top: 1px solid var(--gray-200);
        margin-top: var(--spacing-4);
    }

    .shipping-info h4,
    .order-items-summary h4 {
        margin-bottom: var(--spacing-3);
        color: var(--gray-700);
        display: flex;
        align-items: center;
    }

    .items-table {
        width: 100%;
        border-collapse: collapse;
    }

    .items-table th,
    .items-table td {
        padding: var(--spacing-2);
        text-align: left;
        border-bottom: 1px solid var(--gray-200);
    }

    .items-table th {
        color: var(--gray-500);
        font-size: var(--font-size-sm);
        font-weight: 500;
    }

    .items-table tfoot td {
        border: none;
        padding-top: var(--spacing-2);
    }

    .items-table .total-row {
        font-size: var(--font-size-lg);
    }

    .success-actions {
        display: flex;
        gap: var(--spacing-4);
        justify-content: center;
        flex-wrap: wrap;
    }

    @media (max-width: 768px) {
        .order-info-grid {
            grid-template-columns: 1fr;
        }

        .success-card {
            padding: var(--spacing-6);
        }
    }
</style>