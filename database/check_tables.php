<?php
try {
    $db = new PDO('mysql:host=localhost;dbname=current-system', 'root', '');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $stmt = $db->query('SHOW TABLES');
    echo "Tables in database:\n";
    foreach ($stmt->fetchAll(PDO::FETCH_COLUMN) as $table) {
        echo "- $table\n";
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
