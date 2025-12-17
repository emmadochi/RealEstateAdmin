<?php
/**
 * Simple Table Component
 *
 * Reusable simple table component with header, body, and optional styling.
 *
 * Usage:
 * partial('components/tables/simple-table', [
 *     'headers' => ['ID', 'Name', 'Email', 'Actions'],
 *     'rows' => [
 *         ['1', 'John Doe', 'john@example.com', '<a href="/edit/1">Edit</a>'],
 *         ['2', 'Jane Smith', 'jane@example.com', '<a href="/edit/2">Edit</a>']
 *     ],
 *     'striped' => true,
 *     'bordered' => true,
 *     'hover' => true,
 *     'responsive' => true,
 *     'emptyMessage' => 'No records found'
 * ]);
 */

$headers = $headers ?? [];
$rows = $rows ?? [];
$striped = $striped ?? false;
$bordered = $bordered ?? false;
$hover = $hover ?? false;
$responsive = $responsive ?? true;
$emptyMessage = $emptyMessage ?? 'No records found';
$class = $class ?? '';
$id = $id ?? '';

// Build table classes
$tableClass = 'table';
if ($striped) {
    $tableClass .= ' table-striped';
}
if ($bordered) {
    $tableClass .= ' table-bordered';
}
if ($hover) {
    $tableClass .= ' table-hover';
}
if ($class) {
    $tableClass .= ' ' . $class;
}

$tableId = $id ? ' id="' . htmlspecialchars($id) . '"' : '';
?>

<?php if ($responsive): ?>
<div class="table-responsive">
<?php endif; ?>
    <table class="<?php echo htmlspecialchars($tableClass); ?>"<?php echo $tableId; ?>>
        <?php if (!empty($headers)): ?>
        <thead>
            <tr>
                <?php foreach ($headers as $header): ?>
                    <?php
                        $label = $header;
                        $isRaw = false;
                        $thClass = '';
                        if (is_array($header)) {
                            $label = $header['label'] ?? '';
                            $isRaw = !empty($header['raw']);
                            $thClass = $header['class'] ?? '';
                        }
                    ?>
                    <th<?php echo $thClass ? ' class="' . htmlspecialchars($thClass) . '"' : ''; ?>>
                        <?php echo $isRaw ? $label : htmlspecialchars($label); ?>
                    </th>
                <?php endforeach; ?>
            </tr>
        </thead>
        <?php endif; ?>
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
                        <?php foreach ($row as $cell): ?>
                            <td><?php echo $cell; ?></td>
                        <?php endforeach; ?>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
<?php if ($responsive): ?>
</div>
<?php endif; ?>

