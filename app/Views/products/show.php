<?php $pageTitle = e($product['name']) . ' - ' . APP_NAME; ?>
<div class="container">
    <div class="breadcrumb mb-4">
        <a href="<?= url() ?>">Home</a>
        <span>/</span>
        <a href="<?= url('products') ?>">Products</a>
        <?php if ($product['category_name']): ?>
            <span>/</span>
            <a href="<?= url('products/category?slug=' . e($product['category_slug'] ?? '')) ?>"><?= e($product['category_name']) ?></a>
        <?php endif; ?>
        <span>/</span>
        <span><?= e($product['name']) ?></span>
    </div>

    <div class="product-detail">
        <div class="product-gallery">
            <div class="main-image">
                <?php $mainImage = $images[0]['image_url'] ?? null; ?>
                <img id="mainProductImage"
                    src="<?= $mainImage ? upload($mainImage) : asset('images/placeholder.png') ?>"
                    alt="<?= e($product['name']) ?>">
            </div>
            <?php if (count($images) > 1): ?>
                <div class="thumbnail-grid">
                    <?php foreach ($images as $img): ?>
                        <div class="thumbnail" onclick="changeImage('<?= upload($img['image_url']) ?>')">
                            <img src="<?= upload($img['image_url']) ?>" alt="">
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <div class="product-info-detail">
            <span class="product-category"><?= e($product['category_name'] ?? 'Uncategorized') ?></span>
            <h1 class="product-title"><?= e($product['name']) ?></h1>

            <?php if ($product['sku']): ?>
                <p class="product-sku text-muted">SKU: <?= e($product['sku']) ?></p>
            <?php endif; ?>

            <div class="product-price-detail">
                <?php if (!empty($product['sale_price'])): ?>
                    <span class="price-current"><?= formatPrice($product['sale_price']) ?></span>
                    <span class="price-original"><?= formatPrice($product['price']) ?></span>
                    <?php
                    $discount = round((($product['price'] - $product['sale_price']) / $product['price']) * 100);
                    ?>
                    <span class="discount-badge">-<?= $discount ?>%</span>
                <?php else: ?>
                    <span class="price-current"><?= formatPrice($product['price']) ?></span>
                <?php endif; ?>
            </div>

            <div class="stock-status mb-4">
                <?php if ($product['stock'] > 10): ?>
                    <span class="in-stock"><i data-feather="check-circle" width="16" height="16" style="vertical-align: middle;"></i> In Stock</span>
                <?php elseif ($product['stock'] > 0): ?>
                    <span class="low-stock"><i data-feather="alert-triangle" width="16" height="16" style="vertical-align: middle;"></i> Only <?= $product['stock'] ?> left</span>
                <?php else: ?>
                    <span class="out-of-stock"><i data-feather="slash" width="16" height="16" style="vertical-align: middle;"></i> Out of Stock</span>
                <?php endif; ?>
            </div>

            <?php if ($product['short_description']): ?>
                <p class="short-description"><?= e($product['short_description']) ?></p>
            <?php endif; ?>

            <?php if ($product['stock'] > 0): ?>
                <form method="POST" action="<?= url('cart/add') ?>" class="add-to-cart-form">
                    <input type="hidden" name="_token" value="<?= csrfToken() ?>">
                    <input type="hidden" name="product_id" value="<?= $product['id'] ?>">

                    <div class="quantity-selector">
                        <label>Quantity:</label>
                        <div class="qty-controls">
                            <button type="button" class="qty-btn" onclick="changeQty(-1)">-</button>
                            <input type="number" name="quantity" id="qty" value="1" min="1" max="<?= $product['stock'] ?>">
                            <button type="button" class="qty-btn" onclick="changeQty(1)">+</button>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg">
                        <i data-feather="shopping-cart"></i> Add to Cart
                    </button>
                </form>
            <?php else: ?>
                <button class="btn btn-secondary btn-lg" disabled>Out of Stock</button>
            <?php endif; ?>

            <?php if ($product['description']): ?>
                <div class="product-description mt-8">
                    <h3>Description</h3>
                    <div class="description-content">
                        <?= nl2br(e($product['description'])) ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Related Products -->
    <?php if (!empty($relatedProducts)): ?>
        <div class="related-products mt-12">
            <h2 class="section-title">Related Products</h2>
            <div class="product-grid">
                <?php foreach (array_slice($relatedProducts, 0, 4) as $related): ?>
                    <div class="product-card">
                        <a href="<?= url('products/show?slug=' . e($related['slug'])) ?>" class="product-image">
                            <img src="<?= $related['image'] ? upload($related['image']) : asset('images/placeholder.png') ?>"
                                alt="<?= e($related['name']) ?>">
                        </a>
                        <div class="product-info">
                            <h3 class="product-name">
                                <a href="<?= url('products/show?slug=' . e($related['slug'])) ?>">
                                    <?= e($related['name']) ?>
                                </a>
                            </h3>
                            <div class="product-price">
                                <?php if (!empty($related['sale_price'])): ?>
                                    <span class="price-current"><?= formatPrice($related['sale_price']) ?></span>
                                    <span class="price-original"><?= formatPrice($related['price']) ?></span>
                                <?php else: ?>
                                    <span class="price-current"><?= formatPrice($related['price']) ?></span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>
