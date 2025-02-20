<?php
/**
* Plugin Name: Disable Categories
* Description: Permite desabilitar categorias no backend e frontend, excluí-las de buscas e editar em massa.
* Version: 1.0
* Author: Sergio Alexandre de Carvalho
*/

if (!defined('ABSPATH')) {
    exit;
}

define('DISABLE_CATEGORIES_PATH', plugin_dir_path(__FILE__));
define('DISABLE_CATEGORIES_URL', plugin_dir_url(__FILE__));

require_once DISABLE_CATEGORIES_PATH . 'includes/admin-columns.php';
require_once DISABLE_CATEGORIES_PATH . 'includes/category-fields.php';
require_once DISABLE_CATEGORIES_PATH . 'includes/bulk-actions.php';
require_once DISABLE_CATEGORIES_PATH . 'includes/filter-queries.php';
