<?php

require_once CORE_PATH . '/BaseModel.php';

/**
 * Model SalesOrder
 * Kompatibel: PHP 7.3+
 */
class SalesOrderModel extends BaseModel
{
    /** @var string */
    protected $table = 'sales_orders';

    // ─── Transaction Helpers ─────────────────────────────────

    public function beginTransaction() { $this->db->beginTransaction(); }
    public function commit()           { $this->db->commit(); }
    public function rollBack()         { $this->db->rollBack(); }

    /**
     * Ambil semua order beserta nama customer dan sales.
     * @return array
     */
    public function getAllWithDetails()
    {
        $stmt = $this->db->query(
            "SELECT so.*, c.customer_name, u.name AS sales_name
             FROM sales_orders so
             JOIN customers c ON so.customer_id = c.id
             JOIN users u     ON so.sales_id    = u.id
             ORDER BY so.id DESC"
        );
        return $stmt->fetchAll();
    }

    /**
     * Ambil order milik satu sales tertentu.
     * @param  int $salesId
     * @return array
     */
    public function getBySalesId($salesId)
    {
        $stmt = $this->db->prepare(
            "SELECT so.*, c.customer_name, u.name AS sales_name
             FROM sales_orders so
             JOIN customers c ON so.customer_id = c.id
             JOIN users u     ON so.sales_id    = u.id
             WHERE so.sales_id = :sales_id
             ORDER BY so.id DESC"
        );
        $stmt->execute([':sales_id' => (int)$salesId]);
        return $stmt->fetchAll();
    }

    /**
     * Ambil satu order lengkap berdasarkan ID.
     * @param  int $id
     * @return array|null
     */
    public function findWithDetails($id)
    {
        $stmt = $this->db->prepare(
            "SELECT so.*, c.customer_name, c.address, c.phone,
                    u.name AS sales_name
             FROM sales_orders so
             JOIN customers c ON so.customer_id = c.id
             JOIN users u     ON so.sales_id    = u.id
             WHERE so.id = :id
             LIMIT 1"
        );
        $stmt->execute([':id' => (int)$id]);
        $row = $stmt->fetch();
        return $row ? $row : null;
    }

    /**
     * Buat sales order baru. Kembalikan ID yang baru dibuat.
     * @param  int    $customerId
     * @param  int    $salesId
     * @param  float  $total
     * @param  string $status
     * @return int
     */
    public function create($customerId, $salesId, $total, $status = 'draft')
    {
        $stmt = $this->db->prepare(
            "INSERT INTO sales_orders (customer_id, sales_id, order_date, total, status)
             VALUES (:customer_id, :sales_id, CURDATE(), :total, :status)"
        );
        $stmt->execute([
            ':customer_id' => (int)$customerId,
            ':sales_id'    => (int)$salesId,
            ':total'       => $total,
            ':status'      => $status,
        ]);
        return (int)$this->db->lastInsertId();
    }

    /**
     * Update status order.
     * @param  int    $id
     * @param  string $status
     * @return bool
     */
    public function updateStatus($id, $status)
    {
        $allowed = ['draft', 'dikirim', 'selesai', 'dibatalkan'];
        if (!in_array($status, $allowed, true)) {
            return false;
        }

        $stmt = $this->db->prepare(
            "UPDATE sales_orders SET status = :status WHERE id = :id"
        );
        return $stmt->execute([':status' => $status, ':id' => (int)$id]);
    }

    // ─── Laporan ─────────────────────────────────────────────

    /**
     * @param  string|null $start
     * @param  string|null $end
     * @return array
     */
    public function reportBySales($start, $end)
    {
        $where  = $this->buildDateWhere($start, $end, 'so');
        $params = $this->buildDateParams($start, $end);

        $stmt = $this->db->prepare(
            "SELECT u.name AS sales_name, COUNT(so.id) AS total_order,
                    SUM(so.total) AS total_penjualan
             FROM sales_orders so
             JOIN users u ON so.sales_id = u.id
             {$where}
             GROUP BY u.id
             ORDER BY total_penjualan DESC"
        );
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /**
     * @param  string|null $start
     * @param  string|null $end
     * @return array
     */
    public function reportByProduct($start, $end)
    {
        $where  = $this->buildDateWhere($start, $end, 'so');
        $params = $this->buildDateParams($start, $end);

        $stmt = $this->db->prepare(
            "SELECT p.product_name, p.product_code,
                    SUM(sod.qty) AS total_qty,
                    SUM(sod.subtotal) AS total_penjualan
             FROM sales_order_details sod
             JOIN products p      ON sod.product_id      = p.id
             JOIN sales_orders so ON sod.sales_order_id  = so.id
             {$where}
             GROUP BY p.id
             ORDER BY total_penjualan DESC"
        );
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /**
     * @param  string|null $start
     * @param  string|null $end
     * @return array
     */
    public function reportAllOrders($start, $end)
    {
        $where  = $this->buildDateWhere($start, $end, 'so');
        $params = $this->buildDateParams($start, $end);

        $stmt = $this->db->prepare(
            "SELECT so.*, c.customer_name, u.name AS sales_name
             FROM sales_orders so
             JOIN customers c ON so.customer_id = c.id
             JOIN users u     ON so.sales_id    = u.id
             {$where}
             ORDER BY so.order_date DESC"
        );
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    // ─── Private Helpers ─────────────────────────────────────

    private function buildDateWhere($start, $end, $alias)
    {
        if (!empty($start) && !empty($end)) {
            return "WHERE {$alias}.order_date BETWEEN :start AND :end";
        }
        return '';
    }

    private function buildDateParams($start, $end)
    {
        if (!empty($start) && !empty($end)) {
            return [':start' => $start, ':end' => $end];
        }
        return [];
    }
}
