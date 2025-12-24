<?php
/*
Template Name: top-page
*/

get_header(); ?>

<main>
    <section id="top" class="wrapper">
        <div class="main">
            <div class="main-visual">
                <img src="<?php echo get_template_directory_uri(); ?>./img/main-image.jpg" alt="">
            </div>
            <div class="main-block">
                <div class="main-content">
                    <p class="content-large">仕事が楽しくなるような、ものづくり</p>
                    <p>NSS WORXは人をサポートする”しくみ”をお届けします。</p>
                    <!-- <p>NEW SOURCE OF YOUR SATISFACTION. </p> -->
                    <div class="content-img"><img src="<?php echo get_template_directory_uri(); ?>./img/mainContent-txt.jpg" alt=""></div>
                </div>
                <div id="Information" class="main-info">
                    <h2 class="main-title">
                        <img src="<?php echo get_template_directory_uri(); ?>/img/title-info01.jpg" alt="information">
                    </h2>
                    <?php
                    $info_query = new WP_Query(array(
                        'post_type'      => 'post',
                        'post_per_page'  => 10,
                    ));

                    if ($info_query->have_posts()):
                        while ($info_query->have_posts()):
                            $info_query->the_post();
                            ?>
                            <dl class="front-article">
                                <dt class="front-article-date"><?php the_title(); ?></dt>
                                <dd class="front-article-txt">
                                    <!-- 投稿のカテゴリ設定で「お知らせ」に分類されているものはリンクを付与する -->
                                    <?php if (in_category('お知らせ')): ?>
                                        <a class="front-article-link" href="<?php the_permalink(); ?>">
                                            <?php the_excerpt(); ?>
                                        </a>
                                    <?php else: ?>
                                        <?php the_excerpt(); ?>
                                    <?php endif; ?>
                                </dd>
                            </dl>
                            <?php
                        endwhile;
                        wp_reset_postdata();
                    endif;
                    ?>
                </div>
            </div>
        </div>
    </section>
</main>

<?php get_footer(); ?>