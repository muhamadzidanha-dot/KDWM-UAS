<?php

require_once CORE_PATH . '/BaseModel.php';

/**
 * Model SalesOrderDetail
 * Kompatibel: PHP 7.3+
 */
class SalesOrderDetailModel extends BaseModel
{
    /** @var string */
    protected $table = 'sales_order_details';

    /**
     * @param  int   $orderId
     * @param  int   $productId
     * @param  int   $qty
     * @param  float $subtotal
     * @return bool
     */
    public function create($orderId, $productId, $qty, $subtotal)
    {
        $stmt = $this->db->prepare(
            "INSERT INTO sales_order_details (sales_order_id, product_id, qty, subtotal)
             VALUES (:order_id, :product_id, :qty, :subtotal)"
        );
        return $stmt->execute([
            ':order_id'   => (int)$orderId,
            ':product_id' => (int)$productId,
            ':qty'        => (int)$qty,
            ':subtotal'   => $subtotal,
        ]);
    }

    /**
     * @param  int $orderId
     * @return array
     */
    public function getByOrderId($orderId)
    {
        $stmt = $this->db->prepare(
            "SELECT sod.*, p.product_name, p.product_code, p.price AS unit_price
             FROM sales_order_details sod
             JOIN products p ON sod.product_id = p.id
             WHERE sod.sales_order_id = :order_id"
        );
        $stmt->execute([':order_id' => (int)$orderId]);
        return $stmt->fetchAll();
    }

    /**
     * @param  int $orderId
     * @return bool
     */
    public function deleteByOrderId($orderId)
    {
        $stmt = $this->db->prepare(
            "DELETE FROM sales_order_details WHERE sales_order_id = :order_id"
        );
        return $stmt->execute([':order_id' => (int)$orderId]);
    }
}
