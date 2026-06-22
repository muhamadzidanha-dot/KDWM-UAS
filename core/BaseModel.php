<?php

/**
 * Core BaseModel
 *
 * Semua Model mewarisi kelas ini.
 * Menyediakan koneksi PDO dan helper CRUD generik.
 *
 * Konsep OOP yang diterapkan:
 * - Inheritance  : setiap Model extends BaseModel
 * - Encapsulation: $db dan $table bersifat protected
 * - Abstraction  : menyembunyikan detail PDO dari subclass
 *
 * Kompatibel: PHP 7.3+
 */
abstract class BaseModel
{
    /** @var PDO */
    public $db;

    /** @var string */
    protected $table = '';

    public function __construct()
    {
        require_once CORE_PATH . '/Database.php';
        $this->db = Database::getInstance();
    }

    // ─── CRUD Helpers ────────────────────────────────────────

    /**
     * Ambil semua baris dari tabel.
     * @return array
     */
    public function all($orderBy = 'id', $dir = 'ASC')
    {
        $dir  = strtoupper($dir) === 'DESC' ? 'DESC' : 'ASC';
        $stmt = $this->db->query(
            "SELECT * FROM `{$this->table}` ORDER BY `{$orderBy}` {$dir}"
        );
        return $stmt->fetchAll();
    }

    /**
     * Cari baris berdasarkan primary key.
     * @param  int $id
     * @return array|null
     */
    public function find($id)
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM `{$this->table}` WHERE id = :id LIMIT 1"
        );
        $stmt->execute([':id' => (int)$id]);
        $row = $stmt->fetch();
        return $row ? $row : null;
    }

    /**
     * Hapus baris berdasarkan ID.
     * @param  int $id
     * @return bool
     */
    public function deleteById($id)
    {
        $stmt = $this->db->prepare(
            "DELETE FROM `{$this->table}` WHERE id = :id"
        );
        return $stmt->execute([':id' => (int)$id]);
    }

    /**
     * Hitung total baris.
     * @return int
     */
    public function count()
    {
        $stmt = $this->db->query(
            "SELECT COUNT(*) as total FROM `{$this->table}`"
        );
        return (int)$stmt->fetch()['total'];
    }

    /**
     * Dapatkan last insert ID.
     * @return int
     */
    public function lastInsertId()
    {
        return (int)$this->db->lastInsertId();
    }

    // ─── Transaction Helpers ─────────────────────────────────

    public function beginTransaction() { $this->db->beginTransaction(); }
    public function commit()           { $this->db->commit(); }
    public function rollBack()         { $this->db->rollBack(); }
}
