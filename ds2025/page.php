<?php get_header(); ?>

<div class="fluid-container mt-5">
    <div class="row">
        <div class="col-lg-10 mx-auto">
            
            <?php if (have_posts()) : ?>
                
                <?php while (have_posts()) : the_post(); ?>
                    
                    <article id="post-<?php the_ID(); ?>" <?php post_class('mb-5'); ?>>

                        <!-- Page Content -->
                        <div class="page-content">
                            <?php the_content(); ?>
                            
                            <?php
                            // Pagination for multi-page posts
                            wp_link_pages(array(
                                'before' => '<nav class="page-links mt-4"><ul class="pagination justify-content-center">',
                                'after' => '</ul></nav>',
                                'link_before' => '<span class="page-link">',
                                'link_after' => '</span>',
                                'pagelink' => '%',
                                'separator' => '',
                            ));
                            ?>
                        </div>

                        <!-- Page Footer -->
                        <footer class="page-footer mt-4 pt-4 border-top">
                            <div class="row">
                                <div class="col-md-6">
                                    <?php
                                    // Categories
                                    $categories = get_the_category();
                                    if ($categories) :
                                    ?>
                                        <div class="categories mb-2">
                                            <strong class="me-2">Categories:</strong>
                                            <?php
                                            foreach ($categories as $category) {
                                                echo '<a href="' . get_category_link($category->term_id) . '" class="badge bg-secondary text-decoration-none me-1">' . $category->name . '</a>';
                                            }
                                            ?>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <?php
                                    // Tags
                                    $tags = get_the_tags();
                                    if ($tags) :
                                    ?>
                                        <div class="tags">
                                            <strong class="me-2">Tags:</strong>
                                            <?php
                                            foreach ($tags as $tag) {
                                                echo '<a href="' . get_tag_link($tag->term_id) . '" class="badge bg-light text-dark text-decoration-none me-1">' . $tag->name . '</a>';
                                            }
                                            ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                
                                <div class="col-md-6 text-md-end">
                                    <!-- Edit post link for logged-in users -->
                                    <?php edit_post_link('Edit Page', '<span class="btn btn-outline-secondary btn-sm">', '</span>'); ?>
                                </div>
                            </div>
                        </footer>
                        
                    </article>

                    <!-- Comments Section -->
                    <?php if (comments_open() || get_comments_number()) : ?>
                        <section class="comments-section mt-5">
                            <div class="card">
                                <div class="card-header bg-primary text-white">
                                    <h3 class="h5 mb-0">
                                        <i class="fas fa-comments me-2"></i>
                                        Comments
                                    </h3>
                                </div>
                                <div class="card-body">
                                    <?php comments_template(); ?>
                                </div>
                            </div>
                        </section>
                    <?php endif; ?>

                <?php endwhile; ?>

            <?php else : ?>
                
                <!-- No content found -->
                <div class="no-content text-center py-5">
                    <div class="alert alert-warning">
                        <h2 class="h4">No Content Found</h2>
                        <p class="mb-0">Sorry, but the page you are looking for does not exist.</p>
                    </div>
                    <a href="<?php echo home_url(); ?>" class="btn btn-primary mt-3">
                        <i class="fas fa-home me-2"></i>Return to Homepage
                    </a>
                </div>

            <?php endif; ?>

        </div>
    </div>
</div>

<?php get_footer(); ?>