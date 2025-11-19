<?php
/**
 * Template Name: Testimonials Template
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
        <div class="inner-hero-img" style="background-image: url(<?php echo esc_url($banner_image); ?>">            
            <div class="inner-hero-content">
                <h1 class="wow fadeInUp">Stories That Speak for Themselves</h1>                    
            </div>
        </div>
    </div>
</section>

<?php
$args = array(
    'post_type'      => 'testimonial',
    'posts_per_page' => 8,
    'orderby'        => 'date', 
    'order'          => 'ASC'
);
$query = new WP_Query($args);
if ($query->have_posts()) : ?>
    <section class="testimonials-page-section">
        <div class="container-fluid">
            <h2>Feedback That <br/> Inspires Us</h2>
            <p>Our clients are at the heart of everything we design. Here’s what they have to say about their experience with Inspired Spaces from the first sketch to the final reveal.</p>
            <div class="review-list">    
                <?php while ($query->have_posts()) : $query->the_post(); ?>
                <div class="review-list-item">
                    <div class="review-image">
                        <img src="<?php echo get_the_post_thumbnail_url(); ?>" alt="icon">
                    </div>
                    <div class="review-content">
                        <p><?php the_content(); ?></p>
                        <div class="testimonial-author">— <?php the_title(); ?></div>
                        <div class="testimonial-location"><?php the_excerpt(); ?></div>
                    </div>
                </div>                                
                <?php endwhile; wp_reset_postdata(); ?>
            </div>            
        </div>
    </section>
<?php endif; ?>
<?php
get_footer();
?>