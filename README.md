☕ Coffee Shop – PHP MVC Project
A simple Coffee Shop web application built with PHP (MVC architecture), MySQL, and Bootstrap 5.
This project demonstrates user authentication, product listing, and a shopping cart system — all wrapped in a clean, responsive UI.

✨ Features
- 🛒 Product Catalog – Browse coffee products with images, descriptions, and prices
- 👤 User Authentication – Register, login, and logout with secure password hashing
- 🛍️ Shopping Cart – Add, remove, and clear items from your cart
- 🎨 Responsive Design – Styled with Bootstrap 5 (RTL support included)
- 🔑 Session Management – User sessions for authentication and cart persistence

🗂️ Project Structure
coffee-shop/
│
├── app/
│   ├── controllers/   # Controllers (Product, Auth, Cart, Home)
│   ├── models/        # Models (User, Product, CartItem)
│   └── views/         # Views (layout, auth, products, cart)
│
├── config/
│   └── database.php   # Database connection (PDO)
│
├── public/
│   ├── index.php      # Entry point & router
│   ├── css/           # Custom styles
│   └── images/        # Product images



⚙️ Installation
- Clone the repository:
git clone https://github.com/your-username/coffee-shop.git
cd coffee-shop
- Import the database:
- Create a MySQL database coffee_shop
- Run the SQL script in /database/schema.sql (or use the queries in README)
- Configure database credentials in config/database.php
- Start a local PHP server:
php -S localhost:8000 -t public
- Open in browser: http://localhost:8000


📄 License
This project is open-source under the MIT License.

