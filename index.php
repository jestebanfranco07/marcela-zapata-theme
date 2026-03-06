<?php
/**
 * Main Template (Blog/Posts)
 *
 * @package MarcelaZapata
 */

get_header();
?>

<div class="page-header" style="margin-top: 160px; padding: 60px 0; background: var(--color-bg-light); text-align: center;">
    <div class="container">
        <h1><?php
            if ( is_home() && ! is_front_page() ) {
                single_post_title();
            } elseif ( is_archive() ) {
                the_archive_title();
            } elseif ( is_search() ) {
                printf( 'Search Results for: %s', get_search_query() );
            } else {
                echo 'Latest News';
            }
        ?></h1>
    </div>
</div>

<div class="container section-padding">
    <?php if ( have_posts() ) : ?>
        <div class="properties-grid">
            <?php while ( have_posts() ) : the_post(); ?>
                <article class="property-card">
                    <?php if ( has_post_thumbnail() ) : ?>
                        <div class="property-card__image">
                            <?php the_post_thumbnail( 'property-card' ); ?>
                        </div>
                    <?php endif; ?>
                    <div class="property-card__info">
                        <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                        <p><?php the_excerpt(); ?></p>
                        <a href="<?php the_permalink(); ?>" class="btn">Read More</a>
                    </div>
                </article>
            <?php endwhile; ?>
        </div>

        <div class="text-center" style="margin-top: 40px;">
            <?php the_posts_pagination( array(
                'mid_size'  => 2,
                'prev_text' => '&larr; Previous',
                'next_text' => 'Next &rarr;',
            ) ); ?>
        </div>

    <?php else : ?>
        <div class="text-center">
            <h2>No posts found</h2>
            <p>There are no posts to display at this time.</p>
        </div>
    <?php endif; ?>
</div>

<?php get_footer(); ?>
