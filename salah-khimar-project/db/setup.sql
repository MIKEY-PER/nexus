-- Create database
CREATE DATABASE IF NOT EXISTS salah_khimar 
CHARACTER SET utf8mb4 
COLLATE utf8mb4_unicode_ci;

USE salah_khimar;

-- Create orders table
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id VARCHAR(20) NOT NULL UNIQUE,
    name VARCHAR(100) NOT NULL,
    phone VARCHAR(15) NOT NULL,
    address TEXT NOT NULL,
    product VARCHAR(100) NOT NULL DEFAULT 'সালাহ লং খিমার',
    quantity INT NOT NULL DEFAULT 1,
    color ENUM('black', 'navy', 'gray', 'brown') NOT NULL DEFAULT 'black',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_order_id (order_id),
    INDEX idx_created_at (created_at),
    INDEX idx_phone (phone)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create images table
CREATE TABLE IF NOT EXISTS images (
    id INT AUTO_INCREMENT PRIMARY KEY,
    element_id VARCHAR(50) NOT NULL UNIQUE,
    image_name VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_element_id (element_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert default image records
INSERT INTO images (element_id, image_name) VALUES
('main-product-image', 'product1.jpg'),
('gallery-image-1', 'product2.jpg'),
('gallery-image-2', 'product3.jpg'),
('gallery-image-3', 'product4.jpg'),
('benefits-image', 'benefits.jpg')
ON DUPLICATE KEY UPDATE 
element_id = VALUES(element_id);

-- Create admin logs table (optional for future use)
CREATE TABLE IF NOT EXISTS admin_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    action VARCHAR(100) NOT NULL,
    details TEXT,
    ip_address VARCHAR(45),
    user_agent TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    INDEX idx_action (action),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
