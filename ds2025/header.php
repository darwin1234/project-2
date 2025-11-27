<!DOCTYPE html>
<html lang="en-US">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>STS Garage Doors - Reliable Garage Door Services</title>
    <meta name="description" content="Discover STS Garage Doors, your trusted partner for installation, repair, and maintenance of garage doors with expertise and quality.">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Open+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300..800;1,300..800&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <link rel="icon" type="image/png" href="https://n1838889.websitebuilder.online/wp-content/uploads/go-x/u/fcf0969a-dc35-41d2-8d15-13672cfb4076/image-455x168.png">

    <link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/css/custom.css?ver=<?php echo filemtime(get_template_directory() . '/css/custom.css'); ?>">
    <?php wp_head();?>

</head>
<body>
   <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
    <div class="container">
        <a class="navbar-brand" href="/">
            <img src="https://n1838889.websitebuilder.online/wp-content/uploads/go-x/u/fcf0969a-dc35-41d2-8d15-13672cfb4076/image-455x168.png" alt="STS Garage Doors" height="40" class="d-inline-block align-top me-2">
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#navbarNavDropdown" aria-controls="navbarNavDropdown">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="offcanvas offcanvas-end" tabindex="-1" id="navbarNavDropdown" aria-labelledby="navbarNavDropdownLabel">
            <div class="offcanvas-header" style="background:#ED6512!important;">
                <h5 class="offcanvas-title" id="navbarNavDropdownLabel">Menu</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
            </div>
            <div class="offcanvas-body" style="background:#ED6512!important;">
                <?php
                wp_nav_menu(array(
                    'theme_location'  => 'primary',
                    'depth'           => 2,
                    'container'       => false,
                    'menu_class'      => 'navbar-nav ms-auto',
                    'fallback_cb'     => 'WP_Bootstrap\Navwalker\Walker::fallback',
                    'walker'          => new \WP_Bootstrap\Navwalker\Walker(),
                ));
                ?>
            </div>
        </div>
    </div>
</nav>
    <?php 
        global $post;

        $ID = $post->ID;

        $url = get_the_post_thumbnail_url( $ID,'full');
    ?>
     <!-- Hero Section -->
<?php

// Determine page types
$is_front_page = is_front_page();
$is_services_archive = is_post_type_archive('services') || is_tax('service_category');

// Set styles based on page type
if ($is_front_page) {
    $container_style = "min-height: 40vh;";
    $title_color = "color: #fff;";
} elseif ($is_services_archive) {
    $container_style = "min-height: 30vh;";
    $title_color = "color: #ED6512;";
} else {
    $container_style = "min-height: 20vh;";
    $title_color = "color: #ED6512;";
}
?>

<section class="hero-section" style="background-image:url('<?php echo $url;?>'); background-size: cover;
    background-repeat: no-repeat;
    background-position: 50% 50%;
    background-attachment: scroll; 
    position: relative;">
    
    <!-- Dark Overlay -->
    <div class="hero-overlay" style="position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        z-index: 1;"></div>
    
    <div class="container" style="<?php echo $container_style; ?> align-items: center; position: relative; z-index: 2;">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 style="<?php echo $title_color; ?> ">
                    <?php 
                    if ($is_services_archive) {
                        echo 'Our Services';
                    } else {
                        echo get_the_title();
                    }
                    ?>
                </h1>
                
                <?php if($is_front_page){ ?>
                    <p style="color: #fff; font-size: 1.2rem;"><?php echo get_the_content();?></p>
                    <a href="#" data-bs-toggle="modal" data-bs-target="#consultationModal" class="btn btn-primary btn-lg">Get a Free Quote</a>
                <?php } elseif ($is_services_archive) { ?>
                    <p style="color: #fff; font-size: 1.1rem;">Discover our comprehensive range of professional services tailored to meet your needs</p>
                <?php } ?>
            </div>
        </div>
    </div>
</section>