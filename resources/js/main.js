// Menu mobile
document.addEventListener('DOMContentLoaded', function() {
    // Menu burger pour mobile
    const createMobileMenu = () => {
        const nav = document.querySelector('.nav-links');
        const navbar = document.querySelector('.navbar');
        if (window.innerWidth <= 768 && !document.querySelector('.menu-burger')) {
            const burger = document.createElement('div');
            burger.className = 'menu-burger';
            burger.innerHTML = '<i class="fas fa-bars"></i>';
            burger.onclick = () => nav.classList.toggle('active');
            navbar.insertBefore(burger, nav);
        } else if (window.innerWidth > 768) {
            const burger = document.querySelector('.menu-burger');
            if (burger) burger.remove();
            nav.classList.remove('active');
        }
    };
    
    createMobileMenu();
    window.addEventListener('resize', createMobileMenu);
    
    // Animation au scroll
    const animatedElements = document.querySelectorAll('.animate-on-scroll');
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) entry.target.classList.add('visible');
        });
    }, { threshold: 0.15 });
    animatedElements.forEach(el => observer.observe(el));
});