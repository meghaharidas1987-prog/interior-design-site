<?php
/**
 * Template Name: Home Template
 * Template Post Type: post, page
 *
 * @package WordPress
 * @subpackage Twenty_Twenty
 * @since Twenty Twenty 1.0
 */

get_header();
?>

    <section class="hero-section">
        <div class="hero-image" style="background-image: url(<?php echo esc_html(get_field('hero_image')); ?>);">
            <div class="container-fluid">
                <div class="hero-content">
                    <h1 class="wow fadeInUp"><?php echo esc_html(get_field('hero_title')); ?></h1>
                    <p class="wow fadeInUp" data-wow-delay="0.2s"><?php echo esc_html(get_field('hero_text')); ?></p>
                    <div class="btn-wrap">
                        <a href="#" data-bs-toggle="modal" data-bs-target="#freeestimate" class="common-btn wow fadeInUp">get a quote</a>
                        <a href="<?php echo site_url('/gallery-page/'); ?>" class="common-btn border-btn wow fadeInUp" data-wow-delay="0.4s">View Our Works</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->

    <section class="about-section">
        <div class="container-fluid">
            <h2 class="about-title">About Us</h2>
            <div class="about-content">
                <div class="about-text wow fadeInLeft">
                    <h2 class="about-heading"><?php echo esc_html(get_field('about_title')); ?></h2>
                    <div class="about-stats wow fadeInRight">
                        <div class="stats-container">
                            <div class="stats-grid">
                                <div class="stat-item">
                                    <div class="stat-number"><span class="counter"><?php echo esc_html(get_field('years_of_expertise')); ?></span>+</div>
                                    <div class="stat-label">Years of Expertise</div>
                                </div>
                                <div class="stat-item">
                                    <div class="stat-number"><span class="counter"><?php echo esc_html(get_field('projects_completed')); ?></span>K+</div>
                                    <div class="stat-label">Projects Completed</div>
                                </div>
                                <div class="stat-item">
                                    <div class="stat-number"><span class="counter"><?php echo esc_html(get_field('genuine_products')); ?></span>%</div>
                                    <div class="stat-label">Genuine Products</div>
                                </div>
                                <div class="stat-item">
                                    <div class="stat-number"><span class="counter"><?php echo esc_html(get_field('client_satisfaction_rate')); ?></span>%</div>
                                    <div class="stat-label">Client Satisfaction Rate</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>                
                 <div class="d-flex about-image">
                    <img src="<?php echo esc_html(get_field('about_image')); ?>" alt="about image" class="about-img">
                    <img src="<?php echo esc_html(get_field('about_logo')); ?>" alt="about-logo" class="about-logo">
                </div>
            </div>
        </div>
    </section>

    <?php
$args = array(
    'post_type'      => 'service',
    'posts_per_page' =>6,
    'orderby'        => 'date', 
    'order'          => 'ASC'
);
$query = new WP_Query($args);
if ($query->have_posts()) : ?>
     <section class="services-section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-6">
                     <div class="services-image wow fadeInLeft ">
                        <img src="<?php echo esc_html(get_field('service_image')); ?>" alt="Interior Design Service">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="services-content  wow fadeInRight">
                        <h2>Our Services</h2>
                        <p><?php echo esc_html(get_field('service_text')); ?></p>
                        <ul class="services-list">
                             <?php while ($query->have_posts()) : $query->the_post(); ?>
                            <li class="service-item">
                                <div class="service-icon">
                                   <a href="<?php the_permalink(); ?>"> <img src="<?php echo esc_html(get_field('service_icon')); ?>" alt="Residential Icon" /></a>
                                </div>
                                <a href="<?php the_permalink(); ?>"><span><?php the_title(); ?></span></a>
                            </li>
                        <?php endwhile; wp_reset_postdata(); ?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
<?php endif; ?>

