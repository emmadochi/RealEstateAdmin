<?php
/**
 * Activity Log Performance Monitoring Utility
 *
 * Monitors and optimizes activity log performance.
 */

namespace App\Utilities;

use App\Core\Database;

class ActivityLogPerformance
{
    private Database $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    /**
     * Get performance statistics
     */
    public function getPerformanceStats(): array
    {
        $stats = [];

        // Table sizes
        $stats['table_sizes'] = $this->getTableSizes();

        // Index usage
        $stats['index_usage'] = $this->getIndexUsage();

        // Query performance metrics
        $stats['query_performance'] = $this->getQueryPerformanceMetrics();

        // Archive statistics
        $stats['archive_stats'] = $this->getArchiveStats();

        // Recommendations
        $stats['recommendations'] = $this->getOptimizationRecommendations();

        return $stats;
    }

    /**
     * Get table sizes for activity logs
     */
    private function getTableSizes(): array
    {
        $tables = ['activity_logs', 'activity_logs_archive'];

        $sizes = [];
        foreach ($tables as $table) {
            $result = $this->db->fetch(
                "SELECT
                    table_name,
                    ROUND((data_length + index_length) / 1024 / 1024, 2) as size_mb,
                    table_rows as row_count
                 FROM information_schema.tables
                 WHERE table_schema = DATABASE()
                 AND table_name = ?",
                [$table]
            );

            if ($result) {
                $sizes[$table] = [
                    'size_mb' => (float) $result['size_mb'],
                    'row_count' => (int) $result['row_count'],
                    'avg_row_size_kb' => $result['row_count'] > 0 ?
                        round(($result['size_mb'] * 1024 * 1024) / $result['row_count'] / 1024, 2) : 0
                ];
            }
        }

        return $sizes;
    }

    /**
     * Get index usage statistics
     */
    private function getIndexUsage(): array
    {
        // This would require SHOW INDEX queries and performance_schema data
        // For now, return basic index information
        $indexes = [];

        $indexQueries = [
            'activity_logs' => "
                SELECT index_name, column_name, seq_in_index
                FROM information_schema.statistics
                WHERE table_schema = DATABASE()
                AND table_name = 'activity_logs'
                ORDER BY index_name, seq_in_index
            ",
            'activity_logs_archive' => "
                SELECT index_name, column_name, seq_in_index
                FROM information_schema.statistics
                WHERE table_schema = DATABASE()
                AND table_name = 'activity_logs_archive'
                ORDER BY index_name, seq_in_index
            "
        ];

        foreach ($indexQueries as $table => $query) {
            $result = $this->db->fetchAll($query);
            $indexes[$table] = $this->groupIndexesByName($result);
        }

        return $indexes;
    }

    /**
     * Group index information by index name
     */
    private function groupIndexesByName(array $indexData): array
    {
        $grouped = [];
        foreach ($indexData as $index) {
            $name = $index['index_name'];
            if (!isset($grouped[$name])) {
                $grouped[$name] = [];
            }
            $grouped[$name][] = $index['column_name'];
        }
        return $grouped;
    }

    /**
     * Get query performance metrics
     */
    private function getQueryPerformanceMetrics(): array
    {
        $metrics = [];

        // Slow queries (if available)
        $metrics['slow_queries'] = $this->getSlowQueries();

        // Most frequent queries (estimated)
        $metrics['query_patterns'] = $this->analyzeQueryPatterns();

        // Table scan operations
        $metrics['table_scans'] = $this->estimateTableScans();

        return $metrics;
    }

    /**
     * Get slow query information (if available)
     */
    private function getSlowQueries(): array
    {
        // This would require access to slow query log
        // For now, return placeholder
        return [
            'note' => 'Slow query log analysis requires MySQL slow query log configuration',
            'recommendation' => 'Enable slow_query_log in MySQL configuration for detailed analysis'
        ];
    }

    /**
     * Analyze common query patterns
     */
    private function analyzeQueryPatterns(): array
    {
        $patterns = [];

        // Analyze date range queries
        $dateQueries = $this->db->fetch(
            "SELECT COUNT(*) as count
             FROM information_schema.processlist
             WHERE info LIKE '%activity_logs%'
             AND info LIKE '%created_at BETWEEN%'"
        );
        $patterns['date_range_queries'] = $dateQueries ? $dateQueries['count'] : 0;

        // Analyze user-based queries
        $userQueries = $this->db->fetch(
            "SELECT COUNT(*) as count
             FROM information_schema.processlist
             WHERE info LIKE '%activity_logs%'
             AND info LIKE '%user_id%'"
        );
        $patterns['user_filter_queries'] = $userQueries ? $userQueries['count'] : 0;

        return $patterns;
    }

