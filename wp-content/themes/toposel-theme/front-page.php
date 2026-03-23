<?php
/**
 * The front page template file
 */

get_header(); ?>

<main id="main-content">
    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <?php 
            $hero_title = get_field('hero_title') ?: get_theme_mod('hero_title', 'FIND CLOTHES THAT MATCHES YOUR STYLE');
            $hero_subtext = get_field('hero_subtext') ?: get_theme_mod('hero_subtext', 'Browse through our diverse range of meticulously crafted garments, designed to bring out your individuality and cater to your sense of style.');
            $hero_btn = get_field('hero_button_text') ?: get_theme_mod('hero_btn_text', 'Shop Now');
            ?>
            <h1><?php echo esc_html($hero_title); ?></h1>
            <p><?php echo esc_html($hero_subtext); ?></p>
            <a href="#" class="hero-btn"><?php echo esc_html($hero_btn); ?></a>
            
            <div class="hero-stats">
                <div class="stat-item">
                    <h3>200+</h3>
                    <p>International Brands</p>
                </div>
                <div class="stat-item">
                    <h3>2,000+</h3>
                    <p>High-Quality Products</p>
                </div>
                <div class="stat-item">
                    <h3>30,000+</h3>
                    <p>Happy Customers</p>
                </div>
            </div>
            
            <div class="hero-image-container">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/hero-image.png" alt="Hero Models" class="hero-img">
                <div class="sparkle sparkle-1"></div>
                <div class="sparkle sparkle-2"></div>
            </div>
        </div>
    </section>

    <!-- Brand Logos -->
    <section class="brands">
        <div class="container">
            <?php 
            if( function_exists('have_rows') && have_rows('brands_list') ):
                while( have_rows('brands_list') ) : the_row();
                    $name = get_sub_field('brand_name');
                    $logo = get_sub_field('brand_logo');
                    if($logo) echo '<img src="' . esc_url($logo) . '" alt="' . esc_attr($name) . '" class="brand-logo-img">';
                    else echo '<span class="brand-logo">' . esc_html($name) . '</span>';
                endwhile;
            else :
                // Fallback
                echo '<img src="' . get_template_directory_uri() . '/assets/versace-logo.png" alt="VERSACE" class="brand-logo-img logo-versace">';
                echo '<img src="' . get_template_directory_uri() . '/assets/zara-logo.png" alt="ZARA" class="brand-logo-img logo-zara">';
                echo '<img src="' . get_template_directory_uri() . '/assets/gucci-logo.png" alt="GUCCI" class="brand-logo-img logo-gucci">';
                echo '<img src="' . get_template_directory_uri() . '/assets/prada-logo.png" alt="PRADA" class="brand-logo-img logo-prada">';
                echo '<img src="' . get_template_directory_uri() . '/assets/calvin-klein-logo.png" alt="Calvin Klein" class="brand-logo-img logo-calvin">';
            endif;
            ?>
        </div>
    </section>

    <!-- New Arrivals -->
    <section class="new-arrivals">
        <h2 class="section-title">New Arrivals</h2>
        <div class="products-wrapper">
            <div class="products-grid">
                <?php
                // Specifically query IDs 4 and 5 for New Arrivals
                $args = array(
                    'post_type' => 'toposel_product',
                    'post__in' => array(4, 5),
                    'orderby' => 'post__in'
                );
                $query = new WP_Query($args);
                if ($query->have_posts()) :
                    while ($query->have_posts()) : $query->the_post();
                        $pid = get_the_ID();
                        $price = get_post_meta($pid, 'product_price', true) ?: "120";
                        $old_price = get_post_meta($pid, 'product_old_price', true);
                        $discount = get_post_meta($pid, 'product_discount', true);
                        $rating = get_post_meta($pid, 'product_rating', true) ?: "4.5";
                        ?>
                        <div class="product-card">
                            <div class="product-image">
                                <?php if (has_post_thumbnail()) : the_post_thumbnail('medium'); else : ?>
                                    <div class="placeholder-img"></div>
                                <?php endif; ?>
                            </div>
                            <h3><?php the_title(); ?></h3>
                            <div class="product-rating">
                                <?php for($i=1; $i<=5; $i++): 
                                    $fill = ($i <= floor($rating)) ? '#FFC633' : 'none';
                                    if ($i > $rating && $i - 1 < $rating) $fill = '#FFC633'; // Simple half star approximation
                                ?>
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="<?php echo $fill; ?>" stroke="#FFC633" stroke-width="2"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87L18.18 21 12 17.27 5.82 21 7 14.14l-5-4.87 6.91-1.01L12 2z"/></svg>
                                <?php endfor; ?>
                                <span class="rating-val"><?php echo $rating; ?>/5</span>
                            </div>
                            <div class="product-price">
                                $<?php echo esc_html($price); ?>
                                <?php if($old_price): ?>
                                    <span class="old-price">$<?php echo esc_html($old_price); ?></span>
                                <?php endif; ?>
                                <?php if($discount): ?>
                                    <span class="discount">-<?php echo esc_html($discount); ?>%</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endwhile;
                    wp_reset_postdata();
                endif; ?>
            </div>
            <div class="view-all-container">
                <a href="#" class="view-all-btn">View All</a>
            </div>
        </div>
    </section>

    <hr style="margin: 0 15px; border: 0; border-top: 1px solid rgba(0,0,0,0.1);">

    <!-- Top Selling -->
    <section class="top-selling">
        <h2 class="section-title">Top Selling</h2>
        <div class="products-wrapper">
            <div class="products-grid">
                <?php
                // Specifically query IDs 10 and 11 for Top Selling
                $args = array(
                    'post_type' => 'toposel_product',
                    'post__in' => array(10, 11),
                    'orderby' => 'post__in'
                );
                $query = new WP_Query($args);
                if ($query->have_posts()) :
                    while ($query->have_posts()) : $query->the_post();
                        $pid = get_the_ID();
                        $price = get_post_meta($pid, 'product_price', true) ?: "145";
                        $old_price = get_post_meta($pid, 'product_old_price', true);
                        $discount = get_post_meta($pid, 'product_discount', true);
                        $rating = get_post_meta($pid, 'product_rating', true) ?: "4.0";
                        ?>
                        <div class="product-card">
                            <div class="product-image">
                                <?php if (has_post_thumbnail()) : the_post_thumbnail('medium'); else : ?>
                                    <div class="placeholder-img"></div>
                                <?php endif; ?>
                            </div>
                            <h3><?php the_title(); ?></h3>
                            <div class="product-rating">
                                <?php for($i=1; $i<=5; $i++): 
                                    $fill = ($i <= floor($rating)) ? '#FFC633' : 'none';
                                ?>
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="<?php echo $fill; ?>" stroke="#FFC633" stroke-width="2"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87L18.18 21 12 17.27 5.82 21 7 14.14l-5-4.87 6.91-1.01L12 2z"/></svg>
                                <?php endfor; ?>
                                <span class="rating-val"><?php echo $rating; ?>/5</span>
                            </div>
                            <div class="product-price">
                                $<?php echo esc_html($price); ?>
                                <?php if($old_price): ?>
                                    <span class="old-price">$<?php echo esc_html($old_price); ?></span>
                                <?php endif; ?>
                                <?php if($discount): ?>
                                    <span class="discount">-<?php echo esc_html($discount); ?>%</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endwhile;
                    wp_reset_postdata();
                endif; ?>
            </div>
            <div class="view-all-container">
                <a href="#" class="view-all-btn">View All</a>
            </div>
        </div>
    </section>

    <!-- Browse By Dress Style -->
    <section class="dress-style">
        <h2 class="section-title">Browse By Dress Style</h2>
        <div class="styles-grid">
            <?php 
            if( have_rows('dress_styles') ):
                while( have_rows('dress_styles') ) : the_row();
                    $name = get_sub_field('style_name');
                    $image = get_sub_field('style_image');
                    ?>
                    <div class="style-card">
                        <img src="<?php echo esc_url($image); ?>" alt="<?php echo esc_attr($name); ?>">
                    </div>
                <?php endwhile;
            else: ?>
                <div class="style-card">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/casual-v2.png" alt="Casual">
                </div>
                <div class="style-card">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/formal-v2.png" alt="Formal">
                </div>
                <div class="style-card">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/party-v2.png" alt="Party">
                </div>
                <div class="style-card">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/gym-v2.png" alt="Gym">
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Testimonials -->
    <section class="testimonials">
        <div class="testi-header">
            <h2 class="testi-title">Our Happy Customers</h2>
            <div class="testi-arrows">
                <div class="testi-arrow"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M19 12H5M5 12L12 19M5 12L12 5" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></div>
                <div class="testi-arrow"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M5 12H19M19 12L12 5M19 12L12 19" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></div>
            </div>
        </div>
        <div class="testi-list">
            <?php 
            if( have_rows('testimonials') ):
                while( have_rows('testimonials') ) : the_row();
                    $name = get_sub_field('name');
                    $rating = get_sub_field('rating');
                    $content = get_sub_field('content');
                    $verified = get_sub_field('verified');
                    ?>
                    <div class="testi-card">
                        <div class="testi-stars">
                            <?php for($i=1; $i<=5; $i++) echo ($i <= $rating) ? '★' : '☆'; ?>
                        </div>
                        <div class="testi-name">
                            <?php echo esc_html($name); ?>
                            <?php if($verified): ?><svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M10 0C4.48 0 0 4.48 0 10C0 15.52 4.48 20 10 20C15.52 20 20 15.52 20 10C20 4.48 15.52 0 10 0ZM8 15L3 10L4.41 8.59L8 12.17L15.59 4.58L17 6L8 15Z" fill="#01AB31"/></svg><?php endif; ?>
                        </div>
                        <p class="testi-content">"<?php echo esc_html($content); ?>"</p>
                    </div>
                <?php endwhile;
            else: ?>
                <div class="testi-card">
                    <div class="testi-stars">★★★★★</div>
                    <div class="testi-name">Sarah M. <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M10 0C4.48 0 0 4.48 0 10C0 15.52 4.48 20 10 20C15.52 20 20 15.52 20 10C20 4.48 15.52 0 10 0ZM8 15L3 10L4.41 8.59L8 12.17L15.59 4.58L17 6L8 15Z" fill="#01AB31"/></svg></div>
                    <p class="testi-content">"I'm blown away by the quality and style of the clothes I received from Shop.co. From casual wear to elegant dresses, every piece I've bought has exceeded my expectations."</p>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Newsletter -->
    <section class="newsletter-wrapper">
        <div class="newsletter">
            <h2 class="section-title" style="color:#fff; text-align:left; margin:0 0 20px;">STAY UP TO DATE ABOUT OUR LATEST OFFERS</h2>
            <div class="newsletter-form">
                <div class="input-with-icon">
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg" style="left:20px"><path d="M17.5 4.375H2.5C2.15482 4.375 1.875 4.65482 1.875 5V15C1.875 15.3452 2.15482 15.625 2.5 15.625H17.5C17.8452 15.625 18.125 15.3452 18.125 15V5C18.125 4.65482 17.8452 4.375 17.5 4.375Z" stroke="rgba(0,0,0,0.4)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M18.125 5L10 10.625L1.875 5" stroke="rgba(0,0,0,0.4)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    <input type="email" placeholder="Enter your email address">
                </div>
                <a href="#" class="btn-subscribe">Subscribe to Newsletter</a>
            </div>
        </div>
    </section>
</main>

<?php get_footer(); ?>
