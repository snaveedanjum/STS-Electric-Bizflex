<?php
/**
 * File: footer.php
 * Purpose: Theme footer for BizFlex
 * Theme: BizFlex
 * Author: Naveed Anjum
 */

if( !defined( 'ABSPATH' ) ) exit;


$about_text = get_option( 'about-text' );
$address1 = get_option( 'address-1' );
$phone1 = get_option( 'phone-1' );

$address2 = get_option( 'address-2' );
$phone2 = get_option( 'phone-2' );

$address3 = get_option( 'address-3' );
$phone3 = get_option( 'phone-3' );
?>

<style>
    @media (min-width: 320px) and (max-width: 991px) {
        footer .bf-google-buttons {
            text-align: center;
            display: flex;
            margin-top: 20px;
        }
        footer .bf-google-buttons .bf-google-map-btn{
            margin-right: 20px;
        }

        footer .bf-google-buttons a{
            border: 1px solid #ffffff3d;
            border-radius: 5px;
            padding: 5px;
        }

    }
    @media (min-width: 992px) and (max-width: 1920px) {
        footer .bf-google-buttons{
            text-align: right;
        }
        footer .bf-google-buttons .bf-google-map-btn{
            margin-right: 20px;
        }
        footer .bf-google-buttons a{
            border: 1px solid #ffffff3d;
            border-radius: 5px;
            padding: 15px 15px 20px 15px;
        }
    }
    footer .footer-bottom p{
        max-width: 100%;
    }
