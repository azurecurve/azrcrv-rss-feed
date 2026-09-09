<?php
/*
	instructions tab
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

$alternate_feed_type = get_alternate_feed_type();
$default_feed_url    = trailingslashit( site_url() ) . 'feed';
$alternate_feed_url  = trailingslashit( site_url() ) . 'feed/' . $alternate_feed_type;
?>

<p><?php esc_html_e( 'This plugin provides the opposite rss feed to that configured in ClassicPress; e.g. if ClassicPress is configured for a summary feed then an alternative feed called detail is created, or if ClassicPress is configured for a detailed feed then an alternative feed called summary is created.', 'azrcrv-rssf' ); ?></p>

<p><?php esc_html_e( 'Once active, both feeds can be accessed using the following paths:', 'azrcrv-rssf' ); ?></p>

<ul>
	<li><a href="<?php echo esc_url( $default_feed_url ); ?>"><?php echo esc_html( $default_feed_url ); ?></a> &mdash; <?php esc_html_e( "ClassicPress's default feed", 'azrcrv-rssf' ); ?></li>
	<li><a href="<?php echo esc_url( $alternate_feed_url ); ?>"><?php echo esc_html( $alternate_feed_url ); ?></a> &mdash; <?php esc_html_e( 'the alternate feed provided by this plugin', 'azrcrv-rssf' ); ?></li>
</ul>

<p><?php esc_html_e( 'This plugin has no settings to configure - it always provides whichever feed type is the opposite of the Site setting in Settings > Reading. If you no longer want the alternate feed available, simply deactivate the plugin.', 'azrcrv-rssf' ); ?></p>

<p><?php esc_html_e( 'This plugin is multisite compatible.', 'azrcrv-rssf' ); ?></p>
