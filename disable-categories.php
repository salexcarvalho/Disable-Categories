<?php
/**
 * Plugin Name:       Disable Categories
 * Plugin URI:        https://github.com/salexcarvalho/Disable-Categories
 * Description:       Disable categories on the back end and front end, exclude them from searches and bulk edit their status.
 * Version:           1.0
 * Requires at least: 5.0
 * Requires PHP:      7.2
 * Author:            Sergio Alexandre de Carvalho
 * Author URI:        https://github.com/salexcarvalho
 * License:           GPLv2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       disable-categories
 *
 * @package Disable_Categories
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'DISABLE_CATEGORIES_VERSION', '1.0' );
define( 'DISABLE_CATEGORIES_PATH', plugin_dir_path( __FILE__ ) );
define( 'DISABLE_CATEGORIES_URL', plugin_dir_url( __FILE__ ) );

require_once DISABLE_CATEGORIES_PATH . 'includes/admin-columns.php';
require_once DISABLE_CATEGORIES_PATH . 'includes/category-fields.php';
require_once DISABLE_CATEGORIES_PATH . 'includes/bulk-actions.php';
require_once DISABLE_CATEGORIES_PATH . 'includes/filter-queries.php';
