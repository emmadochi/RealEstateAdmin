<?php
/**
 * Report Builder Utility
 *
 * Utility class for building complex report queries and aggregating report data.
 * Provides reusable methods for report generation.
 */

namespace App\Utilities;

use App\Core\Database;
use App\Models\ReportModel;

class ReportBuilder
{
    private Database $db;
    private ReportModel $reportModel;

    public function __construct()
    {
        $this->db = Database::getInstance();
        $this->reportModel = new ReportModel();
    }

    /**
     * Build date range query conditions.
     *
     * @param string|null $startDate
     * @param string|null $endDate
     * @param string $dateColumn Column name for date filtering
     * @return array ['where' => string, 'params' => array]
     */
    public function buildDateRange(?string $startDate, ?string $endDate, string $dateColumn = 'created_at'): array
    {
        $conditions = [];
        $params = [];

        if ($startDate) {
            $conditions[] = "DATE({$dateColumn}) >= ?";
            $params[] = $startDate;
        }

        if ($endDate) {
            $conditions[] = "DATE({$dateColumn}) <= ?";
            $params[] = $endDate;
        }

        $where = !empty($conditions) ? "WHERE " . implode(" AND ", $conditions) : "";

        return [
            'where' => $where,
            'params' => $params,
        ];
    }

    /**
     * Build filter conditions for reports.
     *
     * @param array $filters Filter array (user_id, status, source, etc.)
     * @param array $allowedFilters Allowed filter keys
     * @return array ['where' => string, 'params' => array]
     */
    public function buildFilters(array $filters, array $allowedFilters = []): array
    {
        $conditions = [];
        $params = [];

        foreach ($filters as $key => $value) {
            if (empty($allowedFilters) || in_array($key, $allowedFilters)) {
                if ($value !== null && $value !== '') {
                    if (is_array($value)) {
                        // Handle array filters (IN clause)
                        $placeholders = implode(',', array_fill(0, count($value), '?'));
                        $conditions[] = "{$key} IN ({$placeholders})";
                        $params = array_merge($params, $value);
                    } else {
                        $conditions[] = "{$key} = ?";
                        $params[] = $value;
                    }
                }
            }
        }

        $where = !empty($conditions) ? "WHERE " . implode(" AND ", $conditions) : "";

        return [
            'where' => $where,
            'params' => $params,
        ];
    }

    /**
     * Get financial analysis report.
     *
     * @param string $startDate
     * @param string $endDate
     * @param array $filters
     * @return array
     */
    public function getFinancialReport(string $startDate, string $endDate, array $filters = []): array
    {
        return $this->reportModel->getFinancialAnalysis($startDate, $endDate, $filters);
    }

    /**
     * Get lead conversion report.
     *
     * @param string $startDate
     * @param string $endDate
     * @param array $filters
     * @return array
     */
    public function getLeadConversionReport(string $startDate, string $endDate, array $filters = []): array
    {
        return $this->reportModel->getLeadConversionAnalysis($startDate, $endDate, $filters);
    }

    /**
     * Get project performance report.
     *
     * @param string $startDate
     * @param string $endDate
     * @param array $filters
     * @return array
     */
    public function getProjectPerformanceReport(string $startDate, string $endDate, array $filters = []): array
    {
        return $this->reportModel->getProjectPerformanceAnalysis($startDate, $endDate, $filters);
    }

    /**
     * Get unit productivity comparison report.
     *
     * @param string $startDate
     * @param string $endDate
     * @return array
     */
    public function getUnitProductivityReport(string $startDate, string $endDate): array
    {
        return $this->reportModel->getUnitProductivityComparison($startDate, $endDate);
    }

    /**
     * Aggregate report data with grouping.
     *
     * @param string $table Table name
     * @param string $groupBy Column to group by
     * @param array $aggregations Aggregations to perform ['column' => 'function']
     * @param array $filters Filters to apply
     * @param string|null $orderBy Order by clause
     * @return array
     */
    public function aggregateReport(
        string $table,
        string $groupBy,
        array $aggregations,
        array $filters = [],
        ?string $orderBy = null
    ): array {
        $selects = [];
        foreach ($aggregations as $column => $function) {
            $selects[] = "{$function}({$column}) as {$column}_{$function}";
        }

        $select = implode(', ', $selects);
        $select .= ", {$groupBy}";

        $dateRange = $this->buildDateRange(
            $filters['start_date'] ?? null,
            $filters['end_date'] ?? null
        );

        $additionalFilters = $this->buildFilters($filters, ['status', 'user_id']);

        $where = [];
        $params = [];

        if ($dateRange['where']) {
            $where[] = $dateRange['where'];
            $params = array_merge($params, $dateRange['params']);
        }

        if ($additionalFilters['where']) {
            $where[] = str_replace('WHERE ', '', $additionalFilters['where']);
            $params = array_merge($params, $additionalFilters['params']);
        }

        $whereClause = !empty($where) ? "WHERE " . implode(" AND ", $where) : "";
        $orderClause = $orderBy ? "ORDER BY {$orderBy}" : "";

        $sql = "SELECT {$select}
                FROM {$table}
                {$whereClause}
                GROUP BY {$groupBy}
                {$orderClause}";

        return $this->db->fetchAll($sql, $params);
    }

