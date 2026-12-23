<?php
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

// Data left by versions before 1.3.0 (opt-in options, Freemius Lite entries, BFCM notice meta). Feed posts are kept.
require_once __DIR__ . '/inc/LegacyData.php';
easy_tf_remove_legacy_data();
