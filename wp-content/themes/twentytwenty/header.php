<?php
/**
 * Header file for the Techmark theme.
 *
 * @package WordPress
 * @subpackage Zigmus_International
 */
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">    
    <meta name="description" content="<?php bloginfo('description'); ?>">

    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>

    <!-- Preloader Start -->
    <div class="preloader">
        <div class="loading-container">
            <div class="loading"></div>
            <div id="loading-icon"></div>
        </div>
    </div> 
    <!-- Preloader End -->

    <div class="wrapper">
        <!-- header -->
        <header class="main-header  <?php if (!is_front_page()) echo 'inner-header'; ?>">
            <div class="header-sticky">
                <div class="container-fluid">
                    <nav class="navbar navbar-expand-lg outer-menu">
                        <a class="navbar-brand logo" href="<?php echo esc_url(home_url('/')); ?>">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/logo.svg" alt="Logo">
                        </a>
                        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                            data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false"
                            aria-label="Toggle navigation">
                            <span class="menu-lines"><span></span></span>
                        </button>

                        <div class="collapse navbar-collapse main-menu" id="navbarSupportedContent">
							<?php
                            wp_nav_menu(array(
                                'theme_location'  => 'header-menu',
                                'menu_class'      => 'navbar-nav mr-auto',
                                'container'       => false,
                                'items_wrap'      => '<ul id="menu" class="%2$s">
                                                        <li class="menu-logo">
                                                            <a href="'.home_url().'">
                                                                <img src="'.get_template_directory_uri().'/assets/images/logo.svg" alt="Logo" width="180px">
                                                            </a>
                                                        </li>
                                                        %3$s
                                                      </ul>'
                            ));
                            ?>
                            <div class="contact-now-box d-inline-flex">
                                <a href="#" data-bs-toggle="modal" data-bs-target="#freeestimate" class="common-btn">get a quote</a>
                            </div>
                            <button class="close-mobile-menu"><i class="fa-solid fa-xmark"></i></button>
                        </div>
                    </nav>    
                </div>                
            </div>
        </header>
