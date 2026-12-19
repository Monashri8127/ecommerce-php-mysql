<?php
// ---- edit these for your MySQL setup ----
const DB_HOST = 'localhost';
const DB_NAME = 'ecommerce';
const DB_USER = 'root';
const DB_PASS = '';

session_start();
try {
    $pdo = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4', DB_USER, DB_PASS,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);
} catch (PDOException $e) { die('Database connection failed: ' . htmlspecialchars($e->getMessage())); }

function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function money($n) { return '₹' . number_format((float)$n, 2); }
function logged_in() { return isset($_SESSION['user']); }
function is_admin() { return logged_in() && $_SESSION['user']['role'] === 'admin'; }
function require_login() { if (!logged_in()) { header('Location: /login.php'); exit; } }
function require_admin() { if (!is_admin()) { http_response_code(403); die('Admins only'); } }
function cart_count() { return array_sum($_SESSION['cart'] ?? []); }
