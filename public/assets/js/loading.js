/**
 * Loading States Utility
 * Provides consistent loading indicators across the application
 */

(function() {
    'use strict';

    // Create loading overlay element
    const loadingOverlay = document.createElement('div');
    loadingOverlay.id = 'loading-overlay';
    loadingOverlay.className = 'loading-overlay';
    loadingOverlay.innerHTML = `
        <div class="loading-spinner">
            <div class="spinner-border text-primary" role="status">
                <span class="sr-only">Loading...</span>
            </div>
            <p class="mt-3 text-muted">Please wait...</p>
        </div>
    `;
    
    // Add styles
    const style = document.createElement('style');
    style.textContent = `
        .loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.9);
            z-index: 999999;
            display: none;
            align-items: center;
            justify-content: center;
            flex-direction: column;
        }
        .loading-overlay.show {
            display: flex;
        }
        .loading-spinner {
            text-align: center;
        }
        .spinner-border {
            width: 3rem;
            height: 3rem;
            border-width: 0.3em;
        }
        .btn-loading {
            position: relative;
            pointer-events: none;
            opacity: 0.7;
        }
        .btn-loading::after {
            content: '';
            position: absolute;
            width: 16px;
            height: 16px;
            top: 50%;
            left: 50%;
            margin-left: -8px;
            margin-top: -8px;
            border: 2px solid #ffffff;
            border-radius: 50%;
            border-top-color: transparent;
            animation: spinner 0.6s linear infinite;
        }
        @keyframes spinner {
            to { transform: rotate(360deg); }
        }
        .form-loading {
            opacity: 0.6;
            pointer-events: none;
        }
    `;
    document.head.appendChild(style);
    document.body.appendChild(loadingOverlay);

    /**
     * Show loading overlay
     */
    window.showLoading = function(message) {
        if (message) {
            const messageEl = loadingOverlay.querySelector('p');
            if (messageEl) messageEl.textContent = message;
        }
        loadingOverlay.classList.add('show');
    };

    /**
     * Hide loading overlay
     */
    window.hideLoading = function() {
        loadingOverlay.classList.remove('show');
    };

    /**
     * Show button loading state
     */
    window.setButtonLoading = function(button, loading) {
        if (typeof button === 'string') {
            button = document.querySelector(button);
        }
        if (!button) return;
        
        if (loading) {
            button.classList.add('btn-loading');
            button.disabled = true;
            button.dataset.originalText = button.innerHTML;
            button.innerHTML = '<span class="sr-only">Loading...</span>';
        } else {
            button.classList.remove('btn-loading');
            button.disabled = false;
            if (button.dataset.originalText) {
                button.innerHTML = button.dataset.originalText;
                delete button.dataset.originalText;
            }
        }
    };

    /**
     * Show form loading state
     */
    window.setFormLoading = function(form, loading) {
        if (typeof form === 'string') {
            form = document.querySelector(form);
        }
        if (!form) return;
        
        if (loading) {
            form.classList.add('form-loading');
            const buttons = form.querySelectorAll('button[type="submit"], input[type="submit"]');
            buttons.forEach(btn => setButtonLoading(btn, true));
        } else {
            form.classList.remove('form-loading');
            const buttons = form.querySelectorAll('button[type="submit"], input[type="submit"]');
            buttons.forEach(btn => setButtonLoading(btn, false));
        }
    };

    // Auto-handle form submissions
    document.addEventListener('DOMContentLoaded', function() {
        // Handle all form submissions
        document.addEventListener('submit', function(e) {
            const form = e.target;
            if (form.tagName === 'FORM' && !form.dataset.noLoading) {
                // Don't show loading for file uploads (they have their own progress)
                if (form.querySelector('input[type="file"]')) {
                    return;
                }
                
                setFormLoading(form, true);
                
                // Reset after 10 seconds as fallback
                setTimeout(function() {
                    setFormLoading(form, false);
                }, 10000);
            }
        });

        // Handle AJAX form submissions
        document.addEventListener('ajaxStart', function() {
            showLoading();
        });

        document.addEventListener('ajaxStop', function() {
            hideLoading();
        });

        // Handle link clicks that trigger navigation
        document.addEventListener('click', function(e) {
            const link = e.target.closest('a[href]');
            if (link && link.href && !link.href.startsWith('#') && !link.href.startsWith('javascript:')) {
                // Don't show loading for external links or same-page anchors
                if (link.href.startsWith('http') && !link.href.includes(window.location.hostname)) {
                    return;
                }
                
                // Show loading for navigation links
                if (link.dataset.loading !== 'false') {
                    setTimeout(function() {
                        showLoading('Navigating...');
                    }, 100);
                }
            }
        });
    });
})();

