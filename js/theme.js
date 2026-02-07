/**
 * Architect Theme JavaScript
 * 
 * @package Architect_Theme
 */

(function($) {
    'use strict';

    /**
     * Mobile Menu Toggle
     */
    function initMobileMenu() {
        const toggleButton = $('.mobile-menu-toggle');
        const navigation = $('.main-navigation');

        toggleButton.on('click', function() {
            navigation.toggleClass('active');
            const isExpanded = navigation.hasClass('active');
            toggleButton.attr('aria-expanded', isExpanded);
        });

        // Close menu when clicking outside
        $(document).on('click', function(e) {
            if (!$(e.target).closest('.site-header').length) {
                navigation.removeClass('active');
                toggleButton.attr('aria-expanded', 'false');
            }
        });
    }

    /**
     * Sticky Header on Scroll
     */
    function initStickyHeader() {
        const header = $('.site-header');
        
        $(window).on('scroll', function() {
            if ($(window).scrollTop() > 50) {
                header.addClass('scrolled');
            } else {
                header.removeClass('scrolled');
            }
        });
    }

    /**
     * Project Category Button Filtering with Vanilla JS + AJAX
     */
    function initProjectFiltering() {
        const filterButtons = document.querySelectorAll('.filter-btn');
        const projectsGrid = document.getElementById('projects-gallery-grid');
        const loadingIndicator = document.querySelector('.projects-loading');

        if (filterButtons.length === 0 || !projectsGrid) {
            return;
        }

        filterButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();

                const category = this.getAttribute('data-category');
                const url = this.getAttribute('href');

                // Update active state
                filterButtons.forEach(btn => {
                    btn.classList.remove('active');
                    btn.setAttribute('aria-pressed', 'false');
                });
                this.classList.add('active');
                this.setAttribute('aria-pressed', 'true');

                // Show loading indicator
                if (loadingIndicator) {
                    loadingIndicator.style.display = 'block';
                }
                projectsGrid.style.opacity = '0.5';
                projectsGrid.style.pointerEvents = 'none';

                // Vanilla JS Fetch API for AJAX
                const formData = new FormData();
                formData.append('action', 'filter_projects_gallery');
                formData.append('category', category);
                formData.append('nonce', architectTheme.nonce);

                fetch(architectTheme.ajaxurl, {
                    method: 'POST',
                    credentials: 'same-origin',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Fade out, replace content, fade in
                        projectsGrid.style.opacity = '0';
                        
                        setTimeout(() => {
                            projectsGrid.innerHTML = data.data.html;
                            projectsGrid.style.opacity = '1';
                            projectsGrid.style.pointerEvents = 'auto';
                            
                            // Stagger animation for items
                            const items = projectsGrid.querySelectorAll('.project-gallery-item');
                            items.forEach((item, index) => {
                                item.style.opacity = '0';
                                item.style.transform = 'translateY(20px)';
                                
                                setTimeout(() => {
                                    item.style.transition = 'opacity 0.4s ease, transform 0.4s ease';
                                    item.style.opacity = '1';
                                    item.style.transform = 'translateY(0)';
                                }, index * 50);
                            });
                        }, 300);
                    }
                })
                .catch(error => {
                    console.error('Filter error:', error);
                    projectsGrid.style.opacity = '1';
                    projectsGrid.style.pointerEvents = 'auto';
                })
                .finally(() => {
                    if (loadingIndicator) {
                        loadingIndicator.style.display = 'none';
                    }
                });

                // Update URL without page reload
                if (history.pushState) {
                    history.pushState(null, null, url);
                }
            });

            // Keyboard support
            button.addEventListener('keydown', function(e) {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    this.click();
                }
            });
        });
    }

    /**
     * Lightbox Gallery
     */
    function initLightbox() {
        // Create lightbox HTML if it doesn't exist
        if ($('.lightbox').length === 0) {
            const lightboxHTML = `
                <div class="lightbox" role="dialog" aria-modal="true" aria-label="Image Gallery">
                    <button class="lightbox-close" aria-label="Close lightbox">
                        <i class="fas fa-times"></i>
                    </button>
                    <button class="lightbox-nav lightbox-prev" aria-label="Previous image">
                        <i class="fas fa-chevron-left"></i>
                    </button>
                    <button class="lightbox-nav lightbox-next" aria-label="Next image">
                        <i class="fas fa-chevron-right"></i>
                    </button>
                    <div class="lightbox-content">
                        <img src="" alt="" class="lightbox-image">
                    </div>
                </div>
            `;
            $('body').append(lightboxHTML);
        }

        const lightbox = $('.lightbox');
        const lightboxImage = $('.lightbox-image');
        const closeBtn = $('.lightbox-close');
        const prevBtn = $('.lightbox-prev');
        const nextBtn = $('.lightbox-next');
        
        let currentIndex = 0;
        let galleryImages = [];

        // Initialize gallery images
        function initGalleryImages() {
            galleryImages = [];
            $('.gallery-item img, .project-content img').each(function() {
                const src = $(this).attr('src');
                const alt = $(this).attr('alt') || '';
                
                // Only add if it's a valid image
                if (src && !src.includes('placeholder')) {
                    galleryImages.push({
                        src: src,
                        alt: alt
                    });
                }
            });
        }

        // Open lightbox
        function openLightbox(index) {
            if (galleryImages.length === 0) return;

            currentIndex = index;
            const image = galleryImages[currentIndex];
            
            lightboxImage.attr('src', image.src);
            lightboxImage.attr('alt', image.alt);
            
            lightbox.addClass('active');
            $('body').css('overflow', 'hidden');

            // Show/hide navigation buttons
            if (galleryImages.length <= 1) {
                prevBtn.hide();
                nextBtn.hide();
            } else {
                prevBtn.show();
                nextBtn.show();
            }
        }

        // Close lightbox
        function closeLightbox() {
            lightbox.removeClass('active');
            $('body').css('overflow', '');
        }

        // Navigate to previous image
        function showPrevImage() {
            currentIndex = (currentIndex - 1 + galleryImages.length) % galleryImages.length;
            openLightbox(currentIndex);
        }

        // Navigate to next image
        function showNextImage() {
            currentIndex = (currentIndex + 1) % galleryImages.length;
            openLightbox(currentIndex);
        }

        // Event listeners
        closeBtn.on('click', closeLightbox);
        prevBtn.on('click', showPrevImage);
        nextBtn.on('click', showNextImage);

        // Close on background click
        lightbox.on('click', function(e) {
            if ($(e.target).hasClass('lightbox')) {
                closeLightbox();
            }
        });

        // Keyboard navigation
        $(document).on('keydown', function(e) {
            if (!lightbox.hasClass('active')) return;

            switch(e.key) {
                case 'Escape':
                    closeLightbox();
                    break;
                case 'ArrowLeft':
                    showPrevImage();
                    break;
                case 'ArrowRight':
                    showNextImage();
                    break;
            }
        });

        // Click on gallery images
        $(document).on('click', '.gallery-item img, .project-content img', function(e) {
            e.preventDefault();
            
            initGalleryImages();
            
            const clickedSrc = $(this).attr('src');
            const index = galleryImages.findIndex(img => img.src === clickedSrc);
            
            if (index !== -1) {
                openLightbox(index);
            }
        });

        // Initialize on page load
        initGalleryImages();
    }

    /**
     * Smooth Scroll for Anchor Links
     */
    function initSmoothScroll() {
        $('a[href*="#"]:not([href="#"])').on('click', function(e) {
            if (location.pathname.replace(/^\//, '') === this.pathname.replace(/^\//, '') && 
                location.hostname === this.hostname) {
                
                let target = $(this.hash);
                target = target.length ? target : $('[name=' + this.hash.slice(1) + ']');
                
                if (target.length) {
                    e.preventDefault();
                    $('html, body').animate({
                        scrollTop: target.offset().top - 100
                    }, 800);
                }
            }
        });
    }

    /**
     * Add animation on scroll for elements
     */
    function initScrollAnimations() {
        const animateElements = $('.project-card, .section-title');
        
        function checkVisibility() {
            const windowHeight = $(window).height();
            const scrollTop = $(window).scrollTop();
            
            animateElements.each(function() {
                const element = $(this);
                const elementTop = element.offset().top;
                
                if (elementTop < scrollTop + windowHeight - 100 && !element.hasClass('animated')) {
                    element.addClass('animated');
                    element.css({
                        'opacity': '0',
                        'transform': 'translateY(30px)'
                    }).animate({
                        'opacity': '1'
                    }, 600, function() {
                        $(this).css('transform', 'translateY(0)');
                    });
                }
            });
        }
        
        $(window).on('scroll', checkVisibility);
        checkVisibility(); // Check on page load
    }

    /**
     * Set current menu item
     */
    function setCurrentMenuItem() {
        const currentUrl = window.location.href;
        
        $('.main-navigation a').each(function() {
            if (this.href === currentUrl) {
                $(this).addClass('current');
            }
        });
    }

    /**
     * Initialize all functions on document ready
     */
    $(document).ready(function() {
        initMobileMenu();
        initStickyHeader();
        initProjectFiltering();
        initLightbox();
        initSmoothScroll();
        initScrollAnimations();
        setCurrentMenuItem();
    });

})(jQuery);
