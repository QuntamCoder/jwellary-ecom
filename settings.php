<?php
$page_title = 'Settings';
include 'includes/header.php';

$message = '';
$message_type = 'success';

// Handle business settings update
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['update_business'])) {
        $business_name = clean($_POST['business_name']);
        $contact_email = clean($_POST['contact_email']);
        $contact_phone = clean($_POST['contact_phone']);
        $support_whatsapp = clean($_POST['support_whatsapp']);
        $address = clean($_POST['address']);
        $gst_number = clean($_POST['gst_number']);
        
        $logo = '';
        
        // Check if business settings exist
        $stmt = $pdo->query("SELECT * FROM business LIMIT 1");
        $business = $stmt->fetch();
        
        if ($business) {
            $logo = $business['logo'];
        }
        
        // Handle logo upload
        if (isset($_FILES['logo']) && $_FILES['logo']['error'] == 0) {
            $upload = uploadImage($_FILES['logo'], 'business');
            if ($upload['success']) {
                $logo = $upload['filename'];
                // Delete old logo
                if ($business && $business['logo'] && file_exists('../uploads/' . $business['logo'])) {
                    unlink('../uploads/' . $business['logo']);
                }
            }
        }
        
        if ($business) {
            // Update existing
            $stmt = $pdo->prepare("UPDATE business SET business_name = ?, logo = ?, contact_email = ?, contact_phone = ?, support_whatsapp = ?, address = ?, gst_number = ? WHERE business_id = ?");
            $stmt->execute([$business_name, $logo, $contact_email, $contact_phone, $support_whatsapp, $address, $gst_number, $business['business_id']]);
        } else {
            // Insert new
            $stmt = $pdo->prepare("INSERT INTO business (business_name, logo, contact_email, contact_phone, support_whatsapp, address, gst_number) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$business_name, $logo, $contact_email, $contact_phone, $support_whatsapp, $address, $gst_number]);
        }
        
        $message = 'Business settings updated successfully!';
    }
    
    if (isset($_POST['change_password'])) {
        $current_password = $_POST['current_password'];
        $new_password = $_POST['new_password'];
        $confirm_password = $_POST['confirm_password'];
        
        // Get current admin password
        $stmt = $pdo->prepare("SELECT password FROM users WHERE user_id = ?");
        $stmt->execute([$_SESSION['admin_id']]);
        $admin = $stmt->fetch();
        
        if (!password_verify($current_password, $admin['password'])) {
            $message = 'Current password is incorrect';
            $message_type = 'danger';
        } elseif (strlen($new_password) < 6) {
            $message = 'New password must be at least 6 characters';
            $message_type = 'danger';
        } elseif ($new_password !== $confirm_password) {
            $message = 'New passwords do not match';
            $message_type = 'danger';
        } else {
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE user_id = ?");
            if ($stmt->execute([$hashed_password, $_SESSION['admin_id']])) {
                $message = 'Password changed successfully!';
            } else {
                $message = 'Error changing password';
                $message_type = 'danger';
            }
        }
    }
    
    if (isset($_POST['update_profile'])) {
        $name = clean($_POST['name']);
        $email = clean($_POST['email']);
        $phone = clean($_POST['phone']);
        
        // Check if email already exists for another user
        $stmt = $pdo->prepare("SELECT user_id FROM users WHERE email = ? AND user_id != ?");
        $stmt->execute([$email, $_SESSION['admin_id']]);
        
        if ($stmt->fetch()) {
            $message = 'Email already exists';
            $message_type = 'danger';
        } else {
            $stmt = $pdo->prepare("UPDATE users SET name = ?, email = ?, phone = ? WHERE user_id = ?");
            if ($stmt->execute([$name, $email, $phone, $_SESSION['admin_id']])) {
                $_SESSION['admin_name'] = $name;
                $_SESSION['admin_email'] = $email;
                $message = 'Profile updated successfully!';
            } else {
                $message = 'Error updating profile';
                $message_type = 'danger';
            }
        }
    }
}

// Fetch business settings
$stmt = $pdo->query("SELECT * FROM business LIMIT 1");
$business = $stmt->fetch();

// Fetch admin profile
$stmt = $pdo->prepare("SELECT * FROM users WHERE user_id = ?");
$stmt->execute([$_SESSION['admin_id']]);
$admin = $stmt->fetch();
?>

<div class="page-header">
    <div>
        <h1><i class="bi bi-gear me-2"></i>Settings</h1>
        <p class="text-muted mb-0">Manage your admin account and business settings</p>
    </div>
</div>

<?php if ($message): ?>
    <?php echo showAlert($message, $message_type); ?>
<?php endif; ?>

<div class="row g-3">
    <!-- Profile Settings -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-person me-2"></i>Profile Settings</h5>
            </div>
            <div class="card-body">
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($admin['name']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email Address</label>
                        <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($admin['email']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Phone Number</label>
                        <input type="text" name="phone" class="form-control" value="<?php echo htmlspecialchars($admin['phone'] ?? ''); ?>">
                    </div>
                    <button type="submit" name="update_profile" class="btn btn-primary">
                        <i class="bi bi-save me-2"></i>Update Profile
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Change Password -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-shield-lock me-2"></i>Change Password</h5>
            </div>
            <div class="card-body">
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Current Password</label>
                        <input type="password" name="current_password" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">New Password</label>
                        <input type="password" name="new_password" class="form-control" required minlength="6">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Confirm New Password</label>
                        <input type="password" name="confirm_password" class="form-control" required minlength="6">
                    </div>
                    <button type="submit" name="change_password" class="btn btn-primary">
                        <i class="bi bi-key me-2"></i>Change Password
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Business Settings -->
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-shop me-2"></i>Business Settings</h5>
            </div>
            <div class="card-body">
                <form method="POST" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Business Name</label>
                            <input type="text" name="business_name" class="form-control" value="<?php echo htmlspecialchars($business['business_name'] ?? ''); ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">GST Number</label>
                            <input type="text" name="gst_number" class="form-control" value="<?php echo htmlspecialchars($business['gst_number'] ?? ''); ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Contact Email</label>
                            <input type="email" name="contact_email" class="form-control" value="<?php echo htmlspecialchars($business['contact_email'] ?? ''); ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Contact Phone</label>
                            <input type="text" name="contact_phone" class="form-control" value="<?php echo htmlspecialchars($business['contact_phone'] ?? ''); ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Support WhatsApp</label>
                            <input type="text" name="support_whatsapp" class="form-control" value="<?php echo htmlspecialchars($business['support_whatsapp'] ?? ''); ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Business Logo</label>
                            <input type="file" name="logo" class="form-control" accept="image/*" onchange="previewImage(this, 'logo_preview')">
                            <?php if ($business && $business['logo']): ?>
                                <img src="../uploads/<?php echo htmlspecialchars($business['logo']); ?>" class="image-preview mt-2" id="logo_preview">
                            <?php else: ?>
                                <img id="logo_preview" class="image-preview mt-2" style="display:none;">
                            <?php endif; ?>
                        </div>
                        <div class="col-12 mb-3">
                            <label class="form-label">Business Address</label>
                            <textarea name="address" class="form-control" rows="3"><?php echo htmlspecialchars($business['address'] ?? ''); ?></textarea>
                        </div>
                    </div>
                    <button type="submit" name="update_business" class="btn btn-primary">
                        <i class="bi bi-save me-2"></i>Update Business Settings
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>