    /**
     * Estimate table scan operations
     */
    private function estimateTableScans(): array
    {
        // This is a rough estimation based on query patterns
        return [
            'note' => 'Table scan estimation requires query execution statistics',
            'recommendation' => 'Monitor EXPLAIN plans for activity log queries'
        ];
    }

    /**
     * Get archive statistics
     */
    private function getArchiveStats(): array
    {
        $stats = [];

        // Archive growth rate
        $monthlyArchive = $this->db->fetchAll(
            "SELECT DATE_FORMAT(archived_at, '%Y-%m') as month, COUNT(*) as count
             FROM activity_logs_archive
             WHERE archived_at >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
             GROUP BY DATE_FORMAT(archived_at, '%Y-%m')
             ORDER BY month DESC"
        );

        $stats['monthly_growth'] = $monthlyArchive;
        $stats['archive_efficiency'] = $this->calculateArchiveEfficiency();

        return $stats;
    }

    /**
     * Calculate archive efficiency
     */
    private function calculateArchiveEfficiency(): array
    {
        // Compare main table size vs archive size
        $mainTable = $this->db->fetch(
            "SELECT COUNT(*) as count FROM activity_logs"
        )['count'] ?? 0;

        $archiveTable = $this->db->fetch(
            "SELECT COUNT(*) as count FROM activity_logs_archive"
        )['count'] ?? 0;

        $totalRecords = $mainTable + $archiveTable;

        return [
            'main_table_records' => $mainTable,
            'archive_records' => $archiveTable,
            'total_records' => $totalRecords,
            'archive_percentage' => $totalRecords > 0 ? round(($archiveTable / $totalRecords) * 100, 2) : 0,
            'efficiency_score' => $totalRecords > 0 ? round(($mainTable / $totalRecords) * 100, 2) : 100
        ];
    }

    /**
     * Get optimization recommendations
     */
    private function getOptimizationRecommendations(): array
    {
        $recommendations = [];

        // Check table sizes
        $tableSizes = $this->getTableSizes();

        if (($tableSizes['activity_logs']['size_mb'] ?? 0) > 100) {
            $recommendations[] = [
                'priority' => 'high',
                'type' => 'archiving',
                'message' => 'Main activity_logs table is over 100MB. Consider more aggressive archiving.',
                'action' => 'Reduce archive threshold from 365 to 180 days'
            ];
        }

        // Check if archiving is running
        $lastArchive = $this->db->fetch(
            "SELECT MAX(archived_at) as last_archive FROM activity_logs_archive"
        );

        if ($lastArchive && strtotime($lastArchive['last_archive']) < strtotime('-7 days')) {
            $recommendations[] = [
                'priority' => 'medium',
                'type' => 'maintenance',
                'message' => 'Archiving script has not run in over 7 days.',
                'action' => 'Check cron job configuration for archive-activity-logs.php'
            ];
        }

        // Index recommendations
        $indexUsage = $this->getIndexUsage();
        if (empty($indexUsage['activity_logs'])) {
            $recommendations[] = [
                'priority' => 'high',
                'type' => 'indexing',
                'message' => 'Activity logs table has no performance indexes.',
                'action' => 'Run database migration to add performance indexes'
            ];
        }

        // Default recommendations
        if (empty($recommendations)) {
            $recommendations[] = [
                'priority' => 'low',
                'type' => 'monitoring',
                'message' => 'Activity logs performance is optimal.',
                'action' => 'Continue regular monitoring'
            ];
        }

        return $recommendations;
    }

    /**
     * Generate performance report
     */
    public function generatePerformanceReport(): string
    {
        $stats = $this->getPerformanceStats();

        $report = "Activity Logs Performance Report\n";
        $report .= "================================\n\n";

        $report .= "Table Sizes:\n";
        foreach ($stats['table_sizes'] ?? [] as $table => $size) {
            $report .= "- {$table}: {$size['size_mb']} MB, {$size['row_count']} records\n";
        }
        $report .= "\n";

        $report .= "Archive Efficiency:\n";
        $archiveEff = $stats['archive_stats']['archive_efficiency'] ?? [];
        $report .= "- Main table: {$archiveEff['main_table_records']} records ({$archiveEff['efficiency_score']}%)\n";
        $report .= "- Archive: {$archiveEff['archive_records']} records ({$archiveEff['archive_percentage']}%)\n";
        $report .= "\n";

        $report .= "Recommendations:\n";
        foreach ($stats['recommendations'] ?? [] as $rec) {
            $report .= "- [{$rec['priority']}] {$rec['message']}\n";
            $report .= "  Action: {$rec['action']}\n\n";
        }

        return $report;
    }
}



