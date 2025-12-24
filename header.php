<!DOCTYPE html>
<!-- language_attributes();はhtml5の標準モードをブラウザに指示 -->
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- テーマがここにCSS/JS/メタ情報を差し込むフックになる -->
    <?php wp_head(); ?>
</head>
<!-- body_class();はbodyに自動でクラスを追加
 wp_body_open();はプラグインなどを挿入する-->

<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>

    <!-- function_exists()はthe_custom_logo() 関数が存在するかのチェック -->
    <!-- かつ、has_custom_logo()でcustom_logoが設定されているか判断 -->
    <!-- the_custom_logo(); trueの場合設定した画像を出力　-->
    <!-- echo get_template_directory_uri()を入れないと画像が表示されない(テーマフォルダのURL取得) -->

    <header id="header">
        <div class="head-inner">
            <?php if (function_exists('the_custom_logo') && has_custom_logo()): ?>
                <?php the_custom_logo(); ?>
            <?php else: ?>
                <h1>
                    <a class="custom-logo-link" href="<?php echo home_url(); ?>">
                        <img src="<?php echo get_template_directory_uri(); ?>./img/main-logo.jpg"　alt="NSSワークス株式会社｜NSS Worx Inc">
                    </a>
                </h1>
            <?php endif; ?>

            <div class="head-navigation">
                <nav class="nav-menu">
                    <?php
                    wp_nav_menu(array(
                        'theme_location' => 'global',
                        'container'      => false,
                        'items_wrap'     => '%3$s',// ulを出さない 
                        'walker'         => new DL_Walker_Nav_Menu(),
                    ));
                    ?>
                </nav>
            </div>

            <div class="hamburger">
                <span></span>
                <span></span>
                <span></span>
            </div>

        </div>
    </header>