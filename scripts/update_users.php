<?php
try {
    $pdo = new PDO('mysql:host=127.0.0.1;dbname=distribusi_panen;charset=utf8mb4', 'root', '');
    $pdo->exec("UPDATE users SET role='petani' WHERE role IS NULL OR role='';");
    $pdo->exec("UPDATE users SET status='active' WHERE status IS NULL OR status='';");
    echo "updated users\n";
} catch (PDOException $e) {
    echo "ERROR: " . $e->getMessage() . PHP_EOL;
}
