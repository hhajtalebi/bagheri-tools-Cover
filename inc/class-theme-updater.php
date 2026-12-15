<?php
/**
 * GitHub-based theme updater.
 *
 * Updates are delivered only from published GitHub Releases.
 *
 * @package Bagheri_Tools
 */

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'BT_Theme_Updater' ) ) {
	final class BT_Theme_Updater {
		const REPOSITORY = 'hhajtalebi/bagheri-tools-Cover';
		const API_URL    = 'https://api.github.com/repos/hhajtalebi/bagheri-tools-Cover/releases/latest';
		const CACHE_KEY  = 'bt_github_latest_release';
		const CACHE_TTL  = 6 * HOUR_IN_SECONDS;

		/**
		 * Register updater hooks.
		 *
		 * @return void
		 */
		public static function init() {
			add_filter( 'pre_set_site_transient_update_themes', array( __CLASS__, 'inject_update' ) );
			add_filter( 'upgrader_source_selection', array( __CLASS__, 'fix_package_directory' ), 10, 4 );
			add_filter( 'http_request_args', array( __CLASS__, 'github_request_headers' ), 10, 2 );
		}

		/**
		 * Add GitHub API headers to requests for this repository.
		 *
		 * @param array  $args Request arguments.
		 * @param string $url  Request URL.
		 * @return array
		 */
		public static function github_request_headers( $args, $url ) {
			if ( 0 === strpos( $url, self::API_URL ) ) {
				$args['headers']['Accept']     = 'application/vnd.github+json';
				$args['headers']['User-Agent'] = 'Bagheri-Tools-WordPress-Theme-Updater';
				$args['timeout']               = 15;
			}
			return $args;
		}

		/**
		 * Retrieve the latest published release, with a short cache.
		 *
		 * @return array|false
		 */
		private static function get_latest_release() {
			$cached = get_site_transient( self::CACHE_KEY );
			if ( false !== $cached ) {
				return is_array( $cached ) ? $cached : false;
			}

			$response = wp_remote_get(
				self::API_URL,
				array(
					'timeout'     => 15,
					'redirection'  => 3,
					'headers'     => array(
						'Accept'     => 'application/vnd.github+json',
						'User-Agent' => 'Bagheri-Tools-WordPress-Theme-Updater',
					),
				)
			);

			if ( is_wp_error( $response ) || 200 !== (int) wp_remote_retrieve_response_code( $response ) ) {
				set_site_transient( self::CACHE_KEY, 'unavailable', 15 * MINUTE_IN_SECONDS );
				return false;
			}

			$release = json_decode( wp_remote_retrieve_body( $response ), true );
			if (
				! is_array( $release ) ||
				empty( $release['tag_name'] ) ||
				empty( $release['zipball_url'] ) ||
				! empty( $release['draft'] ) ||
				! empty( $release['prerelease'] )
			) {
				set_site_transient( self::CACHE_KEY, 'unavailable', 15 * MINUTE_IN_SECONDS );
				return false;
			}

			set_site_transient( self::CACHE_KEY, $release, self::CACHE_TTL );
			return $release;
		}

		/**
		 * Inject an update when a newer stable GitHub release exists.
		 *
		 * @param object $transient Theme update transient.
		 * @return object
		 */
		public static function inject_update( $transient ) {
			if ( ! is_object( $transient ) ) {
				return $transient;
			}

			$release = self::get_latest_release();
			if ( ! is_array( $release ) ) {
				return $transient;
			}

			$version = ltrim( sanitize_text_field( $release['tag_name'] ), 'vV' );
			if ( ! preg_match( '/^\d+(?:\.\d+){1,3}(?:[-+][0-9A-Za-z.-]+)?$/', $version ) ) {
				return $transient;
			}

			$current_version = defined( 'BT_VERSION' ) ? BT_VERSION : wp_get_theme( get_template() )->get( 'Version' );
			if ( ! $current_version || ! version_compare( $version, $current_version, '>' ) ) {
				return $transient;
			}

			$stylesheet = get_template();
			if ( empty( $transient->response ) || ! is_array( $transient->response ) ) {
				$transient->response = array();
			}

			$package_url = esc_url_raw( $release['zipball_url'] );
			if ( ! empty( $release['assets'] ) && is_array( $release['assets'] ) ) {
				foreach ( $release['assets'] as $asset ) {
					if (
						! empty( $asset['name'] ) &&
						'bagheri-tools-theme.zip' === $asset['name'] &&
						! empty( $asset['browser_download_url'] )
					) {
						$package_url = esc_url_raw( $asset['browser_download_url'] );
						break;
					}
				}
			}

			$transient->response[ $stylesheet ] = array(
				'theme'       => $stylesheet,
				'new_version' => $version,
				'url'         => esc_url_raw( $release['html_url'] ),
				'package'     => $package_url,
			);

			return $transient;
		}

		/**
		 * Rename GitHub's generated archive directory to the installed theme slug.
		 *
		 * @param string      $source        Unpacked source directory.
		 * @param string      $remote_source Remote source directory.
		 * @param WP_Upgrader $upgrader      Upgrader instance.
		 * @param array       $hook_extra    Upgrade metadata.
		 * @return string|WP_Error
		 */
		public static function fix_package_directory( $source, $remote_source, $upgrader, $hook_extra ) {
			if (
				! is_array( $hook_extra ) ||
				'theme' !== ( isset( $hook_extra['type'] ) ? $hook_extra['type'] : '' ) ||
				empty( $hook_extra['theme'] ) ||
				get_template() !== $hook_extra['theme']
			) {
				return $source;
			}

			global $wp_filesystem;
			if ( ! $wp_filesystem || ! $wp_filesystem->is_dir( $source ) ) {
				return new WP_Error( 'bt_updater_invalid_source', __( 'پوشه بسته به‌روزرسانی قالب معتبر نیست.', 'bagheri-tools' ) );
			}

			$source = trailingslashit( $source );
			if ( ! $wp_filesystem->exists( $source . 'style.css' ) ) {
				return new WP_Error( 'bt_updater_missing_stylesheet', __( 'فایل شناسنامه قالب در بسته به‌روزرسانی پیدا نشد.', 'bagheri-tools' ) );
			}

			$style_contents = $wp_filesystem->get_contents( $source . 'style.css' );
			if ( ! is_string( $style_contents ) || false === strpos( $style_contents, 'Theme Name:' ) ) {
				return new WP_Error( 'bt_updater_invalid_stylesheet', __( 'فایل شناسنامه بسته به‌روزرسانی معتبر نیست.', 'bagheri-tools' ) );
			}

			$theme_slug = sanitize_file_name( get_template() );
			$target     = trailingslashit( dirname( untrailingslashit( $source ) ) ) . $theme_slug;

			if ( untrailingslashit( $source ) === untrailingslashit( $target ) ) {
				return $source;
			}

			if ( $wp_filesystem->exists( $target ) ) {
				return new WP_Error( 'bt_updater_target_exists', __( 'مسیر مقصد بسته به‌روزرسانی از قبل وجود دارد؛ برای جلوگیری از حذف فایل‌ها، نصب متوقف شد.', 'bagheri-tools' ) );
			}

			if ( ! $wp_filesystem->move( $source, $target, true ) ) {
				return new WP_Error( 'bt_updater_rename_failed', __( 'تغییر نام پوشه بسته به‌روزرسانی ناموفق بود.', 'bagheri-tools' ) );
			}

			return trailingslashit( $target );
		}
	}

	BT_Theme_Updater::init();
}
