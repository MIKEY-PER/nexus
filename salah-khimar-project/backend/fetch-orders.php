<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');

// Include database connection
require_once 'db/connection.php';

try {
    // Fetch all orders with pagination support
    $page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
    $limit = isset($_GET['limit']) ? max(1, min(100, intval($_GET['limit']))) : 50;
    $offset = ($page - 1) * $limit;
    
    // Get total count
    $count_stmt = $pdo->query("SELECT COUNT(*) FROM orders");
    $total_orders = $count_stmt->fetchColumn();
    
    // Fetch orders
    $stmt = $pdo->prepare("
        SELECT id, order_id, name, phone, address, product, quantity, color, created_at 
        FROM orders 
        ORDER BY created_at DESC 
        LIMIT ? OFFSET ?
    ");
    
    $stmt->bindValue(1, $limit, PDO::PARAM_INT);
    $stmt->bindValue(2, $offset, PDO::PARAM_INT);
    $stmt->execute();
    
    $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode([
        'success' => true,
        'data' => $orders,
        'pagination' => [
            'current_page' => $page,
            'total_pages' => ceil($total_orders / $limit),
            'total_orders' => $total_orders,
            'per_page' => $limit
        ]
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
