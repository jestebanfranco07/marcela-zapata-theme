<?php
/**
 * Single Post Template
 *
 * @package MarcelaZapata
 */

get_header();
?>

<div class="page-header" style="margin-top: 160px; padding: 60px 0; background: var(--color-bg-light); text-align: center;">
    <div class="container">
        <h1><?php the_title(); ?></h1>
        <p style="font-size: 14px; color: rgba(0,0,0,0.5); margin-top: 10px;">
            <?php echo get_the_date(); ?> &mdash; <?php the_category( ', ' ); ?>
        </p>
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

            <div style="margin-top: 60px; padding-top: 30px; border-top: 1px solid var(--color-border);">
                <?php
                the_post_navigation( array(
                    'prev_text' => '<span style="font-size: 13px; text-transform: uppercase; letter-spacing: 0.1em; color: rgba(0,0,0,0.5);">Previous</span><br>%title',
                    'next_text' => '<span style="font-size: 13px; text-transform: uppercase; letter-spacing: 0.1em; color: rgba(0,0,0,0.5);">Next</span><br>%title',
                ) );
                ?>
            </div>
        </article>
    <?php endwhile; ?>
</div>

<?php get_footer(); ?>
