<?php
require_once __DIR__ . '/instructor/config/database.php';

echo "DB_HOST: " . DB_HOST . "<br>";
echo "DB_NAME: " . DB_NAME . "<br>";
echo "DB_USER: " . DB_USER . "<br>";
echo "DB_PASS: " . (DB_PASS ? '***set***' : '(empty)') . "<br>";
echo "BASE_URL: " . BASE_URL . "<br>";

try {
    $db = getDb();
    echo "<p style='color:green'>✅ Database connected successfully!</p>";
} catch (Throwable $e) {
    echo "<p style='color:red'>❌ Connection failed: " . $e->getMessage() . "</p>";
}
