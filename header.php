<?php
/**
 * File: header.php
 * Purpose: Theme header for BizFlex
 * Theme: BizFlex
 * Author: Naveed Anjum
 */

if( !defined( 'ABSPATH' ) ) exit;
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
    <header class="bf-header sticky-top">
        <nav class="navbar navbar-expand-lg navbar-light">
            <div class="bf-header-mob">
                <!-- Logo -->
                <a class="bf-logo navbar-brand  " href="<?php echo get_bizflex_home_url(); ?>" aria-label="STS Logo">
                    <img src="<?php echo get_bizflex_image( 'sts-electric-logo.svg' ); ?>" width="70" height="55" alt="STS Electric Logo">
                </a>
                <div class="bf-buttons d-flex d-md-none f gap-3 ">
                    <a class="bf-btn bf-secondary-btn d-flex align-items-center gap-2 open-bizflex-lightbox" aria-label="Schedule Now" href="#" data-lightbox="lightbox-schedule-form">
                        <?php echo get_sop_icon( 'calendar', 16, '#ffffff' ); ?>
                        <span>Schedule Now</span>
                    </a>
                    <a class="bf-btn bf-primary-btn d-flex align-items-center gap-2" href="tel:7737211111" aria-label="Call Us Now">
                        <?php echo get_sop_icon( 'phone-call', 16, '#ffffff' ); ?>
                    </a>
                </div>
                <!-- Hamburger -->
                <button class="navbar-toggler  position-absolute " type="button"
                data-bs-toggle="offcanvas"
                data-bs-target="#mobileMenu"
                aria-label="Menu Toggle Button"
                aria-controls="mobileMenu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <!-- Offcanvas Menu -->
            <div class="offcanvas offcanvas-start d-md-none" id="mobileMenu">
                <div class="offcanvas-header">
                    <a class="bf-logo navbar-brand  " href="<?php echo get_bizflex_home_url(); ?>" aria-label="STS Logo">
                        <img src="<?php echo get_bizflex_image( 'sts-electric-logo.svg' ); ?>" width="70" height="55" alt="STS Electric Logo">
                    </a>
                    <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                </div>
                <div class="offcanvas-body">
                    <div class="menu-mobile-menu-container">
                        <?php bizflex_main_menu(); ?>
                    </div>
                </div>
            </div>
            
            <div class="bf-buttons d-none d-flex flex-column gap-3 ">
                <a class="bf-btn bf-secondary-btn d-flex align-items-center gap-2 open-bizflex-lightbox" aria-label="Schedule Now" href="#" data-lightbox="lightbox-schedule-form">
                    <?php echo get_sop_icon( 'calendar', 16, '#ffffff' ); ?>
                    <span>Schedule Now</span>
                </a>
                <a class="bf-btn bf-primary-btn d-flex align-items-center gap-2" href="tel:7737211111" aria-label="Call Us Now">
                    <?php echo get_sop_icon( 'phone-call', 16, '#ffffff' ); ?>
                    <span>(773) 721-1111</span>
                </a>
            </div>
        </div>
        <!-- Desktop Menu (Normal Navbar) -->
        <div class="collapse navbar-collapse d-none d-lg-flex">
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <?php bizflex_main_menu(); ?>
            </div>
            <div class="bf-buttons   d-flex align-items-center gap-3">
                <a class="bf-btn bf-secondary-btn d-flex align-items-center gap-2 open-bizflex-lightbox" aria-label="Schedule Now" href="#" data-lightbox="lightbox-schedule-form">
                    <?php echo get_sop_icon( 'calendar', 16, '#ffffff' ); ?>
                    <span>Schedule Now</span>
                </a>
                <a class="bf-btn bf-primary-btn d-flex align-items-center gap-2" href="tel:7737211111" aria-label="Call Us Now">
                    <?php echo get_sop_icon( 'phone-call', 16, '#ffffff' ); ?>
                    <span>(773) 721-1111</span>
                </a>
            </div>
        </div>
    </nav>
</header>
