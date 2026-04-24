-- Performance Optimization: Database Indexes
-- Run this after creating the schema to improve query performance.
-- These indexes speed up common queries without affecting data integrity.

USE online_book_store;

-- ─── Books Table Indexes ──────────────────────────────────────────────────────

-- Speed up search queries by title and author
CREATE INDEX IF NOT EXISTS idx_books_title ON books(title);
CREATE INDEX IF NOT EXISTS idx_books_author ON books(author);

-- Speed up sorting by creation date (used in homepage)
CREATE INDEX IF NOT EXISTS idx_books_created_at ON books(created_at DESC);

-- Composite index for search + sort operations
CREATE INDEX IF NOT EXISTS idx_books_search ON books(title, author, created_at DESC);

-- ─── Orders Table Indexes ─────────────────────────────────────────────────────

-- Speed up admin dashboard queries
CREATE INDEX IF NOT EXISTS idx_orders_status ON orders(status);
CREATE INDEX IF NOT EXISTS idx_orders_date ON orders(order_date DESC);

-- Speed up customer name search in admin panel
CREATE INDEX IF NOT EXISTS idx_orders_customer ON orders(customer_name);

-- Composite index for filtered + sorted queries
CREATE INDEX IF NOT EXISTS idx_orders_status_date ON orders(status, order_date DESC);

-- ─── Order Items Table Indexes ────────────────────────────────────────────────

-- Foreign key indexes (already exist via constraints, but explicit for clarity)
-- These speed up JOIN operations
CREATE INDEX IF NOT EXISTS idx_order_items_order_id ON order_items(order_id);
CREATE INDEX IF NOT EXISTS idx_order_items_book_id ON order_items(book_id);

-- ─── Performance Notes ────────────────────────────────────────────────────────
-- 
-- 1. Indexes speed up SELECT queries but slightly slow down INSERT/UPDATE/DELETE
-- 2. For this application, reads far outnumber writes, so indexes are beneficial
-- 3. MySQL automatically uses indexes when they improve query performance
-- 4. Monitor query performance with EXPLAIN to verify index usage
-- 5. Don't over-index — each index uses disk space and slows writes
--
-- To check if indexes are being used:
-- EXPLAIN SELECT * FROM books WHERE title LIKE '%search%' ORDER BY created_at DESC;
