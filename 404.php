<?php
/**
 * 404 Page Template
 *
 * @package MarcelaZapata
 */

get_header();
?>

<div class="page-header" style="margin-top: 160px; padding: 60px 0; background: var(--color-bg-light); text-align: center;">
    <div class="container">
        <h1>Page Not Found</h1>
    </div>
</div>

<div class="container section-padding text-center">
    <div style="max-width: 600px; margin: 0 auto;">
        <h2 style="margin-bottom: 20px;">404</h2>
        <p style="color: rgba(0,0,0,0.6); margin-bottom: 30px;">The page you are looking for doesn't exist or has been moved.</p>
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn">Return Home</a>
    </div>
</div>

<?php get_footer(); ?>
