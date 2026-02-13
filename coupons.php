<?php
$page_title = 'Coupons';
include 'includes/header.php';

$message = '';
$message_type = 'success';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['add_coupon'])) {
        try {
            $code = strtoupper(clean($_POST['coupon_code']));
            $discount_type = $_POST['discount_type'];
            $discount_value = $_POST['discount_value'];
            $min_order = $_POST['min_order_value'] ?: 0;
            $usage_limit = !empty($_POST['usage_limit']) ? $_POST['usage_limit'] : NULL;
            $start_date = $_POST['start_date'];
            $end_date = $_POST['end_date'];
            $status = $_POST['status'];
            
            $stmt = $pdo->prepare("INSERT INTO coupons (coupon_code, owner_type, owner_id, discount_type, discount_value, min_order_value, usage_limit, start_date, end_date, status) 
                                   VALUES (?, 'admin', ?, ?, ?, ?, ?, ?, ?, ?)");
            if ($stmt->execute([$code, $_SESSION['admin_id'], $discount_type, $discount_value, $min_order, $usage_limit, $start_date, $end_date, $status])) {
                $message = 'Coupon created successfully!';
                $message_type = 'success';
            } else {
                $message = 'Error creating coupon. Code might already exist.';
                $message_type = 'danger';
            }
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                $message = 'Coupon code already exists!';
            } else {
                $message = 'Error creating coupon: ' . $e->getMessage();
            }
            $message_type = 'danger';
        }
    }
    
    if (isset($_POST['edit_coupon'])) {
        try {
            $coupon_id = $_POST['coupon_id'];
            $code = strtoupper(clean($_POST['coupon_code']));
            $discount_type = $_POST['discount_type'];
            $discount_value = $_POST['discount_value'];
            $min_order = $_POST['min_order_value'] ?: 0;
            $usage_limit = !empty($_POST['usage_limit']) ? $_POST['usage_limit'] : NULL;
            $start_date = $_POST['start_date'];
            $end_date = $_POST['end_date'];
            $status = $_POST['status'];
            
            $stmt = $pdo->prepare("UPDATE coupons SET coupon_code = ?, discount_type = ?, discount_value = ?, min_order_value = ?, usage_limit = ?, start_date = ?, end_date = ?, status = ? 
                                   WHERE coupon_id = ?");
            if ($stmt->execute([$code, $discount_type, $discount_value, $min_order, $usage_limit, $start_date, $end_date, $status, $coupon_id])) {
                $message = 'Coupon updated successfully!';
                $message_type = 'success';
            } else {
                $message = 'Error updating coupon';
                $message_type = 'danger';
            }
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                $message = 'Coupon code already exists!';
            } else {
                $message = 'Error updating coupon: ' . $e->getMessage();
            }
            $message_type = 'danger';
        }
    }
}

// Handle delete
if (isset($_GET['delete'])) {
    try {
        $stmt = $pdo->prepare("DELETE FROM coupons WHERE coupon_id = ?");
        if ($stmt->execute([$_GET['delete']])) {
            $message = 'Coupon deleted successfully!';
            $message_type = 'success';
        }
    } catch (PDOException $e) {
        $message = 'Error deleting coupon: ' . $e->getMessage();
        $message_type = 'danger';
    }
    // Redirect to remove the delete parameter from URL
    header('Location: coupons.php');
    exit;
}

// Fetch coupons
$stmt = $pdo->query("SELECT * FROM coupons WHERE owner_type = 'admin' ORDER BY created_at DESC");
$coupons = $stmt->fetchAll();
?>

<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="bi bi-ticket-perforated me-2"></i>Coupons</h1>
            <p class="text-muted mb-0">Manage discount coupons</p>
        </div>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addCouponModal">
            <i class="bi bi-plus-circle me-2"></i>Add Coupon
        </button>
    </div>
</div>

<?php if ($message): ?>
    <?php echo showAlert($message, $message_type); ?>
<?php endif; ?>

