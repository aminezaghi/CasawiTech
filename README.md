# CasawiTech - Premium Gaming Electronics E-Commerce

**🌐 Live Website:** [Insert Website Link Here]  
**👨‍💻 Admin Panel:** [Insert Admin Link Here]  

## 🚀 How to Run (Quick Start)
1. **Start your local server** (XAMPP/WAMP/MAMP) and ensure Apache and MySQL are running.
2. **Import the Database**: Open phpMyAdmin, create a database named `produit`, and import the `ecommerce sql.txt` file.
3. **Deploy the Project**: Place the `casawitech` folder inside your server's root directory (e.g., `C:\xampp\htdocs\casawitech`).
4. **Access the Application**: Open your browser and go to `http://localhost/casawitech/`.
*(For more details, see the Installation & Setup section at the bottom).*

---

## 📝 Project Overview
CasawiTech is a fully functional, premium e-commerce platform dedicated to gaming electronics, PC components, and setups. Designed as a modern, premium platform, the website provides a seamless shopping experience for gamers and tech enthusiasts.

This project was developed as an academic/school project and encompasses a complete full-stack architecture, including a dynamic user-facing storefront, a comprehensive admin dashboard, secure authentication, and an integrated shopping cart system.

---

## 🛠️ Technologies Used

### Frontend
* **HTML5 / PHP:** Dynamic rendering of web pages.
* **Tailwind CSS:** Utility-first CSS framework for rapid, responsive, and modern UI design.
* **JavaScript (Vanilla):** Client-side logic and DOM manipulation.
* **GSAP & Anime.js:** Advanced micro-animations, scroll-triggered effects, and smooth transitions.
* **Chart.js:** Data visualization for the admin analytics dashboard.
* **FontAwesome:** Scalable vector icons for the user interface.

### Backend
* **PHP (Vanilla):** Server-side scripting, handling business logic, session management, and routing.
* **PDO (PHP Data Objects):** Secure database connection and query execution using prepared statements to prevent SQL injection.

### Database
* **MySQL / MariaDB:** Relational database management system.

---

## ⚙️ Features

### 👤 User/Client Features
1. **Authentication System:** Secure registration, login, and logout functionality. Tracks user login history and IP addresses.
2. **Product Catalog:** Browse products by categories (Chair and Desk, Components, Full Setup, Laptops, PC Gamers, Peripherals).
3. **Product Details:** Detailed view of individual products, including pricing, stock availability, and high-quality images.
4. **Shopping Cart:** Add, update, and remove items from the cart dynamically.
5. **Checkout Process:** Secure checkout flow with delivery information collection.
6. **User Dashboard:** 
   * View order history and status.
   * Profile management.
   * Order tracking functionality (`track_order.php`).
7. **Responsive Design:** Fully responsive layout that works flawlessly on desktop, tablet, and mobile devices.

### 🛡️ Administrator Features
1. **Admin Dashboard (`admin_dashboard.php`):**
   * Real-time statistics: Total revenue, total orders, user count, and conversion rates.
   * Interactive sales charts (revenue vs. profit) using Chart.js.
   * Quick view of recent orders and best-selling products.
2. **Product Management:**
   * Full CRUD (Create, Read, Update, Delete) capabilities for products.
   * Manage stock quantities, prices, descriptions, and categories.
3. **Order Management:**
   * View all customer orders.
   * Update order statuses (e.g., pending, processing, shipped, delivered, cancelled).
4. **Customer Management:**
   * View registered users and their details.
   * Access specific customer purchase history and information (`view_customer.php`).

---

## 🗄️ Database Architecture

The database (`produit`) consists of 6 primary tables:

1. **`users`**: Stores user credentials, roles (`admin` or `user`), email, and timestamps.
2. **`login_history`**: Tracks user login sessions, including timestamps and IP addresses for security auditing.
3. **`produit`**: The main product catalog storing product name, price, old price (for discounts), description, image link, category, and stock quantity.
4. **`orders`**: Stores core order details (user ID, total amount, payment method, status).
5. **`order_items`**: Junction table linking `orders` to `produit`, storing the quantity and price of each item purchased in an order.
6. **`delivery_info`**: Stores shipping and contact details for each specific order (address, city, postal code, country).

---

## 📂 Project Structure

```text
casawitech/
│
├── config.php                 # Database connection settings (PDO)
├── index.php                  # Homepage with hero section, featured products, and categories
├── products.php               # Product listing page with category filters
├── product_details.php        # Single product view
├── cart.php                   # Shopping cart logic and UI
├── checkout.php               # Order placement and delivery info form
├── thank_you.php              # Order confirmation page
├── track_order.php            # Order tracking page
│
├── login.php                  # User login page
├── register.php               # User registration page
├── logout.php                 # Session termination
├── user_dashboard.php         # Customer account overview
├── view_profile.php           # Customer profile details
│
├── admin_dashboard.php        # Main admin analytics panel
├── admin_products.php         # Product management list
├── add_product.php            # Form to add new products
├── modify_product.php         # Form to edit existing products
├── admin_orders.php           # Order management panel
├── admin_customers.php        # User/Customer management panel
├── view_customer.php          # Specific customer details view
│
├── navbar.php                 # Shared frontend navigation bar
├── footer.php                 # Shared frontend footer
├── admin_navbar.php           # Shared admin navigation bar
│
├── contact.php                # Contact us page
├── about_us.php               # About us page
├── support.php                # Support/FAQ page
│
├── tailwind.config.js         # Tailwind CSS custom configuration (colors, animations)
└── ecommerce sql.txt          # Database schema and mock data SQL script
```

---

## 🚀 Installation & Setup Instructions

