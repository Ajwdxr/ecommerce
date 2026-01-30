<?php $old = flash('old') ?? []; ?>
<!-- Create Product Form -->
<div class="form-panel">
    <form action="<?= APP_URL ?>/admin/products/store" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="_token" value="<?= csrfToken() ?>">

        <div class="form-row">
            <div class="form-group">
                <label class="form-label" for="name">Product Name *</label>
                <input type="text" id="name" name="name" class="form-input" required
                    value="<?= e($old['name'] ?? '') ?>" placeholder="Enter product name">
            </div>

            <div class="form-group">
                <label class="form-label" for="sku">SKU</label>
                <input type="text" id="sku" name="sku" class="form-input"
                    value="<?= e($old['sku'] ?? '') ?>" placeholder="Stock Keeping Unit">
            </div>
        </div>

        <div class="form-group">
            <label class="form-label" for="short_description">Short Description</label>
            <input type="text" id="short_description" name="short_description" class="form-input"
                value="<?= e($old['short_description'] ?? '') ?>" placeholder="Brief product summary" maxlength="500">
        </div>

        <div class="form-group">
            <label class="form-label" for="description">Full Description</label>
            <textarea id="description" name="description" class="form-textarea" rows="5"
                placeholder="Detailed product description"><?= e($old['description'] ?? '') ?></textarea>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label class="form-label" for="price">Price (RM) *</label>
                <input type="number" id="price" name="price" class="form-input" required
                    value="<?= e($old['price'] ?? '') ?>" placeholder="0.00" step="0.01" min="0">
            </div>

            <div class="form-group">
                <label class="form-label" for="sale_price">Sale Price (RM)</label>
                <input type="number" id="sale_price" name="sale_price" class="form-input"
                    value="<?= e($old['sale_price'] ?? '') ?>" placeholder="0.00" step="0.01" min="0">
            </div>

            <div class="form-group">
                <label class="form-label" for="cost_price">Cost Price (RM)</label>
                <input type="number" id="cost_price" name="cost_price" class="form-input"
                    value="<?= e($old['cost_price'] ?? '') ?>" placeholder="0.00" step="0.01" min="0">
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label class="form-label" for="stock">Stock Quantity *</label>
                <input type="number" id="stock" name="stock" class="form-input" required
                    value="<?= e($old['stock'] ?? '0') ?>" min="0">
            </div>

            <div class="form-group">
                <label class="form-label" for="weight">Weight (kg)</label>
                <input type="number" id="weight" name="weight" class="form-input"
                    value="<?= e($old['weight'] ?? '') ?>" placeholder="0.00" step="0.01" min="0">
            </div>

            <div class="form-group">
                <label class="form-label" for="category_id">Category</label>
                <select id="category_id" name="category_id" class="form-select">
                    <option value="">Select Category</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= $cat['id'] ?>" <?= ($old['category_id'] ?? '') == $cat['id'] ? 'selected' : '' ?>>
                            <?= e($cat['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label class="form-label" for="status">Status</label>
                <select id="status" name="status" class="form-select">
                    <option value="draft" <?= ($old['status'] ?? '') === 'draft' ? 'selected' : '' ?>>Draft</option>
                    <option value="active" <?= ($old['status'] ?? '') === 'active' ? 'selected' : '' ?>>Active</option>
                    <option value="out_of_stock" <?= ($old['status'] ?? '') === 'out_of_stock' ? 'selected' : '' ?>>Out of Stock</option>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">&nbsp;</label>
                <label class="d-flex items-center gap-2" style="padding-top: 12px;">
                    <input type="checkbox" name="is_featured" value="1" <?= !empty($old['is_featured']) ? 'checked' : '' ?>>
                    <span>Featured Product</span>
                </label>
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">Product Images</label>
            <div class="image-upload-area" onclick="document.getElementById('images').click()">
                <div class="image-upload-icon">📷</div>
                <p>Click to upload images</p>
                <p class="text-muted text-sm">JPG, PNG, GIF (Max 5MB each)</p>
            </div>
            <input type="file" id="images" name="images[]" multiple accept="image/*" style="display: none;" onchange="previewImages(this)">
            <div class="image-preview-grid" id="imagePreview"></div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Create Product</button>
            <a href="<?= APP_URL ?>/admin/products" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>

<script>
    function previewImages(input) {
        const preview = document.getElementById('imagePreview');
        preview.innerHTML = '';

        if (input.files) {
            Array.from(input.files).forEach((file, index) => {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const div = document.createElement('div');
                    div.className = 'image-preview';
                    div.innerHTML = `
                    <img src="${e.target.result}" alt="Preview">
                    <button type="button" class="image-preview-remove" onclick="removePreview(${index})">×</button>
                `;
                    preview.appendChild(div);
                }
                reader.readAsDataURL(file);
            });
        }
    }

    function removePreview(index) {
        // Note: Can't truly remove file from input, just visual feedback
        document.querySelectorAll('.image-preview')[index]?.remove();
    }
</script>