<div class="card table-card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Coupon Code</th>
                        <th>Discount</th>
                        <th>Min Order</th>
                        <th>Usage</th>
                        <th>Valid From</th>
                        <th>Valid To</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($coupons)): ?>
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">
                                <i class="bi bi-inbox" style="font-size: 3rem;"></i>
                                <p class="mt-2">No coupons found</p>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($coupons as $coupon): ?>
                        <tr>
                            <td>
                                <strong class="text-primary"><?php echo htmlspecialchars($coupon['coupon_code']); ?></strong>
                            </td>
                            <td>
                                <?php 
                                if ($coupon['discount_type'] == 'percent') {
                                    echo '<span class="badge bg-info">' . $coupon['discount_value'] . '%</span>';
                                } else {
                                    echo '<span class="badge bg-success">' . formatCurrency($coupon['discount_value']) . '</span>';
                                }
                                ?>
                            </td>
                            <td><?php echo formatCurrency($coupon['min_order_value']); ?></td>
                            <td>
                                <?php 
                                $used = $coupon['used_count'];
                                $limit = $coupon['usage_limit'] ?? '∞';
                                $percentage = $limit != '∞' ? ($used / $limit * 100) : 0;
                                $badge_class = $percentage >= 90 ? 'danger' : ($percentage >= 50 ? 'warning' : 'primary');
                                ?>
                                <span class="badge bg-<?php echo $badge_class; ?>"><?php echo $used; ?> / <?php echo $limit; ?></span>
                            </td>
                            <td><?php echo date('d M Y', strtotime($coupon['start_date'])); ?></td>
                            <td>
                                <?php 
                                $end_date = strtotime($coupon['end_date']);
                                $now = time();
                                $is_expired = $end_date < $now;
                                echo date('d M Y', $end_date);
                                if ($is_expired) {
                                    echo ' <span class="badge bg-danger">Expired</span>';
                                }
                                ?>
                            </td>
                            <td>
                                <?php if ($coupon['status'] == 1): ?>
                                    <span class="badge bg-success">
                                        <i class="bi bi-check-circle me-1"></i>Active
                                    </span>
                                <?php else: ?>
                                    <span class="badge bg-secondary">
                                        <i class="bi bi-x-circle me-1"></i>Inactive
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary" onclick='editCoupon(<?php echo json_encode($coupon); ?>)'>
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <a href="?delete=<?php echo $coupon['coupon_id']; ?>" 
                                   class="btn btn-sm btn-outline-danger" 
                                   onclick="return confirmDelete('Delete this coupon?')">
                                    <i class="bi bi-trash"></i>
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

<!-- Add Coupon Modal -->
<div class="modal fade" id="addCouponModal" tabindex="-1" aria-labelledby="addCouponModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addCouponModalLabel">
                    <i class="bi bi-plus-circle me-2"></i>Add New Coupon
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" id="addCouponForm">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Coupon Code <span class="text-danger">*</span></label>
                        <input type="text" name="coupon_code" class="form-control text-uppercase" placeholder="e.g., SAVE20" required maxlength="50">
                        <small class="text-muted">Code will be automatically converted to uppercase</small>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Discount Type <span class="text-danger">*</span></label>
                            <select name="discount_type" class="form-select" id="add_discount_type" required>
                                <option value="percent">Percentage (%)</option>
                                <option value="flat">Flat Amount (₹)</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Discount Value <span class="text-danger">*</span></label>
                            <input type="number" name="discount_value" class="form-control" step="0.01" min="0" placeholder="e.g., 10" required>
                            <small class="text-muted" id="add_discount_hint">Enter percentage value</small>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Min Order Value (₹)</label>
                            <input type="number" name="min_order_value" class="form-control" step="0.01" min="0" value="0" placeholder="0">
                            <small class="text-muted">Minimum order value to apply coupon</small>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Usage Limit</label>
                            <input type="number" name="usage_limit" class="form-control" min="1" placeholder="Unlimited">
                            <small class="text-muted">Leave empty for unlimited use</small>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Start Date <span class="text-danger">*</span></label>
                            <input type="date" name="start_date" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">End Date <span class="text-danger">*</span></label>
                            <input type="date" name="end_date" class="form-control" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Status <span class="text-danger">*</span></label>
                        <select name="status" class="form-select">
                            <option value="1">Active</option>
                            <option value="0">Inactive</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle me-1"></i>Cancel
                    </button>
                    <button type="submit" name="add_coupon" class="btn btn-primary">
                        <i class="bi bi-check-circle me-1"></i>Create Coupon
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Coupon Modal -->
<div class="modal fade" id="editCouponModal" tabindex="-1" aria-labelledby="editCouponModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editCouponModalLabel">
                    <i class="bi bi-pencil me-2"></i>Edit Coupon
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" id="editCouponForm">
                <div class="modal-body">
                    <input type="hidden" name="coupon_id" id="edit_coupon_id">
                    <div class="mb-3">
                        <label class="form-label">Coupon Code <span class="text-danger">*</span></label>
                        <input type="text" name="coupon_code" id="edit_code" class="form-control text-uppercase" required maxlength="50">
                        <small class="text-muted">Code will be automatically converted to uppercase</small>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Discount Type <span class="text-danger">*</span></label>
                            <select name="discount_type" id="edit_type" class="form-select" required>
                                <option value="percent">Percentage (%)</option>
                                <option value="flat">Flat Amount (₹)</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Discount Value <span class="text-danger">*</span></label>
                            <input type="number" name="discount_value" id="edit_value" class="form-control" step="0.01" min="0" required>
                            <small class="text-muted" id="edit_discount_hint">Enter percentage value</small>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Min Order Value (₹)</label>
                            <input type="number" name="min_order_value" id="edit_min" class="form-control" step="0.01" min="0">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Usage Limit</label>
                            <input type="number" name="usage_limit" id="edit_limit" class="form-control" min="1" placeholder="Unlimited">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Start Date <span class="text-danger">*</span></label>
                            <input type="date" name="start_date" id="edit_start" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">End Date <span class="text-danger">*</span></label>
                            <input type="date" name="end_date" id="edit_end" class="form-control" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Status <span class="text-danger">*</span></label>
                        <select name="status" id="edit_status" class="form-select">
                            <option value="1">Active</option>
                            <option value="0">Inactive</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle me-1"></i>Cancel
                    </button>
                    <button type="submit" name="edit_coupon" class="btn btn-primary">
                        <i class="bi bi-check-circle me-1"></i>Update Coupon
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Function to edit coupon
function editCoupon(coupon) {
    // Set values in edit modal
    document.getElementById('edit_coupon_id').value = coupon.coupon_id;
    document.getElementById('edit_code').value = coupon.coupon_code;
    document.getElementById('edit_type').value = coupon.discount_type;
    document.getElementById('edit_value').value = coupon.discount_value;
    document.getElementById('edit_min').value = coupon.min_order_value || 0;
    document.getElementById('edit_limit').value = coupon.usage_limit || '';
    document.getElementById('edit_start').value = coupon.start_date;
    document.getElementById('edit_end').value = coupon.end_date;
    document.getElementById('edit_status').value = coupon.status;
    
    // Update hint text
    updateDiscountHint('edit', coupon.discount_type);
    
    // Show modal
    var editModal = new bootstrap.Modal(document.getElementById('editCouponModal'));
    editModal.show();
}

