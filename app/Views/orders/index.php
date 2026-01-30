<?php $pageTitle = 'My Orders - ' . APP_NAME; ?>
<div class="container">
    <h1 class="section-title mb-6">My Orders</h1>

    <?php if (empty($orders['data'])): ?>
        <div class="empty-state">
            <div class="empty-icon text-muted"><i data-feather="package" width="64" height="64"></i></div>
            <h3>No orders yet</h3>
            <p class="text-muted mb-6">Start shopping to see your orders here!</p>
            <a href="<?= url('products') ?>" class="btn btn-primary">Browse Products</a>
        </div>
    <?php else: ?>
        <div class="orders-list">
            <?php foreach ($orders['data'] as $order): ?>
                <div class="order-card">
                    <div class="order-header">
                        <div class="order-number">
                            <span class="label">Order #</span>
                            <strong><?= e($order['order_number']) ?></strong>
                        </div>
                        <div class="order-date">
                            <?= date('d M Y, h:i A', strtotime($order['created_at'])) ?>
                        </div>
                    </div>
                    <div class="order-body">
                        <div class="order-details-grid">
                            <div>
                                <span class="label">Status</span>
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
                            <div>
                                <span class="label">Total</span>
                                <strong class="amount"><?= formatPrice($order['total_amount']) ?></strong>
                            </div>
                            <div>
                                <span class="label">Ship To</span>
                                <span><?= e($order['shipping_city']) ?>, <?= e($order['shipping_state']) ?></span>
                            </div>
                        </div>
                    </div>
                    <div class="order-footer">
                        <a href="<?= url('orders/show?order=' . e($order['order_number'])) ?>" class="btn btn-secondary btn-sm">
                            View Details
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Pagination -->
        <?php if ($orders['last_page'] > 1): ?>
            <div class="pagination">
                <?php for ($i = 1; $i <= $orders['last_page']; $i++): ?>
                    <?php if ($i === $orders['current_page']): ?>
                        <span class="active"><?= $i ?></span>
                    <?php else: ?>
                        <a href="?page=<?= $i ?>"><?= $i ?></a>
                    <?php endif; ?>
                <?php endfor; ?>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</div>

<style>
    .orders-list {
        display: flex;
        flex-direction: column;
        gap: var(--spacing-4);
    }

    .order-card {
        background: var(--white);
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow);
        overflow: hidden;
    }

    .order-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: var(--spacing-4);
        background: var(--gray-50);
        border-bottom: 1px solid var(--gray-200);
    }

    .order-number .label {
        color: var(--gray-500);
        font-size: var(--font-size-sm);
    }

    .order-date {
        color: var(--gray-500);
        font-size: var(--font-size-sm);
    }

    .order-body {
        padding: var(--spacing-4);
    }

    .order-details-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: var(--spacing-4);
    }

    .order-details-grid .label {
        display: block;
        color: var(--gray-500);
        font-size: var(--font-size-sm);
        margin-bottom: var(--spacing-1);
    }

    .order-details-grid .amount {
        color: var(--primary);
    }

    .order-footer {
        padding: var(--spacing-4);
        border-top: 1px solid var(--gray-100);
        text-align: right;
    }

    .empty-state {
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        padding: var(--spacing-16);
        background: var(--white);
        border-radius: var(--radius-lg);
        gap: var(--spacing-4);
    }

    @media (max-width: 768px) {
        .order-details-grid {
            grid-template-columns: 1fr;
            gap: var(--spacing-2);
        }
    }
</style>