    /**
     * Calculate percentage change between two periods.
     *
     * @param float $current Current period value
     * @param float $previous Previous period value
     * @return array ['change' => float, 'percentage' => float, 'direction' => string]
     */
    public function calculatePercentageChange(float $current, float $previous): array
    {
        if ($previous == 0) {
            return [
                'change' => $current,
                'percentage' => $current > 0 ? 100 : 0,
                'direction' => $current > 0 ? 'up' : ($current < 0 ? 'down' : 'neutral'),
            ];
        }

        $change = $current - $previous;
        $percentage = ($change / $previous) * 100;

        return [
            'change' => $change,
            'percentage' => round($percentage, 2),
            'direction' => $percentage > 0 ? 'up' : ($percentage < 0 ? 'down' : 'neutral'),
        ];
    }

    /**
     * Format report data for chart display.
     *
     * @param array $data Raw data array
     * @param string $labelKey Key for labels
     * @param string $valueKey Key for values
     * @return array ['labels' => array, 'data' => array]
     */
    public function formatForChart(array $data, string $labelKey, string $valueKey): array
    {
        $labels = [];
        $values = [];

        foreach ($data as $row) {
            $labels[] = $row[$labelKey] ?? '';
            $values[] = (float) ($row[$valueKey] ?? 0);
        }

        return [
            'labels' => $labels,
            'data' => $values,
        ];
    }

    /**
     * Get trend comparison (period over period).
     *
     * @param string $startDate Current period start
     * @param string $endDate Current period end
     * @param callable $dataFunction Function to get data for a period
     * @return array Current and previous period data with comparison
     */
    public function getTrendComparison(string $startDate, string $endDate, callable $dataFunction): array
    {
        // Calculate previous period dates
        $currentStart = new \DateTime($startDate);
        $currentEnd = new \DateTime($endDate);
        $periodLength = $currentStart->diff($currentEnd)->days;

        $previousEnd = clone $currentStart;
        $previousEnd->modify('-1 day');
        $previousStart = clone $previousEnd;
        $previousStart->modify("-{$periodLength} days");

        $currentData = $dataFunction($startDate, $endDate);
        $previousData = $dataFunction($previousStart->format('Y-m-d'), $previousEnd->format('Y-m-d'));

        return [
            'current' => $currentData,
            'previous' => $previousData,
            'comparison' => $this->comparePeriods($currentData, $previousData),
            'periods' => [
                'current' => ['start' => $startDate, 'end' => $endDate],
                'previous' => ['start' => $previousStart->format('Y-m-d'), 'end' => $previousEnd->format('Y-m-d')],
            ],
        ];
    }

    /**
     * Compare two periods and calculate changes.
     *
     * @param array $current Current period data
     * @param array $previous Previous period data
     * @return array Comparison metrics
     */
    private function comparePeriods(array $current, array $previous): array
    {
        $comparison = [];

        foreach ($current as $key => $value) {
            if (is_numeric($value) && isset($previous[$key]) && is_numeric($previous[$key])) {
                $comparison[$key] = $this->calculatePercentageChange((float) $value, (float) $previous[$key]);
            }
        }

        return $comparison;
    }

    /**
     * Export report data in various formats.
     *
     * @param array $data Report data
     * @param string $format Format (csv, json, array)
     * @return string|array Formatted data
     */
    public function exportReport(array $data, string $format = 'array')
    {
        switch ($format) {
            case 'csv':
                return $this->toCsv($data);
            case 'json':
                return json_encode($data, JSON_PRETTY_PRINT);
            case 'array':
            default:
                return $data;
        }
    }

    /**
     * Convert array data to CSV format.
     *
     * @param array $data
     * @return string CSV string
     */
    private function toCsv(array $data): string
    {
        if (empty($data)) {
            return '';
        }

        $output = fopen('php://temp', 'r+');

        // Write headers if data is associative array
        if (isset($data[0]) && is_array($data[0])) {
            fputcsv($output, array_keys($data[0]));
        }

        // Write data
        foreach ($data as $row) {
            if (is_array($row)) {
                fputcsv($output, array_values($row));
            }
        }

        rewind($output);
        $csv = stream_get_contents($output);
        fclose($output);

        return $csv;
    }
}



