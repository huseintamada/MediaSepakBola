<?php
if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>
<main>
    <div class="container">
        <?php
        $hero_query = new WP_Query([
            'post_type'           => 'post',
            'posts_per_page'      => 1,
            'ignore_sticky_posts' => false,
        ]);
        if ($hero_query->have_posts()) :
            $hero_query->the_post();
            ?>
            <section class="hero" aria-label="<?php echo esc_attr__('Featured story', 'fromscratch'); ?>">
                <div class="hero-image img-ph img-hero<?php echo has_post_thumbnail() ? ' has-thumb' : ''; ?>">
                    <?php if (has_post_thumbnail()) : ?>
                        <?php the_post_thumbnail('large', ['alt' => esc_attr(get_the_title()), 'loading' => 'lazy', 'fetchpriority' => 'high']); ?>
                    <?php endif; ?>
                </div>
                <div class="hero-overlay"></div>
                <div class="hero-content">
                    <?php
                    $hero_categories = get_the_category();
                    $hero_category_label = !empty($hero_categories) ? $hero_categories[0]->name : __('Uncategorized', 'fromscratch');
                    ?>
                    <span class="hero-tag"><?php echo esc_html($hero_category_label); ?></span>
                    <h1><?php the_title(); ?></h1>
                    <p><?php echo esc_html(wp_trim_words(get_the_excerpt(), 28)); ?></p>
                    <a href="<?php the_permalink(); ?>" class="btn-read">
                        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                            <path d="M5 12h14M12 5l7 7-7 7" />
                        </svg>
                        <?php echo esc_html__('Baca Yang Terbaru', 'fromscratch'); ?>
                    </a>
                </div>
            </section>
        <?php
            wp_reset_postdata();
            endif;
        ?>

        <section class="most-popular" aria-labelledby="most-popular-heading">
            <ul class="popular-grid">
                <?php
                $popular_query = new WP_Query([
                    'post_type'           => 'post',
                    'posts_per_page'      => 4,
                    'ignore_sticky_posts' => true,
                ]);
                if ($popular_query->have_posts()) :
                    while ($popular_query->have_posts()) :
                        $popular_query->the_post();
                        ?>
                        <li>
                            <article class="popular-card">
                                <div class="thumb img-ph<?php echo has_post_thumbnail() ? ' has-thumb' : ''; ?>">
                                    <?php if (has_post_thumbnail()) : ?>
                                        <?php the_post_thumbnail('medium', ['alt' => esc_attr(get_the_title()), 'loading' => 'lazy']); ?>
                                    <?php endif; ?>
                                </div>
                                <div class="info">
                                    <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                                    <p class="meta-line">
                                        <span><?php echo esc_html(get_the_date()); ?></span> · <span><?php echo esc_html(get_the_author()); ?></span>
                                    </p>
                                </div>
                            </article>
                        </li>
                        <?php
                    endwhile;
                    wp_reset_postdata();
                endif;
                ?>
            </ul>
        </section>

        <?php
        $landing_sections = fromscratch_get_landing_sections(5);

        foreach ($landing_sections as $index => $section_item) :
            $is_grid = 1 === ($index % 2);
            $posts_per_page = $is_grid ? 4 : 5;
            $section_query = fromscratch_get_section_query_by_term($section_item['id'], $posts_per_page);
            if (!$section_query->have_posts()) {
                continue;
            }
            ?>
            <section class="<?php echo $is_grid ? 'the-personals' : 'secret-lives'; ?>" aria-labelledby="<?php echo esc_attr($section_item['slug'] . '-heading'); ?>">
                <div class="section-header">
                    <h2 id="<?php echo esc_attr($section_item['slug'] . '-heading'); ?>"><?php echo esc_html($section_item['label']); ?></h2>
                    <a href="<?php echo esc_url($section_item['link']); ?>" class="view-all"><?php echo esc_html__('Lebih banyak', 'fromscratch'); ?></a>
                </div>

                <?php if ($is_grid) : ?>
                    <ul class="personals-grid">
                        <?php
                        while ($section_query->have_posts()) :
                            $section_query->the_post();
                            ?>
                            <li>
                                <article class="personals-card">
                                    <div class="card-image img-ph<?php echo has_post_thumbnail() ? ' has-thumb' : ''; ?>">
                                        <?php if (has_post_thumbnail()) : ?>
                                            <?php the_post_thumbnail('medium', ['alt' => esc_attr(get_the_title()), 'loading' => 'lazy']); ?>
                                        <?php endif; ?>
                                    </div>
                                    <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                                    <p class="meta-line"><?php echo esc_html(wp_trim_words(get_the_excerpt(), 10)); ?></p>
                                </article>
                            </li>
                            <?php
                        endwhile;
                        ?>
                    </ul>
                <?php else : ?>
                    <div class="secret-lives-inner">
                        <?php $section_query->the_post(); ?>
                        <article class="deep-featured">
                            <div class="card-image img-ph<?php echo has_post_thumbnail() ? ' has-thumb' : ''; ?>" style="aspect-ratio:4/3;">
                                <?php if (has_post_thumbnail()) : ?>
                                    <?php the_post_thumbnail('large', ['alt' => esc_attr(get_the_title()), 'loading' => 'lazy']); ?>
                                <?php endif; ?>
                            </div>
                            <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                            <p><?php echo esc_html(wp_trim_words(get_the_excerpt(), 28)); ?></p>
                            <p class="meta-line" style="margin-top:8px;"><?php echo esc_html(get_the_date() . ' · ' . get_the_author()); ?></p>
                        </article>

                        <ul class="deep-list">
                            <?php
                            while ($section_query->have_posts()) :
                                $section_query->the_post();
                                ?>
                                <li>
                                    <article class="deep-list-item">
                                        <div class="thumb img-ph<?php echo has_post_thumbnail() ? ' has-thumb' : ''; ?>">
                                            <?php if (has_post_thumbnail()) : ?>
                                                <?php the_post_thumbnail('medium', ['alt' => esc_attr(get_the_title()), 'loading' => 'lazy']); ?>
                                            <?php endif; ?>
                                        </div>
                                        <div class="info">
                                            <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                                            <p><?php echo esc_html(wp_trim_words(get_the_excerpt(), 20)); ?></p>
                                            <p class="meta-line"><?php echo esc_html(get_the_date() . ' · ' . get_the_author()); ?></p>
                                        </div>
                                    </article>
                                </li>
                                <?php
                            endwhile;
                            ?>
                        </ul>
                    </div>
                <?php endif; ?>
            </section>
            <?php
            wp_reset_postdata();
        endforeach;
        ?>
    </div>
</main>
<?php
get_footer();

