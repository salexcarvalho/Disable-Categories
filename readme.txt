=== Disable Categories ===
Contributors: salexcarvalho
Tags: categories, hide categories, bulk edit, search, taxonomy
Requires at least: 5.0
Tested up to: 7.2
Requires PHP: 7.2
Stable tag: 1.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Disable categories on the front end and back end, exclude them from searches and enable or disable them in bulk.

== Description ==

Disable Categories lets you mark categories as "disabled" so they stop showing up in your site, in search results and in the REST API, without deleting them or their posts' assignments.

**Features**

* **Bulk actions:** disable or enable several categories at once on the Categories screen.
* **Status column:** a "Status" column on the categories list shows a red (disabled) or green (enabled) icon.
* **Category field:** a "Disable Category" checkbox on the add and edit category forms.
* **Filtering:** disabled categories are removed from front-end term lists, main queries (including search) and the block editor REST API.

*Nota (PT-BR):* o plugin acompanha textos de interface em português do Brasil.

== Installation ==

1. Upload the plugin folder to `/wp-content/plugins/`, or install the ZIP through **Plugins > Add New**.
2. Activate the plugin through the **Plugins** menu.
3. Go to **Posts > Categories** and use the "Disable Category" checkbox or the bulk actions.

== Frequently Asked Questions ==

= Does it delete the category? =

No. The category and its assignments are kept; it is only hidden. Untick "Disable Category" to bring it back.

= Do disabled categories appear on the Categories admin screen? =

Yes, so you can re-enable them.

= Does it work with custom taxonomies? =

No. Only the default `category` taxonomy is supported in this version.

== Changelog ==

= 1.0 =
* Initial release.
* Security hardening: nonces and capability checks on all save and AJAX actions, escaped output, prefixed functions.

== Upgrade Notice ==

= 1.0 =
Initial release.
