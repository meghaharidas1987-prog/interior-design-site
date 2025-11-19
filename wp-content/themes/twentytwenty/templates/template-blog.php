<?php
/**
 * Template Name: Blog Template
 * Template Post Type: post, page
 *
 * @package WordPress
 * @subpackage Twenty_Twenty
 * @since Twenty Twenty 1.0
 */

get_header();
$banner_image = get_field('banner_bg_image') ?: get_the_post_thumbnail_url(get_the_ID(), 'full');
if (!$banner_image) {
    $banner_image = get_template_directory_uri() . '/assets/images/blog-banner.jpg'; 
}
?>

<section class="inner-hero-section service-hero">
    <div class="container-fluid">
        <div class="inner-hero-img" style="background-image: url(<?php echo esc_url($banner_image); ?>);">            
            <div class="inner-hero-content">
                <h1 class="wow fadeInUp"> From Concept to Creation</h1>                    
            </div>
        </div>
    </div>
</section>

<section class="service-page-section">
    <div class="container-fluid">
        <h2>Design Stories & Ideas</h2>
        <p>Explore our thoughts on interiors, styling tips, project stories, and everything in between.</p>
        <div class="blog-list row">
            <?php
            // Query latest 6 posts
            $args = array(
                'post_type' => 'post',
                'posts_per_page' => 6,
            );
            $blog_query = new WP_Query($args);

            if ($blog_query->have_posts()) :
                while ($blog_query->have_posts()) : $blog_query->the_post();
            ?>
                    <div class="col-md-4">
                        <div class="blog-list-item">
                            <div class="blog-image">
                                <a href="<?php the_permalink(); ?>">
                                    <?php if (has_post_thumbnail()) : ?>
                                        <?php the_post_thumbnail('medium_large'); ?>
                                    <?php else : ?>
                                        <img src="<?php echo get_template_directory_uri(); ?>/images/default-blog.jpg" alt="No Image">
                                    <?php endif; ?>
                                    <span class="read-btn">3 min read</span>
                                </a>
                            </div>
                            <div class="blog-content">
                                <div class="category">
                                    <?php
                                    $category = get_the_category();
                                    if (!empty($category)) {
                                        echo esc_html($category[0]->name);
                                    }
                                    ?>
                                </div>
                                <span class="date"><?php echo get_the_date('F j, Y'); ?></span>
                                <h4><?php the_title(); ?></h4>
                                <a href="<?php the_permalink(); ?>" class="more-btn">Read More <i class="fa-solid fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
            <?php
                endwhile;
                wp_reset_postdata();
            else :
                echo '<p>No blog posts found.</p>';
            endif;
            ?>
        </div>
    </div>
</section>

<?php
get_footer();
?>