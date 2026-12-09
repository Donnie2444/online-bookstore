<div align="center">

# 📚 Online Bookstore Management System

**A full-stack database web app for running a small bookstore: books, authors, publishers, customers, orders and sales reports, all backed by a normalized MySQL database.**

![PHP](https://img.shields.io/badge/PHP-8.x-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-MariaDB-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![HTML5](https://img.shields.io/badge/HTML5-E34F26?style=for-the-badge&logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-1572B6?style=for-the-badge&logo=css3&logoColor=white)
![XAMPP](https://img.shields.io/badge/XAMPP-FB7A24?style=for-the-badge&logo=xampp&logoColor=white)

*DBMS course project · University of Messina*

<img src="screenshots/dashboard.png" alt="Dashboard" width="850">

</div>

---

## ✨ What it does

Staff log in and manage the whole store from one dashboard:

| Module | What you can do |
|---|---|
| 📖 **Books** | Add, edit, search and delete books, each linked to a publisher, one or more authors and one or more categories |
| 👤 **Customers** | Keep customer records with contact details |
| 🛒 **Orders** | Place orders for customers. **Stock is updated automatically**, and orders that exceed available stock are rejected |
| ✍️ **Authors** | Manage the authors linked to books |
| 🏷️ **Categories** | Group books by genre or subject |
| 🏢 **Publishers** | Manage publishers and their contact emails |
| 📊 **Sales Report** | See total orders, items sold, revenue, recent orders and best-selling books |
| 🔐 **Accounts** | Register and log in, with hashed passwords and protected pages |

## 📸 Screenshots

<table>
  <tr>
    <td align="center"><b>Sales report</b><br><img src="screenshots/report.png" width="420"></td>
    <td align="center"><b>Book catalogue</b><br><img src="screenshots/books.png" width="420"></td>
  </tr>
  <tr>
    <td align="center"><b>Adding a book</b><br><img src="screenshots/book_form.png" width="420"></td>
    <td align="center"><b>Orders</b><br><img src="screenshots/orders.png" width="420"></td>
  </tr>
</table>

## 🗄️ Database design

The project goes from an **E-R schema** to a **relational schema** to a working **MySQL** database. It has seven entities and three junction tables, and the design is normalized to **3NF / BCNF**.

```mermaid
erDiagram
    PUBLISHER ||--o{ BOOK : publishes
    BOOK ||--o{ BOOK_AUTHOR : "written by"
    AUTHOR ||--o{ BOOK_AUTHOR : writes
    BOOK ||--o{ BOOK_CATEGORY : "belongs to"
    CATEGORY ||--o{ BOOK_CATEGORY : contains
    CUSTOMER ||--o{ ORDERS : places
    ORDERS ||--|{ ORDER_ITEM : contains
    BOOK ||--o{ ORDER_ITEM : "appears in"

    BOOK {
        int book_id PK
        varchar title
        varchar isbn UK
        decimal price
        int stock_qty
        int publish_year
        int publisher_id FK
    }
    ORDERS {
        int order_id PK
        int customer_id FK
        datetime order_date
    }
    ORDER_ITEM {
        int order_id PK,FK
        int book_id PK,FK
        int quantity
        decimal unit_price
    }
    CUSTOMER {
        int customer_id PK
        varchar full_name
        varchar email UK
    }
    AUTHOR {
        int author_id PK
        varchar author_name
    }
    CATEGORY {
        int category_id PK
        varchar category_name
    }
    PUBLISHER {
        int publisher_id PK
        varchar publisher_name
    }
```

**Relationships covered**
- **One-to-many:** Publisher → Book, Customer → Order
- **Many-to-many:** Book ↔ Author, Book ↔ Category, Order ↔ Book (via `ORDER_ITEM`, which also stores `quantity` and `unit_price` at the time of sale)

## 🛡️ Under the hood

- **Prepared statements** (`mysqli_prepare`) throughout, which protects against SQL injection
- **Password hashing** with `password_hash()` / `password_verify()`
- **Output escaping** with `htmlspecialchars()`, which protects against XSS
- **Session-based auth guard** on every module page
- **Foreign keys** that enforce referential integrity, so a book that is still referenced by an order can't be deleted
- **Stock consistency:** creating, editing or deleting an order adjusts `stock_qty` to match

## 🚀 Getting started

### Requirements
[XAMPP](https://www.apachefriends.org/) (Apache + PHP 8 + MySQL/MariaDB), or any PHP 8 + MySQL setup.

### Setup

1. **Clone** into your web root:
   ```bash
   cd C:\xampp\htdocs
   git clone https://github.com/Donnie2444/online-bookstore.git bookstore
   ```
2. **Import the database.** In phpMyAdmin, import `database/online_bookstore.sql`. It creates the `online_bookstore` database with sample books, authors and customers.
3. **Check the port.** The app connects to MySQL on port **3307**. If yours uses **3306**, change `$dbport` in `includes/conn_inc.php`.
4. **Create the admin account** by opening http://localhost/bookstore/create_admin.php
   > Username `admin` · Password `admin123`. Delete `create_admin.php` afterwards.
5. **Open the app** at http://localhost/bookstore/ 🎉

## 📁 Project structure

```
bookstore/
├── index.php, login.php, register.php, dashboard.php, logout.php
├── includes/        # DB connection + auth guard
├── books/           # Book CRUD + search
├── customers/       # Customer CRUD + search
├── orders/          # Order creation, editing, search
├── authors/         # Author CRUD + search
├── categories/      # Category CRUD + search
├── publishers/      # Publisher CRUD + search
├── reports/         # Sales report
├── css/style.css    # All styling
├── database/        # Schema + sample data (online_bookstore.sql)
└── docs/            # Project report and validation report
```

## 📄 Documentation

The `docs/` folder contains the written project report (E-R model, relational schema, normalization) and the validation report.

## 👤 Author

**Adonay Samson Gebrewold**, Computer Science student at the University of Messina

[![LinkedIn](https://img.shields.io/badge/LinkedIn-0A66C2?style=flat&logo=linkedin&logoColor=white)](https://www.linkedin.com/in/adonay-gebrewold-065b392b0)
[![GitHub](https://img.shields.io/badge/GitHub-Donnie2444-181717?style=flat&logo=github)](https://github.com/Donnie2444)

---

<div align="center">⭐ If you found this project useful, consider giving it a star!</div>
