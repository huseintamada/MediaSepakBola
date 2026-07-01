<?php
if (!defined('ABSPATH')) {
    exit;
}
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

