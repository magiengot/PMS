<?php
require_once __DIR__ . '/../../src/config/database.php';
require_once __DIR__ . '/../../src/core/auth.php';

// Only admins can view activity logs
requireLogin();

if (!canViewActivityLogs()) {
    header("Location: ../../error.php?code=403&msg=You do not have permission to view activity logs.");
    exit();
}

$pageTitle = 'Activity Log';
$conn = getConnection();
$isLoggedIn = true;
$isAdmin = isAdmin();

// Pagination
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$limit = 50;
$offset = ($page - 1) * $limit;

// Get total count
$totalLogs = $conn->query("SELECT COUNT(*) FROM activity_logs")->fetchColumn();
$totalPages = ceil($totalLogs / $limit);

// Get activity logs with pagination
$stmt = $conn->prepare("SELECT * FROM activity_logs ORDER BY created_at DESC LIMIT :limit OFFSET :offset");
$stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$logs = $stmt->fetchAll(PDO::FETCH_ASSOC);

include '../components/header.php';
?>

<!-- Enhanced Activity Log Header -->
<div class="dashboard-header fade-in-up">
    <div class="header-content-wrapper">
        <div class="header-text">
            <h1><i class="fas fa-chart-line"></i> Activity Log</h1>
            <p>Track all system activities and changes</p>
        </div>
        <div class="header-actions">
            <a href="<?php echo $isAdmin ? '../admin-dashboard.php' : '../user-dashboard.php'; ?>" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back to Dashboard
            </a>
        </div>
    </div>
</div>

<!-- Activity Statistics -->
<div class="enhanced-stats-grid fade-in-up">
    <div class="stat-card primary hover-lift">
        <div class="stat-icon">
            <i class="fas fa-list"></i>
        </div>
        <div class="stat-content">
            <h3>Total Activities</h3>
            <div class="stat-value"><?php echo number_format($totalLogs); ?></div>
            <div class="stat-change">
                <i class="fas fa-info-circle"></i> All time
            </div>
        </div>
    </div>
    
    <div class="stat-card success hover-lift">
        <div class="stat-icon">
            <i class="fas fa-plus-circle"></i>
        </div>
        <div class="stat-content">
            <h3>Create Actions</h3>
            <div class="stat-value"><?php 
                $createCount = $conn->query("SELECT COUNT(*) FROM activity_logs WHERE action = 'create'")->fetchColumn();
                echo number_format($createCount);
            ?></div>
            <div class="stat-change positive">
                <i class="fas fa-arrow-up"></i> Items added
            </div>
        </div>
    </div>
    
    <div class="stat-card warning hover-lift">
        <div class="stat-icon">
            <i class="fas fa-edit"></i>
        </div>
        <div class="stat-content">
            <h3>Update Actions</h3>
            <div class="stat-value"><?php 
                $updateCount = $conn->query("SELECT COUNT(*) FROM activity_logs WHERE action = 'update'")->fetchColumn();
                echo number_format($updateCount);
            ?></div>
            <div class="stat-change">
                <i class="fas fa-sync-alt"></i> Items modified
            </div>
        </div>
    </div>
    
    <div class="stat-card danger hover-lift">
        <div class="stat-icon">
            <i class="fas fa-trash"></i>
        </div>
        <div class="stat-content">
            <h3>Delete Actions</h3>
            <div class="stat-value"><?php 
                $deleteCount = $conn->query("SELECT COUNT(*) FROM activity_logs WHERE action = 'delete'")->fetchColumn();
                echo number_format($deleteCount);
            ?></div>
            <div class="stat-change negative">
                <i class="fas fa-arrow-down"></i> Items removed
            </div>
        </div>
    </div>
</div>

