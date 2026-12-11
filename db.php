<?php
// Database connection + session. Edit credentials for your server (XAMPP/WAMP default shown).
session_start();
const DB_HOST = 'localhost';
const DB_NAME = 'recipe_planner';
const DB_USER = 'root';
const DB_PASS = '';

try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4", DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
    die("Database connection failed. Did you import database/schema.sql? ");
}
require_once __DIR__ . '/functions.php';
