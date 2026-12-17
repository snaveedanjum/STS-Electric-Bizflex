<?php
/**
 * File: offeers.php
 * Template Name: Contact Us Template Page
 * Purpose: Default page template for BizFlex theme
 * Theme: BizFlex
 * Author: Your Name
 */

if ( ! defined( 'ABSPATH' ) ) exit;

get_header();

$post_id = get_the_ID();
$banner_image = get_field('banner_image', $post_id);
?>
<section class="bf-banner-inner" style="background-image: url('<?php echo $banner_image; ?>');">
    <div class="bf-background-overlay"></div>
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h1>Let's Get In Touch</h1>
                <div class="bf-banner-logos ">
                    <div>
                        <img src="<?php echo get_bizflex_image('site-ratings.svg'); ?>" width="190" height="63" alt="Site Ratings">
                    </div>
                    <div>
                        <img src="<?php echo get_bizflex_image('google-guaranteed.svg'); ?>" width="190" height="63" alt="Guaranteed logo">
                    </div>
                    <div>
                        <img src="<?php echo get_bizflex_image('emergency-contact.svg'); ?>" width="190" height="63" alt="24/7 Service Contact">
                    </div>
                </div>
            </div>
            
        </div>
    </div>
</section>
<section class="bf-breadcrumbs">
    <div class="container">
        <?php if ( function_exists( 'bcn_display' ) ) {
            bcn_display();
        } ?>
    </div>
</section>
<main>
    <section class="bf-sec-space bg-gray bf-main-content">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="bf-forminator-form">
                        <div class="bf-form-header bf-form-title">
                            <h2><span style="color:var(--bf-text-color);">Do you need help with</span> Electrical Services?</h2>
                        </div>
                        <?php echo do_shortcode('[forminator_form id="382"]'); ?>
                        <div class="bf-recaptcha-branding" style="color:var(--bf-text-color);">
                            <p>This site is protected by reCAPTCHA and the Google <a href="https://policies.google.com/privacy">Privacy Policy</a> and <a href="https://policies.google.com/terms">Terms of Service</a> apply.</p>
                        </div>
                    </div>
                </div>                
            </div>
        </div>
    </section>

    <?php echo do_shortcode('[homepage_live_preview]');?>
    
    <?php get_template_part('template-parts/content', 'reviews');?>
    <?php get_template_part('template-parts/content', 'markets-we-serve');?>
    <?php get_template_part('template-parts/content', 'commitment');?>
    
</main>

<?php get_footer(); ?>