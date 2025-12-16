// Forkom Pemandu - Main JavaScript

// DOM Ready
document.addEventListener('DOMContentLoaded', function() {
    initializeComponents();
    setupEventListeners();
    checkSystemStatus();
});

// Initialize Components
function initializeComponents() {
    // Initialize tooltips
    initTooltips();
    
    // Initialize modals
    initModals();
    
    // Initialize dropdowns
    initDropdowns();
    
    // Initialize tabs
    initTabs();
    
    // Initialize accordions
    initAccordions();
    
    // Initialize image lazy loading
    initLazyLoading();
    
    // Initialize form validation
    initFormValidation();
    
    // Initialize counters
    initCounters();
    
    // Initialize charts (if any)
    initCharts();
}

// Setup Event Listeners
function setupEventListeners() {
    // Mobile menu toggle
    const mobileMenuBtn = document.getElementById('mobile-menu-button');
    const mobileMenu = document.getElementById('mobile-menu');
    const closeMobileMenu = document.getElementById('close-mobile-menu');
    
    if (mobileMenuBtn && mobileMenu) {
        mobileMenuBtn.addEventListener('click', () => {
            mobileMenu.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        });
    }
    
    if (closeMobileMenu && mobileMenu) {
        closeMobileMenu.addEventListener('click', () => {
            mobileMenu.classList.add('hidden');
            document.body.style.overflow = '';
        });
    }
    
    // Close mobile menu when clicking outside
    document.addEventListener('click', (e) => {
        if (mobileMenu && !mobileMenu.contains(e.target) && mobileMenuBtn && !mobileMenuBtn.contains(e.target)) {
            mobileMenu.classList.add('hidden');
            document.body.style.overflow = '';
        }
    });
    
    // Search functionality
    const searchInput = document.querySelector('input[type="search"]');
    if (searchInput) {
        searchInput.addEventListener('input', debounce(handleSearch, 300));
    }
    
    // Filter functionality
    const filterSelects = document.querySelectorAll('select[name="filter"]');
    filterSelects.forEach(select => {
        select.addEventListener('change', handleFilterChange);
    });
    
    // Form submission
    const forms = document.querySelectorAll('form:not([data-no-validation])');
    forms.forEach(form => {
        form.addEventListener('submit', handleFormSubmit);
    });
    
    // Image modal
    const imageLinks = document.querySelectorAll('a[data-image-modal]');
    imageLinks.forEach(link => {
        link.addEventListener('click', openImageModal);
    });
    
    // Copy to clipboard
    const copyButtons = document.querySelectorAll('[data-copy]');
    copyButtons.forEach(button => {
        button.addEventListener('click', copyToClipboard);
    });
    
    // Print functionality
    const printButtons = document.querySelectorAll('[data-print]');
    printButtons.forEach(button => {
        button.addEventListener('click', handlePrint);
    });
    
    // Back to top
    const backToTopBtn = document.getElementById('back-to-top');
    if (backToTopBtn) {
        window.addEventListener('scroll', toggleBackToTop);
        backToTopBtn.addEventListener('click', scrollToTop);
    }
    
    // Theme toggle
    const themeToggle = document.getElementById('theme-toggle');
    if (themeToggle) {
        themeToggle.addEventListener('click', toggleTheme);
    }
    
    // Load more functionality
    const loadMoreBtn = document.getElementById('load-more');
    if (loadMoreBtn) {
        loadMoreBtn.addEventListener('click', loadMoreContent);
    }
}

// Tooltips
function initTooltips() {
    const tooltips = document.querySelectorAll('[data-tooltip]');
    tooltips.forEach(element => {
        const tooltipText = element.getAttribute('data-tooltip');
        const tooltip = document.createElement('div');
        tooltip.className = 'tooltip hidden absolute z-50 px-3 py-2 text-sm font-medium text-white bg-gray-900 rounded-lg shadow-sm whitespace-nowrap';
        tooltip.textContent = tooltipText;
        document.body.appendChild(tooltip);
        
        element.addEventListener('mouseenter', (e) => {
            const rect = element.getBoundingClientRect();
            tooltip.style.left = rect.left + rect.width / 2 - tooltip.offsetWidth / 2 + 'px';
            tooltip.style.top = rect.top - tooltip.offsetHeight - 10 + 'px';
            tooltip.classList.remove('hidden');
        });
        
        element.addEventListener('mouseleave', () => {
            tooltip.classList.add('hidden');
        });
    });
}

