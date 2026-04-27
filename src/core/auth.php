<?php
session_start();

/**
 * Check if user is logged in
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

/**
 * Check if user is admin
 */
function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

/**
 * Check if user is regular user (not admin)
 */
function isUser() {
    return isLoggedIn() && !isAdmin();
}

/**
 * Require user to be logged in
 * Redirects to login page if not authenticated
 */
function requireLogin() {
    if (!isLoggedIn()) {
        // Determine the correct path based on current location
        $path = strpos($_SERVER['PHP_SELF'], '/app/') !== false ? '../' : '';
        header("Location: {$path}app/auth/login.php");
        exit();
    }
}

/**
 * Require user to be admin
 * Redirects to error page if not admin
 */
function requireAdmin() {
    requireLogin();
    if (!isAdmin()) {
        $path = strpos($_SERVER['PHP_SELF'], '/app/') !== false ? '' : 'app/';
        header("Location: {$path}error.php?code=403&msg=Access denied. Admin only.");
        exit();
    }
}

/**
 * Require user to be regular user (not admin)
 * Used for user-only pages
 */
function requireUser() {
    requireLogin();
    if (isAdmin()) {
        $path = strpos($_SERVER['PHP_SELF'], '/app/') !== false ? '' : 'app/';
        header("Location: {$path}admin-dashboard.php");
        exit();
    }
}

/**
 * Get user name
 */
function getUserName() {
    return isset($_SESSION['username']) ? $_SESSION['username'] : '';
}

/**
 * Get user role
 */
function getUserRole() {
    return isset($_SESSION['role']) ? $_SESSION['role'] : '';
}

/**
 * Get user ID
 */
function getUserId() {
    return isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
}

/**
 * Check if user can edit product
 * Only admins can edit products
 */
function canEditProduct() {
    return isAdmin();
}

/**
 * Check if user can delete product
 * Only admins can delete products
 */
function canDeleteProduct() {
    return isAdmin();
}

/**
 * Check if user can add product
 * Only admins can add products
 */
function canAddProduct() {
    return isAdmin();
}

/**
 * Check if user can manage users
 * Only admins can manage users
 */
function canManageUsers() {
    return isAdmin();
}

/**
 * Check if user can access settings
 * Only admins can access settings
 */
function canAccessSettings() {
    return isAdmin();
}

/**
 * Check if user can backup database
 * Only admins can backup database
 */
function canBackupDatabase() {
    return isAdmin();
}

/**
 * Check if user can view activity logs
 * Only admins can view activity logs
 */
function canViewActivityLogs() {
    return isAdmin();
}

/**
 * Check if user can edit own profile
 * All logged-in users can edit own profile
 */
function canEditOwnProfile() {
    return isLoggedIn();
}

/**
 * Check if user can view own profile
 * All logged-in users can view own profile
 */
function canViewOwnProfile() {
    return isLoggedIn();
}

/**
 * Check if user can view products
 * Everyone can view products
 */
function canViewProducts() {
    return true;
}

/**
 * Check if user can search products
 * Everyone can search products
 */
function canSearchProducts() {
    return true;
}

/**
 * Check if user can filter products
 * Everyone can filter products
 */
function canFilterProducts() {
    return true;
}
?>
