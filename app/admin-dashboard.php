<?php
require_once __DIR__ . '/../src/config/database.php';
require_once __DIR__ . '/../src/core/auth.php';

requireAdmin();

$pageTitle = 'Admin Dashboard';
$conn = getConnection();
$isLoggedIn = true;
$isAdmin = true;

// Search functionality with enhanced features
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

$stmt = $conn->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get enhanced statistics
$stats = $conn->query("SELECT 
    COUNT(*) as total_products,
    SUM(quantity) as total_items,
    SUM(price * quantity) as total_value,
    COUNT(CASE WHEN quantity = 0 THEN 1 END) as out_of_stock,
    COUNT(CASE WHEN quantity < 10 AND quantity > 0 THEN 1 END) as low_stock
FROM products")->fetch(PDO::FETCH_ASSOC);

include 'components/header.php';
?>

<?php if(isset($_GET['msg'])): ?>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            showToast('<?php echo htmlspecialchars($_GET['msg']); ?>', 'success');
        });
    </script>
<?php endif; ?>

<?php if(isset($_GET['msg'])): ?>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            showToast('<?php echo htmlspecialchars($_GET['msg']); ?>', 'success');
        });
    </script>
<?php endif; ?>

<!-- Enhanced Admin Dashboard Header -->
<div class="dashboard-header fade-in-up">
    <div class="header-content-wrapper">
        <div class="header-text">
            <h1><i class="fas fa-tachometer-alt"></i> Admin Dashboard</h1>
            <p>Comprehensive product management and system administration</p>
        </div>
        <div class="header-actions">
            <a href="products/add.php" class="btn btn-primary">
                <i class="fas fa-plus"></i> Add Product
            </a>
        </div>
    </div>
</div>

<!-- Enhanced Statistics Grid -->
<div class="enhanced-stats-grid fade-in-up">
    <div class="stat-card primary hover-lift">
        <div class="stat-icon">
            <i class="fas fa-boxes"></i>
        </div>
        <div class="stat-content">
            <h3>Total Products</h3>
            <div class="stat-value"><?php echo number_format($stats['total_products']); ?></div>
            <div class="stat-change">
                <i class="fas fa-chart-line"></i> Active inventory
            </div>
        </div>
    </div>
    
    <div class="stat-card success hover-lift">
        <div class="stat-icon">
            <i class="fas fa-cubes"></i>
        </div>
        <div class="stat-content">
            <h3>Total Items</h3>
            <div class="stat-value"><?php echo number_format($stats['total_items']); ?></div>
            <div class="stat-change">
                <i class="fas fa-warehouse"></i> In stock
            </div>
        </div>
    </div>
    
    <div class="stat-card warning hover-lift">
        <div class="stat-icon">
            <i class="fas fa-exclamation-triangle"></i>
        </div>
        <div class="stat-content">
            <h3>Low Stock</h3>
            <div class="stat-value"><?php echo number_format($stats['low_stock']); ?></div>
            <div class="stat-change">
                <i class="fas fa-arrow-down"></i> Need attention
            </div>
        </div>
    </div>
    
    <div class="stat-card danger hover-lift">
        <div class="stat-icon">
            <i class="fas fa-times-circle"></i>
        </div>
        <div class="stat-content">
            <h3>Out of Stock</h3>
            <div class="stat-value"><?php echo number_format($stats['out_of_stock']); ?></div>
            <div class="stat-change">
                <i class="fas fa-ban"></i> Requires restocking
            </div>
        </div>
    </div>
</div>

