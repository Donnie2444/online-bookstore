CREATE DATABASE IF NOT EXISTS online_bookstore CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE online_bookstore;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS order_item;
DROP TABLE IF EXISTS orders;
DROP TABLE IF EXISTS book_category;
DROP TABLE IF EXISTS book_author;
DROP TABLE IF EXISTS book;
DROP TABLE IF EXISTS customer;
DROP TABLE IF EXISTS author;
DROP TABLE IF EXISTS category;
DROP TABLE IF EXISTS publisher;
DROP TABLE IF EXISTS users;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    role VARCHAR(30) NOT NULL DEFAULT 'staff'
) ENGINE=InnoDB;

CREATE TABLE publisher (
    publisher_id INT AUTO_INCREMENT PRIMARY KEY,
    publisher_name VARCHAR(100) NOT NULL UNIQUE,
    contact_email VARCHAR(120)
) ENGINE=InnoDB;

CREATE TABLE author (
    author_id INT AUTO_INCREMENT PRIMARY KEY,
    author_name VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE category (
    category_id INT AUTO_INCREMENT PRIMARY KEY,
    category_name VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE customer (
    customer_id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(120) UNIQUE,
    phone VARCHAR(30),
    address VARCHAR(255)
) ENGINE=InnoDB;

CREATE TABLE book (
    book_id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    isbn VARCHAR(40) NOT NULL UNIQUE,
    price DECIMAL(10,2) NOT NULL,
    stock_qty INT NOT NULL DEFAULT 0,
    publish_year INT NOT NULL,
    publisher_id INT NOT NULL,
    FOREIGN KEY (publisher_id) REFERENCES publisher(publisher_id)
) ENGINE=InnoDB;

CREATE TABLE book_author (
    book_id INT NOT NULL,
    author_id INT NOT NULL,
    PRIMARY KEY (book_id, author_id),
    FOREIGN KEY (book_id) REFERENCES book(book_id),
    FOREIGN KEY (author_id) REFERENCES author(author_id)
) ENGINE=InnoDB;

CREATE TABLE book_category (
    book_id INT NOT NULL,
    category_id INT NOT NULL,
    PRIMARY KEY (book_id, category_id),
    FOREIGN KEY (book_id) REFERENCES book(book_id),
    FOREIGN KEY (category_id) REFERENCES category(category_id)
) ENGINE=InnoDB;

CREATE TABLE orders (
    order_id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT NOT NULL,
    order_date DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES customer(customer_id)
) ENGINE=InnoDB;

CREATE TABLE order_item (
    order_id INT NOT NULL,
    book_id INT NOT NULL,
    quantity INT NOT NULL,
    unit_price DECIMAL(10,2) NOT NULL,
    PRIMARY KEY (order_id, book_id),
    FOREIGN KEY (order_id) REFERENCES orders(order_id),
    FOREIGN KEY (book_id) REFERENCES book(book_id)
) ENGINE=InnoDB;

INSERT INTO publisher (publisher_name, contact_email) VALUES
('Penguin Random House', 'contact@penguin.com'),
('HarperCollins', 'info@harpercollins.com'),
('O''Reilly Media', 'support@oreilly.com'),
('Pearson', 'info@pearson.com');

INSERT INTO author (author_name) VALUES
('George R. R. Martin'),
('J. R. R. Tolkien'),
('J. K. Rowling'),
('James Clear'),
('Robert C. Martin'),
('Thomas H. Cormen');

INSERT INTO category (category_name) VALUES
('Fantasy'),
('Self Help'),
('Computer Science'),
('Programming'),
('Algorithms'),
('Database');

INSERT INTO customer (full_name, email, phone, address) VALUES
('Adonay Samson', 'adonay@example.com', '111111111', 'Messina'),
('Maria Rossi', 'maria@example.com', '222222222', 'Rome'),
('John Smith', 'john@example.com', '333333333', 'London');

INSERT INTO book (title, isbn, price, stock_qty, publish_year, publisher_id) VALUES
('A Game of Thrones', '9780553103540', 20.00, 10, 1996, 1),
('The Hobbit', '9780261102217', 15.00, 12, 1937, 2),
('Harry Potter and the Philosopher''s Stone', '9780747532699', 18.50, 8, 1997, 2),
('Atomic Habits', '9780735211292', 22.00, 15, 2018, 1),
('Clean Code', '9780132350884', 35.00, 6, 2008, 3),
('Introduction to Algorithms', '9780262033848', 55.00, 5, 2009, 4);

INSERT INTO book_author (book_id, author_id) VALUES
(1, 1),
(2, 2),
(3, 3),
(4, 4),
(5, 5),
(6, 6);

INSERT INTO book_category (book_id, category_id) VALUES
(1, 1),
(2, 1),
(3, 1),
(4, 2),
(5, 4),
(5, 3),
(6, 5),
(6, 3);
