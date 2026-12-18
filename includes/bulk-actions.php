<?php
/**
 * Ações em massa para habilitar/desabilitar categorias.
 *
 * @package Disable_Categories
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Adiciona "Desabilitar Categorias" e "Habilitar Categorias" às ações em massa.
 *
 * @param array $bulk_actions Ações existentes.
 * @return array
 */
function disable_categories_register_bulk_actions( $bulk_actions ) {
	$bulk_actions['disable_category'] = __( 'Desabilitar Categorias', 'disable-categories' );
	$bulk_actions['enable_category']  = __( 'Habilitar Categorias', 'disable-categories' );
	return $bulk_actions;
}
add_filter( 'bulk_actions-edit-category', 'disable_categories_register_bulk_actions' );

/**
 * Processa as ações em massa e redireciona com a contagem de itens afetados.
 *
 * @param string $redirect_to URL de redirecionamento.
 * @param string $doaction    Ação executada.
 * @param array  $term_ids    IDs dos termos selecionados.
 * @return string
 */
function disable_categories_handle_bulk_actions( $redirect_to, $doaction, $term_ids ) {
	if ( ! current_user_can( 'manage_categories' ) ) {
		return $redirect_to;
	}

	$term_ids = array_map( 'absint', (array) $term_ids );

	if ( 'disable_category' === $doaction ) {
		foreach ( $term_ids as $term_id ) {
			update_term_meta( $term_id, 'disable_category', 1 );
		}
		$redirect_to = add_query_arg( 'bulk_disable_categories', count( $term_ids ), $redirect_to );
	}

	if ( 'enable_category' === $doaction ) {
		foreach ( $term_ids as $term_id ) {
			delete_term_meta( $term_id, 'disable_category' );
		}
		$redirect_to = add_query_arg( 'bulk_enable_categories', count( $term_ids ), $redirect_to );
	}

	return $redirect_to;
}
add_filter( 'handle_bulk_actions-edit-category', 'disable_categories_handle_bulk_actions', 10, 3 );

/**
 * Exibe um aviso no admin com a quantidade de categorias afetadas pela ação em massa.
 */
function disable_categories_bulk_notice() {
	// phpcs:disable WordPress.Security.NonceVerification.Recommended -- Apenas exibe uma contagem.
	if ( ! empty( $_GET['bulk_disable_categories'] ) ) {
		$count = absint( $_GET['bulk_disable_categories'] );
		/* translators: %s: número de categorias. */
		$message = sprintf( __( '%s categorias foram desabilitadas.', 'disable-categories' ), number_format_i18n( $count ) );
		printf( '<div id="message" class="updated fade"><p>%s</p></div>', esc_html( $message ) );
	}

	if ( ! empty( $_GET['bulk_enable_categories'] ) ) {
		$count = absint( $_GET['bulk_enable_categories'] );
		/* translators: %s: número de categorias. */
		$message = sprintf( __( '%s categorias foram habilitadas.', 'disable-categories' ), number_format_i18n( $count ) );
		printf( '<div id="message" class="updated fade"><p>%s</p></div>', esc_html( $message ) );
	}
	// phpcs:enable WordPress.Security.NonceVerification.Recommended
}
add_action( 'admin_notices', 'disable_categories_bulk_notice' );

/**
 * Insere uma caixa na edição em massa para desabilitar as categorias selecionadas.
 *
 * @param string $column_name Nome da coluna.
 * @param string $taxonomy    Taxonomia.
 */
function disable_categories_add_bulk_field( $column_name, $taxonomy ) {
	if ( 'category' !== $taxonomy ) {
		return;
	}
	wp_nonce_field( 'disable_categories_bulk', 'disable_categories_bulk_nonce' );
	?>
	<fieldset class="inline-edit-col-left">
		<div class="inline-edit-col">
			<label class="inline-edit-group">
				<span class="title"><?php esc_html_e( 'Desabilitar Categoria', 'disable-categories' ); ?></span>
				<input type="checkbox" name="bulk_disable_category" value="1">
				<?php esc_html_e( 'Marque para desabilitar as categorias selecionadas.', 'disable-categories' ); ?>
			</label>
		</div>
	</fieldset>
	<?php
}
add_action( 'bulk_edit_custom_box', 'disable_categories_add_bulk_field', 10, 2 );

/**
 * Salva o status "disable_category" durante a edição em massa.
 *
 * @param int $term_id ID do termo.
 */
function disable_categories_bulk_save( $term_id ) {
	if ( ! isset( $_REQUEST['bulk_disable_category'], $_REQUEST['disable_categories_bulk_nonce'] ) ) {
		return;
	}

	$nonce = sanitize_text_field( wp_unslash( $_REQUEST['disable_categories_bulk_nonce'] ) );
	if ( ! wp_verify_nonce( $nonce, 'disable_categories_bulk' ) || ! current_user_can( 'manage_categories' ) ) {
		return;
	}

	if ( absint( wp_unslash( $_REQUEST['bulk_disable_category'] ) ) ) {
		update_term_meta( $term_id, 'disable_category', 1 );
	} else {
		delete_term_meta( $term_id, 'disable_category' );
	}
}
add_action( 'edited_category', 'disable_categories_bulk_save' );

/**
 * Enfileira o script de edição em massa na tela de categorias.
 *
 * @param string $hook_suffix Página atual do admin.
 */
function disable_categories_enqueue_bulk_edit_script( $hook_suffix ) {
	if ( 'edit-tags.php' !== $hook_suffix ) {
		return;
	}

	wp_enqueue_script(
		'disable-categories-bulk-edit',
		DISABLE_CATEGORIES_URL . 'assets/js/bulk-edit.js',
		array( 'jquery' ),
		DISABLE_CATEGORIES_VERSION,
		true
	);
	wp_localize_script(
		'disable-categories-bulk-edit',
		'DisableCategories',
		array( 'nonce' => wp_create_nonce( 'disable_categories_ajax' ) )
	);
}
add_action( 'admin_enqueue_scripts', 'disable_categories_enqueue_bulk_edit_script' );

/**
 * Atualiza via AJAX o status das categorias, após validar nonce e permissões.
 */
function disable_categories_ajax_bulk_disable() {
	check_ajax_referer( 'disable_categories_ajax', 'nonce' );

	if ( ! current_user_can( 'manage_categories' ) ) {
		wp_send_json_error( __( 'Você não tem permissão para realizar essa ação.', 'disable-categories' ), 403 );
	}

	$term_ids = isset( $_POST['term_ids'] ) ? array_map( 'absint', (array) wp_unslash( $_POST['term_ids'] ) ) : array();
	$disable  = isset( $_POST['disable'] ) && 1 === absint( wp_unslash( $_POST['disable'] ) );

	foreach ( $term_ids as $term_id ) {
		if ( $disable ) {
			update_term_meta( $term_id, 'disable_category', 1 );
		} else {
			delete_term_meta( $term_id, 'disable_category' );
		}
	}

	wp_send_json_success( __( 'Categorias atualizadas com sucesso.', 'disable-categories' ) );
}
add_action( 'wp_ajax_bulk_edit_disable_categories', 'disable_categories_ajax_bulk_disable' );
