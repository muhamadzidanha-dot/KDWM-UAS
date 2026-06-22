<?php

require_once CORE_PATH . '/BaseModel.php';

/**
 * Model Customer
 * Kompatibel: PHP 7.3+
 */
class CustomerModel extends BaseModel
{
    /** @var string */
    protected $table = 'customers';

    /**
     * @param  string $name
     * @param  string $address
     * @param  string $phone
     * @return bool
     */
    public function create($name, $address, $phone)
    {
        $stmt = $this->db->prepare(
            "INSERT INTO customers (customer_name, address, phone)
             VALUES (:name, :address, :phone)"
        );
        return $stmt->execute([
            ':name'    => $name,
            ':address' => $address,
            ':phone'   => $phone,
        ]);
    }

    /**
     * @param  int    $id
     * @param  string $name
     * @param  string $address
     * @param  string $phone
     * @return bool
     */
    public function updateCustomer($id, $name, $address, $phone)
    {
        $stmt = $this->db->prepare(
            "UPDATE customers
             SET customer_name=:name, address=:address, phone=:phone
             WHERE id=:id"
        );
        return $stmt->execute([
            ':name'    => $name,
            ':address' => $address,
            ':phone'   => $phone,
            ':id'      => (int)$id,
        ]);
    }
}
