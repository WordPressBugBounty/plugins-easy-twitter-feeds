<?php
if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Removes what versions before 1.3.0 stored: the opt-in screen's options, this plugin's entries in the
 * Freemius Lite SDK's shared options, and the BFCM notice's user meta.
 *
 * fs_lite_accounts and fs_lite_unique_id are shared by every plugin that ships Freemius Lite, so only this
 * plugin's entries are removed; the two options are deleted only when no other plugin's entry is left.
 * Feed posts are kept.
 */
function easy_tf_remove_legacy_data() {
	$slug = 'easy-twitter-feeds';

	delete_option( $slug . '-opt_in' );
	delete_option( $slug . '-marketing-allowed' );
	delete_option( $slug . '-redirect' );

	$accounts = get_option( 'fs_lite_accounts' );
	if ( is_array( $accounts ) ) {
		$others = false;
		foreach ( $accounts as $key => $entries ) {
			// Users are listed by Freemius user ID, not by plugin: they go only with the whole option.
			if ( 'users' === $key || ! is_array( $entries ) ) {
				continue;
			}
			unset( $accounts[ $key ][ $slug ] );
			if ( ! empty( $accounts[ $key ] ) ) {
				$others = true;
			}
		}

		if ( $others ) {
			update_option( 'fs_lite_accounts', $accounts, false );
		} else {
			delete_option( 'fs_lite_accounts' );
			delete_option( 'fs_lite_unique_id' );
		}
	}

	delete_metadata( 'user', 0, 'etf_bfcm_2026_dismissed', '', true );
}

// After an update from a version before 1.3.0: clean up once, while the old opt-in screen's option still exists.
add_action( 'admin_init', function () {
	if ( false !== get_option( 'easy-twitter-feeds-redirect' ) ) {
		easy_tf_remove_legacy_data();
	}
} );
