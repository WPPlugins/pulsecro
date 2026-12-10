<?php
// Removes the plugin's settings when it is deleted from the Plugins screen.
if (!defined('WP_UNINSTALL_PLUGIN')) {
	exit;
}
delete_option('pulsecro_site_id');
delete_option('pulsecro_skip_admins');
