<?php
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	die;
}
// Delete our option.
delete_site_option( 'auto_update_deactivated_plugins' );
delete_site_option( 'auto_activate_auto_updates_themes_initialized' );
