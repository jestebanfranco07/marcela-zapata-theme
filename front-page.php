<?php
/**
 * Front Page Template
 *
 * @package MarcelaZapata
 */

get_header();
?>

<!-- ========================
     HERO SECTION
     ======================== -->
<section class="hero">
    <div class="hero__inner">
        <div class="hero__content">
            <p class="hero__subtitle"><?php echo esc_html( get_theme_mod( 'mz_hero_subtitle', 'Luxury Real Estate' ) ); ?></p>
            <h1 class="hero__title"><?php echo esc_html( get_theme_mod( 'mz_hero_title', 'Meet Marcela Zapata' ) ); ?></h1>
            <p class="hero__text"><?php echo esc_html( get_theme_mod( 'mz_hero_text', 'With over 15 years of experience in luxury sales and a passion for connecting clients with their dream homes, Marcela brings unparalleled expertise and dedication to every transaction.' ) ); ?></p>
            <div class="hero__buttons">
                <a href="#about" class="btn">Meet Marcela</a>
                <a href="#contact" class="btn">Get Started</a>
            </div>
        </div>
        <div class="hero__image">
            <?php
            $hero_image = get_theme_mod( 'mz_hero_image' );
            if ( $hero_image ) : ?>
                <img src="<?php echo esc_url( $hero_image ); ?>" alt="Marcela Zapata - Luxury Real Estate Agent">
            <?php else : ?>
                <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/hero-placeholder.svg' ); ?>" alt="Marcela Zapata - Luxury Real Estate Agent">
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- ========================
     ABOUT SECTION
     ======================== -->
<section class="about section-padding" id="about">
    <div class="container">
        <div class="about__inner">
            <div class="about__image animate-on-scroll">
                <?php
                $about_image = get_theme_mod( 'mz_about_image' );
                if ( $about_image ) : ?>
                    <img src="<?php echo esc_url( $about_image ); ?>" alt="About Marcela Zapata">
                <?php else : ?>
                    <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/about-placeholder.svg' ); ?>" alt="About Marcela Zapata">
                <?php endif; ?>
            </div>
            <div class="about__content animate-on-scroll">
                <h2><?php echo esc_html( get_theme_mod( 'mz_about_title', 'A Passion for Luxury Real Estate' ) ); ?></h2>
                <p><?php echo esc_html( get_theme_mod( 'mz_about_text', 'Marcela Zapata combines years of luxury sales expertise with a deep understanding of the real estate market. Her background in high-end marketing and client relations ensures that every property receives the attention and exposure it deserves. Whether you are buying or selling, Marcela is committed to delivering exceptional results.' ) ); ?></p>
                <a href="#contact" class="btn">Learn More</a>
            </div>
        </div>
    </div>
</section>

<!-- ========================
     SERVICES SECTION
     ======================== -->
<section class="services section-padding">
    <div class="container">
        <div class="services__header animate-on-scroll">
            <h2>How Marcela Can Help</h2>
            <p>Comprehensive real estate services tailored to your unique needs</p>
        </div>
        <div class="services__grid">
            <div class="service-card animate-on-scroll">
                <div class="service-card__icon">
                    <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/>
                        <polyline points="9 22 9 12 15 12 15 22"/>
                    </svg>
                </div>
                <h3>Selling Your Home</h3>
                <p>Strategic marketing and expert negotiation to ensure your property sells at its maximum value with a seamless experience.</p>
            </div>
            <div class="service-card animate-on-scroll">
                <div class="service-card__icon">
                    <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <circle cx="11" cy="11" r="8"/>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"/>
                    </svg>
                </div>
                <h3>Finding Your Dream Home</h3>
                <p>Access to exclusive listings and deep market knowledge to help you find the perfect property that matches your lifestyle.</p>
            </div>
            <div class="service-card animate-on-scroll">
                <div class="service-card__icon">
                    <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <path d="M12 2L2 7l10 5 10-5-10-5z"/>
                        <path d="M2 17l10 5 10-5"/>
                        <path d="M2 12l10 5 10-5"/>
                    </svg>
                </div>
                <h3>Home Evaluation</h3>
                <p>Comprehensive property evaluation using current market data to determine the true value of your home.</p>
            </div>
        </div>
    </div>
</section>

<!-- ========================
     CTA SECTION
     ======================== -->