<!-- Enhanced Toolbar -->
<div class="enhanced-toolbar fade-in-up">
    <div class="toolbar-section">
        <div class="search-container">
            <form method="GET" class="search-form">
                <div class="search-input-wrapper">
                    <i class="fas fa-search search-icon"></i>
                    <input type="text" 
                           name="search" 
                           id="main-search-input"
                           value="<?php echo htmlspecialchars($search); ?>" 
                           placeholder="Search products by name, description, or ID... (Live Search)" 
                           class="search-input"
                           autocomplete="off">
                    <?php if($search): ?>
                        <button type="button" class="clear-search" onclick="clearSearch()">
                            <i class="fas fa-times"></i>
                        </button>
                    <?php endif; ?>
                </div>
                <input type="hidden" name="filter" value="<?php echo htmlspecialchars($filter); ?>">
                <input type="hidden" name="sort" value="<?php echo htmlspecialchars($sort); ?>">
                <input type="hidden" name="order" value="<?php echo htmlspecialchars($order); ?>">
            </form>
        </div>
        
        <div class="filter-controls">
            <div class="filter-group">
                <label>Filter:</label>
                <a href="?search=<?php echo urlencode($search); ?>&sort=<?php echo $sort; ?>&order=<?php echo $order; ?>" 
                   class="filter-btn <?php echo $filter === 'all' ? 'active' : ''; ?>">
                    <i class="fas fa-th"></i> All
                </a>
                <a href="?search=<?php echo urlencode($search); ?>&filter=low_stock&sort=<?php echo $sort; ?>&order=<?php echo $order; ?>" 
                   class="filter-btn <?php echo $filter === 'low_stock' ? 'active' : ''; ?>">
                    <i class="fas fa-exclamation-triangle"></i> Low Stock
                </a>
                <a href="?search=<?php echo urlencode($search); ?>&filter=out_of_stock&sort=<?php echo $sort; ?>&order=<?php echo $order; ?>" 
                   class="filter-btn <?php echo $filter === 'out_of_stock' ? 'active' : ''; ?>">
                    <i class="fas fa-times-circle"></i> Out of Stock
                </a>
                <a href="?search=<?php echo urlencode($search); ?>&filter=high_value&sort=<?php echo $sort; ?>&order=<?php echo $order; ?>" 
                   class="filter-btn <?php echo $filter === 'high_value' ? 'active' : ''; ?>">
                    <i class="fas fa-gem"></i> High Value
                </a>
            </div>
            
            <div class="sort-group">
                <label>Sort by:</label>
                <select name="sort_order" onchange="handleSortChange(this.value)" class="sort-select">
                    <option value="id-DESC" <?php echo ($sort === 'id' && $order === 'DESC') ? 'selected' : ''; ?>>Newest First</option>
                    <option value="id-ASC" <?php echo ($sort === 'id' && $order === 'ASC') ? 'selected' : ''; ?>>Oldest First</option>
                    <option value="name-ASC" <?php echo ($sort === 'name' && $order === 'ASC') ? 'selected' : ''; ?>>Name A-Z</option>
                    <option value="name-DESC" <?php echo ($sort === 'name' && $order === 'DESC') ? 'selected' : ''; ?>>Name Z-A</option>
                    <option value="price-DESC" <?php echo ($sort === 'price' && $order === 'DESC') ? 'selected' : ''; ?>>Price High-Low</option>
                    <option value="price-ASC" <?php echo ($sort === 'price' && $order === 'ASC') ? 'selected' : ''; ?>>Price Low-High</option>
                </select>
            </div>
        </div>
    </div>
    
    <div class="toolbar-actions">
        <div class="action-group">
            <a href="admin/activity_log.php" class="action-btn secondary">
                <i class="fas fa-chart-line"></i> Activity Log
            </a>
            <a href="admin/users.php" class="action-btn warning">
                <i class="fas fa-users"></i> Manage Users
            </a>
            <a href="products/add.php" class="action-btn primary">
                <i class="fas fa-plus"></i> Add Product
            </a>
        </div>
    </div>
</div>

