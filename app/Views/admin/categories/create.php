<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i data-feather="plus-circle" style="vertical-align: middle; margin-right: 5px;"></i> Create New Category</h3>
        <a href="<?= url('admin/categories') ?>" class="btn btn-sm btn-secondary">Back to List</a>
    </div>

    <form action="<?= url('admin/categories/store') ?>" method="POST" class="form-container">
        <input type="hidden" name="_token" value="<?= csrfToken() ?>">

        <div class="form-row">
            <div class="form-group col-md-12">
                <label class="form-label" for="name">Category Name <span class="text-danger">*</span></label>
                <input type="text" id="name" name="name" class="form-input" placeholder="e.g. Electronics, Fashion" required autofocus value="<?= e(flash('old')['name'] ?? '') ?>">
                <small class="form-hint">The name will be used to generate the URL slug automatically.</small>
            </div>
        </div>

        <div class="form-group">
            <label class="form-label" for="description">Description</label>
            <textarea id="description" name="description" class="form-input" rows="4" placeholder="Brief description of products in this category"><?= e(flash('old')['description'] ?? '') ?></textarea>
        </div>

        <div class="form-group">
            <label class="d-flex items-center gap-2 cursor-pointer">
                <input type="checkbox" name="is_active" value="1" <?= (flash('old') === null || isset(flash('old')['is_active'])) ? 'checked' : '' ?>>
                <span>Category is Active (Visible on storefront)</span>
            </label>
        </div>

        <div class="form-actions d-flex justify-end gap-3 mt-8">
            <a href="<?= url('admin/categories') ?>" class="btn btn-secondary">Cancel</a>
            <button type="submit" class="btn btn-primary">Create Category</button>
        </div>
    </form>
</div>

<style>
    .card {
        background: var(--bg-card);
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow-sm);
        border: 1px solid var(--border-color);
        overflow: hidden;
    }

    .card-header {
        padding: var(--spacing-6);
        border-bottom: 1px solid var(--border-color);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .form-container {
        padding: var(--spacing-8);
        max-width: 800px;
    }

    .form-row {
        display: grid;
        grid-template-columns: 1fr;
        gap: var(--spacing-6);
        margin-bottom: var(--spacing-6);
    }

    .form-hint {
        display: block;
        margin-top: var(--spacing-1);
        color: var(--text-muted);
        font-size: 0.875rem;
    }
</style>