// Modals
function initModals() {
    const modalTriggers = document.querySelectorAll('[data-modal-target]');
    const modalCloses = document.querySelectorAll('[data-modal-close]');
    
    modalTriggers.forEach(trigger => {
        trigger.addEventListener('click', () => {
            const modalId = trigger.getAttribute('data-modal-target');
            const modal = document.getElementById(modalId);
            if (modal) {
                modal.classList.remove('hidden');
                document.body.style.overflow = 'hidden';
            }
        });
    });
    
    modalCloses.forEach(close => {
        close.addEventListener('click', () => {
            const modal = close.closest('.modal');
            if (modal) {
                modal.classList.add('hidden');
                document.body.style.overflow = '';
            }
        });
    });
    
    // Close modal when clicking outside
    document.addEventListener('click', (e) => {
        if (e.target.classList.contains('modal')) {
            e.target.classList.add('hidden');
            document.body.style.overflow = '';
        }
    });
    
    // Close modal with Escape key
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            const modals = document.querySelectorAll('.modal:not(.hidden)');
            modals.forEach(modal => {
                modal.classList.add('hidden');
                document.body.style.overflow = '';
            });
        }
    });
}

function openImageModal(e) {
    e.preventDefault();
    const imageUrl = this.getAttribute('href');
    const modalHTML = `
        <div class="modal fixed inset-0 z-50 flex items-center justify-center bg-black/90 p-4">
            <div class="relative max-w-4xl max-h-[90vh]">
                <button class="absolute -top-12 right-0 p-2 text-white hover:text-gray-300" data-modal-close>
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
                <img src="${imageUrl}" alt="Preview" class="max-w-full max-h-[80vh] object-contain rounded-lg">
            </div>
        </div>
    `;
    document.body.insertAdjacentHTML('beforeend', modalHTML);
}

// Dropdowns
function initDropdowns() {
    const dropdownToggles = document.querySelectorAll('[data-dropdown-toggle]');
    
    dropdownToggles.forEach(toggle => {
        toggle.addEventListener('click', (e) => {
            e.stopPropagation();
            const dropdownId = toggle.getAttribute('data-dropdown-toggle');
            const dropdown = document.getElementById(dropdownId);
            if (dropdown) {
                dropdown.classList.toggle('hidden');
            }
        });
    });
    
    // Close dropdowns when clicking outside
    document.addEventListener('click', () => {
        const dropdowns = document.querySelectorAll('.dropdown:not(.hidden)');
        dropdowns.forEach(dropdown => {
            dropdown.classList.add('hidden');
        });
    });
}

// Tabs
function initTabs() {
    const tabGroups = document.querySelectorAll('[data-tab-group]');
    
    tabGroups.forEach(group => {
        const tabs = group.querySelectorAll('[data-tab-target]');
        const tabContents = group.querySelectorAll('[data-tab-content]');
        
        tabs.forEach(tab => {
            tab.addEventListener('click', () => {
                const targetId = tab.getAttribute('data-tab-target');
                
                // Update active tab
                tabs.forEach(t => t.classList.remove('active'));
                tab.classList.add('active');
                
                // Show target content
                tabContents.forEach(content => {
                    content.classList.add('hidden');
                    if (content.getAttribute('data-tab-content') === targetId) {
                        content.classList.remove('hidden');
                    }
                });
            });
        });
    });
}

// Accordions
function initAccordions() {
    const accordionButtons = document.querySelectorAll('[data-accordion-toggle]');
    
    accordionButtons.forEach(button => {
        button.addEventListener('click', () => {
            const targetId = button.getAttribute('data-accordion-toggle');
            const content = document.getElementById(targetId);
            const icon = button.querySelector('.accordion-icon');
            
            if (content) {
                content.classList.toggle('hidden');
                if (icon) {
                    icon.classList.toggle('rotate-180');
                }
            }
        });
    });
}

