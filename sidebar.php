<!-- dynamic_sidebarが管理画面で設定したウィジェットを取得しHTMLとして出力している -->

<?php if (is_active_sidebar('sidebar-works')) : ?>
    <?php dynamic_sidebar('sidebar-works'); ?>
<?php endif; ?>
