<div class="dashboard-grid">
    <div class="col-left">
        <div class="card mb-6">
            <div class="card-header">
                <h3 class="card-title"><i data-feather="user" style="vertical-align: middle; margin-right: 5px;"></i> Customer Profile</h3>
                <a href="<?= url('admin/customers') ?>" class="btn btn-sm btn-secondary">Back</a>
            </div>
            <div class="card-body p-6">
                <div class="d-flex items-center gap-4 mb-6">
                    <div class="user-avatar-large" style="width: 64px; height: 64px; border-radius: 50%; background: var(--primary-color); color: white; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; font-weight: bold;">
                        <?= substr($customer['name'], 0, 1) ?>
                    </div>
                    <div>
                        <h2 style="margin: 0;"><?= e($customer['name']) ?></h2>
                        <span class="text-muted">Member since <?= date('M Y', strtotime($customer['created_at'])) ?></span>
                    </div>
                </div>

                <div class="info-list">
                    <div class="info-item d-flex justify-between py-2 border-bottom">
                        <span class="text-muted">Email</span>
                        <span><?= e($customer['email']) ?></span>
                    </div>
                    <div class="info-item d-flex justify-between py-2 border-bottom">
                        <span class="text-muted">Phone</span>
                        <span><?= e($customer['phone'] ?? 'N/A') ?></span>
                    </div>
                    <div class="info-item d-flex justify-between py-2 border-bottom">
                        <span class="text-muted">Status</span>
                        <span>
                            <?php if ($customer['email_verified']): ?>
                                <span class="badge badge-success">Verified</span>
                            <?php else: ?>
                                <span class="badge badge-warning">Unverified</span>
                            <?php endif; ?>
                        </span>
                    </div>
                    <div class="info-item d-flex justify-between py-2">
                        <span class="text-muted">Total Orders</span>
                        <span><?= count($orders['data'] ?? []) ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-right">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title"><i data-feather="package" style="vertical-align: middle; margin-right: 5px;"></i> Order History</h3>
            </div>
            <div class="card-body">
                <?php if (!empty($orders['data'])): ?>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Order #</th>
                                <th>Date</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($orders['data'] as $order): ?>
                                <tr>
                                    <td><strong><?= e($order['order_number']) ?></strong></td>
                                    <td><?= date('d M Y', strtotime($order['created_at'])) ?></td>
                                    <td><?= formatPrice($order['total_amount']) ?></td>
                                    <td>
                                        <span class="badge badge-<?= $order['status'] === 'completed' ? 'success' : ($order['status'] === 'cancelled' ? 'danger' : 'info') ?>">
                                            <?= ucfirst($order['status']) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <a href="<?= url('admin/orders/show?id=' . $order['id']) ?>" class="btn btn-sm btn-secondary">View</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div class="p-8 text-center text-muted">
                        No orders placed by this customer yet.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<style>
    .dashboard-grid {
        display: grid;
        grid-template-columns: 1fr 2fr;
        gap: var(--spacing-6);
    }

    .card {
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: var(--radius-lg);
    }

    .card-header {
        padding: var(--spacing-4) var(--spacing-6);
        border-bottom: 1px solid var(--border-color);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .border-bottom {
        border-bottom: 1px solid var(--border-color);
    }

    @media (max-width: 992px) {
        .dashboard-grid {
            grid-template-columns: 1fr;
        }
    }
</style>