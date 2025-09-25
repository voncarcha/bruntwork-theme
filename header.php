<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php wp_title('|', true, 'right'); ?><?php bloginfo('name'); ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- GSAP CDN -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Poppins', 'sans-serif'],
                        poppins: ['Poppins', 'sans-serif'],
                    },
                    colors: {
                        primary: '#000A1D',
                        secondary: '#000B26',
                        white: '#f2f2f2',
                        black: '#000000',
                        app_100: '#000A1D',
                        app_200: '#000B26',
                        app_300: '#292738',
                        app_400: '#186EF2',
                        app_500: '#6D18EF',
                    },
                    backgroundImage: {
                        'gradient-radial': 'radial-gradient(var(--tw-gradient-stops))',
                        'gradient-conic': 'conic-gradient(from 180deg at 50% 50%, var(--tw-gradient-stops))',
                        'gradient-app': 'linear-gradient(to right, #186EF2, #6D18EF)',
                        'gradient-app-hover': 'linear-gradient(to left, #186EF2, #6D18EF)',
                        'gradient-app-vertical': 'linear-gradient(to bottom, #186EF2, #6D18EF)',
                        'gradient-app-diagonal': 'linear-gradient(135deg, #186EF2, #6D18EF)',
                    }
                }
            }
        }
    </script>
    <style>
        /* Responsive admin bar positioning */
        @media screen and (max-width: 782px) {
            .admin-bar header.fixed {
                top: 46px !important;
            }
        }
    </style>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Navigation functionality
            const menuToggle = document.getElementById('menuToggle');
            const menuClose = document.getElementById('menuClose');
            const sideNav = document.getElementById('sideNav');
            const navOverlay = document.getElementById('navOverlay');
            const topNav = document.getElementById('topNav');
            const navLinks = document.querySelectorAll('.nav-link');
            
            let isNavOpen = false;
            let isScrollingUp = true;
            let prevScrollY = 0;

            // Toggle navigation
            function toggleNav() {
                isNavOpen = !isNavOpen;
                if (isNavOpen) {
                    sideNav.classList.remove('translate-x-full');
                    navOverlay.classList.remove('opacity-0', 'invisible');
                    document.body.style.overflow = 'hidden';
                } else {
                    sideNav.classList.add('translate-x-full');
                    navOverlay.classList.add('opacity-0', 'invisible');
                    document.body.style.overflow = '';
                }
            }

            // Close navigation
            function closeNav() {
                if (isNavOpen) {
                    isNavOpen = false;
                    sideNav.classList.add('translate-x-full');
                    navOverlay.classList.add('opacity-0', 'invisible');
                    document.body.style.overflow = '';
                }
            }

            // Scroll behavior
            function handleScroll() {
                const currentScrollY = window.scrollY;
                isScrollingUp = currentScrollY < prevScrollY;
                
                if (isScrollingUp) {
                    topNav.classList.remove('absolute');
                    topNav.classList.add('fixed');
                } else {
                    topNav.classList.remove('fixed');
                    topNav.classList.add('absolute');
                }
                
                prevScrollY = currentScrollY;
            }

            // Event listeners
            menuToggle.addEventListener('click', toggleNav);
            menuClose.addEventListener('click', toggleNav);
            navOverlay.addEventListener('click', closeNav);
            
            // Close nav when clicking nav links
            navLinks.forEach(link => {
                link.addEventListener('click', closeNav);
            });

            // Scroll listener
            window.addEventListener('scroll', handleScroll);

            // ESC key to close nav
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && isNavOpen) {
                    closeNav();
                }
            });

            // Projects Show More functionality
            const showMoreBtn = document.getElementById('showMoreBtn');
            const showMoreContainer = document.getElementById('showMoreContainer');
            const additionalProjects = document.querySelectorAll('.additional-project');
            
            if (showMoreBtn && additionalProjects.length > 0) {
                showMoreBtn.addEventListener('click', function() {
                    // Show all additional projects
                    additionalProjects.forEach(project => {
                        project.classList.remove('hidden');
                    });
                    
                    // Hide the show more button
                    showMoreContainer.style.display = 'none';
                });
            }

            // Contact Form functionality
            const contactForm = document.getElementById('contactForm');
            const submitBtn = document.getElementById('submitBtn');
            const thankyouModal = document.getElementById('thankyouModal');
            const modalOverlay = document.getElementById('modalOverlay');
            const closeModal = document.getElementById('closeModal');
            
            if (contactForm) {
                contactForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    
                    // Get form data
                    const name = document.getElementById('name').value.trim();
                    const email = document.getElementById('email').value.trim();
                    const message = document.getElementById('message').value.trim();
                    
                    // Clear previous error messages
                    const errorMessages = document.querySelectorAll('.error-message');
                    errorMessages.forEach(error => error.classList.add('hidden'));
                    
                    // Validate form
                    let isValid = true;
                    
                    if (!name) {
                        document.querySelector('#name + .error-message').classList.remove('hidden');
                        isValid = false;
                    }
                    
                    if (!email || !isValidEmail(email)) {
                        document.querySelector('#email + .error-message').classList.remove('hidden');
                        isValid = false;
                    }
                    
                    if (!message) {
                        document.querySelector('#message + .error-message').classList.remove('hidden');
                        isValid = false;
                    }
                    
                    if (isValid) {
                        // Show loading state
                        submitBtn.innerHTML = 'Sending...';
                        submitBtn.disabled = true;
                        submitBtn.classList.add('cursor-not-allowed', 'bg-slate-900');
                        submitBtn.classList.remove('bg-gradient-app', 'hover:bg-gradient-app-hover');
                        
                        // Simulate form submission (replace with actual submission logic)
                        setTimeout(() => {
                            // Reset form
                            contactForm.reset();
                            
                            // Reset button
                            submitBtn.innerHTML = 'Send';
                            submitBtn.disabled = false;
                            submitBtn.classList.remove('cursor-not-allowed', 'bg-slate-900');
                            submitBtn.classList.add('bg-gradient-app', 'hover:bg-gradient-app-hover');
                            
                            // Show thank you modal
                            showThankYouModal();
                        }, 1500);
                    }
                });
            }
            
            // Email validation function
            function isValidEmail(email) {
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                return emailRegex.test(email);
            }
            
            // Show thank you modal
            function showThankYouModal() {
                thankyouModal.classList.remove('hidden');
                modalOverlay.classList.remove('hidden');
                document.body.style.overflow = 'hidden';
            }
            
            // Hide thank you modal
            function hideThankYouModal() {
                thankyouModal.classList.add('hidden');
                modalOverlay.classList.add('hidden');
                document.body.style.overflow = '';
            }
            
            // Modal close events
            if (closeModal) {
                closeModal.addEventListener('click', hideThankYouModal);
            }
            
            if (modalOverlay) {
                modalOverlay.addEventListener('click', hideThankYouModal);
            }
            
            // ESC key to close modal
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && !thankyouModal.classList.contains('hidden')) {
                    hideThankYouModal();
                }
            });

            // GSAP Animations
            // Register ScrollTrigger plugin
            gsap.registerPlugin(ScrollTrigger);

            // animateWithGsap utility function
            const animateWithGsap = (target, animationProps, scrollProps = {}) => {
                gsap.to(target, {
                    ...animationProps,
                    scrollTrigger: {
                        trigger: target,
                        toggleActions: "play none none none",
                        start: "top 85%",
                        ...scrollProps,
                    },
                });
            };

            // Utility function for creating stagger animations
            const createStaggerAnimation = (sectionName, selector, options = {}) => {
                const {
                    staggerAmount = 0.4,
                    delay = 300,
                    duration = 0.8,
                    ease = "power2.out",
                    startPosition = "top 85%"
                } = options;

                console.log(`Initializing GSAP ${sectionName} animations with stagger`);
                
                // Set initial state for elements - hidden
                gsap.set(selector, { 
                    opacity: 0, 
                    y: 30,
                    visibility: "hidden"
                });

                // Small delay to ensure DOM is settled
                setTimeout(() => {
                    // Create timeline for staggered animation
                    const timeline = gsap.timeline({
                        scrollTrigger: {
                            trigger: selector,
                            toggleActions: "play none none none",
                            start: startPosition,
                        }
                    });

                    // Animate each element with stagger
                    timeline.to(selector, {
                        opacity: 1,
                        y: 0,
                        visibility: "visible",
                        duration: duration,
                        ease: ease,
                        stagger: {
                            amount: staggerAmount,
                            from: "start",
                        }
                    });

                    console.log(`GSAP ${sectionName} stagger animations initialized`);
                }, delay);
            };

            // Initialize all section animations
            const initializeAllAnimations = () => {
                // Clear any existing ScrollTriggers
                ScrollTrigger.killAll();
                
                // Initialize each section with custom settings
                createStaggerAnimation("hero", ".hero-animate", {
                    staggerAmount: 0.3,
                    delay: 300
                });
                
                createStaggerAnimation("about", ".about-animate", {
                    staggerAmount: 0.4,
                    delay: 400
                });
                
                createStaggerAnimation("projects", ".projects-animate", {
                    staggerAmount: 0.5,
                    delay: 500
                });
                
                createStaggerAnimation("services", ".services-animate", {
                    staggerAmount: 0.6,
                    delay: 600
                });
                
                createStaggerAnimation("contact", ".contact-animate", {
                    staggerAmount: 0.3,
                    delay: 700
                });

                // Refresh ScrollTrigger to recalculate positions after all animations
                setTimeout(() => {
                    ScrollTrigger.refresh();
                    console.log("All GSAP stagger animations initialized and ScrollTrigger refreshed");
                }, 800);
            };

            // Initialize animations after DOM is ready
            initializeAllAnimations();

            // Brand logos infinite scroll animation
            const initializeBrandAnimation = () => {
                const brandTrack = document.getElementById('brandLogosTrack');
                if (brandTrack) {
                    // Get the width of the first set of logos (half the total)
                    const logoItems = brandTrack.querySelectorAll('.brand-logo-item');
                    const totalItems = logoItems.length;
                    const halfItems = totalItems / 2;
                    
                    // Calculate the distance to scroll (width of half the logos)
                    let scrollDistance = 0;
                    for (let i = 0; i < halfItems; i++) {
                        scrollDistance += logoItems[i].offsetWidth + 40; // 40px is the gap
                    }
                    
                    // Create infinite scroll animation
                    gsap.to(brandTrack, {
                        x: -scrollDistance,
                        duration: 30, // 20 seconds for one complete cycle
                        ease: "none",
                        repeat: -1, // Infinite repeat
                        repeatDelay: 0
                    });
                    
                    console.log("Brand logos infinite scroll animation initialized");
                }
            };

            // Initialize brand animation with a delay to ensure DOM is ready
            setTimeout(initializeBrandAnimation, 500);
        });
    </script>
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>

