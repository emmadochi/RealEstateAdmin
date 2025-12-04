<?php
/**
 * Office Documents - Preview
 *
 * Attempts to preview PDFs and images in-browser; falls back to download link.
 *
 * @var array $document
 */

$pageTitle = $pageTitle ?? 'Preview Document';
?>

<div class="block-header">
    <div class="row">
        <div class="col-lg-6 col-md-6 col-sm-12">
            <h2>Preview Document</h2>
        </div>
        <div class="col-lg-6 col-md-6 col-sm-12 text-right">
            <a href="<?php echo route_url('/office-documents'); ?>" class="btn btn-secondary">
                <i class="zmdi zmdi-arrow-left"></i> Back to Documents
            </a>
            <a href="<?php echo route_url('/office-documents/' . (int)$document['id'] . '/download'); ?>" class="btn btn-primary">
                <i class="zmdi zmdi-download"></i> Download
            </a>
        </div>
    </div>
</div>

<div class="row clearfix">
    <div class="col-lg-12">
        <div class="card">
            <div class="body">
                <h4><?php echo htmlspecialchars($document['title']); ?></h4>
                <?php if (!empty($document['description'])): ?>
                    <p class="text-muted"><?php echo nl2br(htmlspecialchars($document['description'])); ?></p>
                <?php endif; ?>

                <?php
                $fileUrl = upload_url('uploads/documents/' . $document['file_path']);
                $fileType = strtolower($document['file_type'] ?? '');
                $extension = strtolower(pathinfo($document['file_name'], PATHINFO_EXTENSION));

                $isPdf = $extension === 'pdf' || strpos($fileType, 'pdf') !== false;
                $isImage = in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp'], true) || strpos($fileType, 'image/') === 0;
                ?>

                <?php if ($isPdf): ?>
                    <div class="embed-responsive embed-responsive-16by9" style="min-height:600px;">
                        <iframe src="<?php echo htmlspecialchars($fileUrl); ?>" style="width:100%;height:600px;" frameborder="0"></iframe>
                    </div>
                <?php elseif ($isImage): ?>
                    <div class="text-center">
                        <img src="<?php echo htmlspecialchars($fileUrl); ?>" alt="<?php echo htmlspecialchars($document['title']); ?>" class="img-fluid">
                    </div>
                <?php else: ?>
                    <p>
                        This document type cannot be previewed in the browser.  
                        Please use the <strong>Download</strong> button above to open it in the appropriate application (e.g. Word, Excel).
                    </p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>


