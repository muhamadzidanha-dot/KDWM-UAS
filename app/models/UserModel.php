<?php

require_once CORE_PATH . '/BaseModel.php';

/**
 * Model User
 *
 * Bertanggung jawab atas semua operasi data user di tabel `users`.
 * Kompatibel: PHP 7.3+
 */
class UserModel extends BaseModel
{
    /** @var string */
    protected $table = 'users';

    /**
     * Cari user berdasarkan email.
     * @param  string $email
     * @return array|null
     */
    public function findByEmail($email)
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM users WHERE email = :email LIMIT 1"
        );
        $stmt->execute([':email' => $email]);
        $row = $stmt->fetch();
        return $row ? $row : null;
    }

    /**
     * Tambah user baru.
     * @param  string $name
     * @param  string $email
     * @param  string $password
     * @param  string $role
     * @return bool
     */
    public function create($name, $email, $password, $role)
    {
        $stmt = $this->db->prepare(
            "INSERT INTO users (name, email, password, role)
             VALUES (:name, :email, :password, :role)"
        );
        return $stmt->execute([
            ':name'     => $name,
            ':email'    => $email,
            ':password' => password_hash($password, PASSWORD_BCRYPT),
            ':role'     => $role,
        ]);
    }

    /**
     * Update data user.
     * @param  int    $id
     * @param  string $name
     * @param  string $email
     * @param  string $role
     * @param  string $password
     * @return bool
     */
    public function updateUser($id, $name, $email, $role, $password = '')
    {
        if (!empty($password)) {
            $stmt = $this->db->prepare(
                "UPDATE users SET name=:name, email=:email, role=:role, password=:password
                 WHERE id=:id"
            );
            return $stmt->execute([
                ':name'     => $name,
                ':email'    => $email,
                ':role'     => $role,
                ':password' => password_hash($password, PASSWORD_BCRYPT),
                ':id'       => (int)$id,
            ]);
        }

        $stmt = $this->db->prepare(
            "UPDATE users SET name=:name, email=:email, role=:role WHERE id=:id"
        );
        return $stmt->execute([
            ':name'  => $name,
            ':email' => $email,
            ':role'  => $role,
            ':id'    => (int)$id,
        ]);
    }

    /**
     * Ambil semua user dengan role 'sales'.
     * @return array
     */
    public function getSalesPeople()
    {
        $stmt = $this->db->query(
            "SELECT id, name FROM users WHERE role = 'sales' ORDER BY name"
        );
        return $stmt->fetchAll();
    }
}
