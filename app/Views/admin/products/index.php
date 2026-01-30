<!-- Products List -->
<div class="data-table-container">
    <div class="data-table-header">
        <div class="data-table-title">
            Products (<?= number_format($products['total'] ?? 0) ?>)
        </div>
        <div class="data-table-actions">
            <form method="GET" class="d-flex gap-2">
                <input type="text" name="search" class="form-input" placeholder="Search products..."
                    value="<?= e($filters['search'] ?? '') ?>" style="width: 200px;">
                <select name="category" class="form-select" style="width: 150px;">
                    <option value="">All Categories</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= $cat['id'] ?>" <?= ($filters['category_id'] ?? '') == $cat['id'] ? 'selected' : '' ?>>
                            <?= e($cat['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <select name="status" class="form-select" style="width: 120px;">
                    <option value="">All Status</option>
                    <option value="active" <?= ($filters['status'] ?? '') === 'active' ? 'selected' : '' ?>>Active</option>
                    <option value="draft" <?= ($filters['status'] ?? '') === 'draft' ? 'selected' : '' ?>>Draft</option>
                    <option value="out_of_stock" <?= ($filters['status'] ?? '') === 'out_of_stock' ? 'selected' : '' ?>>Out of Stock</option>
                </select>
                <button type="submit" class="btn btn-secondary">Filter</button>
            </form>
            <a href="<?= url('admin/products/create') ?>" class="btn btn-primary"><i data-feather="plus"></i> Add Product</a>
        </div>
    </div>

    <?php if (!empty($products['data'])): ?>
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 50px;"></th>
                    <th>Product</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($products['data'] as $product): ?>
                    <tr>
                        <td>
                            <?php if (!empty($product['image'])): ?>
                                <img src="<?= upload($product['image']) ?>" alt="" style="width: 40px; height: 40px; object-fit: cover; border-radius: 4px;">
                            <?php else: ?>
                                <div style="width: 40px; height: 40px; background: var(--gray-200); border-radius: 4px; display: flex; align-items: center; justify-content: center; color: var(--gray-400);">
                                    <i data-feather="package" width="20" height="20"></i>
                                </div>
                            <?php endif; ?>
                        </td>
                        <td>
                            <strong><?= e($product['name']) ?></strong>
                            <?php if ($product['sku']): ?>
                                <br><small class="text-muted">SKU: <?= e($product['sku']) ?></small>
                            <?php endif; ?>
                        </td>
                        <td><?= e($product['category_name'] ?? 'Uncategorized') ?></td>
                        <td>
                            <?php if ($product['sale_price']): ?>
                                <span class="text-success"><?= formatPrice($product['sale_price']) ?></span>
                                <br><small class="text-muted"><s><?= formatPrice($product['price']) ?></s></small>
                            <?php else: ?>
                                <?= formatPrice($product['price']) ?>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($product['stock'] <= 0): ?>
                                <span class="badge badge-danger">Out of Stock</span>
                            <?php elseif ($product['stock'] <= 10): ?>
                                <span class="badge badge-warning"><?= $product['stock'] ?></span>
                            <?php else: ?>
                                <span class="badge badge-success"><?= $product['stock'] ?></span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php
                            $statusClass = [
                                'active' => 'badge-success',
                                'draft' => 'badge-secondary',
                                'out_of_stock' => 'badge-danger'
                            ][$product['status']] ?? 'badge-secondary';
                            ?>
                            <span class="badge <?= $statusClass ?>"><?= ucfirst($product['status']) ?></span>
                        </td>
                        <td class="actions">
                            <a href="<?= url('admin/products/edit?id=' . $product['id']) ?>" class="btn btn-sm btn-secondary"><i data-feather="edit-2" width="14" height="14"></i> Edit</a>
                            <form method="POST" action="<?= url('admin/products/delete') ?>" style="display: inline;" onsubmit="return confirmDelete('Delete this product?')">
                                <input type="hidden" name="_token" value="<?= csrfToken() ?>">
                                <input type="hidden" name="id" value="<?= $product['id'] ?>">
                                <button type="submit" class="btn btn-sm btn-danger"><i data-feather="trash-2" width="14" height="14"></i> Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <!-- Pagination -->
        <?php if ($products['last_page'] > 1): ?>
            <div class="pagination">
                <?php if ($products['current_page'] > 1): ?>
                    <a href="?page=<?= $products['current_page'] - 1 ?><?= !empty($filters['search']) ? '&search=' . urlencode($filters['search']) : '' ?><?= !empty($filters['category_id']) ? '&category=' . $filters['category_id'] : '' ?><?= !empty($filters['status']) ? '&status=' . $filters['status'] : '' ?>"><i data-feather="chevron-left" width="16" height="16"></i> Prev</a>
                <?php endif; ?>

                <?php for ($i = 1; $i <= $products['last_page']; $i++): ?>
                    <?php if ($i === $products['current_page']): ?>
                        <span class="active"><?= $i ?></span>
                    <?php else: ?>
                        <a href="?page=<?= $i ?><?= !empty($filters['search']) ? '&search=' . urlencode($filters['search']) : '' ?><?= !empty($filters['category_id']) ? '&category=' . $filters['category_id'] : '' ?><?= !empty($filters['status']) ? '&status=' . $filters['status'] : '' ?>"><?= $i ?></a>
                    <?php endif; ?>
                <?php endfor; ?>

                <?php if ($products['current_page'] < $products['last_page']): ?>
                    <a href="?page=<?= $products['current_page'] + 1 ?><?= !empty($filters['search']) ? '&search=' . urlencode($filters['search']) : '' ?><?= !empty($filters['category_id']) ? '&category=' . $filters['category_id'] : '' ?><?= !empty($filters['status']) ? '&status=' . $filters['status'] : '' ?>">Next <i data-feather="chevron-right" width="16" height="16"></i></a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    <?php else: ?>
        <div class="empty-state" style="padding: 3rem; display: flex; flex-direction: column; align-items: center;">
            <div class="empty-icon"><i data-feather="package" width="64" height="64"></i></div>
            <p>No products found</p>
            <a href="<?= url('admin/products/create') ?>" class="btn btn-primary mt-4"><i data-feather="plus"></i> Add Your First Product</a>
        </div>
    <?php endif; ?>
</div>