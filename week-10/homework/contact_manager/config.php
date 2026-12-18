<?php
/**
 * config.php
 * Contact Manager - INS3064 Homework 10
 *
 * Responsibilities:
 *  - Define database connection constants
 *  - Initialize the shared PDO connection ($pdo)
 *  - Start the PHP session (for flash messages and CSRF tokens)
 *  - Load shared helper functions (functions.php)
 */

// ----- Database connection settings (update for your local environment) -----
const DB_HOST = 'localhost';
const DB_NAME = 'contact_manager';
const DB_USER = 'root';
const DB_PASS = '';           // Empty by default in XAMPP
const DB_CHARSET = 'utf8mb4';

// ----- Session: required for flash messages and CSRF tokens -----
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ----- PDO connection -----
try {
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET,
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // throw exceptions on SQL errors
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // return associative arrays by default
            PDO::ATTR_EMULATE_PREPARES   => false,                  // use native prepared statements
        ]
    );
} catch (PDOException $e) {
    // Avoid exposing sensitive details; display a generic error message
    http_response_code(500);
    die('Database connection failed: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8'));
}

require_once __DIR__ . '/functions.php';
