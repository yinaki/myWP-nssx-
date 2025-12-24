<?php get_header(); ?>

<h1 class="page-title">
    <?php post_type_archive_title(); ?>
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
                        'mid_size'  => 2,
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
                <?php get_sidebar(); ?>
            </div>

        </aside>

    </div>
</main>

<?php get_footer(); ?>