<?php
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) || ! WP_UNINSTALL_PLUGIN ||
	dirname( WP_UNINSTALL_PLUGIN ) != dirname( plugin_basename( __FILE__ ) ) ) {
	exit;
}
// delete our data
global $wpdb;
// remove our settings
unregister_setting( 'gyokb_option_group', 'gyokb_option_name' );
$p_table = $wpdb->posts;
$pm_table = $wpdb->postmeta;
$tr_table = $wpdb->term_relationships;
$t_table = $wpdb->terms;
$tt_table = $wpdb->term_taxonomy;
$sql = "DELETE p, tr, pm FROM {$p_table} p LEFT JOIN {$tr_table} tr ON (p.ID = tr.object_id) LEFT JOIN {$pm_table} pm ON (p.ID = pm.post_id)
		WHERE p.post_type = 'gyo_kb';";
$wpdb->query( $sql );
$sql = "DELETE t, tt FROM {$t_table} t LEFT JOIN {$tt_table} tt ON (t.term_id = tt.term_id) WHERE tt.taxonomy IN ( 'kb_privacy' );";
$wpdb->query( $sql );
