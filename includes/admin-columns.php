<?php
/**
 * Coluna "Status" na listagem de categorias.
 *
 * @package Disable_Categories
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Adiciona a coluna "Status" à listagem de categorias.
 *
 * @param array $columns Colunas existentes.
 * @return array
 */
function disable_categories_add_status_column( $columns ) {
	$columns['status'] = __( 'Status', 'disable-categories' );
	return $columns;
}
add_filter( 'manage_edit-category_columns', 'disable_categories_add_status_column' );

/**
 * Exibe um ícone vermelho (desabilitada) ou verde (habilitada) com base no meta "disable_category".
 *
 * @param string $content     Conteúdo atual da coluna.
 * @param string $column_name Nome da coluna.
 * @param int    $term_id     ID do termo.
 * @return string
 */
function disable_categories_fill_status_column( $content, $column_name, $term_id ) {
	if ( 'status' === $column_name ) {
		$is_disabled = get_term_meta( $term_id, 'disable_category', true );
		$content     = $is_disabled
			? '<span style="color: red; font-size: 26px;">&times;</span>'
			: '<span style="color: green; font-size: 26px;">&#10003;</span>';
	}
	return $content;
}
add_filter( 'manage_category_custom_column', 'disable_categories_fill_status_column', 10, 3 );
