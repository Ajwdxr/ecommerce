<?php $pageTitle = APP_NAME . ' - Your One-Stop Shop'; ?>
<div class="container">
    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <h1 class="hero-title">Welcome to <span class="text-primary"><?= e(APP_NAME) ?></span></h1>
            <p class="hero-subtitle">Discover amazing products at unbeatable prices. Start shopping today!</p>
            <div class="hero-actions">
                <a href="<?= url('products') ?>" class="btn btn-primary btn-lg">Shop Now</a>
                <a href="#featured" class="btn btn-outline btn-lg">View Featured</a>
            </div>
        </div>
    </section>

    <!-- Featured Products -->
    <section id="featured" class="section">
        <div class="section-header">
            <h2 class="section-title">Featured Products</h2>
            <a href="<?= url('products') ?>" class="btn btn-secondary">View All</a>
        </div>

        <?php if (empty($featuredProducts)): ?>
            <div class="empty-state">
                <div class="empty-icon"><i data-feather="package" width="64" height="64"></i></div>
                <p>No products available yet. Check back soon!</p>
            </div>
        <?php else: ?>
            <div class="product-grid">
                <?php foreach ($featuredProducts as $product): ?>
                    <div class="product-card">
                        <div class="product-image">
                            <?php if (!empty($product['sale_price'])): ?>
                                <span class="product-badge">Sale</span>
                            <?php endif; ?>
                            <img src="<?= $product['image'] ? upload($product['image']) : asset('images/placeholder.png') ?>"
                                alt="<?= e($product['name']) ?>">
                        </div>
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
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>

    <!-- Categories -->
    <?php if (!empty($categories)): ?>
        <section class="section">
            <div class="section-header">
                <h2 class="section-title">Shop by Category</h2>
            </div>
            <div class="category-grid">
                <?php foreach ($categories as $category): ?>
                    <a href="<?= url('products/category?slug=' . e($category['slug'])) ?>" class="category-card">
                        <span class="category-icon"><i data-feather="folder"></i></span>
                        <span class="category-name"><?= e($category['name']) ?></span>
                    </a>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>
</div>

<style>
    /* Hero */
    .hero {
        text-align: center;
        padding: var(--spacing-16) 0;
        background: var(--gradient-primary);
        border-radius: var(--radius-xl);
        margin-bottom: var(--spacing-12);
        color: var(--white);
    }

    .hero-title {
        font-size: var(--font-size-4xl);
        font-weight: 700;
        margin-bottom: var(--spacing-4);
    }

    .hero-title .text-primary {
        color: var(--white);
        text-decoration: underline;
        text-decoration-color: rgba(255, 255, 255, 0.5);
    }

    .hero-subtitle {
        font-size: var(--font-size-lg);
        opacity: 0.9;
        margin-bottom: var(--spacing-8);
        max-width: 500px;
        margin-left: auto;
        margin-right: auto;
    }

    .hero-actions {
        display: flex;
        gap: var(--spacing-4);
        justify-content: center;
        flex-wrap: wrap;
    }

    .hero .btn-primary {
        background: var(--white);
        color: var(--primary);
    }

    .hero .btn-outline {
        border-color: var(--white);
        color: var(--white);
    }

    /* Section */
    .section {
        margin-bottom: var(--spacing-12);
    }

    .section-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: var(--spacing-6);
    }

    .section-title {
        font-size: var(--font-size-2xl);
        font-weight: 700;
        color: var(--gray-900);
    }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: var(--spacing-16);
        background: var(--white);
        border-radius: var(--radius-lg);
        color: var(--gray-500);
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: var(--spacing-4);
    }

    .empty-icon {
        color: var(--gray-300);
    }

    /* Category Grid */
    .category-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
        gap: var(--spacing-4);
    }

    .category-card {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: var(--spacing-2);
        padding: var(--spacing-6);
        background: var(--white);
        border-radius: var(--radius-lg);
        color: var(--gray-700);
        text-decoration: none;
        transition: all var(--transition);
        box-shadow: var(--shadow);
    }

    .category-card:hover {
        transform: translateY(-3px);
        box-shadow: var(--shadow-lg);
        color: var(--primary);
    }

    .category-icon {
        color: var(--primary);
    }

    .category-name {
        font-weight: 500;
    }

    @media (max-width: 768px) {
        .hero-title {
            font-size: var(--font-size-2xl);
        }

        .hero {
            padding: var(--spacing-10) var(--spacing-4);
        }
    }
</style>