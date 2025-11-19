<?php
/**
 * Template Name: About Template
 * Template Post Type: post, page
 *
 * @package WordPress
 * @subpackage Twenty_Twenty
 * @since Twenty Twenty 1.0
 */

get_header();
$banner_image = get_field('banner_bg_image') ?: get_the_post_thumbnail_url(get_the_ID(), 'full');
if (!$banner_image) {
    $banner_image = get_template_directory_uri() . '/assets/images/about-banner.jpg'; 
}
?>

<section class="inner-hero-section">
    <div class="container-fluid">
        <div class="inner-hero-img" style="background-image: url(<?php echo esc_url($banner_image); ?>);">            
            <div class="inner-hero-content">
                <h1 class="wow fadeInUp">Designing Spaces That Reflect You</h1>                    
            </div>
        </div>
    </div>
</section>


 <!-- About Us -->

<section class="about-page-section">
    <div class="container-fluid">
        <h2>about us</h2>
        <div class="row about-page-text">
            <div class="col-lg-4 col-md-4">
                <div class="about-page-img">
                    <img src="<?php echo esc_html(get_field('about_image')); ?>" alt="">
                </div>
            </div>
            <div class="col-lg-8 col-md-8">
                <div class="about-page-content">
                    <p><?php echo esc_html(get_field('about_details')); ?></p>
                </div>
            </div>
        </div>
        <div class="counter-section">
            <div class="stats-grid">
                <div class="stat-item">
                    <div class="stat-number"><span class="counter"><?php echo esc_html(get_field('years_of_design_expertise')); ?></span>+</div>
                    <div class="stat-label">Years of<br/> Expertise</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number"><span class="counter"><?php echo esc_html(get_field('projects_completed')); ?></span>+</div>
                    <div class="stat-label">Projects <br/> Completed</div>
                </div> 
                <div class="stat-item">
                    <div class="stat-number"><span class="counter"><?php echo esc_html(get_field('cities_served')); ?></span>+</div>
                    <div class="stat-label">cities <br/> served</div>
                </div>                   
                <div class="stat-item">
                    <div class="stat-number"><span class="counter"><?php echo esc_html(get_field('client_satisfaction_rate')); ?></span>%</div>
                    <div class="stat-label">Client Satisfaction <br/> Rate</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number"><span class="counter"><?php echo esc_html(get_field('genuine_products')); ?></span>%</div>
                    <div class="stat-label">Genuine <br/> Products</div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
$args = array(
    'post_type'      => 'believes',
    'posts_per_page' => 6,
    'orderby'        => 'date', 
    'order'          => 'ASC'
);
$query = new WP_Query($args);
if ($query->have_posts()) : ?> 
<section class="what-believe">
    <div class="container-fluid">
        <h2>What We Believe</h2>
        <p>At Future Nest, we believe that interior design is more than just decor it’s about how a space feels, flows, and functions.
<br/> Our work is guided by a few simple principles:</p>
        <div class="believe-items">   
        <?php while ($query->have_posts()) : $query->the_post(); ?> 
            <div class="believe-item-wrap">            
                <div class="believe-item">
                    <div class="believe-icon"><img src="<?php echo get_the_post_thumbnail_url(); ?>" alt="icon"></div>
                    <h4><?php the_title(); ?></h4>
                    <?php the_content(); ?>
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