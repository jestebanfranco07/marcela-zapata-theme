<?php
/**
 * Marcela Zapata Real Estate Theme Functions
 *
 * @package MarcelaZapata
 * @version 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'MZ_THEME_VERSION', '1.0.0' );

/**
 * Theme Setup
 */
function mz_theme_setup() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'custom-logo', array(
        'height'      => 100,
        'width'       => 300,
        'flex-height' => true,
        'flex-width'  => true,
    ) );
    add_theme_support( 'html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
    ) );

    add_image_size( 'hero-image', 800, 600, true );
    add_image_size( 'property-card', 600, 400, true );
    add_image_size( 'about-image', 700, 500, true );

    register_nav_menus( array(
        'primary' => __( 'Primary Menu', 'marcela-zapata' ),
        'footer'  => __( 'Footer Menu', 'marcela-zapata' ),
    ) );
}
add_action( 'after_setup_theme', 'mz_theme_setup' );

/**
 * Enqueue Styles and Scripts
 */
function mz_enqueue_assets() {
    // Google Fonts
    wp_enqueue_style(
        'mz-google-fonts',
        'https://fonts.googleapis.com/css2?family=Oswald:wght@200;300;400;500&family=Inter:wght@300;400;500;600&display=swap',
        array(),
        null
    );

    // Main stylesheet
    wp_enqueue_style(
        'mz-style',
        get_stylesheet_uri(),
        array( 'mz-google-fonts' ),
        MZ_THEME_VERSION
    );

    // Main script
    wp_enqueue_script(
        'mz-scripts',
        get_template_directory_uri() . '/assets/js/main.js',
        array(),
        MZ_THEME_VERSION,
        true
    );
}
add_action( 'wp_enqueue_scripts', 'mz_enqueue_assets' );

/**
 * Register Widget Areas
 */
function mz_widgets_init() {
    register_sidebar( array(
        'name'          => __( 'Footer Widget Area', 'marcela-zapata' ),
        'id'            => 'footer-widgets',
        'before_widget' => '<div class="footer-widget">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="widget-title">',
        'after_title'   => '</h4>',
    ) );
}
add_action( 'widgets_init', 'mz_widgets_init' );

/**
 * Customizer Settings
 */
