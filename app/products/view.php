<?php
require_once __DIR__ . '/../../src/config/database.php';
require_once __DIR__ . '/../../src/core/auth.php';

$pageTitle = 'View Product';
$conn = getConnection();
$isLoggedIn = isLoggedIn();
$isAdmin = isAdmin();

if (!isset($_GET['id'])) {
    if ($isLoggedIn) {
        header("Location: ../admin-dashboard.php");
    } else {
        header("Location: ../../index.php");
    }
    exit();
}

$id = intval($_GET['id']);

$stmt = $conn->prepare("
    SELECT p.*, 
           creator.username as creator_username,
           updater.username as updater_username
    FROM products p
    LEFT JOIN users creator ON p.created_by = creator.id
    LEFT JOIN users updater ON p.updated_by = updater.id
    WHERE p.id = :id
");
$stmt->execute([':id' => $id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    if ($isLoggedIn) {
        header("Location: ../admin-dashboard.php?msg=Product not found");
    } else {
        header("Location: ../../index.php?msg=Product not found");
    }
    exit();
}

$stockStatus = $product['quantity'] == 0 ? 'Out of Stock' : ($product['quantity'] < 10 ? 'Low Stock' : 'In Stock');
$badgeClass = $product['quantity'] == 0 ? 'badge-danger' : ($product['quantity'] < 10 ? 'badge-warning' : 'badge-success');

// Update page title with product name
$pageTitle = 'View Product - ' . htmlspecialchars($product['name']);

include '../components/header.php';
?>

<!-- Enhanced Product View -->
<div class="product-card fade-in-up">
    <div class="product-header">
        <div class="product-icon">
            <i class="fas fa-cube"></i>
        </div>
        <div class="product-title"><?php echo htmlspecialchars($product['name']); ?></div>
        <div class="product-id">Product ID: #<?php echo $product['id']; ?></div>
    </div>
    
    <div class="product-body">
        <!-- Action Toolbar -->
        <div class="enhanced-toolbar" style="margin-bottom: 2rem;">
            <div class="toolbar-actions">
                <div class="action-group">
                    <a href="<?php echo $isLoggedIn ? ($isAdmin ? '../admin-dashboard.php' : '../user-dashboard.php') : '../../index.php'; ?>" class="action-btn secondary">
                        <i class="fas fa-arrow-left"></i>
                        <span>Back to Dashboard</span>
                    </a>
                    <?php if($isAdmin): ?>
                        <a href="edit.php?id=<?php echo $product['id']; ?>" class="action-btn warning">
                            <i class="fas fa-edit"></i>
                            <span>Edit Product</span>
                        </a>
                        <button onclick="confirmDelete(<?php echo $product['id']; ?>, '<?php echo htmlspecialchars($product['name']); ?>')" class="action-btn danger">
                            <i class="fas fa-trash"></i>
                            <span>Delete Product</span>
                        </button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <!-- Product Information Grid -->
        <div class="info-grid">
            <div class="info-item hover-lift">
                <div class="info-label">
                    <i class="fas fa-peso-sign"></i>
                    Price
                </div>
                <div class="info-value">₱<?php echo number_format($product['price'], 2); ?></div>
            </div>
            
            <div class="info-item hover-lift">
                <div class="info-label">
                    <i class="fas fa-boxes"></i>
                    Quantity in Stock
                </div>
                <div class="info-value"><?php echo number_format($product['quantity']); ?> units</div>
            </div>
            
            <div class="info-item hover-lift">
                <div class="info-label">
                    <i class="fas fa-coins"></i>
                    Total Value
                </div>
                <div class="info-value">₱<?php echo number_format($product['price'] * $product['quantity'], 2); ?></div>
            </div>
            
            <div class="info-item hover-lift">
                <div class="info-label">
                    <i class="fas fa-signal"></i>
                    Status
                </div>
                <div class="info-value">
                    <span class="enhanced-badge <?php echo $badgeClass; ?>">
                        <i class="fas fa-<?php echo $product['quantity'] == 0 ? 'times-circle' : ($product['quantity'] < 10 ? 'exclamation-triangle' : 'check-circle'); ?>"></i>
                        <?php echo $stockStatus; ?>
                    </span>
                </div>
            </div>
        </div>
        
        <?php if($product['description']): ?>
        <!-- Description Section -->
        <div class="description-section">
            <h3>
                <i class="fas fa-file-alt"></i>
                Description
            </h3>
            <p><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
        </div>
        <?php endif; ?>
        
        <!-- Timestamps -->
        <div class="timestamps">
            <div>
                <i class="fas fa-calendar-plus"></i>
                <strong>Created:</strong> <?php echo date('F d, Y \a\t g:i A', strtotime($product['created_at'])); ?>
                <?php if($product['creator_username']): ?>
                    by <strong><?php echo htmlspecialchars($product['creator_username']); ?></strong>
                <?php endif; ?>
            </div>
            <div>
                <i class="fas fa-calendar-edit"></i>
                <strong>Last Updated:</strong> <?php echo date('F d, Y \a\t g:i A', strtotime($product['updated_at'])); ?>
                <?php if($product['updater_username']): ?>
                    by <strong><?php echo htmlspecialchars($product['updater_username']); ?></strong>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
    // Confirm delete function
    function confirmDelete(id, name) {
        if (confirm(`Are you sure you want to delete "${name}"?\n\nThis action cannot be undone.`)) {
            window.location.href = `delete.php?id=${id}`;
        }
    }
</script>

<?php include '../components/footer.php'; ?>
