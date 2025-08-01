<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');

// Include database connection
require_once 'db/connection.php';

try {
    // Fetch all images
    $stmt = $pdo->query("
        SELECT element_id, image_name, created_at 
        FROM images 
        ORDER BY created_at DESC
    ");
    
    $images = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode([
        'success' => true,
        'data' => $images
    ]);
    
} catch (PDOException $e) {
    error_log("Database error: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'ডাটাবেস সমস্যা'
    ]);
} catch (Exception $e) {
    error_log("General error: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'সিস্টেম সমস্যা'
    ]);
}
?>