function mz_customize_register( $wp_customize ) {

    // Hero Section
    $wp_customize->add_section( 'mz_hero', array(
        'title'    => __( 'Hero Section', 'marcela-zapata' ),
        'priority' => 30,
    ) );

    $wp_customize->add_setting( 'mz_hero_subtitle', array(
        'default'           => 'Luxury Real Estate',
        'sanitize_callback' => 'sanitize_text_field',
    ) );
    $wp_customize->add_control( 'mz_hero_subtitle', array(
        'label'   => __( 'Hero Subtitle', 'marcela-zapata' ),
        'section' => 'mz_hero',
        'type'    => 'text',
    ) );

    $wp_customize->add_setting( 'mz_hero_title', array(
        'default'           => 'Meet Marcela Zapata',
        'sanitize_callback' => 'sanitize_text_field',
    ) );
    $wp_customize->add_control( 'mz_hero_title', array(
        'label'   => __( 'Hero Title', 'marcela-zapata' ),
        'section' => 'mz_hero',
        'type'    => 'text',
    ) );

    $wp_customize->add_setting( 'mz_hero_text', array(
        'default'           => 'With over 15 years of experience in luxury sales and a passion for connecting clients with their dream homes, Marcela brings unparalleled expertise and dedication to every transaction.',
        'sanitize_callback' => 'sanitize_textarea_field',
    ) );
    $wp_customize->add_control( 'mz_hero_text', array(
        'label'   => __( 'Hero Text', 'marcela-zapata' ),
        'section' => 'mz_hero',
        'type'    => 'textarea',
    ) );

    $wp_customize->add_setting( 'mz_hero_image', array(
        'sanitize_callback' => 'esc_url_raw',
    ) );
    $wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'mz_hero_image', array(
        'label'   => __( 'Hero Image', 'marcela-zapata' ),
        'section' => 'mz_hero',
    ) ) );

    // Contact Info
    $wp_customize->add_section( 'mz_contact', array(
        'title'    => __( 'Contact Information', 'marcela-zapata' ),
        'priority' => 35,
    ) );

    $wp_customize->add_setting( 'mz_phone', array(
        'default'           => '(555) 123-4567',
        'sanitize_callback' => 'sanitize_text_field',
    ) );
    $wp_customize->add_control( 'mz_phone', array(
        'label'   => __( 'Phone Number', 'marcela-zapata' ),
        'section' => 'mz_contact',
        'type'    => 'text',
    ) );

    $wp_customize->add_setting( 'mz_email', array(
        'default'           => 'marcela@marcelazapata.com',
        'sanitize_callback' => 'sanitize_email',
    ) );
    $wp_customize->add_control( 'mz_email', array(
        'label'   => __( 'Email Address', 'marcela-zapata' ),
        'section' => 'mz_contact',
        'type'    => 'email',
    ) );

    $wp_customize->add_setting( 'mz_instagram', array(
        'default'           => 'https://instagram.com/marcelazapata',
        'sanitize_callback' => 'esc_url_raw',
    ) );
    $wp_customize->add_control( 'mz_instagram', array(
        'label'   => __( 'Instagram URL', 'marcela-zapata' ),
        'section' => 'mz_contact',
        'type'    => 'url',
    ) );

    $wp_customize->add_setting( 'mz_instagram_handle', array(
        'default'           => '@marcelazapata',
        'sanitize_callback' => 'sanitize_text_field',
    ) );
    $wp_customize->add_control( 'mz_instagram_handle', array(
        'label'   => __( 'Instagram Handle', 'marcela-zapata' ),
        'section' => 'mz_contact',
        'type'    => 'text',
    ) );

    // About Section
    $wp_customize->add_section( 'mz_about', array(
        'title'    => __( 'About Section', 'marcela-zapata' ),
        'priority' => 40,
    ) );

    $wp_customize->add_setting( 'mz_about_title', array(
        'default'           => 'A Passion for Luxury Real Estate',
        'sanitize_callback' => 'sanitize_text_field',
    ) );
    $wp_customize->add_control( 'mz_about_title', array(
        'label'   => __( 'About Title', 'marcela-zapata' ),
        'section' => 'mz_about',
        'type'    => 'text',
    ) );

    $wp_customize->add_setting( 'mz_about_text', array(
        'default'           => 'Marcela Zapata combines years of luxury sales expertise with a deep understanding of the real estate market. Her background in high-end marketing and client relations ensures that every property receives the attention and exposure it deserves. Whether you are buying or selling, Marcela is committed to delivering exceptional results.',
        'sanitize_callback' => 'sanitize_textarea_field',
    ) );
    $wp_customize->add_control( 'mz_about_text', array(
        'label'   => __( 'About Text', 'marcela-zapata' ),
        'section' => 'mz_about',
        'type'    => 'textarea',
    ) );

    $wp_customize->add_setting( 'mz_about_image', array(
        'sanitize_callback' => 'esc_url_raw',
    ) );
    $wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'mz_about_image', array(
        'label'   => __( 'About Image', 'marcela-zapata' ),
        'section' => 'mz_about',
    ) ) );

    // CTA Section
    $wp_customize->add_section( 'mz_cta', array(
        'title'    => __( 'Call to Action Section', 'marcela-zapata' ),
        'priority' => 45,
    ) );

    $wp_customize->add_setting( 'mz_cta_title', array(
        'default'           => 'Considering Selling Your Home?',
        'sanitize_callback' => 'sanitize_text_field',
    ) );
    $wp_customize->add_control( 'mz_cta_title', array(
        'label'   => __( 'CTA Title', 'marcela-zapata' ),
        'section' => 'mz_cta',
        'type'    => 'text',
    ) );

    $wp_customize->add_setting( 'mz_cta_text', array(
        'default'           => 'Let Marcela provide you with a comprehensive home evaluation and a tailored marketing strategy to maximize your property\'s potential.',
        'sanitize_callback' => 'sanitize_textarea_field',
    ) );
    $wp_customize->add_control( 'mz_cta_text', array(
        'label'   => __( 'CTA Text', 'marcela-zapata' ),
        'section' => 'mz_cta',
        'type'    => 'textarea',
    ) );
}
add_action( 'customize_register', 'mz_customize_register' );

/**
 * Allow SVG uploads
 */
function mz_allow_svg_upload( $mimes ) {
    $mimes['svg'] = 'image/svg+xml';
    return $mimes;
}
add_filter( 'upload_mimes', 'mz_allow_svg_upload' );

/**
 * Custom excerpt length
 */
function mz_excerpt_length( $length ) {
    return 25;
}
add_filter( 'excerpt_length', 'mz_excerpt_length' );