</div>

<style>
    .breadcrumb {
        display: flex;
        align-items: center;
        gap: var(--spacing-2);
        font-size: var(--font-size-sm);
        color: var(--gray-500);
    }

    .breadcrumb a {
        color: var(--gray-500);
    }

    .breadcrumb a:hover {
        color: var(--primary);
    }

    .product-detail {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: var(--spacing-8);
        background: var(--white);
        border-radius: var(--radius-xl);
        padding: var(--spacing-8);
        box-shadow: var(--shadow);
    }

    .main-image {
        background: var(--gray-50);
        border-radius: var(--radius-lg);
        overflow: hidden;
    }

    .main-image img {
        width: 100%;
        height: 400px;
        object-fit: contain;
    }

    .thumbnail-grid {
        display: flex;
        gap: var(--spacing-3);
        margin-top: var(--spacing-4);
    }

    .thumbnail {
        width: 80px;
        height: 80px;
        border-radius: var(--radius);
        overflow: hidden;
        cursor: pointer;
        border: 2px solid transparent;
        transition: all var(--transition);
    }

    .thumbnail:hover {
        border-color: var(--primary);
    }

    .thumbnail img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .product-title {
        font-size: var(--font-size-3xl);
        font-weight: 700;
        margin: var(--spacing-2) 0;
    }

    .product-price-detail {
        display: flex;
        align-items: center;
        gap: var(--spacing-3);
        margin: var(--spacing-4) 0;
    }

    .product-price-detail .price-current {
        font-size: var(--font-size-3xl);
        font-weight: 700;
        color: var(--primary);
    }

    .product-price-detail .price-original {
        font-size: var(--font-size-xl);
        color: var(--gray-400);
        text-decoration: line-through;
    }

    .discount-badge {
        background: var(--error);
        color: var(--white);
        padding: var(--spacing-1) var(--spacing-2);
        border-radius: var(--radius);
        font-size: var(--font-size-sm);
        font-weight: 600;
    }

    .stock-status span {
        padding: var(--spacing-2) var(--spacing-4);
        border-radius: var(--radius);
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        gap: var(--spacing-2);
    }

    .in-stock {
        background: rgba(16, 185, 129, 0.1);
        color: var(--success);
    }

    .low-stock {
        background: rgba(245, 158, 11, 0.1);
        color: var(--warning);
    }

    .out-of-stock {
        background: rgba(239, 68, 68, 0.1);
        color: var(--error);
    }

    .short-description {
        color: var(--gray-600);
        line-height: 1.6;
        margin: var(--spacing-4) 0;
    }

    .quantity-selector {
        display: flex;
        align-items: center;
        gap: var(--spacing-4);
        margin-bottom: var(--spacing-4);
    }

    .qty-controls {
        display: flex;
        align-items: center;
        background: var(--gray-100);
        border-radius: var(--radius);
        overflow: hidden;
    }

    .qty-controls .qty-btn {
        width: 44px;
        height: 44px;
        border: none;
        background: none;
        cursor: pointer;
        font-size: var(--font-size-lg);
    }

    .qty-controls .qty-btn:hover {
        background: var(--gray-200);
    }

    .qty-controls input {
        width: 60px;
        text-align: center;
        border: none;
        background: none;
        font-size: var(--font-size-lg);
        font-weight: 600;
    }

    .product-description h3 {
        margin-bottom: var(--spacing-4);
    }

    .description-content {
        color: var(--gray-600);
        line-height: 1.8;
    }

    .related-products {
        padding-top: var(--spacing-8);
    }

    @media (max-width: 768px) {
        .product-detail {
            grid-template-columns: 1fr;
            padding: var(--spacing-4);
        }

        .main-image img {
            height: 300px;
        }

        .product-title {
            font-size: var(--font-size-2xl);
        }
    }
</style>

<script>
    function changeImage(src) {
        document.getElementById('mainProductImage').src = src;
    }

    function changeQty(delta) {
        const input = document.getElementById('qty');
        const max = parseInt(input.max);
        let value = parseInt(input.value) + delta;

        if (value < 1) value = 1;
        if (value > max) value = max;

        input.value = value;
    }
</script>