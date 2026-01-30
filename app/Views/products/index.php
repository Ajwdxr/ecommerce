<?php $pageTitle = ($pageTitle ?? 'Products') . ' - ' . APP_NAME; ?>
<div class="container">
    <div class="products-page">
        <!-- Sidebar Filters -->
        <aside class="products-sidebar">
            <form method="GET" class="filter-form">
                <?php if (!empty($filters['search'])): ?>
                    <input type="hidden" name="search" value="<?= e($filters['search']) ?>">
                <?php endif; ?>

                <div class="filter-section">
                    <h4>Categories</h4>
                    <ul class="category-list">
                        <li>
                            <a href="<?= url('products') ?>" class="<?= empty($currentCategory) ? 'active' : '' ?>">
                                All Products
                            </a>
                        </li>
                        <?php foreach ($categories as $cat): ?>
                            <li>
                                <a href="<?= url('products/category?slug=' . e($cat['slug'])) ?>"
                                    class="<?= ($currentCategory['id'] ?? null) == $cat['id'] ? 'active' : '' ?>">
                                    <?= e($cat['name']) ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <div class="filter-section">
                    <h4>Price Range</h4>
                    <div class="price-inputs">
                        <input type="number" name="min_price" placeholder="Min"
                            value="<?= e($filters['min_price'] ?? '') ?>" class="form-input">
                        <span>-</span>
                        <input type="number" name="max_price" placeholder="Max"
                            value="<?= e($filters['max_price'] ?? '') ?>" class="form-input">
                    </div>
                    <button type="submit" class="btn btn-secondary btn-sm w-full mt-2">Apply</button>
                </div>
            </form>
        </aside>

        <!-- Products Grid -->
        <main class="products-main">
            <div class="products-header">
                <div class="products-count">
                    <?php if (!empty($currentCategory)): ?>
                        <h1><?= e($currentCategory['name']) ?></h1>
                    <?php elseif (!empty($filters['search'])): ?>
                        <h1>Search: "<?= e($filters['search']) ?>"</h1>
                    <?php else: ?>
                        <h1>All Products</h1>
                    <?php endif; ?>
                    <p class="text-muted"><?= number_format($products['total']) ?> products</p>
                </div>

                <div class="products-sort">
                    <select onchange="window.location.href=this.value" class="form-select">
                        <option value="?sort=newest" <?= ($filters['sort'] ?? '') === 'newest' ? 'selected' : '' ?>>Newest</option>
                        <option value="?sort=price_low" <?= ($filters['sort'] ?? '') === 'price_low' ? 'selected' : '' ?>>Price: Low to High</option>
                        <option value="?sort=price_high" <?= ($filters['sort'] ?? '') === 'price_high' ? 'selected' : '' ?>>Price: High to Low</option>
                        <option value="?sort=name" <?= ($filters['sort'] ?? '') === 'name' ? 'selected' : '' ?>>Name A-Z</option>
                    </select>
                </div>
            </div>

            <?php if (empty($products['data'])): ?>
                <div class="empty-state">
                    <div class="empty-icon"><i data-feather="search" width="64" height="64"></i></div>
                    <h3>No products found</h3>
                    <p class="text-muted">Try adjusting your filters or search terms</p>
                </div>
            <?php else: ?>
                <div class="product-grid">
                    <?php foreach ($products['data'] as $product): ?>
                        <div class="product-card">
                            <a href="<?= url('products/show?slug=' . e($product['slug'])) ?>" class="product-image">
                                <?php if (!empty($product['sale_price'])): ?>
                                    <span class="product-badge">Sale</span>
                                <?php endif; ?>
                                <?php if ($product['stock'] <= 0): ?>
                                    <span class="product-badge badge-sold">Sold Out</span>
                                <?php endif; ?>
                                <img src="<?= $product['image'] ? upload($product['image']) : asset('images/placeholder.png') ?>"
                                    alt="<?= e($product['name']) ?>">
                            </a>
                            <div class="product-info">
                                <span class="product-category"><?= e($product['category_name'] ?? 'Uncategorized') ?></span>
                                <h3 class="product-name">
                                    <a href="<?= url('products/show?slug=' . e($product['slug'])) ?>">
                                        <?= e($product['name']) ?>
                                    </a>
                                </h3>
                                <div class="product-price">
                                    <?php if (!empty($product['sale_price'])): ?>
                                        <span class="price-current"><?= formatPrice($product['sale_price']) ?></span>
                                        <span class="price-original"><?= formatPrice($product['price']) ?></span>
                                    <?php else: ?>
                                        <span class="price-current"><?= formatPrice($product['price']) ?></span>
                                    <?php endif; ?>
                                </div>
                                <?php if ($product['stock'] > 0): ?>
                                    <form method="POST" action="<?= url('cart/add') ?>" class="add-to-cart-form">
                                        <input type="hidden" name="_token" value="<?= csrfToken() ?>">
                                        <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                                        <button type="submit" class="btn btn-primary btn-sm w-full"><i data-feather="shopping-cart" width="16" height="16"></i> Add to Cart</button>
                                    </form>
                                <?php else: ?>
                                    <button class="btn btn-secondary btn-sm w-full" disabled>Out of Stock</button>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Pagination -->
                <?php if ($products['last_page'] > 1): ?>
                    <div class="pagination">
                        <?php if ($products['current_page'] > 1): ?>
                            <a href="?page=<?= $products['current_page'] - 1 ?>"><i data-feather="chevron-left" width="16" height="16"></i> Prev</a>
                        <?php endif; ?>

                        <?php for ($i = max(1, $products['current_page'] - 2); $i <= min($products['last_page'], $products['current_page'] + 2); $i++): ?>
                            <?php if ($i === $products['current_page']): ?>
                                <span class="active"><?= $i ?></span>
                            <?php else: ?>
                                <a href="?page=<?= $i ?>"><?= $i ?></a>
                            <?php endif; ?>
                        <?php endfor; ?>

                        <?php if ($products['current_page'] < $products['last_page']): ?>
                            <a href="?page=<?= $products['current_page'] + 1 ?>">Next <i data-feather="chevron-right" width="16" height="16"></i></a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        </main>
    </div>
