<!-- アーカイブテンプレートを作り投稿の分類表示を行う -->

<?php get_header(); ?>

<main class="archive">

<?php if ( have_posts() ) : ?>
    <?php while ( have_posts() ) : the_post(); ?>

        <article class="archive-item">
            <h2>
                <a href="<?php the_permalink(); ?>">
                    <?php the_title(); ?>
                </a>
            </h2>
            <?php the_excerpt(); ?>
        </article>

    <?php endwhile; ?>

<?php else : ?>
    <p>投稿がありません。</p>
<?php endif; ?>

</main>

<?php get_footer(); ?>
