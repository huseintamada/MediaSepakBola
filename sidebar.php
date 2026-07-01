<?php
if (!defined('ABSPATH')) {
    exit;
}

if (is_active_sidebar('sidebar-main')) :
    ?>
    <aside class="sidebar">
        <?php dynamic_sidebar('sidebar-main'); ?>
    </aside>
<?php endif; ?>

