<?php get_header(); ?>

<main class="single-content">

    <?php if (have_posts()) : while (have_posts()) : the_post(); ?>

        <article>
            <?php the_post_thumbnail('large'); ?>

            <h1><?php the_title(); ?></h1>

            <div class="single-text">
                <?php the_content(); ?>
            </div>

            <div class="event-genres">
                <strong>Genres :</strong>
                <?php the_tags('', ' • '); ?>
            </div>
        </article>

    <?php endwhile; endif; ?>

</main>

<?php get_footer(); ?>