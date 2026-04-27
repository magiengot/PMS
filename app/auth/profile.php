<?php
require_once __DIR__ . '/../../src/config/database.php';
require_once __DIR__ . '/../../src/core/auth.php';

// Users must be logged in to view profile
requireLogin();

if (!canViewOwnProfile()) {
    header("Location: ../../error.php?code=403&msg=You do not have permission to view profiles.");
    exit();
}

$pageTitle = 'My Profile';
$conn = getConnection();
$isLoggedIn = true;
$isAdmin = isAdmin();
$success = '';
$error = '';

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] == 'POST' && !isset($_POST['change_password'])) {
    $fullname = trim($_POST['fullname']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    
    // Validate input
    if (empty($fullname)) {
        $error = "Full name is required";
    } elseif (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email address";
    } else {
        try {
            $sql = "UPDATE user_profiles SET fullname = :fullname, email = :email, phone = :phone WHERE user_id = :user_id";
            $stmt = $conn->prepare($sql);
            $stmt->execute([
                ':fullname' => $fullname,
                ':email' => $email,
                ':phone' => $phone,
                ':user_id' => getUserId()
            ]);
            
            $_SESSION['fullname'] = $fullname;
            $success = "Profile updated successfully!";
        } catch (PDOException $e) {
            $error = "Error updating profile: " . $e->getMessage();
        }
    }
}

// Handle password change
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['change_password'])) {
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Get current user
    $stmt = $conn->prepare("SELECT password FROM users WHERE id = :id");
    $stmt->execute([':id' => getUserId()]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    // Validate input
    if (empty($current_password)) {
        $error = "Current password is required";
    } elseif (!password_verify($current_password, $user['password'])) {
        $error = "Current password is incorrect";
    } elseif (empty($new_password)) {
        $error = "New password is required";
    } elseif ($new_password !== $confirm_password) {
        $error = "New passwords do not match";
    } elseif (strlen($new_password) < 6) {
        $error = "Password must be at least 6 characters";
    } else {
        try {
            $stmt = $conn->prepare("UPDATE users SET password = :password WHERE id = :id");
            $stmt->execute([
                ':password' => password_hash($new_password, PASSWORD_DEFAULT),
                ':id' => getUserId()
            ]);
            $success = "Password changed successfully!";
        } catch (PDOException $e) {
            $error = "Error changing password: " . $e->getMessage();
        }
    }
}

// Get user profile
$stmt = $conn->prepare("
    SELECT u.*, p.fullname, p.email, p.phone 
    FROM users u 
    LEFT JOIN user_profiles p ON u.id = p.user_id 
    WHERE u.id = :id
");
$stmt->execute([':id' => getUserId()]);
$profile = $stmt->fetch(PDO::FETCH_ASSOC);

include '../components/header.php';
?>

<?php if($success): ?>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            showToast('<?php echo htmlspecialchars($success); ?>', 'success');
        });
    </script>
<?php endif; ?>

<?php if($error): ?>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            showToast('<?php echo htmlspecialchars($error); ?>', 'error');
        });
    </script>
<?php endif; ?>

<!-- Enhanced Profile Header -->
<div class="dashboard-header fade-in-up">
    <div class="header-content-wrapper">
        <div class="header-text">
            <h1><i class="fas fa-user-circle"></i> My Profile</h1>
            <p>View and manage your account information</p>
        </div>
        <div class="header-actions">
            <a href="<?php echo $isAdmin ? '../admin-dashboard.php' : '../user-dashboard.php'; ?>" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back to Dashboard
            </a>
        </div>
    </div>
</div>

<!-- Enhanced Profile Card -->
<div class="enhanced-table-container fade-in-up" style="margin-bottom: 2rem;">
    <div class="table-header">
        <h3><i class="fas fa-id-card"></i> Profile Overview</h3>
        <div class="table-info">
            Member since <?php echo date('F Y', strtotime($profile['created_at'])); ?>
        </div>
    </div>
    
    <div style="padding: 2rem; text-align: center;">
        <div style="width: 120px; height: 120px; border-radius: 50%; background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%); display: flex; align-items: center; justify-content: center; font-size: 3rem; color: white; margin: 0 auto 1.5rem; font-weight: bold; box-shadow: var(--shadow-lg);">
            <?php echo strtoupper(substr($profile['username'], 0, 1)); ?>
        </div>
        
        <h2 style="color: var(--text-primary); margin-bottom: 0.5rem;">
            <?php echo htmlspecialchars($profile['fullname'] ?: $profile['username']); ?>
        </h2>
        
        <span class="enhanced-badge <?php echo $profile['role'] === 'admin' ? 'badge-primary' : 'badge-secondary'; ?>" style="font-size: 0.875rem;">
            <i class="fas fa-<?php echo $profile['role'] === 'admin' ? 'crown' : 'user'; ?>"></i>
            <?php echo strtoupper($profile['role']); ?>
        </span>
        
        <div style="margin-top: 1.5rem; display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">
            <div class="info-item hover-lift">
                <div class="info-label">
                    <i class="fas fa-user"></i>
                    Username
                </div>
                <div class="info-value"><?php echo htmlspecialchars($profile['username']); ?></div>
            </div>
            
            <div class="info-item hover-lift">
                <div class="info-label">
                    <i class="fas fa-calendar"></i>
                    Member Since
                </div>
                <div class="info-value"><?php echo date('M d, Y', strtotime($profile['created_at'])); ?></div>
            </div>
            
            <div class="info-item hover-lift">
                <div class="info-label">
                    <i class="fas fa-clock"></i>
                    Last Login
                </div>
                <div class="info-value">Just now</div>
            </div>
        </div>
    </div>
