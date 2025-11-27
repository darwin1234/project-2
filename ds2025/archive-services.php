<?php
/**
 * Template Name: Services Archive
 * The template for displaying services archive page
 */

get_header();
?>

<main id="primary" class="site-main">

    <!-- Services Grid Section -->
    <section class="services-archive py-5">
        <div class="container">
            <!-- Services Grid -->
            <div class="row g-4" id="services-grid">
                <?php if (have_posts()): ?>
                    <?php while (have_posts()): the_post(); ?>
                        <div class="col-lg-4 col-md-6" 
                             data-category="<?php
                                $post_categories = get_the_terms(get_the_ID(), 'service_category');
                                if ($post_categories && !is_wp_error($post_categories)) {
                                    foreach ($post_categories as $category) {
                                        echo esc_attr($category->slug) . ' ';
                                    }
                                }
                             ?>">
                            <div class="card service-card h-100 shadow-sm border-0">
                                <!-- Featured Image -->
                                <div class="service-card-image position-relative">
                                    <?php if (has_post_thumbnail()): ?>
                                        <img src="<?php the_post_thumbnail_url('large'); ?>" 
                                             alt="<?php the_title_attribute(); ?>" 
                                             class="card-img-top">
                                    <?php else: ?>
                                        <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                                            <i class="fas fa-cogs fa-3x text-muted"></i>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <!-- Category Badge -->
                                    <?php
                                    $categories = get_the_terms(get_the_ID(), 'service_category');
                                    if ($categories && !is_wp_error($categories)):
                                        $first_category = $categories[0];
                                    ?>
                                        <span class="badge bg-primary position-absolute top-0 end-0 m-3">
                                            <?php echo esc_html($first_category->name); ?>
                                        </span>
                                    <?php endif; ?>
                                </div>

                                <!-- Card Body -->
                                <div class="card-body d-flex flex-column">
                                    <h3 class="card-title h5"><?php the_title(); ?></h3>
                                    
                                    <div class="card-text mb-3">
                                        <?php
                                        $excerpt = get_the_excerpt();
                                        if ($excerpt) {
                                            echo '<p class="text-muted">' . wp_trim_words($excerpt, 20) . '</p>';
                                        }
                                        ?>
                                    </div>

                                    <!-- Service Features -->
                                    <?php
                                    $service_features = get_field('service_features');
                                    if ($service_features):
                                    ?>
                                        <ul class="list-unstyled mb-3">
                                            <?php foreach (array_slice($service_features, 0, 3) as $feature): ?>
                                                <li class="mb-1">
                                                    <i class="fas fa-check text-success me-2"></i>
                                                    <?php echo esc_html($feature); ?>
                                                </li>
                                            <?php endforeach; ?>
                                        </ul>
                                    <?php endif; ?>

                                    <!-- Price if available -->
                                    <?php
                                    $starting_price = get_field('starting_price');
                                    if ($starting_price):
                                    ?>
                                        <div class="price-section mb-3">
                                            <span class="text-muted">Starting from</span>
                                            <div class="h5 text-primary mb-0"><?php echo esc_html($starting_price); ?></div>
                                        </div>
                                    <?php endif; ?>

                                    <!-- Action Buttons -->
                                    <div class="mt-auto pt-3">
                                        <a href="<?php the_permalink(); ?>" class="btn btn-primary w-100 mb-2">
                                            Learn More
                                        </a>
                                        <button class="btn btn-outline-primary w-100" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#inquiryModal"
                                                data-service="<?php the_title_attribute(); ?>" style="display:none!important;">
                                            Get Quote
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="col-12 text-center py-5">
                        <i class="fas fa-search fa-3x text-muted mb-3"></i>
                        <h3 class="text-muted">No Services Found</h3>
                        <p class="text-muted">We're currently updating our service offerings. Please check back later.</p>
                        <a href="<?php echo esc_url(home_url('/')); ?>" class="btn btn-primary">Return Home</a>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Pagination -->
            <?php if (have_posts()): ?>
                <div class="row mt-5">
                    <div class="col-12">
                        <nav aria-label="Services pagination">
                            <?php
                            the_posts_pagination([
                                'mid_size' => 2,
                                'prev_text' => '<i class="fas fa-chevron-left"></i> Previous',
                                'next_text' => 'Next <i class="fas fa-chevron-right"></i>',
                                'class' => 'pagination justify-content-center',
                                'before_page_number' => '<span class="page-link">',
                                'after_page_number' => '</span>',
                            ]);
                            ?>
                        </nav>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section bg-dark text-white py-5" style="display:none!important;">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <h2 class="h3 mb-3">Can't Find What You're Looking For?</h2>
                    <p class="mb-0">We offer custom solutions tailored to your specific needs. Contact us for a personalized consultation.</p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <a href="<?php echo esc_url(home_url('/contact')); ?>" class="btn btn-light btn-lg">
                        Contact Us Today
                    </a>
                </div>
            </div>
        </div>
    </section>
