<?php
/**
 * File: offeers.php
 * Template Name: Areas We Serve Template Page
 * Purpose: Default page template for BizFlex theme
 * Theme: BizFlex
 * Author: Your Name
 */

if ( ! defined( 'ABSPATH' ) ) exit;

get_header();

?>
<?php get_template_part('template-parts/content', 'page-banner');?>
<section class="bf-breadcrumbs">
    <div class="container">
        <?php if ( function_exists( 'bcn_display' ) ) {
            bcn_display();
        } ?>
    </div>
</section>

<main>
    <?php
    $paged = ( get_query_var( 'paged' ) ) ? absint( get_query_var( 'paged' ) ) : 1;
    $args = array(
        'post_type'      => 'area',
        'posts_per_page' => 12,
        'post_status'    => 'publish',
        'orderby' => 'date',
        'order' => 'DESC',
        'paged' => $paged,
    );

    $query = new WP_Query( $args );
    ?>
    <section class="bf-blog bf-sec-space">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="row">
                        <?php if ($query->have_posts()) : ?>
                            <?php while ($query->have_posts()) : $query->the_post(); ?>
                                <div class="col-md-4 mb-4">
                                    <div class="bf-blog-box" style="margin-bottom:0;">
                                        <div class="bf-thumb-tax">
                                            <div class="bf-blog-thumb">
                                                <?php if (has_post_thumbnail()) : ?>
                                                    <a href="<?php the_permalink(); ?>">
                                                        <?php the_post_thumbnail('blog', ['class' => 'w-100', 'alt' => get_the_title()]); ?>
                                                    </a>
                                                <?php else : ?>
                                                    <a href="<?php the_permalink(); ?>">
                                                        <img src="<?php echo get_bizflex_image('chicago electricians-services.webp'); ?>" alt="<?php the_title(); ?>" class="w-100">
                                                    </a>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                        <div class="bf-blog-title">
                                            <a href="<?php the_permalink(); ?>">
                                                <?php the_title(); ?>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            <?php endwhile; ?>
                        <?php else : ?>
                            <div class="col-12">
                                <p>No blog posts found.</p>
                            </div>
                        <?php endif; ?>
                    </div>

                    <?php echo bizflex_pagination() ?>
                </div>
            </div>
        </div>
    </section>
    
    <?php get_template_part('template-parts/content', 'reviews');?>
    <?php get_template_part('template-parts/content', 'markets-we-serve');?>
    <?php get_template_part('template-parts/content', 'commitment');?>
    
</main>

<?php get_footer(); ?>