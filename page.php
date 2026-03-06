<?php
/**
 * Generic Page Template
 *
 * @package MarcelaZapata
 */

get_header();
?>

<div class="page-header" style="margin-top: 160px; padding: 60px 0; background: var(--color-bg-light); text-align: center;">
    <div class="container">
        <h1><?php the_title(); ?></h1>
    </div>
</div>

<div class="container section-padding">
    <?php while ( have_posts() ) : the_post(); ?>
        <article class="page-content" style="max-width: 800px; margin: 0 auto;">
            <?php if ( has_post_thumbnail() ) : ?>
                <div style="margin-bottom: 40px;">
                    <?php the_post_thumbnail( 'large' ); ?>
                </div>
            <?php endif; ?>
            <?php the_content(); ?>
        </article>
    <?php endwhile; ?>
</div>

<?php get_footer(); ?>