// Lazy Loading
function initLazyLoading() {
    if ('IntersectionObserver' in window) {
        const lazyImages = document.querySelectorAll('img[data-src]');
        
        const imageObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    img.src = img.getAttribute('data-src');
                    img.removeAttribute('data-src');
                    imageObserver.unobserve(img);
                }
            });
        });
        
        lazyImages.forEach(img => imageObserver.observe(img));
    } else {
        // Fallback for browsers without IntersectionObserver
        const lazyImages = document.querySelectorAll('img[data-src]');
        lazyImages.forEach(img => {
            img.src = img.getAttribute('data-src');
        });
    }
}

// Form Validation
function initFormValidation() {
    const forms = document.querySelectorAll('form[data-validate]');
    
    forms.forEach(form => {
        const inputs = form.querySelectorAll('input[required], textarea[required], select[required]');
        
        inputs.forEach(input => {
            input.addEventListener('blur', () => validateInput(input));
            input.addEventListener('input', () => clearError(input));
        });
    });
}

function validateInput(input) {
    const value = input.value.trim();
    const errorElement = input.parentElement.querySelector('.error-message');
    
    if (!value) {
        showError(input, 'Field ini wajib diisi');
        return false;
    }
    
    if (input.type === 'email' && !isValidEmail(value)) {
        showError(input, 'Email tidak valid');
        return false;
    }
    
    if (input.type === 'tel' && !isValidPhone(value)) {
        showError(input, 'Nomor telepon tidak valid');
        return false;
    }
    
    if (input.hasAttribute('minlength')) {
        const minLength = parseInt(input.getAttribute('minlength'));
        if (value.length < minLength) {
            showError(input, `Minimal ${minLength} karakter`);
            return false;
        }
    }
    
    if (input.hasAttribute('maxlength')) {
        const maxLength = parseInt(input.getAttribute('maxlength'));
        if (value.length > maxLength) {
            showError(input, `Maksimal ${maxLength} karakter`);
            return false;
        }
    }
    
    clearError(input);
    return true;
}

function showError(input, message) {
    const parent = input.parentElement;
    parent.classList.add('has-error');
    
    let errorElement = parent.querySelector('.error-message');
    if (!errorElement) {
        errorElement = document.createElement('p');
        errorElement.className = 'error-message text-sm text-red-400 mt-1';
        parent.appendChild(errorElement);
    }
    errorElement.textContent = message;
}

function clearError(input) {
    const parent = input.parentElement;
    parent.classList.remove('has-error');
    
    const errorElement = parent.querySelector('.error-message');
    if (errorElement) {
        errorElement.remove();
    }
}

function isValidEmail(email) {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(email);
}

function isValidPhone(phone) {
    const re = /^[\+]?[0-9\s\-\(\)]{8,}$/;
    return re.test(phone);
}

// Counters
function initCounters() {
    const counters = document.querySelectorAll('[data-counter]');
    
    counters.forEach(counter => {
        const target = parseInt(counter.getAttribute('data-counter'));
        const duration = parseInt(counter.getAttribute('data-duration')) || 2000;
        const increment = target / (duration / 16);
        let current = 0;
        
        const updateCounter = () => {
            current += increment;
            if (current < target) {
                counter.textContent = Math.floor(current);
                requestAnimationFrame(updateCounter);
            } else {
                counter.textContent = target;
            }
        };
        
        // Start counter when visible
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    updateCounter();
                    observer.unobserve(counter);
                }
            });
        });
        
        observer.observe(counter);
    });
}

// Charts
function initCharts() {
    const chartElements = document.querySelectorAll('[data-chart]');
    
    if (chartElements.length > 0 && typeof Chart !== 'undefined') {
        chartElements.forEach(element => {
            const chartType = element.getAttribute('data-chart-type') || 'line';
            const chartData = JSON.parse(element.getAttribute('data-chart-data'));
            const chartOptions = JSON.parse(element.getAttribute('data-chart-options') || '{}');
            
            new Chart(element, {
                type: chartType,
                data: chartData,
                options: {
                    ...chartOptions,
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            labels: {
                                color: '#94a3b8'
                            }
                        }
                    },
                    scales: {
                        y: {
                            grid: {
                                color: 'rgba(255, 255, 255, 0.1)'
                            },
                            ticks: {
                                color: '#94a3b8'
                            }
                        },
                        x: {
                            grid: {
                                color: 'rgba(255, 255, 255, 0.1)'
                            },
                            ticks: {
                                color: '#94a3b8'
                            }
                        }
                    }
                }
            });
        });
    }
}

