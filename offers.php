<?php
/**
 * File: offeers.php
 * Template Name: Offers Page
 * Purpose: Default page template for BizFlex theme
 * Theme: BizFlex
 * Author: Your Name
 */

if ( ! defined( 'ABSPATH' ) ) exit;

get_header(); ?>

<?php get_template_part('template-parts/content', 'offers-page-banner');?>
<?php bizflex_rank_math_breadcrumbs(); ?>
<main>
    <section class="bf-sec-space">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <div class="offers-box" style="background-image:url(<?php echo get_bizflex_image('offers-bg.webp'); ?>);">
                        <div class="offers-box-inner">
                            <h2>$100 Off Main Electrical System</h2>
                            <ul class="bf-ul-tick-round">
                                <li>Only During Business Hours From 7am-7pm</li>
                                <li>For Residential Homes</li>
                                <li>Not Valid With Any Other Offer</li>
                                <li>Limit One Per Customer</li>
                            </ul>
                            <a href="javascript:void(0)" onclick="printImage('<?php echo get_bizflex_image('service-credit-100-off.png'); ?>')" style="cursor: pointer;" class="offer-btn">Print Offer</a>
                        </div>
                        <div class="offers-overlay"></div>
                        <!-- <div class="print-btn">
                            <a href="javascript:void(0)" onclick="printImage('<?php echo get_bizflex_image('service-credit-100-off.png'); ?>')" style="cursor: pointer;">
                                <img src="<?php echo get_bizflex_image('printer.svg'); ?>" alt="Printer">
                            </a>
                        </div> -->
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="offers-box" style="background-image:url(<?php echo get_bizflex_image('offers-bg.webp'); ?>);">
                        <div class="offers-box-inner">
                            <h2>5% OFF Labor for Seniors and Military Personnel</h2>
                            <ul class="bf-ul-tick-round">
                                <li>Maximum Discount of $500.00</li>
                                <li>Only During Business Hours From 7am-7pm</li>
                                <li>For Residential Homes</li>
                                <li>Not Valid With Any Other Offer</li>
                                <li>Limit One Per Customer</li>
                            </ul>
                            <a href="javascript:void(0)" onclick="printImage('<?php echo get_bizflex_image('service-credit-5-off.png'); ?>')" style="cursor: pointer;" class="offer-btn">Print Offer</a>
                        </div>
                        <div class="offers-overlay"></div>
                        <!-- <div class="print-btn">
                            <a href="javascript:void(0)" onclick="printImage('<?php echo get_bizflex_image('service-credit-5-off.png'); ?>')" style="cursor: pointer;">
                                <img src="<?php echo get_bizflex_image('printer.svg'); ?>" alt="Printer">
                            </a>
                        </div> -->
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="offers-box" style="background-image:url(<?php echo get_bizflex_image('offers-bg.webp'); ?>);">
                        <div class="offers-box-inner">
                            <h2>$24.00 Off first service call</h2>
                            <ul class="bf-ul-tick-round">
                                <li>Only During Business Hours From 7am-7pm</li>
                                <li>If you are a first-time customer, we want to set the tone for a long and happy relationship</li>
                                <li>Here is a coupon for $24 OFF your first electrical job.</li>
                                <li>For Residential Homes</li>
                                <li>Not Valid With Any Other Offer</li>
                                <li>Limit One Per Customer</li>
                            </ul>
                            <a href="javascript:void(0)" onclick="printImage('<?php echo get_bizflex_image('service-credit-24-off.png'); ?>')" style="cursor: pointer;" class="offer-btn">Print Offer</a>
                        </div>
                        <div class="offers-overlay"></div>
                        <!-- <div class="print-btn">
                            <a href="javascript:void(0)" onclick="printImage('<?php echo get_bizflex_image('service-credit-24-off.png'); ?>')" style="cursor: pointer;">
                                <img src="<?php echo get_bizflex_image('printer.svg'); ?>" alt="Printer">
                            </a>
                        </div> -->
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="offers-box" style="background-image:url(<?php echo get_bizflex_image('offers-bg.webp'); ?>);">
                        <div class="offers-box-inner">
                            <h2>$100 Off whole house surge protector</h2>
                            <ul class="bf-ul-tick-round">
                                <li>Only During Business Hours From 7am-7pm</li>
                                <li>With installation of service upgrade</li>
                                <li>For Residential work only</li>
                                <li>Not Valid With Any Other Offer</li>
                                <li>Limit One Per Customer</li>
                            </ul>
                            <a href="javascript:void(0)" onclick="printImage('<?php echo get_bizflex_image('service-credit-free.png'); ?>')" style="cursor: pointer;" class="offer-btn">Print Offer</a>
                        </div>
                        <div class="offers-overlay"></div>
                        <!-- <div class="print-btn">
                            <a href="javascript:void(0)" onclick="printImage('<?php echo get_bizflex_image('service-credit-free.png'); ?>')" style="cursor: pointer;">
                                <img src="<?php echo get_bizflex_image('printer.svg'); ?>" alt="Printer">
                            </a>
                        </div> -->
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

<script>
    function printImage(imageUrl) {
        // Calculate center position for the popup
        var width = 890;
        var height = 655;
        var left = (screen.width - width) / 2;
        var top = (screen.height - height) / 2;
        
        // Open a small popup window instead of new tab
        var printWindow = window.open(
            '', 
            'PrintOffer', 
            'width=' + width + ',height=' + height + ',left=' + left + ',top=' + top + ',toolbar=no,scrollbars=yes,resizable=yes'
        );
        
        printWindow.document.write(`
        <html>
        <head>
            <title>Print Offer</title>
        </head>
        <body>
            <div class="print-container">
                <img src="${imageUrl}" alt="Offer">
            </div>
            <script>
                window.onload = function() {
                    // Auto-print after a short delay
                    setTimeout(function() {
                        window.print();
                    }, 500);
                    
                    // Close after print dialog (if printed or cancelled)
                    window.onafterprint = function() {
                        setTimeout(function() {
                            window.close();
                        }, 100);
                    };
                };
            <\/script>
        </body>
        </html>
        `);
        printWindow.document.close();
        printWindow.focus();
    }
</script>