</style>
<footer class="bf-sec-space-bottom">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-6">
                <h2>STS Electric</h2>
                <?php echo $about_text = !empty( $about_text ) ? '<p>' . esc_html( $about_text ) . '</p>' : ''; ?>
                <!--<h3>Follow Us</h3>-->
                <?php echo get_bizflex_social_media_icons(); ?>
                <h2>Contact Us</h2>
                <div class="row location">
                    <div class="col-md-6 col-lg-6 bf-footer-col">
                        <h3>Primary Office (24/7):</h3>
                        <?php if( !empty( $address1 ) ): ?>
                            <p><?php echo str_replace( '|', '<br>', esc_html( $address1 ) ); ?></p>
                        <?php endif; ?>

                        <?php if( !empty( $phone1 ) ): ?>
                            <a href="<?php echo esc_url( 'tel:' . $phone1 ); ?>">
                                <?php echo esc_html( $phone1 ); ?>
                            </a>
                        <?php endif; ?>
                    </div>
                    <!--<div class="col-md-6 col-lg-4 bf-footer-col">
                        <h3>Secondary Office:</h3>
                        <?php if( !empty( $address2 ) ): ?>
                            <p><?php echo str_replace( '|', '<br>', esc_html( $address2 ) ); ?></p>
                        <?php endif; ?>

                        <?php if( !empty( $phone2 ) ): ?>
                            <a href="<?php echo esc_url( 'tel:' . $phone2 ); ?>">
                                <?php echo esc_html( $phone2 ); ?>
                            </a>
                        <?php endif; ?>
                    </div> -->
                    <div class="col-md-6 col-lg-6 bf-footer-col">
                        <h3>Mailing & Billing Only:</h3>
                        <?php if( !empty( $address3 ) ): ?>
                            <p><?php echo str_replace( '|', '<br>', esc_html( $address3 ) ); ?></p>
                        <?php endif; ?>

                        <?php if( !empty( $phone3 ) ): ?>
                            <a href="<?php echo esc_url( 'tel:' . $phone3 ); ?>">
                                <?php echo esc_html( $phone3 ); ?>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3 bf-footer-services">
                <h2>Services</h2>
                <?php bizflex_footer_services(); ?>
            </div>
            <div class="col-md-12 col-lg-3">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2969.1709060419785!2d-87.65286270000001!3d41.91068459999999!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x880fb1dc8a0c2dbb%3A0x5ea77dda57402dea!2sSTS%20Electric!5e0!3m2!1sen!2sus!4v1765299624420!5m2!1sen!2sus"
                style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"
                title="939 W North Ave #746, Chicago, IL 60642"
                aria-label="939 W North Ave #746, Chicago"></iframe>
            </div>
        </div>
        <div class="footer-bottom">
            <div class="row">
                <div class="col-lg-6 col-md-12">
                    <?php do_action( 'bizflex_copyright', 'bizflex_copyright' ); ?>
                    <p>This site is protected by reCAPTCHA and the Google <a href="https://policies.google.com/privacy">Privacy Policy</a> and <a href="https://policies.google.com/terms">Terms of Service</a> apply.</p>
                </div>
                <div class="col-lg-6 col-md-12">
                    <div class="bf-google-buttons">
                        <a href="https://www.google.com/maps?cid=6820558537396071914" class="bf-google-map-btn" target="_blank">
                            <img src="<?php echo get_bizflex_image('find-us-on-google.svg'); ?>" width="143" height="48" alt="Review us on Google">
                        </a>
                        <a href="https://www.google.com/search?q=sts+electric+chicago&num=10&sca_esv=b1338ee5f76711e0&sxsrf=AKL5yDgVu041_Z2cEWwhn1IA5H1pi3hGpQ%3A1797452550091&ei=BvMia-KMBfi0gLQP457BsQM&biw=1920&bih=945&oq=STS+Electric&gs_lp=Egxnd3Mtd2l6LXNlcnAiDFNUUyBFbGVjdHJpYyoHCAAYsAMYJzIHECMYsAMYJzIKEAAYRxjWBBiwAzINEAAYRxjWBBjJAxiwAzIKEAAYRxjWBBiwAzIKEAAYRxjWBBiwAzIKEAAYRxjWBBiwAzIKEAAYRxjWBBiwAzIKEAAYRxjWBBiwAzIKEAAYRxjWBBiwAzIOEAAYgAQYigUYkgMYsAMyDhAAGIAEGIoFGJIDGLADMg4QABjkAhjWBBiwA9gBATIOEAAY5AIY1gQYsAPYAQEyDhAAGOQCGNYEGLAD2AEBMhcQLhjcBhi4BhjaBhjYAhjIAxiwA9gBATIXEC4Y3AYYuAYY2gYY2AIYyAMYsAPYAQEyFxAuGNwGGLgGGNoGGNgCGMgDGLAD2AEBMhcQLhjcBhi4BhjaBhjYAhjIAxiwA9gBAUj4C1AAWABwAXgBkAEAmAEAoAEAqgEAuAEByAEAmAIBoAIImAMAiAYBkAYSugYGCAEQARgJkgcBMaAHALIHALgHAMIHAzItMcgHBoAIAQ&sclient=gws-wiz-serp#lrd=0x880fb1dc8a0c2dbb:0x5ea77dda57402dea,3,,,," target="_blank" class="bf-google-review-btn">
                            <img src="<?php echo get_bizflex_image('review-us-on-google.svg'); ?>" width="143" height="48" alt="Review us on Google">
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>
<?php
if( is_page( 'home-page' ) ) : ?>
    <!-- Request Service Form Home Page -->
    <div class="bizflex-lightbox" id="lightbox-form-58">
        <div class="lightbox-overlay"></div>
        <div class="lightbox-container">
            <button class="lightbox-close">×</button>
            <div class="lightbox-content">
                <div class="bf-forminator-form">
                    <div class="bf-form-header">
                        <span class="bf-form-title">Request Service</span>
                        <img src="<?php echo get_bizflex_image( '247-icon-color.svg' ); ?>">
                    </div>
                    <?php echo do_shortcode( '[forminator_form id="85"]' ); ?>
                    <div class="bf-recaptcha-branding">
                        <p>Having trouble submitting your request online? Please  <a href="tel:7737211111"> Call</a> or <a href="sms:7737211111">Text Us</a> for immediate support.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>
<!-- Sechedule Form in Header -->
<div class="bizflex-lightbox" id="lightbox-schedule-form">
    <div class="lightbox-overlay"></div>
    <div class="lightbox-container" style="width: 100%;">
        <button class="lightbox-close" style="color: #fff; right: 5px; top: 10px;">×</button>
        <div class="lightbox-content">
            <div class="bf-forminator-form" style="padding:0;">
                <?php echo do_shortcode( '[multistep_form]' ); ?>
            </div>
        </div>
    </div>
</div>
<?php wp_footer(); ?>
</body>
</html>