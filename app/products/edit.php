<?php
require_once __DIR__ . '/../../src/config/database.php';
require_once __DIR__ . '/../../src/config/logger.php';
require_once __DIR__ . '/../../src/core/auth.php';

// Only admins can edit products
requireAdmin();

if (!canEditProduct()) {
    header("Location: ../../error.php?code=403&msg=You do not have permission to edit products.");
    exit();
}

$pageTitle = 'Edit Product';
$conn = getConnection();
$isLoggedIn = true;
$isAdmin = true;
$error = '';

if (!isset($_GET['id'])) {
    header("Location: ../admin-dashboard.php");
    exit();
}

$id = intval($_GET['id']);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $price = floatval($_POST['price']);
    $quantity = intval($_POST['quantity']);
    
    // Validate input
    if (empty($name)) {
        $error = "Product name is required";
    } elseif ($price < 0) {
        $error = "Price cannot be negative";
    } elseif ($quantity < 0) {
        $error = "Quantity cannot be negative";
    } else {
        try {
            $userId = $_SESSION['user_id'];
            $sql = "UPDATE products SET name=:name, description=:description, price=:price, quantity=:quantity, updated_by=:updated_by, updated_at=CURRENT_TIMESTAMP WHERE id=:id";
            $stmt = $conn->prepare($sql);
            $stmt->execute([
                ':name' => $name,
                ':description' => $description,
                ':price' => $price,
                ':quantity' => $quantity,
                ':updated_by' => $userId,
                ':id' => $id
            ]);
            
            logActivity($conn, 'update', "Updated product: $name (Price: ₱" . number_format($price, 2) . ", Qty: $quantity)");
            
            header("Location: ../admin-dashboard.php?msg=Product updated successfully");
            exit();
        } catch (PDOException $e) {
            $error = "Error: " . $e->getMessage();
        }
    }
}

$sql = "SELECT * FROM products WHERE id=:id";
$stmt = $conn->prepare($sql);
$stmt->execute([':id' => $id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    header("Location: ../admin-dashboard.php?msg=Product not found");
    exit();
}

include '../components/header.php';
?>

<?php if($error): ?>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            showToast('<?php echo htmlspecialchars($error); ?>', 'error');
        });
    </script>
<?php endif; ?>

<!-- Enhanced Edit Product Form -->
<div class="dashboard-header fade-in-up">
    <div class="header-content-wrapper">
        <div class="header-text">
            <h1><i class="fas fa-edit"></i> Edit Product</h1>
            <p>Update product information for: <strong><?php echo htmlspecialchars($product['name']); ?></strong></p>
        </div>
        <div class="header-actions">
            <a href="view.php?id=<?php echo $product['id']; ?>" class="btn btn-secondary">
                <i class="fas fa-eye"></i> View Product
            </a>
            <a href="../admin-dashboard.php" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back to Dashboard
            </a>
        </div>
    </div>
</div>

<div class="enhanced-table-container fade-in-up">
    <div class="table-header">
        <h3><i class="fas fa-edit"></i> Product Information</h3>
        <div class="table-info">
            Product ID: #<?php echo $product['id']; ?> | All fields marked with * are required
        </div>
    </div>
    
    <div style="padding: 2rem;">
        <form method="POST" data-autosave id="edit-product-form">
            <div class="form-group">
                <label for="name">Product Name <span style="color: var(--danger);">*</span></label>
                <input type="text" 
                       id="name"
                       name="name" 
                       placeholder="e.g., Wireless Mouse, Gaming Keyboard, etc." 
                       value="<?php echo htmlspecialchars($product['name']); ?>"
                       required 
                       autofocus>
            </div>
            
            <div class="form-group">
                <label for="description">Product Description</label>
                <textarea id="description"
                          name="description" 
                          placeholder="Enter detailed product description, features, specifications..."><?php echo htmlspecialchars($product['description']); ?></textarea>
            </div>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
                <div class="form-group">
                    <label for="price">Price (₱) <span style="color: var(--danger);">*</span></label>
                    <input type="number" 
                           id="price"
                           name="price" 
                           step="0.01" 
                           min="0" 
                           placeholder="0.00"
                           value="<?php echo $product['price']; ?>"
                           required>
                </div>
                
                <div class="form-group">
                    <label for="quantity">Quantity <span style="color: var(--danger);">*</span></label>
                    <input type="number" 
                           id="quantity"
                           name="quantity" 
                           min="0" 
                           placeholder="0"
                           value="<?php echo $product['quantity']; ?>"
                           required>
                </div>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i>
                    <span>Update Product</span>
                </button>
                <a href="view.php?id=<?php echo $product['id']; ?>" class="btn btn-secondary">
                    <i class="fas fa-eye"></i>
                    <span>View Product</span>
                </a>
                <a href="../admin-dashboard.php" class="btn btn-secondary">
                    <i class="fas fa-times"></i>
                    <span>Cancel</span>
                </a>
            </div>
        </form>
    </div>
</div>

<script>
    // Form validation and enhancement
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('edit-product-form');
        const nameInput = document.getElementById('name');
        const priceInput = document.getElementById('price');
        const quantityInput = document.getElementById('quantity');
        
        // Store original values
        const originalValues = {
            name: nameInput.value,
            price: parseFloat(priceInput.value),
            quantity: parseInt(quantityInput.value)
        };
        
        // Real-time validation
        priceInput.addEventListener('input', function() {
            if (this.value < 0) {
                this.setCustomValidity('Price cannot be negative');
            } else {
                this.setCustomValidity('');
            }
        });
        
        quantityInput.addEventListener('input', function() {
            if (this.value < 0) {
                this.setCustomValidity('Quantity cannot be negative');
            } else {
                this.setCustomValidity('');
            }
        });
        
        // Check for changes
        function hasChanges() {
            return nameInput.value !== originalValues.name ||
                   parseFloat(priceInput.value) !== originalValues.price ||
                   parseInt(quantityInput.value) !== originalValues.quantity;
        }
        
        // Warn about unsaved changes
        window.addEventListener('beforeunload', function(e) {
            if (hasChanges()) {
                e.preventDefault();
                e.returnValue = '';
            }
        });
        
        // Form submission enhancement
        form.addEventListener('submit', function(e) {
            const submitBtn = form.querySelector('button[type="submit"]');
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Updating Product...';
            submitBtn.disabled = true;
            
            // Remove beforeunload listener
            window.removeEventListener('beforeunload', arguments.callee);
        });
    });
</script>

<?php include '../components/footer.php'; ?>
