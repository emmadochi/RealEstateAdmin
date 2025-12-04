<?php
/**
 * DataTable Component
 * 
 * Reusable table component for listing data
 * 
 * Usage:
 * $this->partial('datatable', [
 *     'columns' => ['Name', 'Email', 'Role', 'Actions'],
 *     'data' => $users,
 *     'actions' => ['edit', 'delete'],
 *     'id' => 'users-table'
 * ]);
 */

$tableId = $id ?? 'data-table';
$columns = $columns ?? [];
$data = $data ?? [];
$actions = $actions ?? [];
$emptyMessage = $emptyMessage ?? 'No records found.';
?>

<div class="data-table-wrapper">
    <?php if (isset($header)): ?>
        <div class="data-table-header">
            <div>
                <h5 class="mb-0"><?php echo htmlspecialchars($header['title'] ?? ''); ?></h5>
                <?php if (isset($header['subtitle'])): ?>
                    <small class="text-muted"><?php echo htmlspecialchars($header['subtitle']); ?></small>
                <?php endif; ?>
            </div>
            <?php if (isset($header['actions'])): ?>
                <div>
                    <?php echo $header['actions']; ?>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <?php if (isset($filters)): ?>
        <div class="data-table-filters mb-3">
            <?php echo $filters; ?>
        </div>
    <?php endif; ?>

    <div class="table-responsive">
        <table class="table table-hover" id="<?php echo $tableId; ?>">
            <thead>
                <tr>
                    <?php foreach ($columns as $column): ?>
                        <th><?php echo htmlspecialchars($column); ?></th>
                    <?php endforeach; ?>
                    <?php if (!empty($actions)): ?>
                        <th class="text-end">Actions</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($data)): ?>
                    <tr>
                        <td colspan="<?php echo count($columns) + (empty($actions) ? 0 : 1); ?>" class="text-center py-5">
                            <i class="bi bi-inbox fs-1 text-muted"></i>
                            <p class="text-muted mt-2"><?php echo htmlspecialchars($emptyMessage); ?></p>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($data as $row): ?>
                        <tr>
                            <?php foreach ($columns as $index => $column): ?>
                                <td>
                                    <?php 
                                    if (isset($row[$index])) {
                                        echo htmlspecialchars($row[$index]);
                                    } elseif (isset($row[$column])) {
                                        echo htmlspecialchars($row[$column]);
                                    } else {
                                        echo '-';
                                    }
                                    ?>
                                </td>
                            <?php endforeach; ?>
                            <?php if (!empty($actions)): ?>
                                <td class="text-end">
                                    <div class="btn-group btn-group-sm">
                                        <?php if (in_array('view', $actions) && isset($row['id'])): ?>
                                            <a href="<?php echo route_url("/{$module}/{$row['id']}"); ?>" 
                                               class="btn btn-outline-primary" 
                                               data-bs-toggle="tooltip" 
                                               title="View">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                        <?php endif; ?>
                                        <?php if (in_array('edit', $actions) && isset($row['id'])): ?>
                                            <a href="<?php echo route_url("/{$module}/{$row['id']}/edit"); ?>" 
                                               class="btn btn-outline-secondary" 
                                               data-bs-toggle="tooltip" 
                                               title="Edit">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                        <?php endif; ?>
                                        <?php if (in_array('delete', $actions) && isset($row['id'])): ?>
                                            <form method="POST" 
                                                  action="<?php echo route_url("/{$module}/{$row['id']}"); ?>" 
                                                  class="d-inline"
                                                  onsubmit="return confirm('Are you sure you want to delete this item?');">
                                                <?php echo csrf_field(); ?>
                                                <input type="hidden" name="_method" value="DELETE">
                                                <button type="submit" 
                                                        class="btn btn-outline-danger" 
                                                        data-bs-toggle="tooltip" 
                                                        title="Delete">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <?php if (isset($pagination)): ?>
        <div class="d-flex justify-content-between align-items-center mt-3">
            <div class="text-muted">
                Showing <?php echo $pagination['from'] ?? 1; ?> to <?php echo $pagination['to'] ?? count($data); ?> 
                of <?php echo $pagination['total'] ?? count($data); ?> entries
            </div>
            <?php if (isset($pagination['links'])): ?>
                <nav>
                    <?php echo $pagination['links']; ?>
                </nav>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>

