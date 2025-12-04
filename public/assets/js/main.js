/**
 * Main JavaScript File
 * Real Estate Admin Portal
 */

(function() {
    'use strict';

    // Initialize when DOM is ready
    document.addEventListener('DOMContentLoaded', function() {
        // Hide page loader
        hidePageLoader();
        
        initSidebar();
        initTooltips();
        initConfirmDialogs();
        initAutoDismissAlerts();
    });

    // Also hide loader when window loads (fallback)
    window.addEventListener('load', function() {
        hidePageLoader();
    });

    /**
     * Hide page loader
     */
    function hidePageLoader() {
        const pageLoader = document.querySelector('.page-loader-wrapper');
        if (pageLoader) {
            pageLoader.style.display = 'none';
            pageLoader.classList.add('fadeOut');
        }
    }

    /**
     * Sidebar Toggle
     */
    function initSidebar() {
        const sidebar = document.getElementById('sidebar');
        const toggleBtn = document.getElementById('sidebarToggleBtn');
        const sidebarToggle = document.getElementById('sidebarToggle');

        if (toggleBtn && sidebar) {
            toggleBtn.addEventListener('click', function() {
                sidebar.classList.toggle('collapsed');
                if (window.innerWidth <= 768) {
                    sidebar.classList.toggle('show');
                }
            });
        }

        if (sidebarToggle && sidebar) {
            sidebarToggle.addEventListener('click', function() {
                sidebar.classList.toggle('collapsed');
                if (window.innerWidth <= 768) {
                    sidebar.classList.toggle('show');
                }
            });
        }

        // Close sidebar on mobile when clicking outside
        document.addEventListener('click', function(e) {
            if (window.innerWidth <= 768 && sidebar && !sidebar.contains(e.target) && !toggleBtn.contains(e.target)) {
                sidebar.classList.remove('show');
            }
        });
    }

    /**
     * Initialize Bootstrap Tooltips
     */
    function initTooltips() {
        const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        tooltipTriggerList.map(function(tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    }

    /**
     * Initialize Confirm Dialogs
     */
    function initConfirmDialogs() {
        document.querySelectorAll('[data-confirm]').forEach(function(element) {
            element.addEventListener('click', function(e) {
                const message = this.getAttribute('data-confirm');
                if (!confirm(message)) {
                    e.preventDefault();
                    return false;
                }
            });
        });
    }

    /**
     * Auto-dismiss alerts after 5 seconds
     */
    function initAutoDismissAlerts() {
        const alerts = document.querySelectorAll('.alert:not(.alert-permanent)');
        alerts.forEach(function(alert) {
            setTimeout(function() {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            }, 5000);
        });
    }

    /**
     * AJAX Helper Functions
     */
    window.AjaxHelper = {
        /**
         * Submit form via AJAX
         */
        submitForm: function(formSelector, options) {
            const form = typeof formSelector === 'string' 
                ? document.querySelector(formSelector) 
                : formSelector;
            
            if (!form) {
                console.error('Form not found');
                return;
            }

            const defaultOptions = {
                method: form.method || 'POST',
                url: form.action || window.location.href,
                beforeSend: function() {},
                success: function(response) {},
                error: function(xhr, status, error) {},
                complete: function() {}
            };

            options = Object.assign({}, defaultOptions, options);

            form.addEventListener('submit', function(e) {
                e.preventDefault();

                const formData = new FormData(form);
                const submitBtn = form.querySelector('button[type="submit"]');
                const originalText = submitBtn ? submitBtn.innerHTML : '';

                // Show loading state
                if (submitBtn) {
                    submitBtn.disabled = true;
                    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Loading...';
                }

                options.beforeSend();

                fetch(options.url, {
                    method: options.method,
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    options.success(data);
                })
                .catch(error => {
                    options.error(null, 'error', error);
                })
                .finally(() => {
                    if (submitBtn) {
                        submitBtn.disabled = false;
                        submitBtn.innerHTML = originalText;
                    }
                    options.complete();
                });
            });
        },

        /**
         * Fetch data via AJAX
         */
        fetch: function(url, options) {
            const defaultOptions = {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Content-Type': 'application/json'
                },
                beforeSend: function() {},
                success: function(response) {},
                error: function(xhr, status, error) {},
                complete: function() {}
            };

            options = Object.assign({}, defaultOptions, options);

            options.beforeSend();

            return fetch(url, {
                method: options.method,
                headers: options.headers,
                body: options.data ? JSON.stringify(options.data) : null
            })
            .then(response => response.json())
            .then(data => {
                options.success(data);
                return data;
            })
            .catch(error => {
                options.error(null, 'error', error);
                throw error;
            })
            .finally(() => {
                options.complete();
            });
        },

        /**
         * Delete with confirmation
         */
        delete: function(url, options) {
            const defaultOptions = {
                confirmMessage: 'Are you sure you want to delete this item?',
                success: function() {},
                error: function() {}
            };

            options = Object.assign({}, defaultOptions, options);

            if (!confirm(options.confirmMessage)) {
                return;
            }

            return this.fetch(url, {
                method: 'DELETE',
                success: options.success,
                error: options.error
            });
        }
    };

    /**
     * Show loading spinner
     */
    window.showLoading = function(element) {
        if (typeof element === 'string') {
            element = document.querySelector(element);
        }
        if (element) {
            element.innerHTML = '<div class="text-center py-5"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>';
        }
    };

    /**
     * Show toast notification
     */
    window.showToast = function(message, type = 'info') {
        const toastContainer = document.getElementById('toast-container') || createToastContainer();
        
        const toast = document.createElement('div');
        toast.className = `toast align-items-center text-white bg-${type} border-0`;
        toast.setAttribute('role', 'alert');
        toast.innerHTML = `
            <div class="d-flex">
                <div class="toast-body">${message}</div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        `;

        toastContainer.appendChild(toast);
        const bsToast = new bootstrap.Toast(toast);
        bsToast.show();

        toast.addEventListener('hidden.bs.toast', function() {
            toast.remove();
        });
    };

    function createToastContainer() {
        const container = document.createElement('div');
        container.id = 'toast-container';
        container.className = 'toast-container position-fixed top-0 end-0 p-3';
        container.style.zIndex = '9999';
        document.body.appendChild(container);
        return container;
    }

    /**
     * Format currency
     */
    window.formatCurrency = function(amount, currency = 'NGN') {
        return new Intl.NumberFormat('en-NG', {
            style: 'currency',
            currency: currency
        }).format(amount);
    };

    /**
     * Format date
     */
    window.formatDate = function(date, format = 'short') {
        const dateObj = new Date(date);
        const options = format === 'long' 
            ? { year: 'numeric', month: 'long', day: 'numeric' }
            : { year: 'numeric', month: 'short', day: 'numeric' };
        return dateObj.toLocaleDateString('en-NG', options);
    };

})();

