<?php
/**
 * Plugin Name:       PulseCRO – Heatmaps, Popups & A/B Testing
 * Plugin URI:        https://pulsecro.com/help/install-on-wordpress/
 * Description:       Adds your PulseCRO snippet to every page. Paste your Site ID under Settings → PulseCRO.
 * Version:           1.1.0
 * Requires at least: 5.7
 * Requires PHP:      7.4
 * Author:            PulseCRO
 * Author URI:        https://pulsecro.com
 * License:           GPLv2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       pulsecro
 */

if (!defined('ABSPATH')) {
	exit;
}

define('PULSECRO_SCRIPT_BASE', 'https://app.pulsecro.com/api/ab-tool/script.min.js?id=');
define('PULSECRO_SITE_ID_RE', '/^[A-Z]{2}-[0-9]{3}-[A-Z0-9]{2}-[A-Z0-9]{2}$/');

/** Site ID from the settings, or '' when not set or not valid. */
function pulsecro_site_id() {
	$id = (string) get_option('pulsecro_site_id', '');
	return preg_match(PULSECRO_SITE_ID_RE, $id) ? $id : '';
}

/** Settings save: trim + upper-case a valid ID; keep the old value and show an error for anything else. */
function pulsecro_sanitize_site_id($value) {
	$id = strtoupper(trim((string) $value));
	if ($id === '' || preg_match(PULSECRO_SITE_ID_RE, $id)) {
		return $id;
	}
	add_settings_error('pulsecro_site_id', 'pulsecro_bad_id', __('That does not look like a PulseCRO Site ID (example: AB-123-C4-D5). In PulseCRO, open your container, click Settings and copy the Container ID.', 'pulsecro'));
	return (string) get_option('pulsecro_site_id', '');
}

function pulsecro_sanitize_checkbox($value) {
	return $value ? '1' : '';
}

/** The same snippet the PulseCRO dashboard gives (anti-flicker + async loader). $id must already be validated. */
function pulsecro_snippet_js($id) {
	return "(function(w,e,b,s,i){"
		. "if(w.localStorage&&w.localStorage.getItem('__cv_af_needed')==='1'){"
		. "var af=e.createElement('style');af.id='__cv_af';af.textContent='html{opacity:0!important;transition:opacity 0.15s}';e.head.appendChild(af);"
		. "w.__cv_aft=setTimeout(function(){var el=e.getElementById('__cv_af');if(el)el.remove();},1000);}"
		. "w.we=w.we||function(){(w.we.q=w.we.q||[]).push(arguments)};"
		. "w._settings={cid:'" . $id . "'};var origin=encodeURIComponent(w.location.origin);"
		. "s=e.getElementsByTagName('head')[0];i=e.createElement('script');i.async=1;"
		. "i.src=b+w._settings.cid+'&origin='+origin;s.appendChild(i);})(window,document,"
		. "'" . PULSECRO_SCRIPT_BASE . "');";
}

/** Front end: print the snippet as early as possible in <head>, so variants show without a flash. */
function pulsecro_print_snippet() {
	if (is_admin() || is_feed()) {
		return;
	}
	$id = pulsecro_site_id();
	if ($id === '') {
		return;
	}
	if (get_option('pulsecro_skip_admins', '') === '1' && current_user_can('manage_options')) {
		return;
	}
	wp_print_inline_script_tag(pulsecro_snippet_js($id), array('id' => 'pulsecro-snippet'));
}
add_action('wp_head', 'pulsecro_print_snippet', 1);

/* ---------- Settings → PulseCRO ---------- */

function pulsecro_register_settings() {
	register_setting('pulsecro', 'pulsecro_site_id', array('type' => 'string', 'sanitize_callback' => 'pulsecro_sanitize_site_id', 'default' => ''));
	register_setting('pulsecro', 'pulsecro_skip_admins', array('type' => 'string', 'sanitize_callback' => 'pulsecro_sanitize_checkbox', 'default' => ''));
}
add_action('admin_init', 'pulsecro_register_settings');

function pulsecro_add_settings_page() {
	add_options_page('PulseCRO', 'PulseCRO', 'manage_options', 'pulsecro', 'pulsecro_render_settings_page');
}
add_action('admin_menu', 'pulsecro_add_settings_page');

function pulsecro_render_settings_page() {
	if (!current_user_can('manage_options')) {
		return;
	}
	$id = pulsecro_site_id();
	?>
	<div class="wrap">
		<h1><?php echo esc_html__('PulseCRO', 'pulsecro'); ?></h1>
		<?php if ($id !== '') : ?>
			<div class="notice notice-success inline"><p>
				<strong><?php echo esc_html__('Installed. Now press Verify in PulseCRO.', 'pulsecro'); ?></strong>
				<?php echo esc_html__('PulseCRO loads on every page of this site.', 'pulsecro'); ?>
				<a href="https://app.pulsecro.com" target="_blank" rel="noopener"><?php echo esc_html__('Open the PulseCRO dashboard', 'pulsecro'); ?></a>
			</p></div>
		<?php else : ?>
			<div class="notice notice-info inline"><p>
				<?php echo esc_html__('Not installed yet. Paste your Site ID below.', 'pulsecro'); ?>
				<a href="https://app.pulsecro.com" target="_blank" rel="noopener"><?php echo esc_html__('No account? Sign up free', 'pulsecro'); ?></a>
			</p></div>
		<?php endif; ?>
		<form method="post" action="options.php">
			<?php settings_fields('pulsecro'); ?>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><label for="pulsecro_site_id"><?php echo esc_html__('Site ID', 'pulsecro'); ?></label></th>
					<td>
						<input name="pulsecro_site_id" id="pulsecro_site_id" type="text" class="regular-text code" placeholder="AB-123-C4-D5" value="<?php echo esc_attr((string) get_option('pulsecro_site_id', '')); ?>" />
						<p class="description"><?php echo esc_html__('In PulseCRO, open your container, click Settings and copy the Container ID (under Container details). It looks like AB-123-C4-D5.', 'pulsecro'); ?></p>
					</td>
				</tr>
				<tr>
					<th scope="row"><?php echo esc_html__('Admins', 'pulsecro'); ?></th>
					<td>
						<label><input name="pulsecro_skip_admins" type="checkbox" value="1" <?php checked(get_option('pulsecro_skip_admins', ''), '1'); ?> />
						<?php echo esc_html__("Don't load PulseCRO for logged-in admins", 'pulsecro'); ?></label>
						<p class="description"><?php echo esc_html__('Leave this off if you use the PulseCRO visual editor or preview links on this site.', 'pulsecro'); ?></p>
					</td>
				</tr>
			</table>
			<?php submit_button(); ?>
		</form>
		<p><a href="mailto:support@pulsecro.com"><?php echo esc_html__('Need help? support@pulsecro.com', 'pulsecro'); ?></a></p>
	</div>
	<?php
}

function pulsecro_action_links($links) {
	$settings = '<a href="' . esc_url(admin_url('options-general.php?page=pulsecro')) . '">' . esc_html__('Settings', 'pulsecro') . '</a>';
	return array_merge(array('settings' => $settings), $links);
}
add_filter('plugin_action_links_' . plugin_basename(__FILE__), 'pulsecro_action_links');
