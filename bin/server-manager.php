<?php
/**
 * Server Manager - Handles automatic server startup and lock file management
 */

class ServerManager {
    private $lockFile = 'server.lock';
    private $pidFile = 'server.pid';
    private $port = 8000;
    private $host = 'localhost';
    
    public function __construct() {
        // Ensure we're in the right directory
        if (!file_exists('app/dashboard.php')) {
            die('Error: Please run this from the project root directory');
        }
    }
    
    /**
     * Check if server is running
     */
    public function isRunning() {
        if (!file_exists($this->lockFile)) {
            return false;
        }
        
        $lockData = json_decode(file_get_contents($this->lockFile), true);
        if (!$lockData) {
            return false;
        }
        
        // Check if process is still running
        if (isset($lockData['pid'])) {
            if ($this->isProcessRunning($lockData['pid'])) {
                return true;
            } else {
                // Process died, clean up
                $this->cleanup();
                return false;
            }
        }
        
        return false;
    }
    
    /**
     * Start the server
     */
    public function start() {
        if ($this->isRunning()) {
            return ['success' => false, 'message' => 'Server is already running'];
        }
        
        // Check if port is available
        if (!$this->isPortAvailable($this->port)) {
            return ['success' => false, 'message' => 'Port ' . $this->port . ' is already in use'];
        }
        
        // Start PHP built-in server
        $command = "php -S {$this->host}:{$this->port} -t public";
        
        if (PHP_OS_FAMILY === 'Windows') {
            $pid = $this->startWindows($command);
        } else {
            $pid = $this->startUnix($command);
        }
        
        if ($pid) {
            $this->createLockFile($pid);
            return ['success' => true, 'message' => 'Server started successfully', 'pid' => $pid, 'url' => "http://{$this->host}:{$this->port}"];
        }
        
        return ['success' => false, 'message' => 'Failed to start server'];
    }
    
    /**
     * Stop the server
     */
    public function stop() {
        if (!$this->isRunning()) {
            return ['success' => false, 'message' => 'Server is not running'];
        }
        
        $lockData = json_decode(file_get_contents($this->lockFile), true);
        
        if (isset($lockData['pid'])) {
            if ($this->killProcess($lockData['pid'])) {
                $this->cleanup();
                return ['success' => true, 'message' => 'Server stopped successfully'];
            }
        }
        
        return ['success' => false, 'message' => 'Failed to stop server'];
    }
    
    /**
     * Get server status
     */
    public function getStatus() {
        if ($this->isRunning()) {
            $lockData = json_decode(file_get_contents($this->lockFile), true);
            return [
                'running' => true,
                'pid' => $lockData['pid'],
                'started_at' => $lockData['started_at'],
                'url' => "http://{$this->host}:{$this->port}",
                'uptime' => time() - $lockData['started_at']
            ];
        }
        
        return ['running' => false];
    }
    
    /**
     * Auto-start server if not running
     */
    public function autoStart() {
        if (!$this->isRunning()) {
            return $this->start();
        }
        
        return ['success' => true, 'message' => 'Server already running', 'url' => "http://{$this->host}:{$this->port}"];
    }
    
    /**
     * Start server on Windows
     */
    private function startWindows($command) {
        $descriptors = [
            0 => ['pipe', 'r'],
            1 => ['pipe', 'w'],
            2 => ['pipe', 'w']
        ];
        
        $process = proc_open("start /B $command", $descriptors, $pipes);
        
        if (is_resource($process)) {
            // Get process info
            $status = proc_get_status($process);
            $pid = $status['pid'];
            
            // Close pipes
            foreach ($pipes as $pipe) {
                fclose($pipe);
            }
            
            proc_close($process);
            
            // Wait a moment for server to start
            sleep(2);
            
            return $pid;
        }
        
        return false;
    }
    
    /**
     * Start server on Unix/Linux/Mac
     */
    private function startUnix($command) {
        $pid = exec("$command > /dev/null 2>&1 & echo $!");
        
        if ($pid) {
            // Wait a moment for server to start
            sleep(2);
            return (int)$pid;
        }
        
        return false;
    }
    
    /**
     * Check if process is running
     */
    private function isProcessRunning($pid) {
        if (PHP_OS_FAMILY === 'Windows') {
            $output = shell_exec("tasklist /FI \"PID eq $pid\" 2>NUL");
            return strpos($output, (string)$pid) !== false;
        } else {
            return file_exists("/proc/$pid");
        }
    }
    
    /**
     * Kill process
     */
    private function killProcess($pid) {
        if (PHP_OS_FAMILY === 'Windows') {
            exec("taskkill /F /PID $pid 2>NUL", $output, $return);
            return $return === 0;
        } else {
            exec("kill $pid 2>/dev/null", $output, $return);
            return $return === 0;
        }
    }
    
    /**
     * Check if port is available
     */
    private function isPortAvailable($port) {
        $connection = @fsockopen($this->host, $port, $errno, $errstr, 1);
        if (is_resource($connection)) {
            fclose($connection);
            return false;
        }
        return true;
    }
    
    /**
     * Create lock file
     */
    private function createLockFile($pid) {
        $lockData = [
            'pid' => $pid,
            'started_at' => time(),
            'host' => $this->host,
            'port' => $this->port,
            'php_version' => PHP_VERSION,
            'os' => PHP_OS_FAMILY
        ];
        
        file_put_contents($this->lockFile, json_encode($lockData, JSON_PRETTY_PRINT));
    }
    
    /**
     * Clean up lock and pid files
     */
    private function cleanup() {
        if (file_exists($this->lockFile)) {
            unlink($this->lockFile);
        }
        if (file_exists($this->pidFile)) {
            unlink($this->pidFile);
        }
    }
}

// Handle AJAX requests
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json');
    
    $manager = new ServerManager();
    $action = $_POST['action'] ?? '';
    
    switch ($action) {
        case 'start':
            echo json_encode($manager->start());
            break;
            
        case 'stop':
            echo json_encode($manager->stop());
            break;
            
        case 'status':
            echo json_encode($manager->getStatus());
            break;
            
        case 'autostart':
            echo json_encode($manager->autoStart());
            break;
            
        default:
            echo json_encode(['success' => false, 'message' => 'Invalid action']);
    }
    exit;
}

// Handle GET requests for status
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['action'])) {
    header('Content-Type: application/json');
    
    $manager = new ServerManager();
    
    if ($_GET['action'] === 'status') {
        echo json_encode($manager->getStatus());
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
    }
    exit;
}
?>
