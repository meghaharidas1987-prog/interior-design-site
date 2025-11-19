<?php
/**
 * Template Name: Service Template
 * Template Post Type: post, page
 *
 * @package WordPress
 * @subpackage Twenty_Twenty
 * @since Twenty Twenty 1.0
 */

get_header();
$banner_image = get_field('banner_bg_image') ?: get_the_post_thumbnail_url(get_the_ID(), 'full');
if (!$banner_image) {
    $banner_image = get_template_directory_uri() . '/assets/images/service-banner.jpg'; 
}
?>

<section class="inner-hero-section service-hero">
    <div class="container-fluid">
        <div class="inner-hero-img" style="background-image: url(<?php echo esc_url($banner_image); ?>);">            
            <div class="inner-hero-content">
                <h1 class="wow fadeInUp"> Design Services Tailored to Your Space</h1>                    
            </div>
        </div>
    </div>
</section>

<?php
$args = array(
    'post_type'      => 'service',
    'posts_per_page' => 8,
    'orderby'        => 'date', 
    'order'          => 'ASC'
);
$query = new WP_Query($args);
if ($query->have_posts()) : ?>
    <section class="service-page-section">
        <div class="container-fluid">
            <h2>our Services</h2>
            <p>We offer a full suite of design solutions—from concept to completion—to transform homes and commercial spaces with creativity and care.</p>
            <div class="service-list">    
                <?php while ($query->have_posts()) : $query->the_post(); ?>
                    <div class="service-list-item">
                        <a href="<?php the_permalink(); ?>">
                        <div class="service-image">
                            <img src="<?php echo get_the_post_thumbnail_url(); ?>" alt="service image">
                        </div>
                        <div class="service-title"><h4><?php the_title(); ?></h4></div>
                        </a>
                    </div>                    
                <?php endwhile; wp_reset_postdata(); ?>
            </div>
            <div class="custom-services">                
                <div class="custom-service-image">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/custom-service-img.webp" alt="service image">
                </div>
                <div class="custom-service-content">
                    <h3>custom Services</h3>
                    <p>Didn't see what you need? We'll tailor your space to match your style, preferences, and budget—just the way you want it.</p>
                    <a href="#" data-bs-toggle="modal" data-bs-target="#freeestimate"  class="common-btn">get a free consultaion <img src="<?php echo get_template_directory_uri(); ?>/assets/images/arrow-right.svg" alt=""></a>
                </div>
            </div>
        </div>
    </section>
<?php endif; ?>
<?php
get_footer();
?>