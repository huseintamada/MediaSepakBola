<?php
if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>
<main>
    <div class="container">
        <section class="most-popular">
            <div class="section-header">
                <h1><?php the_archive_title(); ?></h1>
            </div>
            <ul class="popular-grid">
                <?php
                if (have_posts()) :
                    while (have_posts()) :
                        the_post();
                        get_template_part('template-parts/content');
                    endwhile;
                    the_posts_pagination();
                else :
                    get_template_part('template-parts/content', 'none');
                endif;
                ?>
            </ul>
        </section>
    </div>
</main>
<?php
get_footer();

