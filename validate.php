<?php
// validate.php

function validateRegistration($data) {
    $errors = [];
    
    // Check username
    if (empty($data['username'])) {
        $errors[] = "Username is required";
    } elseif (strlen($data['username']) < 3) {
        $errors[] = "Username must be at least 3 characters";
    } elseif (strlen($data['username']) > 20) {
        $errors[] = "Username must be less than 20 characters";
    }
    
    // Check email
    if (empty($data['email'])) {
        $errors[] = "Email is required";
    } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Email is not valid";
    }
    
    // Check password
    if (empty($data['password'])) {
        $errors[] = "Password is required";
    } elseif (strlen($data['password']) < 8) {
        $errors[] = "Password must be at least 8 characters";
    } elseif (!preg_match('/[0-9]/', $data['password'])) {
        $errors[] = "Password must contain at least one number";
    }
    
    // Check confirm password
    if (empty($data['confirm_password'])) {
        $errors[] = "Confirm password is required";
    } elseif ($data['password'] !== $data['confirm_password']) {
        $errors[] = "Passwords do not match";
    }
    
    return $errors;
}

function validateLogin($data) {
    $errors = [];
    
    if (empty($data['username'])) {
        $errors[] = "Username is required";
    }
    
    if (empty($data['password'])) {
        $errors[] = "Password is required";
    }
    
    return $errors;
}

function logError($message) {
    $date = date('Y-m-d H:i:s');
    $logMessage = "[$date] $message\n";
    @file_put_contents('error.log', $logMessage, FILE_APPEND);
}
?>