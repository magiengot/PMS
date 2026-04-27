<?php
session_start();
require_once __DIR__ . '/../../src/config/database.php';

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] === 'admin') {
        header("Location: ../admin-dashboard.php");
    } else {
        header("Location: ../user-dashboard.php");
    }
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $conn = getConnection();
    
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    
    try {
        $sql = "
            SELECT u.*, p.fullname 
            FROM users u 
            LEFT JOIN user_profiles p ON u.id = p.user_id 
            WHERE u.username = :username
        ";
        $stmt = $conn->prepare($sql);
        $stmt->execute([':username' => $username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['fullname'] = $user['fullname'];
            
            if ($user['role'] === 'admin') {
                header("Location: ../admin-dashboard.php");
            } else {
                header("Location: ../user-dashboard.php");
            }
            exit();
        } else {
            $error = "Invalid username or password";
        }
    } catch (PDOException $e) {
        $error = "Login error: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Product Management System v2.0</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <!-- Enhanced UX Meta Tags -->
    <meta name="description" content="Sign in to Product Management System">
    <meta name="theme-color" content="#6366f1">
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🔐</text></svg>">
    
    <!-- Cache Busting -->
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    
    <!-- Theme Initialization Script (must be before CSS) -->
    <script>
        // Initialize theme immediately to prevent flash
        (function() {
            const savedTheme = localStorage.getItem('theme') || 'light';
            document.documentElement.setAttribute('data-theme', savedTheme);
        })();
    </script>
    
    <style>
        :root {
            /* Light Theme */
            --bg-gradient: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 50%, #cbd5e1 100%);
            --surface: rgba(255, 255, 255, 0.95);
            --text-primary: #0f172a;
            --text-secondary: #475569;
            --text-tertiary: #94a3b8;
            --border: #e2e8f0;
            --input-bg: rgba(255, 255, 255, 0.8);
            --input-focus-bg: #ffffff;
        }
        
        [data-theme="dark"] {
            /* Dark Theme */
            --bg-gradient: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #334155 100%);
            --surface: rgba(30, 41, 59, 0.95);
            --text-primary: #f8fafc;
            --text-secondary: #cbd5e1;
            --text-tertiary: #64748b;
            --border: #475569;
            --input-bg: rgba(51, 65, 85, 0.8);
            --input-focus-bg: #334155;
        }
        
        * { 
            margin: 0; 
            padding: 0; 
            box-sizing: border-box; 
        }
        
        body { 
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: var(--bg-gradient);
            background-attachment: fixed;
            min-height: 100vh; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            padding: 2rem 1rem;
            -webkit-font-smoothing: antialiased;
            opacity: 0;
            animation: pageLoad 0.8s ease-out forwards;
            transition: background 0.3s ease;
        }
        
        @keyframes pageLoad {
            from {
                opacity: 0;
                transform: scale(0.95);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }
        
        .login-container { 
            background: var(--surface);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            padding: 3rem;
            border-radius: 1.5rem;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            max-width: 480px;
            width: 100%;
            border: 1px solid var(--border);
            position: relative;
            overflow: hidden;
            animation: fadeInUp 0.6s ease-out;
            transition: all 0.3s ease;
        }
        
        [data-theme="dark"] .login-container {
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .login-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(99, 102, 241, 0.05) 0%, transparent 50%, rgba(236, 72, 153, 0.05) 100%);
            pointer-events: none;
        }
        
        .theme-toggle {
            position: absolute;
            top: 1rem;
            right: 1rem;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: var(--surface);
            border: 1px solid var(--border);
            color: var(--text-secondary);
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            z-index: 10;
        }
        
        .theme-toggle:hover {
            background: var(--input-bg);
            color: #6366f1;
            transform: scale(1.1);
        }
        
        .login-logo { 
            text-align: center; 
            margin-bottom: 2.5rem;
            position: relative;
            z-index: 1;
        }
        
        .login-logo-icon {
            font-size: 3.5rem;
            background: linear-gradient(135deg, #6366f1 0%, #ec4899 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 1rem;
            filter: drop-shadow(0 4px 8px rgba(99, 102, 241, 0.2));
        }
        
        .login-logo h1 { 
            font-size: 2rem; 
            background: linear-gradient(135deg, var(--text-primary) 0%, var(--text-secondary) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 0.5rem;
            font-weight: 800;
        }
        
        .login-logo p { 
            color: var(--text-secondary); 
            font-size: 0.95rem;
            font-weight: 500;
        }
        
        .login-form-group { 
            margin-bottom: 1.5rem;
            position: relative;
            z-index: 1;
        }
        
        .login-form-group label { 
            display: block; 
            margin-bottom: 0.75rem; 
            font-weight: 600; 
            color: var(--text-primary); 
            font-size: 0.95rem;
        }
        
        .login-form-group input { 
            width: 100%; 
            padding: 1rem 1.25rem; 
            border: 2px solid var(--border); 
            border-radius: 1rem; 
            font-size: 0.95rem; 
            font-family: inherit;
            font-weight: 500;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            background: var(--input-bg);
            backdrop-filter: blur(8px);
            color: var(--text-primary);
        }
        
        .login-form-group input::placeholder {
            color: var(--text-tertiary);
            font-weight: 400;
        }
        
        .login-form-group input:focus { 
            outline: none; 
            border-color: #6366f1;
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.15);
            background: var(--input-focus-bg);
        }
        
        .login-btn { 
            width: 100%; 
            padding: 1rem 1.5rem; 
            background: linear-gradient(135deg, #6366f1 0%, #4338ca 100%);
            color: #ffffff; 
            border: none; 
            border-radius: 1rem; 
            cursor: pointer; 
            font-size: 1rem; 
            font-weight: 600; 
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            font-family: inherit;
            box-shadow: 0 10px 15px -3px rgba(99, 102, 241, 0.3);
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }
        
        .login-btn::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.2), transparent);
            opacity: 0;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .login-btn:hover::before {
            opacity: 1;
        }
        
        .login-btn:hover { 
            transform: translateY(-2px) scale(1.02);
            box-shadow: 0 20px 25px -5px rgba(99, 102, 241, 0.4);
        }
        
        .login-btn:active {
            transform: translateY(0) scale(0.98);
        }
        
        .login-back-btn { 
            display: block; 
            margin-top: 1.5rem; 
            padding: 0.875rem 1.25rem; 
            background: var(--input-bg);
            backdrop-filter: blur(8px);
            color: var(--text-primary); 
            text-decoration: none; 
            border-radius: 1rem; 
            text-align: center; 
            font-weight: 600; 
            font-size: 0.95rem; 
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border: 2px solid var(--border);
            position: relative;
            z-index: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }
        
        .login-back-btn:hover { 
            background: rgba(99, 102, 241, 0.05);
            border-color: #6366f1;
            transform: translateY(-2px);
        }
        
        .login-error { 
            padding: 1rem 1.25rem; 
            background: linear-gradient(135deg, rgba(239, 68, 68, 0.1) 0%, rgba(239, 68, 68, 0.05) 100%);
            color: #ef4444; 
            border-radius: 1rem; 
            margin-bottom: 1.5rem; 
            border: 1px solid rgba(239, 68, 68, 0.2);
            font-size: 0.95rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            position: relative;
            z-index: 1;
        }
        
        .login-error i {
            font-size: 1.125rem;
        }
        
        @media (max-width: 480px) {
            .login-container {
                padding: 2rem 1.5rem;
                margin: 1rem;
            }
            
            .login-logo h1 {
                font-size: 1.75rem;
            }
            
            .login-logo-icon {
                font-size: 3rem;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <!-- Theme Toggle -->
        <button class="theme-toggle" onclick="toggleTheme()" title="Toggle Theme">
            <i class="fas fa-moon" id="theme-icon"></i>
        </button>
        
        <div class="login-logo">
            <div class="login-logo-icon">
                <i class="fas fa-lock"></i>
            </div>
            <h1>Welcome Back</h1>
            <p>Sign in to your Product Management System</p>
        </div>
        
        <?php if($error): ?>
            <div class="login-error">
                <i class="fas fa-exclamation-circle"></i>
                <span><?php echo $error; ?></span>
            </div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="login-form-group">
                <label>Username</label>
                <input type="text" name="username" placeholder="Enter your username" required autofocus>
            </div>
            
            <div class="login-form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Enter your password" required>
            </div>
            
            <button type="submit" class="login-btn">
                <i class="fas fa-sign-in-alt"></i> Sign In
            </button>
            
            <a href="../../index.php" class="login-back-btn">
                <i class="fas fa-arrow-left"></i> Back to Home
            </a>
        </form>
    </div>

    <script>
        // Theme Toggle
        function toggleTheme() {
            const html = document.documentElement;
            const themeIcon = document.getElementById('theme-icon');
            
            const currentTheme = html.getAttribute('data-theme');
            const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
            
            html.setAttribute('data-theme', newTheme);
            
            if (newTheme === 'dark') {
                themeIcon.className = 'fas fa-sun';
                localStorage.setItem('theme', 'dark');
            } else {
                themeIcon.className = 'fas fa-moon';
                localStorage.setItem('theme', 'light');
            }
        }

        // Load saved theme
        const savedTheme = localStorage.getItem('theme') || 'light';
        document.documentElement.setAttribute('data-theme', savedTheme);
        
        // Enhanced UX JavaScript
        document.addEventListener('DOMContentLoaded', function() {
            // Focus enhancement
            const usernameInput = document.querySelector('input[name="username"]');
            if (usernameInput) {
                usernameInput.focus();
            }
            
            // Update theme icon
            const themeIcon = document.getElementById('theme-icon');
            if (themeIcon) {
                themeIcon.className = savedTheme === 'dark' ? 'fas fa-sun' : 'fas fa-moon';
            }
            
            // Confirm modern styles loaded
            console.log('✅ Modern Login UI v2.0 loaded successfully');
            
            // Add visual confirmation
            setTimeout(() => {
                document.body.style.setProperty('--confirmation', 'loaded');
            }, 500);
        });
    </script>
</body>
</html>
