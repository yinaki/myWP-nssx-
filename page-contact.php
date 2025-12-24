<?php get_header(); ?>

<main class="contactForm-page">
    <h1 class="contactForm-title">お問い合わせ・ご意見</h1>
    <div class="contactForm-inner" data-thanks="<?php echo esc_url(home_url('/thanks/')); ?>">
        <p>
           ※入力内容のお間違いがないようお気を付けください。
        </p>
        <?php echo do_shortcode('[contact-form-7 id="533a175" title="WP フォーム"]') ?>
    </div>
</main>

<?php get_footer(); ?>