// Update discount hint based on type
function updateDiscountHint(prefix, type) {
    const hintElement = document.getElementById(prefix + '_discount_hint');
    if (type === 'percent') {
        hintElement.textContent = 'Enter percentage value (e.g., 10 for 10%)';
    } else {
        hintElement.textContent = 'Enter flat amount in rupees';
    }
}

// Add event listeners for discount type change
document.getElementById('add_discount_type').addEventListener('change', function() {
    updateDiscountHint('add', this.value);
});

document.getElementById('edit_type').addEventListener('change', function() {
    updateDiscountHint('edit', this.value);
});

// Auto-uppercase coupon code inputs
document.querySelectorAll('input[name="coupon_code"]').forEach(function(input) {
    input.addEventListener('input', function() {
        this.value = this.value.toUpperCase();
    });
});

// Validate dates
function validateDates(form) {
    const startDate = new Date(form.querySelector('input[name="start_date"]').value);
    const endDate = new Date(form.querySelector('input[name="end_date"]').value);
    
    if (endDate < startDate) {
        alert('End date must be after start date!');
        return false;
    }
    return true;
}

// Add form validation
document.getElementById('addCouponForm').addEventListener('submit', function(e) {
    if (!validateDates(this)) {
        e.preventDefault();
    }
});

document.getElementById('editCouponForm').addEventListener('submit', function(e) {
    if (!validateDates(this)) {
        e.preventDefault();
    }
});

// Confirm delete function
function confirmDelete(message) {
    return confirm(message || 'Are you sure you want to delete this item?');
}

// Auto-dismiss alerts after 5 seconds
setTimeout(function() {
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(function(alert) {
        if (alert.classList.contains('alert-dismissible')) {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }
    });
}, 5000);

// Set default start date to today
document.addEventListener('DOMContentLoaded', function() {
    const today = new Date().toISOString().split('T')[0];
    document.querySelector('#addCouponForm input[name="start_date"]').value = today;
    
    // Set default end date to 1 month from today
    const nextMonth = new Date();
    nextMonth.setMonth(nextMonth.getMonth() + 1);
    document.querySelector('#addCouponForm input[name="end_date"]').value = nextMonth.toISOString().split('T')[0];
});
</script>

<?php include 'includes/footer.php'; ?>