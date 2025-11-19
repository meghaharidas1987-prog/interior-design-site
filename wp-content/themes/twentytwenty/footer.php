<?php
/**
 * The template for displaying the footer
 *
 * Contains the opening of the #site-footer div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package WordPress
 * @subpackage Twenty_Twenty
 * @since Twenty Twenty 1.0
 */

?>
 <!-- Footer -->
    <footer class="footer">
        <div class="footer-content">
            <div class="row">
                <div class="footer-section col-md-3">
                    <h4 class="footer-title">Quick Links</h4>
                     <?php
                        wp_nav_menu(array(
                            'theme_location' => 'footer-menu',
                            'container'      => 'nav',
                            'container_class'=> false,
                            'menu_class'     => '',
                            'fallback_cb'    => false, 
                        ));
                        ?>
                </div>
                <div class="footer-section col-md-3">
                    <h4 class="footer-title">Support</h4>
                     <?php
                        wp_nav_menu(array(
                            'theme_location' => 'service-menu',
                            'container'      => 'nav',
                            'container_class'=> false,
                            'menu_class'     => '',
                            'fallback_cb'    => false, 
                        ));
                        ?>
                </div>
                <div class="footer-section col-md-3">
                    <h4 class="footer-title">Contact</h4>
                    <span class="footer-link">FUTURE NEST Builders and Interiors opposite St Antony's Shrine Koratty, kerala</span>
                    <span class="footer-link"><a href="mailto:futurenest.in@gmail.com">futurenest.in@gmail.com</a></span>
                    <span class="footer-link"><a href="tel:+919188635580">+91 9188635580</a></span>
                </div>
                <div class="col-md-3 footer-logo">
                    <a href="<?php echo esc_url(home_url('/')); ?>"><img src="<?php echo get_template_directory_uri(); ?>/assets/images/logo.svg" alt="Logo" class="footer-brand-logo" /></a>
                    <div class="social-icon">
                        <ul>
                            <li><a target="_blank" href="https://wa.me/919188635580"><i class="fa-brands fa-whatsapp"></i></a></li>
                            <li><a target="_blank" href="http://instagram.com/"><i class="fa-brands fa-instagram"></i></a></li>
                            <li><a target="_blank" href="http://facebook.com/"><i class="fa-brands fa-square-facebook"></i></a></li>
                            <li><a target="_blank" href="http://linkedin.com/"><i class="fa-brands fa-linkedin"></i></a></li>                            
                        </ul>
                    </div>
                </div>                
            </div>
            <div class="footer-copyright">
                <div class="row">
                    <div class="col-md-6">
                        FUTURENEST © 2025  All Rights Reserved.
                    </div>
                    <div class="col-md-6">
                        <p class="designed">Designed By <a href="http://puebloshades.com/"><img src="<?php echo get_template_directory_uri(); ?>/assets/images/pueblo-logo.svg" alt="puebloshades logo"></a></p>
                    </div>
                </div>
            </div>
        </div>
    </footer>
</div>    
	
<div class="floatingdiv">
    <a target="_blank" href="https://wa.me/919188635580" class="floatingwhatsapp"> <img src="<?php echo get_template_directory_uri(); ?>/assets/images/whatsapp.svg" alt=""> </a>
    <a target="_blank" href="tel:919188635580" class="floatingcall"><img src="<?php echo get_template_directory_uri(); ?>/assets/images/phone.svg" alt=""></a>
</div> 
    <div class="modal fade jobPopup" id="freeestimate" tabindex="-1" aria-labelledby="exampleModalLabel" aria-modal="true" role="dialog">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="modal-title" id="exampleModalLabel"> Get in touch with us</div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Please fill out the enquiry below and we will get back to you as soon as possible </p>
                    <?php echo do_shortcode('[contact-form-7 id="2274ffa" title="Get A Quote"]'); ?>
                </div>
            </div>
        </div>
    </div>
	<?php wp_footer(); ?>	    
</body>

</html>