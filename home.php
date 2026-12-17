<?php
/**
 * File: home.php
 * Template Name: Blog Template Page
 * Purpose: Default page template for BizFlex theme
 * Theme: BizFlex
 * Author: Your Name
 */

if ( ! defined( 'ABSPATH' ) ) exit;

get_header();

$post_id = get_option( 'page_for_posts' );
$banner_image = get_field('banner_image', $post_id);
?>
<section class="bf-single bf-banner-inner" style="background-image: url('<?php echo $banner_image; ?>');">
    <div class="bf-background-overlay"></div>
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h1>Blog</h1>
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

    <section class="bf-blog bf-sec-space">
        <div class="container">
            <div class="row">
                <div class="col-md-8">
                    <div class="row">
                        <?php if (have_posts()) : ?>
                            <?php while (have_posts()) : the_post(); ?>
                                <?php get_template_part('template-parts/content', 'blog-post');?>
                            <?php endwhile; ?>
                        <?php else : ?>
                            <div class="col-12">
                                <p>No blog posts found.</p>
                            </div>
                        <?php endif; ?>
                    </div>

                    <?php echo bizflex_pagination() ?>
                </div>
                <div class="col-md-4">
                    <?php get_sidebar(); ?>
                </div>
            </div>
        </div>
    </section>
    <?php get_template_part('template-parts/content', 'reviews');?>
    <?php get_template_part('template-parts/content', 'markets-we-serve');?>
    <?php get_template_part('template-parts/content', 'commitment');?>
</main>

<?php get_footer(); ?>