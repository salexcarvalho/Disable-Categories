<?php

/* Adiciona as opções "Desabilitar Categorias" e "Habilitar Categorias" às ações em massa na edição de categorias. */
add_filter('bulk_actions-edit-category', 'register_bulk_actions');
function register_bulk_actions($bulk_actions) {
    $bulk_actions['disable_category'] = __('Desabilitar Categorias', 'disable-categories');
    $bulk_actions['enable_category'] = __('Habilitar Categorias', 'disable-categories');
    return $bulk_actions;
}

/* Processa as ações em massa, atualizando o meta "disable_category"
para desabilitar ou habilitar categorias e redireciona com a contagem de itens afetados. */
add_action('handle_bulk_actions-edit-category', 'handle_bulk_actions', 10, 3);
function handle_bulk_actions($redirect_to, $doaction, $term_ids) {
    if ($doaction === 'disable_category') {
        foreach ($term_ids as $term_id) {
            update_term_meta($term_id, 'disable_category', 1);
        }
        $redirect_to = add_query_arg('bulk_disable_categories', count($term_ids), $redirect_to);
    }

    if ($doaction === 'enable_category') {
        foreach ($term_ids as $term_id) {
            delete_term_meta($term_id, 'disable_category');
        }
        $redirect_to = add_query_arg('bulk_enable_categories', count($term_ids), $redirect_to);
    }

    return $redirect_to;
}

/* Exibe uma mensagem no admin informando quantas categorias foram desabilitadas ou habilitadas após a ação em massa. */
add_action('admin_notices', 'bulk_categories_notice');
function bulk_categories_notice() {
    if (!empty($_REQUEST['bulk_disable_categories'])) {
        $count = intval($_REQUEST['bulk_disable_categories']);
        printf('<div id="message" class="updated fade"><p>' . __('%s categorias foram desabilitadas.', 'disable-categories') . '</p></div>', $count);
    }

    if (!empty($_REQUEST['bulk_enable_categories'])) {
        $count = intval($_REQUEST['bulk_enable_categories']);
        printf('<div id="message" class="updated fade"><p>' . __('%s categorias foram habilitadas.', 'disable-categories') . '</p></div>', $count);
    }
}

/* Insere uma caixa de edição inline na tela de edição em massa para permitir a desabilitação de categorias selecionadas. */
add_action('bulk_edit_custom_box', 'add_bulk_disable_category', 10, 2);
function add_bulk_disable_category($column_name, $taxonomy) {
    if ($taxonomy === 'category') {
        ?>
        <fieldset class="inline-edit-col-left">
            <div class="inline-edit-col">
                <label class="inline-edit-group">
                    <span class="title"><?php esc_html_e('Desabilitar Categoria', 'disable-categories'); ?></span>
                    <input type="checkbox" name="bulk_disable_category" value="1">
                    <?php esc_html_e('Marque para desabilitar as categorias selecionadas.', 'disable-categories'); ?>
                </label>
            </div>
        </fieldset>
        <?php
    }
}

/* Salva a alteração do status "disable_category" durante a edição em massa ao atualizar o meta da categoria. */
add_action('edited_category', 'bulk_save_disable_category');
function bulk_save_disable_category($term_id) {
    if (isset($_REQUEST['bulk_disable_category'])) {
        $disable = $_REQUEST['bulk_disable_category'] ? 1 : 0;
        update_term_meta($term_id, 'disable_category', $disable);
    }
}

/* Enfileira o script JavaScript necessário para a funcionalidade de edição em massa de categorias no admin. */
add_action('admin_enqueue_scripts', 'enqueue_bulk_edit_script');
function enqueue_bulk_edit_script() {
    wp_enqueue_script(
        'disable-categories-bulk-edit',
        plugin_dir_url(dirname(__FILE__)) . 'assets/js/bulk-edit.js',
        ['jquery'],
        '1.0',
        true
    );
}

/* Processa a requisição AJAX para atualizar o status das categorias (desabilitar/habilitar) após verificar as permissões do usuário. */
add_action('wp_ajax_bulk_edit_disable_categories', 'process_bulk_disable_categories');
function process_bulk_disable_categories() {
    if (!current_user_can('edit_posts')) {
        wp_send_json_error(__('Você não tem permissão para realizar essa ação.', 'disable-categories'));
    }

    $term_ids = isset($_POST['term_ids']) ? array_map('intval', $_POST['term_ids']) : [];
    $disable = isset($_POST['disable']) && $_POST['disable'] == 1;

    foreach ($term_ids as $term_id) {
        update_term_meta($term_id, 'disable_category', $disable);
    }

    wp_send_json_success(__('Categorias atualizadas com sucesso.', 'disable-categories'));
}
