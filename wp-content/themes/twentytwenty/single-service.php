<?php
get_header();
?>

<section class="blog-details-section">
    <div class="container-fluid">
        <div class="blog-details">
            <div class="blog-details-img">
                <?php
                $acf_image_url = get_field('service_detail_page_image');
                if (!empty($acf_image_url)) :
                ?>
                    <img src="<?php echo esc_url($acf_image_url); ?>" alt="Service Image">
                <?php elseif (has_post_thumbnail()) : ?>
                    <?php the_post_thumbnail('medium_large'); ?>
                <?php else : ?>
                    <img src="<?php echo get_template_directory_uri(); ?>/images/default-blog.jpg" alt="No Image">
                <?php endif; ?>
            </div>
            <h3><?php the_title(); ?></h3>
            <?php the_content(); ?>
        </div>
    </div>
</section>
<?php
get_footer();
?>