# 🛒 PHP eCommerce System

A modern, responsive, and feature-rich eCommerce platform built with PHP and Vanilla CSS. This project follows the MVC (Model-View-Controller) architecture and provides a comprehensive solution for online retail, including both customer-facing storefront and administrative management.

## ✨ Features

### 🛍️ Customer-Facing Storefront

- **Responsive Design**: Fully optimized for Desktop, Tablet, and Mobile devices.
- **Product Catalog**: Browse products by categories with detailed views.
- **Shopping Cart**: Dynamic cart management (add, update, remove items).
- **Secure Checkout**: Streamlined checkout process for order placement.
- **User Authentication**: Secure login, registration, and password recovery.
- **Order History**: Customers can view and track their previous orders.

### 🛠️ Administrative Dashboard

- **Dashboard Overview**: Quick stats on orders, customers, and revenue.
- **Product Management**: Complete CRUD functionality for managing products including image uploads.
- **Category Management**: Organize products into manageable categories.
- **Order Management**: Track and update order statuses (Pending, Processing, Completed, Cancelled).
- **Customer Management**: View and manage registered customer accounts.

## 🚀 Tech Stack

- **Backend**: PHP 8.0+
- **Frontend**: Vanilla CSS, JavaScript
- **Icons**: [Feather Icons](https://feathericons.com/)
- **Typography**: [Google Fonts (Inter, Outfit)](https://fonts.google.com/)
- **Database**: MySQL
- **Dependencies**:
  - `vlucas/phpdotenv`: For environment variable management.
  - `phpmailer/phpmailer`: For sending emails.

## 🛠️ Installation & Setup

### Prerequisites

- PHP 8.0 or higher
- Composer
- MySQL Database
- A local server environment (like XAMPP, Laragon, or PHP's built-in server)

### Steps

1. **Clone the repository**:

   ```bash
   git clone <repository-url>
   cd ecommerce
   ```

2. **Install Dependencies**:

   ```bash
   composer install
   ```

3. **Environment Configuration**:
   - Copy `.env.example` to `.env`:
     ```bash
     cp .env.example .env
     ```
   - Update the configuration values in `.env` (Database credentials, App URL, etc.).

4. **Database Setup**:
   - Create a new MySQL database (default name: `ecommerce_db`).
   - Import the schema:
     - Using command line: `php database/migrate.php`
     - OR Import `database/schema.sql` manually via phpMyAdmin.

5. **Start the Application**:
   - You can use the built-in PHP server:
     ```bash
     composer start
     ```
   - Or access it via your local server (e.g., `http://localhost/ecommerce/public`).

## 📂 Project Structure

- `app/`: Core application logic (Controllers, Models, Views, Helpers).
- `config/`: Configuration files for the app and database.
- `database/`: Database migrations and schema files.
- `public/`: Document root containing `index.php` and static assets (CSS, JS, Images).
- `routes/`: Application routing definitions.

## 📄 License

This project is open-source and available under the [MIT License](LICENSE).
