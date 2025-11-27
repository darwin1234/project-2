<?php

get_header('services');  // This loads header-services.php

?>  

<div class="container service-single-page py-5"> 
    <div class="row">
        <div class="col-12">
            <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
                
                <!-- Breadcrumb -->
                <nav aria-label="breadcrumb" class="mb-4">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo home_url(); ?>">Home</a></li>
                        <li class="breadcrumb-item"><a href="<?php echo home_url('/services'); ?>">Services</a></li>
                        <li class="breadcrumb-item active" aria-current="page"><?php the_title(); ?></li>
                    </ol>
                </nav>

                <article id="service-<?php the_ID(); ?>" class="service-single">
                    
                    <!-- Header Section -->
                    <div class="service-header text-center mb-5">
                        <?php if (get_field('position')): ?>
                            <h2 class="service-subtitle h4 text-muted mb-4"><?php echo get_field('position'); ?></h2>
                        <?php endif; ?>
                    </div>

                    <div class="row">
                    

                        <!-- Content -->
                        <div class="col-lg-12">
                            <div class="service-content">
                                <div class="service-description mb-4">
                                    <?php the_content(); ?>
                                </div>

                                <!-- Additional Custom Fields -->
                                

                                <!-- Call to Action -->
                                <div class="service-cta">
                                    <div class="d-grid gap-2 d-md-flex justify-content-md-start">
                                        <a href="#contact" class="btn btn-primary btn-lg px-4 me-md-2" style="display:none;">
                                            <i class="fas fa-calendar-check me-2"></i>Book This Service
                                        </a>
                                        <a href="<?php echo home_url('/services'); ?>" class="btn btn-outline-secondary btn-lg px-4">
                                            <i class="fas fa-arrow-left me-2"></i>Back to Services
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Related Services -->
                    <?php 
                    $related_services = new WP_Query(array(
                        'post_type' => 'services',
                        'posts_per_page' => 3,
                        'post__not_in' => array(get_the_ID()),
                        'orderby' => 'rand'
                    )); 

                    if ($related_services->have_posts()): ?>
                    <div class="related-services mt-5 pt-5 border-top">
                        <h3 class="text-center mb-4">Related Services</h3>
                        <div class="row">
                            <?php while ($related_services->have_posts()): $related_services->the_post(); ?>
                            <div class="col-lg-4 col-md-6 mb-4">
                                <div class="card service-card h-100 shadow-sm border-0">
                                    <?php if (has_post_thumbnail()): ?>
                                        <div class="card-img-container">
                                            <?php the_post_thumbnail('medium', array(
                                                'class' => 'card-img-top',
                                                'alt' => esc_attr(get_the_title())
                                            )); ?>
                                        </div>
                                    <?php endif; ?> 
                                    
                                    <div class="card-body d-flex flex-column">
                                        <?php if (get_field('position')): ?>
                                            <h6 class="card-subtitle mb-2 text-muted"><?php echo get_field('position'); ?></h6>
                                        <?php endif; ?>
                                        
                                        <div class="mt-auto pt-3">
                                            <h3 style="font-size:17px;"><a href="<?php the_permalink(); ?>" style="color:#ED6512; display:block; text-decoration:none;"><?php echo get_the_title();?></a></h3>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php endwhile; wp_reset_postdata(); ?>
                        </div>
                    </div>
                    <?php endif; ?>

                </article>

            <?php endwhile; else: ?>
                <div class="alert alert-warning text-center">
                    <h2>Service Not Found</h2>
                    <p>Sorry, the service you're looking for doesn't exist.</p>
                    <a href="<?php echo home_url('/services'); ?>" class="btn btn-primary">View All Services</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php get_footer(); ?>