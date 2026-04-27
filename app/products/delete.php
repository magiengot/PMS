<?php
require_once __DIR__ . '/../../src/config/database.php';
require_once __DIR__ . '/../../src/config/logger.php';
require_once __DIR__ . '/../../src/core/auth.php';

// Only admins can delete products
requireAdmin();

if (!canDeleteProduct()) {
    header("Location: ../../error.php?code=403&msg=You do not have permission to delete products.");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: ../admin-dashboard.php");
    exit();
}

$conn = getConnection();
$id = intval($_GET['id']);

// Get product name for logging
$stmt = $conn->prepare("SELECT name FROM products WHERE id = :id");
$stmt->execute([':id' => $id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    header("Location: ../admin-dashboard.php?msg=Product not found");
    exit();
}

try {
    $sql = "DELETE FROM products WHERE id=:id";
    $stmt = $conn->prepare($sql);
    $stmt->execute([':id' => $id]);
    
    logActivity($conn, 'delete', "Deleted product: " . $product['name']);
    
    header("Location: ../admin-dashboard.php?msg=Product deleted successfully");
} catch (PDOException $e) {
    header("Location: ../admin-dashboard.php?msg=Error deleting product");
}

exit();
?>
