<div class="data-table-container">
    <div class="data-table-header">
        <h3 class="data-table-title"><i data-feather="users" style="vertical-align: middle; margin-right: 5px;"></i> Customers</h3>
        <div class="d-flex gap-3">
            <form action="<?= url('admin/customers') ?>" method="GET" class="search-form">
                <div class="input-group">
                    <input type="text" name="search" class="form-input" placeholder="Search customers..." value="<?= e($search ?? '') ?>">
                    <button type="submit" class="btn btn-secondary"><i data-feather="search"></i></button>
                </div>
            </form>
        </div>
    </div>

    <?php if (!empty($customers['data'])): ?>
        <table class="data-table">
            <thead>
                <tr>
                    <th width="80">ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Status</th>
                    <th>Joined</th>
                    <th width="100">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($customers['data'] as $customer): ?>
                    <tr>
                        <td>#<?= $customer['id'] ?></td>
                        <td><strong><?= e($customer['name']) ?></strong></td>
                        <td><?= e($customer['email']) ?></td>
                        <td><?= e($customer['phone'] ?? 'N/A') ?></td>
                        <td>
                            <?php if ($customer['email_verified']): ?>
                                <span class="badge badge-success">Verified</span>
                            <?php else: ?>
                                <span class="badge badge-warning">Unverified</span>
                            <?php endif; ?>
                        </td>
                        <td><?= date('d M Y', strtotime($customer['created_at'])) ?></td>
                        <td>
                            <a href="<?= url('admin/customers/show?id=' . $customer['id']) ?>" class="btn btn-sm btn-secondary" title="View Details">
                                <i data-feather="eye" style="width: 14px; height: 14px;"></i>
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <!-- Pagination -->
        <?php if ($customers['last_page'] > 1): ?>
            <div class="pagination mt-6 d-flex justify-center gap-2">
                <?php for ($i = 1; $i <= $customers['last_page']; $i++): ?>
                    <a href="<?= url('admin/customers?page=' . $i . ($search ? '&search=' . urlencode($search) : '')) ?>"
                        class="btn btn-sm <?= $i === $customers['current_page'] ? 'btn-primary' : 'btn-secondary' ?>">
                        <?= $i ?>
                    </a>
                <?php endfor; ?>
            </div>
        <?php endif; ?>

    <?php else: ?>
        <div class="empty-state" style="padding: 4rem 2rem; text-align: center;">
            <div class="empty-icon" style="margin-bottom: 1rem;"><i data-feather="user-x" width="48" height="48" style="color: var(--text-muted);"></i></div>
            <h4>No customers found</h4>
            <p class="text-muted">No registered customers match your criteria.</p>
        </div>
    <?php endif; ?>
</div>

<style>
    .input-group {
        display: flex;
    }

    .input-group .form-input {
        border-top-right-radius: 0;
        border-bottom-right-radius: 0;
    }

    .input-group .btn {
        border-top-left-radius: 0;
        border-bottom-left-radius: 0;
    }
</style>