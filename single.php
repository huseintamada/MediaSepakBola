<?php
    if (!defined('ABSPATH')) {
        exit;
    }

    get_header();
?>

<main>
    <?php
        if (have_posts()) :
            while (have_posts()) :
                the_post();
                get_template_part('template-parts/content', 'single');
            endwhile;
        else :
            echo '<div class="container"><ul class="popular-grid">';
            get_template_part('template-parts/content', 'none');
            echo '</ul></div>';
        endif;
    ?>
</main>

<?php
    get_footer();

