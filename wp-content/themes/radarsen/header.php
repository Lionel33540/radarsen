<!doctype html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=yes, initial-scale=1.0">

    <meta name="description"
          content="Radarsen permet de découvrir des événements musicaux à Bordeaux et en Gironde selon les genres et les univers musicaux.">

    <?php wp_head(); ?>
</head>

<body>

<header class="header">

    <div class="header-logo">
        <a href="<?php echo home_url('/'); ?>">
            <?php bloginfo('name'); ?>
        </a>
    </div>

    <?php wp_nav_menu(array(
        'theme_location' => 'main'
    )); ?>

</header>