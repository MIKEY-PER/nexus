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
    // Check if file and target are provided
    if (!isset($_FILES['image_file']) || !isset($_POST['image_target'])) {
        echo json_encode([
            'success' => false,
            'message' => 'ছবি এবং টার্গেট নির্বাচন করুন'
        ]);
        exit;
    }
    
    $file = $_FILES['image_file'];
    $target = trim($_POST['image_target']);
    
    // Validate target
    $allowed_targets = [
        'main-product-image',
        'gallery-image-1',
        'gallery-image-2', 
        'gallery-image-3',
        'benefits-image'
    ];
    
    if (!in_array($target, $allowed_targets)) {
        echo json_encode([
            'success' => false,
            'message' => 'অবৈধ টার্গেট নির্বাচন'
        ]);
        exit;
    }
    
    // Check for upload errors
    if ($file['error'] !== UPLOAD_ERR_OK) {
        echo json_encode([
            'success' => false,
            'message' => 'ফাইল আপলোডে সমস্যা হয়েছে'
        ]);
        exit;
    }
    
    // Validate file type
    $allowed_types = ['image/jpeg', 'image/jpg', 'image/png'];
    $file_type = mime_content_type($file['tmp_name']);
    
    if (!in_array($file_type, $allowed_types)) {
        echo json_encode([
            'success' => false,
            'message' => 'শুধুমাত্র JPG এবং PNG ফরম্যাটের ছবি আপলোড করা যাবে'
        ]);
        exit;
    }
    
    // Validate file size (2MB max)
    if ($file['size'] > 2 * 1024 * 1024) {
        echo json_encode([
            'success' => false,
            'message' => 'ছবির সাইজ ২ MB এর বেশি হতে পারবে না'
        ]);
        exit;
    }
    
    // Generate unique filename
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = $target . '_' . time() . '.' . strtolower($extension);
    
    // Set upload directory
    $upload_dir = '../assets/images/';
    
    // Create directory if it doesn't exist
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0755, true);
    }
    
    $upload_path = $upload_dir . $filename;
    
    // Move uploaded file
    if (move_uploaded_file($file['tmp_name'], $upload_path)) {
        // Update database
        $stmt = $pdo->prepare("
            INSERT INTO images (element_id, image_name, created_at) 
            VALUES (?, ?, NOW()) 
            ON DUPLICATE KEY UPDATE 
            image_name = VALUES(image_name), 
            created_at = VALUES(created_at)
        ");
        
        $result = $stmt->execute([$target, $filename]);
        
        if ($result) {
            // Remove old image file if exists
            $old_stmt = $pdo->prepare("SELECT image_name FROM images WHERE element_id = ? AND image_name != ?");
            $old_stmt->execute([$target, $filename]);
            $old_image = $old_stmt->fetchColumn();
            
            if ($old_image && file_exists($upload_dir . $old_image)) {
                unlink($upload_dir . $old_image);
            }
            
            echo json_encode([
                'success' => true,
                'message' => 'ছবি সফলভাবে আপলোড হয়েছে',
                'filename' => $filename
            ]);
        } else {
            // Remove uploaded file if database update fails
            unlink($upload_path);
            echo json_encode([
                'success' => false,
                'message' => 'ডাটাবেস আপডেট করতে সমস্যা হয়েছে'
            ]);
        }
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'ফাইল সেভ করতে সমস্যা হয়েছে'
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
