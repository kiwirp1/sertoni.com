// Cart Management
let cart = [];
let cartTotal = 0;

// Initialize
document.addEventListener('DOMContentLoaded', function() {
    initCountdown();
    initAnnouncements();
    updateCartDisplay();
});

// Mobile Menu Toggle
function toggleMobileMenu() {
    const mobileMenu = document.querySelector('.mobile-menu');
    const overlay = document.querySelector('.cart-overlay');
    mobileMenu.classList.toggle('active');
    overlay.classList.toggle('active');
}

// Mobile Dropdown Toggle
function toggleMobileDropdown(btn) {
    const dropdown = btn.parentElement;
    dropdown.classList.toggle('active');
}

// Search Toggle
function toggleSearch() {
    const searchOverlay = document.querySelector('.search-overlay');
    searchOverlay.classList.toggle('active');
    
    if (searchOverlay.classList.contains('active')) {
        setTimeout(() => {
            document.querySelector('.search-input').focus();
        }, 100);
    }
}

// Cart Toggle
function toggleCart() {
    const cartSidebar = document.querySelector('.cart-sidebar');
    const overlay = document.querySelector('.cart-overlay');
    const mobileMenu = document.querySelector('.mobile-menu');
    
    // Close mobile menu if open
    mobileMenu.classList.remove('active');
    
    cartSidebar.classList.toggle('active');
    overlay.classList.toggle('active');
}

// Add to Cart
function addToCart(productName, price) {
    // Check if product already exists in cart
    const existingItem = cart.find(item => item.name === productName);
    
    if (existingItem) {
        existingItem.quantity++;
    } else {
        cart.push({
            name: productName,
            price: price,
            quantity: 1,
            image: getProductImage(productName)
        });
    }
    
    updateCartDisplay();
    toggleCart();
    
    // Show feedback
    showNotification(`${productName} added to cart!`);
}

// Get product image based on name
function getProductImage(productName) {
    const imageMap = {
        'Navy Wool Blazer': 'https://images.unsplash.com/photo-1594938298603-c8148c4dae35?w=200&h=200&fit=crop',
        'Charcoal Tweed Blazer': 'https://images.unsplash.com/photo-1593252719532-347415e4b056?w=200&h=200&fit=crop',
        'Burgundy Velvet Blazer': 'https://images.unsplash.com/photo-1617127365659-c47fa864d8bc?w=200&h=200&fit=crop',
        'Royal Blue Silk Ascot': 'https://images.unsplash.com/photo-1598032895922-1e9e569c4f8f?w=200&h=200&fit=crop',
        'Emerald Paisley Ascot': 'https://images.unsplash.com/photo-1616091216791-a5360b5fc78a?w=200&h=200&fit=crop',
        'Burgundy Silk Ascot': 'https://images.unsplash.com/photo-1586790170083-2f9ceadc732d?w=200&h=200&fit=crop'
    };
    
    return imageMap[productName] || 'https://images.unsplash.com/photo-1598032895922-1e9e569c4f8f?w=200&h=200&fit=crop';
}

// Remove from Cart
function removeFromCart(index) {
    cart.splice(index, 1);
    updateCartDisplay();
}

// Update Cart Display
function updateCartDisplay() {
    const cartItems = document.getElementById('cart-items');
    const cartCount = document.querySelector('.cart-count');
    const cartTotalElement = document.getElementById('cart-total');
    
    // Update cart count
    const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
    cartCount.textContent = totalItems;
    
    // Update cart items
    if (cart.length === 0) {
        cartItems.innerHTML = '<p class="cart-empty">Your cart is empty</p>';
        cartTotal = 0;
    } else {
        cartItems.innerHTML = cart.map((item, index) => `
            <div class="cart-item">
                <img src="${item.image}" alt="${item.name}" class="cart-item-image">
                <div class="cart-item-details">
                    <h4 class="cart-item-name">${item.name}</h4>
                    <p class="cart-item-price">$${item.price} × ${item.quantity}</p>
                    <button class="cart-item-remove" onclick="removeFromCart(${index})">Remove</button>
                </div>
            </div>
        `).join('');
        
        cartTotal = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
    }
    
    // Update cart total
    cartTotalElement.textContent = `$${cartTotal.toLocaleString()}`;
}

// Show Notification
function showNotification(message) {
    const notification = document.createElement('div');
    notification.style.cssText = `
        position: fixed;
        top: 100px;
        right: 20px;
        background: var(--accent-gold);
        color: var(--primary-bg);
        padding: 15px 25px;
        border-radius: 4px;
        font-size: 14px;
        font-weight: 500;
        z-index: 1000;
        animation: slideIn 0.3s ease-out;
    `;
    notification.textContent = message;
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.style.animation = 'slideOut 0.3s ease-out';
        setTimeout(() => notification.remove(), 300);
    }, 2500);
}

