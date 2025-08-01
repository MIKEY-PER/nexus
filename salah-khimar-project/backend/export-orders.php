<?php
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="orders_' . date('Y-m-d') . '.csv"');
header('Access-Control-Allow-Origin: *');

// Include database connection
require_once 'db/connection.php';

try {
    // Fetch all orders
    $stmt = $pdo->query("
        SELECT order_id, name, phone, address, product, quantity, color, created_at 
        FROM orders 
        ORDER BY created_at DESC
    ");
    
    $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Create CSV output
    $output = fopen('php://output', 'w');
    
    // Add BOM for UTF-8
    fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
    
    // CSV headers
    fputcsv($output, [
        'অর্ডার নং',
        'নাম', 
        'মোবাইল',
        'ঠিকানা',
        'পণ্য',
        'পরিমাণ',
        'রং',
        'মূল্য',
        'তারিখ'
    ]);
    
    // Color mapping
    $colors = [
        'black' => 'কালো',
        'navy' => 'নেভি ব্লু',
        'gray' => 'ধূসর',
        'brown' => 'বাদামী'
    ];
    
    // Add data rows
    foreach ($orders as $order) {
        $price = $order['quantity'] * 1290;
        $color_name = isset($colors[$order['color']]) ? $colors[$order['color']] : $order['color'];
        
        fputcsv($output, [
            $order['order_id'],
            $order['name'],
            $order['phone'],
            $order['address'],
            $order['product'],
            $order['quantity'] . ' টি',
            $color_name,
            $price . ' টাকা',
            date('d/m/Y H:i', strtotime($order['created_at']))
        ]);
    }
    
    fclose($output);
    
} catch (PDOException $e) {
    error_log("Database error: " . $e->getMessage());
    http_response_code(500);
    echo "ডাটাবেস সমস্যা";
} catch (Exception $e) {
    error_log("General error: " . $e->getMessage());
    http_response_code(500);
    echo "সিস্টেম সমস্যা";
}
?>
