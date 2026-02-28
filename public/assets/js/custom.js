/**
 * INLAND MLM - Custom JavaScript
 * Senior UI/UX Optimized Interactions
 */

(function() {
    'use strict';

    // ========== Document Ready ==========
    document.addEventListener('DOMContentLoaded', function() {
        initializeApp();
    });

    function initializeApp() {
        initAnimations();
        initTooltips();
        initFormValidation();
        initDataTables();
        initCharts();
        initNotifications();
        initSmoothScroll();
        initCounters();
        initCopyToClipboard();
        initPasswordToggle();
        initAutoSave();
    }

    // ========== Animations ==========
    function initAnimations() {
        // Fade in elements on scroll
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('fade-in-up');
                    observer.unobserve(entry.target);
                }
            });
        }, observerOptions);

        // Observe all cards and stats
        document.querySelectorAll('.card, .stats-card').forEach(el => {
            observer.observe(el);
        });

        // Add stagger animation to table rows
        const tableRows = document.querySelectorAll('.table tbody tr');
        tableRows.forEach((row, index) => {
            row.style.animationDelay = `${index * 50}ms`;
        });
    }

    // ========== Bootstrap Tooltips ==========
    function initTooltips() {
        const tooltipTriggerList = [].slice.call(
            document.querySelectorAll('[data-bs-toggle="tooltip"]')
        );
        tooltipTriggerList.map(function(tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    }

    // ========== Form Validation ==========
    function initFormValidation() {
        const forms = document.querySelectorAll('.needs-validation');
        
        Array.from(forms).forEach(form => {
            form.addEventListener('submit', event => {
                if (!form.checkValidity()) {
                    event.preventDefault();
                    event.stopPropagation();
                    
                    // Scroll to first error
                    const firstInvalid = form.querySelector(':invalid');
                    if (firstInvalid) {
                        firstInvalid.scrollIntoView({ 
                            behavior: 'smooth', 
                            block: 'center' 
                        });
                        firstInvalid.focus();
                    }
                }
                form.classList.add('was-validated');
            }, false);
        });

        // Real-time validation
        const inputs = document.querySelectorAll('input, select, textarea');
        inputs.forEach(input => {
            input.addEventListener('blur', function() {
                if (this.checkValidity()) {
                    this.classList.remove('is-invalid');
                    this.classList.add('is-valid');
                } else {
                    this.classList.remove('is-valid');
                    this.classList.add('is-invalid');
                }
            });
        });
    }

    // ========== Enhanced DataTables ==========
    function initDataTables() {
        const tables = document.querySelectorAll('.data-table');
        tables.forEach(table => {
            // Add search functionality
            const searchInput = document.createElement('input');
            searchInput.type = 'text';
            searchInput.placeholder = 'Search...';
            searchInput.className = 'form-control mb-3';
            
            const tableParent = table.parentElement;
            if (tableParent) {
                tableParent.insertBefore(searchInput, table);
                
                searchInput.addEventListener('keyup', function() {
                    const searchTerm = this.value.toLowerCase();
                    const rows = table.querySelectorAll('tbody tr');
                    
                    rows.forEach(row => {
                        const text = row.textContent.toLowerCase();
                        row.style.display = text.includes(searchTerm) ? '' : 'none';
                    });
                });
            }
        });
    }

    // ========== Charts Initialization ==========
    function initCharts() {
        // Check if Chart.js is loaded
        if (typeof Chart === 'undefined') return;

        // Initialize any chart canvases
        const chartElements = document.querySelectorAll('canvas[data-chart]');
        chartElements.forEach(canvas => {
            const chartType = canvas.dataset.chart;
            const chartData = JSON.parse(canvas.dataset.chartData || '{}');
            
            new Chart(canvas, {
                type: chartType,
                data: chartData,
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    plugins: {
                        legend: {
                            position: 'bottom',
                        }
                    },
                    animation: {
                        duration: 2000,
                        easing: 'easeInOutQuart'
                    }
                }
            });
        });
    }

    // ========== Toast Notifications ==========
    function initNotifications() {
        window.showNotification = function(message, type = 'info') {
            const toastContainer = document.getElementById('toast-container') || createToastContainer();
            
            const toast = document.createElement('div');
            toast.className = `toast align-items-center text-white bg-${type} border-0`;
            toast.setAttribute('role', 'alert');
            toast.innerHTML = `
                <div class="d-flex">
                    <div class="toast-body">
                        <i class="bi bi-check-circle me-2"></i>
                        ${message}
                    </div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
                </div>
            `;
            
            toastContainer.appendChild(toast);
            const bsToast = new bootstrap.Toast(toast, { delay: 3000 });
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

        // Auto-dismiss alerts
        const alerts = document.querySelectorAll('.alert:not(.alert-permanent)');
        alerts.forEach(alert => {
            setTimeout(() => {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            }, 5000);
        });
    }

    // ========== Smooth Scroll ==========
    function initSmoothScroll() {
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                const href = this.getAttribute('href');
                if (href === '#') return;
                
                e.preventDefault();
                const target = document.querySelector(href);
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    }

    // ========== Counter Animation ==========
    function initCounters() {
        const counters = document.querySelectorAll('[data-counter]');
        
        counters.forEach(counter => {
            const target = parseFloat(counter.dataset.counter);
            const duration = parseInt(counter.dataset.duration || 2000);
            const start = 0;
            const increment = target / (duration / 16);
            
            let current = start;
            const timer = setInterval(() => {
                current += increment;
                if (current >= target) {
                    current = target;
                    clearInterval(timer);
                }
                
                // Format number
                const formatted = new Intl.NumberFormat('en-US', {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                }).format(current);
                
                counter.textContent = formatted;
            }, 16);
        });
    }

    // ========== Copy to Clipboard ==========
    function initCopyToClipboard() {
        window.copyToClipboard = function(text, element) {
            navigator.clipboard.writeText(text).then(() => {
                if (element) {
                    const originalText = element.innerHTML;
                    element.innerHTML = '<i class="bi bi-check"></i> Copied!';
                    element.classList.add('btn-success');
                    
                    setTimeout(() => {
                        element.innerHTML = originalText;
                        element.classList.remove('btn-success');
                    }, 2000);
                }
                showNotification('Copied to clipboard!', 'success');
            }).catch(err => {
                showNotification('Failed to copy', 'danger');
            });
        };

        // Add copy buttons to code blocks
        document.querySelectorAll('.copy-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const text = this.dataset.copy;
                copyToClipboard(text, this);
            });
        });
    }

    // ========== Password Toggle ==========
    function initPasswordToggle() {
        const toggleButtons = document.querySelectorAll('.toggle-password');
        
        toggleButtons.forEach(button => {
            button.addEventListener('click', function() {
                const input = document.querySelector(this.dataset.target);
                if (input) {
                    const type = input.type === 'password' ? 'text' : 'password';
                    input.type = type;
                    
                    const icon = this.querySelector('i');
                    if (icon) {
                        icon.classList.toggle('bi-eye');
                        icon.classList.toggle('bi-eye-slash');
                    }
                }
            });
        });
    }

    // ========== Auto Save Forms ==========
    function initAutoSave() {
        const autoSaveForms = document.querySelectorAll('[data-autosave]');
        
        autoSaveForms.forEach(form => {
            const formId = form.id || 'form-' + Date.now();
            
            // Load saved data
            const savedData = localStorage.getItem('autosave-' + formId);
            if (savedData) {
                const data = JSON.parse(savedData);
                Object.keys(data).forEach(key => {
                    const input = form.querySelector(`[name="${key}"]`);
                    if (input && input.type !== 'password') {
                        input.value = data[key];
                    }
                });
            }
            
            // Save on input
            form.addEventListener('input', debounce(function() {
                const formData = new FormData(form);
                const data = {};
                formData.forEach((value, key) => {
                    data[key] = value;
                });
                localStorage.setItem('autosave-' + formId, JSON.stringify(data));
            }, 1000));
            
            // Clear on submit
            form.addEventListener('submit', function() {
                localStorage.removeItem('autosave-' + formId);
            });
        });
    }

    // ========== Utility Functions ==========
    function debounce(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    }

    // ========== AJAX Form Submission ==========
    window.submitFormAjax = function(form, callback) {
        const formData = new FormData(form);
        const url = form.action;
        const method = form.method || 'POST';
        
        fetch(url, {
            method: method,
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        })
        .then(response => response.json())
        .then(data => {
            if (callback) callback(data);
            if (data.message) {
                showNotification(data.message, data.success ? 'success' : 'danger');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('An error occurred', 'danger');
        });
    };

    // ========== Confirmation Dialogs ==========
    window.confirmAction = function(message, callback) {
        if (confirm(message)) {
            callback();
        }
    };

    // ========== Loading State ==========
    window.setLoading = function(element, loading = true) {
        if (loading) {
            element.disabled = true;
            element.dataset.originalHtml = element.innerHTML;
            element.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Loading...';
        } else {
            element.disabled = false;
            element.innerHTML = element.dataset.originalHtml || element.innerHTML;
        }
    };

    // ========== Format Currency ==========
    window.formatCurrency = function(amount) {
        return new Intl.NumberFormat('en-US', {
            style: 'currency',
            currency: 'USD'
        }).format(amount);
    };

    // ========== Format Date ==========
    window.formatDate = function(date, format = 'short') {
        const options = {
            short: { year: 'numeric', month: 'short', day: 'numeric' },
            long: { year: 'numeric', month: 'long', day: 'numeric', hour: '2-digit', minute: '2-digit' },
            time: { hour: '2-digit', minute: '2-digit' }
        };
        
        return new Intl.DateTimeFormat('en-US', options[format] || options.short).format(new Date(date));
    };

    // ========== Console Welcome Message ==========
    console.log(
        '%c🚀 Inland MLM System',
        'color: #667eea; font-size: 24px; font-weight: bold;'
    );
    console.log(
        '%cDeveloped with ❤️ by Senior UI/UX Team',
        'color: #764ba2; font-size: 14px;'
    );

})();
