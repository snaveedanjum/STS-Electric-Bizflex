<?php
/**
 * Main Index Template
 * 
 * This fallback file is required for the theme to function.
 * WordPress will use specific templates when available.
 */

get_header();
?>

<main class="site-main">
    <div class="container">
        <h2>BizFlex Theme is Active</h2>
        <p>This is the default index.php template.</p>
        <?php echo do_shortcode('[google_reviews]'); ?>
    </div>
</main>

<?php get_footer(); ?>
