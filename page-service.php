<?php
/*
Template Name: service-page
*/
get_header();
?>

<main id="service">
    <h2 class="page-title">Service</h2>
    <div class="service-block">
        <div class="slide" id="system">
            <p class="number">01</p>
            <div class="service-title">
                <h2>システム設計/開発</h2>
                <p><span class="text-green">S</span>YSTEM DEVELOPMENT</p>
            </div>
            <ul class="service-content">
                <li>システムコンサルティング</li>
                <li>サーバホスティング</li>
                <li>システム開発</li>
                <li>モバイルアプリ開発</li>
            </ul>
        </div>
        <div class="slide" id="design">
            <p class="number">02</p>
            <div class="service-title">
                <h2>ウェブサイト構築</h2>
                <p><span class="text-green">W</span>EB DESIGN</p>
            </div>
            <ul class="service-content">
                <li>ウェブサイト企画／制作</li>
                <li>CMSサイト構築</li>
                <li>モバイル／スマートフォン対応</li>
                <li>各種デザイン（UI/UX）</li>
            </ul>
        </div>
        <div class="slide" id="operation-support">
            <p class="number">03</p>
            <div class="service-title">
                <h2>業務支援</h2>
                <p><span class="text-green">O</span>PERATION SUPPORT</p>
            </div>
            <ul class="service-content">
                <li><a class="text-green" href="#">ISO認証支援業務</a></li>
                <li>アンケート集計／分析</li>
                <li>セミナー/イベント運営</li>
                <li>営業サポート業務</li>
                <li>人材派遣/人材紹介</li>
            </ul>
        </div>
    </div>
</main>

<div class="service-btn">
    <a href="<?php echo get_post_type_archive_link('works'); ?>">
        実績一覧はこちら >
    </a>
</div>

<?php get_footer(); ?>