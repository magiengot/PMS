<?php
require_once __DIR__ . '/../../src/config/database.php';
require_once __DIR__ . '/../../src/core/auth.php';

// Only admins can manage users
requireAdmin();

if (!canManageUsers()) {
    header("Location: ../../error.php?code=403&msg=You do not have permission to manage users.");
    exit();
}

$pageTitle = 'User Management';
$conn = getConnection();
$isLoggedIn = true;
$isAdmin = true;
$error = '';
$success = '';

// Handle user deletion
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    
    // Prevent self-deletion
    if ($id == getUserId()) {
        $error = "You cannot delete your own account";
    } else {
        try {
            $stmt = $conn->prepare("DELETE FROM users WHERE id = :id");
            $stmt->execute([':id' => $id]);
            $success = "User deleted successfully";
        } catch (PDOException $e) {
            $error = "Error deleting user: " . $e->getMessage();
        }
    }
}

// Handle add user
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_user'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $role = $_POST['role'];
    $fullname = trim($_POST['fullname']);
    $email = trim($_POST['email']);
    
    // Validate input
    if (empty($username)) {
        $error = "Username is required";
    } elseif (strlen($username) < 3) {
        $error = "Username must be at least 3 characters";
    } elseif (empty($password)) {
        $error = "Password is required";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters";
    } elseif (!in_array($role, ['admin', 'user'])) {
        $error = "Invalid role selected";
    } else {
        try {
            // Insert user
            $stmt = $conn->prepare("INSERT INTO users (username, password, role) VALUES (:username, :password, :role)");
            $stmt->execute([
                ':username' => $username,
                ':password' => password_hash($password, PASSWORD_DEFAULT),
                ':role' => $role
            ]);
            
            $userId = $conn->lastInsertId();
            
            // Create profile
            $stmt = $conn->prepare("INSERT INTO user_profiles (user_id, fullname, email) VALUES (:user_id, :fullname, :email)");
            $stmt->execute([
                ':user_id' => $userId,
                ':fullname' => $fullname,
                ':email' => $email
            ]);
            
            $success = "User added successfully";
        } catch (PDOException $e) {
            $error = "Error: Username already exists or invalid data";
        }
    }
}

