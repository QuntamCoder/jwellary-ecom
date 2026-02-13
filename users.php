<?php
$page_title = 'Users';
include 'includes/header.php';

$message = '';
$message_type = 'success';

// Handle status update
if (isset($_GET['toggle_status'])) {
    $user_id = $_GET['toggle_status'];
    
    $stmt = $pdo->prepare("SELECT status FROM users WHERE user_id = ?");
    $stmt->execute([$user_id]);
    $user = $stmt->fetch();
    
    $new_status = $user['status'] == 'active' ? 'blocked' : 'active';
    
    $stmt = $pdo->prepare("UPDATE users SET status = ? WHERE user_id = ?");
    if ($stmt->execute([$new_status, $user_id])) {
        $message = 'User status updated successfully!';
    }
}

// Fetch users
$role_filter = isset($_GET['role']) ? $_GET['role'] : '';
$search = isset($_GET['search']) ? clean($_GET['search']) : '';

$query = "SELECT * FROM users WHERE 1=1";
$params = [];

if ($role_filter) {
    $query .= " AND role = ?";
    $params[] = $role_filter;
}

if ($search) {
    $query .= " AND (name LIKE ? OR email LIKE ? OR phone LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

$query .= " ORDER BY created_at DESC";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$users = $stmt->fetchAll();
?>

<div class="page-header">
    <div>
        <h1><i class="bi bi-people me-2"></i>Users</h1>
        <p class="text-muted mb-0">Manage users and permissions</p>
    </div>
</div>

<?php if ($message): ?>
    <?php echo showAlert($message, $message_type); ?>
<?php endif; ?>

<!-- Filters -->
<div class="card mb-3">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-5">
                <input type="text" name="search" class="form-control" placeholder="Search by name, email or phone..." value="<?php echo htmlspecialchars($search); ?>">
            </div>
            <div class="col-md-4">
                <select name="role" class="form-select">
                    <option value="">All Roles</option>
                    <option value="customer" <?php echo $role_filter == 'customer' ? 'selected' : ''; ?>>Customer</option>
                    <option value="influencer" <?php echo $role_filter == 'influencer' ? 'selected' : ''; ?>>Influencer</option>
                    <option value="admin" <?php echo $role_filter == 'admin' ? 'selected' : ''; ?>>Admin</option>
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary me-2"><i class="bi bi-search me-2"></i>Search</button>
                <a href="users.php" class="btn btn-secondary">Reset</a>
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
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Joined</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($users)): ?>
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">No users found</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($users as $user): ?>
                        <tr>
                            <td><?php echo $user['user_id']; ?></td>
                            <td><strong><?php echo htmlspecialchars($user['name']); ?></strong></td>
                            <td><?php echo htmlspecialchars($user['email']); ?></td>
                            <td><?php echo htmlspecialchars($user['phone'] ?? 'N/A'); ?></td>
                            <td>
                                <?php 
                                $role_badges = [
                                    'admin' => 'danger',
                                    'influencer' => 'warning',
                                    'customer' => 'primary'
                                ];
                                ?>
                                <span class="badge bg-<?php echo $role_badges[$user['role']]; ?>">
                                    <?php echo ucfirst($user['role']); ?>
                                </span>
                            </td>
                            <td>
                                <span class="badge status-<?php echo $user['status']; ?>">
                                    <?php echo ucfirst($user['status']); ?>
                                </span>
                            </td>
                            <td><?php echo date('d M Y', strtotime($user['created_at'])); ?></td>
                            <td>
                                <a href="?toggle_status=<?php echo $user['user_id']; ?>" 
                                   class="btn btn-sm btn-outline-<?php echo $user['status'] == 'active' ? 'warning' : 'success'; ?>"
                                   onclick="return confirm('Change user status?')">
                                    <i class="bi bi-<?php echo $user['status'] == 'active' ? 'lock' : 'unlock'; ?>"></i>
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