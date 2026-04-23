<?php
/**
 * Order Model
 * Handles persisting orders and order_items to the database.
 */

require_once __DIR__ . '/../config/database.php';

class Order
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    // ─── Read ─────────────────────────────────────────────────────────────────

    /**
     * Return all orders with their item count, newest first, with pagination and search.
     *
     * @return array{orders: array, total: int, pages: int}
     */
    public function getPaginated(int $page = 1, int $perPage = 20, string $search = ''): array
    {
        $offset = ($page - 1) * $perPage;
        $like   = '%' . $search . '%';

        // Count total matching orders
        $countSql = 'SELECT COUNT(*) FROM orders WHERE customer_name LIKE :s OR id LIKE :s2';
        $countStmt = $this->db->prepare($countSql);
        $countStmt->execute([':s' => $like, ':s2' => $like]);
        $total = (int)$countStmt->fetchColumn();

        // Fetch paginated orders
        $sql = 'SELECT o.id,
                    o.customer_name,
                    o.address,
                    o.total_price,
                    o.status,
                    o.order_date,
                    COUNT(oi.id) AS item_count
               FROM orders o
          LEFT JOIN order_items oi ON oi.order_id = o.id
              WHERE o.customer_name LIKE :s OR o.id LIKE :s2
           GROUP BY o.id
           ORDER BY o.order_date DESC
              LIMIT :limit OFFSET :offset';
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':s',      $like,    PDO::PARAM_STR);
        $stmt->bindValue(':s2',     $like,    PDO::PARAM_STR);
        $stmt->bindValue(':limit',  $perPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset,  PDO::PARAM_INT);
        $stmt->execute();

        return [
            'orders' => $stmt->fetchAll(),
            'total' => $total,
            'pages' => (int)ceil($total / $perPage),
        ];
    }

    /**
     * Return all orders with their item count, newest first.
     *
     * @return array<int, array>
     */
    public function getAll(): array
    {
        $stmt = $this->db->query(
            'SELECT o.id,
                    o.customer_name,
                    o.address,
                    o.total_price,
                    o.status,
                    o.order_date,
                    COUNT(oi.id) AS item_count
               FROM orders o
          LEFT JOIN order_items oi ON oi.order_id = o.id
           GROUP BY o.id
           ORDER BY o.order_date DESC'
        );
        return $stmt->fetchAll();
    }

    /**
     * Return a single order header by ID.
     */
    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT id, customer_name, address, total_price, status, order_date
               FROM orders
              WHERE id = :id'
        );
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    /**
     * Return the line items for a given order, joined with book title.
     *
     * @return array<int, array>
     */
    public function getItems(int $orderId): array
    {
        $stmt = $this->db->prepare(
            'SELECT oi.id,
                    oi.quantity,
                    oi.unit_price,
                    b.title,
                    b.author,
                    b.image
               FROM order_items oi
               JOIN books b ON b.id = oi.book_id
              WHERE oi.order_id = :order_id'
        );
        $stmt->execute([':order_id' => $orderId]);
        return $stmt->fetchAll();
    }

    // ─── Write ────────────────────────────────────────────────────────────────

    /**
     * Persist an order and its line items inside a single transaction.
     * Returns the new order ID on success.
     *
     * @param array<int, array> $cartItems  Items from Cart::getItems()
     */
    public function create(string $customerName, string $address, float $totalPrice, array $cartItems): int
    {
        $this->db->beginTransaction();

        try {
            // 1. Insert the order header.
            $stmt = $this->db->prepare(
                'INSERT INTO orders (customer_name, address, total_price, status, order_date)
                 VALUES (:name, :address, :total, :status, NOW())'
            );
            $stmt->execute([
                ':name'    => $customerName,
                ':address' => $address,
                ':total'   => $totalPrice,
                ':status'  => 'pending',
            ]);
            $orderId = (int)$this->db->lastInsertId();

            // 2. Insert one row per cart item.
            $itemStmt = $this->db->prepare(
                'INSERT INTO order_items (order_id, book_id, quantity, unit_price)
                 VALUES (:order_id, :book_id, :quantity, :unit_price)'
            );
            foreach ($cartItems as $item) {
                $itemStmt->execute([
                    ':order_id'   => $orderId,
                    ':book_id'    => $item['id'],
                    ':quantity'   => $item['quantity'],
                    ':unit_price' => $item['price'],   // snapshot price at purchase time
                ]);
            }

            $this->db->commit();
            return $orderId;

        } catch (PDOException $e) {
            $this->db->rollBack();
            error_log('[Order] Transaction failed: ' . $e->getMessage());
            throw new RuntimeException('Could not save your order. Please try again.');
        }
    }

    /**
     * Update the status of an order (admin use).
     */
    public function updateStatus(int $id, string $status): bool
    {
        $allowed = ['pending', 'confirmed', 'cancelled'];
        if (!in_array($status, $allowed, true)) {
            return false;
        }
        $stmt = $this->db->prepare('UPDATE orders SET status = :status WHERE id = :id');
        $stmt->execute([':status' => $status, ':id' => $id]);
        return $stmt->rowCount() > 0;
    }

    /**
     * Return total number of orders.
     */
    public function count(): int
    {
        return (int)$this->db->query('SELECT COUNT(*) FROM orders')->fetchColumn();
    }

    /**
     * Return total revenue across all confirmed/pending orders.
     */
    public function totalRevenue(): float
    {
        $stmt = $this->db->query(
            "SELECT COALESCE(SUM(total_price), 0) FROM orders WHERE status != 'cancelled'"
        );
        return (float)$stmt->fetchColumn();
    }
}