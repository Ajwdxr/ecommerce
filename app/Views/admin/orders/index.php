<div class="data-table-container">
    <div class="data-table-header">
        <h3 class="data-table-title"><i data-feather="shopping-bag" style="vertical-align: middle; margin-right: 5px;"></i> Orders</h3>
        <div class="d-flex gap-3">
            <form action="<?= url('admin/orders') ?>" method="GET" class="search-form">
                <div class="input-group">
                    <select name="status" class="form-input" style="width: auto;">
                        <option value="">All Statuses</option>
                        <option value="pending" <?= ($filters['status'] ?? '') === 'pending' ? 'selected' : '' ?>>Pending</option>
                        <option value="processing" <?= ($filters['status'] ?? '') === 'processing' ? 'selected' : '' ?>>Processing</option>
                        <option value="shipped" <?= ($filters['status'] ?? '') === 'shipped' ? 'selected' : '' ?>>Shipped</option>
                        <option value="completed" <?= ($filters['status'] ?? '') === 'completed' ? 'selected' : '' ?>>Completed</option>
                        <option value="cancelled" <?= ($filters['status'] ?? '') === 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
                    </select>
                    <input type="text" name="search" class="form-input" placeholder="Order # or Name" value="<?= e($filters['search'] ?? '') ?>">
                    <button type="submit" class="btn btn-secondary"><i data-feather="search"></i></button>
                </div>
            </form>
        </div>
    </div>

    <?php if (!empty($orders['data'])): ?>
        <table class="data-table">
            <thead>
                <tr>
                    <th>Order #</th>
                    <th>Customer</th>
                    <th>Date</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th width="100">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($orders['data'] as $order): ?>
                    <tr>
                        <td><strong>#<?= e($order['order_number']) ?></strong></td>
                        <td>
                            <div><?= e($order['shipping_name']) ?></div>
                            <small class="text-muted"><?= e($order['shipping_phone']) ?></small>
                        </td>
                        <td><?= date('d M Y, H:i', strtotime($order['created_at'])) ?></td>
                        <td><?= formatPrice($order['total_amount']) ?></td>
                        <td>
                            <span class="badge badge-<?= $order['status'] === 'completed' ? 'success' : ($order['status'] === 'cancelled' ? 'danger' : 'info') ?>">
                                <?= ucfirst($order['status']) ?>
                            </span>
                        </td>
                        <td>
                            <a href="<?= url('admin/orders/show?id=' . $order['id']) ?>" class="btn btn-sm btn-secondary" title="View Order">
                                <i data-feather="eye" style="width: 14px; height: 14px;"></i>
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <!-- Pagination -->
        <?php if ($orders['last_page'] > 1): ?>
            <div class="pagination mt-6 d-flex justify-center gap-2">
                <?php for ($i = 1; $i <= $orders['last_page']; $i++): ?>
                    <a href="<?= url(
                                    'admin/orders?page=' . $i .
                                        (!empty($filters['search']) ? '&search=' . urlencode($filters['search']) : '') .
                                        (!empty($filters['status']) ? '&status=' . urlencode($filters['status']) : '')
                                ) ?>"
                        class="btn btn-sm <?= $i === $orders['current_page'] ? 'btn-primary' : 'btn-secondary' ?>">
                        <?= $i ?>
                    </a>
                <?php endfor; ?>
            </div>
        <?php endif; ?>

    <?php else: ?>
        <div class="empty-state" style="padding: 4rem 2rem; text-align: center;">
            <div class="empty-icon" style="margin-bottom: 1rem;"><i data-feather="shopping-bag" width="48" height="48" style="color: var(--text-muted);"></i></div>
            <h4>No orders found</h4>
            <p class="text-muted">No orders match your search criteria.</p>
        </div>
    <?php endif; ?>
</div>

<style>
    .input-group {
        display: flex;
    }

    .input-group select {
        border-top-right-radius: 0;
        border-bottom-right-radius: 0;
    }

    .input-group input {
        border-radius: 0;
        border-left: 0;
    }

    .input-group .btn {
        border-top-left-radius: 0;
        border-bottom-left-radius: 0;
    }
</style>