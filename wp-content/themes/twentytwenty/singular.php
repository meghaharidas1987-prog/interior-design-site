<?php
/**
 * The template for displaying single posts and pages.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package WordPress
 * @subpackage Twenty_Twenty
 * @since Twenty Twenty 1.0
 */

get_header();
?>

<section class="blog-details-section">
        <div class="container-fluid">
            <div class="blog-details">
                <div class="blog-details-img">
                    <?php if (has_post_thumbnail()) : ?>
                        <?php the_post_thumbnail('medium_large'); ?>
                    <?php else : ?>
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/default-blog.jpg" alt="No Image">
                    <?php endif; ?>
                </div>
                <h3><?php the_title(); ?></h3>
                <?php the_content(); ?>
            </div>
        </div>
    </section>


<?php
get_footer();
