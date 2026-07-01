<?php
if (!defined('ABSPATH')) {
    exit;
}

if (post_password_required()) {
    return;
}
?>
<section class="comments-area" id="comments">
    <?php if (have_comments()) : ?>
        <div class="section-header comments-section-header">
            <h2 class="comments-title"><?php echo esc_html__('Komentar', 'fromscratch'); ?></h2>
            <span class="comments-count">
                <?php
                printf(
                    /* translators: %s: comment count */
                    esc_html(_n('%s komentar', '%s komentar', get_comments_number(), 'fromscratch')),
                    esc_html(number_format_i18n(get_comments_number()))
                );
                ?>
            </span>
        </div>

        <ol class="comment-list">
            <?php
            wp_list_comments([
                'style'       => 'ol',
                'short_ping'  => true,
                'avatar_size' => 48,
            ]);
            ?>
        </ol>

        <?php
        the_comments_pagination([
            'prev_text' => esc_html__('Sebelumnya', 'fromscratch'),
            'next_text' => esc_html__('Berikutnya', 'fromscratch'),
            'mid_size'  => 1,
        ]);
        ?>
    <?php elseif (!comments_open() && get_comments_number() && post_type_supports(get_post_type(), 'comments')) : ?>
        <p class="comments-closed"><?php echo esc_html__('Komentar untuk artikel ini ditutup.', 'fromscratch'); ?></p>
    <?php endif; ?>

    <?php
    comment_form([
        'title_reply'          => esc_html__('Tinggalkan komentar', 'fromscratch'),
        'title_reply_before'   => '<h3 id="reply-title" class="comment-reply-title">',
        'title_reply_after'    => '</h3>',
        'comment_notes_before' => '',
        'comment_notes_after'  => '',
        'class_form'           => 'comment-form comment-form--theme',
        'class_submit'         => 'comment-submit',
        'submit_button'        => '<button name="%1$s" type="submit" id="%2$s" class="%3$s">%4$s</button>',
        'label_submit'         => esc_html__('Kirim komentar', 'fromscratch'),
        'cancel_reply_link'    => esc_html__('Batalkan balasan', 'fromscratch'),
    ]);
    ?>
    <br>
</section>