1. **Environment Setup:**
   * Install a local server environment like XAMPP, WAMP, or MAMP.
   * Ensure PHP and MySQL are running.

2. **Database Configuration:**
   * Open phpMyAdmin (usually `http://localhost/phpmyadmin`).
   * Create a new database named `produit`.
   * Import the SQL script provided in `ecommerce sql.txt` to create the tables and insert mock data.

3. **Project Deployment:**
   * Clone or copy the project folder (`casawitech`) into your server's root directory (e.g., `C:\xampp\htdocs\` for XAMPP).
   * Open `config.php` and verify the database credentials (default is usually `root` with no password for local setups).

4. **Access the Application:**
   * Open a web browser and navigate to `http://localhost/casawitech/`.
   * To access the Admin Dashboard, log in with an account that has the `admin` role in the database.

---

## 🏗️ Technical Details for Project Report (Rapport de Projet)

This section provides in-depth technical information and architecture diagrams that can be directly used in your project report.

### 1. Database Entity-Relationship Diagram (ERD / MCD)

The following Mermaid diagram models the structure of the `produit` database.

```mermaid
erDiagram
    USERS ||--o{ ORDERS : "places"
    USERS ||--o{ LOGIN_HISTORY : "generates"
    ORDERS ||--|{ ORDER_ITEMS : "contains"
    PRODUIT ||--o{ ORDER_ITEMS : "included in"
    ORDERS ||--|| DELIVERY_INFO : "has"

    USERS {
        int id PK
        string username
        string password
        string email
        string role "admin/user"
        datetime created_at
    }

    LOGIN_HISTORY {
        int id PK
        int user_id FK
        datetime login_time
        string ip_address
    }

    PRODUIT {
        int id PK
        string name
        decimal prix
        decimal old_price
        text description
        string category
        int stock_quantity
    }

    ORDERS {
        int id PK
        int user_id FK
        decimal total_amount
        string payment_method
        string status "pending/shipped/etc."
    }

    ORDER_ITEMS {
        int id PK
        int order_id FK
        int product_id FK
        int quantity
        decimal price
    }

    DELIVERY_INFO {
        int id PK
        int order_id FK
        string name
        string email
        string address
        string city
        string postal_code
    }
```

### 2. Use Case Diagram

This diagram outlines the interactions between different actors (Visitor, Authenticated Client, and Administrator) and the system.

```mermaid
flowchart TD
    Visiteur((Visitor))
    Client((Logged-in Client))
    Admin((Administrator))

    subgraph "CasawiTech System"
        UC1["Browse Product Catalog"]
        UC2["View Product Details"]
        UC3["Add Product to Cart"]
        UC4["Create Account (Register)"]
        UC5["Login"]
        
        UC6["Place Order (Checkout)"]
        UC7["Track Order Status"]
        UC8["Manage Profile"]
        
        UC9["View Analytics Dashboard"]
        UC10["Manage Products & Stock (CRUD)"]
        UC11["Manage Orders & Statuses"]
        UC12["View Customer List"]
    end

    Visiteur --> UC1
    Visiteur --> UC2
    Visiteur --> UC3
    Visiteur --> UC4
    Visiteur --> UC5

    Visiteur -.-> |"Authenticates and becomes"| Client

    Client --> UC1
    Client --> UC2
    Client --> UC3
    Client --> UC6
    Client --> UC7
    Client --> UC8

    Admin --> UC9
    Admin --> UC10
    Admin --> UC11
    Admin --> UC12
```

### 3. Application Architecture & Flow

* **Session & Authentication Management:** The application relies on native PHP sessions (`session_start()`). Upon login, the user's ID and role (`admin` or `user`) are stored in `$_SESSION`. Sensitive pages check these variables to grant or deny access, ensuring secure routing.
* **Secure Database Connection:** All database interactions use PDO (PHP Data Objects) with prepared statements (`$stmt = $conn->prepare()`). This architectural choice completely neutralizes SQL injection vulnerabilities. A Singleton pattern (`getPDO()`) in `config.php` ensures efficient resource management by maintaining a single active connection per request.
* **Modern Frontend Integration:** To avoid heavy traditional templates, the UI is built with **Tailwind CSS** via CDN for utility-first styling (customized in `tailwind.config.js`). It is augmented with **GSAP (GreenSock)** and **Anime.js** for scroll-triggered micro-animations, creating a dynamic, high-end feel without sacrificing loading speed.
* **Analytical Dashboard:** The `admin_dashboard.php` aggregates sales data dynamically through complex SQL queries (`SUM`, `COUNT`, `GROUP BY`) to calculate revenue, profit, and conversion rates. This data is fed into **Chart.js** to generate interactive visual graphs of sales trends over the past 30 days.

### 4. Technical Challenges & Solutions

1. **Challenge:** Securing customer credentials and protecting the database.
   **Solution:** Implemented PDO with prepared statements to thwart SQL injection, and utilized PHP's robust password hashing algorithms for secure credential storage.
   
2. **Challenge:** Creating an attractive, premium UI without bloating the page load times.
   **Solution:** Integrated Tailwind CSS for modular styling and used targeted GSAP animations to provide a dynamic experience with minimal performance overhead.
   
3. **Challenge:** Correctly associating a single order with multiple distinct products.
   **Solution:** Designed a relational database structure featuring a junction table (`order_items`) that establishes a Many-to-Many relationship between the `orders` and `produit` tables.

---

## 🎯 Conclusion (For "Rapport de Stage / Projet")
This project successfully demonstrates the application of modern web development principles, combining a robust backend architecture with a highly interactive, animated frontend. It covers all essential aspects of an e-commerce lifecycle, from product browsing and cart management to secure checkout and administrative oversight, making it a perfect showcase of full-stack web development skills.
