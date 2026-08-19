<?php get_header(); ?>

<main class="page-content">

    <h1>Genres</h1>

    <p>Explore les événements selon tes univers musicaux.</p>

    <div class="genres-list">
        <?php
        $genres = get_tags([
    'hide_empty' => false
]);

        foreach ($genres as $genre) {
            ?>
            <a href="<?php echo get_tag_link($genre->term_id); ?>">
                <?php echo $genre->name; ?>
            </a>
            <?php
        }
        ?>
    </div>

</main>

<?php get_footer(); ?>