<?php
/**
 * Plugin Name: Radarsen Events
 * Description: Gestion des événements de la plateforme Radarsen.
 * Version: 1.0.0
 * Author: Lio
 */

// Empêche l'accès direct au fichier
if (!defined('ABSPATH')) {
    exit;
}

// Création du type de contenu personnalisé "Événement"
function radarsen_register_evenement()
{
    $labels = [
        'name'          => 'Événements',
        'singular_name' => 'Événement',
        'add_new'       => 'Ajouter',
        'add_new_item'  => 'Ajouter un événement',
        'edit_item'     => 'Modifier l’événement',
        'new_item'      => 'Nouvel événement',
        'view_item'     => 'Voir l’événement',
        'search_items'  => 'Rechercher des événements',
        'not_found'     => 'Aucun événement trouvé',
    ];

    $args = [
        'labels'       => $labels,
        'public'       => true,
        'has_archive'  => true,
        'rewrite'      => ['slug' => 'evenements'],
        'menu_icon'    => 'dashicons-calendar-alt',
        'show_in_rest' => true,
        'supports'     => [
            'title',
            'editor',
            'thumbnail',
            'excerpt'
        ],
        'taxonomies' => array('category', 'post_tag'),
    ];

    register_post_type('evenement', $args);
}

add_action('init', 'radarsen_register_evenement');


// Shortcode

function radarsen_events_shortcode()
{
    $evenements = new WP_Query(array(
        'post_type' => 'evenement',
        'posts_per_page' => 6
    ));

    $contenu = '';

    if ($evenements->have_posts()) {

        while ($evenements->have_posts()) {
            $evenements->the_post();

            $contenu .= '<div class="radarsen-event">';
            $contenu .= '<h2>' . esc_html(get_the_title()) . '</h2>';
            $contenu .= '<a href="' . esc_url(get_permalink()) . '">Découvrir</a>';
            $contenu .= '</div>';
        }

        wp_reset_postdata();

    } else {
        $contenu = '<p>Aucun événement disponible.</p>';
    }

    return $contenu;
}

add_shortcode('radarsen_events', 'radarsen_events_shortcode');

// API REST pour récupérer les événements

function radarsen_register_rest_route()
{
    register_rest_route(
        'radarsen/v1',
        '/evenements',
        array(
            'methods' => 'GET',
            'callback' => 'radarsen_get_evenements',
            'permission_callback' => '__return_true'
        )
    );
}

add_action('rest_api_init', 'radarsen_register_rest_route');

function radarsen_get_evenements()
{
    $evenements = new WP_Query(array(
        'post_type' => 'evenement',
        'posts_per_page' => -1
    ));

    $resultats = array();

    while ($evenements->have_posts()) {
        $evenements->the_post();

        $resultats[] = array(
            'id' => get_the_ID(),
            'titre' => get_the_title(),
            'extrait' => get_the_excerpt(),
            'lien' => get_permalink()
        );
    }

    wp_reset_postdata();

    return $resultats;
}


