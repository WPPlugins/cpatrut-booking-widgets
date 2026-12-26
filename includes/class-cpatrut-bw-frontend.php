<?php
/**
 * Shortcode and floating "Book now" button.
 *
 * @package Cpatrut_Booking_Widgets
 */

defined( 'ABSPATH' ) || exit;

/**
 * Front-end output.
 */
class Cpatrut_BW_Frontend {

	/**
	 * Hooks.
	 */
	public static function init() {
		add_action( 'wp_enqueue_scripts', array( 'Cpatrut_BW_Widgets', 'register_frontend_assets' ) );
		add_shortcode( 'cpatrut_booking', array( __CLASS__, 'shortcode' ) );
		add_action( 'wp_footer', array( __CLASS__, 'floating_button' ) );
	}

	/**
	 * [cpatrut_booking widget="booking" slug="" locale="" height="" align="center" class=""]
	 *
	 * @param array|string $atts Shortcode attributes.
	 * @return string
	 */
	public static function shortcode( $atts ) {
		$atts = shortcode_atts(
			array(
				'widget' => 'booking',
				'slug'   => '',
				'locale' => '',
				'height' => 0,
				'align'  => 'center',
				'class'  => '',
			),
			$atts,
			'cpatrut-booking-widgets'
		);
		return Cpatrut_BW_Widgets::render( $atts );
	}

	/**
	 * Prints the floating button and its popup.
	 */
	public static function floating_button() {
		$slug = (string) Cpatrut_BW_Settings::get( 'slug' );
		$show = (int) Cpatrut_BW_Settings::get( 'button_enabled' ) === 1 && '' !== $slug;

		/**
		 * Filters whether the floating button shows on the current page.
		 * Example: hide it on the checkout page.
		 *
		 * @param bool $show
		 */
		if ( ! apply_filters( 'cpatrut_bw_show_button', $show ) ) {
			return;
		}

		$type   = (string) Cpatrut_BW_Settings::get( 'button_widget' );
		$types  = Cpatrut_BW_Widgets::types();
		$type   = isset( $types[ $type ] ) ? $type : 'booking';
		$label  = (string) Cpatrut_BW_Settings::get( 'button_label' );
		$label  = '' !== $label ? $label : __( 'Book now', 'cpatrut-booking-widgets' );
		$color  = sanitize_hex_color( (string) Cpatrut_BW_Settings::get( 'button_color' ) );
		$color  = $color ? $color : '#111827';
		$side   = 'left' === Cpatrut_BW_Settings::get( 'button_position' ) ? 'left' : 'right';
		$url    = Cpatrut_BW_Widgets::url( $type, $slug, Cpatrut_BW_Widgets::resolve_locale() );
		$width  = (int) $types[ $type ]['max_width'];
		$height = (int) $types[ $type ]['height'];

		Cpatrut_BW_Widgets::enqueue_frontend_assets();
		?>
		<button type="button" class="cpatrut-bw-fab cpatrut-bw-fab--<?php echo esc_attr( $side ); ?>" style="--cpatrut-bw-fab-bg:<?php echo esc_attr( $color ); ?>;--cpatrut-bw-fab-fg:<?php echo esc_attr( self::text_color( $color ) ); ?>" aria-haspopup="dialog" aria-controls="cpatrut-bw-dialog" data-cpatrut-bw-open>
			<svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
			<span><?php echo esc_html( $label ); ?></span>
		</button>
		<dialog id="cpatrut-bw-dialog" class="cpatrut-bw-dialog" aria-label="<?php echo esc_attr( $types[ $type ]['title'] ); ?>" style="--cpatrut-bw-dialog-w:<?php echo (int) $width; ?>px;--cpatrut-bw-dialog-h:<?php echo (int) $height; ?>px">
			<button type="button" class="cpatrut-bw-dialog__close" data-cpatrut-bw-close aria-label="<?php esc_attr_e( 'Close', 'cpatrut-booking-widgets' ); ?>">&times;</button>
			<div class="cpatrut-bw-dialog__body" data-cpatrut-bw-src="<?php echo esc_url( $url ); ?>" data-cpatrut-bw-title="<?php echo esc_attr( $types[ $type ]['title'] ); ?>"></div>
		</dialog>
		<?php
	}

	/**
	 * Black or white text, whichever reads better on the button colour.
	 *
	 * @param string $hex #rrggbb or #rgb.
	 * @return string
	 */
	public static function text_color( $hex ) {
		$hex = ltrim( $hex, '#' );
		if ( 3 === strlen( $hex ) ) {
			$hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
		}
		$channels = array_map(
			static function ( $c ) {
				$c = hexdec( $c ) / 255;
				return $c <= 0.03928 ? $c / 12.92 : pow( ( $c + 0.055 ) / 1.055, 2.4 );
			},
			str_split( $hex, 2 )
		);
		$luminance = 0.2126 * $channels[0] + 0.7152 * $channels[1] + 0.0722 * $channels[2];
		return $luminance > 0.179 ? '#111111' : '#ffffff';
	}
}
