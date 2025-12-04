<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'wp_ajax_apaf_search_properties', 'apaf_search_properties' );
add_action( 'wp_ajax_nopriv_apaf_search_properties', 'apaf_search_properties' );

function apaf_search_properties() {
    check_ajax_referer( 'apaf_search_nonce', 'nonce' );

    $args = array(
        'post_type'      => 'imovel',
        'post_status'    => 'publish',
        'posts_per_page' => -1, // Or a limit with pagination
        'tax_query'      => array( 'relation' => 'AND' ),
        'meta_query'     => array( 'relation' => 'AND' ),
    );

    // 1. Taxonomies

    // Cidade
    if ( ! empty( $_POST['cidade'] ) ) {
        $args['tax_query'][] = array(
            'taxonomy' => 'cidade',
            'field'    => 'slug',
            'terms'    => sanitize_text_field( $_POST['cidade'] ),
        );
    }

    // Bairro
    if ( ! empty( $_POST['bairro'] ) ) {
        $args['tax_query'][] = array(
            'taxonomy' => 'bairro',
            'field'    => 'slug',
            'terms'    => sanitize_text_field( $_POST['bairro'] ),
        );
    }

    // Pretensao (From Sticky Bar or Hidden Field)
    if ( ! empty( $_POST['pretensao'] ) ) {
        $args['tax_query'][] = array(
            'taxonomy' => 'pretensao',
            'field'    => 'slug',
            'terms'    => sanitize_text_field( $_POST['pretensao'] ),
        );
    }

    // Tipo do Imóvel (Checkboxes - can be multiple)
    if ( ! empty( $_POST['tipo_imovel'] ) && is_array( $_POST['tipo_imovel'] ) ) {
        $args['tax_query'][] = array(
            'taxonomy' => 'tipo_imovel',
            'field'    => 'slug',
            'terms'    => array_map( 'sanitize_text_field', $_POST['tipo_imovel'] ),
            'operator' => 'IN',
        );
    }

    // 2. Meta Keys

    // Rua (LIKE)
    if ( ! empty( $_POST['rua'] ) ) {
        $args['meta_query'][] = array(
            'key'     => 'rua',
            'value'   => sanitize_text_field( $_POST['rua'] ),
            'compare' => 'LIKE',
        );
    }

    // Preço (BETWEEN)
    $min_price = isset( $_POST['min_price'] ) ? floatval( $_POST['min_price'] ) : 0;
    $max_price = isset( $_POST['max_price'] ) ? floatval( $_POST['max_price'] ) : 1000000;

    // Check if defaults were sent, if so, we might skip filtering if we want to be less strict,
    // but typically explicit filtering is safer.
    $args['meta_query'][] = array(
        'key'     => 'preco_venda',
        'value'   => array( $min_price, $max_price ),
        'type'    => 'NUMERIC',
        'compare' => 'BETWEEN',
    );

    // Quartos (>=, 0 = ALL)
    $quartos = isset( $_POST['quartos'] ) ? intval( $_POST['quartos'] ) : 0;
    if ( $quartos > 0 ) {
        $args['meta_query'][] = array(
            'key'     => 'quartos',
            'value'   => $quartos,
            'type'    => 'NUMERIC',
            'compare' => '>=',
        );
    }

    // Banheiros (>=, 0 = ALL)
    $banheiros = isset( $_POST['banheiros'] ) ? intval( $_POST['banheiros'] ) : 0;
    if ( $banheiros > 0 ) {
        $args['meta_query'][] = array(
            'key'     => 'banheiros',
            'value'   => $banheiros,
            'type'    => 'NUMERIC',
            'compare' => '>=',
        );
    }

    // Vagas (>=, 0 = ALL)
    $vagas = isset( $_POST['vagas'] ) ? intval( $_POST['vagas'] ) : 0;
    if ( $vagas > 0 ) {
        $args['meta_query'][] = array(
            'key'     => 'vagas_de_garagem',
            'value'   => $vagas,
            'type'    => 'NUMERIC',
            'compare' => '>=',
        );
    }

    // Query
    $query = new WP_Query( $args );

    if ( $query->have_posts() ) {
        while ( $query->have_posts() ) {
            $query->the_post();

            // Get Data for Template
            $price = get_post_meta( get_the_ID(), 'preco_venda', true );
            $quartos = get_post_meta( get_the_ID(), 'quartos', true );
            $banheiros = get_post_meta( get_the_ID(), 'banheiros', true );
            $vagas = get_post_meta( get_the_ID(), 'vagas_de_garagem', true );
            $thumb = get_the_post_thumbnail_url( get_the_ID(), 'medium' );
            if ( ! $thumb ) { $thumb = 'https://via.placeholder.com/400x300'; }

            include APAF_PATH . 'templates/card-imovel.php';
        }
        wp_reset_postdata();
    } else {
        echo '<div class="apaf-no-results">Nenhum imóvel encontrado.</div>';
    }

    die();
}