<?php
$args = array(
    'post_type'      => 'portfolio',
    'posts_per_page' => 15,
    'orderby'        => 'date', 
    'order'          => 'ASC'
);
$query = new WP_Query($args);
if ($query->have_posts()) : ?>
     <section class="gallery">
        <div class="container-fluid">
            <h2>Style Categories</h2>
            <p>Explore a curated range of interior design styles—from clean minimalism to bold luxury, Find the aesthetic that speaks to you.</p>
        </div>
        <div class="gallery-carousel-box">
            <div class="gallery-scrolling-content">
                <?php while ($query->have_posts()) : $query->the_post(); ?>
                <div class="gallery-image">
                    <figure class="image-overlay">
                        <img src="<?php echo get_the_post_thumbnail_url(); ?>" alt="">
                    </figure>
                    <h3><?php the_title(); ?></h3>
                </div>
                <?php endwhile; wp_reset_postdata(); ?>
            </div>
        </div>
    </section>
<?php endif; ?>

<!-- Portfolio Section -->
    <section class="portfolio-section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-7">
                    <div class="portfolio-images wow fadeInLeft">
                        <div class="portfolio-img-box-2">
                            <div class="portfolio-img-2">
                                <figure>
                                     <img src="<?php echo esc_html(get_field('spaces_image_1')); ?>" alt="portfolio image">
                                </figure>
                            </div>
                            <div class="portfolio-img-3">
                                <figure>
                                     <img src="<?php echo esc_html(get_field('spaces_image_2')); ?>" alt="portfolio image">
                                </figure>
                            </div>
                        </div>    
                        <div class="portfolio-img-box-1">
                            <div class="portfolio-img-1">
                            <figure>
                                <img src="<?php echo esc_html(get_field('spaces_image_3')); ?>" alt="portfolio image">
                            </figure>
                            </div>            
                        </div>                                            
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="portfolio-content  wow fadeInRight">
                        <h2 class="portfolio-title"><?php echo esc_html(get_field('spaces_title')); ?></h2>
                        <p class="portfolio-description"><?php echo esc_html(get_field('spaces_details')); ?></p>
                        <a href="<?php echo site_url('/gallery-page/'); ?>" class="common-btn">Explore Our Works</a>
                    </div>
                </div>
            </div>
        </div>        
    </section>
<?php
$args = array(
    'post_type'      => 'testimonial',
    'posts_per_page' => 6,
    'orderby'        => 'date',
    'order'          => 'DESC'
);
$query = new WP_Query($args);
if ($query->have_posts()) : ?>
  <!-- Testimonials -->
     <section class="testimonials  wow fadeInUp">
        <div class="container-fluid">
            <h2>Client Stories That Drive Us Forward</h2>
            <p>Our clients are at the heart of everything we design. Here’s what they have to say about their experience with NovaDesign from the first sketch to the final reveal.</p>
             <div class="slick-carousel testimonial-slider">
                <?php while ($query->have_posts()) : $query->the_post(); ?>
                <div class="testimonial-card">
                    <div class="testimonial-content">
                    <img src="<?php echo get_the_post_thumbnail_url(); ?>" alt="Client Project" class="testimonial-image" />
                    <div class="testimonial-text"><?php the_content(); ?></div>
                    <div class="testimonial-author">— <?php the_title(); ?></div>
                    <div class="testimonial-location"><?php the_excerpt(); ?></div>
                    </div>
                </div>
                <?php endwhile; wp_reset_postdata(); ?>                
            </div>
        </div>
     </section>   
<?php endif; ?>

<!-- Ads section -->

<section class="cta-section">
    <div class="container-fluid">
        <div class="cta-img wow fadeInUp" style="background-image: url(<?php echo esc_html(get_field('cta_image')); ?>);">
            <div class="cta-content">
                <h2><?php echo esc_html(get_field('cta_title')); ?></h2>
                <p><?php echo esc_html(get_field('cta_text')); ?></p>
                <a href="tel:+919188635580" class="common-btn">Talk to us Now</a>
            </div>
        </div>
    </div>
</section>

  <!-- Contact Section -->
    <section class="contact-section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-5 contact-img">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/contact-img.jpg" alt="Contact Us" class="contact-image" />
                </div>
                <div class="col-lg-7">
                    <div class="contact-content">
                        <h2 class="contact-title">Your Dream Space Is One Message Away</h2>
                        <p class="contact-description">Have a project in mind or just want to say hello? Fill out the form and our team will get back to you shortly.</p>
                            <?php echo do_shortcode('[contact-form-7 id="396ac6b" title="Contact form 1"]'); ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

<?php
get_footer();
?>