<section class="cta-section section-padding">
    <div class="container">
        <h2><?php echo esc_html( get_theme_mod( 'mz_cta_title', 'Considering Selling Your Home?' ) ); ?></h2>
        <p><?php echo esc_html( get_theme_mod( 'mz_cta_text', 'Let Marcela provide you with a comprehensive home evaluation and a tailored marketing strategy to maximize your property\'s potential.' ) ); ?></p>
        <a href="#contact" class="btn btn--white">Get Started</a>
    </div>
</section>

<!-- ========================
     FEATURED PROPERTIES
     ======================== -->
<section class="featured-properties section-padding">
    <div class="container">
        <div class="featured-properties__header animate-on-scroll">
            <h2>Featured Properties</h2>
            <p>Discover exceptional homes curated by Marcela</p>
        </div>
        <div class="properties-grid">
            <!-- Property 1 -->
            <div class="property-card animate-on-scroll">
                <div class="property-card__image">
                    <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/property-placeholder.svg' ); ?>" alt="Featured Property">
                    <span class="property-card__tag">For Sale</span>
                </div>
                <div class="property-card__info">
                    <div class="property-card__price">$1,250,000</div>
                    <div class="property-card__address">123 Luxury Lane, Beverly Hills</div>
                    <div class="property-card__details">
                        <span>4 Beds</span>
                        <span>3 Baths</span>
                        <span>3,200 sqft</span>
                    </div>
                </div>
            </div>
            <!-- Property 2 -->
            <div class="property-card animate-on-scroll">
                <div class="property-card__image">
                    <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/property-placeholder.svg' ); ?>" alt="Featured Property">
                    <span class="property-card__tag">For Sale</span>
                </div>
                <div class="property-card__info">
                    <div class="property-card__price">$2,450,000</div>
                    <div class="property-card__address">456 Elite Avenue, Malibu</div>
                    <div class="property-card__details">
                        <span>5 Beds</span>
                        <span>4 Baths</span>
                        <span>4,800 sqft</span>
                    </div>
                </div>
            </div>
            <!-- Property 3 -->
            <div class="property-card animate-on-scroll">
                <div class="property-card__image">
                    <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/property-placeholder.svg' ); ?>" alt="Featured Property">
                    <span class="property-card__tag">For Sale</span>
                </div>
                <div class="property-card__info">
                    <div class="property-card__price">$890,000</div>
                    <div class="property-card__address">789 Prestige Drive, Bel Air</div>
                    <div class="property-card__details">
                        <span>3 Beds</span>
                        <span>2 Baths</span>
                        <span>2,400 sqft</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ========================
     INSTAGRAM SECTION
     ======================== -->
<section class="instagram-section section-padding">
    <div class="container">
        <h2 class="animate-on-scroll">Follow Along</h2>
        <p class="social-handle animate-on-scroll"><?php echo esc_html( get_theme_mod( 'mz_instagram_handle', '@marcelazapata' ) ); ?></p>
        <div class="instagram-grid animate-on-scroll">
            <div class="instagram-grid__item">
                <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/insta-placeholder.svg' ); ?>" alt="Instagram Post">
            </div>
            <div class="instagram-grid__item">
                <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/insta-placeholder.svg' ); ?>" alt="Instagram Post">
            </div>
            <div class="instagram-grid__item">
                <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/insta-placeholder.svg' ); ?>" alt="Instagram Post">
            </div>
            <div class="instagram-grid__item">
                <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/insta-placeholder.svg' ); ?>" alt="Instagram Post">
            </div>
        </div>
        <a href="<?php echo esc_url( get_theme_mod( 'mz_instagram', 'https://instagram.com/marcelazapata' ) ); ?>" target="_blank" rel="noopener noreferrer" class="btn">Follow on Instagram</a>
    </div>
</section>

<!-- ========================
     NEWSLETTER SECTION
     ======================== -->
<section class="newsletter section-padding" id="contact">
    <div class="container">
        <h2 class="animate-on-scroll">Stay Ahead of the Market</h2>
        <p class="animate-on-scroll">Get exclusive listings and market insights delivered to your inbox</p>
        <form class="newsletter-form animate-on-scroll" action="#" method="post">
            <input type="email" name="email" placeholder="Enter your email address" required>
            <button type="submit" class="btn">Subscribe</button>
        </form>
    </div>
</section>

<?php get_footer(); ?>