<!-- Top Navigation -->
<nav id="topNav" class="py-[0px] left-0 top-0 z-50 w-full transition-all duration-300 fixed" style="top: <?php echo is_admin_bar_showing() ? '32px' : '0'; ?>">
    <section class="mx-auto flex max-w-[1650px] items-center justify-between">
        <a href="<?php echo esc_url(home_url('/')); ?>" class="block w-[150px] ml-[15px]">
            <img src="<?php echo get_template_directory_uri(); ?>/images/logo.png" alt="<?php bloginfo('name'); ?>" class="h-12 w-auto object-contain">
        </a>
        <button id="menuToggle" class="block mr-[40px] p-2 hover:bg-app_300 rounded-lg transition-colors">
            <img src="<?php echo get_template_directory_uri(); ?>/images/menu-icon.svg" alt="Menu" class="w-7 h-6">
        </button>
    </section>
</nav>

<!-- Side Navigation -->
<nav id="sideNav" class="fixed right-0 top-0 z-50 h-full w-full max-w-[400px] bg-slate-700 transition-all duration-300 translate-x-full">
    <button id="menuClose" class="absolute right-[40px] top-[40px] block p-2 hover:bg-slate-600 rounded-lg transition-colors">
        <img src="<?php echo get_template_directory_uri(); ?>/images/menu-close.svg" alt="Close" class="w-6 h-6">
    </button>
    <ul class="flex flex-col gap-[20px] p-[50px] text-[26px] text-white font-poppins">
        <li>
            <a href="<?php echo esc_url(home_url('/')); ?>" class="nav-link hover:text-app_400 transition-colors">
                Home
            </a>
        </li>
        <li>
            <a href="/#about" class="nav-link hover:text-app_400 transition-colors">
                About
            </a>
        </li>
        <li>
            <a href="/#projects" class="nav-link hover:text-app_400 transition-colors">
                Projects
            </a>
        </li>
        <li>
            <a href="/#services" class="nav-link hover:text-app_400 transition-colors">
                Services
            </a>
        </li>
        <li>
            <a href="/#contact" class="nav-link hover:text-app_400 transition-colors">
                Contact
            </a>
        </li>
    </ul>
</nav>

<!-- Navigation Overlay -->
<div id="navOverlay" class="fixed inset-0 bg-black bg-opacity-50 z-40 opacity-0 invisible transition-all duration-300"></div>
