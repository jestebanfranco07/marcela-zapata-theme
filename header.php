<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="site-header" id="site-header">
    <!-- Top Bar: Contact Info -->
    <div class="header-top">
        <div class="contact-info">
            <a href="tel:<?php echo esc_attr( get_theme_mod( 'mz_phone', '(555) 123-4567' ) ); ?>">
                <?php echo esc_html( get_theme_mod( 'mz_phone', '(555) 123-4567' ) ); ?>
            </a>
            <a href="mailto:<?php echo esc_attr( get_theme_mod( 'mz_email', 'marcela@marcelazapata.com' ) ); ?>">
                <?php echo esc_html( get_theme_mod( 'mz_email', 'marcela@marcelazapata.com' ) ); ?>
            </a>
        </div>
    </div>

    <!-- Logo -->
    <div class="header-main">
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="site-logo">
            <?php if ( has_custom_logo() ) : ?>
                <?php the_custom_logo(); ?>
            <?php else : ?>
                Marcela Zapata
                <span>Luxury Real Estate</span>
            <?php endif; ?>
        </a>
        <button class="menu-toggle" id="menu-toggle" aria-label="Toggle navigation">
            <span></span>
            <span></span>
            <span></span>
        </button>
    </div>

    <!-- Navigation -->
    <nav class="header-nav" id="header-nav">
        <?php
        wp_nav_menu( array(
            'theme_location' => 'primary',
            'container'      => false,
            'menu_class'     => '',
            'items_wrap'     => '<ul class="main-navigation">%3$s</ul>',
            'fallback_cb'    => 'mz_fallback_menu',
        ) );
        ?>
    </nav>
</header>

<main class="site-main">

<?php
/**
 * Fallback menu when no menu is assigned
 */
function mz_fallback_menu() {
    ?>
    <ul class="main-navigation">
        <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a></li>
        <li>
            <a href="#">Work with Marcela</a>
            <ul class="sub-menu">
                <li><a href="#">About Marcela</a></li>
                <li><a href="#">Testimonials</a></li>
            </ul>
        </li>
        <li>
            <a href="#">Buying &amp; Selling</a>
            <ul class="sub-menu">
                <li><a href="#">Selling Your Home</a></li>
                <li><a href="#">Home Evaluation</a></li>
            </ul>
        </li>
        <li>
            <a href="#">Properties</a>
            <ul class="sub-menu">
                <li><a href="#">Featured Properties</a></li>
                <li><a href="#">Search MLS</a></li>
            </ul>
        </li>
        <li><a href="#">Contact</a></li>
    </ul>
    <?php
}
?>
