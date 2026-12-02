/**
 * NETREEMA theme JavaScript
 *
 * @package Architect_Theme
 */

(function($) {
    'use strict';

    function initMobileMenu() {
        const toggleButton = $('.mobile-menu-toggle');
        const navigation = $('.main-navigation');

        toggleButton.on('click', function() {
            const isOpen = !navigation.hasClass('active');
            navigation.toggleClass('active', isOpen);
            toggleButton.attr('aria-expanded', isOpen);
            $('body').toggleClass('menu-open', isOpen);
        });

        $(document).on('click', function(e) {
            if (!$(e.target).closest('.site-header').length) {
                navigation.removeClass('active');
                toggleButton.attr('aria-expanded', 'false');
                $('body').removeClass('menu-open');
            }
        });

        $(document).on('keydown', function(e) {
            if (e.key === 'Escape') {
                navigation.removeClass('active');
                toggleButton.attr('aria-expanded', 'false');
                $('body').removeClass('menu-open');
            }
        });
    }

    function initStickyHeader() {
        const header = $('.site-header');

        $(window).on('scroll', function() {
            header.toggleClass('scrolled', $(window).scrollTop() > 20);
        });
    }

    function initProjectFiltering() {
        const filterButtons = document.querySelectorAll('.projects-section .filter-btn[data-category]');
        const projectsGrid = document.getElementById('projects-gallery-grid');
        const loadingIndicator = document.querySelector('.projects-loading');

        if (filterButtons.length === 0 || !projectsGrid || typeof architectTheme === 'undefined') {
            return;
        }

        filterButtons.forEach(function(button) {
            button.addEventListener('click', function(e) {
                const category = this.getAttribute('data-category');
                const url = this.getAttribute('href');

                if (this.tagName === 'BUTTON' || url) {
                    e.preventDefault();
                }

                filterButtons.forEach(function(btn) {
                    btn.classList.remove('active');
                    btn.setAttribute('aria-pressed', 'false');
                });
                this.classList.add('active');
                this.setAttribute('aria-pressed', 'true');

                if (loadingIndicator) {
                    loadingIndicator.style.display = 'block';
                }
                projectsGrid.style.opacity = '0.5';
                projectsGrid.style.pointerEvents = 'none';

                const formData = new FormData();
                formData.append('action', 'filter_projects_gallery');
                formData.append('category', category);
                formData.append('nonce', architectTheme.nonce);

                fetch(architectTheme.ajaxurl, {
                    method: 'POST',
                    credentials: 'same-origin',
                    body: formData
                })
                .then(function(response) { return response.json(); })
                .then(function(data) {
                    if (data.success) {
                        projectsGrid.style.opacity = '0';
                        setTimeout(function() {
                            projectsGrid.innerHTML = data.data.html;
                            projectsGrid.style.opacity = '1';
                            projectsGrid.style.pointerEvents = 'auto';
                        }, 180);
                    }
                })
                .catch(function() {
                    projectsGrid.style.opacity = '1';
                    projectsGrid.style.pointerEvents = 'auto';
                })
                .finally(function() {
                    if (loadingIndicator) {
                        loadingIndicator.style.display = 'none';
                    }
                });

                if (url && history.pushState) {
                    history.pushState(null, null, url);
                }
            });
        });
    }

    function initLightbox() {
        if ($('.lightbox').length === 0) {
            $('body').append(
                '<div class="lightbox" role="dialog" aria-modal="true" aria-label="Image">' +
                    '<button class="lightbox-close" aria-label="Close"><i class="fas fa-times"></i></button>' +
                    '<button class="lightbox-nav lightbox-prev" aria-label="Previous"><i class="fas fa-chevron-left"></i></button>' +
                    '<button class="lightbox-nav lightbox-next" aria-label="Next"><i class="fas fa-chevron-right"></i></button>' +
                    '<div class="lightbox-content"><img src="" alt="" class="lightbox-image"></div>' +
                '</div>'
            );
        }

        const lightbox = $('.lightbox');
        const lightboxImage = $('.lightbox-image');
        let currentIndex = 0;
        let galleryImages = [];

        function collectImages() {
            galleryImages = [];
            $('.project-content img, .article-body img, .gallery-item img').each(function() {
                const src = $(this).attr('src');
                if (src) {
                    galleryImages.push({ src: src, alt: $(this).attr('alt') || '' });
                }
            });
        }

        function openLightbox(index) {
            if (!galleryImages.length) {
                return;
            }
            currentIndex = index;
            lightboxImage.attr('src', galleryImages[currentIndex].src);
            lightboxImage.attr('alt', galleryImages[currentIndex].alt);
            lightbox.addClass('active');
            $('body').css('overflow', 'hidden');
        }

        function closeLightbox() {
            lightbox.removeClass('active');
            $('body').css('overflow', '');
        }

        $('.lightbox-close').on('click', closeLightbox);
        $('.lightbox-prev').on('click', function() {
            currentIndex = (currentIndex - 1 + galleryImages.length) % galleryImages.length;
            openLightbox(currentIndex);
        });
        $('.lightbox-next').on('click', function() {
            currentIndex = (currentIndex + 1) % galleryImages.length;
            openLightbox(currentIndex);
        });
        lightbox.on('click', function(e) {
            if ($(e.target).hasClass('lightbox')) {
                closeLightbox();
            }
        });
        $(document).on('keydown', function(e) {
            if (!lightbox.hasClass('active')) {
                return;
            }
            if (e.key === 'Escape') {
                closeLightbox();
            }
            if (e.key === 'ArrowLeft') {
                $('.lightbox-prev').trigger('click');
            }
            if (e.key === 'ArrowRight') {
                $('.lightbox-next').trigger('click');
            }
        });
        $(document).on('click', '.project-content img, .article-body img, .gallery-item img', function(e) {
            e.preventDefault();
            collectImages();
            const index = galleryImages.findIndex(function(image) {
                return image.src === $(e.currentTarget).attr('src');
            });
            if (index !== -1) {
                openLightbox(index);
            }
        });
    }

    function setCurrentMenuItem() {
        const currentUrl = window.location.href;
        $('.main-navigation a').each(function() {
            if (this.href === currentUrl) {
                $(this).addClass('current');
            }
        });
    }

    $(document).ready(function() {
        initMobileMenu();
        initStickyHeader();
        initProjectFiltering();
        initLightbox();
        setCurrentMenuItem();
    });

})(jQuery);
