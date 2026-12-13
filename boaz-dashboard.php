<?php
/**
 * Plugin Name:       BoAZ dashboard
 * Description:       Makes the WordPress dashboard easier to use: text labels under every icon, the toolbar at the bottom of the screen on phones (also on public pages while signed in), and automatic dark mode. Only adds styles, so deactivating it brings back the normal dashboard. Switches are on your profile page.
 * Version:           1.1.3
 * Requires at least: 7.0
 * Requires PHP:      8.1
 * Author:            Book of Adamz
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       boaz-dashboard
 * Update URI:        false
 *
 * @package BOAZ_Dashboard
 */

defined( 'ABSPATH' ) || exit;

const BOAZ_DASH_VERSION = '1.1.3';

/**
 * Whether the current user has a feature on. Both are on until switched off.
 *
 * @param string   $feature "labels" or "dark".
 * @param int|null $user_id User, or null for the current one.
 */
function boaz_dash_is_on( string $feature, ?int $user_id = null ): bool {
	return 'off' !== get_user_meta( $user_id ?? get_current_user_id(), 'boaz_dash_' . $feature, true );
}

/**
 * Labels, for the dashboard and for the toolbar on public pages.
 */
function boaz_dash_enqueue_labels(): void {
	if ( is_admin_bar_showing() && boaz_dash_is_on( 'labels' ) ) {
		wp_enqueue_style( 'boaz-dash-labels', plugins_url( 'labels.css', __FILE__ ), array( 'admin-bar' ), BOAZ_DASH_VERSION );
	}
}
add_action( 'admin_enqueue_scripts', 'boaz_dash_enqueue_labels', 99 );
add_action( 'wp_enqueue_scripts', 'boaz_dash_enqueue_labels', 99 );

add_action(
	'admin_enqueue_scripts',
	static function (): void {
		if ( boaz_dash_is_on( 'dark' ) ) {
			wp_enqueue_style( 'boaz-dash-dark', plugins_url( 'dark.css', __FILE__ ), array(), BOAZ_DASH_VERSION, '(prefers-color-scheme: dark)' );
		}
	},
	99
);

/**
 * The short label for a toolbar button: a hand-picked one, or the button's own (hidden) text.
 *
 * @param string $id    Toolbar node ID.
 * @param string $title The button's HTML.
 */
function boaz_dash_toolbar_label( string $id, string $title ): string {
	$short = array(
		'menu-toggle'     => __( 'Menu', 'boaz-dashboard' ),
		'wp-logo'         => __( 'About', 'boaz-dashboard' ),
		// The same button goes to the site from the dashboard, and to the dashboard from the site.
		'site-name'       => is_admin() ? __( 'Site', 'boaz-dashboard' ) : __( 'Dashboard', 'boaz-dashboard' ),
		'my-sites'        => __( 'Sites', 'boaz-dashboard' ),
		'updates'         => __( 'Updates', 'boaz-dashboard' ),
		'edit'            => __( 'Edit', 'boaz-dashboard' ),
		'comments'        => __( 'Comments', 'boaz-dashboard' ),
		'new-content'     => __( 'New', 'boaz-dashboard' ),
		'command-palette' => __( 'Search', 'boaz-dashboard' ),
		'wpseo-menu'      => __( 'SEO', 'boaz-dashboard' ),
		'w3tc'            => __( 'Cache', 'boaz-dashboard' ),
		'my-account'      => __( 'Account', 'boaz-dashboard' ),
	);
	return $short[ $id ] ?? trim( wp_strip_all_tags( $title, true ) );
}

add_action(
	'wp_before_admin_bar_render',
	static function (): void {
		global $wp_admin_bar;
		if ( ! boaz_dash_is_on( 'labels' ) ) {
			return;
		}
		foreach ( (array) $wp_admin_bar->get_nodes() as $node ) {
			if ( $node->group || ! in_array( $node->parent, array( false, '', 'top-secondary', 'root-default' ), true ) ) {
				continue;
			}
			$label = boaz_dash_toolbar_label( $node->id, (string) $node->title );
			if ( '' !== $label ) {
				// Hidden from screen readers: the button already has its full name.
				$wp_admin_bar->add_node(
					array(
						'id'    => $node->id,
						'title' => $node->title . '<span class="boaz-label" aria-hidden="true">' . esc_html( $label ) . '</span>',
					)
				);
			}
		}
	},
	999
);

