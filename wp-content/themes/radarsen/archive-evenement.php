<?php get_header(); ?>

<main class="archive-content">

    <h1><?php post_type_archive_title(); ?></h1>

    <div class="evenements-grid">

        <?php if (have_posts()) : while (have_posts()) : the_post(); ?>

            <article class="evenement">

                <?php if (has_post_thumbnail()) { ?>
                    <a href="<?php the_permalink(); ?>">
                        <?php the_post_thumbnail('medium'); ?>
                    </a>
                <?php } ?>

                <h2>
                    <a href="<?php the_permalink(); ?>">
                        <?php the_title(); ?>
                    </a>
                </h2>

                <?php the_excerpt(); ?>

                <a href="<?php the_permalink(); ?>">
                    Découvrir
                </a>

            </article>

        <?php endwhile; endif; ?>

    </div>

    <?php the_posts_pagination(); ?>

</main>

<?php get_footer(); ?>