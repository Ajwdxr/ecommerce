<div class="card mb-6">
    <div class="card-header d-flex justify-between items-center">
        <h3 class="card-title">Order #<?= e($order['order_number']) ?></h3>
        <div class="d-flex gap-2">
            <a href="<?= url('admin/orders') ?>" class="btn btn-secondary">Back to List</a>
            <button onclick="window.print()" class="btn btn-secondary"><i data-feather="printer" style="width: 16px; height: 16px; margin-right: 5px;"></i> Print</button>
        </div>
    </div>

    <div class="card-body p-6">
        <div class="dashboard-grid" style="grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem;">
            <!-- Customer & Shipping -->
            <div class="info-group">
                <h4 class="mb-4 border-bottom pb-2">Customer Info</h4>
                <p><strong>Name:</strong> <?= e($order['shipping_name']) ?></p>
                <p><strong>Phone:</strong> <?= e($order['shipping_phone']) ?></p>
                <p><strong>Email:</strong> <?= e($order['customer_email'] ?? 'N/A') ?></p>

                <h4 class="mt-6 mb-4 border-bottom pb-2">Shipping Address</h4>
                <p><?= nl2br(e($order['shipping_address'])) ?></p>
                <p><?= e($order['shipping_city']) ?>, <?= e($order['shipping_state']) ?> <?= e($order['shipping_postcode']) ?></p>
            </div>

            <!-- Order Status & Summary -->
            <div class="info-group">
                <h4 class="mb-4 border-bottom pb-2">Order Information</h4>
                <p><strong>Order Date:</strong> <?= date('d M Y, H:i', strtotime($order['created_at'])) ?></p>
                <p><strong>Payment Method:</strong> <?= ucfirst(e($order['payment_method'] ?? 'N/A')) ?></p>
                <p><strong>Last Updated:</strong> <?= date('d M Y, H:i', strtotime($order['updated_at'])) ?></p>

                <h4 class="mt-6 mb-4 border-bottom pb-2">Update Status</h4>
                <form action="<?= url('admin/orders/update-status') ?>" method="POST" class="d-flex gap-2">
                    <input type="hidden" name="_token" value="<?= csrfToken() ?>">
                    <input type="hidden" name="id" value="<?= $order['id'] ?>">
                    <select name="status" class="form-input" style="flex: 1;">
                        <option value="pending" <?= $order['status'] === 'pending' ? 'selected' : '' ?>>Pending</option>
                        <option value="processing" <?= $order['status'] === 'processing' ? 'selected' : '' ?>>Processing</option>
                        <option value="shipped" <?= $order['status'] === 'shipped' ? 'selected' : '' ?>>Shipped</option>
                        <option value="completed" <?= $order['status'] === 'completed' ? 'selected' : '' ?>>Completed</option>
                        <option value="cancelled" <?= $order['status'] === 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
                    </select>
                    <button type="submit" class="btn btn-primary">Update</button>
                </form>
            </div>
        </div>

        <!-- Order Items -->
        <h4 class="mt-8 mb-4 border-bottom pb-2">Order Items</h4>
        <table class="data-table">
            <thead>
                <tr>
                    <th>Product</th>
                    <th class="text-right">Price</th>
                    <th class="text-center">Qty</th>
                    <th class="text-right">Total</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($orderItems as $item): ?>
                    <tr>
                        <td>
                            <div class="d-flex items-center gap-3">
                                <strong><?= e($item['product_name']) ?></strong>
                            </div>
                        </td>
                        <td class="text-right"><?= formatPrice($item['unit_price']) ?></td>
                        <td class="text-center"><?= $item['quantity'] ?></td>
                        <td class="text-right"><?= formatPrice($item['total']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="3" class="text-right"><strong>Subtotal</strong></td>
                    <td class="text-right"><?= formatPrice($order['subtotal']) ?></td>
                </tr>
                <?php if ($order['discount'] > 0): ?>
                    <tr>
                        <td colspan="3" class="text-right"><strong>Discount</strong></td>
                        <td class="text-right text-danger">-<?= formatPrice($order['discount']) ?></td>
                    </tr>
                <?php endif; ?>
                <tr>
                    <td colspan="3" class="text-right"><strong>Shipping Fee</strong></td>
                    <td class="text-right"><?= formatPrice($order['shipping_fee']) ?></td>
                </tr>
                <tr style="font-size: 1.25rem;">
                    <td colspan="3" class="text-right"><strong>Total Amount</strong></td>
                    <td class="text-right"><strong><?= formatPrice($order['total_amount']) ?></strong></td>
                </tr>
            </tfoot>
        </table>

        <?php if (!empty($order['notes'])): ?>
            <div class="mt-8 p-4 bg-light border-radius-sm">
                <strong>Customer Notes:</strong>
                <p class="mt-2 mb-0"><?= nl2br(e($order['notes'])) ?></p>
            </div>
        <?php endif; ?>
    </div>
</div>

<style>
    .card {
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: var(--radius-lg);
    }

    .card-header {
        padding: 1.5rem;
        border-bottom: 1px solid var(--border-color);
    }

    .info-group p {
        margin-bottom: 0.5rem;
    }

    .text-right {
        text-align: right;
    }

    .text-center {
        text-align: center;
    }

    .border-bottom {
        border-bottom: 1px solid var(--border-color);
    }

    .bg-light {
        background: rgba(0, 0, 0, 0.03);
    }

    @media print {

        .admin-header,
        .sidebar,
        .btn,
        form {
            display: none !important;
        }

        .admin-main {
            margin: 0;
            padding: 0;
        }

        .card {
            border: none;
            box-shadow: none;
        }
    }
</style>