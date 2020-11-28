<?php

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) || ! WP_UNINSTALL_PLUGIN ||
	dirname( WP_UNINSTALL_PLUGIN ) != dirname( plugin_basename( __FILE__ ) ) ) {
	exit;
}

// get our global db
global $wpdb;

// remove our settings
unregister_setting( 'kp_kb_option_group', 'kp_kb_option_name' );

// setup our tables
$p_table = $wpdb -> posts;
$pm_table = $wpdb -> postmeta;
$tr_table = $wpdb -> term_relationships;
$t_table = $wpdb -> terms;
$tt_table = $wpdb -> term_taxonomy;

// remove the posts
$sql = "DELETE p, tr, pm FROM {$p_table} p LEFT JOIN {$tr_table} tr ON (p.ID = tr.object_id) LEFT JOIN {$pm_table} pm ON (p.ID = pm.post_id)
		WHERE p.post_type = 'kp_kb';";
$wpdb->query( $sql );

// remove the taxonomies
$sql = "DELETE t, tt FROM {$t_table} t LEFT JOIN {$tt_table} tt ON (t.term_id = tt.term_id) WHERE tt.taxonomy IN ( 'kb_privacy' );";
$wpdb->query( $sql );
