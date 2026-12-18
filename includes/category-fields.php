<?php
/**
 * Campo "Desabilitar Categoria" nos formulários de criação e edição.
 *
 * @package Disable_Categories
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Exibe o checkbox no formulário de criação de categoria.
 *
 * @param string $taxonomy Taxonomia.
 */
function disable_categories_add_field( $taxonomy ) {
	wp_nonce_field( 'disable_categories_save', 'disable_categories_nonce' );
	?>
	<div class="form-field">
		<label for="disable_category"><?php esc_html_e( 'Desabilitar Categoria', 'disable-categories' ); ?></label>
		<input type="checkbox" name="disable_category" id="disable_category" value="1">
		<p class="description"><?php esc_html_e( 'Marque para desabilitar esta categoria no frontend, backend e buscas.', 'disable-categories' ); ?></p>
	</div>
	<?php
}
add_action( 'category_add_form_fields', 'disable_categories_add_field' );

/**
 * Exibe o checkbox no formulário de edição de categoria.
 *
 * @param WP_Term $term Termo em edição.
 */
function disable_categories_edit_field( $term ) {
	$disable = get_term_meta( $term->term_id, 'disable_category', true );
	wp_nonce_field( 'disable_categories_save', 'disable_categories_nonce' );
	?>
	<tr class="form-field">
		<th scope="row" valign="top">
			<label for="disable_category"><?php esc_html_e( 'Desabilitar Categoria', 'disable-categories' ); ?></label>
		</th>
		<td>
			<input type="checkbox" name="disable_category" id="disable_category" value="1" <?php checked( $disable, 1 ); ?>>
			<p class="description"><?php esc_html_e( 'Marque para desabilitar esta categoria no frontend, backend e buscas.', 'disable-categories' ); ?></p>
		</td>
	</tr>
	<?php
}
add_action( 'category_edit_form_fields', 'disable_categories_edit_field' );

/**
 * Salva o status de desabilitação ao criar ou editar a categoria.
 * Só grava quando o formulário completo (com nonce) foi enviado, o que evita
 * reabilitar a categoria durante a edição rápida.
 *
 * @param int $term_id ID do termo.
 */
function disable_categories_save_field( $term_id ) {
	if ( ! isset( $_POST['disable_categories_nonce'] ) ) {
		return;
	}

	$nonce = sanitize_text_field( wp_unslash( $_POST['disable_categories_nonce'] ) );
	if ( ! wp_verify_nonce( $nonce, 'disable_categories_save' ) ) {
		return;
	}

	if ( ! current_user_can( 'manage_categories' ) ) {
		return;
	}

	if ( isset( $_POST['disable_category'] ) ) {
		update_term_meta( $term_id, 'disable_category', 1 );
	} else {
		delete_term_meta( $term_id, 'disable_category' );
	}
}
add_action( 'created_category', 'disable_categories_save_field' );
add_action( 'edited_category', 'disable_categories_save_field' );
