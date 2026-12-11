# ElectroMart – Electronics E-commerce Website

ElectroMart is a web-based electronics shopping project developed as a BCA academic project. It provides a customer-facing storefront for browsing electronics products and an admin area for managing the online store.

## Project Overview

Customers can explore electronic products, view product information, create an account, manage a shopping cart and wishlist, and proceed through the checkout flow. The admin side is intended for managing products, categories, and customer orders.

## Main Features

### Customer Side
- Browse electronics products and categories.
- Search for products.
- View product details, images, prices, and availability.
- Register and log in to an account.
- Add products to the shopping cart.
- Update product quantities and remove cart items.
- Add or remove products from the wishlist.
- Proceed through checkout and view order information.
- View billing or order confirmation information where implemented.

### Admin Side
- Admin login.
- Add, update, and delete products.
- Manage product categories.
- View and manage customer orders.
- Manage product and store information.

> **Note:** The exact features available depend on the current code in the project. Only describe a feature as active if it is implemented and working in your copy of ElectroMart.

## Technology Stack

| Part | Technology |
|---|---|
| Frontend | HTML5, CSS3, JavaScript |
| UI Framework | Bootstrap 5 |
| Backend | PHP |
| Database | MySQL |
| Local Server | Apache through XAMPP |
| Database Tool | phpMyAdmin |
| Code Editor | Visual Studio Code |

## Requirements

- Windows, Linux, or macOS
- XAMPP (Apache and MySQL)
- PHP version supported by your XAMPP installation
- MySQL
- A modern web browser (Google Chrome, Firefox, or Edge)
- Visual Studio Code (recommended)

## Installation and Setup

1. Install and open **XAMPP**.
2. Start the **Apache** and **MySQL** services.
3. Copy the ElectroMart project folder into XAMPP's `htdocs` directory.
4. Open phpMyAdmin in your browser: `http://localhost/phpmyadmin`.
5. Create the database using the database name configured in the project's PHP database connection file.
6. If the project includes an SQL export file, import that file into the database you created.
7. Open the database connection/configuration file in the project and confirm that the host, database name, username, and password match your local MySQL setup.
8. Open the project in your browser using the matching local URL, for example: `http://localhost/YourProjectFolder/`.

## Database

The project report describes relational MySQL data for the main e-commerce operations. The database may include tables such as:

- `users` – customer account details
- `admins` – administrator account details
- `categories` – product categories
- `products` – product information
- `orders` – customer orders
- `order_items` – products included in each order
- `payments` – payment records
- `wishlist` – saved products
- `reviews` or `product_reviews` – product ratings and reviews

The actual table names and columns should match the SQL file and PHP queries in the project.

## Project Sections

- Customer storefront
- Product catalog and product details
- Login and registration
- Shopping cart
- Wishlist
- Checkout and order information
- Admin panel
- MySQL database

## Important Notes

- Payment gateway integration should be described as a simulation unless a real payment provider has been connected.
- Do not add Node.js, Express.js, MongoDB, or React to the technology list for this PHP + MySQL version.
- Features such as live payment processing, real-time delivery integration, automated email/SMS notifications, or advanced analytics should only be listed if they are actually implemented.

## Academic Project

**Project Name:** ElectroMart  
**Project Type:** Electronics E-commerce Website  
**Programme:** Bachelor of Computer Applications (BCA)  
**Student:** Morichauhan Dhvanit  
**College:** Atmanand Saraswati Science College  

---

Made for the ElectroMart BCA project.
