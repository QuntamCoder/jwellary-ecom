<?php
$page_title = 'Order Details';
include 'includes/header.php';

$message = '';
$message_type = 'success';

$order_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Handle status update
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['update_status'])) {
        $new_status = $_POST['order_status'];
        $note = clean($_POST['note'] ?? '');
        
        $stmt = $pdo->prepare("UPDATE orders SET order_status = ? WHERE order_id = ?");
        if ($stmt->execute([$new_status, $order_id])) {
            // Log status change
            $log_stmt = $pdo->prepare("INSERT INTO order_status_logs (order_id, status, note) VALUES (?, ?, ?)");
            $log_stmt->execute([$order_id, $new_status, $note]);
            
            $message = 'Order status updated successfully!';
        } else {
            $message = 'Error updating order status';
            $message_type = 'danger';
        }
    }
    
    if (isset($_POST['update_tracking'])) {
        $tracking_id = clean($_POST['tracking_id']);
        
        $stmt = $pdo->prepare("UPDATE orders SET tracking_id = ? WHERE order_id = ?");
        if ($stmt->execute([$tracking_id, $order_id])) {
            $message = 'Tracking ID updated successfully!';
        } else {
            $message = 'Error updating tracking ID';
            $message_type = 'danger';
        }
    }
}

// Fetch order details
$stmt = $pdo->prepare("SELECT o.*, 
                              u.name as customer_name, u.email, u.phone as customer_phone,
                              a.name as recipient_name, a.phone as recipient_phone,
                              a.address_line, a.city, a.state, a.pincode
                       FROM orders o
                       LEFT JOIN users u ON o.user_id = u.user_id
                       LEFT JOIN user_addresses a ON o.address_id = a.address_id
                       WHERE o.order_id = ?");
$stmt->execute([$order_id]);
$order = $stmt->fetch();

if (!$order) {
    header('Location: orders.php');
    exit;
}

// Fetch order items
$stmt = $pdo->prepare("SELECT oi.*, p.name as product_name, p.image
                       FROM order_items oi
                       LEFT JOIN products p ON oi.product_id = p.product_id
                       WHERE oi.order_id = ?");
$stmt->execute([$order_id]);
$items = $stmt->fetchAll();

// Fetch status logs
$stmt = $pdo->prepare("SELECT * FROM order_status_logs WHERE order_id = ? ORDER BY created_at ASC");
$stmt->execute([$order_id]);
$logs = $stmt->fetchAll();
?>

<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="bi bi-receipt me-2"></i>Order #<?php echo $order['order_id']; ?></h1>
            <p class="text-muted mb-0">Order placed on <?php echo formatDate($order['created_at']); ?></p>
        </div>
        <a href="orders.php" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-2"></i>Back to Orders
        </a>
    </div>
</div>

<?php if ($message): ?>
    <?php echo showAlert($message, $message_type); ?>
<?php endif; ?>

<div class="row g-3">
    <!-- Order Information -->
    <div class="col-md-8">
        <!-- Order Items -->
        <div class="card mb-3">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-box-seam me-2"></i>Order Items</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th>GST</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $subtotal = 0;
                            foreach ($items as $item): 
                                $item_total = $item['price'] * $item['quantity'];
                                $subtotal += $item_total;
                            ?>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <?php if ($item['image']): ?>
                                            <img src="../uploads/<?php echo htmlspecialchars($item['image']); ?>" class="product-img me-2" alt="Product">
                                        <?php endif; ?>
                                        <strong><?php echo htmlspecialchars($item['product_name']); ?></strong>
                                    </div>
                                </td>
                                <td><?php echo formatCurrency($item['price']); ?></td>
                                <td><?php echo $item['quantity']; ?></td>
                                <td>
                                    <?php echo $item['gst_percent']; ?>% 
                                    (<?php echo formatCurrency($item['gst_amount']); ?>)
                                </td>
                                <td><strong><?php echo formatCurrency($item_total); ?></strong></td>
                            </tr>
                            <?php endforeach; ?>
                            <tr class="table-light">
                                <td colspan="4" class="text-end"><strong>Subtotal:</strong></td>
                                <td><strong><?php echo formatCurrency($subtotal); ?></strong></td>
                            </tr>
                            <tr class="table-light">
                                <td colspan="4" class="text-end"><strong>Delivery Charge:</strong></td>
                                <td><strong><?php echo formatCurrency($order['delivery_charge']); ?></strong></td>
                            </tr>
                            <tr class="table-light">
                                <td colspan="4" class="text-end"><strong>Grand Total:</strong></td>
                                <td><strong class="text-primary"><?php echo formatCurrency($order['total_amount']); ?></strong></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Shipping Address -->
        <div class="card mb-3">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-geo-alt me-2"></i>Shipping Address</h5>
            </div>
            <div class="card-body">
                <p class="mb-1"><strong><?php echo htmlspecialchars($order['recipient_name']); ?></strong></p>
                <p class="mb-1"><?php echo htmlspecialchars($order['address_line']); ?></p>
                <p class="mb-1"><?php echo htmlspecialchars($order['city']); ?>, <?php echo htmlspecialchars($order['state']); ?> - <?php echo htmlspecialchars($order['pincode']); ?></p>
                <p class="mb-0">Phone: <?php echo htmlspecialchars($order['recipient_phone']); ?></p>
            </div>
        </div>

        <!-- Status History -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-clock-history me-2"></i>Status History</h5>
            </div>
            <div class="card-body">
                <?php if (empty($logs)): ?>
                    <p class="text-muted">No status updates yet</p>
                <?php else: ?>
                    <div class="timeline">
                        <?php foreach ($logs as $log): ?>
                        <div class="timeline-item mb-3">
                            <div class="d-flex">
                                <div class="flex-shrink-0">
                                    <span class="badge status-<?php echo $log['status']; ?>"><?php echo ucfirst($log['status']); ?></span>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <small class="text-muted"><?php echo formatDate($log['created_at']); ?></small>
                                    <?php if ($log['note']): ?>
                                        <p class="mb-0 mt-1"><?php echo htmlspecialchars($log['note']); ?></p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Sidebar -->
    <div class="col-md-4">
        <!-- Order Status -->
        <div class="card mb-3">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-info-circle me-2"></i>Order Information</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <small class="text-muted">Order Status</small>
                    <p class="mb-0">
                        <span class="badge status-<?php echo $order['order_status']; ?> fs-6">
                            <?php echo ucfirst($order['order_status']); ?>
                        </span>
                    </p>
                </div>
                <div class="mb-3">
                    <small class="text-muted">Payment Status</small>
                    <p class="mb-0">
                        <span class="badge status-<?php echo $order['payment_status']; ?> fs-6">
                            <?php echo ucfirst($order['payment_status']); ?>
                        </span>
                    </p>
                </div>
                <div class="mb-3">
                    <small class="text-muted">Payment Mode</small>
                    <p class="mb-0"><strong><?php echo ucfirst($order['payment_mode']); ?></strong></p>
                </div>
                <?php if ($order['coupon_code']): ?>
                <div class="mb-3">
                    <small class="text-muted">Coupon Applied</small>
                    <p class="mb-0"><strong><?php echo htmlspecialchars($order['coupon_code']); ?></strong></p>
                </div>
                <?php endif; ?>
                <?php if ($order['tracking_id']): ?>
                <div class="mb-0">
                    <small class="text-muted">Tracking ID</small>
                    <p class="mb-0"><strong><?php echo htmlspecialchars($order['tracking_id']); ?></strong></p>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Customer Info -->
        <div class="card mb-3">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-person me-2"></i>Customer Information</h5>
            </div>
            <div class="card-body">
                <p class="mb-1"><strong><?php echo htmlspecialchars($order['customer_name']); ?></strong></p>
                <p class="mb-1"><i class="bi bi-envelope me-2"></i><?php echo htmlspecialchars($order['email']); ?></p>
                <p class="mb-0"><i class="bi bi-phone me-2"></i><?php echo htmlspecialchars($order['customer_phone']); ?></p>
            </div>
        </div>

        <!-- Update Order Status -->
        <div class="card mb-3">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-pencil me-2"></i>Update Order Status</h5>
            </div>
            <div class="card-body">
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Order Status</label>
                        <select name="order_status" class="form-select" required>
                            <option value="placed" <?php echo $order['order_status'] == 'placed' ? 'selected' : ''; ?>>Placed</option>
                            <option value="shipped" <?php echo $order['order_status'] == 'shipped' ? 'selected' : ''; ?>>Shipped</option>
                            <option value="delivered" <?php echo $order['order_status'] == 'delivered' ? 'selected' : ''; ?>>Delivered</option>
                            <option value="cancelled" <?php echo $order['order_status'] == 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Note (Optional)</label>
                        <textarea name="note" class="form-control" rows="2" placeholder="Add a note..."></textarea>
                    </div>
                    <button type="submit" name="update_status" class="btn btn-primary w-100">
                        <i class="bi bi-check-circle me-2"></i>Update Status
                    </button>
                </form>
            </div>
        </div>

        <!-- Update Tracking ID -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-truck me-2"></i>Update Tracking ID</h5>
            </div>
            <div class="card-body">
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Tracking ID</label>
                        <input type="text" name="tracking_id" class="form-control" value="<?php echo htmlspecialchars($order['tracking_id'] ?? ''); ?>" placeholder="Enter tracking ID">
                    </div>
                    <button type="submit" name="update_tracking" class="btn btn-primary w-100">
                        <i class="bi bi-save me-2"></i>Update Tracking
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>