<?php
/**
 * Template Name: Contact Template
 * Template Post Type: post, page
 *
 * @package WordPress
 * @subpackage Twenty_Twenty
 * @since Twenty Twenty 1.0
 */

get_header();
?>


<section class="contact-section contact-page-section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-5 contact-img">
                    <img src="<?php echo get_the_post_thumbnail_url(); ?>" alt="Contact Us" class="contact-image" />
                    <div class="contact-info">
                        <h2>Contact Info</h2>
                        <p><span>Address:</span> <span><?php echo esc_html(get_field('contact_address')); ?></span></p>
                        <p><span>Phone: </span><span><a href="tel:<?php echo esc_html(get_field('contact_phone')); ?>"><?php echo esc_html(get_field('contact_phone')); ?></a> <br/>
                        <p><span>Email:</span> <span><a href="mailto:<?php echo esc_html(get_field('contact_email')); ?>"><?php echo esc_html(get_field('contact_email')); ?></a></span></p>
                    </div>
                    <div class="social-icon">
                        <p>Follow On</p>
                        <ul>
                            <li><a target="_blank" href="<?php echo esc_html(get_field('instagram')); ?>"><i class="fa-brands fa-instagram"></i></a></li>
                            <li><a target="_blank" href="<?php echo esc_html(get_field('facebook')); ?>"><i class="fa-brands fa-square-facebook"></i></a></li>
                            <li><a target="_blank" href="<?php echo esc_html(get_field('linked_in')); ?>"><i class="fa-brands fa-linkedin"></i></a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="contact-content">
                        <h2 class="contact-title">Let's Bring Your Space to Life</h2>
                        <p class="contact-description">Have a project in mind or just want to say hello? Fill out the form and our team will get back to you shortly.</p>
                        <?php echo do_shortcode('[contact-form-7 id="396ac6b" title="Contact form 1"]'); ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <div class="map">
        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3925.889514571189!2d76.35470380957722!3d10.270485368281811!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3b08034eeb96b091%3A0x8d3d31cf731afeff!2sFuture%20Nest!5e0!3m2!1sen!2sin!4v1761895325298!5m2!1sen!2sin" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>        
    </div>    
<?php
get_footer();
?>