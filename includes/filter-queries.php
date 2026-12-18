<?php
/**
 * Filtros que ocultam categorias desabilitadas.
 *
 * @package Disable_Categories
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Retorna os IDs das categorias desabilitadas.
 *
 * @return int[]
 */
function disable_categories_get_disabled_ids() {
	$ids = get_terms(
		array(
			'taxonomy'   => 'category',
			'hide_empty' => false,
			'meta_query' => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
				array(
					'key'     => 'disable_category',
					'value'   => '1',
					'compare' => '=',
				),
			),
			'fields'     => 'ids',
		)
	);

	return is_array( $ids ) ? array_map( 'intval', $ids ) : array();
}

/**
 * Exclui categorias desabilitadas das queries principais no frontend (inclui buscas).
 *
 * @param WP_Query $query Query em execução.
 */
function disable_categories_exclude_from_main_query( $query ) {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}

	$disabled_categories = disable_categories_get_disabled_ids();
	if ( ! empty( $disabled_categories ) ) {
		$query->set( 'category__not_in', $disabled_categories );
	}
}
add_action( 'pre_get_posts', 'disable_categories_exclude_from_main_query' );

/**
 * Exclui categorias desabilitadas da API REST, especialmente para o Gutenberg.
 *
 * @param WP_REST_Response $response Resposta.
 * @param WP_Term          $item     Termo.
 * @param WP_REST_Request  $request  Requisição.
 * @return WP_REST_Response
 */
function disable_categories_exclude_from_rest( $response, $item, $request ) {
	if ( false !== strpos( $request->get_route(), '/wp/v2/categories' ) ) {
		if ( get_term_meta( $item->term_id, 'disable_category', true ) ) {
			return new WP_REST_Response( null, 204 );
		}
	}
	return $response;
}
add_filter( 'rest_prepare_category', 'disable_categories_exclude_from_rest', 10, 3 );

/**
 * Oculta categorias desabilitadas, exceto na tela de gerenciamento de categorias do admin.
 *
 * @param array        $terms      Termos.
 * @param string|array $taxonomies Taxonomias.
 * @param array        $args       Argumentos.
 * @return array
 */
function disable_categories_filter_terms( $terms, $taxonomies, $args ) {
	if ( ! is_array( $terms ) || ! in_array( 'category', (array) $taxonomies, true ) ) {
		return $terms;
	}

	// phpcs:disable WordPress.Security.NonceVerification.Recommended -- Somente leitura para decidir a exibição.
	$taxonomy_param = isset( $_GET['taxonomy'] ) ? sanitize_key( wp_unslash( $_GET['taxonomy'] ) ) : '';
	// phpcs:enable WordPress.Security.NonceVerification.Recommended
	$request_uri = isset( $_SERVER['REQUEST_URI'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '';
	$is_cat_list = is_admin() && 'category' === $taxonomy_param && false !== strpos( $request_uri, 'edit-tags.php' );

	if ( $is_cat_list ) {
		return $terms;
	}

	foreach ( $terms as $key => $term ) {
		if ( is_object( $term ) && isset( $term->term_id ) && get_term_meta( $term->term_id, 'disable_category', true ) ) {
			unset( $terms[ $key ] );
		}
	}
	return $terms;
}
add_filter( 'get_terms', 'disable_categories_filter_terms', 10, 3 );
