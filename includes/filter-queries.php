<?php

/* Exclui categorias desabilitadas dos resultados de busca no frontend. */
add_action('pre_get_posts', function ($query) {
    if ($query->is_search() && !is_admin() && $query->is_main_query()) {
        $disabled_categories = get_terms([
            'taxonomy' => 'category',
            'meta_query' => [
                [
                    'key' => 'disable_category',
                    'value' => '1',
                    'compare' => '='
                ]
            ],
            'fields' => 'ids'
        ]);

        if (!empty($disabled_categories)) {
            $query->set('category__not_in', $disabled_categories);
        }
    }
});

/* Filtra categorias desabilitadas para não aparecerem em dropdowns no admin. */
add_filter('get_terms', 'filter_disabled_categories_in_dropdown', 10, 3);
function filter_disabled_categories_in_dropdown($terms, $taxonomy, $args) {
    if (is_admin() && is_array($terms) && isset($taxonomy) && $taxonomy === 'category') {
        foreach ($terms as $key => $term) {
            if (is_object($term) && isset($term->term_id)) {
                $is_disabled = get_term_meta($term->term_id, 'disable_category', true);
                if ($is_disabled) {
                    unset($terms[$key]);
                }
            }
        }
    }
    return $terms;
}

/* Exclui categorias desabilitadas da API REST, especialmente para a interface do Gutenberg. */
add_filter('rest_prepare_category', 'exclude_disabled_categories_from_gutenberg', 10, 3);
function exclude_disabled_categories_from_gutenberg($response, $item, $request) {
    if (strpos($request->get_route(), '/wp/v2/categories') !== false) {
        $is_disabled = get_term_meta($item->term_id, 'disable_category', true);
        if ($is_disabled) {
            return new WP_REST_Response(null, 204);
        }
    }
    return $response;
}

/* Exclui categorias desabilitadas das queries principais no frontend. */
add_action('pre_get_posts', function ($query) {
    if (!is_admin() && $query->is_main_query()) {
        $disabled_categories = get_terms([
            'taxonomy' => 'category',
            'meta_query' => [
                [
                    'key' => 'disable_category',
                    'value' => '1',
                    'compare' => '='
                ]
            ],
            'fields' => 'ids'
        ]);

        if (!empty($disabled_categories)) {
            $query->set('category__not_in', $disabled_categories);
        }
    }
});

/* Filtra categorias desabilitadas para que não sejam exibidas, exceto em telas específicas do admin. */
add_filter('get_terms', 'filter_disabled_categories', 10, 3);
function filter_disabled_categories($terms, $taxonomies, $args) {
    if (is_array($terms) && in_array('category', (array)$taxonomies)) {
        foreach ($terms as $key => $term) {
            if (is_object($term) && isset($term->term_id)) {
                $is_disabled = get_term_meta($term->term_id, 'disable_category', true);

                if ($is_disabled && !(is_admin() && isset($_GET['taxonomy']) && $_GET['taxonomy'] === 'category' && strpos($_SERVER['REQUEST_URI'], 'edit-tags.php') !== false)) {
                    unset($terms[$key]);
                }
            }
        }
    }
    return $terms;
}
