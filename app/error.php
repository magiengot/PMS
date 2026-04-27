<?php
require_once __DIR__ . '/../src/core/auth.php';

$pageTitle = 'Error';
$isLoggedIn = isLoggedIn();
$isAdmin = isAdmin();
$errorCode = isset($_GET['code']) ? intval($_GET['code']) : 404;
$errorMessage = isset($_GET['msg']) ? htmlspecialchars($_GET['msg']) : 'Page not found';

include 'components/header.php';
?>

<!-- Enhanced Error Page -->
<div class="error-container fade-in-up">
    <div class="error-code"><?php echo $errorCode; ?></div>
    <div class="error-message">
        <?php 
        switch($errorCode) {
            case 403:
                echo 'Access Denied';
                break;
            case 404:
                echo 'Page Not Found';
                break;
            case 500:
                echo 'Server Error';
                break;
            default:
                echo 'Error';
        }
        ?>
    </div>
    <div class="error-description"><?php echo $errorMessage; ?></div>
    <div class="error-actions">
        <a href="<?php echo strpos($_SERVER['PHP_SELF'], '/app/') !== false ? '../' : ''; ?>index.php" class="btn btn-primary">
            <i class="fas fa-home"></i> 
            <span>Back to Home</span>
        </a>
        <a href="<?php echo strpos($_SERVER['PHP_SELF'], '/app/') !== false ? '' : 'app/'; ?>user-dashboard.php" class="btn btn-secondary">
            <i class="fas fa-box"></i> 
            <span>Browse Products</span>
        </a>
        <?php if($isLoggedIn): ?>
            <a href="<?php echo $isAdmin ? 'admin-dashboard.php' : 'user-dashboard.php'; ?>" class="btn btn-secondary">
                <i class="fas fa-tachometer-alt"></i> 
                <span>Dashboard</span>
            </a>
        <?php endif; ?>
    </div>
</div>

<?php include 'components/footer.php'; ?>
