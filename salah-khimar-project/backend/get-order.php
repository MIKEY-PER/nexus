<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');

// Include database connection
require_once 'db/connection.php';

// Check if ID is provided
if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo json_encode([
        'success' => false,
        'message' => 'অর্ডার ID প্রয়োজন'
    ]);
    exit;
}

try {
    $order_id = intval($_GET['id']);
    
    // Fetch specific order
    $stmt = $pdo->prepare("
        SELECT id, order_id, name, phone, address, product, quantity, color, created_at 
        FROM orders 
        WHERE id = ?
    ");
    
    $stmt->execute([$order_id]);
    $order = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($order) {
        echo json_encode([
            'success' => true,
            'data' => $order
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'অর্ডার পাওয়া যায়নি'
        ]);
    }
    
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
