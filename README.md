# Styled by Sitara - Core PHP E-commerce Website

A fully functional e-commerce website built with core PHP and MySQL, featuring a comprehensive admin panel for complete store management.

## 🌟 Features

### Frontend (Customer Side)
- *Product Catalog* - Browse products by categories and subcategories
- *Product Search* - Search products by name or description
- *Shopping Cart* - Add/remove items, update quantities
- *User Authentication* - Customer registration and login
- *Order Management* - Place orders and view order history
- *Responsive Design* - Mobile-friendly interface
- *Contact System* - Contact form for customer inquiries
- *Newsletter Subscription* - Email subscription system

### Backend (Admin Panel)
- *Dashboard* - Admin overview and statistics
- *Product Management* - Add, edit, delete, and view products
- *Category Management* - Manage main categories and subcategories
- *Order Processing* - View and manage customer orders (pending → processing → delivered)
- *Customer Management* - View customer details and order history
- *Content Management* - Manage sliders, services, footer content
- *Site Settings* - Configure general settings, social links, payment options
- *Communication* - View contact messages and manage subscriptions

## 🛠 Technology Stack

- *Backend*: Core PHP (Object-Oriented Programming)
- *Database*: MySQL/MariaDB
- *Frontend*: HTML5, CSS3, Bootstrap 4, JavaScript
- *File Upload*: Multi-image product uploads
- *Session Management*: PHP Sessions
- *Payment Gateway*: Bkash integration
- *Admin Panel*: Custom-built with responsive design

## 📂 Project Structure


styled-by-sitara--core-PHP-E-commerce--main/
├── 📁 admin/                    # Admin panel
│   ├── css/                     # Admin stylesheets
│   ├── js/                      # Admin JavaScript
│   ├── img/                     # Admin images/icons
│   ├── upload/                  # Uploaded product images
│   ├── inc/                     # Admin includes
│   ├── login.php               # Admin login
│   ├── index.php               # Admin dashboard
│   ├── productadd.php          # Add products
│   ├── productlist.php         # Product management
│   ├── order.php               # Order management
│   └── ...                     # Other admin files
├── 📁 classes/                  # PHP Classes (OOP)
│   ├── Adminclass.php          # Admin functionality
│   ├── Productclass.php        # Product management
│   ├── Customerclass.php       # Customer operations
│   ├── Cartclass.php           # Shopping cart
│   ├── Ordermanageclass.php    # Order processing
│   ├── Contactclass.php        # Contact form
│   ├── Generalclass.php        # General settings
│   └── Userclass.php           # User tracking
├── 📁 database/                 # Database configuration
│   └── Config.php              # DB connection settings
├── 📁 inc/                      # Common includes
│   ├── header.php              # Site header
│   ├── footer.php              # Site footer
│   └── slider.php              # Homepage slider
├── 📁 css/                      # Frontend stylesheets
├── 📁 js/                       # Frontend JavaScript
├── 📁 images/                   # Site images
├── 📁 backup-database/          # Database backup
│   └── sitara.sql              # SQL dump
├── index.php                   # Homepage
├── login.php                   # Customer login
├── register.php                # Customer registration
├── cart.php                    # Shopping cart
├── checkout.php                # Order checkout
├── singleproduct.php           # Product details
├── search.php                  # Product search
└── ...                         # Other frontend files


## 🚀 Installation

### Prerequisites
- PHP 7.4 or higher
- MySQL/MariaDB
- Apache/Nginx web server
- phpMyAdmin (optional, for database management)

### Setup Instructions

1. *Clone/Download the project*
   bash
   git clone [repository-url]
   # or download and extract the ZIP file
   

2. *Database Setup*
   - Create a new database named sitara
   - Import the database structure:
     bash
     mysql -u root -p sitara < backup-database/sitara.sql
     

3. *Configure Database Connection*
   - Edit database/Config.php:
     php
     $host = "localhost";
     $user = 'your_db_username';
     $pass = 'your_db_password';
     $db = 'sitara';
     

