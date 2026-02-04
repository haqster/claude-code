/**
 * Golpoo - Main JavaScript
 * Bangla Skincare eCommerce
 */

(function() {
    'use strict';

    // Site URL (set this based on your environment)
    const SITE_URL = window.location.origin;

    // =============================================
    // Mobile Menu Toggle
    // =============================================
    const mobileMenuToggle = document.getElementById('mobileMenuToggle');
    const navMenu = document.getElementById('navMenu');

    if (mobileMenuToggle && navMenu) {
        mobileMenuToggle.addEventListener('click', function() {
            navMenu.classList.toggle('active');
            const icon = this.querySelector('i');
            if (navMenu.classList.contains('active')) {
                icon.classList.remove('fa-bars');
                icon.classList.add('fa-times');
            } else {
                icon.classList.remove('fa-times');
                icon.classList.add('fa-bars');
            }
        });
    }

    // =============================================
    // Back to Top Button
    // =============================================
    const backToTopBtn = document.getElementById('backToTop');

    if (backToTopBtn) {
        window.addEventListener('scroll', function() {
            if (window.pageYOffset > 300) {
                backToTopBtn.classList.add('visible');
            } else {
                backToTopBtn.classList.remove('visible');
            }
        });

        backToTopBtn.addEventListener('click', function() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
    }

    // =============================================
    // Flash Message Close
    // =============================================
    document.querySelectorAll('.flash-close').forEach(function(btn) {
        btn.addEventListener('click', function() {
            this.closest('.flash-message').remove();
        });
    });

    // Auto-hide flash messages
    setTimeout(function() {
        document.querySelectorAll('.flash-message').forEach(function(msg) {
            msg.style.transition = 'opacity 0.3s ease';
            msg.style.opacity = '0';
            setTimeout(function() {
                msg.remove();
            }, 300);
        });
    }, 5000);

    // =============================================
    // Add to Cart
    // =============================================
    window.addToCart = function(productId, quantity = 1) {
        fetch(SITE_URL + '/ajax/cart.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `action=add&product_id=${productId}&quantity=${quantity}`
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Update cart count
                updateCartCount(data.cart_count);

                // Show success notification
                showNotification(data.message, 'success');
            } else {
                showNotification(data.message || 'কিছু সমস্যা হয়েছে', 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('কিছু সমস্যা হয়েছে', 'error');
        });
    };

    // Add to cart button click handlers
    document.querySelectorAll('.add-to-cart-btn').forEach(function(btn) {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const productId = this.dataset.productId;
            addToCart(productId, 1);

            // Button animation
            this.innerHTML = '<i class="fas fa-check"></i> যোগ হয়েছে';
            this.disabled = true;

            setTimeout(() => {
                this.innerHTML = '<i class="fas fa-shopping-cart"></i> কার্টে যোগ করুন';
                this.disabled = false;
            }, 2000);
        });
    });

    // =============================================
    // Update Cart Count
    // =============================================
    function updateCartCount(count) {
        const cartCountElements = document.querySelectorAll('.cart-count');
        cartCountElements.forEach(function(el) {
            el.textContent = count;
            // Animation
            el.style.transform = 'scale(1.3)';
            setTimeout(() => {
                el.style.transform = 'scale(1)';
            }, 200);
        });
    }

    // =============================================
    // Wishlist
    // =============================================
    document.querySelectorAll('.add-to-wishlist').forEach(function(btn) {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const productId = this.dataset.productId;
            const icon = this.querySelector('i');

            // Toggle heart icon
            if (icon.classList.contains('far')) {
                icon.classList.remove('far');
                icon.classList.add('fas');
                icon.style.color = '#e91e8c';
                showNotification('উইশলিস্টে যোগ হয়েছে', 'success');
            } else {
                icon.classList.remove('fas');
                icon.classList.add('far');
                icon.style.color = '';
                showNotification('উইশলিস্ট থেকে সরানো হয়েছে', 'success');
            }

            // Store in localStorage for now
            let wishlist = JSON.parse(localStorage.getItem('wishlist') || '[]');
            const index = wishlist.indexOf(productId);

            if (index > -1) {
                wishlist.splice(index, 1);
            } else {
                wishlist.push(productId);
            }

            localStorage.setItem('wishlist', JSON.stringify(wishlist));
        });
    });

    // =============================================
    // Show Notification
    // =============================================
    window.showNotification = function(message, type = 'success') {
        // Remove existing notifications
        document.querySelectorAll('.notification').forEach(n => n.remove());

        const notification = document.createElement('div');
        notification.className = `notification notification-${type}`;
        notification.innerHTML = `
            <div class="notification-content">
                <i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'}"></i>
                <span>${message}</span>
            </div>
        `;

        // Styles
        notification.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            background: ${type === 'success' ? '#28a745' : '#dc3545'};
            color: white;
            padding: 1rem 1.5rem;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            z-index: 10000;
            animation: slideIn 0.3s ease;
        `;

        // Add keyframes
        if (!document.getElementById('notification-styles')) {
            const style = document.createElement('style');
            style.id = 'notification-styles';
            style.textContent = `
                @keyframes slideIn {
                    from { transform: translateX(100%); opacity: 0; }
                    to { transform: translateX(0); opacity: 1; }
                }
                @keyframes slideOut {
                    from { transform: translateX(0); opacity: 1; }
                    to { transform: translateX(100%); opacity: 0; }
                }
            `;
            document.head.appendChild(style);
        }

        document.body.appendChild(notification);

        // Auto remove
        setTimeout(() => {
            notification.style.animation = 'slideOut 0.3s ease forwards';
            setTimeout(() => notification.remove(), 300);
        }, 3000);
    };

    // =============================================
    // Quick View Modal (Basic Implementation)
    // =============================================
    document.querySelectorAll('.quick-view').forEach(function(btn) {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const productId = this.dataset.productId;
            // For now, just redirect to product page
            // In a full implementation, this would open a modal
            window.location.href = SITE_URL + '/product.php?id=' + productId;
        });
    });

    // =============================================
    // Lazy Loading Images
    // =============================================
    if ('IntersectionObserver' in window) {
        const imageObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    if (img.dataset.src) {
                        img.src = img.dataset.src;
                        img.removeAttribute('data-src');
                    }
                    observer.unobserve(img);
                }
            });
        });

        document.querySelectorAll('img[data-src]').forEach(img => {
            imageObserver.observe(img);
        });
    }

    // =============================================
    // Form Validation
    // =============================================
    document.querySelectorAll('form[data-validate]').forEach(function(form) {
        form.addEventListener('submit', function(e) {
            let isValid = true;
            const requiredFields = form.querySelectorAll('[required]');

            requiredFields.forEach(function(field) {
                if (!field.value.trim()) {
                    isValid = false;
                    field.style.borderColor = '#dc3545';
                } else {
                    field.style.borderColor = '';
                }
            });

            if (!isValid) {
                e.preventDefault();
                showNotification('সকল প্রয়োজনীয় ফিল্ড পূরণ করুন', 'error');
            }
        });
    });

    // =============================================
    // Search Autocomplete (Basic)
    // =============================================
    const searchInput = document.querySelector('.search-bar input');
    if (searchInput) {
        let debounceTimer;

        searchInput.addEventListener('input', function() {
            clearTimeout(debounceTimer);
            const query = this.value.trim();

            if (query.length < 2) return;

            debounceTimer = setTimeout(() => {
                // In a full implementation, this would fetch suggestions
                // For now, we just submit on Enter
            }, 300);
        });
    }

    // =============================================
    // Smooth Scroll for Anchor Links
    // =============================================
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                e.preventDefault();
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });

    // =============================================
    // Header Scroll Effect
    // =============================================
    const header = document.querySelector('.header');
    let lastScroll = 0;

    window.addEventListener('scroll', function() {
        const currentScroll = window.pageYOffset;

        if (currentScroll > 100) {
            header.style.boxShadow = '0 2px 10px rgba(0,0,0,0.1)';
        } else {
            header.style.boxShadow = '0 1px 3px rgba(0,0,0,0.1)';
        }

        lastScroll = currentScroll;
    });

    // =============================================
    // Initialize Wishlist Icons
    // =============================================
    const wishlist = JSON.parse(localStorage.getItem('wishlist') || '[]');
    wishlist.forEach(productId => {
        const btn = document.querySelector(`.add-to-wishlist[data-product-id="${productId}"]`);
        if (btn) {
            const icon = btn.querySelector('i');
            if (icon) {
                icon.classList.remove('far');
                icon.classList.add('fas');
                icon.style.color = '#e91e8c';
            }
        }
    });

    // =============================================
    // Bengali Number Formatter
    // =============================================
    window.formatBengaliNumber = function(num) {
        const bengaliDigits = ['০', '১', '২', '৩', '৪', '৫', '৬', '৭', '৮', '৯'];
        return num.toString().replace(/\d/g, d => bengaliDigits[d]);
    };

    // =============================================
    // Console Welcome Message
    // =============================================
    console.log('%c গল্পু 🌸', 'font-size: 24px; font-weight: bold; color: #e91e8c;');
    console.log('%c Bangla Skincare eCommerce', 'font-size: 14px; color: #666;');

})();
