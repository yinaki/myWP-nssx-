<?php get_header(); ?>

<?php if (have_posts()): ?>
    <?php while (have_posts()):
        the_post(); ?>
        <article class="single-works">
            <div class="works-detail">
                <div class="W-detail-contentBox">
                    <div class="W-first-content">
                        <h2 class="works-datail-title"><?php the_title(); ?></h2>
                        <div class="back-page">
                            <a href="<?php echo get_post_type_archive_link('works'); ?>">Back Workspage ></a>
                        </div>
                    </div>
                    <div class="W-second-content">
                        <div class="second-content-img">
                            <?php the_post_thumbnail(); ?>
                        </div>
                        <div class="second-content-textBox">
                            <div class="second-content-text">
                                <?php the_content(); ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </article>

    <?php endwhile; ?>
<?php endif; ?>

<?php get_footer(); ?>