// Tab Switching
function switchTab(index) {
    const tabBtns = document.querySelectorAll('.tab-btn');
    const tabPanels = document.querySelectorAll('.tab-panel');
    
    tabBtns.forEach(btn => btn.classList.remove('active'));
    tabPanels.forEach(panel => panel.classList.remove('active'));
    
    tabBtns[index].classList.add('active');
    tabPanels[index].classList.add('active');
}

// Carousel Scroll
function scrollCarousel(carouselId, direction) {
    const carousel = document.getElementById(carouselId + '-grid');
    if (!carousel) return;
    
    const scrollAmount = carousel.offsetWidth * 0.8;
    const currentScroll = carousel.scrollLeft;
    const targetScroll = currentScroll + (scrollAmount * direction);
    
    carousel.scrollTo({
        left: targetScroll,
        behavior: 'smooth'
    });
}

// Announcement Carousel
let currentAnnouncement = 0;
let announcementInterval;

function initAnnouncements() {
    announcementInterval = setInterval(() => {
        changeAnnouncement(1);
    }, 5000);
}

function changeAnnouncement(direction) {
    const items = document.querySelectorAll('.announcement-item');
    items[currentAnnouncement].classList.remove('active');
    
    currentAnnouncement = (currentAnnouncement + direction + items.length) % items.length;
    items[currentAnnouncement].classList.add('active');
    
    // Reset interval
    clearInterval(announcementInterval);
    initAnnouncements();
}

// Countdown Timer
function initCountdown() {
    // Set target date to next Sunday at 23:59
    const now = new Date();
    const targetDate = new Date(now);
    const daysUntilSunday = (7 - now.getDay()) % 7 || 7;
    targetDate.setDate(now.getDate() + daysUntilSunday);
    targetDate.setHours(23, 59, 59, 999);
    
    updateCountdown(targetDate);
    setInterval(() => updateCountdown(targetDate), 1000);
}

function updateCountdown(targetDate) {
    const now = new Date();
    const difference = targetDate - now;
    
    if (difference <= 0) {
        document.getElementById('days').textContent = '00';
        document.getElementById('hours').textContent = '00';
        document.getElementById('minutes').textContent = '00';
        document.getElementById('seconds').textContent = '00';
        return;
    }
    
    const days = Math.floor(difference / (1000 * 60 * 60 * 24));
    const hours = Math.floor((difference % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
    const minutes = Math.floor((difference % (1000 * 60 * 60)) / (1000 * 60));
    const seconds = Math.floor((difference % (1000 * 60)) / 1000);
    
    document.getElementById('days').textContent = String(days).padStart(2, '0');
    document.getElementById('hours').textContent = String(hours).padStart(2, '0');
    document.getElementById('minutes').textContent = String(minutes).padStart(2, '0');
    document.getElementById('seconds').textContent = String(seconds).padStart(2, '0');
}

// Newsletter Subscription
function subscribeNewsletter(event) {
    event.preventDefault();
    const email = event.target.querySelector('input[type="email"]').value;
    
    // Simulate subscription
    showNotification('Successfully subscribed to newsletter!');
    event.target.reset();
}

// Close mobile menu when clicking outside
document.addEventListener('click', function(event) {
    const mobileMenu = document.querySelector('.mobile-menu');
    const mobileToggle = document.querySelector('.mobile-menu-toggle');
    const overlay = document.querySelector('.cart-overlay');
    
    if (mobileMenu.classList.contains('active') && 
        !mobileMenu.contains(event.target) && 
        !mobileToggle.contains(event.target)) {
        mobileMenu.classList.remove('active');
        overlay.classList.remove('active');
    }
});

// Smooth scroll for anchor links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
            
            // Close mobile menu if open
            const mobileMenu = document.querySelector('.mobile-menu');
            const overlay = document.querySelector('.cart-overlay');
            mobileMenu.classList.remove('active');
            overlay.classList.remove('active');
        }
    });
});

// Header scroll effect
let lastScroll = 0;
window.addEventListener('scroll', function() {
    const header = document.querySelector('.header');
    const currentScroll = window.pageYOffset;
    
    if (currentScroll > 100) {
        header.style.boxShadow = '0 2px 20px rgba(0, 0, 0, 0.3)';
    } else {
        header.style.boxShadow = 'none';
    }
    
    lastScroll = currentScroll;
});

// Lazy loading images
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

// Add animation on scroll
const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -50px 0px'
};

const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.style.opacity = '1';
            entry.target.style.transform = 'translateY(0)';
        }
    });
}, observerOptions);

// Observe elements for scroll animations
document.querySelectorAll('.product-card, .journal-card, .feature-item').forEach(el => {
    el.style.opacity = '0';
    el.style.transform = 'translateY(30px)';
    el.style.transition = 'opacity 0.6s ease-out, transform 0.6s ease-out';
    observer.observe(el);
});

// Add CSS animations
const style = document.createElement('style');
style.textContent = `
    @keyframes slideIn {
        from {
            transform: translateX(100%);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
    
    @keyframes slideOut {
        from {
            transform: translateX(0);
            opacity: 1;
        }
        to {
            transform: translateX(100%);
            opacity: 0;
        }
    }
`;
document.head.appendChild(style);