<!-- Enhanced Table Container -->
<div class="enhanced-table-container fade-in-up">
    <div class="table-header">
        <h3><i class="fas fa-th-large"></i> Products Inventory</h3>
        <div class="table-info">
            Showing <?php echo count($products); ?> of <?php echo $stats['total_products']; ?> products
        </div>
    </div>
    
    <div class="table-wrapper">
        <table class="enhanced-table">
            <thead>
                <tr>
                    <th class="sortable" onclick="sortTable('id')">
                        ID <i class="fas fa-sort"></i>
                    </th>
                    <th class="sortable" onclick="sortTable('name')">
                        Product Name <i class="fas fa-sort"></i>
                    </th>
                    <th>Description</th>
                    <th class="sortable" onclick="sortTable('price')">
                        Price <i class="fas fa-sort"></i>
                    </th>
                    <th class="sortable" onclick="sortTable('quantity')">
                        Stock <i class="fas fa-sort"></i>
                    </th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($products)): ?>
                    <tr>
                        <td colspan="7">
                            <div class="enhanced-empty-state">
                                <div class="empty-icon">
                                    <i class="fas fa-box-open"></i>
                                </div>
                                <h3>No Products Found</h3>
                                <p>No products match your current search and filter criteria.</p>
                            </div>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($products as $product): ?>
                        <?php
                        $stockStatus = $product['quantity'] == 0 ? 'danger' : ($product['quantity'] < 10 ? 'warning' : 'success');
                        $statusText = $product['quantity'] == 0 ? 'OUT OF STOCK' : ($product['quantity'] < 10 ? 'LOW STOCK' : 'IN STOCK');
                        ?>
                        <tr class="table-row">
                            <td class="product-id">#<?php echo $product['id']; ?></td>
                            <td class="product-name">
                                <a href="products/view.php?id=<?php echo $product['id']; ?>">
                                    <?php echo htmlspecialchars($product['name']); ?>
                                </a>
                            </td>
                            <td class="product-description">
                                <?php echo htmlspecialchars(substr($product['description'], 0, 80)) . (strlen($product['description']) > 80 ? '...' : ''); ?>
                            </td>
                            <td class="product-price">
                                ₱<?php echo number_format($product['price'], 2); ?>
                            </td>
                            <td class="product-quantity">
                                <?php echo number_format($product['quantity']); ?> units
                            </td>
                            <td>
                                <span class="enhanced-badge badge-<?php echo $stockStatus; ?>">
                                    <i class="fas fa-<?php echo $stockStatus === 'success' ? 'check-circle' : ($stockStatus === 'warning' ? 'exclamation-triangle' : 'times-circle'); ?>"></i>
                                    <?php echo $statusText; ?>
                                </span>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <a href="products/view.php?id=<?php echo $product['id']; ?>" 
                                       class="action-btn-small info" 
                                       title="View Details">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="products/edit.php?id=<?php echo $product['id']; ?>" 
                                       class="action-btn-small warning" 
                                       title="Edit Product">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <button onclick="confirmDelete(<?php echo $product['id']; ?>, '<?php echo htmlspecialchars($product['name']); ?>')" 
                                            class="action-btn-small danger" 
                                            title="Delete Product">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
// Live Search Variables
let searchTimeout = null;
let currentFilter = '<?php echo $filter; ?>';
let currentSort = '<?php echo $sort; ?>';
let currentOrder = '<?php echo $order; ?>';
let searchCache = new Map(); // Cache for search results
let lastSearchQuery = ''; // Track last query to avoid duplicate searches
let requestController = null; // AbortController for canceling requests

// Enhanced Dashboard JavaScript
document.addEventListener('DOMContentLoaded', function() {
    // Initialize search enhancements
    initializeSearchEnhancements();
    
    // Initialize table interactions
    initializeTableInteractions();
    
    // Initialize live search
    initializeLiveSearch();
});

// Handle sort dropdown change
function handleSortChange(value) {
    const [sort, order] = value.split('-');
    const url = new URL(window.location);
    url.searchParams.set('sort', sort);
    url.searchParams.set('order', order);
    window.location.href = url.toString();
}

// Clear search function
function clearSearch() {
    const searchInput = document.querySelector('input[name="search"]');
    if (searchInput) {
        searchInput.value = '';
        searchInput.focus();
        
        // Trigger live search with empty query
        clearTimeout(searchTimeout);
        performLiveSearch('');
    }
}

// Sort table function
function sortTable(column) {
    const url = new URL(window.location);
    const currentSort = url.searchParams.get('sort');
    const currentOrder = url.searchParams.get('order');
    
    let newOrder = 'ASC';
    if (currentSort === column && currentOrder === 'ASC') {
        newOrder = 'DESC';
    }
    
    url.searchParams.set('sort', column);
    url.searchParams.set('order', newOrder);
    window.location.href = url.toString();
}

