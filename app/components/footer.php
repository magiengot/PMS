        </div>
    </main>
    
    <!-- Enhanced Footer with Better Information -->
    <footer class="enhanced-footer">
        <div class="footer-content">
            <!-- Footer Navigation -->
            <div class="footer-nav">
                <div class="footer-section">
                    <h4>Navigation</h4>
                    <ul>
                        <li><a href="<?php 
                            // Smart path detection for dashboard
                            if (strpos($_SERVER['PHP_SELF'], '/app/products/') !== false || 
                                strpos($_SERVER['PHP_SELF'], '/app/admin/') !== false || 
                                strpos($_SERVER['PHP_SELF'], '/app/auth/') !== false) {
                                echo '../' . ((isset($isLoggedIn) && $isLoggedIn) ? ($isAdmin ? 'admin-dashboard.php' : 'user-dashboard.php') : 'user-dashboard.php');
                            } elseif (strpos($_SERVER['PHP_SELF'], '/app/') !== false) {
                                echo ((isset($isLoggedIn) && $isLoggedIn) ? ($isAdmin ? 'admin-dashboard.php' : 'user-dashboard.php') : 'user-dashboard.php');
                            } else {
                                echo 'app/' . ((isset($isLoggedIn) && $isLoggedIn) ? ($isAdmin ? 'admin-dashboard.php' : 'user-dashboard.php') : 'user-dashboard.php');
                            }
                        ?>">
                            <i class="fas fa-tachometer-alt"></i> Dashboard
                        </a></li>
                        <?php if(isset($isLoggedIn) && $isLoggedIn): ?>
                            <li><a href="<?php 
                                // Smart path detection for profile
                                if (strpos($_SERVER['PHP_SELF'], '/app/products/') !== false || 
                                    strpos($_SERVER['PHP_SELF'], '/app/admin/') !== false || 
                                    strpos($_SERVER['PHP_SELF'], '/app/auth/') !== false) {
                                    echo '../auth/profile.php';
                                } else {
                                    echo 'auth/profile.php';
                                }
                            ?>">
                                <i class="fas fa-user"></i> My Profile
                            </a></li>
                            <li><a href="<?php 
                                // Smart path detection for settings
                                if (strpos($_SERVER['PHP_SELF'], '/app/products/') !== false || 
                                    strpos($_SERVER['PHP_SELF'], '/app/admin/') !== false || 
                                    strpos($_SERVER['PHP_SELF'], '/app/auth/') !== false) {
                                    echo '../settings.php';
                                } else {
                                    echo 'settings.php';
                                }
                            ?>">
                                <i class="fas fa-cog"></i> Account Settings
                            </a></li>
                        <?php endif; ?>
                    </ul>
                </div>
                
                <?php if(isset($isLoggedIn) && $isLoggedIn && isset($isAdmin) && $isAdmin): ?>
                <div class="footer-section">
                    <h4>Admin Actions</h4>
                    <ul>
                        <li><a href="<?php 
                            // Smart path detection for add product
                            if (strpos($_SERVER['PHP_SELF'], '/app/products/') !== false) {
                                echo 'add.php';
                            } elseif (strpos($_SERVER['PHP_SELF'], '/app/admin/') !== false || 
                                      strpos($_SERVER['PHP_SELF'], '/app/auth/') !== false) {
                                echo '../products/add.php';
                            } elseif (strpos($_SERVER['PHP_SELF'], '/app/') !== false) {
                                echo 'products/add.php';
                            } else {
                                echo 'app/products/add.php';
                            }
                        ?>">
                            <i class="fas fa-plus"></i> Add Product
                        </a></li>
                        <li><a href="<?php 
                            // Smart path detection for users
                            if (strpos($_SERVER['PHP_SELF'], '/app/admin/') !== false) {
                                echo 'users.php';
                            } elseif (strpos($_SERVER['PHP_SELF'], '/app/products/') !== false || 
                                      strpos($_SERVER['PHP_SELF'], '/app/auth/') !== false) {
                                echo '../admin/users.php';
                            } elseif (strpos($_SERVER['PHP_SELF'], '/app/') !== false) {
                                echo 'admin/users.php';
                            } else {
                                echo 'app/admin/users.php';
                            }
                        ?>">
                            <i class="fas fa-users"></i> Manage Users
                        </a></li>
                        <li><a href="<?php 
                            // Smart path detection for activity log
                            if (strpos($_SERVER['PHP_SELF'], '/app/admin/') !== false) {
                                echo 'activity_log.php';
                            } elseif (strpos($_SERVER['PHP_SELF'], '/app/products/') !== false || 
                                      strpos($_SERVER['PHP_SELF'], '/app/auth/') !== false) {
                                echo '../admin/activity_log.php';
                            } elseif (strpos($_SERVER['PHP_SELF'], '/app/') !== false) {
                                echo 'admin/activity_log.php';
                            } else {
                                echo 'app/admin/activity_log.php';
                            }
                        ?>">
                            <i class="fas fa-chart-line"></i> Activity Log
                        </a></li>
                    </ul>
                </div>
                <?php endif; ?>
                
                <div class="footer-section">
                    <h4>Support</h4>
                    <ul>
                        <li><a href="mailto:support@pms.local">
                            <i class="fas fa-envelope"></i> Email Support
                        </a></li>
                        <li><a href="#" onclick="showKeyboardShortcuts()">
                            <i class="fas fa-keyboard"></i> Keyboard Shortcuts
                        </a></li>
                    </ul>
                </div>
                
                <div class="footer-section">
                    <h4>System Status</h4>
                    <div class="system-status">
                        <div class="status-item">
                            <i class="fas fa-server text-success"></i>
                            <span>Server: Online</span>
                        </div>
                        <div class="status-item">
                            <i class="fas fa-database text-success"></i>
                            <span>Database: Connected</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Footer Bottom -->
            <div class="footer-bottom">
                <div class="footer-info">
                    <p>&copy; <?php echo date('Y'); ?> Product Management System. Built with ❤️ for efficiency.</p>
                    <p class="version-info">Version 2.0.0 | Last updated: <?php echo date('M j, Y'); ?></p>
                </div>
                <div class="footer-actions">
                    <button onclick="scrollToTop()" class="scroll-top-btn" title="Back to top">
                        <i class="fas fa-arrow-up"></i>
                    </button>
                </div>
            </div>
        </div>
    </footer>

    <!-- Keyboard Shortcuts Modal -->
    <div id="shortcuts-modal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3><i class="fas fa-keyboard"></i> Keyboard Shortcuts</h3>
                <button class="modal-close" onclick="hideKeyboardShortcuts()">&times;</button>
            </div>
            <div class="modal-body">
                <div class="shortcuts-grid">
                    <div class="shortcut-group">
                        <h4>Navigation</h4>
                        <div class="shortcut-item">
                            <kbd>Alt</kbd> + <kbd>H</kbd>
                            <span>Go to Home</span>
                        </div>
                        <div class="shortcut-item">
                            <kbd>Alt</kbd> + <kbd>D</kbd>
                            <span>Go to Dashboard</span>
                        </div>
                        <div class="shortcut-item">
                            <kbd>Alt</kbd> + <kbd>P</kbd>
                            <span>Go to Profile</span>
                        </div>
                    </div>
                    <div class="shortcut-group">
                        <h4>Actions</h4>
                        <div class="shortcut-item">
                            <kbd>Ctrl</kbd> + <kbd>N</kbd>
                            <span>New Product</span>
                        </div>
                        <div class="shortcut-item">
                            <kbd>Ctrl</kbd> + <kbd>S</kbd>
                            <span>Save</span>
                        </div>
                    <div class="shortcut-group">
                        <h4>Search & Filter</h4>
                        <div class="shortcut-item">
                            <kbd>Ctrl</kbd> + <kbd>F</kbd>
                            <span>Focus Search</span>
                        </div>
                        <div class="shortcut-item">
                            <kbd>Esc</kbd>
                            <span>Clear Search</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Enhanced JavaScript for Better UX -->
    <script>
        // Enhanced UX JavaScript
        document.addEventListener('DOMContentLoaded', function() {
            // Load saved theme and update icon
            const savedTheme = localStorage.getItem('theme') || 'light';
            document.documentElement.setAttribute('data-theme', savedTheme);
            
            // Update theme icon based on current theme
            const themeIcon = document.getElementById('theme-icon');
            if (themeIcon) {
                themeIcon.className = savedTheme === 'dark' ? 'fas fa-sun' : 'fas fa-moon';
            }
            
            // Hide loading overlay with smooth transition
            setTimeout(() => {
                const loadingOverlay = document.getElementById('loading-overlay');
                if (loadingOverlay) {
                    loadingOverlay.style.opacity = '0';
                    setTimeout(() => loadingOverlay.style.display = 'none', 300);
                }
            }, 500);

            // Initialize tooltips
            initializeTooltips();
            
            // Initialize keyboard shortcuts
            initializeKeyboardShortcuts();
            
            // Initialize auto-save for forms
            initializeAutoSave();
            
            // Update last updated time
            updateLastUpdatedTime();
            
            // Initialize search enhancements
            initializeSearchEnhancements();
            
            // Add page transition effect
            document.body.classList.add('page-transition');
            
            // Initialize button ripple effects
            initializeRippleEffects();
            
            // Add smooth scroll behavior
            document.documentElement.style.scrollBehavior = 'smooth';
        });

        // User Menu Toggle
        function toggleUserMenu() {
            const menu = document.getElementById('user-menu');
            menu.classList.toggle('show');
        }

        // Close user menu when clicking outside
        document.addEventListener('click', function(event) {
            const userMenu = document.getElementById('user-menu');
            const dropdownToggle = document.querySelector('.dropdown-toggle');
            
            if (userMenu && !userMenu.contains(event.target) && !dropdownToggle.contains(event.target)) {
                userMenu.classList.remove('show');
            }
        });

        // Theme Toggle
        function toggleTheme() {
            const html = document.documentElement;
            const themeIcon = document.getElementById('theme-icon');
            
            const currentTheme = html.getAttribute('data-theme');
            const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
            
            html.setAttribute('data-theme', newTheme);
            localStorage.setItem('theme', newTheme);
            
            if (themeIcon) {
                if (newTheme === 'dark') {
                    themeIcon.className = 'fas fa-sun';
                    showToast('Dark mode enabled', 'info');
                } else {
                    themeIcon.className = 'fas fa-moon';
                    showToast('Light mode enabled', 'info');
                }
            }
        }

        // Load saved theme on page load
        const savedTheme = localStorage.getItem('theme') || 'light';
        document.documentElement.setAttribute('data-theme', savedTheme);

        // Toast Notifications
        function showToast(message, type = 'info', duration = 3000) {
            const container = document.getElementById('toast-container');
            const toast = document.createElement('div');
            toast.className = `toast toast-${type} slide-in-right`;
            
            const icon = {
                'success': 'fas fa-check-circle',
                'error': 'fas fa-exclamation-circle',
                'warning': 'fas fa-exclamation-triangle',
                'info': 'fas fa-info-circle'
            }[type] || 'fas fa-info-circle';
            
            toast.innerHTML = `
                <div class="toast-content">
                    <i class="${icon}"></i>
                    <span>${message}</span>
                </div>
                <button class="toast-close" onclick="closeToast(this)">&times;</button>
            `;
            
            container.appendChild(toast);
            
            setTimeout(() => {
                toast.classList.add('fade-out');
                setTimeout(() => container.removeChild(toast), 300);
            }, duration);
        }

        function closeToast(button) {
            const toast = button.parentElement;
            toast.classList.add('fade-out');
            setTimeout(() => toast.remove(), 300);
        }

        // Scroll to Top
        function scrollToTop() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        }

        // Show/Hide Keyboard Shortcuts
        function showKeyboardShortcuts() {
            document.getElementById('shortcuts-modal').style.display = 'flex';
        }

        function hideKeyboardShortcuts() {
            document.getElementById('shortcuts-modal').style.display = 'none';
        }

        // Initialize Tooltips
        function initializeTooltips() {
            const tooltipElements = document.querySelectorAll('[data-tooltip]');
            tooltipElements.forEach(element => {
                element.addEventListener('mouseenter', showTooltip);
                element.addEventListener('mouseleave', hideTooltip);
            });
        }

        function showTooltip(event) {
            const tooltip = document.createElement('div');
            tooltip.className = 'tooltip';
            tooltip.textContent = event.target.getAttribute('data-tooltip');
            document.body.appendChild(tooltip);
            
            const rect = event.target.getBoundingClientRect();
            tooltip.style.left = rect.left + (rect.width / 2) - (tooltip.offsetWidth / 2) + 'px';
            tooltip.style.top = rect.top - tooltip.offsetHeight - 8 + 'px';
            
            event.target.tooltipElement = tooltip;
        }

        function hideTooltip(event) {
            if (event.target.tooltipElement) {
                document.body.removeChild(event.target.tooltipElement);
                event.target.tooltipElement = null;
            }
        }

        // Keyboard Shortcuts
        function initializeKeyboardShortcuts() {
            document.addEventListener('keydown', function(event) {
                // Alt + H: Home
                if (event.altKey && event.key === 'h') {
                    event.preventDefault();
                    window.location.href = '<?php echo strpos($_SERVER['PHP_SELF'], '/app/') !== false ? '../' : ''; ?>index.php';
                }
                
                // Alt + D: Dashboard
                if (event.altKey && event.key === 'd') {
                    event.preventDefault();
                    window.location.href = '<?php echo strpos($_SERVER['PHP_SELF'], '/app/') !== false ? '' : 'app/'; ?><?php echo $isAdmin ? 'admin-dashboard.php' : 'user-dashboard.php'; ?>';
                }
                
                // Ctrl + F: Focus search
                if (event.ctrlKey && event.key === 'f') {
                    const searchInput = document.querySelector('input[name="search"]');
                    if (searchInput) {
                        event.preventDefault();
                        searchInput.focus();
                    }
                }
                
                // Escape: Clear search
                if (event.key === 'Escape') {
                    const searchInput = document.querySelector('input[name="search"]');
                    if (searchInput && searchInput === document.activeElement) {
                        searchInput.value = '';
                        searchInput.form.submit();
                    }
                }
            });
        }

        // Auto-save for forms
        function initializeAutoSave() {
            const forms = document.querySelectorAll('form[data-autosave]');
            forms.forEach(form => {
                const inputs = form.querySelectorAll('input, textarea, select');
                inputs.forEach(input => {
                    input.addEventListener('input', debounce(() => {
                        saveFormData(form);
                    }, 1000));
                });
            });
        }

        function saveFormData(form) {
            const formData = new FormData(form);
            const data = {};
            for (let [key, value] of formData.entries()) {
                data[key] = value;
            }
            localStorage.setItem('form_' + form.id, JSON.stringify(data));
            showToast('Draft saved', 'info', 1000);
        }

        // Debounce function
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

        // Update last updated time
        function updateLastUpdatedTime() {
            const timeElement = document.getElementById('last-updated-time');
            if (timeElement) {
                setInterval(() => {
                    timeElement.textContent = new Date().toLocaleString();
                }, 60000); // Update every minute
            }
        }

        // Enhanced Search
        function initializeSearchEnhancements() {
            const searchInput = document.querySelector('input[name="search"]');
            if (searchInput) {
                // Add search suggestions
                searchInput.addEventListener('input', debounce(function() {
                    // Could implement search suggestions here
                }, 300));
                
                // Add search history
                const searchHistory = JSON.parse(localStorage.getItem('searchHistory') || '[]');
                
                searchInput.addEventListener('keydown', function(event) {
                    if (event.key === 'Enter') {
                        const query = this.value.trim();
                        if (query && !searchHistory.includes(query)) {
                            searchHistory.unshift(query);
                            if (searchHistory.length > 10) searchHistory.pop();
                            localStorage.setItem('searchHistory', JSON.stringify(searchHistory));
                        }
                    }
                });
            }
        }

        // Progress bar for page loading
        window.addEventListener('beforeunload', function() {
            const progressBar = document.getElementById('progress-bar');
            if (progressBar) {
                progressBar.style.width = '100%';
            }
        });

        // Show success message if redirected with success parameter
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.get('success')) {
            showToast(urlParams.get('success'), 'success');
        }
        if (urlParams.get('error')) {
            showToast(urlParams.get('error'), 'error');
        }
        
        // Initialize Ripple Effects
        function initializeRippleEffects() {
            const buttons = document.querySelectorAll('.btn, .action-btn, .action-btn-small, button[type="submit"]');
            buttons.forEach(button => {
                button.addEventListener('click', function(e) {
                    const ripple = document.createElement('span');
                    ripple.classList.add('ripple-effect');
                    
                    const rect = this.getBoundingClientRect();
                    const size = Math.max(rect.width, rect.height);
                    const x = e.clientX - rect.left - size / 2;
                    const y = e.clientY - rect.top - size / 2;
                    
                    ripple.style.width = ripple.style.height = size + 'px';
                    ripple.style.left = x + 'px';
                    ripple.style.top = y + 'px';
                    
                    this.appendChild(ripple);
                    
                    setTimeout(() => ripple.remove(), 600);
                });
            });
        }
        
        // Show Loading Overlay
        function showLoadingOverlay(message = 'Loading...') {
            const overlay = document.getElementById('loading-overlay');
            if (overlay) {
                overlay.querySelector('p').textContent = message;
                overlay.style.display = 'flex';
                setTimeout(() => overlay.style.opacity = '1', 10);
            }
        }
        
        // Hide Loading Overlay
        function hideLoadingOverlay() {
            const overlay = document.getElementById('loading-overlay');
            if (overlay) {
                overlay.style.opacity = '0';
                setTimeout(() => overlay.style.display = 'none', 300);
            }
        }
        
        // Progress Bar Animation
        function animateProgressBar(duration = 1000) {
            const progressBar = document.getElementById('progress-bar');
            if (!progressBar) return;
            
            progressBar.style.width = '0%';
            progressBar.style.display = 'block';
            
            let progress = 0;
            const interval = setInterval(() => {
                progress += 5;
                progressBar.style.width = progress + '%';
                
                if (progress >= 100) {
                    clearInterval(interval);
                    setTimeout(() => {
                        progressBar.style.width = '0%';
                        progressBar.style.display = 'none';
                    }, 200);
                }
            }, duration / 20);
        }
        
        // Add to all form submissions
        document.querySelectorAll('form').forEach(form => {
            form.addEventListener('submit', function(e) {
                const submitBtn = this.querySelector('button[type="submit"]');
                if (submitBtn && !submitBtn.disabled) {
                    submitBtn.disabled = true;
                    submitBtn.style.opacity = '0.7';
                    submitBtn.style.cursor = 'not-allowed';
                    
                    // Show progress bar
                    animateProgressBar(2000);
                }
            });
        });
        
        // Add to all navigation links
        document.querySelectorAll('a:not([target="_blank"])').forEach(link => {
            link.addEventListener('click', function(e) {
                if (this.href && !this.href.includes('#') && !this.href.includes('javascript:')) {
                    animateProgressBar(800);
                }
            });
        });
    </script>
</body>
</html>
