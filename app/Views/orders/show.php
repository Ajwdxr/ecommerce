<?php $pageTitle = 'Order ' . $order['order_number'] . ' - ' . APP_NAME; ?>
<div class="container">
    <div class="page-header mb-6">
        <a href="<?= APP_URL ?>/orders" class="btn btn-secondary btn-sm">← Back to Orders</a>
    </div>

    <div class="order-detail-layout">
        <div class="order-main">
            <!-- Order Info -->
            <div class="info-card">
                <div class="info-header">
                    <h2>Order <?= e($order['order_number']) ?></h2>
                    <?php
                    $statusClass = [
                        'pending' => 'badge-warning',
                        'paid' => 'badge-info',
                        'processing' => 'badge-info',
                        'shipped' => 'badge-success',
                        'completed' => 'badge-success',
                        'cancelled' => 'badge-danger'
                    ][$order['status']] ?? 'badge-secondary';
                    ?>
                    <span class="badge <?= $statusClass ?>"><?= ucfirst($order['status']) ?></span>
                </div>
                <p class="text-muted">Placed on <?= date('d M Y, h:i A', strtotime($order['created_at'])) ?></p>
            </div>

            <!-- Order Items -->
            <div class="info-card">
                <h3 class="info-title">🛍️ Order Items</h3>
                <table class="items-table">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Price</th>
                            <th>Qty</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orderItems as $item): ?>
                            <tr>
                                <td>
                                    <div class="item-info">
                                        <?php if ($item['image']): ?>
                                            <img src="<?= upload($item['image']) ?>" alt="" class="item-image">
                                        <?php endif; ?>
                                        <div>
                                            <strong><?= e($item['product_name']) ?></strong>
                                            <?php if ($item['product_sku']): ?>
                                                <br><small class="text-muted">SKU: <?= e($item['product_sku']) ?></small>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </td>
                                <td><?= formatPrice($item['unit_price']) ?></td>
                                <td><?= $item['quantity'] ?></td>
                                <td><strong><?= formatPrice($item['total']) ?></strong></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="order-sidebar">
            <!-- Order Summary -->
            <div class="info-card">
                <h3 class="info-title">💰 Order Summary</h3>
                <div class="summary-row">
                    <span>Subtotal</span>
                    <span><?= formatPrice($order['subtotal']) ?></span>
                </div>
                <div class="summary-row">
                    <span>Shipping</span>
                    <span><?= $order['shipping_fee'] > 0 ? formatPrice($order['shipping_fee']) : 'FREE' ?></span>
                </div>
                <?php if ($order['discount'] > 0): ?>
                    <div class="summary-row text-success">
                        <span>Discount</span>
                        <span>-<?= formatPrice($order['discount']) ?></span>
                    </div>
                <?php endif; ?>
                <hr>
                <div class="summary-row total">
                    <span>Total</span>
                    <span><?= formatPrice($order['total_amount']) ?></span>
                </div>
            </div>

            <!-- Shipping Info -->
            <div class="info-card">
                <h3 class="info-title">📦 Shipping Address</h3>
                <p>
                    <strong><?= e($order['shipping_name']) ?></strong><br>
                    <?= e($order['shipping_phone']) ?><br>
                    <?= e($order['shipping_address']) ?><br>
                    <?= e($order['shipping_postcode']) ?> <?= e($order['shipping_city']) ?><br>
                    <?= e($order['shipping_state']) ?>
                </p>
                <?php if ($order['tracking_number']): ?>
                    <div class="tracking-info mt-4">
                        <span class="label">Tracking Number</span>
                        <strong><?= e($order['tracking_number']) ?></strong>
                    </div>
                <?php endif; ?>
            </div>

            <?php if ($order['notes']): ?>
                <div class="info-card">
                    <h3 class="info-title">📝 Order Notes</h3>
                    <p><?= e($order['notes']) ?></p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<style>
    .order-detail-layout {
        display: grid;
        grid-template-columns: 1fr 350px;
        gap: var(--spacing-6);
        align-items: start;
    }

    .info-card {
        background: var(--white);
        border-radius: var(--radius-lg);
        padding: var(--spacing-6);
        box-shadow: var(--shadow);
        margin-bottom: var(--spacing-4);
    }

    .info-header {
        display: flex;
        align-items: center;
        gap: var(--spacing-4);
        margin-bottom: var(--spacing-2);
    }

    .info-header h2 {
        margin: 0;
    }

    .info-title {
        font-size: var(--font-size-lg);
        margin-bottom: var(--spacing-4);
        color: var(--gray-700);
    }

    .items-table {
        width: 100%;
        border-collapse: collapse;
    }

    .items-table th,
    .items-table td {
        padding: var(--spacing-3);
        text-align: left;
        border-bottom: 1px solid var(--gray-100);
    }

    .items-table th {
        color: var(--gray-500);
        font-size: var(--font-size-sm);
        font-weight: 500;
    }

    .item-info {
        display: flex;
        align-items: center;
        gap: var(--spacing-3);
    }

    .item-image {
        width: 50px;
        height: 50px;
        object-fit: cover;
        border-radius: var(--radius);
    }

    .summary-row {
        display: flex;
        justify-content: space-between;
        padding: var(--spacing-2) 0;
    }

    .summary-row.total {
        font-size: var(--font-size-xl);
        font-weight: 700;
        color: var(--primary);
    }

    .tracking-info {
        background: var(--gray-50);
        padding: var(--spacing-3);
        border-radius: var(--radius);
    }

    .tracking-info .label {
        display: block;
        color: var(--gray-500);
        font-size: var(--font-size-sm);
    }

    @media (max-width: 768px) {
        .order-detail-layout {
            grid-template-columns: 1fr;
        }
    }
</style>