// Search Functionality
function handleSearch(e) {
    const searchTerm = e.target.value.toLowerCase();
    const searchableItems = document.querySelectorAll('[data-searchable]');
    
    searchableItems.forEach(item => {
        const text = item.textContent.toLowerCase();
        if (text.includes(searchTerm)) {
            item.classList.remove('hidden');
        } else {
            item.classList.add('hidden');
        }
    });
}

// Filter Functionality
function handleFilterChange(e) {
    const filterValue = e.target.value;
    const filterableItems = document.querySelectorAll('[data-filterable]');
    
    filterableItems.forEach(item => {
        const itemFilter = item.getAttribute('data-filter');
        if (filterValue === '' || itemFilter === filterValue) {
            item.classList.remove('hidden');
        } else {
            item.classList.add('hidden');
        }
    });
}

// Form Submission
function handleFormSubmit(e) {
    e.preventDefault();
    const form = e.target;
    const inputs = form.querySelectorAll('input[required], textarea[required], select[required]');
    let isValid = true;
    
    inputs.forEach(input => {
        if (!validateInput(input)) {
            isValid = false;
        }
    });
    
    if (isValid) {
        // Show loading state
        const submitButton = form.querySelector('button[type="submit"]');
        const originalText = submitButton.textContent;
        submitButton.innerHTML = '<span class="loading"></span> Memproses...';
        submitButton.disabled = true;
        
        // Simulate form submission
        setTimeout(() => {
            // In real implementation, this would be an AJAX call
            showNotification('Form berhasil dikirim!', 'success');
            submitButton.textContent = originalText;
            submitButton.disabled = false;
            form.reset();
        }, 1500);
    }
}

// Copy to Clipboard
function copyToClipboard(e) {
    e.preventDefault();
    const text = this.getAttribute('data-copy');
    
    navigator.clipboard.writeText(text).then(() => {
        const originalText = this.textContent;
        this.textContent = 'Tersalin!';
        this.classList.add('text-green-400');
        
        setTimeout(() => {
            this.textContent = originalText;
            this.classList.remove('text-green-400');
        }, 2000);
    }).catch(err => {
        console.error('Gagal menyalin:', err);
        showNotification('Gagal menyalin teks', 'error');
    });
}

// Print Functionality
function handlePrint(e) {
    e.preventDefault();
    const printSection = this.getAttribute('data-print') || 'body';
    const elements = document.querySelectorAll(printSection);
    
    const printWindow = window.open('', '_blank');
    printWindow.document.write(`
        <html>
        <head>
            <title>Print Document</title>
            <style>
                body { font-family: Arial, sans-serif; margin: 20px; }
                .no-print { display: none; }
                table { width: 100%; border-collapse: collapse; }
                th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
                th { background-color: #f2f2f2; }
            </style>
        </head>
        <body>
    `);
    
    elements.forEach(element => {
        printWindow.document.write(element.outerHTML);
    });
    
    printWindow.document.write('</body></html>');
    printWindow.document.close();
    printWindow.focus();
    printWindow.print();
    printWindow.close();
}

// Back to Top
function toggleBackToTop() {
    const backToTopBtn = document.getElementById('back-to-top');
    if (!backToTopBtn) return;
    
    if (window.scrollY > 300) {
        backToTopBtn.classList.remove('hidden');
    } else {
        backToTopBtn.classList.add('hidden');
    }
}

function scrollToTop() {
    window.scrollTo({
        top: 0,
        behavior: 'smooth'
    });
}

// Theme Toggle
function toggleTheme() {
    const html = document.documentElement;
    const currentTheme = html.classList.contains('dark') ? 'dark' : 'light';
    const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
    
    html.classList.remove(currentTheme);
    html.classList.add(newTheme);
    localStorage.setItem('theme', newTheme);
    
    // Update button icon
    const icon = this.querySelector('span');
    if (icon) {
        icon.textContent = newTheme === 'dark' ? 'light_mode' : 'dark_mode';
    }
}