</div>

<!-- Profile Management Grid -->
<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;" class="fade-in-up">
    <!-- Profile Information -->
    <div class="enhanced-table-container">
        <div class="table-header">
            <h3><i class="fas fa-edit"></i> Profile Information</h3>
            <div class="table-info">Update your personal details</div>
        </div>
        
        <div style="padding: 2rem;">
            <form method="POST" id="profile-form">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" 
                           id="username"
                           value="<?php echo htmlspecialchars($profile['username']); ?>" 
                           disabled
                           style="background: var(--gray-100); cursor: not-allowed;">
                    <small style="color: var(--text-tertiary); font-size: 0.875rem;">Username cannot be changed</small>
                </div>
                
                <div class="form-group">
                    <label for="fullname">Full Name <span style="color: var(--danger);">*</span></label>
                    <input type="text" 
                           id="fullname"
                           name="fullname" 
                           value="<?php echo htmlspecialchars($profile['fullname']); ?>" 
                           placeholder="Enter your full name"
                           required>
                </div>
                
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" 
                           id="email"
                           name="email" 
                           value="<?php echo htmlspecialchars($profile['email']); ?>" 
                           placeholder="your.email@example.com">
                </div>
                
                <div class="form-group">
                    <label for="phone">Phone Number</label>
                    <input type="tel" 
                           id="phone"
                           name="phone" 
                           value="<?php echo htmlspecialchars($profile['phone']); ?>" 
                           placeholder="+1 (555) 123-4567">
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i>
                        <span>Save Changes</span>
                    </button>
                    <button type="reset" class="btn btn-secondary">
                        <i class="fas fa-undo"></i>
                        <span>Reset</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Change Password -->
    <div class="enhanced-table-container">
        <div class="table-header">
            <h3><i class="fas fa-key"></i> Change Password</h3>
            <div class="table-info">Update your account password</div>
        </div>
        
        <div style="padding: 2rem;">
            <form method="POST" id="password-form">
                <div class="form-group">
                    <label for="current_password">Current Password <span style="color: var(--danger);">*</span></label>
                    <input type="password" 
                           id="current_password"
                           name="current_password" 
                           placeholder="Enter current password" 
                           required>
                </div>
                
                <div class="form-group">
                    <label for="new_password">New Password <span style="color: var(--danger);">*</span></label>
                    <input type="password" 
                           id="new_password"
                           name="new_password" 
                           placeholder="Enter new password (min 6 characters)" 
                           minlength="6"
                           required>
                </div>
                
                <div class="form-group">
                    <label for="confirm_password">Confirm New Password <span style="color: var(--danger);">*</span></label>
                    <input type="password" 
                           id="confirm_password"
                           name="confirm_password" 
                           placeholder="Confirm new password" 
                           required>
                </div>
                
                <div class="form-actions">
                    <button type="submit" name="change_password" class="btn btn-warning">
                        <i class="fas fa-key"></i>
                        <span>Change Password</span>
                    </button>
                </div>
            </form>
            
            <!-- Security Tips -->
            <div class="info-item" style="margin-top: 2rem; padding: 1.5rem; background: var(--primary-light); border-radius: var(--radius-xl); border-left: 4px solid var(--primary);">
                <div class="info-label" style="margin-bottom: 1rem;">
                    <i class="fas fa-shield-alt"></i>
                    Password Security Tips
                </div>
                <ul style="color: var(--text-secondary); font-size: 0.875rem; line-height: 1.6;">
                    <li>Use at least 8 characters</li>
                    <li>Include uppercase and lowercase letters</li>
                    <li>Add numbers and special characters</li>
                    <li>Avoid common words or personal information</li>
                    <li>Don't reuse passwords from other accounts</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<script>
    // Form validation and enhancement
    document.addEventListener('DOMContentLoaded', function() {
        const profileForm = document.getElementById('profile-form');
        const passwordForm = document.getElementById('password-form');
        
        // Profile form enhancement
        if (profileForm) {
            profileForm.addEventListener('submit', function(e) {
                const submitBtn = this.querySelector('button[type="submit"]');
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Saving...';
                submitBtn.disabled = true;
            });
        }
        
        // Password form validation
        if (passwordForm) {
            const newPassword = document.getElementById('new_password');
            const confirmPassword = document.getElementById('confirm_password');
            
            function validatePasswords() {
                if (newPassword.value && confirmPassword.value) {
                    if (newPassword.value !== confirmPassword.value) {
                        confirmPassword.setCustomValidity('Passwords do not match');
                    } else {
                        confirmPassword.setCustomValidity('');
                    }
                }
            }
            
            newPassword.addEventListener('input', validatePasswords);
            confirmPassword.addEventListener('input', validatePasswords);
            
            passwordForm.addEventListener('submit', function(e) {
                validatePasswords();
                if (!confirmPassword.checkValidity()) {
                    e.preventDefault();
                    showToast('Passwords do not match', 'error');
                    return;
                }
                
                const submitBtn = this.querySelector('button[type="submit"]');
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Changing...';
                submitBtn.disabled = true;
            });
        }
        
        // Password strength indicator
        const newPasswordInput = document.getElementById('new_password');
        if (newPasswordInput) {
            newPasswordInput.addEventListener('input', function() {
                const password = this.value;
                let strength = 0;
                
                if (password.length >= 8) strength++;
                if (/[a-z]/.test(password)) strength++;
                if (/[A-Z]/.test(password)) strength++;
                if (/[0-9]/.test(password)) strength++;
                if (/[^A-Za-z0-9]/.test(password)) strength++;
                
                // You could add a visual strength indicator here
            });
        }
    });
</script>

<?php include '../components/footer.php'; ?>
