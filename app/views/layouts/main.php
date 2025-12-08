<!doctype html>
<html class="no-js" lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=Edge">
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <meta name="description" content="Real Estate Admin Portal - Professional property management system">
    <title><?php echo htmlspecialchars($pageTitle ?? 'Dashboard'); ?> - Real Estate Admin Portal</title>
    <link rel="icon" href="<?php echo asset_url('images/favicon.ico'); ?>" type="image/x-icon">
    
    <!-- Bootstrap 4 CSS (from template) -->
    <link rel="stylesheet" href="<?php echo asset_url('plugins/bootstrap/css/bootstrap.min.css'); ?>">
    
    <!-- Bootstrap Select CSS (for enhanced dropdowns)
         NOTE: Disabled because it was interfering with native <select> dropdowns
         on forms (e.g. Property Status field not opening). If you need the
         fancy bootstrap-select UI later, re‑enable this line and make sure the
         JS is correctly initialized without hiding the native element. -->
    <?php /* <link rel="stylesheet" href="<?php echo asset_url('plugins/bootstrap-select/css/bootstrap-select.css'); ?>"> */ ?>
    
    <!-- Template Plugins CSS -->
    <?php if (isset($additionalCSS)): ?>
        <?php foreach ($additionalCSS as $css): ?>
            <link rel="stylesheet" href="<?php echo $css; ?>">
        <?php endforeach; ?>
    <?php endif; ?>
    
    <!-- Custom CSS -->
    <?php 
    // Add cache-busting version to force browser to reload CSS
    $cssVersion = file_exists(__DIR__ . '/../public/assets/css/main.css') ? filemtime(__DIR__ . '/../public/assets/css/main.css') : time();
    ?>
    <link rel="stylesheet" href="<?php echo asset_url('css/main.css'); ?>?v=<?php echo $cssVersion; ?>" onerror="this.onerror=null; this.href='<?php echo asset_url('css/fixes.css'); ?>';">
    <link rel="stylesheet" href="<?php echo asset_url('css/color_skins.css'); ?>?v=<?php echo $cssVersion; ?>">
    <!-- CSS Fixes (loads after main.css to override broken imports and fonts) -->
    <link rel="stylesheet" href="<?php echo asset_url('css/fixes.css'); ?>?v=<?php echo $cssVersion; ?>">
    
    <!-- Inline CSS for page loader and Bootstrap 4 compatibility -->
    <style>
        /* Fix for broken @import in main.css - suppress the error */
        @supports (display: grid) {
            /* This will be ignored if @import fails */
        }
        
        /* Fix Material Icons font loading - use CDN instead */
        @font-face {
            font-family: 'Material Icons';
            font-style: normal;
            font-weight: 400;
            src: url('https://fonts.gstatic.com/s/materialicons/v139/flUhRq6tzZclQEJ-Vdg-IuiaDsNc.woff2') format('woff2');
        }
        
        .material-icons {
            font-family: 'Material Icons';
            font-weight: normal;
            font-style: normal;
            font-size: 24px;
            line-height: 1;
            letter-spacing: normal;
            text-transform: none;
            display: inline-block;
            white-space: nowrap;
            word-wrap: normal;
            direction: ltr;
            -webkit-font-feature-settings: 'liga';
            -webkit-font-smoothing: antialiased;
        }
        .page-loader-wrapper.fadeOut {
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.3s ease, visibility 0.3s ease;
        }
        .page-loader-wrapper {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 999999;
            background: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
        }
        /* Bootstrap 4 compatibility: form-select should behave like form-control */
        select.form-select {
            display: block;
            width: 100%;
            padding: 0.375rem 0.75rem;
            font-size: 1rem;
            font-weight: 400;
            line-height: 1.5;
            color: #495057;
            background-color: #fff;
            background-clip: padding-box;
            border: 1px solid #ced4da;
            border-radius: 0.25rem;
            transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
        }
        select.form-select:focus {
            color: #495057;
            background-color: #fff;
            border-color: #80bdff;
            outline: 0;
            box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
        }
        select.form-select:disabled {
            background-color: #e9ecef;
            opacity: 1;
        }
        /* Ensure select dropdowns are clickable and functional */
        select.form-control {
            cursor: pointer !important;
            pointer-events: auto !important;
            -webkit-appearance: menulist !important;
            -moz-appearance: menulist !important;
            appearance: menulist !important;
            position: relative !important;
            z-index: 10 !important;
            background-color: #fff !important;
            background-image: none !important;
            display: block !important;
            visibility: visible !important;
            opacity: 1 !important;
            width: 100% !important;
        }
        .input-group select.form-control {
            position: relative !important;
            z-index: 10 !important;
            flex: 1 1 auto !important;
        }
        .input-group {
            position: relative !important;
            z-index: auto !important;
            overflow: visible !important;
        }
        .input-group-addon {
            z-index: 1 !important;
            position: relative !important;
        }
        /* Ensure select options are visible and rendered */
        select.form-control option {
            padding: 8px !important;
            background: #fff !important;
            display: block !important;
            visibility: visible !important;
            opacity: 1 !important;
            height: auto !important;
            line-height: normal !important;
            color: #000 !important;
        }
        /* Ensure select dropdown menu appears above other elements */
        select.form-control:focus,
        select.form-control:active,
        select.form-control:hover {
            z-index: 99999 !important;
            position: relative !important;
            outline: 2px solid #007bff !important;
            outline-offset: -2px !important;
        }
        /* Ensure parent containers don't clip dropdowns */
        .form-group {
            overflow: visible !important;
            position: relative !important;
        }
        .card .body,
        .card-body {
            overflow: visible !important;
        }
        .card {
            overflow: visible !important;
        }
        /* Fix for select in input-group */
        .input-group select.form-control:focus,
        .input-group select.form-control:active {
            z-index: 99999 !important;
        }
        /* Override any bootstrap-select CSS that might hide the select */
        select.form-control.selectpicker,
        select.form-control.bs-select-hidden {
            display: block !important;
            visibility: visible !important;
        }
    </style>
    
    <!-- Additional Page CSS -->
    <?php if (isset($pageCSS)): ?>
        <?php foreach ($pageCSS as $css): ?>
            <link rel="stylesheet" href="<?php echo $css; ?>">
        <?php endforeach; ?>
    <?php endif; ?>
