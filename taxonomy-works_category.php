<?php get_header(); ?>

<h1 class="worksCate-title">
    <?php single_term_title(); ?>
</h1>

<main class="archive-works">
    <div class="works-container">

        <!-- メインカラム -->
        <div class="works-main">

            <?php if (have_posts()): ?>
                <?php while (have_posts()):
                    the_post(); ?>

                    <article class="works-item">

                        <!-- アイキャッチ -->
                        <div class="works-thumb">
                            <?php
                            if (has_post_thumbnail()) {
                                the_post_thumbnail('medium');
                            }
                            ?>
                        </div>

                        <!-- テキスト -->
                        <div class="works-body">
                            <h2 class="works-item-title">
                                <?php the_title(); ?>
                            </h2>
                            <p class="works-excerpt">
                                <?php the_excerpt(); ?>
                            </p>
                            <a class="works-more" href="<?php the_permalink(); ?>">
                                続きを読む
                            </a>
                        </div>

                    </article>

                <?php endwhile; ?>

                <!-- ページネーション -->
                <div class="works-pagination">
                    <?php
                    echo paginate_links(array(
                        'mid_size' => 2,
                        'prev_text' => '«',
                        'next_text' => '»',
                    ));
                    ?>
                </div>

            <?php else: ?>
                <p>記事がありません。</p>
            <?php endif; ?>

        </div>

        <!-- サイドバー -->
        <aside class="works-sidebar">
            <h3 class="text-green">各実績一覧</h3>
            <div class="side-content">
                <!-- sidebar.phpの呼び込み -->
                <?php get_sidebar(); ?>
            </div>

            <div class="side-btn">
                <a class="btn" href="<?php echo get_post_type_archive_link('works'); ?>">
                    実績一覧に戻る
                </a>
            </div>

        </aside>

    </div>
</main>

<?php get_footer(); ?>