<?php
/**
 * DataTable Component
 *
 * Reusable DataTable component using jQuery DataTables plugin.
 *
 * Usage:
 * partial('components/tables/datatable', [
 *     'id' => 'properties-table',
 *     'headers' => ['ID', 'Title', 'Price', 'Status', 'Actions'],
 *     'rows' => $properties, // Array of data
 *     'ajaxUrl' => '/api/properties', // Optional: for server-side processing
 *     'serverSide' => false,
 *     'paging' => true,
 *     'searching' => true,
 *     'ordering' => true,
 *     'pageLength' => 10,
 *     'order' => [[0, 'desc']], // Column index and direction
 *     'columns' => [
 *         ['data' => 'id'],
 *         ['data' => 'title'],
 *         ['data' => 'price', 'render' => 'function(data) { return "$" + data; }'],
 *         ['data' => 'status'],
 *         ['data' => 'actions', 'orderable' => false, 'searchable' => false]
 *     ]
 * ]);
 */

$id = $id ?? 'datatable';
$headers = $headers ?? [];
$rows = $rows ?? [];
$ajaxUrl = $ajaxUrl ?? null;
$serverSide = $serverSide ?? false;
$paging = $paging ?? true;
$searching = $searching ?? true;
$ordering = $ordering ?? true;
$pageLength = $pageLength ?? 10;
$order = $order ?? [[0, 'desc']];
$columns = $columns ?? null;
$class = $class ?? 'table table-bordered table-striped table-hover';
$emptyMessage = $emptyMessage ?? 'No records found';
$footer = $footer ?? false;

// If columns not provided, build from headers
if (!$columns && !empty($headers)) {
    $columns = [];
    foreach ($headers as $index => $header) {
        $columns[] = [
            'data' => is_array($header) ? ($header['data'] ?? $index) : $index,
            'title' => is_array($header) ? ($header['label'] ?? $header) : $header,
            'orderable' => is_array($header) ? ($header['orderable'] ?? true) : true,
            'searchable' => is_array($header) ? ($header['searchable'] ?? true) : true,
        ];
    }
}
?>

<div class="table-responsive">
    <table id="<?php echo htmlspecialchars($id); ?>" class="<?php echo htmlspecialchars($class); ?> js-basic-example dataTable">
        <?php if (!empty($headers)): ?>
        <thead>
            <tr>
                <?php foreach ($headers as $header): ?>
                    <th><?php echo is_array($header) ? htmlspecialchars($header['label'] ?? $header) : htmlspecialchars($header); ?></th>
                <?php endforeach; ?>
            </tr>
        </thead>
        <?php endif; ?>
        <?php if ($footer): ?>
        <tfoot>
            <tr>
                <?php foreach ($headers as $header): ?>
                    <th><?php echo is_array($header) ? htmlspecialchars($header['label'] ?? $header) : htmlspecialchars($header); ?></th>
                <?php endforeach; ?>
            </tr>
        </tfoot>
        <?php endif; ?>
        <?php if (!$serverSide && !$ajaxUrl): ?>
        <tbody>
            <?php if (empty($rows)): ?>
                <tr>
                    <td colspan="<?php echo count($headers); ?>" class="text-center text-muted">
                        <?php echo htmlspecialchars($emptyMessage); ?>
                    </td>
                </tr>
            <?php else: ?>
                <?php foreach ($rows as $row): ?>
                    <tr>
                        <?php if (is_array($row)): ?>
                            <?php foreach ($row as $cell): ?>
                                <td><?php echo $cell; ?></td>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <td colspan="<?php echo count($headers); ?>"><?php echo $row; ?></td>
                        <?php endif; ?>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
        <?php endif; ?>
    </table>
</div>

<script>
$(document).ready(function() {
    var tableConfig = {
        <?php if ($ajaxUrl): ?>
        processing: true,
        serverSide: <?php echo $serverSide ? 'true' : 'false'; ?>,
        ajax: {
            url: "<?php echo htmlspecialchars($ajaxUrl); ?>",
            type: "GET"
        },
        <?php endif; ?>
        paging: <?php echo $paging ? 'true' : 'false'; ?>,
        searching: <?php echo $searching ? 'true' : 'false'; ?>,
        ordering: <?php echo $ordering ? 'true' : 'false'; ?>,
        pageLength: <?php echo (int)$pageLength; ?>,
        order: <?php echo json_encode($order); ?>,
        <?php if ($columns): ?>
        columns: <?php echo json_encode($columns); ?>,
        <?php endif; ?>
        language: {
            emptyTable: "<?php echo htmlspecialchars($emptyMessage); ?>",
            zeroRecords: "<?php echo htmlspecialchars($emptyMessage); ?>"
        }
    };
    
    $('#<?php echo htmlspecialchars($id); ?>').DataTable(tableConfig);
});
</script>

