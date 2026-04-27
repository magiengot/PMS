<?php
// MySQL database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'product_management');
define('DB_PORT', 3306);

// Create connection and initialize database
function getConnection() {
    try {
        // First, connect without database to create it if needed
        $conn = new PDO(
            "mysql:host=" . DB_HOST . ";port=" . DB_PORT,
            DB_USER,
            DB_PASS,
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );
        
        // Create database if it doesn't exist
        $conn->exec("CREATE DATABASE IF NOT EXISTS " . DB_NAME . " CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        
        // Connect to the database
        $conn = new PDO(
            "mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME,
            DB_USER,
            DB_PASS,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4"
            ]
        );
        
        // Check if tables exist, if not initialize
        $tables = $conn->query("SHOW TABLES LIKE 'products'")->fetchAll();
        if (count($tables) == 0) {
            initializeDatabase($conn);
        }
        
        return $conn;
    } catch (PDOException $e) {
        die("Database Connection Error: " . $e->getMessage() . "<br><br>Please make sure MySQL is running and credentials are correct in src/config/database.php");
    }
}

// Initialize database with schema and sample data
function initializeDatabase($conn) {
    $sql = "
    -- Users table (authentication data only)
    CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        role ENUM('admin', 'user') NOT NULL DEFAULT 'user',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        INDEX idx_username (username),
        INDEX idx_role (role)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    
    -- User profiles table (profile/personal data)
    CREATE TABLE IF NOT EXISTS user_profiles (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL UNIQUE,
        fullname VARCHAR(100),
        email VARCHAR(100),
        phone VARCHAR(20),
        address TEXT,
        city VARCHAR(50),
        country VARCHAR(50),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
        INDEX idx_user_id (user_id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    
    -- Products table
    CREATE TABLE IF NOT EXISTS products (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(255) NOT NULL,
        description TEXT,
        price DECIMAL(10, 2) NOT NULL,
        quantity INT NOT NULL DEFAULT 0,
        created_by INT,
        updated_by INT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        INDEX idx_name (name),
        INDEX idx_quantity (quantity),
        INDEX idx_created_by (created_by),
        INDEX idx_updated_by (updated_by),
        FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
        FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE SET NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    
    -- Activity logs table
    CREATE TABLE IF NOT EXISTS activity_logs (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT,
        username VARCHAR(50),
        action VARCHAR(50),
        details TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        INDEX idx_user_id (user_id),
        INDEX idx_action (action),
        INDEX idx_created_at (created_at),
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    
    -- Insert default users
    INSERT INTO users (username, password, role) VALUES
    ('admin', '" . password_hash('admin123', PASSWORD_DEFAULT) . "', 'admin'),
    ('user', '" . password_hash('user123', PASSWORD_DEFAULT) . "', 'user'),
    ('manager', '" . password_hash('manager123', PASSWORD_DEFAULT) . "', 'admin');
    
    -- Insert user profiles
    INSERT INTO user_profiles (user_id, fullname, email, phone) VALUES
    (1, 'System Administrator', 'admin@example.com', '+1 (555) 000-0001'),
    (2, 'John Doe', 'john.doe@example.com', '+1 (555) 000-0002'),
    (3, 'Jane Smith', 'jane.smith@example.com', '+1 (555) 000-0003');
    
    -- Insert sample products (created by admin user)
    INSERT INTO products (name, description, price, quantity, created_by, updated_by) VALUES
    ('Laptop', 'High-performance laptop with 16GB RAM and 512GB SSD', 49999.99, 10, 1, 1),
    ('Wireless Mouse', 'Ergonomic wireless mouse with USB receiver', 1499.99, 50, 1, 1),
    ('Mechanical Keyboard', 'RGB mechanical keyboard with blue switches', 3999.99, 30, 1, 1),
    ('USB-C Hub', '7-in-1 USB-C hub with HDMI and card reader', 2299.99, 25, 1, 1),
    ('Webcam HD', '1080p HD webcam with built-in microphone', 2999.99, 15, 1, 1);
    ";
    
    // Execute each statement separately
    $statements = array_filter(array_map('trim', explode(';', $sql)));
    foreach ($statements as $statement) {
        if (!empty($statement)) {
            try {
                $conn->exec($statement);
            } catch (PDOException $e) {
                // Continue on duplicate key errors (for re-initialization)
                if ($e->getCode() != 23000) {
                    throw $e;
                }
            }
        }
    }
}
?>
