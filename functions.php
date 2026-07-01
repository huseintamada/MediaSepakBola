<?php
if (!defined('ABSPATH')) {
    exit;
}

function fromscratch_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', ['search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script']);
    add_theme_support('custom-logo');

    register_nav_menus([
        'primary' => __('Primary Menu', 'fromscratch'),
        'footer'  => __('Footer Menu', 'fromscratch'),
    ]);
}
add_action('after_setup_theme', 'fromscratch_setup');

function fromscratch_enqueue_assets() {
    $version = wp_get_theme()->get('Version');

    wp_enqueue_style('fromscratch-style', get_stylesheet_uri(), [], $version);
    wp_enqueue_style(
        'fromscratch-main',
        get_template_directory_uri() . '/styles.css',
        ['fromscratch-style'],
        file_exists(get_template_directory() . '/styles.css') ? (string) filemtime(get_template_directory() . '/styles.css') : $version
    );

    wp_register_script('fromscratch-ui', false, [], $version, true);
    wp_enqueue_script('fromscratch-ui');
    wp_add_inline_script(
        'fromscratch-ui',
        "(function () {
            var isMobile = function () {
                return window.matchMedia('(max-width: 640px)').matches;
            };

            var searchForms = document.querySelectorAll('.nav-search-form');
            if (searchForms.length) {
                searchForms.forEach(function (form) {
                    var input = form.querySelector('.nav-search-input');
                    var button = form.querySelector('.nav-search-submit');
                    if (!input || !button) return;

                    var closeSearch = function () {
                        form.classList.remove('is-open');
                        button.setAttribute('aria-expanded', 'false');
                    };

                    form.addEventListener('submit', function (event) {
                        if (isMobile() && !form.classList.contains('is-open')) {
                            event.preventDefault();
                            form.classList.add('is-open');
                            button.setAttribute('aria-expanded', 'true');
                            input.focus();
                        }
                    });

                    document.addEventListener('click', function (event) {
                        if (!isMobile()) return;
                        if (!form.contains(event.target)) {
                            closeSearch();
                        }
                    });

                    input.addEventListener('keydown', function (event) {
                        if (event.key === 'Escape') {
                            closeSearch();
                            button.focus();
                        }
                    });

                    window.addEventListener('resize', function () {
                        if (!isMobile()) {
                            closeSearch();
                        }
                    });
                });
            }
        })();"
    );

    if (is_single()) {
        wp_register_script('fromscratch-single-header', false, [], $version, true);
        wp_enqueue_script('fromscratch-single-header');
        wp_add_inline_script(
            'fromscratch-single-header',
            "(function () {
                var lastScrollY = window.scrollY || 0;
                var threshold = 16;
                var siteHeader = document.querySelector('body > header');
                var shareMenu = document.querySelector('.share-menu');
                var shareBtn = shareMenu ? shareMenu.querySelector('.share-btn') : null;
                var shareDropdown = shareMenu ? shareMenu.querySelector('.share-menu-dropdown') : null;
                var copyBtn = shareMenu ? shareMenu.querySelector('.share-copy-btn') : null;

                if (siteHeader) {
                    window.addEventListener('scroll', function () {
                        var currentY = window.scrollY || 0;
                        var delta = currentY - lastScrollY;

                        if (Math.abs(delta) < threshold) return;

                        if (delta > 0 && currentY > siteHeader.offsetHeight) {
                            siteHeader.classList.add('is-hidden');
                        } else {
                            siteHeader.classList.remove('is-hidden');
                        }

                        lastScrollY = currentY;
                    }, { passive: true });
                }

                if (shareBtn && shareDropdown) {
                    shareBtn.addEventListener('click', function () {
                        var isExpanded = shareBtn.getAttribute('aria-expanded') === 'true';
                        shareBtn.setAttribute('aria-expanded', isExpanded ? 'false' : 'true');
                        shareDropdown.hidden = isExpanded;
                    });

                    document.addEventListener('click', function (event) {
                        if (!shareMenu.contains(event.target)) {
                            shareBtn.setAttribute('aria-expanded', 'false');
                            shareDropdown.hidden = true;
                        }
                    });
                }

                if (copyBtn) {
                    copyBtn.addEventListener('click', function () {
                        var url = copyBtn.getAttribute('data-copy-url');
                        if (!url || !navigator.clipboard) return;

                        navigator.clipboard.writeText(url).then(function () {
                            copyBtn.textContent = 'Copied!';
                            setTimeout(function () {
                                copyBtn.textContent = 'Copy Link';
                            }, 1500);
                        });
                    });
                }
            })();"
        );
    }
}
add_action('wp_enqueue_scripts', 'fromscratch_enqueue_assets');

function fromscratch_register_sidebar() {
    register_sidebar([
        'name'          => __('Sidebar Utama', 'fromscratch'),
        'id'            => 'sidebar-main',
        'before_widget' => '<div class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget__title">',
        'after_title'   => '</h3>',
    ]);
}
add_action('widgets_init', 'fromscratch_register_sidebar');

function fromscratch_section_query($category_slug, $posts_per_page = 5) {
    return new WP_Query([
        'post_type'           => 'post',
        'posts_per_page'      => $posts_per_page,
        'ignore_sticky_posts' => true,
        'category_name'       => $category_slug,
    ]);
}

function fromscratch_get_landing_sections($limit = 5) {
    $sections = [];
    $locations = get_nav_menu_locations();

    if (!empty($locations['primary'])) {
        $menu_items = wp_get_nav_menu_items($locations['primary']);
        if (!empty($menu_items) && !is_wp_error($menu_items)) {
            foreach ($menu_items as $item) {
                if ((int) $item->menu_item_parent !== 0) {
                    continue;
                }

                if ('category' === $item->object && !empty($item->object_id)) {
                    $term = get_term((int) $item->object_id, 'category');
                    if ($term instanceof WP_Term && !is_wp_error($term)) {
                        $sections[] = [
                            'id'      => (int) $term->term_id,
                            'slug'    => (string) $term->slug,
                            'label'   => (string) $item->title,
                            'link'    => (string) get_category_link($term->term_id),
                        ];
                    }
                }

                if (count($sections) >= $limit) {
                    break;
                }
            }
        }
    }

    if (empty($sections)) {
        $fallback_categories = get_categories([
            'taxonomy'   => 'category',
            'hide_empty' => false,
            'parent'     => 0,
            'number'     => $limit,
        ]);

        if (!empty($fallback_categories) && !is_wp_error($fallback_categories)) {
            foreach ($fallback_categories as $term) {
                $sections[] = [
                    'id'      => (int) $term->term_id,
                    'slug'    => (string) $term->slug,
                    'label'   => (string) $term->name,
                    'link'    => (string) get_category_link($term->term_id),
                ];
            }
        }
    }

    return $sections;
}

function fromscratch_get_section_query_by_term($term_id, $posts_per_page = 5) {
    return new WP_Query([
        'post_type'           => 'post',
        'posts_per_page'      => $posts_per_page,
        'ignore_sticky_posts' => true,
        'cat'                 => absint($term_id),
    ]);
}

