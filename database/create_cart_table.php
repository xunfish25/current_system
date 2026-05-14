<?php
try {
    $db = new PDO('mysql:host=localhost;dbname=current-system', 'root', '');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $sql = "CREATE TABLE IF NOT EXISTS studio_cart (
        id INT AUTO_INCREMENT PRIMARY KEY,
        studio_id INT NOT NULL,
        product_id INT NOT NULL,
        quantity INT NOT NULL DEFAULT 1,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        FOREIGN KEY (studio_id) REFERENCES entities(id),
        FOREIGN KEY (product_id) REFERENCES supplier_products(id),
        UNIQUE KEY (studio_id, product_id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
    
    $db->exec($sql);
    echo "Table studio_cart created successfully\n";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
