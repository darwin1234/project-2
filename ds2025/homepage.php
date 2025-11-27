<?php 
/*
Template Name: Home Page
*/
get_header();
global $post;
$post_id = $post->ID;
?>
   

    <!-- About Section -->
    <section class="section-padding stats-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 text-center">
                    <h2 class="mb-4"><?php echo get_field('heading_1'); ?></h2>
                    <p class="lead"><?php echo get_field('section1'); ?></p>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="section-padding">
        <div class="container">
            <div class="row">
                <div class="col-md-4 stat-item">
                    <div class="stat-number">12</div>
                    <h4>Years of Experience</h4>
                </div>
                <div class="col-md-4 stat-item">
                    <div class="stat-number">15k</div>
                    <h4>Satisfied Customers</h4>
                </div>
                <div class="col-md-4 stat-item">
                    <div class="stat-number">5</div>
                    <h4>Service Areas Covered</h4>
                </div>
            </div>
        </div>
    </section>

    <!-- Residential Services -->
  <section class="section-padding service-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-5 mb-4 mb-lg-0">
                <div class="service-image">
                    <?php 
                    // Get the image ID with fallback
                    $image_id = get_field('image_1', $post_id);
                    
                    if (!$image_id) {
                        $image_id = get_post_thumbnail_id($post_id);
                    }

                    // Output the image or placeholder
                    if ($image_id) { 
                        echo wp_get_attachment_image($image_id, 'full', false, array('class' => 'img-fluid'));
                    } else {
                        echo '<div class="image-placeholder bg-light d-flex align-items-center justify-content-center" style="height: 300px;">';
                        echo '<p class="text-muted mb-0">No image available</p>';
                        echo '</div>';
                    }
                    ?>
                </div>
            </div>
            <div class="col-lg-6 offset-lg-1">
                <?php
                // Safely output the heading
                $heading = get_field('heading_2');
                if ($heading) {
                    echo '<h2 class="mb-4">' . esc_html($heading) . '</h2>';
                }
                
                // Safely output the section content
                $section_content = get_field('section2');
                if ($section_content) {
                    echo wp_kses_post($section_content);
                }
                
                // Safely output the button link
                $button_link = get_field('url_1');
                if ($button_link && isset($button_link['url']) && $button_link['url']) {
                    $link_url = esc_url($button_link['url']);
                  //  $link_title = isset($button_link['title']) ? esc_html($button_link['title']) : 'View Residential Options';
                    $link_target = isset($button_link['target']) ? ' target="' . esc_attr($button_link['target']) . '"' : '';
                    
                    echo '<a href="' . $link_url . '" class="btn btn-primary mt-3"' . $link_target . '>View Residential Options</a>';
                }
                ?>
            </div>
        </div>
    </div>
</section>

    <!-- Commercial Services -->
  <section class="section-padding">
    <div class="container">
        <div class="row align-items-center flex-row-reverse">
            <div class="col-lg-6 mb-4 mb-lg-0"> 
                <div class="service-image">
                    <?php 
                        $image_id = get_field('image_3', $post_id);

                        if (!$image_id) { 
                            $image_id = get_post_thumbnail_id($post_id);
                        }

                        if ($image_id) { 
                            // Get the actual image URL from the attachment ID
                           // $image_url = wp_get_attachment_image_url($image_id, 'full');
                            echo '<img src="'. esc_url($image_id) .'" alt="Residential Garage Doors" class="img-fluid">';
                        } else {
                            echo "<p>No image attachment available.</p>";
                        }
                        ?>
                </div>
            </div>
            <div class="col-lg-6">
                <?php
                // Safely output the heading
                $heading = get_field('heading_3');
                if ($heading) {
                    echo '<h2 class="mb-4">' . esc_html($heading) . '</h2>';
                } else {
                    echo '<h2 class="mb-4">Commercial Garage Doors</h2>';
                }
                
                // Safely output the section content
                $section_content = get_field('section3');
                if ($section_content) {
                    echo wp_kses_post($section_content);
                }
                $button_link = get_field('url_2');
               
                if ($button_link && isset($button_link['url']) && $button_link['url']) {
                    $link_url = esc_url($button_link['url']);
                  //  $link_title = isset($button_link['title']) ? esc_html($button_link['title']) : 'View Residential Options';
                    $link_target = isset($button_link['target']) ? ' target="' . esc_attr($button_link['target']) . '"' : '';
                    
                    echo '<a href="' . $link_url . '" class="btn btn-primary mt-3"' . $link_target . '>Explore Commercial Products</a>';
                }
                
       
                ?> 
            </div>
        </div>
    </div>
