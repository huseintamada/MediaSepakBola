<?php
if (!defined('ABSPATH')) {
    exit;
}

get_header();

$current_category = get_queried_object();
$paged = max(1, (int) get_query_var('paged'));
$category_description = category_description();
$category_query = new WP_Query([
    'post_type'           => 'post',
    'posts_per_page'      => 10,
    'ignore_sticky_posts' => true,
    'paged'               => $paged,
    'cat'                 => $current_category instanceof WP_Term ? (int) $current_category->term_id : 0,
    'orderby'             => 'date',
    'order'               => 'DESC',
]);
?>
<main>
    <div class="container">
        <section class="category-page" aria-labelledby="category-title">
            <div class="section-header category-page-header">
                <h1 id="category-title" class="category-page-title"><?php single_cat_title(); ?></h1>
                <?php if (!empty($category_description)) : ?>
                    <div class="category-page-description"><?php echo wp_kses_post($category_description); ?></div>
                <?php endif; ?>
            </div>

            <ul class="popular-grid category-page-grid">
                <?php
                if ($category_query->have_posts()) :
                    while ($category_query->have_posts()) :
                        $category_query->the_post();
                        get_template_part('template-parts/content');
                    endwhile;
                else :
                    get_template_part('template-parts/content', 'none');
                endif;
                ?>
            </ul>

            <?php
            $category_pagination = paginate_links([
                'total'     => $category_query->max_num_pages,
                'current'   => $paged,
                'type'      => 'list',
                'prev_text' => __('Previous', 'fromscratch'),
                'next_text' => __('Next', 'fromscratch'),
            ]);
            if (!empty($category_pagination)) :
                ?>
                <nav class="category-page-pagination" aria-label="<?php echo esc_attr__('Category pagination', 'fromscratch'); ?>">
                    <?php echo wp_kses_post($category_pagination); ?>
                </nav>
            <?php endif; ?>
            <?php
            ?>
        </section>
    </div>
</main>
<?php
wp_reset_postdata();
get_footer();

