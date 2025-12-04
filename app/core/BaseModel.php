<?php
/**
 * Base Model Class
 * 
 * Abstract base class for all models
 * Provides common CRUD operations to avoid code repetition
 */

namespace App\Core;

use App\Core\Database;

abstract class BaseModel
{
    protected $table;
    protected $primaryKey = 'id';
    protected $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    /**
     * Find record by primary key
     * 
     * @param int|string $id
     * @return array|null
     */
    public function find($id): ?array
    {
        $sql = "SELECT * FROM {$this->table} WHERE {$this->primaryKey} = ? LIMIT 1";
        return $this->db->fetch($sql, [$id]);
    }

    /**
     * Find all records with optional conditions
     * 
     * @param array $conditions WHERE conditions (column => value)
     * @param string $orderBy ORDER BY clause
     * @param int|null $limit LIMIT clause
     * @return array
     */
    public function findAll(array $conditions = [], string $orderBy = '', ?int $limit = null): array
    {
        $sql = "SELECT * FROM {$this->table}";
        $params = [];

        if (!empty($conditions)) {
            $where = [];
            foreach ($conditions as $column => $value) {
                $where[] = "{$column} = ?";
                $params[] = $value;
            }
            $sql .= " WHERE " . implode(' AND ', $where);
        }

        if (!empty($orderBy)) {
            $sql .= " ORDER BY {$orderBy}";
        }

        if ($limit !== null) {
            $sql .= " LIMIT {$limit}";
        }

        return $this->db->fetchAll($sql, $params);
    }

    /**
     * Find single record by conditions
     * 
     * @param array $conditions
     * @return array|null
     */
    public function findOne(array $conditions): ?array
    {
        $results = $this->findAll($conditions, '', 1);
        return $results[0] ?? null;
    }

    /**
     * Create new record
     * 
     * @param array $data
     * @return int|string Last insert ID
     */
    public function create(array $data): int|string
    {
        // Add timestamps if columns exist
        if ($this->hasColumn('created_at')) {
            $data['created_at'] = date('Y-m-d H:i:s');
        }

        return $this->db->insert($this->table, $data);
    }

    /**
     * Update record
     * 
     * @param int|string $id
     * @param array $data
     * @return int Number of affected rows
     */
    public function update($id, array $data): int
    {
        // Add updated_at timestamp if column exists
        if ($this->hasColumn('updated_at')) {
            $data['updated_at'] = date('Y-m-d H:i:s');
        }

        return $this->db->update(
            $this->table,
            $data,
            "{$this->primaryKey} = ?",
            [$id]
        );
    }

    /**
     * Delete record
     * 
     * @param int|string $id
     * @return int Number of affected rows
     */
    public function delete($id): int
    {
        return $this->db->delete(
            $this->table,
            "{$this->primaryKey} = ?",
            [$id]
        );
    }

    /**
     * Count records with optional conditions
     * 
     * @param array $conditions
     * @return int
     */
    public function count(array $conditions = []): int
    {
        $sql = "SELECT COUNT(*) as total FROM {$this->table}";
        $params = [];

        if (!empty($conditions)) {
            $where = [];
            foreach ($conditions as $column => $value) {
                $where[] = "{$column} = ?";
                $params[] = $value;
            }
            $sql .= " WHERE " . implode(' AND ', $where);
        }

        $result = $this->db->fetch($sql, $params);
        return (int) ($result['total'] ?? 0);
    }

    /**
     * Check if table has a specific column
     * 
     * @param string $column
     * @return bool
     */
    protected function hasColumn(string $column): bool
    {
        // Use a direct schema query (SHOW COLUMNS doesn't support bound parameters in mysqli prepared statements)
        $connection = $this->db->getConnection();
        $safeColumn = $connection->real_escape_string($column);
        $sql = "SHOW COLUMNS FROM {$this->table} LIKE '{$safeColumn}'";
        $result = $this->db->fetch($sql);
        return $result !== null;
    }

    /**
     * Get database instance
     * 
     * @return Database
     */
    protected function getDb(): Database
    {
        return $this->db;
    }
}

