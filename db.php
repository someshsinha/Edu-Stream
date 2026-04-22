<?php
/**
 * Database connection for Edu-Stream
 * 
 * Edit these values to match your local database settings.
 * Default for XAMPP: host=localhost, user=root, pass=""
 */

$host = getenv('DB_HOST') ?: 'localhost';
$db = getenv('DB_NAME') ?: 'edu_stream';
$user = getenv('DB_USER') ?: 'student';
$pass = getenv('DB_PASS') ?: 'password123';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
     PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
     PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
     PDO::ATTR_EMULATE_PREPARES => false,
];

try {
     $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
     // If you get this error, make sure your MySQL server is running 
     // and the 'edu_stream' database exists.
     die("Connection failed: " . $e->getMessage());
}
?>