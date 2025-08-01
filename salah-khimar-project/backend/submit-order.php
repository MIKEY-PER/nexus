<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

// Include database connection
require_once 'db/connection.php';

// Check if request method is POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'শুধুমাত্র POST মেথড অনুমোদিত']);
    exit;
}

try {
    // Validate and sanitize input data
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';
    $address = isset($_POST['address']) ? trim($_POST['address']) : '';
    $quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1;
    $color = isset($_POST['color']) ? trim($_POST['color']) : 'black';
    
    // Validation
    $errors = [];
    
    if (empty($name) || strlen($name) < 2) {
        $errors[] = 'নাম অবশ্যই ২ অক্ষরের বেশি হতে হবে';
    }
    
    if (empty($phone) || !preg_match('/^01[3-9]\d{8}$/', $phone)) {
        $errors[] = 'সঠিক মোবাইল নাম্বার দিন (01XXXXXXXXX)';
    }
    
    if (empty($address) || strlen($address) < 10) {
        $errors[] = 'সম্পূর্ণ ঠিকানা দিন';
    }
    
    if ($quantity < 1 || $quantity > 10) {
        $errors[] = 'পরিমাণ ১ থেকে ১০ এর মধ্যে হতে হবে';
    }
    
    $allowed_colors = ['black', 'navy', 'gray', 'brown'];
    if (!in_array($color, $allowed_colors)) {
        $errors[] = 'অবৈধ রং নির্বাচন';
    }
    
    if (!empty($errors)) {
        echo json_encode([
            'success' => false, 
            'message' => implode(', ', $errors)
        ]);
        exit;
    }
    
    // Generate unique order ID
    $order_id = 'SLK' . date('Y') . str_pad(mt_rand(1, 9999), 4, '0', STR_PAD_LEFT);
    
    // Check if order ID already exists
    $check_stmt = $pdo->prepare("SELECT id FROM orders WHERE order_id = ?");
    $check_stmt->execute([$order_id]);
    
    // If exists, generate new one
    while ($check_stmt->fetch()) {
        $order_id = 'SLK' . date('Y') . str_pad(mt_rand(1, 9999), 4, '0', STR_PAD_LEFT);
        $check_stmt->execute([$order_id]);
    }
    
    // Insert order into database
    $stmt = $pdo->prepare("
        INSERT INTO orders (order_id, name, phone, address, product, quantity, color, created_at) 
        VALUES (?, ?, ?, ?, ?, ?, ?, NOW())
    ");
    
    $result = $stmt->execute([
        $order_id,
        $name,
        $phone,
        $address,
        'সালাহ লং খিমার',
        $quantity,
        $color
    ]);
    
    if ($result) {
        echo json_encode([
            'success' => true,
            'message' => 'অর্ডার সফলভাবে সম্পন্ন হয়েছে',
            'order_id' => $order_id
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'অর্ডার সেভ করতে সমস্যা হয়েছে'
        ]);
    }
    
} catch (PDOException $e) {
    error_log("Database error: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'ডাটাবেস সমস্যা। আবার চেষ্টা করুন।'
    ]);
} catch (Exception $e) {
    error_log("General error: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'সিস্টেম সমস্যা। আবার চেষ্টা করুন।'
    ]);
}
?>
