-- Online Book Store — Database Schema
-- Run this in your MySQL client to create all required tables.
-- Compatible with MySQL 8.0+ / MariaDB 10.4+

CREATE DATABASE IF NOT EXISTS online_book_store
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE online_book_store;

-- ─── Books ────────────────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS books (
    id          INT UNSIGNED    NOT NULL AUTO_INCREMENT,
    title       VARCHAR(255)    NOT NULL,
    author      VARCHAR(255)    NOT NULL,
    price       DECIMAL(10, 2)  NOT NULL,
    image       VARCHAR(255)    DEFAULT NULL,
    description TEXT            DEFAULT NULL,
    created_at  DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ─── Orders ───────────────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS orders (
    id            INT UNSIGNED    NOT NULL AUTO_INCREMENT,
    customer_name VARCHAR(150)    NOT NULL,
    address       TEXT            NOT NULL,
    total_price   DECIMAL(10, 2)  NOT NULL,
    status        ENUM('pending','confirmed','cancelled') NOT NULL DEFAULT 'pending',
    order_date    DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ─── Order Items ──────────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS order_items (
    id          INT UNSIGNED    NOT NULL AUTO_INCREMENT,
    order_id    INT UNSIGNED    NOT NULL,
    book_id     INT UNSIGNED    NOT NULL,
    quantity    INT UNSIGNED    NOT NULL,
    unit_price  DECIMAL(10, 2)  NOT NULL,
    PRIMARY KEY (id),
    CONSTRAINT fk_order_items_order FOREIGN KEY (order_id) REFERENCES orders (id) ON DELETE CASCADE,
    CONSTRAINT fk_order_items_book  FOREIGN KEY (book_id)  REFERENCES books  (id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
