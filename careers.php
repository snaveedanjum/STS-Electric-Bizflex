<?php
/**
 * File: careers.php
 * Template Name: Careers Template Page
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
                <h1>Career Opportunities</h1>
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
    <section class="bf-sec-space">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <div class="bf-main-content">
                        <?php echo apply_filters( 'the_content', get_the_content() ); ?>
                        <div class="bf-iframe">
                            <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d380054.0581612968!2d-87.652883!3d41.910654!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x880fd323f62b56ad%3A0xf973031b9b1b553b!2s939%20W%20North%20Ave%2C%20Chicago%2C%20IL%2060642!5e0!3m2!1sen!2sus!4v1764955886858!5m2!1sen!2sus"  style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="939 W North Ave Chicago" aria-label="939 W North Ave Chicago"></iframe>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="bf-forminator-form">
                        <div class="bf-form-header">
                            <h3><span style="color:var(--bf-text-color);">Apply</span> Here!</h3>
                        </div>
                        <?php echo do_shortcode('[forminator_form id="410"]'); ?>
                        <div class="bf-recaptcha-branding" style="color:var(--bf-text-color);">
                            <p>This site is protected by reCAPTCHA and the Google <a href="https://policies.google.com/privacy">Privacy Policy</a> and <a href="https://policies.google.com/terms">Terms of Service</a> apply.</p>
                        </div>
                    </div>
                </div>                
            </div>
        </div>
    </section>
    <?php get_template_part('template-parts/content', 'reviews');?>
    <?php get_template_part('template-parts/content', 'markets-we-serve');?>
    <?php get_template_part('template-parts/content', 'commitment');?>
</main>

<?php get_footer(); ?>