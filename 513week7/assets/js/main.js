// Vinyl Vintage Records - Main JavaScript File

// DOM Elements
const navLinks = document.querySelectorAll('.navbar-nav .nav-link');
const dropdownToggles = document.querySelectorAll('.dropdown-toggle');
const mobileMenuBtn = document.querySelector('.navbar-toggler');
const mobileMenu = document.querySelector('.navbar-collapse');

// Initialize page functionality
document.addEventListener('DOMContentLoaded', function() {
    // Highlight active nav link
    highlightActiveNavLink();
    
    // Add smooth scrolling for anchor links
    addSmoothScrolling();
    
    // Add animations for elements when they come into view
    initScrollAnimations();
    
    // Initialize cart functionality
    initCartFunctions();
    
    // Add mobile menu toggle functionality
    if (mobileMenuBtn && mobileMenu) {
        mobileMenuBtn.addEventListener('click', toggleMobileMenu);
    }
});

// Highlight active navigation link based on current URL
function highlightActiveNavLink() {
    const currentUrl = window.location.pathname;
    
    navLinks.forEach(link => {
        const linkUrl = new URL(link.href).pathname;
        
        // Check if current URL matches the link URL
        if (currentUrl === linkUrl) {
            link.classList.add('active');
        } else {
            link.classList.remove('active');
        }
    });
}

// Add smooth scrolling to anchor links
function addSmoothScrolling() {
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            
            document.querySelector(this.getAttribute('href')).scrollIntoView({
                behavior: 'smooth'
            });
        });
    });
}

// Toggle mobile menu
function toggleMobileMenu() {
    mobileMenu.classList.toggle('show');
}

// Initialize scroll animations
function initScrollAnimations() {
    const animatedElements = document.querySelectorAll('.card, .stat-item, .hero-section');
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
                observer.unobserve(entry.target);
            }
        });
    }, {
        threshold: 0.1
    });
    
    animatedElements.forEach(element => {
        element.style.opacity = '0';
        element.style.transform = 'translateY(20px)';
        element.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        observer.observe(element);
    });
}

// Initialize cart functions
function initCartFunctions() {
    // Add event listeners to add-to-cart buttons
    const addToCartButtons = document.querySelectorAll('form[action*="add_to_cart.php"] button');
    
    addToCartButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            // Add loading state
            const originalText = this.innerHTML;
            this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Adding...';
            this.disabled = true;
            
            // Reset button after form submission
            setTimeout(() => {
                this.innerHTML = originalText;
                this.disabled = false;
            }, 1500);
        });
    });
}

// Add hover effects to category and product cards
function addCardHoverEffects() {
    const cards = document.querySelectorAll('.card');
    
    cards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-5px)';
            this.style.boxShadow = '0 10px 20px rgba(0,0,0,0.15)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
            this.style.boxShadow = '0 2px 10px rgba(0,0,0,0.1)';
        });
    });
}

// Call card hover effects function
document.addEventListener('DOMContentLoaded', addCardHoverEffects);