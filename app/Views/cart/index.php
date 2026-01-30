<?php $pageTitle = 'Shopping Cart - ' . APP_NAME; ?>
<div class="container">
    <h1 class="section-title mb-6">Shopping Cart</h1>

    <?php if (empty($cart['items'])): ?>
        <div class="empty-state">
            <div class="empty-icon"><i data-feather="shopping-cart" width="64" height="64"></i></div>
            <h3>Your cart is empty</h3>
            <p class="text-muted mb-6">Add some products to get started!</p>
            <a href="<?= url('products') ?>" class="btn btn-primary">Browse Products</a>
        </div>
    <?php else: ?>
        <div class="cart-layout">
            <div class="cart-items">
                <?php foreach ($cart['items'] as $item): ?>
                    <div class="cart-item" id="cart-item-<?= $item['product_id'] ?>">
                        <div class="cart-item-image">
                            <?php if ($item['image']): ?>
                                <img src="<?= upload($item['image']) ?>" alt="<?= e($item['name']) ?>">
                            <?php else: ?>
                                <div class="cart-item-placeholder"><i data-feather="package"></i></div>
                            <?php endif; ?>
                        </div>
                        <div class="cart-item-details">
                            <h3 class="cart-item-name">
                                <a href="<?= url('products/show?slug=' . e($item['slug'])) ?>"><?= e($item['name']) ?></a>
                            </h3>
                            <div class="cart-item-price">
                                <?php $price = $item['sale_price'] ?? $item['current_price']; ?>
                                <span class="price"><?= formatPrice($price) ?></span>
                                <?php if ($item['sale_price']): ?>
                                    <span class="price-original"><?= formatPrice($item['current_price']) ?></span>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="cart-item-quantity">
                            <form method="POST" action="<?= url('cart/update') ?>" class="quantity-form">
                                <input type="hidden" name="_token" value="<?= csrfToken() ?>">
                                <input type="hidden" name="product_id" value="<?= $item['product_id'] ?>">
                                <button type="button" class="qty-btn" onclick="updateQty(this, -1)">-</button>
                                <input type="number" name="quantity" value="<?= $item['quantity'] ?>" min="1" max="<?= $item['stock'] ?>" class="qty-input">
                                <button type="button" class="qty-btn" onclick="updateQty(this, 1)">+</button>
                            </form>
                        </div>
                        <div class="cart-item-subtotal">
                            <strong><?= formatPrice($price * $item['quantity']) ?></strong>
                        </div>
                        <div class="cart-item-remove">
                            <form method="POST" action="<?= url('cart/remove') ?>">
                                <input type="hidden" name="_token" value="<?= csrfToken() ?>">
                                <input type="hidden" name="product_id" value="<?= $item['product_id'] ?>">
                                <button type="submit" class="btn-remove" title="Remove"><i data-feather="trash-2" width="18" height="18"></i></button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="cart-summary">
                <div class="summary-card">
                    <h3>Order Summary</h3>
                    <div class="summary-row">
                        <span>Subtotal (<?= $cart['total_quantity'] ?> items)</span>
                        <span><?= formatPrice($cart['subtotal']) ?></span>
                    </div>
                    <div class="summary-row">
                        <span>Shipping</span>
                        <span><?= $cart['subtotal'] >= 100 ? 'FREE' : formatPrice(10) ?></span>
                    </div>
                    <?php if ($cart['subtotal'] < 100): ?>
                        <div class="free-shipping-notice">
                            Add <?= formatPrice(100 - $cart['subtotal']) ?> more for free shipping!
                        </div>
                    <?php endif; ?>
                    <hr>
                    <div class="summary-row total">
                        <span>Total</span>
                        <span><?= formatPrice($cart['subtotal'] + ($cart['subtotal'] >= 100 ? 0 : 10)) ?></span>
                    </div>
                    <a href="<?= url('checkout') ?>" class="btn btn-primary btn-lg w-full mt-4">
                        Proceed to Checkout
                    </a>
                    <a href="<?= url('products') ?>" class="btn btn-secondary w-full mt-2">
                        Continue Shopping
                    </a>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<style>
    .cart-layout {
        display: grid;
        grid-template-columns: 1fr 350px;
        gap: var(--spacing-6);
        align-items: start;
    }

    .cart-items {
        background: var(--white);
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow);
    }

    .cart-item {
        display: grid;
        grid-template-columns: 100px 1fr auto auto auto;
        gap: var(--spacing-4);
        align-items: center;
        padding: var(--spacing-4);
        border-bottom: 1px solid var(--gray-100);
    }

    .cart-item:last-child {
        border-bottom: none;
    }

    .cart-item-image img,
    .cart-item-placeholder {
        width: 100px;
        height: 100px;
        object-fit: cover;
        border-radius: var(--radius);
    }

    .cart-item-placeholder {
        background: var(--gray-100);
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--gray-400);
    }

    .cart-item-name a {
        color: var(--gray-900);
        font-weight: 600;
    }

    .cart-item-name a:hover {
        color: var(--primary);
    }

    .cart-item-price .price {
        font-weight: 600;
        color: var(--primary);
    }

    .cart-item-price .price-original {
        color: var(--gray-400);
        text-decoration: line-through;
        font-size: var(--font-size-sm);
        margin-left: var(--spacing-2);
    }

    .quantity-form {
        display: flex;
        align-items: center;
        background: var(--gray-100);
        border-radius: var(--radius);
        overflow: hidden;
    }

    .qty-btn {
        width: 36px;
        height: 36px;
        border: none;
        background: none;
        cursor: pointer;
        font-size: var(--font-size-lg);
        color: var(--gray-600);
    }

    .qty-btn:hover {
        background: var(--gray-200);
    }

    .qty-input {
        width: 50px;
        text-align: center;
        border: none;
        background: none;
        font-weight: 600;
    }

    .btn-remove {
        width: 36px;
        height: 36px;
        border: none;
        background: var(--gray-100);
        color: var(--gray-500);
        border-radius: var(--radius-full);
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all var(--transition);
    }

    .btn-remove:hover {
        background: var(--error);
        color: var(--white);
    }

    .summary-card {
        background: var(--white);
        border-radius: var(--radius-lg);
        padding: var(--spacing-6);
        box-shadow: var(--shadow);
        position: sticky;
        top: 100px;
    }

    .summary-card h3 {
        font-size: var(--font-size-lg);
        margin-bottom: var(--spacing-4);
    }

    .summary-row {
        display: flex;
        justify-content: space-between;
        padding: var(--spacing-2) 0;
    }

    .summary-row.total {
        font-size: var(--font-size-xl);
        font-weight: 700;
        color: var(--gray-900);
    }

    .summary-card hr {
        border: none;
        border-top: 1px solid var(--gray-200);
        margin: var(--spacing-4) 0;
    }

    .free-shipping-notice {
        background: rgba(16, 185, 129, 0.1);
        color: var(--success);
        padding: var(--spacing-3);
        border-radius: var(--radius);
        font-size: var(--font-size-sm);
        text-align: center;
        margin-top: var(--spacing-3);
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
        .cart-layout {
            grid-template-columns: 1fr;
        }

        .cart-item {
            grid-template-columns: 80px 1fr;
            gap: var(--spacing-3);
        }

        .cart-item-quantity,
        .cart-item-subtotal,
        .cart-item-remove {
            grid-column: 2;
        }
    }
</style>

<script>
    function updateQty(btn, delta) {
        const form = btn.closest('.quantity-form');
        const input = form.querySelector('.qty-input');
        const max = parseInt(input.max);
        let value = parseInt(input.value) + delta;

        if (value < 1) value = 1;
        if (value > max) value = max;

        input.value = value;
        form.submit();
    }
</script>