<?php

// Check that code was called from ClassicPress with uninstallation constant declared.
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

/**
 * This plugin has no database table, no cron event, and no option of its
 * own to delete: it only reads the core rss_use_excerpt option (owned by
 * ClassicPress, not this plugin) and writes to the shared azrcrv-plugin-menu
 * option, which must NOT be deleted here since other azurecurve plugins
 * still installed on the site depend on it.
 *
 * This file exists anyway - as a documented no-op - for structural parity
 * with the rest of the azurecurve plugin family, so any future
 * plugin-specific setting has somewhere to be cleaned up without needing to
 * add this file from scratch.
 */
