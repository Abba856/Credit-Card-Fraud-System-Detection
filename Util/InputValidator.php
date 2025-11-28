<?php
class InputValidator {
    
    public static function validateUsername($username) {
        // Username should be 3-50 characters, alphanumeric and underscores/dashes only
        return preg_match('/^[a-zA-Z0-9_-]{3,50}$/', $username);
    }
    
    public static function validatePassword($password) {
        // Password should be at least 8 characters with at least one uppercase, lowercase, and number
        return preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$/', $password);
    }
    
    public static function validateEmail($email) {
        return filter_var($email, FILTER_VALIDATE_EMAIL);
    }
    
    public static function validateCreditCardNumber($number) {
        // Credit card number should be 16 digits
        return preg_match('/^\d{16}$/', $number);
    }
    
    public static function validateCVV($cvv) {
        // CVV should be 3 digits
        return preg_match('/^\d{3}$/', $cvv);
    }
    
    public static function validateCreditCardPassword($password) {
        // Credit card password should be 4 digits
        return preg_match('/^\d{4}$/', $password);
    }
    
    public static function validateExpiryDate($date) {
        // Expiry date should be 4 digits (year like 2025)
        return preg_match('/^\d{4}$/', $date) && $date > date('Y');
    }
    
    public static function validateAmount($amount) {
        // Amount should be a positive number
        return is_numeric($amount) && $amount >= 0;
    }
    
    public static function sanitizeString($string) {
        return htmlspecialchars(strip_tags(trim($string)), ENT_QUOTES, 'UTF-8');
    }
    
    public static function sanitizeInt($int) {
        return filter_var($int, FILTER_SANITIZE_NUMBER_INT);
    }
    
    public static function sanitizeFloat($float) {
        return filter_var($float, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
    }
}
?>