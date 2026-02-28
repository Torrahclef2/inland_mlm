<div class="notification-bell-wrapper">
    <button class="notification-bell" id="notificationBell" type="button" aria-label="Notifications">
        <i class="bi bi-bell"></i>
        <span class="notification-badge" id="notificationBadge" style="display: none;">0</span>
    </button>

    <!-- Notification Panel -->
    <div class="notification-panel" id="notificationPanel">
        <div class="notification-panel-header">
            <h3>Notifications</h3>
            <button class="close-btn" id="closeNotificationBtn" type="button" aria-label="Close notifications">
                <i class="bi bi-x"></i>
            </button>
        </div>

        <div class="notification-panel-content" id="notificationContent">
            <div class="notification-loading">
                <div class="spinner"></div>
                <p>Loading notifications...</p>
            </div>
        </div>

        <div class="notification-panel-footer">
            <a href="{{ route('admin.notifications.index') }}" class="view-all-btn">
                View All Notifications
                <i class="bi bi-arrow-right"></i>
            </a>
        </div>
    </div>
</div>

<script>
    console.log('[NotificationManager] Initializing notification system');
    
    /**
     * NotificationManager - Professional notification system
     * Handles all notification panel interactions with proper resource management
     */
    const NotificationManager = (() => {
        // Private state
        let state = {
            isLoading: false,
            isOpen: false,
            closeHandler: null,
            updateInterval: null,
            retryAttempts: 0,
            maxRetries: 3
        };

        // Cache DOM elements
        let elements = {
            bell: null,
            panel: null,
            content: null,
            badge: null,
            sidebarBadge: null,
            closeBtn: null
        };

        /**
         * Initialize DOM elements
         */
        const initElements = () => {
            elements.bell = document.getElementById('notificationBell');
            elements.panel = document.getElementById('notificationPanel');
            elements.content = document.getElementById('notificationContent');
            elements.badge = document.getElementById('notificationBadge');
            elements.sidebarBadge = document.getElementById('notificationSidebarBadge');
            elements.closeBtn = document.getElementById('closeNotificationBtn');
            
            console.log('[NotificationManager] Elements initialized:', {
                bell: !!elements.bell,
                panel: !!elements.panel,
                closeBtn: !!elements.closeBtn
            });
        };

        /**
         * Debounce function to prevent excessive API calls
         */
        const debounce = (func, delay) => {
            let timeoutId;
            return (...args) => {
                clearTimeout(timeoutId);
                timeoutId = setTimeout(() => func(...args), delay);
            };
        };

        /**
         * Format timestamp to relative time
         */
        const getTimeAgo = (timestamp) => {
            const date = new Date(timestamp);
            const now = new Date();
            const seconds = Math.floor((now - date) / 1000);
            
            if (seconds < 60) return 'Just now';
            if (seconds < 3600) return Math.floor(seconds / 60) + 'm ago';
            if (seconds < 86400) return Math.floor(seconds / 3600) + 'h ago';
            if (seconds < 604800) return Math.floor(seconds / 86400) + 'd ago';
            return date.toLocaleDateString();
        };

        /**
         * Handle fetch errors with retry logic
         */
        const fetchWithRetry = async (url, options = {}) => {
            try {
                const response = await fetch(url);
                
                if (!response.ok) {
                    throw new Error(`HTTP ${response.status}`);
                }
                
                state.retryAttempts = 0;
                return await response.json();
            } catch (error) {
                console.error('[NotificationManager] Fetch error:', error);
                
                if (state.retryAttempts < state.maxRetries) {
                    state.retryAttempts++;
                    await new Promise(resolve => setTimeout(resolve, 1000 * state.retryAttempts));
                    return fetchWithRetry(url, options);
                }
                
                throw error;
            }
        };

        /**
         * Render notification items
         */
        const renderNotifications = (notifications) => {
            if (!elements.content) return;

            if (!notifications || notifications.length === 0) {
                elements.content.innerHTML = `
                    <div class="empty-notifications">
                        <i class="bi bi-inbox"></i>
                        <p>No notifications</p>
                    </div>
                `;
                return;
            }

            const html = notifications.map(n => {
                const unreadClass = !n.is_read ? 'unread' : '';
                const link = n.link || '#';
                
                return `
                    <button class="notification-item-mini ${unreadClass}" data-link="${escapeHtml(link)}" type="button" style="width: 100%; text-align: left; background: none; border: none; padding: 0; cursor: pointer;">
                        <div class="notification-item-mini-icon" aria-hidden="true">
                            <i class="bi ${n.icon}"></i>
                        </div>
                        <div class="notification-item-mini-content">
                            <h4 class="notification-item-mini-title">${escapeHtml(n.title)}</h4>
                            <p class="notification-item-mini-message">${escapeHtml(n.message)}</p>
                            <div class="notification-item-mini-time">${getTimeAgo(n.created_at)}</div>
                        </div>
                    </button>
                `;
            }).join('');

            elements.content.innerHTML = html;
            
            // Add click handlers to notification buttons
            elements.content.querySelectorAll('.notification-item-mini').forEach(button => {
                button.addEventListener('click', (e) => {
                    console.log('[NotificationManager] Notification item clicked');
                    const link = button.getAttribute('data-link');
                    if (link && link !== '#') {
                        console.log('[NotificationManager] Navigating to:', link);
                        window.location.href = link;
                    }
                }, false);
            });
        };

        /**
         * Escape HTML to prevent XSS
         */
        const escapeHtml = (text) => {
            const map = {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            };
            return text.replace(/[&<>"']/g, m => map[m]);
        };

        /**
         * Load notifications from server
         */
        const loadNotifications = async () => {
            if (state.isLoading) return;
            
            state.isLoading = true;
            
            if (elements.content) {
                elements.content.innerHTML = `
                    <div class="notification-loading">
                        <div class="spinner"></div>
                        <p>Loading notifications...</p>
                    </div>
                `;
            }

            try {
                const data = await fetchWithRetry('{{ route("admin.notifications.recent") }}?limit=5');
                renderNotifications(data);
            } catch (error) {
                if (elements.content) {
                    elements.content.innerHTML = `
                        <div class="empty-notifications">
                            <i class="bi bi-exclamation-circle"></i>
                            <p>Failed to load notifications</p>
                        </div>
                    `;
                }
            } finally {
                state.isLoading = false;
            }
        };

        /**
         * Update badge count
         */
        const updateBadgeCount = async () => {
            try {
                const data = await fetchWithRetry('{{ route("admin.notifications.count") }}');
                
                // Update header badge
                if (elements.badge) {
                    if (data.count > 0) {
                        elements.badge.textContent = data.count > 9 ? '9+' : data.count;
                        elements.badge.style.display = 'flex';
                        elements.badge.setAttribute('aria-label', `${data.count} unread notifications`);
                    } else {
                        elements.badge.style.display = 'none';
                    }
                }
                
                // Update sidebar badge
                if (elements.sidebarBadge) {
                    if (data.count > 0) {
                        elements.sidebarBadge.textContent = data.count > 9 ? '9+' : data.count;
                        elements.sidebarBadge.style.display = 'inline-flex';
                    } else {
                        elements.sidebarBadge.style.display = 'none';
                    }
                }
            } catch (error) {
                console.error('[NotificationManager] Failed to update badge count:', error);
            }
        };

        /**
         * Handle outside click to close panel
         */
        const handleOutsideClick = (e) => {
            if (!elements.panel || !elements.bell || !state.isOpen) return;
            
            // Check if click is outside panel and bell
            if (!elements.panel.contains(e.target) && !elements.bell.contains(e.target)) {
                console.log('[NotificationManager] Outside click detected - closing');
                close();
            }
        };

        /**
         * Toggle notification panel
         */
        const toggle = () => {
            console.log('[NotificationManager] Toggle called, isOpen:', state.isOpen);
            if (state.isOpen) {
                close();
            } else {
                open();
            }
        };

        /**
         * Open notification panel
         */
        const open = () => {
            if (!elements.panel) return;
            
            console.log('[NotificationManager] Opening panel');
            elements.panel.classList.add('active');
            state.isOpen = true;
            loadNotifications();

            // Attach click handler if not already attached
            if (!state.closeHandler) {
                state.closeHandler = handleOutsideClick;
                document.addEventListener('click', state.closeHandler, true);
            }
        };

        /**
         * Close notification panel
         */
        const close = () => {
            if (!elements.panel) return;
            
            console.log('[NotificationManager] Closing panel');
            elements.panel.classList.remove('active');
            state.isOpen = false;
        };

        /**
         * Initialize the notification system
         */
        const init = () => {
            console.log('[NotificationManager] Init called');
            
            initElements();
            
            if (!elements.bell || !elements.panel) {
                console.error('[NotificationManager] Required elements not found');
                return;
            }

            // Bell button click handler - DIRECT ASSIGNMENT ONLY
            elements.bell.onclick = function(e) {
                console.log('[NotificationManager] Bell clicked');
                e.preventDefault();
                e.stopPropagation();
                toggle();
                return false;
            };

            // Close button click handler - DIRECT ASSIGNMENT ONLY
            if (elements.closeBtn) {
                elements.closeBtn.onclick = function(e) {
                    console.log('[NotificationManager] Close button clicked');
                    e.preventDefault();
                    e.stopPropagation();
                    close();
                    return false;
                };
            }

            // Prevent propagation inside panel
            elements.panel.addEventListener('click', function(e) {
                e.stopPropagation();
            }, false);

            // Document-level close handler (bubble phase, NOT capture)
            // Store the reference so we can remove it later
            state.closeHandler = handleOutsideClick;
            document.addEventListener('click', state.closeHandler, false);

            // Initial load
            updateBadgeCount();

            // Update badges every 30 seconds
            state.updateInterval = setInterval(updateBadgeCount, 30000);
            
            console.log('[NotificationManager] Initialization complete');
        };

        /**
         * Cleanup and destroy
         */
        const destroy = () => {
            console.log('[NotificationManager] Destroying');
            if (state.updateInterval) {
                clearInterval(state.updateInterval);
            }
            if (state.closeHandler && typeof state.closeHandler === 'function') {
                document.removeEventListener('click', state.closeHandler, false);
            }
        };

        // Public API
        return {
            init,
            destroy,
            toggle,
            open,
            close,
            updateBadgeCount,
            loadNotifications
        };
    })();

    // Initialize when DOM is ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', () => {
            console.log('[NotificationManager] DOMContentLoaded event fired');
            NotificationManager.init();
        });
    } else {
        console.log('[NotificationManager] DOM already loaded, initializing immediately');
        NotificationManager.init();
    }

    // Cleanup on page unload
    window.addEventListener('beforeunload', NotificationManager.destroy);
</script>
