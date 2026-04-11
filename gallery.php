<?php
/**
 * gallery.php — Gallery Page
 * Psalm 873 Charities Inc.
 *
 * @author  Senior Frontend Developer
 * @version 1.0
 */

$pageTitle       = 'Gallery';
$pageDescription = 'Explore moments of impact, community, and hope through our visual stories. See the faces, places, and progress behind Psalm 873 Charities Inc.';
$root            = '';

include 'includes/header.php';
?>

        <!-- ████████████████████████████████████████████████████████
             PAGE HEADER
        █████████████████████████████████████████████████████████████ -->
        <section class="page-header" aria-label="Page header">
            <div class="page-header__bg" style="background-image: url(assets/images/backgrounds/page-header-bg-1.jpg);"></div>
            <div class="container">
                <h1 class="page-header__title">Gallery</h1>
                <ul class="cleenhearts-breadcrumb list-unstyled">
                    <li><a href="<?= $root ?>index.php">Home</a></li>
                    <li>Gallery</li>
                </ul>
            </div>
        </section>


        <!-- ████████████████████████████████████████████████████████
             GALLERY INTRO — Modern, minimal, purposeful
        █████████████████████████████████████████████████████████████ -->
        <section class="about-four section-space" aria-label="Gallery introduction">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-8 text-center wow fadeInUp" data-wow-duration="1500ms">
                        <div class="sec-title sec-title--two sec-title--center">
                            <h6 class="sec-title__tagline sec-title--center">Visual Stories</h6>
                            <h3 class="sec-title__title">
                                Moments that matter,<br>
                                captured in time.
                            </h3>
                        </div>
                        <p class="about-four__text" style="max-width: 650px; margin: 0 auto;">
                            Every photo tells a story. Browse our gallery to see the people, programmes, and progress that define our mission. Filter by category or simply explore.
                        </p>
                    </div>
                </div>
            </div>
        </section>


        <!-- ████████████████████████████████████████████████████████
             MODERN GALLERY FILTER + GRID
        █████████████████████████████████████████████████████████████ -->
        <section class="gallery-one section-space-top" aria-label="Photo gallery">
            <div class="container">
                
                <!-- Filter Buttons — Modern pill style with smooth transitions -->
                <div class="gallery-one__filter" style="margin-bottom: 50px;">
                    <ul class="gallery-one__filter__list list-unstyled" id="gallery-filter">
                        <li class="active" data-filter="*"><span>All</span></li>
                        <li data-filter=".impact"><span>Impact Stories</span></li>
                        <li data-filter=".events"><span>Events</span></li>
                        <li data-filter=".community"><span>Community</span></li>
                        <li data-filter=".volunteers"><span>Volunteers</span></li>
                        <li data-filter=".programmes"><span>Programmes</span></li>
                    </ul>
                </div>

                <!-- Gallery Grid — Modern masonry-style with hover effects -->
                <div class="row gutter-y-30" id="gallery-grid">
                    
                    <!-- Item 1: Impact -->
                    <div class="col-lg-4 col-md-6 wow fadeInUp gallery-item impact" data-wow-duration="1500ms" data-wow-delay="0ms">
                        <div class="gallery-one__card">
                            <img src="assets/images/main-slider/main-slider-4-1.png" alt="Community empowerment workshop">
                            <div class="gallery-one__card__hover">
                                <a href="assets/images/gallery/gallery-1-1.jpg" class="img-popup">
                                    <span class="gallery-one__card__icon"></span>
                                    <span class="sr-only">View larger</span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Item 2: Events -->
                    <div class="col-lg-4 col-md-6 wow fadeInUp gallery-item events" data-wow-duration="1500ms" data-wow-delay="100ms">
                        <div class="gallery-one__card">
                            <img src="assets/images/main-slider/main-slider-4-2.png" alt="Annual charity gala">
                            <div class="gallery-one__card__hover">
                                <a href="assets/images/gallery/gallery-1-2.jpg" class="img-popup">
                                    <span class="gallery-one__card__icon"></span>
                                    <span class="sr-only">View larger</span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Item 3: Community -->
                    <div class="col-lg-4 col-md-6 wow fadeInUp gallery-item community" data-wow-duration="1500ms" data-wow-delay="200ms">
                        <div class="gallery-one__card">
                            <img src="assets/images/main-slider/main-slider-4-3.png" alt="Local community gathering">
                            <div class="gallery-one__card__hover">
                                <a href="assets/images/gallery/gallery-1-3.jpg" class="img-popup">
                                    <span class="gallery-one__card__icon"></span>
                                    <span class="sr-only">View larger</span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Item 4: Volunteers -->
                    <div class="col-lg-4 col-md-6 wow fadeInUp gallery-item volunteers" data-wow-duration="1500ms" data-wow-delay="0ms">
                        <div class="gallery-one__card">
                            <img src="assets/images/about/about-4-1.png" alt="Volunteer team in action">
                            <div class="gallery-one__card__hover">
                                <a href="assets/images/gallery/gallery-1-4.jpg" class="img-popup">
                                    <span class="gallery-one__card__icon"></span>
                                    <span class="sr-only">View larger</span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Item 5: Programmes 
                    <div class="col-lg-4 col-md-6 wow fadeInUp gallery-item programmes" data-wow-duration="1500ms" data-wow-delay="100ms">
                        <div class="gallery-one__card">
                            <img src="assets/images/about/about-4-2.png" alt="Leadership training session">
                            <div class="gallery-one__card__hover">
                                <a href="assets/images/gallery/gallery-1-5.jpg" class="img-popup">
                                    <span class="gallery-one__card__icon"></span>
                                    <span class="sr-only">View larger</span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Item 6: Impact 
                    <div class="col-lg-4 col-md-6 wow fadeInUp gallery-item impact" data-wow-duration="1500ms" data-wow-delay="200ms">
                        <div class="gallery-one__card">
                            <img src="assets/images/gallery/gallery-1-6.jpg" alt="Youth mentorship programme">
                            <div class="gallery-one__card__hover">
                                <a href="assets/images/gallery/gallery-1-6.jpg" class="img-popup">
                                    <span class="gallery-one__card__icon"></span>
                                    <span class="sr-only">View larger</span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Item 7: Events 
                    <div class="col-lg-4 col-md-6 wow fadeInUp gallery-item events" data-wow-duration="1500ms" data-wow-delay="0ms">
                        <div class="gallery-one__card">
                            <img src="assets/images/gallery/gallery-1-7.jpg" alt="Fundraising concert">
                            <div class="gallery-one__card__hover">
                                <a href="assets/images/gallery/gallery-1-7.jpg" class="img-popup">
                                    <span class="gallery-one__card__icon"></span>
                                    <span class="sr-only">View larger</span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Item 8: Community 
                    <div class="col-lg-4 col-md-6 wow fadeInUp gallery-item community" data-wow-duration="1500ms" data-wow-delay="100ms">
                        <div class="gallery-one__card">
                            <img src="assets/images/gallery/gallery-1-8.jpg" alt="Neighborhood outreach">
                            <div class="gallery-one__card__hover">
                                <a href="assets/images/gallery/gallery-1-8.jpg" class="img-popup">
                                    <span class="gallery-one__card__icon"></span>
                                    <span class="sr-only">View larger</span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Item 9: Volunteers 
                    <div class="col-lg-4 col-md-6 wow fadeInUp gallery-item volunteers" data-wow-duration="1500ms" data-wow-delay="200ms">
                        <div class="gallery-one__card">
                            <img src="assets/images/gallery/gallery-1-9.jpg" alt="Volunteer appreciation day">
                            <div class="gallery-one__card__hover">
                                <a href="assets/images/gallery/gallery-1-9.jpg" class="img-popup">
                                    <span class="gallery-one__card__icon"></span>
                                    <span class="sr-only">View larger</span>
                                </a>
                            </div>
                        </div>
                    </div>

                </div> -->

                <!-- Load More Button — Modern animated style -->
                <div style="text-align: center; margin-top: 60px;">
                    <button class="cleenhearts-btn-two" id="load-more-btn" style="padding: 15px 40px; font-size: 15px;">
                        Load More
                    </button>
                </div>

            </div>
        </section>


        <!-- ████████████████████████████████████████████████████████
             MODAL LIGHTBOX — Hidden by default, activated on click
        █████████████████████████████████████████████████████████████ -->
        <div class="modal fade" id="galleryModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content bg-transparent border-0">
                    <div class="modal-body p-0 position-relative">
                        <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3 z-3" 
                                data-bs-dismiss="modal" aria-label="Close"></button>
                        <img src="" alt="Gallery image" class="img-fluid rounded-3 w-100" id="modalImage">
                        <div class="position-absolute bottom-0 start-0 w-100 p-3 bg-dark bg-opacity-75 rounded-bottom-3">
                            <p class="text-white mb-0 small" id="modalCaption"></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <!-- ████████████████████████████████████████████████████████
             CTA SECTION — Clean, inviting, action-oriented
        █████████████████████████████████████████████████████████████ -->
        <section class="join-one" aria-label="Get involved">
            <div class="container">
                <div class="join-one__inner" style="background-image: url(assets/images/backgrounds/join-bg-1.jpg);">
                    <div class="row align-items-center gutter-y-30">
                        <div class="col-lg-7">
                            <h2 class="join-one__title" style="color: white;">
                                Want to be part of<br>
                                the next story?
                            </h2>
                        </div>
                        <div class="col-lg-5">
                            <div class="join-one__box">
                                <a href="<?= $root ?>volunteer.php" class="cleenhearts-btn-two">Join Our Team</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>


        <!-- ████████████████████████████████████████████████████████
             JAVASCRIPT — Filtering, lightbox, load more
        █████████████████████████████████████████████████████████████ -->
        <script>
        document.addEventListener('DOMContentLoaded', function() {
            
            // ─── Gallery Filtering ─────────────────────────────────
            const filterButtons = document.querySelectorAll('#gallery-filter li');
            const galleryItems = document.querySelectorAll('.gallery-item');
            
            filterButtons.forEach(button => {
                button.addEventListener('click', function() {
                    // Update active state
                    filterButtons.forEach(btn => btn.classList.remove('active'));
                    this.classList.add('active');
                    
                    const filterValue = this.getAttribute('data-filter');
                    
                    // Filter items with smooth animation
                    galleryItems.forEach(item => {
                        if (filterValue === '*' || item.classList.contains(filterValue.replace('.', ''))) {
                            item.style.display = 'block';
                            setTimeout(() => {
                                item.style.opacity = '1';
                                item.style.transform = 'scale(1)';
                            }, 100);
                        } else {
                            item.style.opacity = '0';
                            item.style.transform = 'scale(0.8)';
                            setTimeout(() => {
                                item.style.display = 'none';
                            }, 300);
                        }
                    });
                });
            });

            // ─── Masonry Layout ───────────────────────────────────
            const grid = document.getElementById('gallery-grid');
const msnry = new Masonry(grid, {
    itemSelector: '.gallery-item',
    percentPosition: true,
    transitionDuration: '0.3s'
});

            
            // ─── Lightbox Modal ────────────────────────────────────
            const modal = document.getElementById('galleryModal');
            const modalImage = document.getElementById('modalImage');
            const modalCaption = document.getElementById('modalCaption');
            
            document.querySelectorAll('.img-popup').forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    const imgSrc = this.getAttribute('href');
                    const altText = this.closest('.gallery-one__card').querySelector('img').alt;
                    
                    modalImage.src = imgSrc;
                    modalCaption.textContent = altText;
                    
                    const galleryModal = new bootstrap.Modal(modal);
                    galleryModal.show();
                });
            });
            
            // ─── Load More Functionality (Demo) ───────────────────
            const loadMoreBtn = document.getElementById('load-more-btn');
            let itemsLoaded = 9;
            const totalItems = 18; // Demo limit
            
            if (loadMoreBtn) {
                loadMoreBtn.addEventListener('click', function() {
                    // In production, this would fetch via AJAX
                    // For demo, we'll clone existing items
                    const grid = document.getElementById('gallery-grid');
                    const items = grid.querySelectorAll('.gallery-item');
                    
                    for (let i = 0; i < 3 && itemsLoaded < totalItems; i++) {
                        const clone = items[i % items.length].cloneNode(true);
                        clone.style.opacity = '0';
                        clone.style.transform = 'scale(0.8)';
                        grid.appendChild(clone);
                        
                        // Trigger reflow and animate in
                        setTimeout(() => {
                            clone.style.opacity = '1';
                            clone.style.transform = 'scale(1)';
                        }, 50);
                        
                        itemsLoaded++;
                    }
                    
                    // Hide button when all loaded
                    if (itemsLoaded >= totalItems) {
                        this.textContent = 'All Loaded';
                        this.disabled = true;
                        this.style.opacity = '0.6';
                    }
                });
            }
            
            // ─── Smooth Scroll for Anchor Links ───────────────────
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function(e) {
                    e.preventDefault();
                    const target = document.querySelector(this.getAttribute('href'));
                    if (target) {
                        target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    }
                });
            });
            
        });
        </script>

<?php include 'includes/footer.php'; ?>