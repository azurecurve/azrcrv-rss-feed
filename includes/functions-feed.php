<?php
/*
	feed registration/rendering - the plugin's core feature: expose whichever
	of the "summary" / "detail" RSS feed types is NOT already configured as
	ClassicPress's default feed (controlled by the core rss_use_excerpt
	option).

	Fixes a critical bug in the pre-2.0.0 plugin: add_feed() was registered
	with the callback name 'create_rss_feed', but the function that actually
	existed was 'azrcrv_rssf_create_rss_feed()' - a plain string mismatch.
	Visiting the alternate feed URL therefore triggered a PHP fatal error
	("Call to undefined function create_rss_feed()") instead of rendering a
	feed, on every site running the plugin. Using __NAMESPACE__ . '\\...'
	(as everywhere else in this codebase) removes the possibility of this
	particular typo recurring.
*/

/**
 * Declare the Namespace.
 */
namespace azurecurve\RSSFeed;

/**
 * Prevent direct access.
 */
if ( ! defined( 'ABSPATH' ) ) {
	die();
}

/**
 * Work out which alternate feed type ("summary" or "detail") this plugin
 * should expose - always the opposite of ClassicPress's configured feed
 * type (Settings > Reading > "For each article in a feed, show").
 */
function get_alternate_feed_type() {
	return get_option( 'rss_use_excerpt' ) ? 'detail' : 'summary';
}

/**
 * Register the alternate feed with ClassicPress.
 */
function init_rss_feed() {
	add_feed( get_alternate_feed_type(), __NAMESPACE__ . '\\create_rss_feed' );
}
add_action( 'init', __NAMESPACE__ . '\\init_rss_feed' );

/**
 * Render the alternate feed using the plugin's RSS 2.0 template.
 */
function create_rss_feed() {
	load_template( plugin_dir_path( PLUGIN_FILE ) . 'templates/rss_feed2.php' );
}
