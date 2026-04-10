 Smart Retail System - Report (Analysis, Design, Implementation)

 Question 1 — Analysis Phase
 1.1 Data Flow Diagrams (DFD)
- Context: External actors: Customer, Sales Associate, Inventory Manager, Payment Processor.
- Main processes: Customer Registration, Product Browsing, Order Processing, Inventory Update, Payment Handling.
- Data stores: Users, Products, Orders, Order_Items.


1.2 Use Case Models
Actors and main use cases:
- Customer: Register, Login, Browse Products, Add to Cart, Checkout, View Order.
- Sales Associate: Manage Products, View Orders.
- Inventory Manager: Update Stock.
- Payment Processor: Process Payment.

 1.3 Communication Diagrams
- Product Catalogue <-> Order Management: product IDs and stock checks upon order placement.
- Order Management <-> Payment Processor: sends total and receives confirmation.
- Order Management -> Inventory: reduces stock.

 1.4 Activity Diagrams
- Checkout activity: Validate login -> Validate stock -> Create order -> Insert order items -> Reduce stock -> Confirm order.

 Question 2 — System Design
2.1 Three Levels of Design
 High-Level Design (HLD)
- Web client (browser) -> PHP application (presentation & business logic) -> MySQL DB.
- Java utility is optional for offline order analysis.

 Mid-Level Design (MLD)
- Product catalogue module queries `products` table.
- Order management creates records in `orders` and `order_items`.
- Authentication uses `users` table with hashed passwords.

 Low-Level Design (LLD)
- users(id,fullname,email,password,created_at)
- products(id,name,description,price,stock)
- orders(id,user_id,total,created_at)
- order_items(id,order_id,product_id,quantity,price)

 2.2 User Interface Development
- Simple responsive UI built with HTML/CSS in `assets/style.css`.
- Forms: register, login, product listing with quantity controls.

 2.3 Database Structuring
- Normalized schema (3NF): separate tables for users, products, orders, and order_items.
- Indexes: primary keys and FK constraints. For large scale, add indexes on products(name) and orders(user_id).

 Question 3 — Practical Implementation
 3.1 Data Storage with MySQL
- `db.sql` creates database and four tables; includes sample products.

 3.2 HTML Forms
- `register.php` and `login.php` provide forms with basic server-side validation and HTML5 types.

 3.3 Form Handling with PHP
- `checkout.php` accepts JSON payload and performs transactional insertion to `orders` and `order_items`.
- Uses prepared statements and `password_hash` for passwords.

 3.4 Enhancing UX with JavaScript
- `assets/cart.js` manages cart client-side, dynamic totals, and sends checkout via fetch API.

 Question 4 — Security Measures
- Passwords hashed with `password_hash`.
- Prepared statements used for DB inserts/queries to mitigate SQL injection.
- Basic server-side validation and client-side checks.
- For production: use HTTPS, CSRF tokens, stronger input sanitisation, and payment gateway integration.

 Question 5 — Validation and Testing
- Scenario tests included in `report`: register/login, add to cart, checkout.
- Manual test: Create test user, place order, verify `orders` and `order_items` records and product stock decrement.

 Question 6 — User Manual
See `user_manual.doc` for step-by-step instructions and screenshots 

