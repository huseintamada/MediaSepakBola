<?php
if (!defined('ABSPATH')) {
    exit;
}
?>
<footer role="contentinfo">
    <nav class="footer-links" aria-label="<?php echo esc_attr__('Footer navigation', 'fromscratch'); ?>">
        <a href="<?php echo esc_url(home_url('/')); ?>"><?php echo esc_html(sprintf('© %s %s.', gmdate('Y'), get_bloginfo('name'))); ?></a>
        <?php
        if (has_nav_menu('footer')) {
            $locations = get_nav_menu_locations();
            $menu_id   = isset($locations['footer']) ? (int) $locations['footer'] : 0;
            $items     = $menu_id ? wp_get_nav_menu_items($menu_id) : [];
            
            if (!empty($items)) {
                foreach ($items as $item) {
                    echo '<a href="' . esc_url($item->url) . '">' . esc_html($item->title) . '</a>';
                }
            }
        } else {
            ?>
            <a href="<?php echo esc_url(home_url('/')); ?>"><?php echo esc_html(sprintf('© %s %s.', gmdate('Y'), get_bloginfo('name'))); ?></a>
            <a href="#"><?php echo esc_html__('Privacy', 'fromscratch'); ?></a>
            <a href="#"><?php echo esc_html__('Terms', 'fromscratch'); ?></a>
            <a href="#"><?php echo esc_html__('Corrections Policy', 'fromscratch'); ?></a>
            <?php
        }
        ?>
    </nav>
</footer>
<?php wp_footer(); ?>
</body>
</html>

