<?php
try {
    $pdo = new PDO('mysql:host=127.0.0.1;dbname=distribusi_panen;charset=utf8mb4', 'root', '');
    $stmt = $pdo->query("SELECT COLUMN_NAME, COLUMN_TYPE FROM information_schema.columns WHERE table_schema='distribusi_panen' AND table_name='users'");
    $cols = $stmt->fetchAll(PDO::FETCH_ASSOC);
    foreach ($cols as $c) {
        echo $c['COLUMN_NAME']."\t".$c['COLUMN_TYPE'].PHP_EOL;
    }
} catch (PDOException $e) {
    echo "ERROR: " . $e->getMessage() . PHP_EOL;
}
