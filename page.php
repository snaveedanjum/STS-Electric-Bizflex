<?php
/**
 * File: page.php
 * Purpose: Default page template for BizFlex theme
 * Theme: BizFlex
 * Author: Your Name
 */

if ( ! defined( 'ABSPATH' ) ) exit;

get_header(); ?>

<?php get_template_part('template-parts/content', 'page-banner');?>

<section class="bf-breadcrumbs">
    <div class="container">
        <?php if ( function_exists( 'bcn_display' ) ) {
            bcn_display();
        } ?>
    </div>
</section>


<main>
    <section class="bf-main-content">
        <?php echo apply_filters( 'the_content', get_the_content() ); ?>
    </section>
    <?php get_template_part('template-parts/content', 'reviews');?>
    <?php get_template_part('template-parts/content', 'markets-we-serve');?>
    <?php get_template_part('template-parts/content', 'commitment');?>
</main>

<?php get_footer(); ?>
