<?php
/**
 * File: search.php
 * Purpose: Display search results for BizFlex theme
 * Theme: BizFlex
 * Author: Your Name
 */

if ( ! defined( 'ABSPATH' ) ) exit;

get_header(); ?>

<div class="container py-5">
    <div class="row">
        <div class="col-md-8">

            <header class="mb-4">
                <h1 class="search-title">
                    <?php printf( esc_html__('Search Results for: %s', 'bizflex'), '<span>' . get_search_query() . '</span>' ); ?>
                </h1>
            </header>

            <?php if ( have_posts() ) : ?>
                <div class="row g-4">
                    <?php while ( have_posts() ) : the_post(); ?>
                        <div class="col-md-6">
                            <div class="card h-100">
                                <?php if ( has_post_thumbnail() ) : ?>
                                    <a href="<?php the_permalink(); ?>">
                                        <?php the_post_thumbnail('bizflex-thumb', ['class' => 'card-img-top']); ?>
                                    </a>
                                <?php endif; ?>
                                <div class="card-body">
                                    <h5 class="card-title">
                                        <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                    </h5>
                                    <?php if ( function_exists('get_field') && get_field('short_description') ) : ?>
                                        <p class="card-text"><?php echo esc_html(get_field('short_description')); ?></p>
                                    <?php else : ?>
                                        <p class="card-text"><?php the_excerpt(); ?></p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>

                <div class="mt-4">
                    <?php the_posts_pagination([
                        'mid_size'  => 2,
                        'prev_text' => __('« Prev', 'bizflex'),
                        'next_text' => __('Next »', 'bizflex'),
                    ]); ?>
                </div>

            <?php else : ?>
                <p><?php esc_html_e('No results found.', 'bizflex'); ?></p>
            <?php endif; ?>

        </div>

        <div class="col-md-4">
            <?php get_sidebar(); ?>
        </div>
    </div>
</div>

<?php get_footer(); ?>
