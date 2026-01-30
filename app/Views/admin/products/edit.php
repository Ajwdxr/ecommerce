<!-- Edit Product Form -->
<div class="form-panel">
    <form action="<?= APP_URL ?>/admin/products/update" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="_token" value="<?= csrfToken() ?>">
        <input type="hidden" name="id" value="<?= $product['id'] ?>">

        <div class="form-row">
            <div class="form-group">
                <label class="form-label" for="name">Product Name *</label>
                <input type="text" id="name" name="name" class="form-input" required
                    value="<?= e($product['name']) ?>" placeholder="Enter product name">
            </div>

            <div class="form-group">
                <label class="form-label" for="sku">SKU</label>
                <input type="text" id="sku" name="sku" class="form-input"
                    value="<?= e($product['sku'] ?? '') ?>" placeholder="Stock Keeping Unit">
            </div>
        </div>

        <div class="form-group">
            <label class="form-label" for="short_description">Short Description</label>
            <input type="text" id="short_description" name="short_description" class="form-input"
                value="<?= e($product['short_description'] ?? '') ?>" placeholder="Brief product summary" maxlength="500">
        </div>

        <div class="form-group">
            <label class="form-label" for="description">Full Description</label>
            <textarea id="description" name="description" class="form-textarea" rows="5"
                placeholder="Detailed product description"><?= e($product['description'] ?? '') ?></textarea>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label class="form-label" for="price">Price (RM) *</label>
                <input type="number" id="price" name="price" class="form-input" required
                    value="<?= e($product['price']) ?>" placeholder="0.00" step="0.01" min="0">
            </div>

            <div class="form-group">
                <label class="form-label" for="sale_price">Sale Price (RM)</label>
                <input type="number" id="sale_price" name="sale_price" class="form-input"
                    value="<?= e($product['sale_price'] ?? '') ?>" placeholder="0.00" step="0.01" min="0">
            </div>

            <div class="form-group">
                <label class="form-label" for="cost_price">Cost Price (RM)</label>
                <input type="number" id="cost_price" name="cost_price" class="form-input"
                    value="<?= e($product['cost_price'] ?? '') ?>" placeholder="0.00" step="0.01" min="0">
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label class="form-label" for="stock">Stock Quantity *</label>
                <input type="number" id="stock" name="stock" class="form-input" required
                    value="<?= e($product['stock']) ?>" min="0">
            </div>

            <div class="form-group">
                <label class="form-label" for="weight">Weight (kg)</label>
                <input type="number" id="weight" name="weight" class="form-input"
                    value="<?= e($product['weight'] ?? '') ?>" placeholder="0.00" step="0.01" min="0">
            </div>

            <div class="form-group">
                <label class="form-label" for="category_id">Category</label>
                <select id="category_id" name="category_id" class="form-select">
                    <option value="">Select Category</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= $cat['id'] ?>" <?= $product['category_id'] == $cat['id'] ? 'selected' : '' ?>>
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
                    <option value="draft" <?= $product['status'] === 'draft' ? 'selected' : '' ?>>Draft</option>
                    <option value="active" <?= $product['status'] === 'active' ? 'selected' : '' ?>>Active</option>
                    <option value="out_of_stock" <?= $product['status'] === 'out_of_stock' ? 'selected' : '' ?>>Out of Stock</option>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">&nbsp;</label>
                <label class="d-flex items-center gap-2" style="padding-top: 12px;">
                    <input type="checkbox" name="is_featured" value="1" <?= $product['is_featured'] ? 'checked' : '' ?>>
                    <span>Featured Product</span>
                </label>
            </div>
        </div>

        <!-- Existing Images -->
        <?php if (!empty($images)): ?>
            <div class="form-group">
                <label class="form-label">Current Images</label>
                <div class="image-preview-grid">
                    <?php foreach ($images as $image): ?>
                        <div class="image-preview" id="image-<?= $image['id'] ?>">
                            <img src="<?= upload($image['image_url']) ?>" alt="">
                            <?php if ($image['is_primary']): ?>
                                <span class="badge badge-success" style="position: absolute; bottom: 4px; left: 4px;">Primary</span>
                            <?php endif; ?>
                            <button type="button" class="image-preview-remove" onclick="deleteImage(<?= $image['id'] ?>)">×</button>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        <div class="form-group">
            <label class="form-label">Add New Images</label>
            <div class="image-upload-area" onclick="document.getElementById('images').click()">
                <div class="image-upload-icon">📷</div>
                <p>Click to upload more images</p>
                <p class="text-muted text-sm">JPG, PNG, GIF (Max 5MB each)</p>
            </div>
            <input type="file" id="images" name="images[]" multiple accept="image/*" style="display: none;" onchange="previewImages(this)">
            <div class="image-preview-grid" id="imagePreview"></div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Update Product</button>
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
                `;
                    preview.appendChild(div);
                }
                reader.readAsDataURL(file);
            });
        }
    }

    function deleteImage(imageId) {
        if (!confirm('Delete this image?')) return;

        fetch('<?= APP_URL ?>/admin/products/delete-image', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '<?= csrfToken() ?>'
                },
                body: JSON.stringify({
                    image_id: imageId
                })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    document.getElementById('image-' + imageId)?.remove();
                } else {
                    alert(data.error || 'Failed to delete image');
                }
            });
    }
</script>