</div>

<style>
    .products-page {
        display: grid;
        grid-template-columns: 250px 1fr;
        gap: var(--spacing-6);
    }

    .products-sidebar {
        position: sticky;
        top: 100px;
        background: var(--white);
        border-radius: var(--radius-lg);
        padding: var(--spacing-6);
        box-shadow: var(--shadow);
        height: fit-content;
    }

    .filter-section {
        margin-bottom: var(--spacing-6);
    }

    .filter-section h4 {
        margin-bottom: var(--spacing-3);
        font-size: var(--font-size-sm);
        text-transform: uppercase;
        color: var(--gray-500);
    }

    .category-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .category-list li {
        margin-bottom: var(--spacing-1);
    }

    .category-list a {
        display: block;
        padding: var(--spacing-2) var(--spacing-3);
        border-radius: var(--radius);
        color: var(--gray-700);
    }

    .category-list a:hover,
    .category-list a.active {
        background: var(--primary);
        color: var(--white);
    }

    .price-inputs {
        display: flex;
        align-items: center;
        gap: var(--spacing-2);
    }

    .price-inputs .form-input {
        width: 80px;
        padding: var(--spacing-2);
    }

    .products-main {
        min-height: 400px;
    }

    .products-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: var(--spacing-6);
    }

    .products-header h1 {
        font-size: var(--font-size-2xl);
        margin-bottom: var(--spacing-1);
    }

    .product-badge.badge-sold {
        background: var(--gray-800);
    }

    .pagination {
        display: flex;
        justify-content: center;
        gap: var(--spacing-2);
        margin-top: var(--spacing-8);
    }

    .pagination a,
    .pagination span {
        padding: var(--spacing-2) var(--spacing-4);
        border-radius: var(--radius);
        color: var(--gray-600);
        display: flex;
        align-items: center;
        gap: var(--spacing-1);
    }

    .pagination a:hover {
        background: var(--gray-100);
    }

    .pagination .active {
        background: var(--primary);
        color: var(--white);
    }

    .empty-state {
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        padding: var(--spacing-16);
        background: var(--white);
        border-radius: var(--radius-lg);
        gap: var(--spacing-4);
    }

    .empty-icon {
        color: var(--gray-300);
    }

    @media (max-width: 768px) {
        .products-page {
            grid-template-columns: 1fr;
        }

        .products-sidebar {
            position: static;
        }

        .products-header {
            flex-direction: column;
            align-items: flex-start;
            gap: var(--spacing-4);
        }
    }
</style>