<?php
require_once __DIR__ . '/../../src/config/database.php';
require_once __DIR__ . '/../../src/config/logger.php';
require_once __DIR__ . '/../../src/core/auth.php';

// Only admins can add products
requireAdmin();

if (!canAddProduct()) {
    header("Location: ../../error.php?code=403&msg=You do not have permission to add products.");
    exit();
}

$pageTitle = 'Add Product';
$conn = getConnection();
$isLoggedIn = true;
$isAdmin = true;
$error = '';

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
            $sql = "INSERT INTO products (name, description, price, quantity, created_by, updated_by) VALUES (:name, :description, :price, :quantity, :created_by, :updated_by)";
            $stmt = $conn->prepare($sql);
            $stmt->execute([
                ':name' => $name,
                ':description' => $description,
                ':price' => $price,
                ':quantity' => $quantity,
                ':created_by' => $userId,
                ':updated_by' => $userId
            ]);
            
            logActivity($conn, 'create', "Added product: $name (Price: ₱" . number_format($price, 2) . ", Qty: $quantity)");
            
            header("Location: ../admin-dashboard.php?msg=Product added successfully");
            exit();
        } catch (PDOException $e) {
            $error = "Error: " . $e->getMessage();
        }
    }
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

<!-- Enhanced Add Product Form -->
<div class="dashboard-header fade-in-up">
    <div class="header-content-wrapper">
        <div class="header-text">
            <h1><i class="fas fa-plus"></i> Add New Product</h1>
            <p>Fill in the details to add a new product to your inventory</p>
        </div>
        <div class="header-actions">
            <a href="../admin-dashboard.php" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back to Dashboard
            </a>
        </div>
    </div>
</div>

<div class="enhanced-table-container fade-in-up">
    <div class="table-header">
        <h3><i class="fas fa-plus-circle"></i> Product Information</h3>
        <div class="table-info">
            All fields marked with * are required
        </div>
    </div>
    
    <div style="padding: 2rem;">
        <form method="POST" data-autosave id="add-product-form">
            <div class="form-group">
                <label for="name">Product Name <span style="color: var(--danger);">*</span></label>
                <input type="text" 
                       id="name"
                       name="name" 
                       placeholder="e.g., Wireless Mouse, Gaming Keyboard, etc." 
                       value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>"
                       required 
                       autofocus>
            </div>
            
            <div class="form-group">
                <label for="description">Product Description</label>
                <textarea id="description"
                          name="description" 
                          placeholder="Enter detailed product description, features, specifications..."><?php echo isset($_POST['description']) ? htmlspecialchars($_POST['description']) : ''; ?></textarea>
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
                           value="<?php echo isset($_POST['price']) ? htmlspecialchars($_POST['price']) : ''; ?>"
                           required>
                </div>
                
                <div class="form-group">
                    <label for="quantity">Initial Quantity <span style="color: var(--danger);">*</span></label>
                    <input type="number" 
                           id="quantity"
                           name="quantity" 
                           min="0" 
                           placeholder="0"
                           value="<?php echo isset($_POST['quantity']) ? htmlspecialchars($_POST['quantity']) : ''; ?>"
                           required>
                </div>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-check"></i>
                    <span>Add Product</span>
                </button>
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
        const form = document.getElementById('add-product-form');
        const nameInput = document.getElementById('name');
        const priceInput = document.getElementById('price');
        const quantityInput = document.getElementById('quantity');
        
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
        
        // Form submission enhancement
        form.addEventListener('submit', function(e) {
            const submitBtn = form.querySelector('button[type="submit"]');
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Adding Product...';
            submitBtn.disabled = true;
        });
        
        // Auto-calculate total value preview
        function updatePreview() {
            const price = parseFloat(priceInput.value) || 0;
            const quantity = parseInt(quantityInput.value) || 0;
            const total = price * quantity;
            
            // You could add a preview section here if needed
        }
        
        priceInput.addEventListener('input', updatePreview);
        quantityInput.addEventListener('input', updatePreview);
    });
</script>

<?php include '../components/footer.php'; ?>
