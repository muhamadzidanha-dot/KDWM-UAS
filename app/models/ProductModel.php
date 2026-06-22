<?php

require_once CORE_PATH . '/BaseModel.php';

/**
 * Model Product
 * Kompatibel: PHP 7.3+
 */
class ProductModel extends BaseModel
{
    /** @var string */
    protected $table = 'products';

    /**
     * @param  string $orderBy
     * @param  string $dir
     * @return array
     */
    public function all($orderBy = 'product_code', $dir = 'ASC')
    {
        $dir  = strtoupper($dir) === 'DESC' ? 'DESC' : 'ASC';
        $stmt = $this->db->query(
            "SELECT * FROM products ORDER BY {$orderBy} {$dir}"
        );
        return $stmt->fetchAll();
    }

    /**
     * @param  string $code
     * @return array|null
     */
    public function findByCode($code)
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM products WHERE product_code = :code LIMIT 1"
        );
        $stmt->execute([':code' => $code]);
        $row = $stmt->fetch();
        return $row ? $row : null;
    }

    /**
     * @param  string $code
     * @param  string $name
     * @param  float  $price
     * @param  int    $stock
     * @return bool
     */
    public function create($code, $name, $price, $stock)
    {
        $stmt = $this->db->prepare(
            "INSERT INTO products (product_code, product_name, price, stock)
             VALUES (:code, :name, :price, :stock)"
        );
        return $stmt->execute([
            ':code'  => $code,
            ':name'  => $name,
            ':price' => $price,
            ':stock' => (int)$stock,
        ]);
    }

    /**
     * @param  int    $id
     * @param  string $code
     * @param  string $name
     * @param  float  $price
     * @param  int    $stock
     * @return bool
     */
    public function updateProduct($id, $code, $name, $price, $stock)
    {
        $stmt = $this->db->prepare(
            "UPDATE products
             SET product_code=:code, product_name=:name, price=:price, stock=:stock
             WHERE id=:id"
        );
        return $stmt->execute([
            ':code'  => $code,
            ':name'  => $name,
            ':price' => $price,
            ':stock' => (int)$stock,
            ':id'    => (int)$id,
        ]);
    }

    /**
     * @param  int $id
     * @param  int $qty
     * @return bool
     */
public function reduceStock($id, $qty)
{
    $stmt = $this->db->prepare(
        "UPDATE products
         SET stock = stock - :qty1
         WHERE id = :id
         AND stock >= :qty2"
    );

    return $stmt->execute([
        ':qty1' => (int)$qty,
        ':qty2' => (int)$qty,
        ':id'   => (int)$id,
    ]);
}

    /**
     * @param  int $id
     * @param  int $qty
     * @return bool
     */
    public function restoreStock($id, $qty)
    {
        $stmt = $this->db->prepare(
            "UPDATE products SET stock = stock + :qty WHERE id = :id"
        );
        return $stmt->execute([':qty' => (int)$qty, ':id' => (int)$id]);
    }
}
