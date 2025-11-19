<?php
/**
 * Template Name: Glallery Page Template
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


<?php
$args = array(
    'post_type'      => 'gallery',
    'posts_per_page' => 20,
    'orderby'        => 'date', 
    'order'          => 'ASC'
);
$query = new WP_Query($args);
if ($query->have_posts()) : ?>
     <section class="testimonials-page-section gallery-page-section">
        <div class="container-fluid">
            <h3>exlpore our gallery</h3>
            <p>Browse our curated collection of interiors—from cozy homes to vibrant commercial spaces. Each project tells a unique design story.</p>
            <div class="gallery-list gallery-row"> 
                 <?php while ($query->have_posts()) : $query->the_post(); ?>
                <figure class="gallery-list-item">
                    <a href="<?php echo get_the_post_thumbnail_url(); ?>"><img src="<?php echo get_the_post_thumbnail_url(); ?>" alt="gallery"></a>
                </figure>
               <?php endwhile; wp_reset_postdata(); ?> 
            </div>    
        </div>
    </section>
<?php endif; ?>
<?php
get_footer();
?>