4. *Set Permissions*
   bash
   chmod 755 admin/upload/
   chmod 755 images/
   

5. *Access the Application*
   - Frontend: http://localhost/styled-by-sitara--core-PHP-E-commerce--main/
   - Admin Panel: http://localhost/styled-by-sitara--core-PHP-E-commerce--main/admin/

### Default Admin Credentials
- *Email*: admin@admin.com
- *Password*: 1234

## 🗄 Database Schema

### Main Tables
- wg_admin - Admin user accounts
- wg_customer - Customer accounts
- wg_product - Product information
- wg_product_category - Main product categories
- wg_product_subcategory - Product subcategories
- wg_cart - Shopping cart items
- wg_order - Customer orders
- wg_contact - Contact form messages
- wg_general - Site general settings
- wg_social - Social media links
- wg_slider - Homepage slider content
- wg_service - Service section content
- wg_footer - Footer content
- wg_subscribe - Newsletter subscriptions
- wg_bkash - Payment gateway settings
- wg_privacypolicy - Privacy policy content
- wg_siteuser - Site visitor tracking

## 🔧 Configuration

### General Settings (Admin Panel)
- Site title and heading
- Logo and favicon upload
- Contact information
- Social media links

### Payment Configuration
- Configure Bkash payment gateway in Admin → Bkash settings
- Add payment instructions and account details

### Email Settings
- Newsletter subscription management
- Contact form message handling

## 📱 Usage

### For Customers
1. *Browse Products* - View products by category or search
2. *Add to Cart* - Select products with desired quantity and color
3. *Register/Login* - Create account or login to existing account
4. *Checkout* - Provide shipping information and complete order
5. *Track Orders* - View order status and history

### For Administrators
1. *Login* - Access admin panel with credentials
2. *Manage Products* - Add/edit products with images and details
3. *Process Orders* - Update order status (pending → processing → delivered)
4. *Manage Content* - Update homepage slider, services, footer
5. *View Analytics* - Monitor orders, customers, and messages

## 🎨 Customization

### Frontend Styling
- Edit css/style.css for main styling
- Modify inc/header.php and inc/footer.php for layout changes
- Update inc/slider.php for homepage slider modifications

### Admin Panel
- Customize admin styles in admin/css/
- Modify admin templates in admin/ directory
- Add new admin features by extending existing classes

### Adding New Features
1. Create new methods in relevant classes (classes/ directory)
2. Add corresponding admin pages for management
3. Update frontend pages to display new features
4. Add database tables if needed

## 🛡 Security Features

- *SQL Injection Protection* - Using mysqli_real_escape_string()
- *Session Management* - Secure PHP sessions
- *File Upload Validation* - Restricted file types and validation
- *Admin Authentication* - Protected admin areas
- *Input Sanitization* - Data validation and sanitization

## 🐛 Common Issues & Solutions

### Database Connection Issues
- Verify database credentials in Config.php
- Ensure MySQL service is running
- Check database name and user permissions

### File Upload Problems
- Check folder permissions for admin/upload/ and images/
- Verify file size limits in PHP configuration
- Ensure supported file types (jpg, png, jpeg, jfif)

### Session Issues
- Check if sessions are enabled in PHP
- Verify session storage permissions
- Clear browser cookies and try again

## 📄 License

This project is open source. Feel free to use, modify, and distribute according to your needs.

## 👨‍💻 Development

### Code Structure
- *Object-Oriented Design* - All functionality organized in classes
- *Separation of Concerns* - Database, business logic, and presentation separated
- *Modular Architecture* - Reusable components and includes

### Adding New Features
1. Plan the database schema changes
2. Create/update relevant class methods
3. Build admin interface for management
4. Implement frontend display
5. Test thoroughly

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Test thoroughly
5. Submit a pull request

## 📞 Support

For support and questions:
- Create an issue in the repository
- Check the documentation
- Review the code comments

---

*Made with ❤ using Core PHP and MySQL*