// Enhanced confirm delete function
function confirmDelete(id, name) {
    const modal = document.createElement('div');
    modal.className = 'modal';
    modal.style.display = 'flex';
    modal.innerHTML = `
        <div class="modal-content">
            <div class="modal-header">
                <h3><i class="fas fa-exclamation-triangle text-danger"></i> Confirm Deletion</h3>
                <button class="modal-close" onclick="this.closest('.modal').remove()">&times;</button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete <strong>"${name}"</strong>?</p>
                <p style="color: var(--text-secondary); font-size: var(--text-sm); margin-top: var(--spacing-4);">
                    This action cannot be undone and will permanently remove the product from the system.
                </p>
                <div style="display: flex; gap: var(--spacing-4); margin-top: var(--spacing-6); justify-content: flex-end;">
                    <button class="btn btn-secondary" onclick="this.closest('.modal').remove()">
                        <i class="fas fa-times"></i> Cancel
                    </button>
                    <button class="btn btn-danger" onclick="window.location.href='products/delete.php?id=${id}'">
                        <i class="fas fa-trash"></i> Delete Product
                    </button>
                </div>
            </div>
        </div>
    `;
    document.body.appendChild(modal);
}

// Initialize Live Search
function initializeLiveSearch() {
    const searchInput = document.querySelector('input[name="search"]');
    if (!searchInput) return;
    
    searchInput.addEventListener('input', function() {
        clearTimeout(searchTimeout);
        const query = this.value.trim();
        
        // Show/hide clear button
        updateClearButton(query);
        
        // Show loading indicator
        const searchIcon = document.querySelector('.search-icon');
        if (searchIcon) {
            searchIcon.className = 'fas fa-spinner fa-spin search-icon';
        }
        
        searchTimeout = setTimeout(() => {
            performLiveSearch(query);
        }, 300); // Debounce 300ms
    });
    
    // Allow Enter key to trigger immediate search
    searchInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            clearTimeout(searchTimeout);
            performLiveSearch(this.value.trim());
        }
    });
}

// Update Clear Button Visibility
function updateClearButton(query) {
    let clearBtn = document.querySelector('.clear-search');
    const searchWrapper = document.querySelector('.search-input-wrapper');
    
    if (query && !clearBtn) {
        // Create clear button if it doesn't exist
        clearBtn = document.createElement('button');
        clearBtn.type = 'button';
        clearBtn.className = 'clear-search';
        clearBtn.onclick = clearSearch;
        clearBtn.innerHTML = '<i class="fas fa-times"></i>';
        searchWrapper.appendChild(clearBtn);
    } else if (!query && clearBtn) {
        // Remove clear button if query is empty
        clearBtn.remove();
    }
}

// Perform Live Search with Caching
function performLiveSearch(query) {
    // Check if query is same as last search
    if (query === lastSearchQuery) {
        return;
    }
    
    lastSearchQuery = query;
    
    // Check cache first
    const cacheKey = `${query}-${currentFilter}-${currentSort}-${currentOrder}`;
    if (searchCache.has(cacheKey)) {
        const cachedData = searchCache.get(cacheKey);
        updateProductTable(cachedData.products);
        updateTableInfo(cachedData.count, cachedData.stats.total_products);
        
        const searchIcon = document.querySelector('.search-icon');
        if (searchIcon) {
            searchIcon.className = 'fas fa-search search-icon';
        }
        return;
    }
    
    // Cancel previous request if exists
    if (requestController) {
        requestController.abort();
    }
    
    requestController = new AbortController();
    const url = `api/live-search.php?search=${encodeURIComponent(query)}&filter=${currentFilter}&sort=${currentSort}&order=${currentOrder}`;
    
    // Show loading skeleton
    showLoadingSkeleton();
    
    fetch(url, { signal: requestController.signal })
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                // Cache the results
                searchCache.set(cacheKey, data);
                
                // Limit cache size to 20 entries
                if (searchCache.size > 20) {
                    const firstKey = searchCache.keys().next().value;
                    searchCache.delete(firstKey);
                }
                
                updateProductTable(data.products);
                updateTableInfo(data.count, data.stats.total_products);
                
                // Restore search icon
                const searchIcon = document.querySelector('.search-icon');
                if (searchIcon) {
                    searchIcon.className = 'fas fa-search search-icon';
                }
            } else {
                showToast('Search error: ' + data.error, 'error');
                restoreOriginalTable();
            }
        })
        .catch(error => {
            if (error.name === 'AbortError') {
                console.log('Search request cancelled');
                return;
            }
            console.error('Live search error:', error);
            showToast('Search failed. Please try again.', 'error');
            restoreOriginalTable();
            
            // Restore search icon
            const searchIcon = document.querySelector('.search-icon');
            if (searchIcon) {
                searchIcon.className = 'fas fa-search search-icon';
            }
        })
        .finally(() => {
            requestController = null;
        });
}

