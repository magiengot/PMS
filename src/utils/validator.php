<?php
/**
 * Input validation utility
 */

class Validator {
    private $errors = [];
    
    /**
     * Validate email
     */
    public static function isValidEmail($email) {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }
    
    /**
     * Validate URL
     */
    public static function isValidUrl($url) {
        return filter_var($url, FILTER_VALIDATE_URL) !== false;
    }
    
    /**
     * Validate phone number (basic)
     */
    public static function isValidPhone($phone) {
        return preg_match('/^[\d\s\-\+\(\)]+$/', $phone) && strlen(preg_replace('/\D/', '', $phone)) >= 10;
    }
    
    /**
     * Validate password strength
     */
    public static function isStrongPassword($password) {
        return strlen($password) >= 8 && 
               preg_match('/[A-Z]/', $password) && 
               preg_match('/[a-z]/', $password) && 
               preg_match('/[0-9]/', $password);
    }
    
    /**
     * Sanitize string input
     */
    public static function sanitizeString($input) {
        return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
    }
    
    /**
     * Sanitize email
     */
    public static function sanitizeEmail($email) {
        return filter_var(trim($email), FILTER_SANITIZE_EMAIL);
    }
    
    /**
     * Validate product data
     */
    public static function validateProduct($data) {
        $errors = [];
        
        if (empty($data['name'])) {
            $errors[] = 'Product name is required';
        } elseif (strlen($data['name']) > 255) {
            $errors[] = 'Product name must be less than 255 characters';
        }
        
        if (empty($data['price']) || !is_numeric($data['price']) || $data['price'] < 0) {
            $errors[] = 'Valid price is required';
        }
        
        if (empty($data['quantity']) || !is_numeric($data['quantity']) || $data['quantity'] < 0) {
            $errors[] = 'Valid quantity is required';
        }
        
        return $errors;
    }
    
    /**
     * Validate user data
     */
    public static function validateUser($data) {
        $errors = [];
        
        if (empty($data['username'])) {
            $errors[] = 'Username is required';
        } elseif (strlen($data['username']) < 3) {
            $errors[] = 'Username must be at least 3 characters';
        } elseif (strlen($data['username']) > 50) {
            $errors[] = 'Username must be less than 50 characters';
        }
        
        if (empty($data['password'])) {
            $errors[] = 'Password is required';
        } elseif (strlen($data['password']) < 6) {
            $errors[] = 'Password must be at least 6 characters';
        }
        
        if (!empty($data['email']) && !self::isValidEmail($data['email'])) {
            $errors[] = 'Valid email is required';
        }
        
        return $errors;
    }
}
?>
