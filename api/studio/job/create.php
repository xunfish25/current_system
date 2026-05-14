<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");

try {
    // Get POST data
    $json = file_get_contents("php://input");
    $data = json_decode($json, true);
    
    if (!$data) {
        echo json_encode([
            "status" => "error",
            "message" => "Invalid JSON data received"
        ]);
        exit;
    }
    
    // Validate required fields
    $required = ["title", "openings"];
    foreach ($required as $field) {
        if (empty($data[$field])) {
            echo json_encode([
                "status" => "error", 
                "message" => "Missing required field: $field"
            ]);
            exit;
        }
    }
    
    // Connect to database
    $db = new PDO("mysql:host=localhost;dbname=current-system", "root", "");
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Get entity ID for user
    session_start();
    $userId = $_SESSION["user_id"] ?? 1;
    
    $stmt = $db->prepare("SELECT id FROM entities WHERE owner_id = ? AND type = \"Studio\"");
    $stmt->execute([$userId]);
    $entity = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$entity) {
        echo json_encode([
            "status" => "error",
            "message" => "No studio entity found for user"
        ]);
        exit;
    }
    
    // Insert job
    $stmt = $db->prepare("
        INSERT INTO jobs (entity_id, title, openings, status, created_at) 
        VALUES (?, ?, ?, \"Open\", NOW())
    ");
    $stmt->execute([$entity["id"], $data["title"], $data["openings"]]);
    
    echo json_encode([
        "status" => "success",
        "message" => "Job posted successfully",
        "job_id" => $db->lastInsertId()
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        "status" => "error",
        "message" => "Server error: " . $e->getMessage()
    ]);
}
?>