</section>

    <!-- Repair Services -->
    <section class="section-padding service-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-5 mb-4 mb-lg-0">
                    <div class="service-image">
                      <?php 
                        $image_id = get_field('image_4', $post_id);

                        if (!$image_id) { 
                            $image_id = get_post_thumbnail_id($post_id);
                        }

                        if ($image_id) { 
                            // Get the actual image URL from the attachment ID
                            $image_url = wp_get_attachment_image_url($image_id, 'full');
                            echo '<img src="'. esc_url($image_url) .'" alt="Residential Garage Doors" class="img-fluid">';
                        } else {
                            echo "<p>No image attachment available.</p>";
                        }
                        ?>
                    </div>
                </div>
                <div class="col-lg-6 offset-lg-1">
                    <h2 class="mb-4"><?php echo get_field('heading_4'); ?></h2>
                     <?php
                        echo get_field('section_4');
                        $button_link = get_field('url_3');
                        if ($button_link && isset($button_link['url']) && $button_link['url']) {
                            $link_url = esc_url($button_link['url']);
                        //  $link_title = isset($button_link['title']) ? esc_html($button_link['title']) : 'View Residential Options';
                            $link_target = isset($button_link['target']) ? ' target="' . esc_attr($button_link['target']) . '"' : '';
                            
                            echo '<a href="' . $link_url . '" class="btn btn-primary mt-3"' . $link_target . '>Contact Us</a>';
                        }
                     
                     ?>

                </div>
            </div>
        </div>
    </section>

    <!-- Values Section -->
    <section class="section-padding">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 text-center">
                   <h2 class="mb-4"><?php echo get_field('heading_5'); ?></h2>
                   <?php 
                    echo get_field('section_5'); 
                    $button_link = get_field('url_5');
                    if ($button_link && isset($button_link['url']) && $button_link['url']) {
                            $link_url = esc_url($button_link['url']);
                        //  $link_title = isset($button_link['title']) ? esc_html($button_link['title']) : 'View Residential Options';
                            $link_target = isset($button_link['target']) ? ' target="' . esc_attr($button_link['target']) . '"' : '';
                            
                            echo '<a href="' . $link_url . '" class="btn btn-primary mt-3"' . $link_target . '>Learn More About Us</a>';
                    }
                    ?>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="section-padding service-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 mb-5 mb-lg-0">
                    <div class="contact-form">
                          <?php echo do_shortcode('[contact-form-7 id="a0d4b9a" title="Contact form 1"]');?>
                    </div>
                </div>
                <div class="col-lg-5 offset-lg-1">
                    <h2 class="mb-4">Contact Information</h2>
                    <div class="mb-4">
                        <h5><i class="fas fa-phone me-2"></i> Telephone</h5>
                        <p><a href="tel:<?php echo esc_attr( get_option('company_phone_number') ); ?>"><?php echo esc_attr( get_option('company_phone_number') ); ?></a></p>
                    </div>
                    <div class="mb-4">
                        <h5><i class="fas fa-envelope me-2"></i> Email</h5>
                        <p><a href="mailto:<?php echo esc_attr( get_option('company_email_address') ); ?>"><?php echo esc_attr( get_option('company_email_address') ); ?></a></p>
                    </div>
                    <div class="mb-4">
                        <h5><i class="fas fa-map-marker-alt me-2"></i> Address</h5>
                        <p><?php echo esc_attr( get_option('company_address') ); ?></p>
                    </div>
                    <div class="social-icons mt-5">
                        <a target="_blank" href="<?php echo esc_attr( get_option('company_facebook') ); ?>"><i class="fab fa-facebook-f"></i></a>
                        <a target="_blank" href="<?php echo esc_attr( get_option('company_instagram') ); ?>"><i class="fab fa-instagram"></i></a>
                        <a target="_blank" href="<?php echo esc_attr( get_option('company_twitter') ); ?>"><i class="fab fa-twitter"></i></a>
                        <a target="_blank" href="<?php echo esc_attr( get_option('company_youtube') ); ?>"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </section>
<?php get_footer();?>