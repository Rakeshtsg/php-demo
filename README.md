

---

```markdown
# ⚡ V Electronics | Robotics Inventory & E-Commerce Platform

![PHP](https://img.shields.io/badge/PHP-8.2-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-00000F?style=for-the-badge&logo=mysql&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5-563D7C?style=for-the-badge&logo=bootstrap&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-ES6-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black)

> **A full-stack web application designed for modern robotics stores.** > Features a dual-interface architecture: a secure **Admin Dashboard** for real-time inventory management and a responsive **Customer Storefront** with dynamic cart functionality.

---

## 📸 Project Screenshots

### 🛒 The Customer Storefront
A modern, responsive shopping experience with live stock checking, wishlist functionality, and category filtering.
![Customer Storefront](https://github.com/user-attachments/assets/a916dd1a-61e9-48c4-80f5-050e0865da52)

### ⚙️ The Admin Dashboard
An "Excel-like" editable grid allowing administrators to update stock, prices, and product details instantly without page reloads.
![Admin Dashboard](https://github.com/user-attachments/assets/9e0d09a6-2ed7-47f5-a8bd-909c07168a6b)

---

## 🚀 Key Features

### 🛍️ Customer Interface (`index.html`)
* **Single Page Application (SPA) Feel:** Uses pure JavaScript to fetch data from the backend API without refreshing.
* **Dynamic Cart System:** Real-time stock validation prevents users from adding more items than available.
* **Persistent State:** Uses `localStorage` to save the cart and wishlist even after the browser is closed.
* **Smart Filtering:** Filter products by category (Motors, Sensors, Controllers) instantly.
* **Toast Notifications:** Modern, non-intrusive alerts for user actions (Add to Cart, Wishlist, etc.).

### 🔐 Admin Panel (`admin/`)
* **Live Inline Editing:** Click any table cell to edit Price, Name, or Stock instantly (AJAX-powered).
* **Real-Time Search:** Filter thousands of products in milliseconds.
* **Secure Architecture:** Uses **PDO Prepared Statements** to prevent SQL Injection attacks.
* **Transaction Safety:** Orders use database transactions (`beginTransaction`) to ensure stock accuracy during concurrent checkouts.

---

## 🛠️ Tech Stack

* **Backend:** PHP 8.2 (Native)
* **Database:** MySQL / MariaDB (via HeidiSQL)
* **Frontend:** HTML5, CSS3 (Bootstrap 5), JavaScript (Vanilla + jQuery)
* **API Architecture:** RESTful JSON endpoints
* **Security:** PDO, Input Sanitization, Column Whitelisting

---

## 💻 Installation Guide

Follow these steps to run the project locally.

### Prerequisites
* [XAMPP](https://www.apachefriends.org/) (for Apache & MySQL)
* A browser (Chrome/Edge)

### Step 1: Clone the Repository
```bash
cd C:\xampp\htdocs\
git clone [https://github.com/yourusername/v-electronics.git](https://github.com/yourusername/v-electronics.git)

```

### Step 2: Database Setup

1. Open **XAMPP Control Panel** and start **Apache** and **MySQL**.
2. Open **HeidiSQL** or **phpMyAdmin**.
3. Create a new database named `v_electronics_db`.
4. Run the following SQL command to set up the tables:

```sql
CREATE TABLE components (
    id INT AUTO_INCREMENT PRIMARY KEY,
    sku VARCHAR(20) UNIQUE NOT NULL,
    name VARCHAR(100) NOT NULL,
    category VARCHAR(50),
    price DECIMAL(10, 2) NOT NULL,
    stock INT DEFAULT 0,
    status ENUM('Active', 'Hidden') DEFAULT 'Active'
);

INSERT INTO components (sku, name, category, price, stock) VALUES 
('MTR-001', 'N20 Micro Gear Motor', 'Motors', 4.50, 100),
('SNS-055', 'Ultrasonic Sensor HC-SR04', 'Sensors', 1.20, 50),
('MCU-328', 'Arduino Nano V3', 'Controllers', 5.00, 30);

```

### Step 3: Configure Connection

Ensure `db.php` has your local credentials:

```php
$host = 'localhost';
$db   = 'v_electronics_db';
$user = 'root';
$pass = ''; // Default XAMPP password is empty

```

### Step 4: Run the Project

* **Storefront:** Visit `http://localhost/v-electronics/index.html`
* **Admin Panel:** Visit `http://localhost/v-electronics/admin.php`

---

## 📂 Project Structure

```text
v-electronics/
├── api.php             # JSON API for fetching products
├── checkout.php        # Handles order logic & stock deduction
├── db.php              # Secure Database Connection (PDO)
├── index.html          # Customer Storefront (Frontend)
├── admin.php           # Admin Dashboard (Backend Interface)
├── insert.php          # Backend logic for adding items
├── update.php          # Backend logic for inline editing
└── vercel.json         # Configuration for Cloud Deployment

```

---

## 🤝 Author

**Rakesh T S** *Full Stack Developer & Robotics Enthusiast* Focusing on building scalable web solutions for IoT and E-commerce.

---

*Built with ❤️ for the Open Source Community.*

```

```
