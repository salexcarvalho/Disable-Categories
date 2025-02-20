<?php

/** Adiciona a coluna "Status" à listagem de categorias e exibe um ícone de desabilitado
 * (vermelho) ou habilitado (verde) com base no valor do meta "disable_category" **/
add_filter('manage_edit-category_columns', 'add_status_column');
function add_status_column($columns) {
    $columns['status'] = __('Status', 'disable-categories');
    return $columns;
}

/** Adiciona a coluna "Status" na listagem de categorias do admin e exibe um ícone vermelho (×)
 * se a categoria estiver desabilitada ou um ícone verde (✓) caso contrário, baseado no meta "disable_category". **/
add_filter('manage_category_custom_column', 'fill_status_column', 10, 3);
function fill_status_column($content, $column_name, $term_id) {
    if ($column_name === 'status') {
        $is_disabled = get_term_meta($term_id, 'disable_category', true);
        $content = $is_disabled
            ? '<span style="color: red; font-size: 26px;">&times;</span>'
            : '<span style="color: green; font-size: 26px;">&#10003;</span>';
    }
    return $content;
}
