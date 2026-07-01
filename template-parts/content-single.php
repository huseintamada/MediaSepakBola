<?php
    if (!defined('ABSPATH')) {
        exit;
    }

    $is_skema = is_page('skema') || is_single('skema');

    $categories = get_the_category();
    $category = !empty($categories) ? $categories[0] : null;
    $hero_image_url = get_the_post_thumbnail_url(get_the_ID(), 'full');

    $formatted_wib = get_the_date('l, j F Y H:i') . ' WIB';
    $share_url = get_permalink();
    $share_text = get_the_title();
    $whatsapp_url = 'https://wa.me/?text=' . rawurlencode($share_text . ' ' . $share_url);
    $x_url = 'https://twitter.com/intent/tweet?text=' . rawurlencode($share_text) . '&url=' . rawurlencode($share_url);
    $linkedin_url = 'https://www.linkedin.com/sharing/share-offsite/?url=' . rawurlencode($share_url);
?>

<article <?php post_class('article-wrap'); ?> aria-label="<?php echo esc_attr(sprintf(__('Article: %s', 'fromscratch'), get_the_title())); ?>">
    <header class="article-header">
        
        <?php if ($category && !$is_skema) : ?>
            <span class="article-category"><?php echo esc_html($category->name); ?></span>
        <?php endif; ?>

        <h1 class="article-title"><?php the_title(); ?></h1>

        <?php if (has_excerpt() && !$is_skema) : ?>
            <p class="article-deck"><?php echo esc_html(get_the_excerpt()); ?></p>
        <?php endif; ?>

        <?php if (!$is_skema) : ?>
            <div class="article-byline">
                <a href="<?php echo esc_url(get_author_posts_url(get_the_author_meta('ID'))); ?>" class="author-name">
                    <?php echo esc_html(get_the_author()); ?>
                </a>
            </div>
            
            <div class="engagement-bar" role="toolbar" aria-label="<?php echo esc_attr__('Article share', 'fromscratch'); ?>">
                <p class="article-meta"><?php echo esc_html($formatted_wib); ?></p>
                <div class="share-menu">
                    <button type="button" class="share-btn" aria-expanded="false" aria-haspopup="true">
                        <?php echo esc_html__('Share', 'fromscratch'); ?>
                    </button>
                    <div class="share-menu-dropdown" hidden>
                        <a href="<?php echo esc_url($whatsapp_url); ?>" target="_blank" rel="noopener noreferrer">WhatsApp</a>
                        <button type="button" class="share-copy-btn" data-copy-url="<?php echo esc_url($share_url); ?>">
                            <?php echo esc_html__('Copy Link', 'fromscratch'); ?>
                        </button>
                        <a href="<?php echo esc_url($x_url); ?>" target="_blank" rel="noopener noreferrer">X (Twitter)</a>
                        <a href="<?php echo esc_url($linkedin_url); ?>" target="_blank" rel="noopener noreferrer">LinkedIn</a>
                    </div>
                </div>
            </div>
        <?php endif; ?>

    </header>

    <?php if ( $hero_image_url ) : ?>
        <figure
            class="article-hero has-hero-image"
            aria-label="<?php echo esc_attr__( 'Article illustration', 'fromscratch' ); ?>"
            style="background-image: url('<?php echo esc_url( $hero_image_url ); ?>');"
        ></figure>
        <?php
            $thumbnail_caption = get_the_post_thumbnail_caption();
            if ( ! empty( $thumbnail_caption ) ) :
        ?>
            <p class="hero-caption"><?php echo esc_html( $thumbnail_caption ); ?></p>
        <?php endif; ?>
    <?php endif; ?>

    <div class="article-body entry-content">
        <?php the_content(); ?>
    </div>
    
</article>
