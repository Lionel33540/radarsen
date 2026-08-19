<?php get_header(); ?>

<main class="page-content">

    <?php if (have_posts()) : while (have_posts()) : the_post(); ?>

        <article>
            <h1><?php the_title(); ?></h1>

            <?php the_post_thumbnail(); ?>

            <?php the_content(); ?>
        </article>

    <?php endwhile; endif; ?>

</main>

<?php get_footer(); ?>