</main>

<!-- Inquiry Modal -->
<div class="modal fade" id="inquiryModal" tabindex="-1" aria-labelledby="inquiryModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="inquiryModalLabel">Get a Quote</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="serviceInquiryForm">
                    <div class="mb-3">
                        <label for="serviceName" class="form-label">Service</label>
                        <input type="text" class="form-control" id="serviceName" readonly>
                    </div>
                    <div class="mb-3">
                        <label for="userName" class="form-label">Your Name</label>
                        <input type="text" class="form-control" id="userName" required>
                    </div>
                    <div class="mb-3">
                        <label for="userEmail" class="form-label">Email Address</label>
                        <input type="email" class="form-control" id="userEmail" required>
                    </div>
                    <div class="mb-3">
                        <label for="userPhone" class="form-label">Phone Number</label>
                        <input type="tel" class="form-control" id="userPhone">
                    </div>
                    <div class="mb-3">
                        <label for="message" class="form-label">Message</label>
                        <textarea class="form-control" id="message" rows="4" placeholder="Tell us about your project..."></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Submit Inquiry</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- JavaScript for Filtering and Modal -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Filter functionality
    const filterButtons = document.querySelectorAll('[data-filter]');
    const serviceItems = document.querySelectorAll('#services-grid .col-lg-4');
    
    filterButtons.forEach(button => {
        button.addEventListener('click', function() {
            const filterValue = this.getAttribute('data-filter');
            
            // Update active button
            filterButtons.forEach(btn => btn.classList.remove('active'));
            this.classList.add('active');
            
            // Filter items
            serviceItems.forEach(item => {
                if (filterValue === 'all' || item.getAttribute('data-category').includes(filterValue)) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            });
        });
    });
    
    // Modal functionality
    const inquiryModal = document.getElementById('inquiryModal');
    if (inquiryModal) {
        inquiryModal.addEventListener('show.bs.modal', function(event) {
            const button = event.relatedTarget;
            const serviceName = button.getAttribute('data-service');
            const serviceInput = document.getElementById('serviceName');
            if (serviceInput) {
                serviceInput.value = serviceName;
            }
        });
    }
    
    // Form submission
    const inquiryForm = document.getElementById('serviceInquiryForm');
    if (inquiryForm) {
        inquiryForm.addEventListener('submit', function(e) {
            e.preventDefault();
            // Add your form submission logic here
            alert('Thank you for your inquiry! We will contact you soon.');
            const modal = bootstrap.Modal.getInstance(inquiryModal);
            modal.hide();
            inquiryForm.reset();
        });
    }
});
</script>

<style>
.page-hero .min-vh-50 {
    min-height: 50vh;
}

.service-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.service-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 .5rem 1rem rgba(0, 0, 0, .15) !important;
}

.service-card-image {
    overflow: hidden;
}

.service-card-image img {
    transition: transform 0.3s ease;
    height: 200px;
    object-fit: cover;
}

.service-card:hover .service-card-image img {
    transform: scale(1.05);
}

.badge {
    font-size: 0.75em;
}

.cta-section {
    background: linear-gradient(135deg, #2c3e50 0%, #3498db 100%);
}

.pagination .page-link {
    color: #0d6efd;
}

.pagination .page-item.active .page-link {
    background-color: #0d6efd;
    border-color: #0d6efd;
}

@media (max-width: 768px) {
    .page-hero .display-4 {
        font-size: 2rem;
    }
    
    .filter-buttons {
        flex-direction: column;
        align-items: center;
    }
    
    .filter-buttons .btn {
        width: 200px;
        margin-bottom: 0.5rem;
    }
}
</style>

<?php get_footer(); ?>