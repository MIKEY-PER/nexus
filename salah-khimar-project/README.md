# সালাহ খিমার - E-commerce Project

একটি সম্পূর্ণ ই-কমার্স ওয়েবসাইট যা মুসলিম মহিলাদের নামাজের জন্য খিমার বিক্রয়ের উদ্দেশ্যে তৈরি।

## 🚀 Features

### Frontend
- **Mobile-first responsive design**
- **Dark purple theme** with clean typography
- **Bangla language support** (static content)
- **Product showcase** with image gallery
- **Order form** with validation
- **WhatsApp integration** for customer support
- **Order confirmation** page

### Admin Panel
- **Order management** dashboard
- **Image upload** system for product gallery
- **Order statistics** and analytics
- **Export orders** to CSV
- **Print order** invoices
- **Real-time order** tracking

### Backend
- **MySQL database** with PHP
- **Secure file upload** (JPG/PNG only, 2MB max)
- **Input validation** and sanitization
- **AJAX-powered** admin interface
- **RESTful API** endpoints

## 📁 Project Structure

\`\`\`
salah-khimar/
├── index.html                 # Landing page
├── admin/
│   ├── index.html            # Admin dashboard
│   ├── image-upload.html     # Image management
│   └── assets/
│       ├── css/
│       │   └── admin-style.css
│       └── js/
│           └── admin.js
├── backend/
│   ├── submit-order.php      # Order submission
│   ├── fetch-orders.php      # Get orders list
│   ├── get-order.php         # Get single order
│   ├── upload-image.php      # Image upload handler
│   ├── get-images.php        # Get images list
│   ├── export-orders.php     # CSV export
│   └── db/
│       └── connection.php    # Database connection
├── assets/
│   └── images/               # Product images
├── db/
│   └── setup.sql            # Database schema
├── .htaccess                # Security & URL rewriting
└── README.md
\`\`\`

## 🛠️ Installation

### 1. Database Setup
\`\`\`sql
-- Import the database schema
mysql -u root -p < db/setup.sql
\`\`\`

### 2. Configure Database
Edit \`backend/db/connection.php\`:
\`\`\`php
\$host = 'localhost';
\$dbname = 'salah_khimar';
\$username = 'your_username';
\$password = 'your_password';
\`\`\`

### 3. Set Permissions
\`\`\`bash
chmod 755 assets/images/
chmod 644 backend/db/connection.php
\`\`\`

### 4. Upload to Server
- Upload all files to your web server
- Ensure PHP 7.4+ and MySQL 5.7+ are installed
- Configure virtual host to point to project root

## 🔒 Security Features

- **Input validation** and sanitization
- **File type validation** (images only)
- **File size limits** (2MB max)
- **SQL injection protection** with prepared statements
- **XSS protection** with output escaping
- **Directory traversal protection**
- **Sensitive file access** blocked via .htaccess

## 📱 Admin Panel Access

Navigate to: \`yoursite.com/admin/\`

### Admin Features:
1. **Dashboard**: View order statistics
2. **Order Management**: View, print, export orders
3. **Image Upload**: Change product gallery images
4. **Export**: Download orders as CSV

## 🎨 Customization

### Colors (CSS Variables)
\`\`\`css
:root {
    --primary-color: #70254F;    /* Dark purple */
    --secondary-color: #108910;  /* Green */
    --accent-color: #38B000;     /* Light green */
}
\`\`\`

### Product Information
Edit the following in \`index.html\`:
- Product name and description
- Pricing information
- Contact details
- WhatsApp number

### Images
Replace images in \`assets/images/\` or use admin panel to upload new ones.

## 🔧 API Endpoints

### Order Management
- \`POST /backend/submit-order.php\` - Submit new order
- \`GET /backend/fetch-orders.php\` - Get orders list
- \`GET /backend/get-order.php?id=X\` - Get single order
- \`GET /backend/export-orders.php\` - Export orders CSV

### Image Management
- \`POST /backend/upload-image.php\` - Upload image
- \`GET /backend/get-images.php\` - Get images list

## 📊 Database Schema

### Orders Table
\`\`\`sql
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id VARCHAR(20) UNIQUE,
    name VARCHAR(100),
    phone VARCHAR(15),
    address TEXT,
    product VARCHAR(100),
    quantity INT,
    color ENUM('black', 'navy', 'gray', 'brown'),
    created_at TIMESTAMP
);
\`\`\`

### Images Table
\`\`\`sql
CREATE TABLE images (
    id INT AUTO_INCREMENT PRIMARY KEY,
    element_id VARCHAR(50) UNIQUE,
    image_name VARCHAR(255),
    created_at TIMESTAMP
);
\`\`\`

## 🚀 Deployment

### Production Checklist:
1. ✅ Update database credentials
2. ✅ Set proper file permissions
3. ✅ Enable HTTPS
4. ✅ Configure backup system
5. ✅ Test all functionality
6. ✅ Monitor error logs

### Performance Optimization:
- Enable gzip compression
- Optimize images
- Use CDN for static assets
- Enable browser caching
- Minify CSS/JS (if needed)

## 🐛 Troubleshooting

### Common Issues:

**Database Connection Error:**
- Check credentials in \`connection.php\`
- Ensure MySQL service is running
- Verify database exists

**File Upload Issues:**
- Check folder permissions (755 for directories)
- Verify PHP upload settings
- Ensure adequate disk space

**Admin Panel Not Loading:**
- Check .htaccess configuration
- Verify PHP error logs
- Ensure all files uploaded correctly

## 📞 Support

For technical support or customization:
- **Developer**: Mahatab Khan
- **WhatsApp**: +880 1705 546 770

## 📄 License

This project is created for **Salah Khimar** business use. All rights reserved.

---

**Created by Mahatab Khan** - Full-stack Developer
\`\`\`
