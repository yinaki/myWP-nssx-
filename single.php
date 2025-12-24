<?php get_header(); ?>

<main class="single-content">

<?php
if ( have_posts() ) :
    while ( have_posts() ) :
        the_post();
?>

    <article class="single-article">

        <h1 class="single-title"><?php the_title(); ?></h1>

        <?php if ( has_post_thumbnail() ) : ?>
            <div class="single-thumbnail">
                <?php the_post_thumbnail('large'); ?>
            </div>
        <?php endif; ?>

        <div class="single-meta">
            <span class="single-category">
                カテゴリー：<?php the_category(', '); ?>
            </span>
        </div>

        <div class="single-body">
            <?php the_content(); ?>
        </div>

        <?php if ( has_tag() ) : ?>
            <div class="single-tags">
                <?php the_tags('', ', '); ?>
            </div>
        <?php endif; ?>

    </article>

<?php
    endwhile;
endif;
?>

</main>

<?php get_footer(); ?>
