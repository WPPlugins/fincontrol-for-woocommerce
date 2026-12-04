<?php
/**
 * Plugin Name:       Fincontrol for WooCommerce
 * Plugin URI:        https://fincontrol.bg/woocommerce
 * Description:       Connects your WooCommerce store to Fincontrol, so every paid order, refund and payment fee is booked automatically in your accounting.
 * Version:           1.0.0
 * Requires at least: 6.5
 * Requires PHP:      7.4
 * Requires Plugins:  woocommerce
 * Author:            Fincontrol
 * Author URI:        https://fincontrol.bg
 * License:           GPLv2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       fincontrol-for-woocommerce
 * Domain Path:       /languages
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'FINCONTROL_WC_APP', 'https://app.fincontrol.bg' );

/*
 * The plugin itself never sends data anywhere. The button opens Fincontrol,
 * where the owner logs in and starts WooCommerce's own approval screen
 * (wc-auth). Only after "Approve" does WooCommerce create a read-only REST API
 * key and hand it to Fincontrol.
 */

add_action(
	'before_woocommerce_init',
	function () {
		if ( class_exists( '\Automattic\WooCommerce\Utilities\FeaturesUtil' ) ) {
			\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', __FILE__, true );
		}
	}
);

add_action(
	'init',
	function () {
		load_plugin_textdomain( 'fincontrol-for-woocommerce', false, dirname( plugin_basename( __FILE__ ) ) . '/languages' );
	}
);

add_action(
	'admin_menu',
	function () {
		add_submenu_page(
			'woocommerce',
			__( 'Fincontrol accounting', 'fincontrol-for-woocommerce' ),
			'Fincontrol',
			'manage_woocommerce',
			'fincontrol',
			'fincontrol_wc_render_page'
		);
	},
	60
);

add_filter(
	'plugin_action_links_' . plugin_basename( __FILE__ ),
	function ( $links ) {
		$url = admin_url( 'admin.php?page=fincontrol' );
		array_unshift( $links, '<a href="' . esc_url( $url ) . '">' . esc_html__( 'Connect', 'fincontrol-for-woocommerce' ) . '</a>' );
		return $links;
	}
);

/** The address of the store, as Fincontrol will reach it. */
function fincontrol_wc_store_url() {
	return untrailingslashit( home_url() );
}

function fincontrol_wc_render_page() {
	if ( ! current_user_can( 'manage_woocommerce' ) ) {
		return;
	}

	$store   = fincontrol_wc_store_url();
	$https   = 0 === strpos( $store, 'https://' );
	$connect = add_query_arg( 'store', rawurlencode( $store ), FINCONTROL_WC_APP . '/woo/connect' );
	$signup  = FINCONTROL_WC_APP . '/app/register';
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Fincontrol accounting', 'fincontrol-for-woocommerce' ); ?></h1>

		<p style="font-size:14px;max-width:720px;">
			<?php esc_html_e( 'Fincontrol is accounting software for Bulgarian companies. Once your store is connected, every night it takes the paid orders and books them on its own:', 'fincontrol-for-woocommerce' ); ?>
		</p>
		<ul style="list-style:disc;padding-left:20px;font-size:14px;max-width:720px;">
			<li><?php esc_html_e( 'an invoice for every paid order, with the order number;', 'fincontrol-for-woocommerce' ); ?></li>
			<li><?php esc_html_e( 'a credit note for every refund;', 'fincontrol-for-woocommerce' ); ?></li>
			<li><?php esc_html_e( 'payment fees and payouts to your bank, without double entries when you upload the bank statement;', 'fincontrol-for-woocommerce' ); ?></li>
			<li><?php esc_html_e( 'the sales go into your VAT ledgers (if you are VAT registered) and into the monthly audit file for the NRA.', 'fincontrol-for-woocommerce' ); ?></li>
		</ul>

		<?php if ( ! $https ) : ?>
			<div class="notice notice-warning inline"><p>
				<?php esc_html_e( 'Your store does not use HTTPS. The connection works only over HTTPS - please enable it first.', 'fincontrol-for-woocommerce' ); ?>
			</p></div>
		<?php endif; ?>

		<h2><?php esc_html_e( 'How to connect', 'fincontrol-for-woocommerce' ); ?></h2>
		<ol style="font-size:14px;max-width:720px;">
			<li><?php esc_html_e( 'Click the button below and log in to Fincontrol (or create an account).', 'fincontrol-for-woocommerce' ); ?></li>
			<li><?php esc_html_e( 'In "Connected shop", click "Connect" - your store opens and asks for permission.', 'fincontrol-for-woocommerce' ); ?></li>
			<li><?php esc_html_e( 'Click "Approve". WooCommerce creates a read-only key - with it nothing in your store can be changed.', 'fincontrol-for-woocommerce' ); ?></li>
		</ol>

		<p>
			<a class="button button-primary button-hero" href="<?php echo esc_url( $connect ); ?>" target="_blank" rel="noopener">
				<?php esc_html_e( 'Connect to Fincontrol', 'fincontrol-for-woocommerce' ); ?>
			</a>
		</p>
		<p>
			<?php esc_html_e( 'No account yet?', 'fincontrol-for-woocommerce' ); ?>
			<a href="<?php echo esc_url( $signup ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Create one', 'fincontrol-for-woocommerce' ); ?></a>.
			<?php esc_html_e( 'The "Connected shop" add-on starts at 9 EUR per month, on top of a Fincontrol plan.', 'fincontrol-for-woocommerce' ); ?>
		</p>

		<p style="color:#646970;max-width:720px;">
			<?php esc_html_e( 'To disconnect, delete the key "Fincontrol" in WooCommerce - Settings - Advanced - REST API, or remove the connection in Fincontrol.', 'fincontrol-for-woocommerce' ); ?>
		</p>
	</div>
	<?php
}
