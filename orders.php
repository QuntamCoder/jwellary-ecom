<?php
$page_title = 'Orders';
include 'includes/header.php';

$message = '';
$message_type = 'success';

// Fetch all orders
$status_filter = isset($_GET['status']) ? $_GET['status'] : '';
$search = isset($_GET['search']) ? clean($_GET['search']) : '';

$query = "SELECT o.*, u.name as customer_name, u.email, u.phone 
          FROM orders o 
          LEFT JOIN users u ON o.user_id = u.user_id 
          WHERE 1=1";

$params = [];

if ($status_filter) {
    $query .= " AND o.order_status = ?";
    $params[] = $status_filter;
}

if ($search) {
    $query .= " AND (o.order_id LIKE ? OR u.name LIKE ? OR u.email LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

$query .= " ORDER BY o.created_at DESC";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$orders = $stmt->fetchAll();

// Get order statistics
$stats = [
    'all' => $pdo->query("SELECT COUNT(*) as count FROM orders")->fetch()['count'],
    'placed' => $pdo->query("SELECT COUNT(*) as count FROM orders WHERE order_status = 'placed'")->fetch()['count'],
    'shipped' => $pdo->query("SELECT COUNT(*) as count FROM orders WHERE order_status = 'shipped'")->fetch()['count'],
    'delivered' => $pdo->query("SELECT COUNT(*) as count FROM orders WHERE order_status = 'delivered'")->fetch()['count'],
    'cancelled' => $pdo->query("SELECT COUNT(*) as count FROM orders WHERE order_status = 'cancelled'")->fetch()['count'],
];
?>

<div class="page-header">
    <div>
        <h1><i class="bi bi-cart me-2"></i>Orders</h1>
        <p class="text-muted mb-0">Manage customer orders</p>
    </div>
</div>

<?php if ($message): ?>
    <?php echo showAlert($message, $message_type); ?>
<?php endif; ?>

<!-- Order Statistics -->
<div class="row g-3 mb-4">
    <div class="col-md-2">
        <div class="card">
            <div class="card-body text-center">
                <h4 class="mb-1"><?php echo $stats['all']; ?></h4>
                <p class="text-muted mb-0 small">All Orders</p>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card border-info">
            <div class="card-body text-center">
                <h4 class="mb-1 text-info"><?php echo $stats['placed']; ?></h4>
                <p class="text-muted mb-0 small">Placed</p>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card border-warning">
            <div class="card-body text-center">
                <h4 class="mb-1 text-warning"><?php echo $stats['shipped']; ?></h4>
                <p class="text-muted mb-0 small">Shipped</p>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card border-success">
            <div class="card-body text-center">
                <h4 class="mb-1 text-success"><?php echo $stats['delivered']; ?></h4>
                <p class="text-muted mb-0 small">Delivered</p>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card border-danger">
            <div class="card-body text-center">
                <h4 class="mb-1 text-danger"><?php echo $stats['cancelled']; ?></h4>
                <p class="text-muted mb-0 small">Cancelled</p>
            </div>
        </div>
    </div>
</div>

<!-- Filters -->
<div class="card mb-3">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-5">
                <input type="text" name="search" class="form-control" placeholder="Search by order ID, customer name or email..." value="<?php echo htmlspecialchars($search); ?>">
            </div>
            <div class="col-md-4">
                <select name="status" class="form-select">
                    <option value="">All Status</option>
                    <option value="placed" <?php echo $status_filter == 'placed' ? 'selected' : ''; ?>>Placed</option>
                    <option value="shipped" <?php echo $status_filter == 'shipped' ? 'selected' : ''; ?>>Shipped</option>
                    <option value="delivered" <?php echo $status_filter == 'delivered' ? 'selected' : ''; ?>>Delivered</option>
                    <option value="cancelled" <?php echo $status_filter == 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary me-2"><i class="bi bi-search me-2"></i>Search</button>
                <a href="orders.php" class="btn btn-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card table-card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Amount</th>
                        <th>Payment Mode</th>
                        <th>Payment Status</th>
                        <th>Order Status</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($orders)): ?>
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">No orders found</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($orders as $order): ?>
                        <tr>
                            <td><strong>#<?php echo $order['order_id']; ?></strong></td>
                            <td>
                                <?php echo htmlspecialchars($order['customer_name'] ?? 'N/A'); ?>
                                <br><small class="text-muted"><?php echo htmlspecialchars($order['email']); ?></small>
                            </td>
                            <td><strong><?php echo formatCurrency($order['total_amount']); ?></strong></td>
                            <td>
                                <?php if ($order['payment_mode'] == 'online'): ?>
                                    <span class="badge bg-primary">Online</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary">COD</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="badge status-<?php echo $order['payment_status']; ?>">
                                    <?php echo ucfirst($order['payment_status']); ?>
                                </span>
                            </td>
                            <td>
                                <span class="badge status-<?php echo $order['order_status']; ?>">
                                    <?php echo ucfirst($order['order_status']); ?>
                                </span>
                            </td>
                            <td><?php echo date('d M Y', strtotime($order['created_at'])); ?></td>
                            <td>
                                <a href="order-details.php?id=<?php echo $order['order_id']; ?>" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-eye"></i> View
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>