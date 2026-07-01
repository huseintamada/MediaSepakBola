<?php
if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>
<main>
    <div class="container">
        <section class="search-page" aria-labelledby="search-page-title">
            <div class="section-header search-page-header">
                <h1 id="search-page-title"><?php echo esc_html(sprintf(__('Hasil pencarian: %s', 'fromscratch'), get_search_query())); ?></h1>
            </div>
            <p class="search-page-summary">
                <?php
                echo esc_html(
                    sprintf(
                        _n('%s artikel ditemukan', '%s artikel ditemukan', (int) $wp_query->found_posts, 'fromscratch'),
                        number_format_i18n((int) $wp_query->found_posts)
                    )
                );
                ?>
            </p>

            <ul class="popular-grid search-page-grid">
                <?php
                if (have_posts()) :
                    while (have_posts()) :
                        the_post();
                        get_template_part('template-parts/content');
                    endwhile;
                else :
                    get_template_part('template-parts/content', 'none');
                endif;
                ?>
            </ul>

            <?php
            $search_pagination = paginate_links([
                'type'      => 'list',
                'prev_text' => __('Previous', 'fromscratch'),
                'next_text' => __('Next', 'fromscratch'),
            ]);
            if (!empty($search_pagination)) :
                ?>
                <nav class="search-page-pagination" aria-label="<?php echo esc_attr__('Search pagination', 'fromscratch'); ?>">
                    <?php echo wp_kses_post($search_pagination); ?>
                </nav>
            <?php endif; ?>
        </section>
    </div>
</main>
<?php
get_footer();

