/**
 * Home Gallery Filtering
 * Vanilla JavaScript - No jQuery
 * 
 * @package Architect_Theme
 */

(function() {
    'use strict';

    // Wait for DOM to be ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initGalleryFilter);
    } else {
        initGalleryFilter();
    }

    function initGalleryFilter() {
        const tabs = document.querySelectorAll('.gallery-tab');
        const galleryItems = document.querySelectorAll('.gallery-item');
        const grid = document.getElementById('home-gallery-grid');

        if (tabs.length === 0 || galleryItems.length === 0) {
            return;
        }

        // Add click handlers to tabs
        tabs.forEach(tab => {
            tab.addEventListener('click', function() {
                const selectedCategory = this.getAttribute('data-category');

                // Update active tab
                tabs.forEach(t => {
                    t.classList.remove('active');
                    t.setAttribute('aria-selected', 'false');
                });
                this.classList.add('active');
                this.setAttribute('aria-selected', 'true');

                // Filter items
                filterGalleryItems(selectedCategory, galleryItems, grid);
            });

            // Keyboard support
            tab.addEventListener('keydown', function(e) {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    this.click();
                }
            });
        });

        // Initialize lightbox
        initLightbox();
    }

    function filterGalleryItems(category, items, grid) {
        let visibleCount = 0;

        items.forEach((item, index) => {
            const itemCategories = item.getAttribute('data-categories');
            const shouldShow = category === 'all' || itemCategories.includes(category);

            if (shouldShow) {
                // Fade in with stagger
                item.style.opacity = '0';
                item.style.transform = 'translateY(20px)';
                item.style.display = '';

                setTimeout(() => {
                    item.style.transition = 'opacity 0.4s ease, transform 0.4s ease';
                    item.style.opacity = '1';
                    item.style.transform = 'translateY(0)';
                }, index * 30);

                visibleCount++;
            } else {
                // Fade out
                item.style.transition = 'opacity 0.3s ease';
                item.style.opacity = '0';
                
                setTimeout(() => {
                    item.style.display = 'none';
                }, 300);
            }
        });

        // Show no results message if needed
        showNoResultsMessage(visibleCount, grid);
    }

    function showNoResultsMessage(count, grid) {
        const existingMessage = document.querySelector('.gallery-no-results');
        
        if (count === 0) {
            if (!existingMessage) {
                const message = document.createElement('div');
                message.className = 'col-12 gallery-no-results';
                message.innerHTML = '<p class="text-center text-muted">No images found in this category.</p>';
                grid.appendChild(message);
            }
        } else {
            if (existingMessage) {
                existingMessage.remove();
            }
        }
    }

    function initLightbox() {
        const galleryLinks = document.querySelectorAll('.gallery-item-link');
        
        if (galleryLinks.length === 0) {
            return;
        }

        // Create lightbox if it doesn't exist
        let lightbox = document.querySelector('.home-gallery-lightbox');
        
        if (!lightbox) {
            lightbox = document.createElement('div');
            lightbox.className = 'home-gallery-lightbox';
            lightbox.innerHTML = `
                <button class="lightbox-close" aria-label="Close lightbox">
                    <i class="fas fa-times"></i>
                </button>
                <button class="lightbox-prev" aria-label="Previous image">
                    <i class="fas fa-chevron-left"></i>
                </button>
                <button class="lightbox-next" aria-label="Next image">
                    <i class="fas fa-chevron-right"></i>
                </button>
                <div class="lightbox-content">
                    <img src="" alt="" class="lightbox-image">
                    <div class="lightbox-title"></div>
                </div>
            `;
            document.body.appendChild(lightbox);
        }

        const lightboxImage = lightbox.querySelector('.lightbox-image');
        const lightboxTitle = lightbox.querySelector('.lightbox-title');
        const closeBtn = lightbox.querySelector('.lightbox-close');
        const prevBtn = lightbox.querySelector('.lightbox-prev');
        const nextBtn = lightbox.querySelector('.lightbox-next');

        let currentIndex = 0;
        let images = [];

        // Collect all visible images
        function updateImagesList() {
            images = Array.from(galleryLinks).filter(link => {
                return link.closest('.gallery-item').style.display !== 'none';
            });
        }

        // Open lightbox
        galleryLinks.forEach((link, index) => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                updateImagesList();
                currentIndex = images.indexOf(this);
                showImage(currentIndex);
            });
        });

        function showImage(index) {
            if (images.length === 0) return;

            const link = images[index];
            const src = link.getAttribute('href');
            const title = link.getAttribute('data-title') || '';

            lightboxImage.src = src;
            lightboxImage.alt = title;
            lightboxTitle.textContent = title;

            lightbox.classList.add('active');
            document.body.style.overflow = 'hidden';

            // Show/hide navigation buttons
            prevBtn.style.display = images.length > 1 ? 'flex' : 'none';
            nextBtn.style.display = images.length > 1 ? 'flex' : 'none';
        }

        // Close lightbox
        function closeLightbox() {
            lightbox.classList.remove('active');
            document.body.style.overflow = '';
        }

        closeBtn.addEventListener('click', closeLightbox);

        // Navigate
        prevBtn.addEventListener('click', () => {
            currentIndex = (currentIndex - 1 + images.length) % images.length;
            showImage(currentIndex);
        });

        nextBtn.addEventListener('click', () => {
            currentIndex = (currentIndex + 1) % images.length;
            showImage(currentIndex);
        });

        // Close on background click
        lightbox.addEventListener('click', function(e) {
            if (e.target === lightbox) {
                closeLightbox();
            }
        });

        // Keyboard navigation
        document.addEventListener('keydown', function(e) {
            if (!lightbox.classList.contains('active')) return;

            switch(e.key) {
                case 'Escape':
                    closeLightbox();
                    break;
                case 'ArrowLeft':
                    if (images.length > 1) {
                        prevBtn.click();
                    }
                    break;
                case 'ArrowRight':
                    if (images.length > 1) {
                        nextBtn.click();
                    }
                    break;
            }
        });
    }

})();