// Show Loading Skeleton
function showLoadingSkeleton() {
    const tbody = document.querySelector('.enhanced-table tbody');
    if (!tbody) return;
    
    let skeletonHtml = '';
    for (let i = 0; i < 5; i++) {
        skeletonHtml += `
            <tr class="table-row">
                <td><div class="skeleton" style="height: 20px; width: 40px;"></div></td>
                <td><div class="skeleton" style="height: 20px; width: 150px;"></div></td>
                <td><div class="skeleton" style="height: 20px; width: 200px;"></div></td>
                <td><div class="skeleton" style="height: 20px; width: 80px;"></div></td>
                <td><div class="skeleton" style="height: 20px; width: 60px;"></div></td>
                <td><div class="skeleton" style="height: 24px; width: 100px;"></div></td>
                <td><div class="skeleton" style="height: 30px; width: 120px;"></div></td>
            </tr>
        `;
    }
    tbody.innerHTML = skeletonHtml;
}

// Show Search Feedback
function showSearchFeedback(count) {
    const searchInput = document.querySelector('input[name="search"]');
    if (searchInput && searchInput.value.trim()) {
        // Visual feedback - brief highlight
        searchInput.style.borderColor = 'var(--success)';
        setTimeout(() => {
            searchInput.style.borderColor = '';
        }, 500);
    }
}

// Restore Original Table (on error)
function restoreOriginalTable() {
    // Reload the page to restore original state
    const searchIcon = document.querySelector('.search-icon');
    if (searchIcon) {
        searchIcon.className = 'fas fa-search search-icon';
    }
}

// Update Product Table
function updateProductTable(products) {
    const tbody = document.querySelector('.enhanced-table tbody');
    if (!tbody) return;
    
    if (products.length === 0) {
        tbody.innerHTML = `
            <tr>
                <td colspan="7">
                    <div class="enhanced-empty-state">
                        <div class="empty-icon">
                            <i class="fas fa-box-open"></i>
                        </div>
                        <h3>No Products Found</h3>
                        <p>No products match your current search and filter criteria.</p>
                        <button onclick="clearSearch()" class="btn btn-primary" style="margin-top: 1rem;">
                            <i class="fas fa-redo"></i> Clear Search
                        </button>
                    </div>
                </td>
            </tr>
        `;
        return;
    }
    
    let html = '';
    products.forEach((product, index) => {
        const stockStatus = product.quantity == 0 ? 'danger' : (product.quantity < 10 ? 'warning' : 'success');
        const statusText = product.quantity == 0 ? 'OUT OF STOCK' : (product.quantity < 10 ? 'LOW STOCK' : 'IN STOCK');
        const statusIcon = stockStatus === 'success' ? 'check-circle' : (stockStatus === 'warning' ? 'exclamation-triangle' : 'times-circle');
        const description = product.description.length > 80 ? product.description.substring(0, 80) + '...' : product.description;
        
        html += `
            <tr class="table-row" style="animation-delay: ${index * 0.05}s">
                <td class="product-id">#${product.id}</td>
                <td class="product-name">
                    <a href="products/view.php?id=${product.id}">
                        ${escapeHtml(product.name)}
                    </a>
                </td>
                <td class="product-description">
                    ${escapeHtml(description)}
                </td>
                <td class="product-price">
                    ₱${parseFloat(product.price).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2})}
                </td>
                <td class="product-quantity">
                    ${parseInt(product.quantity).toLocaleString()} units
                </td>
                <td>
                    <span class="enhanced-badge badge-${stockStatus}" data-tooltip="${statusText}">
                        <i class="fas fa-${statusIcon}"></i>
                        ${statusText}
                    </span>
                </td>
                <td>
                    <div class="action-buttons">
                        <a href="products/view.php?id=${product.id}" 
                           class="action-btn-small info" 
                           title="View Details"
                           data-tooltip="View Details">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="products/edit.php?id=${product.id}" 
                           class="action-btn-small warning" 
                           title="Edit Product"
                           data-tooltip="Edit Product">
                            <i class="fas fa-edit"></i>
                        </a>
                        <button onclick="confirmDelete(${product.id}, '${escapeHtml(product.name)}')" 
                                class="action-btn-small danger" 
                                title="Delete Product"
                                data-tooltip="Delete Product">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </td>
            </tr>
        `;
    });
    
    tbody.innerHTML = html;
    
    // Re-initialize table interactions
    initializeTableInteractions();
    
    // Add success feedback
    showSearchFeedback(products.length);
}

