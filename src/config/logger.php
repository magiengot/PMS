<?php
function logActivity($conn, $action, $details) {
    if (!isset($_SESSION['user_id'])) return;
    
    try {
        $stmt = $conn->prepare("INSERT INTO activity_logs (user_id, username, action, details) VALUES (:user_id, :username, :action, :details)");
        $stmt->execute([
            ':user_id' => $_SESSION['user_id'],
            ':username' => $_SESSION['username'],
            ':action' => $action,
            ':details' => $details
        ]);
    } catch (PDOException $e) {
        // Silently fail - don't break the app if logging fails
    }
}
?>
