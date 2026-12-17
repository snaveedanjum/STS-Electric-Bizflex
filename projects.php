<?php
/**
 * File: projects.php
 * Template Name: Projects Template Page
 * Purpose: Default page template for BizFlex theme
 * Theme: BizFlex
 * Author: Your Name
 */

if ( ! defined( 'ABSPATH' ) ) exit;

get_header();

$post_id = get_the_ID();
$banner_image = get_field('banner_image', $post_id);
?>

<style>
    /* Target the project details table */
    .bf-project-stats table {
    table-layout: fixed;
    width: 100%;
    }

    .bf-project-stats table td:first-child {
    width: 90px; /* Adjust to fit "Services:" comfortably */
    }
    .modal {
        --bs-modal-width: 850px;
    }
    .modal-header {
        justify-content: space-between;
    }
    .modal-title{
        font-size: 2.8rem;
    }
    .modal-body-area{
        font-weight: 500;
    }
    .bf-project-stats p{
        margin-bottom: 0;
        border-top: none;
        font-size: 1.4rem;
        padding: 1rem;
    }
    .bf-gallery figure img {
        /* width:300px;
        height: auto; */
    }
    .bf-gallery .wp-block-gallery{
        display: flex;
        gap: 20px;
    }
</style>
<?php get_template_part('template-parts/content', 'page-banner');?>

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
                <div class="col-md-12">
                    <div class="row">
                        <?php 
                        $args = array(
                            'post_type'      => 'project',
                            'posts_per_page' => -1,
                            'post_status'    => 'publish',
                            'orderby' => 'date',
                            'order' => 'ASC',
                        );
                        $projects = new WP_Query( $args );
                        if ($projects -> have_posts()) :
                            while ($projects -> have_posts()) : $projects -> the_post();
                                ?>
                                <?php get_template_part('template-parts/content', 'projects'); ?>
                            <?php endwhile; ?>
                        <?php else : ?>
                            <div class="col-12">
                                <p>No blog posts found.</p>
                            </div>
                        <?php endif; ?>
                        <?php wp_reset_postdata(); ?>
                    </div>
                    <?php echo bizflex_pagination() ?>
                </div>
            </div>
            <?php
            if ( $projects->have_posts() ) :
                while ( $projects->have_posts() ) : $projects->the_post();
                    get_template_part('template-parts/content', 'projects-modal');
                endwhile;
            endif;
            wp_reset_postdata();
            ?>
        </div>
    </section>

    
    <?php get_template_part('template-parts/content', 'reviews');?>
    <?php get_template_part('template-parts/content', 'markets-we-serve');?>
    <?php get_template_part('template-parts/content', 'commitment');?>
    
</main>

<?php get_footer(); ?>

<script>
// Place after Bootstrap JS
document.addEventListener('DOMContentLoaded', function () {
    // Create a dedicated image preview modal (or reuse an existing one)
    const previewModal = document.createElement('div');
    previewModal.className = 'modal fade';
    previewModal.id = 'imagePreviewModal';
    previewModal.innerHTML = `
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body p-0 text-center">
                    <img src="" class="img-fluid" id="previewImg">
                </div>
            </div>
        </div>`;
    document.body.appendChild(previewModal);

    // Click on any image in the Gallery to open preview
    document.querySelectorAll('.bf-gallery .wp-block-image img').forEach(img => {
        img.style.cursor = 'pointer';
        img.addEventListener('click', function(e) {
            e.preventDefault();
            document.getElementById('previewImg').src = this.src;
            new bootstrap.Modal(document.getElementById('imagePreviewModal')).show();
        });
    });
});
</script>