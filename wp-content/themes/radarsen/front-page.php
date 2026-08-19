<?php

$evenementsQuery = new WP_Query([
    'post_type'      => 'evenement',
    'orderby'        => 'date',
    'order'          => 'DESC',
    'posts_per_page' => 3
]);

?>

<?php get_header(); ?>

<main>

    <section class="hero">
        <h1>Radarsen</h1>
        <p>Explore la scène. Trouve ta prochaine vibration.</p>
    </section>


<section class="evenements">
    <h2>Événements à découvrir</h2>

    <div class="evenements-grid">

        <?php if ($evenementsQuery->have_posts()) {

            while ($evenementsQuery->have_posts()) {

                $evenementsQuery->the_post();
                ?>

                <article class="evenement">

                    <?php if (has_post_thumbnail()) { ?>
                        <a href="<?php the_permalink(); ?>">
                            <?php the_post_thumbnail('medium'); ?>
                        </a>
                    <?php } ?>

                    <h3>
                        <a href="<?php the_permalink(); ?>">
                            <?php the_title(); ?>
                        </a>
                    </h3>

                    <p><?php the_excerpt(); ?></p>

                    <a href="<?php the_permalink(); ?>">
                        Découvrir l'événement
                    </a>

                </article>

                <?php
            }

            wp_reset_postdata();

        } else {

            echo '<p>Aucun événement disponible.</p>';

        } ?>

    </div>
</section>

</main>

<?php get_footer(); ?>