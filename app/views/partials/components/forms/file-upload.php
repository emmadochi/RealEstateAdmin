<?php
/**
 * File Upload Component
 *
 * Reusable file upload component with drag & drop support (using Dropzone).
 *
 * Usage:
 * partial('components/forms/file-upload', [
 *     'name' => 'file',
 *     'label' => 'Upload File',
 *     'accept' => 'image/*',
 *     'multiple' => true,
 *     'maxFiles' => 5,
 *     'maxFileSize' => '10MB',
 *     'dropzone' => true, // Use Dropzone.js
 *     'uploadUrl' => '/upload',
 *     'helpText' => 'Max file size: 10MB'
 * ]);
 */

$name = $name ?? 'file';
$label = $label ?? 'Upload File';
$accept = $accept ?? '*/*';
$multiple = $multiple ?? false;
$maxFiles = $maxFiles ?? null;
$maxFileSize = $maxFileSize ?? '10MB';
$dropzone = $dropzone ?? true;
$uploadUrl = $uploadUrl ?? '/upload';
$helpText = $helpText ?? null;
$id = $id ?? $name;
$required = $required ?? false;
$error = $error ?? null;
$class = $class ?? '';
?>

<div class="form-group">
    <?php if ($label): ?>
        <label for="<?php echo htmlspecialchars($id); ?>"><?php echo htmlspecialchars($label); ?><?php if ($required): ?><span class="text-danger">*</span><?php endif; ?></label>
    <?php endif; ?>
    
    <?php if ($dropzone): ?>
        <form action="<?php echo htmlspecialchars($uploadUrl); ?>" id="dropzone-<?php echo htmlspecialchars($id); ?>" class="dropzone" method="post" enctype="multipart/form-data">
            <div class="dz-message">
                <div class="drag-icon-cph">
                    <i class="zmdi zmdi-cloud-upload"></i>
                </div>
                <h3>Drop files here or click to upload.</h3>
                <?php if ($helpText): ?>
                    <em><?php echo htmlspecialchars($helpText); ?></em>
                <?php endif; ?>
            </div>
            <div class="fallback">
                <input name="<?php echo htmlspecialchars($name); ?>" type="file" <?php echo $multiple ? 'multiple' : ''; ?> accept="<?php echo htmlspecialchars($accept); ?>" <?php echo $required ? 'required' : ''; ?>>
            </div>
        </form>
        <script>
        $(document).ready(function() {
            Dropzone.options.dropzone<?php echo ucfirst($id); ?> = {
                paramName: "<?php echo htmlspecialchars($name); ?>",
                maxFilesize: <?php echo (float)str_replace('MB', '', $maxFileSize); ?>,
                <?php if ($maxFiles): ?>
                maxFiles: <?php echo (int)$maxFiles; ?>,
                <?php endif; ?>
                acceptedFiles: "<?php echo htmlspecialchars($accept); ?>",
                addRemoveLinks: true,
                dictDefaultMessage: "Drop files here or click to upload",
                dictRemoveFile: "Remove"
            };
        });
        </script>
    <?php else: ?>
        <div class="input-group">
            <div class="custom-file">
                <input 
                    type="file" 
                    class="custom-file-input <?php echo htmlspecialchars($class); ?>" 
                    id="<?php echo htmlspecialchars($id); ?>"
                    name="<?php echo htmlspecialchars($name); ?>" 
                    <?php echo $multiple ? 'multiple' : ''; ?> 
                    accept="<?php echo htmlspecialchars($accept); ?>"
                    <?php echo $required ? 'required' : ''; ?>
                >
                <label class="custom-file-label" for="<?php echo htmlspecialchars($id); ?>">Choose file</label>
            </div>
        </div>
        <?php if ($helpText): ?>
            <div class="help-info"><?php echo htmlspecialchars($helpText); ?></div>
        <?php endif; ?>
    <?php endif; ?>
    
    <?php if ($error): ?>
        <div class="form-control-feedback text-danger">
            <i class="zmdi zmdi-alert-circle"></i> <?php echo htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>
</div>