// Dark mode flips the classic editor's content too, so flip photos, videos and button links back.
// Deep reds come back too dark; a theme's editor stylesheet can set --boaz-dash-brightness to correct that.
add_filter(
	'tiny_mce_before_init',
	static function ( array $init ): array {
		if ( is_admin() && boaz_dash_is_on( 'dark' ) ) {
			$init['content_style'] = ( $init['content_style'] ?? '' ) . ' @media (prefers-color-scheme: dark) {'
				. ' img, video, iframe, a.btn, a[class*=button] { filter: brightness(var(--boaz-dash-brightness, 1)) invert(1) hue-rotate(180deg); }'
				. ' a.btn img, a[class*=button] img { filter: none; } }';
		}
		return $init;
	}
);

// The same for the block editor, whose content is in a frame that dark.css can't reach.
add_action(
	'enqueue_block_assets',
	static function (): void {
		if ( is_admin() && boaz_dash_is_on( 'dark' ) ) {
			wp_register_style( 'boaz-dash-blocks', false, array(), BOAZ_DASH_VERSION );
			wp_enqueue_style( 'boaz-dash-blocks' );
			wp_add_inline_style( 'boaz-dash-blocks', '@media (prefers-color-scheme: dark) { .editor-styles-wrapper :is(img, video, iframe, a.btn, .wp-block-button__link) { filter: brightness(var(--boaz-dash-brightness, 1)) invert(1) hue-rotate(180deg); } .editor-styles-wrapper a.btn img { filter: none; } }' );
		}
	}
);

/**
 * The two switches, on the profile page.
 *
 * @param WP_User $user User being edited.
 */
function boaz_dash_profile_fields( WP_User $user ): void {
	$fields = array(
		'labels' => __( 'Show labels under dashboard icons, and move the toolbar to the bottom on phones', 'boaz-dashboard' ),
		'dark'   => __( 'Use dark mode in the dashboard when my device is in dark mode', 'boaz-dashboard' ),
	);
	?>
	<tr>
		<th scope="row"><?php esc_html_e( 'BoAZ dashboard', 'boaz-dashboard' ); ?></th>
		<td>
			<fieldset>
				<legend class="screen-reader-text"><?php esc_html_e( 'BoAZ dashboard', 'boaz-dashboard' ); ?></legend>
				<input type="hidden" name="boaz_dash_shown" value="1">
				<?php foreach ( $fields as $key => $text ) : ?>
					<label><input type="checkbox" name="boaz_dash_<?php echo esc_attr( $key ); ?>" value="1" <?php checked( boaz_dash_is_on( $key, $user->ID ) ); ?>> <?php echo esc_html( $text ); ?></label><br>
				<?php endforeach; ?>
			</fieldset>
		</td>
	</tr>
	<?php
}
add_action( 'personal_options', 'boaz_dash_profile_fields' );

/**
 * Save the switches. WordPress has already checked the profile form's nonce at this point.
 *
 * @param int $user_id User being saved.
 */
function boaz_dash_profile_save( int $user_id ): void {
	if ( empty( $_POST['boaz_dash_shown'] ) || ! current_user_can( 'edit_user', $user_id ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		return;
	}
	foreach ( array( 'labels', 'dark' ) as $key ) {
		update_user_meta( $user_id, 'boaz_dash_' . $key, empty( $_POST[ 'boaz_dash_' . $key ] ) ? 'off' : 'on' ); // phpcs:ignore WordPress.Security.NonceVerification
	}
}
add_action( 'personal_options_update', 'boaz_dash_profile_save' );
add_action( 'edit_user_profile_update', 'boaz_dash_profile_save' );
