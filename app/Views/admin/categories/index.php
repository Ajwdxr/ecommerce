<div class="data-table-container">
    <div class="data-table-header">
        <h3 class="data-table-title"><i data-feather="folder" style="vertical-align: middle; margin-right: 5px;"></i> Category List</h3>
        <a href="<?= url('admin/categories/create') ?>" class="btn btn-primary">
            <i data-feather="plus" style="width: 16px; height: 16px; margin-right: 5px;"></i> Add Category
        </a>
    </div>

    <?php if (!empty($categories)): ?>
        <table class="data-table">
            <thead>
                <tr>
                    <th width="80">ID</th>
                    <th>Category Name</th>
                    <th>Slug</th>
                    <th>Description</th>
                    <th>Status</th>
                    <th width="150">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($categories as $category): ?>
                    <tr>
                        <td>#<?= $category['id'] ?></td>
                        <td><strong><?= e($category['name']) ?></strong></td>
                        <td><code><?= e($category['slug']) ?></code></td>
                        <td><?= e($category['description'] ? substr($category['description'], 0, 50) . '...' : 'No description') ?></td>
                        <td>
                            <?php if ($category['is_active']): ?>
                                <span class="badge badge-success">Active</span>
                            <?php else: ?>
                                <span class="badge badge-danger">Inactive</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="d-flex gap-2">
                                <a href="<?= url('admin/categories/edit?id=' . $category['id']) ?>" class="btn btn-sm btn-secondary" title="Edit">
                                    <i data-feather="edit-2" style="width: 14px; height: 14px;"></i>
                                </a>
                                <form action="<?= url('admin/categories/delete') ?>" method="POST" onsubmit="return confirm('Are you sure you want to delete this category? This will fail if there are products assigned to it.')">
                                    <input type="hidden" name="_token" value="<?= csrfToken() ?>">
                                    <input type="hidden" name="id" value="<?= $category['id'] ?>">
                                    <button type="submit" class="btn btn-sm btn-danger" title="Delete">
                                        <i data-feather="trash-2" style="width: 14px; height: 14px;"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div class="empty-state" style="padding: 4rem 2rem; text-align: center;">
            <div class="empty-icon" style="margin-bottom: 1rem;"><i data-feather="folder-plus" width="48" height="48" style="color: var(--text-muted);"></i></div>
            <h4 style="margin-bottom: 0.5rem;">No categories found</h4>
            <p class="text-muted" style="margin-bottom: 1.5rem;">Start by creating your first product category.</p>
            <a href="<?= url('admin/categories/create') ?>" class="btn btn-primary">Add New Category</a>
        </div>
    <?php endif; ?>
</div>