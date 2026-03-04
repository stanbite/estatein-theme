<?php
/**
 * Estatein functions and definitions
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

function estatein_setup() {
    // Add default posts and comments RSS feed links to head.
    add_theme_support( 'automatic-feed-links' );

    // Let WordPress manage the document title.
    add_theme_support( 'title-tag' );

    // Enable support for Post Thumbnails on posts and pages.
    add_theme_support( 'post-thumbnails' );

    // This theme uses wp_nav_menu() in one location.
    register_nav_menus(
        array(
            'primary' => esc_html__( 'Primary Menu', 'estatein' ),
            'footer'  => esc_html__( 'Footer Menu', 'estatein' ),
        )
    );

    // Add theme support for HTML5 markup.
    add_theme_support(
        'html5',
        array(
            'search-form',
            'comment-form',
            'comment-list',
            'gallery',
            'caption',
            'style',
            'script',
        )
    );
}
add_action( 'after_setup_theme', 'estatein_setup' );

/**
 * Enqueue scripts and styles.
 */
function estatein_scripts() {
    // Google Fonts: Urbanist
    wp_enqueue_style( 'estatein-fonts', 'https://fonts.googleapis.com/css2?family=Urbanist:wght@300;400;500;600;700&display=swap', array(), null );
    
    // Main Stylesheet
    wp_enqueue_style( 'estatein-style', get_stylesheet_uri(), array(), wp_get_theme()->get( 'Version' ) );

    // Custom JS (if any later)
    // wp_enqueue_script( 'estatein-main-js', get_template_directory_uri() . '/assets/js/main.js', array('jquery'), wp_get_theme()->get( 'Version' ), true );
}
add_action( 'wp_enqueue_scripts', 'estatein_scripts' );

/**
 * Register Custom Post Types.
 */
function estatein_register_cpts() {
    // Property CPT
    $labels = array(
        'name'               => _x( 'Properties', 'post type general name', 'estatein' ),
        'singular_name'      => _x( 'Property', 'post type singular name', 'estatein' ),
        'menu_name'          => _x( 'Properties', 'admin menu', 'estatein' ),
        'name_admin_bar'     => _x( 'Property', 'add new on admin bar', 'estatein' ),
        'add_new'            => _x( 'Add New', 'property', 'estatein' ),
        'add_new_item'       => __( 'Add New Property', 'estatein' ),
        'new_item'           => __( 'New Property', 'estatein' ),
        'edit_item'          => __( 'Edit Property', 'estatein' ),
        'view_item'          => __( 'View Property', 'estatein' ),
        'all_items'          => __( 'All Properties', 'estatein' ),
        'search_items'       => __( 'Search Properties', 'estatein' ),
        'parent_item_colon'  => __( 'Parent Properties:', 'estatein' ),
        'not_found'          => __( 'No properties found.', 'estatein' ),
        'not_found_in_trash' => __( 'No properties found in Trash.', 'estatein' )
    );

    $args = array(
        'labels'             => $labels,
        'description'        => __( 'Estatein Property Listings.', 'estatein' ),
        'public'             => true,
        'publicly_queryable' => true,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'query_var'          => true,
        'rewrite'            => array( 'slug' => 'property' ),
        'capability_type'    => 'post',
        'has_archive'        => true,
        'hierarchical'       => false,
        'menu_position'      => null,
        'menu_icon'          => 'dashicons-building',
        'supports'           => array( 'title', 'editor', 'thumbnail', 'excerpt', 'custom-fields' )
    );

    register_post_type( 'property', $args );

    // Property Category Taxonomy
    register_taxonomy(
        'property_category',
        'property',
        array(
            'label' => __( 'Categories' ),
            'rewrite' => array( 'slug' => 'property-category' ),
            'hierarchical' => true,
        )
    );
}
add_action( 'init', 'estatein_register_cpts' );
