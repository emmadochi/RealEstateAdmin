<?php
/**
 * Filter Builder Utility
 * 
 * Provides a reusable way to build complex filter queries with multiple criteria
 */

namespace App\Utilities;

class FilterBuilder
{
    private $conditions = [];
    private $params = [];
    private $joins = [];
    private $orderBy = null;
    private $limit = null;
    private $offset = null;

    /**
     * Add a WHERE condition
     * 
     * @param string $field Field name
     * @param mixed $value Value to match
     * @param string $operator Comparison operator (=, !=, >, <, >=, <=, LIKE, IN, NOT IN, BETWEEN)
     * @param string $table Optional table alias/name for the field
     * @return self
     */
    public function where(string $field, $value, string $operator = '=', ?string $table = null): self
    {
        if ($value === null || $value === '') {
            return $this;
        }

        $fieldName = $table ? "{$table}.{$field}" : $field;

        switch (strtoupper($operator)) {
            case 'LIKE':
                $this->conditions[] = "{$fieldName} LIKE ?";
                $this->params[] = "%{$value}%";
                break;
            
            case 'IN':
                if (is_array($value) && !empty($value)) {
                    $placeholders = implode(',', array_fill(0, count($value), '?'));
                    $this->conditions[] = "{$fieldName} IN ({$placeholders})";
                    $this->params = array_merge($this->params, $value);
                }
                break;
            
            case 'NOT IN':
                if (is_array($value) && !empty($value)) {
                    $placeholders = implode(',', array_fill(0, count($value), '?'));
                    $this->conditions[] = "{$fieldName} NOT IN ({$placeholders})";
                    $this->params = array_merge($this->params, $value);
                }
                break;
            
            case 'BETWEEN':
                if (is_array($value) && count($value) === 2) {
                    $this->conditions[] = "{$fieldName} BETWEEN ? AND ?";
                    $this->params[] = $value[0];
                    $this->params[] = $value[1];
                }
                break;
            
            case 'IS NULL':
                $this->conditions[] = "{$fieldName} IS NULL";
                break;
            
            case 'IS NOT NULL':
                $this->conditions[] = "{$fieldName} IS NOT NULL";
                break;
            
            default:
                $this->conditions[] = "{$fieldName} {$operator} ?";
                $this->params[] = $value;
                break;
        }

        return $this;
    }

    /**
     * Add an OR condition group
     * 
     * @param callable $callback Function that receives a new FilterBuilder instance
     * @return self
     */
    public function orWhere(callable $callback): self
    {
        $subBuilder = new self();
        $callback($subBuilder);
        
        if (!empty($subBuilder->conditions)) {
            $this->conditions[] = '(' . implode(' OR ', $subBuilder->conditions) . ')';
            $this->params = array_merge($this->params, $subBuilder->params);
        }

        return $this;
    }

    /**
     * Add a JOIN clause
     * 
     * @param string $table Table to join
     * @param string $on Join condition
     * @param string $type Join type (INNER, LEFT, RIGHT)
     * @return self
     */
    public function join(string $table, string $on, string $type = 'INNER'): self
    {
        $this->joins[] = "{$type} JOIN {$table} ON {$on}";
        return $this;
    }

    /**
     * Add ORDER BY clause
     * 
     * @param string $field Field to order by
     * @param string $direction ASC or DESC
     * @return self
     */
    public function orderBy(string $field, string $direction = 'ASC'): self
    {
        $this->orderBy = "{$field} " . strtoupper($direction);
        return $this;
    }

    /**
     * Add LIMIT clause
     * 
     * @param int $limit Number of records
     * @param int|null $offset Offset value
     * @return self
     */
    public function limit(int $limit, ?int $offset = null): self
    {
        $this->limit = $limit;
        $this->offset = $offset;
        return $this;
    }

    /**
     * Build the WHERE clause
     * 
     * @return string
     */
    public function buildWhere(): string
    {
        return !empty($this->conditions) 
            ? 'WHERE ' . implode(' AND ', $this->conditions)
            : '';
    }

    /**
     * Build the JOIN clause
     * 
     * @return string
     */
    public function buildJoins(): string
    {
        return !empty($this->joins) ? implode(' ', $this->joins) : '';
    }

    /**
     * Build the ORDER BY clause
     * 
     * @return string
     */
    public function buildOrderBy(): string
    {
        return $this->orderBy ? "ORDER BY {$this->orderBy}" : '';
    }

    /**
     * Build the LIMIT clause
     * 
     * @return string
     */
    public function buildLimit(): string
    {
        if ($this->limit === null) {
            return '';
        }
        
        $clause = "LIMIT {$this->limit}";
        if ($this->offset !== null) {
            $clause = "LIMIT {$this->offset}, {$this->limit}";
        }
        
        return $clause;
    }

    /**
     * Get all parameters
     * 
     * @return array
     */
    public function getParams(): array
    {
        return $this->params;
    }

    /**
     * Build complete SQL query parts
     * 
     * @return array ['where' => string, 'joins' => string, 'orderBy' => string, 'limit' => string, 'params' => array]
     */
    public function build(): array
    {
        return [
            'where' => $this->buildWhere(),
            'joins' => $this->buildJoins(),
            'orderBy' => $this->buildOrderBy(),
            'limit' => $this->buildLimit(),
            'params' => $this->getParams()
        ];
    }

    /**
     * Reset the builder
     * 
     * @return self
     */
    public function reset(): self
    {
        $this->conditions = [];
        $this->params = [];
        $this->joins = [];
        $this->orderBy = null;
        $this->limit = null;
        $this->offset = null;
        return $this;
    }

    /**
     * Create from request parameters
     * 
     * @param array $request Request parameters
     * @param array $fieldMap Map of request keys to database fields
     * @return self
     */
    public static function fromRequest(array $request, array $fieldMap = []): self
    {
        $builder = new self();

        foreach ($request as $key => $value) {
            if ($value === null || $value === '') {
                continue;
            }

            $field = $fieldMap[$key] ?? $key;
            
            // Handle date ranges
            if (strpos($key, '_from') !== false) {
                $baseField = str_replace('_from', '', $key);
                $dbField = $fieldMap[$baseField] ?? $baseField;
                $toKey = $baseField . '_to';
                
                if (isset($request[$toKey]) && $request[$toKey]) {
                    $builder->where($dbField, [$value, $request[$toKey]], 'BETWEEN');
                } else {
                    $builder->where($dbField, $value, '>=');
                }
                continue;
            }

            if (strpos($key, '_to') !== false) {
                // Already handled by _from
                continue;
            }

            // Handle search (multiple fields)
            if ($key === 'search' && isset($fieldMap['search_fields'])) {
                // Capture search fields outside the closure for older PHP versions
                $searchFields = $fieldMap['search_fields'];

                $builder->orWhere(function($subBuilder) use ($value, $searchFields) {
                    foreach ($searchFields as $searchField) {
                        $subBuilder->where($searchField, $value, 'LIKE');
                    }
                });
                continue;
            }

            // Default: exact match
            $builder->where($field, $value);
        }

        return $builder;
    }
}


