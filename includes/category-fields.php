<?php

/* Adiciona um campo na criação e edição de categorias para desabilitá-las no frontend, backend e buscas. */
add_action('category_add_form_fields', 'add_disable_category_field');
add_action('category_edit_form_fields', 'edit_disable_category_field');
function add_disable_category_field($taxonomy) {
    ?>
    <div class="form-field">
        <label for="disable_category"><?php esc_html_e('Desabilitar Categoria', 'disable-categories'); ?></label>
        <input type="checkbox" name="disable_category" id="disable_category" value="1">
        <p class="description"><?php esc_html_e('Marque para desabilitar esta categoria no frontend, backend e buscas.', 'disable-categories'); ?></p>
    </div>
    <?php
}

/* Exibe um checkbox na edição de categorias para permitir a desativação. */
function edit_disable_category_field($term) {
    $disable = get_term_meta($term->term_id, 'disable_category', true);
    ?>
    <tr class="form-field">
        <th scope="row" valign="top">
            <label for="disable_category"><?php esc_html_e('Desabilitar Categoria', 'disable-categories'); ?></label>
        </th>
        <td>
            <input type="checkbox" name="disable_category" id="disable_category" value="1" <?php checked($disable, 1); ?>>
            <p class="description"><?php esc_html_e('Marque para desabilitar esta categoria no frontend, backend e buscas.', 'disable-categories'); ?></p>
        </td>
    </tr>
    <?php
}

/* Salva o status de desabilitação da categoria quando criada ou editada. */
add_action('created_category', 'save_disable_category_field');
add_action('edited_category', 'save_disable_category_field');
function save_disable_category_field($term_id) {
    $disable = isset($_POST['disable_category']) ? 1 : 0;
    update_term_meta($term_id, 'disable_category', $disable);
}