// Get all users with statistics
$users = $conn->query("
    SELECT u.*, p.fullname, p.email 
    FROM users u 
    LEFT JOIN user_profiles p ON u.id = p.user_id 
    ORDER BY u.id DESC
")->fetchAll(PDO::FETCH_ASSOC);
$userStats = $conn->query("SELECT 
    COUNT(*) as total_users,
    COUNT(CASE WHEN role = 'admin' THEN 1 END) as admin_count,
    COUNT(CASE WHEN role = 'user' THEN 1 END) as user_count,
    COUNT(CASE WHEN created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY) THEN 1 END) as recent_users
FROM users")->fetch(PDO::FETCH_ASSOC);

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

<!-- Enhanced User Management Header -->
<div class="dashboard-header fade-in-up">
    <div class="header-content-wrapper">
        <div class="header-text">
            <h1><i class="fas fa-users-cog"></i> User Management</h1>
            <p>Manage system users and permissions</p>
        </div>
        <div class="header-actions">
            <a href="../admin-dashboard.php" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back to Dashboard
            </a>
        </div>
    </div>
</div>

<!-- User Statistics -->
<div class="enhanced-stats-grid fade-in-up">
    <div class="stat-card primary hover-lift">
        <div class="stat-icon">
            <i class="fas fa-users"></i>
        </div>
        <div class="stat-content">
            <h3>Total Users</h3>
            <div class="stat-value"><?php echo number_format($userStats['total_users']); ?></div>
            <div class="stat-change">
                <i class="fas fa-info-circle"></i> All accounts
            </div>
        </div>
    </div>
    
    <div class="stat-card warning hover-lift">
        <div class="stat-icon">
            <i class="fas fa-crown"></i>
        </div>
        <div class="stat-content">
            <h3>Administrators</h3>
            <div class="stat-value"><?php echo number_format($userStats['admin_count']); ?></div>
            <div class="stat-change">
                <i class="fas fa-shield-alt"></i> Admin access
            </div>
        </div>
    </div>
    
    <div class="stat-card success hover-lift">
        <div class="stat-icon">
            <i class="fas fa-user"></i>
        </div>
        <div class="stat-content">
            <h3>Regular Users</h3>
            <div class="stat-value"><?php echo number_format($userStats['user_count']); ?></div>
            <div class="stat-change">
                <i class="fas fa-user-check"></i> Standard access
            </div>
        </div>
    </div>
    
    <div class="stat-card info hover-lift">
        <div class="stat-icon">
            <i class="fas fa-user-plus"></i>
        </div>
        <div class="stat-content">
            <h3>New Users</h3>
            <div class="stat-value"><?php echo number_format($userStats['recent_users']); ?></div>
            <div class="stat-change">
                <i class="fas fa-calendar"></i> Last 30 days
            </div>
        </div>
    </div>
</div>

<!-- Add User Form -->
<div class="enhanced-table-container fade-in-up">
    <div class="table-header">
        <h3><i class="fas fa-user-plus"></i> Add New User</h3>
        <div class="table-info">Create a new user account with appropriate permissions</div>
    </div>
    
    <div style="padding: 2rem;">
        <form method="POST" id="add-user-form">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; margin-bottom: 2rem;">
                <div class="form-group">
                    <label for="username">Username <span style="color: var(--danger);">*</span></label>
                    <input type="text" 
                           id="username"
                           name="username" 
                           placeholder="Enter unique username" 
                           minlength="3"
                           class="theme-input"
                           required>
                </div>
                
                <div class="form-group">
                    <label for="fullname">Full Name</label>
                    <input type="text" 
                           id="fullname"
                           name="fullname" 
                           class="theme-input"
                           placeholder="Enter full name">
                </div>
                
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" 
                           id="email"
                           name="email" 
                           class="theme-input"
                           placeholder="user@example.com">
                </div>
                
                <div class="form-group">
                    <label for="role">User Role <span style="color: var(--danger);">*</span></label>
                    <select id="role" name="role" class="theme-input" required>
                        <option value="user">User - Standard Access</option>
                        <option value="admin">Admin - Full Access</option>
                    </select>
                </div>
            </div>
            
            <div class="form-group">
                <label for="password">Password <span style="color: var(--danger);">*</span></label>
                <input type="password" 
                       id="password"
                       name="password" 
                       placeholder="Enter secure password (min 6 characters)" 
                       minlength="6"
                       class="theme-input"
                       required>
            </div>
            
            <div class="form-actions">
                <button type="submit" name="add_user" class="btn btn-primary">
                    <i class="fas fa-user-plus"></i>
                    <span>Add User</span>
                </button>
                <button type="reset" class="btn btn-secondary">
                    <i class="fas fa-undo"></i>
                    <span>Reset Form</span>
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Users Table -->
<div class="enhanced-table-container fade-in-up">
    <div class="table-header">
        <h3><i class="fas fa-list"></i> System Users</h3>
        <div class="table-info">
            Showing <?php echo count($users); ?> users
        </div>
    </div>
    
    <div class="table-wrapper">
        <table class="enhanced-table">
            <thead>
                <tr>
                    <th><i class="fas fa-hashtag"></i> ID</th>
                    <th><i class="fas fa-user"></i> User</th>
                    <th><i class="fas fa-envelope"></i> Contact</th>
                    <th><i class="fas fa-shield-alt"></i> Role</th>
                    <th><i class="fas fa-calendar"></i> Created</th>
                    <th><i class="fas fa-cog"></i> Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($users as $user): ?>
                    <tr class="table-row hover-lift">
                        <td>
                            <div class="product-id">
                                <strong>#<?php echo $user['id']; ?></strong>
                            </div>
                        </td>
                        <td>
                            <div style="display: flex; align-items: center; gap: 1rem;">
                                <div style="width: 40px; height: 40px; border-radius: 50%; background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%); display: flex; align-items: center; justify-content: center; color: white; font-weight: bold;">
                                    <?php echo strtoupper(substr($user['username'], 0, 1)); ?>
                                </div>
                                <div>
                                    <div style="font-weight: 600; color: var(--text-primary);">
                                        <?php echo htmlspecialchars($user['username']); ?>
                                    </div>
                                    <?php if($user['fullname']): ?>
                                        <div style="font-size: 0.875rem; color: var(--text-secondary);">
                                            <?php echo htmlspecialchars($user['fullname']); ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div>
                                <?php if($user['email']): ?>
                                    <div style="color: var(--text-primary);">
                                        <i class="fas fa-envelope" style="margin-right: 0.5rem; color: var(--text-tertiary);"></i>
                                        <?php echo htmlspecialchars($user['email']); ?>
                                    </div>
                                <?php else: ?>
                                    <span style="color: var(--text-tertiary); font-style: italic;">No email provided</span>
                                <?php endif; ?>
                            </div>
                        </td>
                        <td>
                            <span class="enhanced-badge <?php echo $user['role'] === 'admin' ? 'badge-warning' : 'badge-success'; ?>">
                                <i class="fas fa-<?php echo $user['role'] === 'admin' ? 'crown' : 'user'; ?>"></i>
                                <?php echo strtoupper($user['role']); ?>
                            </span>
                        </td>
                        <td>
                            <div style="display: flex; flex-direction: column;">
                                <strong><?php echo date('M d, Y', strtotime($user['created_at'])); ?></strong>
                                <small style="color: var(--text-tertiary);"><?php echo date('g:i A', strtotime($user['created_at'])); ?></small>
                            </div>
                        </td>
                        <td>
                            <div class="action-buttons">
                                <?php if($user['id'] != getUserId()): ?>
                                    <button onclick="confirmDeleteUser(<?php echo $user['id']; ?>, '<?php echo htmlspecialchars($user['username']); ?>')" 
                                            class="action-btn-small danger" 
                                            data-tooltip="Delete User">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                <?php else: ?>
                                    <span class="enhanced-badge badge-info">
                                        <i class="fas fa-user-circle"></i>
                                        Current User
                                    </span>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
    // Form validation and enhancement
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('add-user-form');
        const usernameInput = document.getElementById('username');
        const passwordInput = document.getElementById('password');
        
        // Ensure theme inputs are properly styled
        function ensureThemeInputs() {
            const theme = document.documentElement.getAttribute('data-theme');
            
            // Specifically target the problematic fields
            const usernameField = document.getElementById('username');
            const passwordField = document.getElementById('password');
            
            if (theme === 'dark') {
                [usernameField, passwordField].forEach(field => {
                    if (field) {
                        field.style.setProperty('background-color', '#334155', 'important');
                        field.style.setProperty('background', '#334155', 'important');
                        field.style.setProperty('border', '2px solid #475569', 'important');
                        field.style.setProperty('color', '#ffffff', 'important');
                        field.style.setProperty('border-radius', '8px', 'important');
                        
                        // Remove any conflicting classes and re-add
                        field.classList.remove('theme-input');
                        setTimeout(() => field.classList.add('theme-input'), 10);
                    }
                });
            } else {
                [usernameField, passwordField].forEach(field => {
                    if (field) {
                        field.style.setProperty('background-color', '#ffffff', 'important');
                        field.style.setProperty('background', '#ffffff', 'important');
                        field.style.setProperty('border', '2px solid #e5e5e5', 'important');
                        field.style.setProperty('color', '#171717', 'important');
                        field.style.setProperty('border-radius', '8px', 'important');
                        
                        // Remove any conflicting classes and re-add
                        field.classList.remove('theme-input');
                        setTimeout(() => field.classList.add('theme-input'), 10);
                    }
                });
            }
            
            // Also handle all theme inputs
            const themeInputs = document.querySelectorAll('.theme-input');
            themeInputs.forEach(input => {
                // Force reapply the class to trigger CSS
                input.classList.remove('theme-input');
                setTimeout(() => {
                    input.classList.add('theme-input');
                }, 10);
            });
        }
        
        // Apply on load
        setTimeout(ensureThemeInputs, 100);
        
        // Watch for theme changes
        const observer = new MutationObserver(function(mutations) {
            mutations.forEach(function(mutation) {
                if (mutation.type === 'attributes' && mutation.attributeName === 'data-theme') {
                    setTimeout(ensureThemeInputs, 50);
                }
            });
        });
        
        observer.observe(document.documentElement, {
            attributes: true,
            attributeFilter: ['data-theme']
        });
        
        // Username validation
        usernameInput.addEventListener('input', function() {
            const username = this.value;
            if (username.length > 0 && username.length < 3) {
                this.setCustomValidity('Username must be at least 3 characters long');
            } else if (!/^[a-zA-Z0-9_]+$/.test(username)) {
                this.setCustomValidity('Username can only contain letters, numbers, and underscores');
            } else {
                this.setCustomValidity('');
            }
        });
        
        // Password strength indicator
        passwordInput.addEventListener('input', function() {
            const password = this.value;
            if (password.length > 0 && password.length < 6) {
                this.setCustomValidity('Password must be at least 6 characters long');
            } else {
                this.setCustomValidity('');
            }
        });
        
        // Form submission
        form.addEventListener('submit', function(e) {
            const submitBtn = form.querySelector('button[type="submit"]');
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Adding User...';
            submitBtn.disabled = true;
        });
    });
    
    // Confirm user deletion
    function confirmDeleteUser(id, username) {
        if (confirm(`Are you sure you want to delete user "${username}"?\n\nThis action cannot be undone and will permanently remove the user account.`)) {
            window.location.href = `?delete=${id}`;
        }
    }
    
    // Role selection helper
    document.getElementById('role').addEventListener('change', function() {
        const roleInfo = {
            'user': 'Standard user with read-only access to products',
            'admin': 'Administrator with full system access and management capabilities'
        };
        
        showToast(roleInfo[this.value], 'info', 2000);
    });
</script>

<?php include '../components/footer.php'; ?>
