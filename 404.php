<?php
if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>
<main>
    <div class="container">
        <section class="most-popular">
            <div class="section-header">
                <h1><?php echo esc_html__('Halaman tidak ditemukan', 'fromscratch'); ?></h1>
            </div>
            <p><?php echo esc_html__('Maaf, halaman yang kamu cari tidak tersedia.', 'fromscratch'); ?></p>
            <p><a class="view-all" href="<?php echo esc_url(home_url('/')); ?>"><?php echo esc_html__('Kembali ke beranda', 'fromscratch'); ?></a></p>
        </section>
    </div>
</main>
<?php
get_footer();

