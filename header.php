<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="profile" href="https://gmpg.org/xfn/11">

    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<div id="page" class="site">
    <a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e( 'Skip to content', 'estatein' ); ?></a>

    <!-- Top Banner (Optional as per design but commonly used) -->
    <div class="top-banner">
        <div class="container">
            <p>✨ Discover Your Dream Property with Estatein <button class="btn btn-text">Learn More</button></p>
        </div>
    </div>

    <!-- Header -->
    <header id="masthead" class="site-header">
        <div class="container header-container">
            <div class="site-branding">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home" class="brand-logo">
                    <!-- Estatein Logo SVG -->
                    <svg width="32" height="32" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <rect width="32" height="32" rx="16" fill="#703BF7"/>
                        <path d="M11 16L16 11L21 16H11Z" fill="white"/>
                        <path d="M11 21L16 16L21 21H11Z" fill="white"/>
                    </svg>
                    <span>Estatein</span>
                </a>
            </div><!-- .site-branding -->

            <nav id="site-navigation" class="main-navigation">
                <?php
                wp_nav_menu(
                    array(
                        'theme_location' => 'primary',
                        'menu_id'        => 'primary-menu',
                        'container'      => false,
                        'fallback_cb'    => false, // Fallback handled manually below if no menu
                    )
                );
                ?>
                <!-- Hardcoded fallback if menu not set -->
                <?php if ( ! has_nav_menu( 'primary' ) ) : ?>
                    <ul class="nav-menu">
                        <li><a href="#" class="active">Home</a></li>
                        <li><a href="#">About Us</a></li>
                        <li><a href="#">Properties</a></li>
                        <li><a href="#">Services</a></li>
                    </ul>
                <?php endif; ?>
            </nav><!-- #site-navigation -->

            <div class="header-actions">
                <a href="#contact" class="btn btn-outline">Contact Us</a>
            </div>
        </div>
    </header><!-- #masthead -->