// Load More Content
function loadMoreContent() {
    const button = this;
    const container = document.querySelector(button.getAttribute('data-target'));
    const nextPage = parseInt(button.getAttribute('data-page')) || 2;
    
    if (!container) return;
    
    // Show loading
    button.innerHTML = '<span class="loading"></span> Memuat...';
    button.disabled = true;
    
    // Simulate AJAX call
    setTimeout(() => {
        // In real implementation, fetch next page content
        const newContent = document.createElement('div');
        newContent.innerHTML = '<p>Content loaded from page ' + nextPage + '</p>';
        container.appendChild(newContent);
        
        // Update button
        button.setAttribute('data-page', nextPage + 1);
        button.textContent = 'Muat Lebih Banyak';
        button.disabled = false;
        
        // Hide button if no more content
        if (nextPage >= 5) { // Example limit
            button.classList.add('hidden');
        }
    }, 1000);
}

// System Status
function checkSystemStatus() {
    fetch('/api/health')
        .then(response => response.json())
        .then(data => {
            if (data.status !== 'healthy') {
                showNotification('Sistem sedang mengalami masalah', 'warning');
            }
        })
        .catch(() => {
            // Silently fail
        });
}

// Notifications
function showNotification(message, type = 'info') {
    const container = document.getElementById('notifications') || createNotificationContainer();
    const id = 'notification-' + Date.now();
    
    const colors = {
        info: 'bg-blue-500/20 border-blue-500/30 text-blue-400',
        success: 'bg-green-500/20 border-green-500/30 text-green-400',
        warning: 'bg-amber-500/20 border-amber-500/30 text-amber-400',
        error: 'bg-red-500/20 border-red-500/30 text-red-400'
    };
    
    const icon = {
        info: 'info',
        success: 'check_circle',
        warning: 'warning',
        error: 'error'
    };
    
    const notification = document.createElement('div');
    notification.id = id;
    notification.className = `flex items-center gap-3 p-4 rounded-lg border ${colors[type]} animate-slide-up mb-2`;
    notification.innerHTML = `
        <span class="material-symbols-outlined">${icon[type]}</span>
        <span class="flex-1">${message}</span>
        <button onclick="this.parentElement.remove()" class="p-1 hover:opacity-70">
            <span class="material-symbols-outlined text-sm">close</span>
        </button>
    `;
    
    container.appendChild(notification);
    
    // Auto remove after 5 seconds
    setTimeout(() => {
        if (notification.parentElement) {
            notification.style.opacity = '0';
            notification.style.transform = 'translateY(-10px)';
            setTimeout(() => notification.remove(), 300);
        }
    }, 5000);
}

function createNotificationContainer() {
    const container = document.createElement('div');
    container.id = 'notifications';
    container.className = 'fixed top-4 right-4 z-50 max-w-sm';
    document.body.appendChild(container);
    return container;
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

// Throttle function
function throttle(func, limit) {
    let inThrottle;
    return function(...args) {
        if (!inThrottle) {
            func.apply(this, args);
            inThrottle = true;
            setTimeout(() => inThrottle = false, limit);
        }
    };
}

// Format date
function formatDate(date, format = 'id-ID') {
    const d = new Date(date);
    return d.toLocaleDateString(format, {
        year: 'numeric',
        month: 'long',
        day: 'numeric'
    });
}

// Format number
function formatNumber(num) {
    return new Intl.NumberFormat('id-ID').format(num);
}

// Get query parameter
function getQueryParam(name) {
    const urlParams = new URLSearchParams(window.location.search);
    return urlParams.get(name);
}

// Set query parameter
function setQueryParam(name, value) {
    const url = new URL(window.location);
    url.searchParams.set(name, value);
    window.history.pushState({}, '', url);
}

// Remove query parameter
function removeQueryParam(name) {
    const url = new URL(window.location);
    url.searchParams.delete(name);
    window.history.pushState({}, '', url);
}

// Export functions for global use
window.ForkomPemandu = {
    showNotification,
    formatDate,
    formatNumber,
    getQueryParam,
    setQueryParam,
    removeQueryParam,
    copyToClipboard
};