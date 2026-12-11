# ⚡ ElectroMart - Modern MERN Stack E-Commerce Platform

A complete, full-stack **MERN (MongoDB, Express.js, React 18, Node.js)** e-commerce application converted from PHP/MySQL into a modern architecture with Bootstrap 5, custom CSS, RESTful APIs, JWT Authentication, and a dedicated Administration Portal.

---

## 🚀 Key Features

### 🛍️ Storefront (Customer Experience)
- **Home**: Hero banner with live sales badge, value propositions, featured products, about promo, company statistics counter, verified customer reviews carousel, FAQs, and newsletter subscription.
- **Catalog / Shop**: Search by keyword, multi-category filter, brand filter, price range slider/inputs, in-stock toggle, sorting (Newest, Price: Low/High, Rating, Discount), and responsive product grid.
- **Product Details**: High-res image gallery, discount tags, rating reviews, stock status, full descriptions, quantity stepper, add to cart, wishlist toggle, customer reviews list, and review submission form.
- **Cart & Checkout**: Persistent cart state, live shipping calculation with free shipping over ₹999, promo code discount simulation (`SALE10`, `ELECTRO500`), multi-step checkout (Cart ➔ Address ➔ Payment ➔ Success).
- **Payment Methods**: Cash On Delivery (COD), UPI / QR Code (Google Pay, PhonePe, Paytm), Credit/Debit Card, and Net Banking.
- **Customer Account**: Profile management, Edit Profile, Wishlist, Order history with live order status tracking (Pending ➔ Confirmed ➔ Processing ➔ Shipped ➔ Delivered), and printable invoice receipt.
- **About & Contact**: Company story, mission, values, contact cards, and interactive inquiry submission form.

### 🛡️ Admin Management Console
- **Admin Dashboard**: Real-time KPI summary (Total Revenue, Total Orders, Total Products, Total Customers, Order status breakdown, Top Selling, and Low Stock inventory alerts).
- **Product Management**: Full CRUD for products (name, category, brand, price, old price, discount, stock, description, image URL, featured toggle).
- **Category Management**: Add, edit, and delete product categories with Bootstrap icons and live product counts.
- **Order Management**: Filter orders by status, change status (Pending ➔ Processing ➔ Shipped ➔ Delivered / Cancelled), inspect customer addresses and order items.
- **Customer Directory**: Browse registered users, contact info, total order counts, and lifetime spend.
- **Reports & Analytics**: Sales revenue breakdown by payment channel (UPI, Card, COD, NetBanking) and monthly trends.
- **Store Settings**: Global configuration for store name, support email, phone, address, and free shipping minimum threshold.

---

## 🛠️ Tech Stack

- **Frontend**: React 18, Vite, React Router DOM v6, Bootstrap 5.3, Bootstrap Icons, Axios, Canvas Confetti, Custom CSS (Poppins font, gradients, glassmorphism, responsive utilities).
- **Backend**: Node.js, Express.js, MongoDB, Mongoose ODM, JSON Web Tokens (JWT), Bcrypt.js, Multer, Cors, Morgan, Dotenv.

---

## 🏁 Quick Start Guide

### Prerequisites
- [Node.js](https://nodejs.org/) (v16+ recommended)
- [MongoDB](https://www.mongodb.com/try/download/community) installed and running locally on `mongodb://127.0.0.1:27017` (or MongoDB Atlas URI).

---

### Step 1: Backend Setup & Database Seeding

1. Open a terminal and navigate to `server/`:
   ```bash
   cd server
   ```

2. Install dependencies:
   ```bash
   npm install
   ```

3. Ensure your MongoDB service is running, then run the database seeder to populate products, categories, reviews, and test accounts:
   ```bash
   npm run seed
   ```

4. Start the Express server:
   ```bash
   npm run dev
   # or
   npm start
   ```
   *The backend will run on `http://localhost:5000`.*

---

### Step 2: Frontend Setup

1. Open a second terminal and navigate to `client/`:
   ```bash
   cd client
   ```

2. Install dependencies:
   ```bash
   npm install
   ```

3. Start the Vite React development server:
   ```bash
   npm run dev
   ```
   *The frontend will run on `http://localhost:5173`.*

---

## 🔑 Default Test Accounts

| Role | Email | Password |
|---|---|---|
| **Super Admin** | `admin@electromart.com` | `admin123` |
| **Customer** | `user@electromart.com` | `user123` |
| **Customer 2** | `priya@gmail.com` | `user123` |

> 💡 *You can also click the **"Fill Demo Credentials"** button on the Login and Admin Login pages for instant one-click login.*

---

## 📡 API Endpoints Overview

### Authentication (`/api/auth`)
- `POST /api/auth/register` - Create customer account
- `POST /api/auth/login` - Login customer
- `POST /api/auth/admin-login` - Authenticate admin
- `GET /api/auth/me` - Get profile (Protected)
- `PUT /api/auth/profile` - Update profile & password (Protected)

### Products (`/api/products`)
- `GET /api/products` - Search, filter, sort & paginate products
- `GET /api/products/featured` - Get featured deals for homepage
- `GET /api/products/:id` - Get single product details & related items
- `POST /api/products` - Create product (Admin)
- `PUT /api/products/:id` - Update product (Admin)
- `DELETE /api/products/:id` - Delete product (Admin)

### Categories (`/api/categories`)
- `GET /api/categories` - List categories with product count
- `GET /api/categories/:id` - Single category details
- `POST /api/categories` - Create category (Admin)
- `PUT /api/categories/:id` - Update category (Admin)
- `DELETE /api/categories/:id` - Delete category (Admin)

### Orders (`/api/orders`)
- `POST /api/orders` - Place new order (Protected)
- `GET /api/orders/my-orders` - List logged in user's orders (Protected)
- `GET /api/orders/:id` - Order details & status (Protected)
- `PUT /api/orders/:id/cancel` - Cancel active order (Protected)
- `GET /api/orders` - List all orders (Admin)
- `PUT /api/orders/:id/status` - Update order & payment status (Admin)

### Wishlist (`/api/wishlist`)
- `GET /api/wishlist` - Get user wishlist (Protected)
- `POST /api/wishlist/toggle` - Add or remove product (Protected)
- `DELETE /api/wishlist/:productId` - Remove from wishlist (Protected)

### Reviews (`/api/reviews`)
- `GET /api/reviews/recent` - Latest verified reviews for homepage
- `GET /api/reviews/product/:productId` - Reviews for specific product
- `POST /api/reviews` - Submit product rating & review (Protected)

### Contact & Admin (`/api/contact`, `/api/admin`)
- `POST /api/contact` - Submit contact inquiry
- `GET /api/admin/dashboard-stats` - KPI statistics (Admin)
- `GET /api/admin/customers` - Customer list with spend analytics (Admin)
- `GET /api/admin/reports` - Sales breakdown by channel (Admin)
- `GET /api/admin/settings` - Store configuration
- `PUT /api/admin/settings` - Update store configuration (Admin)
