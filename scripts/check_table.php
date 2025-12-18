<?php
try {
    $pdo = new PDO('mysql:host=127.0.0.1;dbname=distribusi_panen;charset=utf8mb4', 'root', '');
    $tables = ['sessions','users'];
    foreach ($tables as $t) {
        $stmt = $pdo->prepare("SELECT COUNT(*) as c FROM information_schema.tables WHERE table_schema = :db AND table_name = :tn");
        $stmt->execute([':db' => 'distribusi_panen', ':tn' => $t]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        echo $t . ': ' . ($row['c'] ? 'exists' : 'missing') . PHP_EOL;
    }
} catch (PDOException $e) {
    echo "ERROR: " . $e->getMessage() . PHP_EOL;
}
