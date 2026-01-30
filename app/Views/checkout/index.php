<?php
$pageTitle = 'Checkout - ' . APP_NAME;
$old = flash('old') ?? [];
?>
<div class="container">
    <h1 class="section-title mb-6">Checkout</h1>

    <form action="<?= url('checkout/process') ?>" method="POST">
        <input type="hidden" name="_token" value="<?= csrfToken() ?>">

        <div class="checkout-layout">
            <div class="checkout-form">
                <!-- Shipping Information -->
                <div class="form-panel">
                    <div class="form-panel-header">
                        <h3 class="form-panel-title"><i data-feather="map-pin" width="20" height="20" style="vertical-align: middle; margin-right: 5px;"></i> Shipping Information</h3>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Full Name *</label>
                            <input type="text" name="shipping_name" class="form-input" required
                                value="<?= e($old['shipping_name'] ?? $user['name'] ?? '') ?>"
                                placeholder="Recipient's full name">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Phone Number *</label>
                            <input type="tel" name="shipping_phone" class="form-input" required
                                value="<?= e($old['shipping_phone'] ?? '') ?>"
                                placeholder="+60123456789">
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Address *</label>
                        <textarea name="shipping_address" class="form-textarea" required rows="3"
                            placeholder="Street address, unit number, etc."><?= e($old['shipping_address'] ?? '') ?></textarea>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">City *</label>
                            <input type="text" name="shipping_city" class="form-input" required
                                value="<?= e($old['shipping_city'] ?? '') ?>"
                                placeholder="City">
                        </div>
                        <div class="form-group">
                            <label class="form-label">State *</label>
                            <select name="shipping_state" class="form-select" required>
                                <option value="">Select State</option>
                                <option value="Johor" <?= ($old['shipping_state'] ?? '') === 'Johor' ? 'selected' : '' ?>>Johor</option>
                                <option value="Kedah" <?= ($old['shipping_state'] ?? '') === 'Kedah' ? 'selected' : '' ?>>Kedah</option>
                                <option value="Kelantan" <?= ($old['shipping_state'] ?? '') === 'Kelantan' ? 'selected' : '' ?>>Kelantan</option>
                                <option value="Melaka" <?= ($old['shipping_state'] ?? '') === 'Melaka' ? 'selected' : '' ?>>Melaka</option>
                                <option value="Negeri Sembilan" <?= ($old['shipping_state'] ?? '') === 'Negeri Sembilan' ? 'selected' : '' ?>>Negeri Sembilan</option>
                                <option value="Pahang" <?= ($old['shipping_state'] ?? '') === 'Pahang' ? 'selected' : '' ?>>Pahang</option>
                                <option value="Penang" <?= ($old['shipping_state'] ?? '') === 'Penang' ? 'selected' : '' ?>>Penang</option>
                                <option value="Perak" <?= ($old['shipping_state'] ?? '') === 'Perak' ? 'selected' : '' ?>>Perak</option>
                                <option value="Perlis" <?= ($old['shipping_state'] ?? '') === 'Perlis' ? 'selected' : '' ?>>Perlis</option>
                                <option value="Sabah" <?= ($old['shipping_state'] ?? '') === 'Sabah' ? 'selected' : '' ?>>Sabah</option>
                                <option value="Sarawak" <?= ($old['shipping_state'] ?? '') === 'Sarawak' ? 'selected' : '' ?>>Sarawak</option>
                                <option value="Selangor" <?= ($old['shipping_state'] ?? '') === 'Selangor' ? 'selected' : '' ?>>Selangor</option>
                                <option value="Terengganu" <?= ($old['shipping_state'] ?? '') === 'Terengganu' ? 'selected' : '' ?>>Terengganu</option>
                                <option value="Kuala Lumpur" <?= ($old['shipping_state'] ?? '') === 'Kuala Lumpur' ? 'selected' : '' ?>>Kuala Lumpur</option>
                                <option value="Labuan" <?= ($old['shipping_state'] ?? '') === 'Labuan' ? 'selected' : '' ?>>Labuan</option>
                                <option value="Putrajaya" <?= ($old['shipping_state'] ?? '') === 'Putrajaya' ? 'selected' : '' ?>>Putrajaya</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Postcode *</label>
                            <input type="text" name="shipping_postcode" class="form-input" required
                                value="<?= e($old['shipping_postcode'] ?? '') ?>"
                                placeholder="50000" maxlength="5">
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Order Notes (Optional)</label>
                        <textarea name="notes" class="form-textarea" rows="2"
                            placeholder="Special instructions for delivery..."><?= e($old['notes'] ?? '') ?></textarea>
                    </div>
                </div>
            </div>

            <!-- Order Summary -->
            <div class="checkout-summary">
                <div class="summary-card">
                    <h3>Order Summary</h3>

                    <div class="order-items">
                        <?php foreach ($cart['items'] as $item): ?>
                            <div class="order-item">
                                <div class="order-item-info">
                                    <span class="order-item-name"><?= e($item['name']) ?></span>
                                    <span class="order-item-qty">× <?= $item['quantity'] ?></span>
                                </div>
                                <?php $price = $item['sale_price'] ?? $item['current_price']; ?>
                                <span class="order-item-price"><?= formatPrice($price * $item['quantity']) ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <hr>

                    <div class="summary-row">
                        <span>Subtotal</span>
                        <span><?= formatPrice($cart['subtotal']) ?></span>
                    </div>
                    <div class="summary-row">
                        <span>Shipping</span>
                        <span id="shippingFee"><?= $cart['subtotal'] >= 100 ? 'FREE' : formatPrice(10) ?></span>
                    </div>
                    <hr>
                    <div class="summary-row total">
                        <span>Total</span>
                        <span id="totalAmount"><?= formatPrice($cart['subtotal'] + ($cart['subtotal'] >= 100 ? 0 : 10)) ?></span>
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg w-full mt-6">
                        Place Order
                    </button>

                    <p class="text-center text-muted mt-4">
                        <small>By placing this order, you agree to our Terms of Service</small>
                    </p>
                </div>
            </div>
        </div>
    </form>
</div>

<style>
    .checkout-layout {
        display: grid;
        grid-template-columns: 1fr 400px;
        gap: var(--spacing-6);
        align-items: start;
    }

    .checkout-summary {
        position: sticky;
        top: 100px;
    }

    .order-items {
        max-height: 250px;
        overflow-y: auto;
        margin: var(--spacing-4) 0;
    }

    .order-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: var(--spacing-2) 0;
    }

    .order-item-info {
        display: flex;
        flex-direction: column;
    }

    .order-item-name {
        font-weight: 500;
        color: var(--gray-800);
    }

    .order-item-qty {
        font-size: var(--font-size-sm);
        color: var(--gray-500);
    }

    .order-item-price {
        font-weight: 600;
    }

    @media (max-width: 768px) {
        .checkout-layout {
            grid-template-columns: 1fr;
        }

        .checkout-summary {
            order: -1;
            position: static;
        }
    }
</style>