<!-- Enhanced Activity Log Table -->
<div class="enhanced-table-container fade-in-up">
    <div class="table-header">
        <h3><i class="fas fa-history"></i> Recent Activities</h3>
        <div class="table-info">
            Showing <?php echo count($logs); ?> of <?php echo number_format($totalLogs); ?> activities
            <?php if($totalPages > 1): ?>
                | Page <?php echo $page; ?> of <?php echo $totalPages; ?>
            <?php endif; ?>
        </div>
    </div>
    
    <div class="table-wrapper">
        <table class="enhanced-table">
            <thead>
                <tr>
                    <th><i class="fas fa-clock"></i> Timestamp</th>
                    <th><i class="fas fa-user"></i> User</th>
                    <th><i class="fas fa-tag"></i> Action</th>
                    <th><i class="fas fa-info-circle"></i> Details</th>
                </tr>
            </thead>
            <tbody>
                <?php if(count($logs) > 0): ?>
                    <?php foreach($logs as $log): ?>
                        <tr class="table-row hover-lift">
                            <td>
                                <div style="display: flex; flex-direction: column;">
                                    <strong><?php echo date('M d, Y', strtotime($log['created_at'])); ?></strong>
                                    <small style="color: var(--text-tertiary);"><?php echo date('g:i A', strtotime($log['created_at'])); ?></small>
                                </div>
                            </td>
                            <td>
                                <div style="display: flex; align-items: center; gap: 0.5rem;">
                                    <div style="width: 32px; height: 32px; border-radius: 50%; background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%); display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; font-size: 0.875rem;">
                                        <?php echo strtoupper(substr($log['username'], 0, 1)); ?>
                                    </div>
                                    <strong><?php echo htmlspecialchars($log['username']); ?></strong>
                                </div>
                            </td>
                            <td>
                                <span class="enhanced-badge badge-<?php 
                                    switch($log['action']) {
                                        case 'create': echo 'success'; break;
                                        case 'update': echo 'warning'; break;
                                        case 'delete': echo 'danger'; break;
                                        default: echo 'secondary';
                                    }
                                ?>">
                                    <i class="fas fa-<?php 
                                        switch($log['action']) {
                                            case 'create': echo 'plus-circle'; break;
                                            case 'update': echo 'edit'; break;
                                            case 'delete': echo 'trash'; break;
                                            case 'login': echo 'sign-in-alt'; break;
                                            default: echo 'circle';
                                        }
                                    ?>"></i>
                                    <?php echo strtoupper($log['action']); ?>
                                </span>
                            </td>
                            <td>
                                <div style="max-width: 400px; word-wrap: break-word;">
                                    <?php echo htmlspecialchars($log['details']); ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4">
                            <div class="enhanced-empty-state">
                                <div class="empty-icon">
                                    <i class="fas fa-history"></i>
                                </div>
                                <h3>No Activity Logs</h3>
                                <p>No activities have been recorded yet. Activities will appear here as users interact with the system.</p>
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    
    <!-- Pagination -->
    <?php if($totalPages > 1): ?>
        <div style="padding: 1.5rem; border-top: 1px solid var(--border-light); display: flex; justify-content: center; align-items: center; gap: 1rem;">
            <?php if($page > 1): ?>
                <a href="?page=<?php echo $page - 1; ?>" class="btn btn-secondary">
                    <i class="fas fa-chevron-left"></i> Previous
                </a>
            <?php endif; ?>
            
            <span style="color: var(--text-secondary); font-size: 0.875rem;">
                Page <?php echo $page; ?> of <?php echo $totalPages; ?>
            </span>
            
            <?php if($page < $totalPages): ?>
                <a href="?page=<?php echo $page + 1; ?>" class="btn btn-secondary">
                    Next <i class="fas fa-chevron-right"></i>
                </a>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>

<script>
    // Auto-refresh every 30 seconds
    setInterval(() => {
        // Only refresh if user is still on the page
        if (document.visibilityState === 'visible') {
            const currentTime = new Date().toLocaleString();
            console.log('Activity log auto-refresh at:', currentTime);
            // In a real implementation, you might want to fetch new logs via AJAX
        }
    }, 30000);
    
    // Add relative time display
    document.addEventListener('DOMContentLoaded', function() {
        const timestamps = document.querySelectorAll('td:first-child strong');
        timestamps.forEach(timestamp => {
            const date = new Date(timestamp.textContent);
            const now = new Date();
            const diffInHours = (now - date) / (1000 * 60 * 60);
            
            if (diffInHours < 24) {
                const relativeTime = diffInHours < 1 ? 
                    'Just now' : 
                    Math.floor(diffInHours) + ' hours ago';
                
                timestamp.parentElement.appendChild(
                    Object.assign(document.createElement('small'), {
                        textContent: relativeTime,
                        style: 'color: var(--primary); font-weight: 500;'
                    })
                );
            }
        });
    });
</script>

<?php include '../components/footer.php'; ?>