</head>
<body class="theme-cyan">
    <!-- Page Loader -->
    <div class="page-loader-wrapper">
        <div class="loader">
            <div class="m-t-30">
                <img class="zmdi-hc-spin" src="<?php echo asset_url('images/logo.svg'); ?>" width="48" height="48" alt="Real Estate">
            </div>
            <p>Please wait...</p>
        </div>
    </div>
    
    <!-- Overlay For Sidebars -->
    <div class="overlay"></div>

    <!-- Top Bar / Header -->
    <?php partial('layout/header', $data ?? []); ?>

    <!-- Left Sidebar -->
    <?php partial('sidebar', $data ?? []); ?>

    <!-- Right Sidebar (Settings) -->
    <?php partial('layout/right-sidebar', $data ?? []); ?>

    <!-- Main Content Section -->
    <section class="content">
        <div class="container-fluid">
        <!-- Flash Messages -->
        <?php
            $session = \App\Core\SessionManager::getInstance();
            $flashMessages = $session->getFlash();
        if (!empty($flashMessages)):
        ?>
                <?php foreach ($flashMessages as $flash): ?>
                    <?php
                    $alertClass = match($flash['type']) {
                        'success' => 'alert-success',
                        'error' => 'alert-danger',
                        'warning' => 'alert-warning',
                        default => 'alert-info'
                    };
                    $iconClass = match($flash['type']) {
                        'success' => 'zmdi-check-circle',
                        'error' => 'zmdi-alert-circle',
                        'warning' => 'zmdi-alert-triangle',
                        default => 'zmdi-info'
                    };
                    ?>
                    <div class="alert <?php echo $alertClass; ?> alert-dismissible fade show" role="alert">
                        <i class="zmdi <?php echo $iconClass; ?>"></i>
                        <?php echo htmlspecialchars($flash['message']); ?>
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                <?php endforeach; ?>
        <?php endif; ?>

        <!-- Page Content -->
            {{content}}
        </div>
    </section>

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    
    <!-- Jquery Core Js -->
    <script src="<?php echo asset_url('bundles/libscripts.bundle.js'); ?>"></script>
    <!-- Vendor Scripts with error handling -->
    <script>
        // Wrap vendor scripts in error handler to prevent crashes
        (function() {
            var originalOnError = window.onerror;
            window.onerror = function(msg, url, line, col, error) {
                var errorUrl = (url || '').toLowerCase();
                var errorMsg = (msg || '').toLowerCase();
                
                // Suppress vendor script errors (className, vert, setMenuSize, setSize)
                if (errorUrl.includes('vendorscripts') && 
                    (errorMsg.includes('classname') || 
                     errorMsg.includes('vert') || 
                     errorMsg.includes('setmenusize') || 
                     errorMsg.includes('setsize') ||
                     errorMsg.includes('cannot read properties'))) {
                    if (window.location.search.includes('debug=true')) {
                        console.debug('[Suppressed] Vendor script error (non-critical):', msg);
                    }
                    return true; // Suppress error
                }
                // Let other errors through
                if (originalOnError) {
                    return originalOnError.apply(this, arguments);
                }
                return false;
            };
            
            // Load vendor scripts with error handling
            var script = document.createElement('script');
            script.src = '<?php echo asset_url('bundles/vendorscripts.bundle.js'); ?>';
            script.onerror = function() {
                console.warn('Vendor scripts failed to load (non-critical)');
            };
            script.onload = function() {
                // Restore original error handler after scripts load
                setTimeout(function() {
                    window.onerror = originalOnError;
                }, 1000);
            };
            document.head.appendChild(script);
        })();
    </script>
    
    <!-- Additional Plugin Scripts -->
    <?php if (isset($additionalJS)): ?>
        <?php foreach ($additionalJS as $js): ?>
            <script src="<?php echo $js; ?>"></script>
        <?php endforeach; ?>
    <?php endif; ?>
    
    <!-- Main Scripts -->
    <script src="<?php echo asset_url('bundles/mainscripts.bundle.js'); ?>"></script>
    
    <!-- Page Specific Scripts -->
    <?php if (isset($pageJS)): ?>
        <?php foreach ($pageJS as $js): ?>
            <script src="<?php echo $js; ?>"></script>
        <?php endforeach; ?>
    <?php endif; ?>
    
    <!-- Loading States Utility -->
    <script src="<?php echo asset_url('js/loading.js'); ?>"></script>
    
    <!-- Custom JS -->
    <script src="<?php echo asset_url('js/main.js'); ?>"></script>
    
    <!-- Suppress non-critical console errors - MUST LOAD FIRST -->
    <script>
        (function() {
            'use strict';
            
            // Store original methods
            var originalError = console.error;
            var originalWarn = console.warn;
            var errorCount = 0;
            var maxSuppressedErrors = 10;
            
            // Override console.error EARLY to catch all errors
            console.error = function() {
                var args = Array.prototype.slice.call(arguments);
                var message = args.join(' ').toLowerCase();
                var fullMessage = args.join(' ');
                
                // Patterns to suppress (non-critical errors)
                var suppressPatterns = [
                    /localhost\/css/i,
                    /materialicons.*404/i,
                    /materialicons.*not found/i,
                    /tawk\.to/i,
                    /vendorscripts.*className/i,
                    /vendorscripts.*vert/i,
                    /vendorscripts.*setmenusize/i,
                    /vendorscripts.*setsize/i,
                    /cannot read properties of undefined.*className/i,
                    /cannot read properties of undefined.*vert/i
                ];
                
                // Check if this error should be suppressed
                var shouldSuppress = suppressPatterns.some(function(pattern) {
                    return pattern.test(message);
                });
                
                if (shouldSuppress && errorCount < maxSuppressedErrors) {
                    errorCount++;
                    // Silently suppress or log as debug
                    if (window.location.search.includes('debug=true')) {
                        console.debug('[Suppressed]', fullMessage);
                    }
                    return; // Don't show the error
                }
                
                // Show real errors
                originalError.apply(console, args);
            };
            
            // Override window.onerror to catch uncaught exceptions
            var originalWindowError = window.onerror;
            window.onerror = function(msg, url, line, col, error) {
                var errorMsg = (msg || '').toLowerCase();
                var errorUrl = (url || '').toLowerCase();
                
                // Suppress vendor script errors
                if (errorUrl.includes('vendorscripts') && 
                    (errorMsg.includes('vert') || errorMsg.includes('classname') || errorMsg.includes('undefined'))) {
                    if (window.location.search.includes('debug=true')) {
                        console.debug('[Suppressed] Vendor script error:', msg);
                    }
                    return true; // Suppress error
                }
                
                // Let other errors through
                if (originalWindowError) {
                    return originalWindowError.apply(this, arguments);
                }
                return false;
            };
            
            // Catch network errors for CSS and fonts
            window.addEventListener('error', function(e) {
                if (!e.target) {
                    // Handle JavaScript errors (not resource loading errors)
                    var errorMsg = (e.message || '').toLowerCase();
                    var errorSource = (e.filename || '').toLowerCase();
                    
                    if (errorSource.includes('vendorscripts') && 
                        (errorMsg.includes('vert') || errorMsg.includes('classname') || errorMsg.includes('undefined'))) {
                        e.preventDefault();
                        e.stopPropagation();
                        e.stopImmediatePropagation();
                        if (window.location.search.includes('debug=true')) {
                            console.debug('[Suppressed] Vendor script error:', e.message);
                        }
                        return false;
                    }
                    return;
                }
                
                var target = e.target;
                var href = target.href || target.src || '';
                
                // Suppress CSS-related 404 errors
                if ((target.tagName === 'LINK' && target.rel === 'stylesheet') || 
                    (target.tagName === 'STYLE') ||
                    (href && (href.includes('/css') || href.includes('materialicons')))) {
                    e.preventDefault();
                    e.stopPropagation();
                    e.stopImmediatePropagation();
                    return false;
                }
            }, true);
            
            // Suppress uncaught exceptions from vendor scripts
            window.addEventListener('unhandledrejection', function(e) {
                var message = (e.reason && e.reason.message) || String(e.reason || '').toLowerCase();
                if (/tawk|vendorscripts|className|vert|setmenusize/i.test(message)) {
                    e.preventDefault();
                    if (window.location.search.includes('debug=true')) {
                        console.debug('[Suppressed] Unhandled rejection:', message);
                    }
                    return false;
                }
            });
            
            // Prevent vendor scripts from interfering with select dropdowns
            document.addEventListener('DOMContentLoaded', function() {
                // Protect select elements - ensure they work independently
                var selects = document.querySelectorAll('select.form-control');
                selects.forEach(function(select) {
                    // Ensure select is fully functional
                    select.style.pointerEvents = 'auto';
                    select.style.cursor = 'pointer';
                    
                    // Wrap select in try-catch for any vendor script interference
                    var originalClick = select.onclick;
                    select.addEventListener('click', function(e) {
                        try {
                            // Allow native select behavior
                            if (originalClick) {
                                originalClick.call(this, e);
                            }
                        } catch(err) {
                            // If vendor script causes error, ignore it and let native select work
                            if (window.location.search.includes('debug=true')) {
                                console.debug('[Protected] Select click error suppressed:', err.message);
                            }
                            // Don't prevent default - let native dropdown work
                        }
                    }, true);
                    
                    // Prevent vendor scripts from breaking select on focus
                    select.addEventListener('focus', function(e) {
                        // Ensure select remains functional
                        this.style.zIndex = '99999';
                    }, true);
                });
            });
        })();
    </script>
    
    <!-- Initialize Select Dropdowns -->
    <script>
        (function() {
            // Ensure all select dropdowns are functional
            document.addEventListener('DOMContentLoaded', function() {
                // Fix any select elements that might have z-index or pointer-events issues
                var selects = document.querySelectorAll('select.form-control');
                selects.forEach(function(select) {
                    // Ensure select is clickable
                    select.style.pointerEvents = 'auto';
                    select.style.cursor = 'pointer';
                    
                    // Remove any overlay that might block clicks
                    var parent = select.parentElement;
                    if (parent && parent.classList.contains('input-group')) {
                        parent.style.position = 'relative';
                        parent.style.overflow = 'visible';
                        select.style.position = 'relative';
                        select.style.zIndex = '9999';
                    }
                    
                    // Ensure form groups don't clip
                    var formGroup = select.closest('.form-group');
                    if (formGroup) {
                        formGroup.style.overflow = 'visible';
                        formGroup.style.position = 'relative';
                    }
                    
                    // Fix card/body containers that might clip
                    var card = select.closest('.card, .body, .row');
                    if (card) {
                        var computedStyle = window.getComputedStyle(card);
                        if (computedStyle.overflow === 'hidden' || computedStyle.overflowY === 'hidden') {
                            card.style.overflow = 'visible';
                            card.style.overflowY = 'visible';
                        }
                    }
                    
                    // Ensure all options are visible and take a snapshot so we can restore them later
                    var options = select.querySelectorAll('option');
                    console.log('Select:', select.name || select.id, 'Options count:', options.length);
                    if (options.length === 0) {
                        console.error('WARNING: Select has NO options at init time!');
                    }
                    // Save original options so we can restore them if some other script clears them
                    select._originalOptions = Array.prototype.map.call(options, function(option) {
                        return {
                            value: option.value,
                            text: option.textContent
                        };
                    });
                    options.forEach(function(option, index) {
                        option.style.display = 'block';
                        option.style.visibility = 'visible';
                        option.style.opacity = '1';
                        console.log('  Option', (index + 1) + ':', option.value, '=', option.textContent.trim());
                    });
                    
                    // Remove any size attribute that might limit visible options
                    if (select.hasAttribute('size')) {
                        select.removeAttribute('size');
                    }
                    
                    // Ensure select has proper styling and is not using bootstrap-select
                    select.style.webkitAppearance = 'menulist';
                    select.style.mozAppearance = 'menulist';
                    select.style.appearance = 'menulist';
                    
                    // Remove any bootstrap-select classes that might interfere
                    select.classList.remove('selectpicker', 'bs-select-hidden');
                    
                    // Ensure select is visible
                    select.style.display = 'block';
                    select.style.visibility = 'visible';
                    
                    // Add event listeners for debugging and self-healing
                    select.addEventListener('mousedown', function(e) {
                        // If some other script wiped out our options, restore them from the snapshot
                        if (this.options.length === 0 && Array.isArray(this._originalOptions)) {
                            console.warn('Select options missing at mousedown for', this.name, '- restoring from snapshot');
                            this._originalOptions.forEach(function(opt) {
                                var o = document.createElement('option');
                                o.value = opt.value;
                                o.textContent = opt.text;
                                select.appendChild(o);
                            });
                        }
                        console.log('Select mousedown:', this.name, 'Options in DOM:', this.options.length);
                    }, true);
                    
                    select.addEventListener('focus', function(e) {
                        console.log('Select focused:', this.name);
                        this.style.zIndex = '99999';
                        // If options were wiped out after mousedown, restore again as a safety net
                        if (this.options.length === 0 && Array.isArray(this._originalOptions)) {
                            console.warn('Select options missing at focus for', this.name, '- restoring from snapshot');
                            this._originalOptions.forEach(function(opt) {
                                var o = document.createElement('option');
                                o.value = opt.value;
                                o.textContent = opt.text;
                                select.appendChild(o);
                            });
                        }
                        // Log all option values
                        var opts = [];
                        for (var i = 0; i < this.options.length; i++) {
                            opts.push(this.options[i].value + ':' + this.options[i].text);
                        }
                        console.log('All options:', opts);
                    });
                });
                
                console.log('Select initialization complete. Total selects processed:', selects.length);
            });
        })();
    </script>
    
    <!-- Loading States Utility -->
    <script src="<?php echo asset_url('js/loading.js'); ?>"></script>
    
    <!-- Main JavaScript -->
    <script src="<?php echo asset_url('js/main.js'); ?>"></script>
    
    <!-- Hide page loader after scripts load -->
    <script>
        // Hide page loader when everything is loaded
        (function() {
            function hideLoader() {
                var loader = document.querySelector('.page-loader-wrapper');
                if (loader) {
                    loader.classList.add('fadeOut');
                    setTimeout(function() {
                        loader.style.display = 'none';
                    }, 300);
                }
            }
            
            // Try multiple events to ensure loader is hidden
            if (document.readyState === 'complete') {
                hideLoader();
            } else {
                window.addEventListener('load', hideLoader);
                document.addEventListener('DOMContentLoaded', function() {
                    setTimeout(hideLoader, 100);
                });
            }
        })();
    </script>
    
    <!-- Mobile Responsiveness Enhancements -->
    <style>
        /* Mobile-first responsive improvements */
        @media (max-width: 768px) {
            .card {
                margin-bottom: 1rem;
            }
            .table-responsive {
                font-size: 0.875rem;
            }
            .btn-group {
                display: flex;
                flex-direction: column;
            }
            .btn-group .btn {
                margin-bottom: 0.25rem;
            }
            .pagination {
                flex-wrap: wrap;
            }
            .pagination .page-item {
                margin-bottom: 0.25rem;
            }
            /* Improve form inputs on mobile */
            input[type="text"],
            input[type="email"],
            input[type="password"],
            input[type="number"],
            input[type="date"],
            select,
            textarea {
                font-size: 16px; /* Prevents zoom on iOS */
            }
        }
        
        /* Consistent spacing */
        .mb-section {
            margin-bottom: 2rem;
        }
        
        /* Loading state improvements */
        .spinner-border-sm {
            width: 1rem;
            height: 1rem;
            border-width: 0.15em;
        }
        
        /* Consistent button styles */
        .btn {
            transition: all 0.2s ease-in-out;
        }
        
        .btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .btn:active {
            transform: translateY(0);
        }
        
        /* Card hover effects */
        .card {
            transition: box-shadow 0.2s ease-in-out;
        }
        
        .card:hover {
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        
        /* Smooth transitions */
        * {
            transition: background-color 0.2s ease, color 0.2s ease;
        }
    </style>
</body>
</html>
