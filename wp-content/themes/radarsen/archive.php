<?php get_header(); ?>

<main class="archive-content">

    <?php if (is_tag()) {

        $genre = get_queried_object();

        $evenementsGenre = new WP_Query([
            'post_type' => 'evenement',
            'tag' => $genre->slug,
            'posts_per_page' => 10
        ]);
        ?>

        <h1>Genre : <?php echo $genre->name; ?></h1>

        <div class="evenements-grid">

            <?php if ($evenementsGenre->have_posts()) {

                while ($evenementsGenre->have_posts()) {

                    $evenementsGenre->the_post();
                    ?>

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

                    <?php
                }

                wp_reset_postdata();

            } else { ?>

                <p>Aucun événement pour ce genre.</p>

            <?php } ?>

        </div>


    <?php } else { ?>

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

    <?php } ?>

</main>

<?php get_footer(); ?>