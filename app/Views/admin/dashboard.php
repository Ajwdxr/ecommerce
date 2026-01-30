<!-- Admin Dashboard -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon primary"><i data-feather="package"></i></div>
        <div class="stat-info">
            <div class="stat-value"><?= number_format($stats['total_products'] ?? 0) ?></div>
            <div class="stat-label">Total Products</div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon success"><i data-feather="check-circle"></i></div>
        <div class="stat-info">
            <div class="stat-value"><?= number_format($stats['active_products'] ?? 0) ?></div>
            <div class="stat-label">Active Products</div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon warning"><i data-feather="shopping-bag"></i></div>
        <div class="stat-info">
            <div class="stat-value"><?= number_format($stats['total_orders'] ?? 0) ?></div>
            <div class="stat-label">Total Orders</div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon info"><i data-feather="users"></i></div>
        <div class="stat-info">
            <div class="stat-value"><?= number_format($stats['total_customers'] ?? 0) ?></div>
            <div class="stat-label">Customers</div>
        </div>
    </div>
</div>

<div class="dashboard-grid">
    <!-- Low Stock Alert -->
    <div class="data-table-container">
        <div class="data-table-header">
            <h3 class="data-table-title"><i data-feather="alert-triangle" style="vertical-align: middle; margin-right: 5px;"></i> Low Stock Alert</h3>
            <a href="<?= url('admin/products') ?>" class="btn btn-sm btn-secondary">View All</a>
        </div>
        <?php if (!empty($lowStock)): ?>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>SKU</th>
                        <th>Stock</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($lowStock as $product): ?>
                        <tr>
                            <td><?= e($product['name']) ?></td>
                            <td><?= e($product['sku'] ?? 'N/A') ?></td>
                            <td>
                                <span class="badge badge-danger"><?= $product['stock'] ?></span>
                            </td>
                            <td>
                                <a href="<?= url('admin/products/edit?id=' . $product['id']) ?>" class="btn btn-sm btn-secondary">Edit</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="empty-state" style="padding: 2rem;">
                <p class="text-muted">No low stock products <i data-feather="thumbs-up" style="width: 16px; height: 16px;"></i></p>
            </div>
        <?php endif; ?>
    </div>

    <!-- Recent Customers -->
    <div class="data-table-container">
        <div class="data-table-header">
            <h3 class="data-table-title"><i data-feather="users" style="vertical-align: middle; margin-right: 5px;"></i> Recent Customers</h3>
            <a href="<?= url('admin/customers') ?>" class="btn btn-sm btn-secondary">View All</a>
        </div>
        <?php if (!empty($recentCustomers)): ?>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Joined</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recentCustomers as $customer): ?>
                        <tr>
                            <td><?= e($customer['name']) ?></td>
                            <td><?= e($customer['email']) ?></td>
                            <td><?= date('d M Y', strtotime($customer['created_at'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="empty-state" style="padding: 2rem;">
                <p class="text-muted">No customers yet</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<style>
    .dashboard-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
        gap: var(--spacing-6);
    }

    .stat-icon i {
        width: 24px;
        height: 24px;
    }

    @media (max-width: 768px) {
        .dashboard-grid {
            grid-template-columns: 1fr;
        }
    }
</style>