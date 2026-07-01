<?php
    if (!defined('ABSPATH')) {
        exit;
    }
?>

<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <?php
        $default_og_image = get_template_directory_uri() . '/logo.png';
        $og_image = ( is_singular() && has_post_thumbnail() ) ? get_the_post_thumbnail_url( get_the_ID(), 'large' ) : $default_og_image;
        $og_title = is_singular() ? get_the_title() : get_bloginfo( 'name' );
        
        if ( is_singular() ) {
            if ( has_excerpt() ) {
                $og_desc = wp_strip_all_tags( get_the_excerpt() );
            } else {
                $post_content = get_post_field('post_content', get_the_ID());
                $og_desc = wp_trim_words( wp_strip_all_tags( $post_content ), 20, '...' );
            }
        } else {
            $site_description = get_bloginfo( 'description' );
            $og_desc = ! empty( $site_description ) ? $site_description : 'Merayakan Sepakbola Perempuan';
        }
        
        global $wp;
        $current_url = home_url( add_query_arg( array(), $wp->request ) );
        $og_url = is_singular() ? get_permalink() : $current_url;
        
        $author_name = get_bloginfo( 'name' );
        if ( is_single() ) {
            $author_id = get_post_field( 'post_author', get_the_ID() );
            $author_name = get_the_author_meta( 'display_name', $author_id );
        }
    ?>

    <meta name="description" content="<?php echo esc_attr( $og_desc ); ?>">
    <meta name="author" content="<?php echo esc_attr( $author_name ); ?>">

    <meta property="og:locale" content="<?php echo esc_attr( get_locale() ); ?>" />
    <meta property="og:type" content="<?php echo is_single() ? 'article' : 'website'; ?>" />
    <meta property="og:title" content="<?php echo esc_attr( $og_title ); ?>" />
    <meta property="og:description" content="<?php echo esc_attr( $og_desc ); ?>" />
    <meta property="og:url" content="<?php echo esc_url( $og_url ); ?>" />
    <meta property="og:site_name" content="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" />
    
    <meta property="og:image" content="<?php echo esc_url( $og_image ); ?>" />
    <meta property="og:image:width" content="1200" />
    <meta property="og:image:height" content="630" />
    <meta property="og:image:type" content="image/jpeg" />

    <?php if ( is_single() ) : ?>
        <meta property="article:published_time" content="<?php echo esc_attr( get_the_date('c') ); ?>" />
        <meta property="article:modified_time" content="<?php echo esc_attr( get_the_modified_date('c') ); ?>" />
        <meta property="article:author" content="<?php echo esc_attr( $author_name ); ?>" />
    <?php endif; ?>

    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="<?php echo esc_attr( $og_title ); ?>" />
    <meta name="twitter:description" content="<?php echo esc_attr( $og_desc ); ?>" />
    <meta name="twitter:image" content="<?php echo esc_url( $og_image ); ?>" />

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,400..700;1,400..700&family=Montserrat:ital,wght@0,100..900;1,100..900&family=Roboto:ital,wght@0,100..900;1,100..900&family=Spectral:ital,wght@0,200;0,300;0,400;0,500;0,600;0,700;0,800;1,200;1,300;1,400;1,500;1,600;1,700;1,800&display=swap" rel="stylesheet">
    
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>

<?php wp_body_open(); ?>

<div class="top-bar" role="banner" aria-label="Promotion"><?php echo esc_html__('Merayakan Sepakbola Perempuan 💁‍♀️', 'fromscratch'); ?></div>

<header role="banner">
    <div class="header-inner">
        <div class="header-actions">
            <a class="icon-btn" href="<?php echo esc_url(home_url('/')); ?>" aria-label="<?php echo esc_attr__('Beranda', 'fromscratch'); ?>">
                <?php if (has_custom_logo()) : ?>
                    <?php the_custom_logo(); ?>
                <?php else : ?>
                    <img src="<?php echo esc_url(get_template_directory_uri() . '/logo.png'); ?>" alt="<?php echo esc_attr(get_bloginfo('name')); ?>" width="15%" height="15%">
                <?php endif; ?>
            </a>
        </div>

        <a href="<?php echo esc_url(home_url('/')); ?>" class="site-logo"><?php bloginfo('name'); ?></a>

        <div class="header-actions header-actions-right">
            <form class="nav-search-form" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
                <label class="screen-reader-text" for="nav-search-input"><?php echo esc_html__('Search for:', 'fromscratch'); ?></label>
                <input
                    id="nav-search-input"
                    class="nav-search-input"
                    type="search"
                    name="s"
                    value="<?php echo esc_attr(get_search_query()); ?>"
                    placeholder="<?php echo esc_attr__('Cari artikel...', 'fromscratch'); ?>"
                >
                <button class="icon-btn nav-search-submit" type="submit" aria-label="<?php echo esc_attr__('Search', 'fromscratch'); ?>" aria-expanded="false" aria-controls="nav-search-input">
                    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                        <circle cx="11" cy="11" r="8" />
                        <path d="m21 21-4.35-4.35" />
                    </svg>
                </button>
            </form>
        </div>
    </div>

    <nav class="primary-nav" aria-label="<?php echo esc_attr__('Primary navigation', 'fromscratch'); ?>">
        <?php
            if (has_nav_menu('primary')) {
                wp_nav_menu([
                    'theme_location' => 'primary',
                    'container'      => false,
                    'fallback_cb'    => false,
                    'menu_class'     => '',
                    'items_wrap'     => '<ul>%3$s</ul>',
                ]);
            } else {
                $fallback_categories = get_categories([
                    'taxonomy'   => 'category',
                    'hide_empty' => false,
                    'parent'     => 0,
                    'number'     => 6,
                ]);

                if (!empty($fallback_categories) && !is_wp_error($fallback_categories)) :
                    ?>
                    <ul>
                        <?php foreach ($fallback_categories as $category_item) : ?>
                            <li>
                                <a href="<?php echo esc_url(get_category_link($category_item->term_id)); ?>">
                                    <?php echo esc_html($category_item->name); ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                    <?php
                else :
                    $fallback_pages = get_pages([
                        'sort_column' => 'menu_order,post_title',
                        'sort_order'  => 'ASC',
                        'number'      => 6,
                    ]);
                    ?>
                    <ul>
                        <?php foreach ($fallback_pages as $page_item) : ?>
                            <li>
                                <a href="<?php echo esc_url(get_permalink($page_item->ID)); ?>">
                                    <?php echo esc_html($page_item->post_title); ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                    <?php
                endif;
            }
        ?>
    </nav>
</header>