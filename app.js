/**
 * ANIMLAB Landing Page JavaScript Logic
 * - Mobile hamburger menu toggle
 * - Fixed navbar scroll effect
 * - Smooth scroll for anchor links
 * - Client-side form validation
 */

document.addEventListener('DOMContentLoaded', () => {
    // ----------------------------------------------------
    // 1. Mobile Menu Toggle
    // ----------------------------------------------------
    const hamburger = document.querySelector('.hamburger');
    const navMenu = document.querySelector('.nav-menu');
    const navLinks = document.querySelectorAll('.nav-link');

    const toggleMenu = () => {
        hamburger.classList.toggle('active');
        navMenu.classList.toggle('active');
        
        // Prevent body scroll when menu is open
        if (navMenu.classList.contains('active')) {
            document.body.style.overflow = 'hidden';
        } else {
            document.body.style.overflow = 'auto';
        }
    };

    hamburger.addEventListener('click', toggleMenu);

    // Close menu when a link is clicked
    navLinks.forEach(link => {
        link.addEventListener('click', () => {
            if (navMenu.classList.contains('active')) {
                toggleMenu();
            }
        });
    });

    // ----------------------------------------------------
    // 2. Fixed Navbar Scroll Effect
    // ----------------------------------------------------
    const navbar = document.querySelector('.navbar');
    
    const handleScroll = () => {
        if (window.scrollY > 50) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    };

    window.addEventListener('scroll', handleScroll);
    // Trigger once on load in case the page is already scrolled
    handleScroll();

    // ----------------------------------------------------
    // 3. Smooth Scroll to Forms / Anchors
    // ----------------------------------------------------
    const scrollButtons = document.querySelectorAll('[data-scroll-to]');
    
    scrollButtons.forEach(btn => {
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            const targetId = btn.getAttribute('data-scroll-to');
            const targetElement = document.getElementById(targetId);
            
            if (targetElement) {
                const navbarHeight = navbar.offsetHeight;
                const targetPosition = targetElement.getBoundingClientRect().top + window.pageYOffset - navbarHeight;
                
                window.scrollTo({
                    top: targetPosition,
                    behavior: 'smooth'
                });
            }
        });
    });

    // ----------------------------------------------------
    // 4. Form Client-Side Validation
    // ----------------------------------------------------
    const form = document.getElementById('registration-form');
    
    if (form) {
        form.addEventListener('submit', (e) => {
            let isValid = true;
            
            const parentNameInput = document.getElementById('parent_name');
            const whatsappInput = document.getElementById('whatsapp_number');
            const childFirstnameInput = document.getElementById('child_firstname');
            const childAgeInput = document.getElementById('child_age');
            
            // Clean old error borders
            [parentNameInput, whatsappInput, childFirstnameInput, childAgeInput].forEach(input => {
                input.style.borderColor = '';
            });

            // 1. Parent Name Validation
            if (parentNameInput.value.trim() === '') {
                parentNameInput.style.borderColor = '#EF4444';
                isValid = false;
            }

            // 2. WhatsApp Number Validation (format checking: optionally starts with +, contains 8 to 15 digits)
            const whatsappRegex = /^\+?[0-9\s\-]{8,20}$/;
            if (!whatsappRegex.test(whatsappInput.value.trim())) {
                whatsappInput.style.borderColor = '#EF4444';
                isValid = false;
                alert('Veuillez entrer un numéro WhatsApp valide (ex: +221 77 000 00 00)');
            }

            // 3. Child First Name Validation
            if (childFirstnameInput.value.trim() === '') {
                childFirstnameInput.style.borderColor = '#EF4444';
                isValid = false;
            }

            // 4. Child Age Validation (Camp is typically for children aged 6 to 17)
            const age = parseInt(childAgeInput.value, 10);
            if (isNaN(age) || age < 4 || age > 18) {
                childAgeInput.style.borderColor = '#EF4444';
                isValid = false;
                alert('L’âge de l’enfant doit être compris entre 4 et 18 ans.');
            }

            if (!isValid) {
                e.preventDefault(); // Stop submission if invalid
            }
        });
    }
});



