<?php
/*
	activation / deactivation functions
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
 * Plugin activation.
 *
 * Registers the alternate feed (so its rewrite tag exists) and then flushes
 * rewrite rules once. Fixes a bug in the pre-2.0.0 plugin, which called
 * flush_rewrite_rules() unconditionally on every 'init' - i.e. on every
 * single front-end and admin request - rather than only when the set of
 * registered rewrite rules could actually have changed (activation,
 * deactivation, or a change to the underlying rss_use_excerpt option).
 */
function activate_plugin() {
	init_rss_feed();
	flush_rewrite_rules( false );
}

/**
 * Plugin deactivation. Flushes rewrite rules once more so the alternate
 * feed's rewrite tag is cleanly removed rather than left dangling until the
 * next unrelated flush.
 */
function deactivate_plugin() {
	flush_rewrite_rules( false );
}
