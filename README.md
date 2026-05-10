# AnK Store - Official E-Commerce Website 🛒

AnK Store is a modern, full-stack e-commerce web application built from scratch using PHP Native, MySQL, and Tailwind CSS. It features a complete shopping experience, from product browsing to a seamless checkout process powered by an automated payment gateway.

## ✨ Key Features

### For Customers:
* **User Authentication:** Secure Login and Registration system with an "Auto-Login" (Remember Me) feature using cookies.
* **Smart User Profile:** Users can save their default shipping address and WhatsApp number for a faster, auto-filled checkout experience.
* **Dynamic Catalog & Cart:** Browse products by category, view detailed product pages, and manage items in a real-time shopping cart.
* **Automated Payment Gateway:** Fully integrated with **Midtrans Snap API**, allowing customers to pay instantly via QRIS, E-Wallets (GoPay, ShopeePay), or Virtual Accounts.
* **Order Tracking & History:** Dedicated dashboard for users to track their order status (Pending, Processed, Shipped).
* **PDF Invoicing:** Dynamically generates downloadable and printable PDF receipts for every successful order using **Dompdf**.

### For Administrators:
* **Secured Admin Portal:** Protected dashboard exclusively for store administrators.
* **Product Management (CRUD):** Easily add, edit, and delete products, including image uploads and category assignments.
* **Order Management:** View all incoming orders, check payment statuses, and update shipping statuses in real-time.
* **Order Details:** Review specific items bought by the customer and their shipping destination.

## 💻 Tech Stack

* **Frontend:** HTML5, Tailwind CSS (via CDN), Vanilla JavaScript
* **Backend:** PHP 8.x (Native / PDO for secure database interactions)
* **Database:** MySQL
* **Third-Party Libraries:** * [Midtrans PHP](https://github.com/Midtrans/midtrans-php) (Payment Gateway)
  * [Dompdf](https://github.com/dompdf/dompdf) (HTML to PDF converter)

## 🚀 Installation & Local Setup

Follow these steps to run the project on your local machine:
1. Clone the repository:
git clone [https://github.com/arul012/ank-store-ecommerce.git](https://github.com/arul012/ank-store-ecommerce.git)
cd ank-store-ecommerce
2. Install Dependencies:
Since the vendor folder is ignored in this repository for optimization, you need to install the required libraries using Composer:
composer install
3. Database Setup:
Create a new database in your local phpMyAdmin (e.g., db_reclays).
Import the provided db_reclays.sql file into your newly created database.
4. Environment Configuration:
Open config/database.php and update the connection details according to your local environment:
<?php
$host = "localhost";
$db_name = "db_reclays";
$username = "root";
$password = ""; 
5. Midtrans Configuration:
To enable the payment gateway, you must insert your own Midtrans API Keys. Open checkout.php and replace the placeholder keys at the top of the file:
\Midtrans\Config::$serverKey = 'YOUR_SB_SERVER_KEY'; 
$clientKey = 'YOUR_SB_CLIENT_KEY';
6. Run the Server:
Start your local server (XAMPP/MAMP) and access the project via your browser: http://localhost/Project_E-Commerce
## 🔐 Administrator Access
To manage the store, navigate to the admin login portal (/admin_login.php).
Default Username: admin
Default Password: password123
Developed by Khaerul Oktafiansyah.
