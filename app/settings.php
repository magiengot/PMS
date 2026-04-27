<?php
require_once __DIR__ . '/../src/config/database.php';
require_once __DIR__ . '/../src/core/auth.php';

// Users must be logged in to access account settings
requireLogin();

$pageTitle = 'Account Settings';
$conn = getConnection();
$isLoggedIn = true;
$isAdmin = isAdmin();
$success = '';
$error = '';

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_profile'])) {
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

// Handle account deletion
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['delete_account'])) {
    $confirm_password = $_POST['delete_password'];
    
    // Get current user
    $stmt = $conn->prepare("SELECT password FROM users WHERE id = :id");
    $stmt->execute([':id' => getUserId()]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (empty($confirm_password)) {
        $error = "Password is required to delete account";
    } elseif (!password_verify($confirm_password, $user['password'])) {
        $error = "Password is incorrect";
    } else {
        try {
            // Delete user account
            $stmt = $conn->prepare("DELETE FROM users WHERE id = :id");
            $stmt->execute([':id' => getUserId()]);
            
            // Destroy session
            session_destroy();
            
            // Redirect to home with message
            header("Location: ../index.php?msg=Account deleted successfully");
            exit();
        } catch (PDOException $e) {
            $error = "Error deleting account: " . $e->getMessage();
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

include 'components/header.php';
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

<!-- Enhanced Account Settings Header -->
<div class="dashboard-header fade-in-up">
    <div class="header-content-wrapper">
        <div class="header-text">
            <h1><i class="fas fa-user-cog"></i> Account Settings</h1>
            <p>Manage your account preferences and security</p>
        </div>
        <div class="header-actions">
            <a href="<?php echo $isAdmin ? 'admin-dashboard.php' : 'user-dashboard.php'; ?>" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back to Dashboard
            </a>
        </div>
    </div>
</div>

<!-- Account Overview Card -->
<div class="enhanced-table-container fade-in-up" style="margin-bottom: 2rem;">
    <div class="table-header">
        <h3><i class="fas fa-id-card"></i> Account Overview</h3>
        <div class="table-info">
            Member since <?php echo date('F Y', strtotime($profile['created_at'])); ?>
        </div>
    </div>
    
    <div style="padding: 2rem;">
        <div style="display: flex; align-items: center; gap: 2rem;">
            <div style="width: 80px; height: 80px; border-radius: 50%; background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%); display: flex; align-items: center; justify-content: center; font-size: 2rem; color: white; font-weight: bold; box-shadow: var(--shadow-lg);">
                <?php echo strtoupper(substr($profile['username'], 0, 1)); ?>
            </div>
            
            <div style="flex: 1;">
                <h2 class="user-display-name">
                    <?php echo htmlspecialchars($profile['fullname'] ?: $profile['username']); ?>
                </h2>
                <p class="user-display-username">
                    @<?php echo htmlspecialchars($profile['username']); ?>
                </p>
                <span class="enhanced-badge <?php echo $profile['role'] === 'admin' ? 'badge-primary' : 'badge-secondary'; ?>">
                    <i class="fas fa-<?php echo $profile['role'] === 'admin' ? 'crown' : 'user'; ?>"></i>
                    <?php echo strtoupper($profile['role']); ?>
                </span>
            </div>
            
            <div style="text-align: right;">
                <div class="info-item">
                    <div class="info-label">
                        <i class="fas fa-calendar"></i>
                        Member Since
                    </div>
                    <div class="info-value"><?php echo date('M d, Y', strtotime($profile['created_at'])); ?></div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Settings Navigation and Content -->
<div style="display: grid; grid-template-columns: 280px 1fr; gap: 2rem; margin-bottom: 2rem;" class="fade-in-up">
    <!-- Settings Navigation -->
    <div class="enhanced-table-container">
        <div class="table-header">
            <h3><i class="fas fa-list"></i> Settings Menu</h3>
        </div>
        <div style="padding: 1rem;">
            <nav style="display: flex; flex-direction: column; gap: 0.5rem;">
                <a href="#profile" class="filter-btn active" onclick="showSection('profile', this)">
                    <i class="fas fa-user"></i> Profile Information
                </a>
                <a href="#password" class="filter-btn" onclick="showSection('password', this)">
                    <i class="fas fa-key"></i> Change Password
                </a>
                <a href="#security" class="filter-btn" onclick="showSection('security', this)">
                    <i class="fas fa-shield-alt"></i> Security
                </a>
                <a href="#danger" class="filter-btn" onclick="showSection('danger', this)">
                    <i class="fas fa-exclamation-triangle"></i> Danger Zone
                </a>
            </nav>
        </div>
    </div>
    
    <!-- Settings Content -->
    <div class="enhanced-table-container">
        <!-- Profile Information Section -->
        <div id="profile-section" class="settings-section">
            <div class="table-header">
                <h3><i class="fas fa-user"></i> Profile Information</h3>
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
                        <button type="submit" name="update_profile" class="btn btn-primary">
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
        
        <!-- Change Password Section -->
        <div id="password-section" class="settings-section" style="display: none;">
            <div class="table-header">
                <h3><i class="fas fa-key"></i> Change Password</h3>
                <div class="table-info">Update your account password for security</div>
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
                        <div id="password-strength" class="password-strength"></div>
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
        
        <!-- Security Section -->
        <div id="security-section" class="settings-section" style="display: none;">
            <div class="table-header">
                <h3><i class="fas fa-shield-alt"></i> Security Settings</h3>
                <div class="table-info">Manage your account security</div>
            </div>
            
            <div style="padding: 2rem;">
                <div class="enhanced-stats-grid" style="margin-bottom: 2rem;">
                    <div class="stat-card success hover-lift">
                        <div class="stat-icon">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div class="stat-content">
                            <h3>Password</h3>
                            <div class="stat-value">Strong</div>
                            <div class="stat-change">
                                <i class="fas fa-shield-alt"></i> Last changed recently
                            </div>
                        </div>
                    </div>
                    
                    <div class="stat-card info hover-lift">
                        <div class="stat-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="stat-content">
                            <h3>Last Login</h3>
                            <div class="stat-value">Just now</div>
                            <div class="stat-change">
                                <i class="fas fa-info-circle"></i> Current session
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="info-item" style="margin-bottom: 2rem;">
                    <div class="info-label">
                        <i class="fas fa-history"></i>
                        Recent Activity
                    </div>
                    <div style="margin-top: 1rem;">
                        <p><strong>Today:</strong> Logged in from current device</p>
                        <p><strong>Account Status:</strong> <span style="color: var(--success);">Active & Secure</span></p>
                    </div>
                </div>
                
                <div class="form-actions">
                    <button type="button" class="btn btn-secondary" onclick="showSection('password', document.querySelector('[href=\'#password\']'))">
                        <i class="fas fa-key"></i>
                        <span>Change Password</span>
                    </button>
                </div>
            </div>
        </div>
        
        <!-- Danger Zone Section -->
        <div id="danger-section" class="settings-section" style="display: none;">
            <div class="table-header" style="background: var(--danger-light); border-color: var(--danger);">
                <h3><i class="fas fa-exclamation-triangle"></i> Danger Zone</h3>
                <div class="table-info">Irreversible and destructive actions</div>
            </div>
            
            <div style="padding: 2rem;">
                <div class="info-item" style="padding: 1.5rem; background: var(--danger-light); border-radius: var(--radius-xl); border-left: 4px solid var(--danger); margin-bottom: 2rem;">
                    <div class="info-label" style="color: var(--danger); margin-bottom: 1rem;">
                        <i class="fas fa-exclamation-triangle"></i>
                        Warning: Account Deletion
                    </div>
                    <p style="color: var(--text-secondary); font-size: 0.875rem; line-height: 1.6; margin-bottom: 1rem;">
                        Once you delete your account, there is no going back. This action cannot be undone and will permanently delete your account and all associated data.
                    </p>
                    <ul style="color: var(--text-secondary); font-size: 0.875rem; line-height: 1.6;">
                        <li>All your personal information will be permanently deleted</li>
                        <li>You will lose access to all your data</li>
                        <li>This action cannot be reversed</li>
                    </ul>
                </div>
                
                <form method="POST" id="delete-form" onsubmit="return confirmDeletion()">
                    <div class="form-group">
                        <label for="delete_password">Confirm your password to delete account</label>
                        <input type="password" 
                               id="delete_password"
                               name="delete_password" 
                               placeholder="Enter your password to confirm deletion" 
                               required>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" name="delete_account" class="btn btn-danger">
                            <i class="fas fa-trash-alt"></i>
                            <span>Delete My Account</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    // Settings navigation
    function showSection(sectionId, element) {
        // Hide all sections
        document.querySelectorAll('.settings-section').forEach(section => {
            section.style.display = 'none';
        });
        
        // Remove active class from all nav items
        document.querySelectorAll('.filter-btn').forEach(btn => {
            btn.classList.remove('active');
        });
        
        // Show selected section
        document.getElementById(sectionId + '-section').style.display = 'block';
        
        // Add active class to clicked nav item
        element.classList.add('active');
    }
    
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
            
            function updatePasswordStrength() {
                const password = newPassword.value;
                const strengthDiv = document.getElementById('password-strength');
                let strength = 0;
                let feedback = [];
                
                if (password.length >= 8) {
                    strength++;
                } else {
                    feedback.push('At least 8 characters');
                }
                
                if (/[a-z]/.test(password)) {
                    strength++;
                } else {
                    feedback.push('Lowercase letter');
                }
                
                if (/[A-Z]/.test(password)) {
                    strength++;
                } else {
                    feedback.push('Uppercase letter');
                }
                
                if (/[0-9]/.test(password)) {
                    strength++;
                } else {
                    feedback.push('Number');
                }
                
                if (/[^A-Za-z0-9]/.test(password)) {
                    strength++;
                } else {
                    feedback.push('Special character');
                }
                
                const strengthText = ['Very Weak', 'Weak', 'Fair', 'Good', 'Strong'][strength];
                const strengthColor = ['#dc3545', '#fd7e14', '#ffc107', '#20c997', '#28a745'][strength];
                
                strengthDiv.innerHTML = `
                    <div style="margin-top: 0.5rem;">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.25rem;">
                            <span style="font-size: 0.875rem; color: ${strengthColor};">Password Strength: ${strengthText}</span>
                            <span style="font-size: 0.875rem; color: var(--text-tertiary);">${strength}/5</span>
                        </div>
                        <div style="width: 100%; height: 4px; background: var(--gray-200); border-radius: 2px; overflow: hidden;">
                            <div style="width: ${(strength/5)*100}%; height: 100%; background: ${strengthColor}; transition: all 0.3s ease;"></div>
                        </div>
                        ${feedback.length > 0 ? `<div style="font-size: 0.75rem; color: var(--text-tertiary); margin-top: 0.25rem;">Missing: ${feedback.join(', ')}</div>` : ''}
                    </div>
                `;
            }
            
            newPassword.addEventListener('input', function() {
                validatePasswords();
                updatePasswordStrength();
            });
            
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
    });
    
    // Account deletion confirmation
    function confirmDeletion() {
        const confirmation = prompt('Type "DELETE" to confirm account deletion:');
        if (confirmation !== 'DELETE') {
            showToast('Account deletion cancelled', 'info');
            return false;
        }
        
        const finalConfirm = confirm('Are you absolutely sure? This action cannot be undone and will permanently delete your account and all data.');
        if (!finalConfirm) {
            showToast('Account deletion cancelled', 'info');
            return false;
        }
        
        return true;
    }
</script>

<?php include 'components/footer.php'; ?>
