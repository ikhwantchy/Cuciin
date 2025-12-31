/**
 * Admin Panel JavaScript
 * Handles sidebar toggle, search, and UI interactions
 */

document.addEventListener('DOMContentLoaded', function() {
    
    // ========================================
    // Sidebar Toggle for Mobile
    // ========================================
    const sidebarToggle = document.getElementById('mobileSidebarToggle');
    const sidebar = document.querySelector('.admin-sidebar');
    const sidebarOverlay = document.getElementById('sidebarOverlay');
    
    if (sidebarToggle) {
        sidebarToggle.addEventListener('click', function() {
            sidebar.classList.toggle('mobile-open');
            sidebarOverlay.classList.toggle('active');
        });
    }
    
    if (sidebarOverlay) {
        sidebarOverlay.addEventListener('click', function() {
            sidebar.classList.remove('mobile-open');
            sidebarOverlay.classList.remove('active');
        });
    }
    
    // Close sidebar when clicking a link on mobile
    const sidebarLinks = document.querySelectorAll('.sidebar-nav-link');
    sidebarLinks.forEach(link => {
        link.addEventListener('click', function() {
            if (window.innerWidth <= 768) {
                sidebar.classList.remove('mobile-open');
                sidebarOverlay.classList.remove('active');
            }
        });
    });
    
    // ========================================
    // Active Menu State
    // ========================================
    const currentPath = window.location.pathname;
    sidebarLinks.forEach(link => {
        if (link.getAttribute('href') === currentPath) {
            link.classList.add('active');
        } else {
            link.classList.remove('active');
        }
    });
    
    // ========================================
    // Search Bar Functionality
    // ========================================
    const searchInput = document.getElementById('topbarSearch');
    if (searchInput) {
        searchInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                const searchQuery = this.value.trim();
                if (searchQuery) {
                    // TODO: Implement search functionality
                    console.log('Search query:', searchQuery);
                    // You can redirect to a search results page or filter content
                    // window.location.href = '/admin/search?q=' + encodeURIComponent(searchQuery);
                }
            }
        });
    }
    
    // ========================================
    // Time Filter Dropdown
    // ========================================
    const timeFilterBtns = document.querySelectorAll('[data-time-filter]');
    timeFilterBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const filter = this.getAttribute('data-time-filter');
            // TODO: Implement time filter logic
            console.log('Time filter selected:', filter);
            // You can reload page with filter parameter or use AJAX to update stats
            // window.location.href = window.location.pathname + '?filter=' + filter;
        });
    });
    
    // ========================================
    // Smooth Scroll for Anchors
    // ========================================
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            const href = this.getAttribute('href');
            if (href !== '#' && href !== '#!') {
                e.preventDefault();
                const target = document.querySelector(href);
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            }
        });
    });
    
    // ========================================
    // Auto-hide Alerts
    // ========================================
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.transition = 'opacity 0.3s ease';
            alert.style.opacity = '0';
            setTimeout(() => {
                alert.remove();
            }, 300);
        }, 5000); // Auto-hide after 5 seconds
    });
    
    // ========================================
    // Utility: Format Currency
    // ========================================
    window.formatCurrency = function(amount) {
        return 'Rp ' + amount.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    };
    
    // ========================================
    // Utility: Format Date
    // ========================================
    window.formatDate = function(dateString) {
        const date = new Date(dateString);
        return date.toLocaleDateString('id-ID', {
            day: '2-digit',
            month: '2-digit',
            year: 'numeric'
        });
    };
});
