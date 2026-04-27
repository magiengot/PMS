<?php
require_once __DIR__ . '/../../src/config/database.php';
require_once __DIR__ . '/../../src/core/auth.php';

// Set JSON header
header('Content-Type: application/json');

// Require login for live search
if (!isLoggedIn()) {
    echo json_encode(['error' => 'Unauthorized']);
    exit();
}

$conn = getConnection();
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$filter = isset($_GET['filter']) ? $_GET['filter'] : 'all';
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'id';
$order = isset($_GET['order']) ? $_GET['order'] : 'DESC';

$sql = "SELECT * FROM products WHERE 1=1";
$params = [];

if ($search) {
    $sql .= " AND (name LIKE :search OR description LIKE :search OR id = :exact_search)";
    $params[':search'] = "%$search%";
    $params[':exact_search'] = is_numeric($search) ? $search : 0;
}

if ($filter === 'low_stock') {
    $sql .= " AND quantity < 10 AND quantity > 0";
} elseif ($filter === 'out_of_stock') {
    $sql .= " AND quantity = 0";
} elseif ($filter === 'high_value') {
    $sql .= " AND price > 5000";
}

// Add sorting
$allowedSorts = ['id', 'name', 'price', 'quantity', 'created_at'];
$allowedOrders = ['ASC', 'DESC'];

if (in_array($sort, $allowedSorts) && in_array($order, $allowedOrders)) {
    $sql .= " ORDER BY $sort $order";
} else {
    $sql .= " ORDER BY id DESC";
}

try {
    $stmt = $conn->prepare($sql);
    $stmt->execute($params);
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Get statistics
    $statsQuery = "SELECT 
        COUNT(*) as total_products,
        SUM(quantity) as total_items,
        SUM(price * quantity) as total_value,
        COUNT(CASE WHEN quantity = 0 THEN 1 END) as out_of_stock,
        COUNT(CASE WHEN quantity < 10 AND quantity > 0 THEN 1 END) as low_stock
    FROM products";
    
    if ($search) {
        $statsQuery .= " WHERE (name LIKE :search OR description LIKE :search OR id = :exact_search)";
    }
    
    $statsStmt = $conn->prepare($statsQuery);
    if ($search) {
        $statsStmt->execute($params);
    } else {
        $statsStmt->execute();
    }
    $stats = $statsStmt->fetch(PDO::FETCH_ASSOC);
    
    echo json_encode([
        'success' => true,
        'products' => $products,
        'stats' => $stats,
        'count' => count($products)
    ]);
} catch (PDOException $e) {
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
?>