// Update Table Info
function updateTableInfo(showing, total) {
    const tableInfo = document.querySelector('.table-info');
    if (tableInfo) {
        const searchInput = document.querySelector('input[name="search"]');
        const query = searchInput ? searchInput.value.trim() : '';
        
        if (query) {
            tableInfo.innerHTML = `
                Showing <strong>${showing}</strong> of <strong>${total}</strong> products 
                <span style="color: var(--text-tertiary)">for "${escapeHtml(query)}"</span>
            `;
        } else {
            tableInfo.textContent = `Showing ${showing} of ${total} products`;
        }
        
        // Animate the update
        tableInfo.style.transform = 'scale(1.05)';
        setTimeout(() => {
            tableInfo.style.transform = 'scale(1)';
        }, 200);
    }
}

// Escape HTML to prevent XSS
function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

// Initialize search enhancements
function initializeSearchEnhancements() {
    const searchInput = document.querySelector('input[name="search"]');
    if (searchInput) {
        // Add search history functionality
        const searchHistory = JSON.parse(localStorage.getItem('adminSearchHistory') || '[]');
        
        searchInput.addEventListener('keydown', function(event) {
            if (event.key === 'Enter') {
                const query = this.value.trim();
                if (query && !searchHistory.includes(query)) {
                    searchHistory.unshift(query);
                    if (searchHistory.length > 10) searchHistory.pop();
                    localStorage.setItem('adminSearchHistory', JSON.stringify(searchHistory));
                }
            }
        });
    }
}

// Initialize table interactions
function initializeTableInteractions() {
    // Add row click functionality for better UX
    const tableRows = document.querySelectorAll('.table-row');
    tableRows.forEach(row => {
        row.addEventListener('click', function(e) {
            // Don't trigger if clicking on action buttons
            if (e.target.closest('.action-buttons')) return;
            
            const viewLink = this.querySelector('a[href*="view.php"]');
            if (viewLink) {
                window.location.href = viewLink.href;
            }
        });
        
        // Add cursor pointer style
        row.style.cursor = 'pointer';
    });
}

// Keyboard shortcuts
document.addEventListener('keydown', function(event) {
    // Ctrl + N: New Product (Admin only)
    if (event.ctrlKey && event.key === 'n') {
        event.preventDefault();
        window.location.href = 'products/add.php';
    }
    
    // Ctrl + F: Focus search
    if (event.ctrlKey && event.key === 'f') {
        event.preventDefault();
        const searchInput = document.querySelector('input[name="search"]');
        if (searchInput) {
            searchInput.focus();
            searchInput.select();
        }
    }
});
</script>

<?php include 'components/footer.php'; ?>