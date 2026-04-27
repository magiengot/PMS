<?php
// Header component - included at top of pages
// Include auth functions if not already included
if (!function_exists('isLoggedIn')) {
    require_once __DIR__ . '/../../src/core/auth.php';
}

if (!isset($isLoggedIn)) {
    $isLoggedIn = isLoggedIn();
    $isAdmin = isAdmin();
}

// Get current page for navigation highlighting
$currentPage = basename($_SERVER['PHP_SELF']);
$currentDir = basename(dirname($_SERVER['PHP_SELF']));
?>
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? htmlspecialchars($pageTitle) . ' - ' : ''; ?>Product Management System</title>
    
    <!-- Theme Initialization Script (must be before CSS) -->
    <script>
        // Initialize theme immediately to prevent flash
        (function() {
            const savedTheme = localStorage.getItem('theme') || 'light';
            document.documentElement.setAttribute('data-theme', savedTheme);
        })();
    </script>
    
    <!-- DIRECT DARK THEME FIX - INLINE CSS -->
    <style>
        /* FORCE DARK THEME - MAXIMUM PRIORITY */
        html[data-theme="dark"] {
            background: #0f172a !important;
        }
        
        html[data-theme="dark"] body {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%) !important;
            color: #ffffff !important;
        }
        
        /* Input fields - FORCE DARK */
        html[data-theme="dark"] input,
        html[data-theme="dark"] textarea,
        html[data-theme="dark"] select {
            background: #334155 !important;
            border: 2px solid #475569 !important;
            color: #ffffff !important;
            border-radius: 8px !important;
        }
        
        /* NUCLEAR OPTION - Target every possible input selector */
        html[data-theme="dark"] input[type="text"],
        html[data-theme="dark"] input[type="email"],
        html[data-theme="dark"] input[type="password"],
        html[data-theme="dark"] input[type="number"],
        html[data-theme="dark"] input[type="tel"],
        html[data-theme="dark"] input[type="url"],
        html[data-theme="dark"] input[type="search"],
        html[data-theme="dark"] textarea,
        html[data-theme="dark"] select {
            background-color: #334155 !important;
            background: #334155 !important;
            border: 2px solid #475569 !important;
            border-color: #475569 !important;
            color: #ffffff !important;
            border-radius: 8px !important;
        }
        
        /* Force with attribute selectors */
        html[data-theme="dark"] *[type="text"],
        html[data-theme="dark"] *[type="email"],
        html[data-theme="dark"] *[type="password"] {
            background: #334155 !important;
            border: 2px solid #475569 !important;
            color: #ffffff !important;
        }
        
        /* Target specific IDs */
        html[data-theme="dark"] #username,
        html[data-theme="dark"] #password,
        html[data-theme="dark"] #fullname,
        html[data-theme="dark"] #email,
        html[data-theme="dark"] #role {
            background-color: #334155 !important;
            background: #334155 !important;
            border: 2px solid #475569 !important;
            color: #ffffff !important;
            border-radius: 8px !important;
        }
        
        /* Dark theme input class */
        html[data-theme="dark"] .dark-theme-input {
            background-color: #334155 !important;
            background: #334155 !important;
            border: 2px solid #475569 !important;
            color: #ffffff !important;
            border-radius: 8px !important;
        }
        
        /* THEME INPUT CLASS - RESPONSIVE TO THEME CHANGES */
        .theme-input {
            padding: 0.75rem 1rem;
            border-radius: 8px;
            transition: all 0.3s ease;
            width: 100%;
            font-size: 0.875rem;
        }
        
        /* Light theme styles */
        html[data-theme="light"] .theme-input {
            background-color: #ffffff !important;
            border: 2px solid #e5e5e5 !important;
            color: #171717 !important;
        }
        
        /* Dark theme styles */
        html[data-theme="dark"] .theme-input {
            background-color: #334155 !important;
            border: 2px solid #475569 !important;
            color: #ffffff !important;
        }
        
        /* Focus states */
        html[data-theme="light"] .theme-input:focus {
            background-color: #ffffff !important;
            border-color: #6366f1 !important;
            color: #171717 !important;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1) !important;
        }
        
        html[data-theme="dark"] .theme-input:focus {
            background-color: #1e293b !important;
            border-color: #6366f1 !important;
            color: #ffffff !important;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.3) !important;
        }
        
        /* Placeholder styles */
        html[data-theme="light"] .theme-input::placeholder {
            color: #94a3b8 !important;
        }
        
        html[data-theme="dark"] .theme-input::placeholder {
            color: #94a3b8 !important;
        }
        
        /* Select options */
        html[data-theme="dark"] .theme-input option {
            background-color: #334155 !important;
            color: #ffffff !important;
        }
        
        html[data-theme="light"] .theme-input option {
            background-color: #ffffff !important;
            color: #171717 !important;
        }
        
        /* SPECIFIC TARGETING FOR PROBLEMATIC FIELDS */
        html[data-theme="dark"] input#username,
        html[data-theme="dark"] input#password {
            background-color: #334155 !important;
            background: #334155 !important;
            border: 2px solid #475569 !important;
            color: #ffffff !important;
            border-radius: 8px !important;
        }
        
        html[data-theme="light"] input#username,
        html[data-theme="light"] input#password {
            background-color: #ffffff !important;
            background: #ffffff !important;
            border: 2px solid #e5e5e5 !important;
            color: #171717 !important;
            border-radius: 8px !important;
        }
        
        /* Override browser default styles for required fields */
        html[data-theme="dark"] input[required] {
            background-color: #334155 !important;
            background: #334155 !important;
            border: 2px solid #475569 !important;
            color: #ffffff !important;
            border-radius: 8px !important;
        }
        
        html[data-theme="light"] input[required] {
            background-color: #ffffff !important;
            background: #ffffff !important;
            border: 2px solid #e5e5e5 !important;
            color: #171717 !important;
            border-radius: 8px !important;
        }
        
        /* Override any browser validation styles */
        html[data-theme="dark"] input:valid,
        html[data-theme="dark"] input:invalid {
            background-color: #334155 !important;
            background: #334155 !important;
            border: 2px solid #475569 !important;
            color: #ffffff !important;
        }
        
        html[data-theme="light"] input:valid,
        html[data-theme="light"] input:invalid {
            background-color: #ffffff !important;
            background: #ffffff !important;
            border: 2px solid #e5e5e5 !important;
            color: #171717 !important;
        }
        
        /* Force override any autofill styles */
        html[data-theme="dark"] input:-webkit-autofill,
        html[data-theme="dark"] input:-webkit-autofill:hover,
        html[data-theme="dark"] input:-webkit-autofill:focus {
            -webkit-box-shadow: 0 0 0 1000px #334155 inset !important;
            -webkit-text-fill-color: #ffffff !important;
            border: 2px solid #475569 !important;
        }
        
        html[data-theme="light"] input:-webkit-autofill,
        html[data-theme="light"] input:-webkit-autofill:hover,
        html[data-theme="light"] input:-webkit-autofill:focus {
            -webkit-box-shadow: 0 0 0 1000px #ffffff inset !important;
            -webkit-text-fill-color: #171717 !important;
            border: 2px solid #e5e5e5 !important;
        }
        
        /* Override any form-group styles */
        html[data-theme="dark"] .form-group input,
        html[data-theme="dark"] .form-group textarea,
        html[data-theme="dark"] .form-group select {
            background-color: #334155 !important;
            background: #334155 !important;
            border: 2px solid #475569 !important;
            color: #ffffff !important;
        }
        
        html[data-theme="dark"] input:focus,
        html[data-theme="dark"] textarea:focus,
        html[data-theme="dark"] select:focus {
            background: #1e293b !important;
            border-color: #6366f1 !important;
            color: #ffffff !important;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.3) !important;
        }
        
        html[data-theme="dark"] input::placeholder,
        html[data-theme="dark"] textarea::placeholder {
            color: #94a3b8 !important;
        }
        
        /* Labels - FORCE WHITE */
        html[data-theme="dark"] label {
            color: #ffffff !important;
        }
        
        /* Containers - FORCE DARK */
        html[data-theme="dark"] .enhanced-table-container {
            background: #1e293b !important;
            border: 1px solid #334155 !important;
        }
        
        /* Headers - FORCE GRADIENT */
        html[data-theme="dark"] .table-header {
            background: linear-gradient(135deg, #6366f1 0%, #7c3aed 100%) !important;
            color: #ffffff !important;
        }
        
        html[data-theme="dark"] .dashboard-header {
            background: linear-gradient(135deg, #6366f1 0%, #7c3aed 100%) !important;
            color: #ffffff !important;
        }
        
        /* Buttons - FORCE STYLING */
        html[data-theme="dark"] .btn {
            background: #6366f1 !important;
            color: #ffffff !important;
            border: 2px solid #6366f1 !important;
        }
        
        html[data-theme="dark"] .btn-secondary {
            background: #475569 !important;
            color: #ffffff !important;
            border: 2px solid #475569 !important;
        }
        
        html[data-theme="dark"] .btn:hover {
            background: #4f46e5 !important;
            transform: translateY(-2px) !important;
        }
        
        /* All text - FORCE WHITE */
        html[data-theme="dark"] h1, html[data-theme="dark"] h2, html[data-theme="dark"] h3,
        html[data-theme="dark"] h4, html[data-theme="dark"] h5, html[data-theme="dark"] h6,
        html[data-theme="dark"] p, html[data-theme="dark"] span, html[data-theme="dark"] div {
            color: #ffffff !important;
        }
        
        /* Header elements */
        html[data-theme="dark"] .enhanced-header {
            background: rgba(15, 23, 42, 0.95) !important;
            backdrop-filter: blur(20px) !important;
            border-bottom: 1px solid #334155 !important;
        }
        
        /* Navigation */
        html[data-theme="dark"] .breadcrumb-item a {
            color: #cbd5e1 !important;
        }
        
        html[data-theme="dark"] .breadcrumb-item.active {
            color: #ffffff !important;
        }
        
        /* User info */
        html[data-theme="dark"] .user-info {
            background: #334155 !important;
            border: 2px solid #475569 !important;
        }
        
        html[data-theme="dark"] .user-name {
            color: #ffffff !important;
        }
        
        /* Quick actions */
        html[data-theme="dark"] .quick-action-btn {
            background: #334155 !important;
            border: 2px solid #475569 !important;
            color: #cbd5e1 !important;
        }
        
        html[data-theme="dark"] .quick-action-btn:hover {
            background: rgba(99, 102, 241, 0.2) !important;
            color: #6366f1 !important;
            border-color: #6366f1 !important;
        }
        
        /* Footer */
        html[data-theme="dark"] .enhanced-footer {
            background: #1e293b !important;
            border-top: 1px solid #334155 !important;
        }
        
        /* Override any white backgrounds */
        html[data-theme="dark"] * {
            background-color: transparent;
        }
        
        html[data-theme="dark"] input,
        html[data-theme="dark"] textarea,
        html[data-theme="dark"] select,
        html[data-theme="dark"] .enhanced-table-container,
        html[data-theme="dark"] .enhanced-header,
        html[data-theme="dark"] .enhanced-footer {
            background-color: inherit !important;
        }
    </style>
    
    <!-- AGGRESSIVE JAVASCRIPT FIX FOR DARK THEME -->
    <script>
        // Force dark theme styling with JavaScript - NUCLEAR OPTION
        function forceDarkThemeStyles() {
            const theme = document.documentElement.getAttribute('data-theme');
            if (theme === 'dark') {
                // SPECIFIC TARGETING - Force by ID
                const usernameField = document.getElementById('username');
                const passwordField = document.getElementById('password');
                const fullnameField = document.getElementById('fullname');
                const emailField = document.getElementById('email');
                const roleField = document.getElementById('role');
                
                // Force specific fields by ID
                [usernameField, passwordField, fullnameField, emailField, roleField].forEach(field => {
                    if (field) {
                        field.style.setProperty('background-color', '#334155', 'important');
                        field.style.setProperty('background', '#334155', 'important');
                        field.style.setProperty('border', '2px solid #475569', 'important');
                        field.style.setProperty('color', '#ffffff', 'important');
                        field.style.setProperty('border-radius', '8px', 'important');
                        
                        // Also set the CSS class
                        field.classList.add('dark-theme-input');
                    }
                });
                
                // Force ALL input elements with every possible selector
                const allInputs = document.querySelectorAll('input, textarea, select, input[type="text"], input[type="password"], input[type="email"]');
                allInputs.forEach(input => {
                    input.style.setProperty('background-color', '#334155', 'important');
                    input.style.setProperty('background', '#334155', 'important');
                    input.style.setProperty('border', '2px solid #475569', 'important');
                    input.style.setProperty('color', '#ffffff', 'important');
                    input.style.setProperty('border-radius', '8px', 'important');
                });
                
                // Force all labels
                const labels = document.querySelectorAll('label');
                labels.forEach(label => {
                    label.style.setProperty('color', '#ffffff', 'important');
                });
                
                // Force containers
                const containers = document.querySelectorAll('.enhanced-table-container');
                containers.forEach(container => {
                    container.style.setProperty('background-color', '#1e293b', 'important');
                    container.style.setProperty('border-color', '#334155', 'important');
                });
                
                // Force headers
                const headers = document.querySelectorAll('.table-header, .dashboard-header');
                headers.forEach(header => {
                    header.style.setProperty('background', 'linear-gradient(135deg, #6366f1 0%, #7c3aed 100%)', 'important');
                    header.style.setProperty('color', '#ffffff', 'important');
                });
                
                // Force all text elements
                const textElements = document.querySelectorAll('h1, h2, h3, h4, h5, h6, p, span, div');
                textElements.forEach(element => {
                    if (!element.classList.contains('btn') && !element.classList.contains('enhanced-badge')) {
                        element.style.setProperty('color', '#ffffff', 'important');
                    }
                });
                
                // Force body background
                document.body.style.setProperty('background', 'linear-gradient(135deg, #0f172a 0%, #1e293b 100%)', 'important');
                document.body.style.setProperty('color', '#ffffff', 'important');
                
                console.log('Dark theme styles applied!');
            }
        }
        
        // Run immediately
        forceDarkThemeStyles();
        
        // Run after DOM is loaded
        document.addEventListener('DOMContentLoaded', forceDarkThemeStyles);
        
        // Run after a delay to catch any dynamically loaded content
        setTimeout(forceDarkThemeStyles, 100);
        setTimeout(forceDarkThemeStyles, 500);
        setTimeout(forceDarkThemeStyles, 1000);
        
        // Watch for theme changes
        const observer = new MutationObserver(function(mutations) {
            mutations.forEach(function(mutation) {
                if (mutation.type === 'attributes' && mutation.attributeName === 'data-theme') {
                    setTimeout(forceDarkThemeStyles, 50);
                }
            });
        });
        
        observer.observe(document.documentElement, {
            attributes: true,
            attributeFilter: ['data-theme']
        });
    </script>
    
    <link rel="stylesheet" href="<?php 
        // Simple and reliable CSS path detection
        $currentPath = $_SERVER['PHP_SELF'];
        $cssPath = '';
        
        if (strpos($currentPath, '/app/products/') !== false || 
            strpos($currentPath, '/app/admin/') !== false || 
            strpos($currentPath, '/app/auth/') !== false) {
            // We're in a subdirectory of app (products/, admin/, auth/)
            $cssPath = '../../public/css/style.css';
        } elseif (strpos($currentPath, '/app/') !== false) {
            // We're directly in app directory
            $cssPath = '../public/css/style.css';
        } else {
            // We're in root directory
            $cssPath = 'public/css/style.css';
        }
        
        echo $cssPath;
    ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Enhanced UX Meta Tags -->
    <meta name="description" content="Modern Product Management System - Efficient inventory management with real-time tracking">
    <meta name="theme-color" content="#6366f1">
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>📦</text></svg>">
    
    <!-- Progressive Web App Support -->
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="apple-mobile-web-app-title" content="PMS">
</head>
<body class="fade-in-up">
    <!-- Loading Overlay -->
    <div id="loading-overlay" class="loading-overlay">
        <div class="loading-spinner">
            <div class="spinner"></div>
            <p>Loading...</p>
        </div>
    </div>

    <!-- Toast Notifications Container -->
    <div id="toast-container" class="toast-container"></div>

    <!-- Enhanced Header with Better Navigation -->
    <header class="enhanced-header">
        <div class="header-content">
            <!-- Logo with Breadcrumb -->
            <div class="logo-section">
                <a href="<?php 
                    // Smart path detection for logo/home
                    if (strpos($_SERVER['PHP_SELF'], '/app/products/') !== false || 
                        strpos($_SERVER['PHP_SELF'], '/app/admin/') !== false || 
                        strpos($_SERVER['PHP_SELF'], '/app/auth/') !== false) {
                        echo '../../index.php';
                    } elseif (strpos($_SERVER['PHP_SELF'], '/app/') !== false) {
                        echo '../index.php';
                    } else {
                        echo 'index.php';
                    }
                ?>" class="logo hover-lift">
                    <i class="fas fa-cube"></i>
                    <span class="logo-text">PMS</span>
                </a>
                
                <!-- Breadcrumb Navigation -->
                <nav class="breadcrumb" aria-label="Breadcrumb">
                    <ol class="breadcrumb-list">
                        <li class="breadcrumb-item">
                            <a href="<?php 
                                // Smart path detection for breadcrumb home
                                if (strpos($_SERVER['PHP_SELF'], '/app/products/') !== false || 
                                    strpos($_SERVER['PHP_SELF'], '/app/admin/') !== false || 
                                    strpos($_SERVER['PHP_SELF'], '/app/auth/') !== false) {
                                    echo '../../index.php';
                                } elseif (strpos($_SERVER['PHP_SELF'], '/app/') !== false) {
                                    echo '../index.php';
                                } else {
                                    echo 'index.php';
                                }
                            ?>">
                                <i class="fas fa-home"></i> Home
                            </a>
                        </li>
                        <?php if($isLoggedIn): ?>
                            <li class="breadcrumb-separator"><i class="fas fa-chevron-right"></i></li>
                            <li class="breadcrumb-item">
                                <a href="<?php 
                                    // Smart path detection for dashboard
                                    if (strpos($_SERVER['PHP_SELF'], '/app/products/') !== false || 
                                        strpos($_SERVER['PHP_SELF'], '/app/admin/') !== false || 
                                        strpos($_SERVER['PHP_SELF'], '/app/auth/') !== false) {
                                        echo '../' . ($isAdmin ? 'admin-dashboard.php' : 'user-dashboard.php');
                                    } else {
                                        echo ($isAdmin ? 'admin-dashboard.php' : 'user-dashboard.php');
                                    }
                                ?>">
                                    <i class="fas fa-tachometer-alt"></i> Dashboard
                                </a>
                            </li>
                            <?php if(isset($pageTitle) && $pageTitle !== 'Admin Dashboard' && $pageTitle !== 'User Dashboard'): ?>
                                <li class="breadcrumb-separator"><i class="fas fa-chevron-right"></i></li>
                                <li class="breadcrumb-item active">
                                    <?php echo htmlspecialchars($pageTitle); ?>
                                </li>
                            <?php endif; ?>
                        <?php endif; ?>
                    </ol>
                </nav>
            </div>

            <!-- Enhanced Navigation -->
            <div class="nav-right">
                <?php if($isLoggedIn): ?>
                    <!-- Quick Actions Menu -->
                    <div class="quick-actions">
                        <?php if($isAdmin): ?>
                            <a href="<?php 
                                // Smart path detection for add product
                                if (strpos($_SERVER['PHP_SELF'], '/app/products/') !== false) {
                                    echo 'add.php';
                                } elseif (strpos($_SERVER['PHP_SELF'], '/app/admin/') !== false || 
                                          strpos($_SERVER['PHP_SELF'], '/app/auth/') !== false) {
                                    echo '../products/add.php';
                                } else {
                                    echo 'products/add.php';
                                }
                            ?>" 
                               class="quick-action-btn" 
                               title="Add New Product"
                               data-tooltip="Add Product">
                                <i class="fas fa-plus"></i>
                            </a>
                        <?php endif; ?>
                        
                        <button class="quick-action-btn" 
                                onclick="toggleTheme()" 
                                title="Toggle Theme"
                                data-tooltip="Dark Mode">
                            <i class="fas fa-moon" id="theme-icon"></i>
                        </button>
                    </div>

                    <!-- User Profile Section -->
                    <div class="user-profile-section">
                        <div class="user-info hover-lift">
                            <div class="user-avatar">
                                <i class="fas fa-user-circle"></i>
                            </div>
                            <div class="user-details">
                                <div class="user-name"><?php echo htmlspecialchars(getUserName()); ?></div>
                                <span class="user-role role-<?php echo $isAdmin ? 'admin' : 'user'; ?>">
                                    <i class="fas fa-<?php echo $isAdmin ? 'crown' : 'user'; ?>"></i>
                                    <?php echo $isAdmin ? 'ADMIN' : 'USER'; ?>
                                </span>
                            </div>
                        </div>
                        
                        <!-- User Dropdown Menu -->
                        <div class="user-dropdown">
                            <button class="dropdown-toggle" onclick="toggleUserMenu()">
                                <i class="fas fa-chevron-down"></i>
                            </button>
                            <div class="dropdown-menu" id="user-menu">
                                <a href="<?php 
                                    // Smart path detection for profile
                                    if (strpos($_SERVER['PHP_SELF'], '/app/products/') !== false || 
                                        strpos($_SERVER['PHP_SELF'], '/app/admin/') !== false || 
                                        strpos($_SERVER['PHP_SELF'], '/app/auth/') !== false) {
                                        echo '../auth/profile.php';
                                    } else {
                                        echo 'auth/profile.php';
                                    }
                                ?>" class="dropdown-item">
                                    <i class="fas fa-user"></i> My Profile
                                </a>
                                <a href="<?php 
                                    // Smart path detection for settings
                                    if (strpos($_SERVER['PHP_SELF'], '/app/products/') !== false || 
                                        strpos($_SERVER['PHP_SELF'], '/app/admin/') !== false || 
                                        strpos($_SERVER['PHP_SELF'], '/app/auth/') !== false) {
                                        echo '../settings.php';
                                    } else {
                                        echo 'settings.php';
                                    }
                                ?>" class="dropdown-item">
                                    <i class="fas fa-cog"></i> Account Settings
                                </a>
                                <?php if($isAdmin): ?>
                                    <a href="<?php 
                                        // Smart path detection for users
                                        if (strpos($_SERVER['PHP_SELF'], '/app/admin/') !== false) {
                                            echo 'users.php';
                                        } elseif (strpos($_SERVER['PHP_SELF'], '/app/products/') !== false || 
                                                  strpos($_SERVER['PHP_SELF'], '/app/auth/') !== false) {
                                            echo '../admin/users.php';
                                        } else {
                                            echo 'admin/users.php';
                                        }
                                    ?>" class="dropdown-item">
                                        <i class="fas fa-users"></i> Manage Users
                                    </a>
                                <?php endif; ?>
                                <?php if($isAdmin): ?>
                                <a href="<?php 
                                    // Smart path detection for activity log
                                    if (strpos($_SERVER['PHP_SELF'], '/app/admin/') !== false) {
                                        echo 'activity_log.php';
                                    } elseif (strpos($_SERVER['PHP_SELF'], '/app/products/') !== false || 
                                              strpos($_SERVER['PHP_SELF'], '/app/auth/') !== false) {
                                        echo '../admin/activity_log.php';
                                    } else {
                                        echo 'admin/activity_log.php';
                                    }
                                ?>" class="dropdown-item">
                                    <i class="fas fa-chart-line"></i> Activity Log
                                </a>
                                <?php endif; ?>
                                <div class="dropdown-divider"></div>
                                <a href="<?php 
                                    // Smart path detection for logout
                                    if (strpos($_SERVER['PHP_SELF'], '/app/products/') !== false || 
                                        strpos($_SERVER['PHP_SELF'], '/app/admin/') !== false || 
                                        strpos($_SERVER['PHP_SELF'], '/app/auth/') !== false) {
                                        echo '../auth/logout.php';
                                    } else {
                                        echo 'auth/logout.php';
                                    }
                                ?>" class="dropdown-item logout-item">
                                    <i class="fas fa-sign-out-alt"></i> Sign Out
                                </a>
                            </div>
                        </div>
                    </div>
                <?php else: ?>
                    <!-- Guest Navigation -->
                    <div class="guest-nav">
                        <span class="guest-badge">
                            <i class="fas fa-user-circle"></i> 
                            <span>Guest Mode</span>
                        </span>
                        <a href="<?php 
                            // Smart path detection for login
                            if (strpos($_SERVER['PHP_SELF'], '/app/products/') !== false || 
                                strpos($_SERVER['PHP_SELF'], '/app/admin/') !== false || 
                                strpos($_SERVER['PHP_SELF'], '/app/auth/') !== false) {
                                echo '../auth/login.php';
                            } else {
                                echo 'auth/login.php';
                            }
                        ?>" class="nav-link login-btn">
                            <i class="fas fa-sign-in-alt"></i> 
                            <span>Sign In</span>
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Progress Bar for Page Loading -->
        <div class="progress-bar" id="progress-bar"></div>
    </header>
    
    <!-- Toast Notifications Container -->
    <div id="toast-container" style="position: fixed; top: 1rem; right: 1rem; z-index: 9999; display: flex; flex-direction: column; gap: 0.5rem;"></div>
    
    <!-- Loading Overlay -->
    <div id="loading-overlay" style="display: none; position: fixed; inset: 0; background: rgba(0, 0, 0, 0.5); backdrop-filter: blur(4px); z-index: 9998; align-items: center; justify-content: center;">
        <div style="text-align: center; color: white;">
            <i class="fas fa-spinner fa-spin" style="font-size: 3rem; margin-bottom: 1rem;"></i>
            <p style="font-size: 1.25rem; font-weight: 600;">Loading...</p>
        </div>
    </div>
    
    <!-- Main Content with Enhanced Layout -->
    <main class="enhanced-main">
        <div class="container">
            <!-- Page Status Indicator -->
            <div class="page-status" id="page-status">
                <div class="status-indicator online">
                    <i class="fas fa-circle"></i>
                    <span>System Online</span>
                </div>
                <div class="last-updated">
                    Last updated: <span id="last-updated-time"><?php echo date('M j, Y g:i A'); ?></span>
                </div>
            </div>
