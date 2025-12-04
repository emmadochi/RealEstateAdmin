<?php
/**
 * Office Documents - Index
 *
 * List all uploaded office documents with actions.
 *
 * @var array $documents
 */

$pageTitle = $pageTitle ?? 'Office Documents';
?>

<div class="block-header">
    <div class="row">
        <div class="col-lg-6 col-md-6 col-sm-12">
            <h2>Office Documents</h2>
        </div>
        <div class="col-lg-6 col-md-6 col-sm-12 text-right">
            <a href="<?php echo route_url('/office-documents/create'); ?>" class="btn btn-primary">
                <i class="zmdi zmdi-upload"></i> Upload Document
            </a>
        </div>
    </div>
</div>

<div class="row clearfix">
    <div class="col-lg-12">
        <div class="card mb-3">
            <div class="body">
                <?php include __DIR__ . '/../partials/alert.php'; ?>

                <form method="GET" action="<?php echo route_url('/office-documents'); ?>" class="row g-3 align-items-center">
                    <div class="col-md-4">
                        <label class="form-label">Search</label>
                        <div class="input-group">
                            <span class="input-group-addon"><i class="zmdi zmdi-search"></i></span>
                            <input
                                type="text"
                                name="search"
                                class="form-control"
                                placeholder="Search by title or file name"
                                value="<?php echo htmlspecialchars($search ?? ''); ?>"
                            >
                        </div>
                    </div>
                    <div class="col-md-3 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary m-r-10">
                            <i class="zmdi zmdi-filter-list"></i> Filter
                        </button>
                        <a href="<?php echo route_url('/office-documents'); ?>" class="btn btn-default">
                            <i class="zmdi zmdi-refresh"></i> Reset
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="body">
                <?php if (empty($documents)): ?>
                    <div class="text-center py-5">
                        <i class="zmdi zmdi-file-text" style="font-size: 3rem; color: #ccc;"></i>
                        <p class="text-muted m-t-15">No documents found<?php echo !empty($search) ? ' for your search.' : ' yet.'; ?></p>
                    </div>
                <?php else: ?>
                    <div class="row">
                        <?php foreach ($documents as $doc): ?>
                            <div class="col-lg-4 col-md-6 col-sm-12 m-b-20">
                                <div class="card h-100 shadow-sm">
                                    <div class="body">
                                        <div class="d-flex justify-content-between align-items-start m-b-10">
                                            <h5 class="m-b-0">
                                                <?php echo htmlspecialchars($doc['title']); ?>
                                            </h5>
                                            <?php
                                            $type = strtolower($doc['file_type'] ?? '');
                                            $isPdf = strpos($type, 'pdf') !== false;
                                            $isWord = strpos($type, 'word') !== false || strpos($type, 'officedocument.wordprocessingml') !== false;
                                            $isExcel = strpos($type, 'spreadsheetml') !== false || strpos($type, 'excel') !== false;
                                            $isPpt = strpos($type, 'presentationml') !== false || strpos($type, 'powerpoint') !== false;

                                            if ($isPdf) {
                                                $badgeClass = 'badge-danger';
                                                $label = 'PDF';
                                            } elseif ($isWord) {
                                                $badgeClass = 'badge-primary';
                                                $label = 'WORD';
                                            } elseif ($isExcel) {
                                                $badgeClass = 'badge-success';
                                                $label = 'EXCEL';
                                            } elseif ($isPpt) {
                                                $badgeClass = 'badge-warning';
                                                $label = 'PPT';
                                            } else {
                                                $badgeClass = 'badge-default';
                                                $label = 'DOC';
                                            }
                                            ?>
                                            <span class="badge <?php echo $badgeClass; ?>">
                                                <?php echo $label; ?>
                                            </span>
                                        </div>

                                        <p class="text-muted small m-b-10">
                                            <?php echo htmlspecialchars($doc['file_name']); ?>
                                        </p>

                                        <div class="m-b-10">
                                            <small class="text-muted">Size</small><br>
                                            <strong>
                                                <?php
                                                $size = (int)($doc['file_size'] ?? 0);
                                                if ($size > 0) {
                                                    if ($size > 1024 * 1024) {
                                                        echo round($size / (1024 * 1024), 2) . ' MB';
                                                    } elseif ($size > 1024) {
                                                        echo round($size / 1024, 2) . ' KB';
                                                    } else {
                                                        echo $size . ' B';
                                                    }
                                                } else {
                                                    echo '-';
                                                }
                                                ?>
                                            </strong>
                                        </div>

                                        <div class="d-flex justify-content-between m-b-15">
                                            <div>
                                                <small class="text-muted">Uploaded By</small><br>
                                                <span><?php echo htmlspecialchars($doc['uploader_name'] ?? ''); ?></span>
                                            </div>
                                            <div class="text-right">
                                                <small class="text-muted">Uploaded At</small><br>
                                                <span>
                                                    <?php
                                                    if (!empty($doc['created_at'])) {
                                                        echo date('Y-m-d H:i', strtotime($doc['created_at']));
                                                    }
                                                    ?>
                                                </span>
                                            </div>
                                        </div>

                                        <div class="d-flex justify-content-between">
                                            <a href="<?php echo route_url('/office-documents/' . (int)$doc['id'] . '/preview'); ?>" class="btn btn-sm btn-info">
                                                <i class="zmdi zmdi-eye"></i> Preview
                                            </a>
                                            <a href="<?php echo route_url('/office-documents/' . (int)$doc['id'] . '/download'); ?>" class="btn btn-sm btn-default">
                                                <i class="zmdi zmdi-download"></i> Download
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>


