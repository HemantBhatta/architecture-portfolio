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
     * Project Category Tab Filtering with AJAX
     */
    function initProjectFiltering() {
        const tabLinks = $('.category-tabs .nav-link');
        const projectsGrid = $('#projects-grid');
        const loadingIndicator = $('.projects-loading');

        if (tabLinks.length === 0 || projectsGrid.length === 0) {
            return;
        }

        tabLinks.on('click', function(e) {
            e.preventDefault();

            const clickedTab = $(this);
            const category = clickedTab.data('category');

            // Update active state
            tabLinks.removeClass('active').attr('aria-selected', 'false');
            clickedTab.addClass('active').attr('aria-selected', 'true');

            // Show loading indicator
            loadingIndicator.addClass('active');
            projectsGrid.css('opacity', '0.5');

            // AJAX request
            $.ajax({
                url: architectTheme.ajaxurl,
                type: 'POST',
                data: {
                    action: 'filter_projects',
                    category: category,
                    nonce: architectTheme.nonce
                },
                success: function(response) {
                    if (response.success) {
                        projectsGrid.html(response.data);
                        projectsGrid.css('opacity', '1');
                        
                        // Trigger animation for new cards
                        projectsGrid.find('.project-card').each(function(index) {
                            $(this).css({
                                'opacity': '0',
                                'transform': 'translateY(20px)'
                            }).delay(index * 100).animate({
                                'opacity': '1'
                            }, 400, function() {
                                $(this).css('transform', 'translateY(0)');
                            });
                        });
                    }
                },
                error: function() {
                    alert('Error loading projects. Please try again.');
                    projectsGrid.css('opacity', '1');
                },
                complete: function() {
                    loadingIndicator.removeClass('active');
                }
            });

            // Update URL without page reload (optional, for better UX)
            const url = clickedTab.attr('href');
            if (history.pushState) {
                history.pushState(null, null, url);
            }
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
