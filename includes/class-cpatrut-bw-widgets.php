<?php
/**
 * Widget catalogue, URL building and iframe rendering.
 *
 * @package Cpatrut_Booking_Widgets
 */

defined( 'ABSPATH' ) || exit;

/**
 * Knows every widget type and how to embed it.
 */
class Cpatrut_BW_Widgets {

	/** Locales the widget pages on pointr.org are served in. */
	const LOCALES = array( 'en', 'de', 'es', 'fr', 'it', 'pt', 'ro' );

	/**
	 * Widget types with the recommended iframe size.
	 *
	 * @return array<string, array{label: string, height: int, max_width: int, title: string}>
	 */
	public static function types() {
		return array(
			'booking'               => array(
				'label'     => __( 'Booking', 'cpatrut-booking-widgets' ),
				'height'    => 720,
				'max_width' => 480,
				'title'     => __( 'Book an appointment', 'cpatrut-booking-widgets' ),
			),
			'services-availability' => array(
				'label'     => __( 'Services + availability', 'cpatrut-booking-widgets' ),
				'height'    => 720,
				'max_width' => 760,
				'title'     => __( 'Services and availability', 'cpatrut-booking-widgets' ),
			),
			'availability'          => array(
				'label'     => __( 'Live availability', 'cpatrut-booking-widgets' ),
				'height'    => 420,
				'max_width' => 480,
				'title'     => __( 'Live availability', 'cpatrut-booking-widgets' ),
			),
			'calendar'              => array(
				'label'     => __( 'Full calendar', 'cpatrut-booking-widgets' ),
				'height'    => 820,
				'max_width' => 900,
				'title'     => __( 'Booking calendar', 'cpatrut-booking-widgets' ),
			),
			'reviews'               => array(
				'label'     => __( 'Reviews', 'cpatrut-booking-widgets' ),
				'height'    => 760,
				'max_width' => 760,
				'title'     => __( 'Verified customer reviews', 'cpatrut-booking-widgets' ),
			),
			'business-card'         => array(
				'label'     => __( 'Mini business card', 'cpatrut-booking-widgets' ),
				'height'    => 360,
				'max_width' => 420,
				'title'     => __( 'Business card', 'cpatrut-booking-widgets' ),
			),
		);
	}

	/**
	 * Base URL of the booking service. Override with the CPATRUT_BW_BASE_URL constant
	 * (e.g. for staging) or the `cpatrut_bw_base_url` filter. Default https://pointr.org.
	 *
	 * @return string Base URL without trailing slash.
	 */
	public static function base_url() {
		$base = defined( 'CPATRUT_BW_BASE_URL' ) ? CPATRUT_BW_BASE_URL : 'https://pointr.org';
		$base = apply_filters( 'cpatrut_bw_base_url', $base );
		return untrailingslashit( esc_url_raw( $base ) );
	}

	/**
	 * Origin (scheme://host[:port]) of the base URL, used to verify postMessage events.
	 * Messages are accepted only from this origin (https://pointr.org unless overridden).
	 *
	 * @return string
	 */
	public static function base_origin() {
		$parts = wp_parse_url( self::base_url() );
		if ( empty( $parts['scheme'] ) || empty( $parts['host'] ) ) {
			return 'https://pointr.org';
		}
		return $parts['scheme'] . '://' . $parts['host'] . ( isset( $parts['port'] ) ? ':' . $parts['port'] : '' );
	}

	/**
	 * Turns whatever the owner pasted (slug, booking-page URL or widget URL) into a slug.
	 *
	 * @param string $input Raw input.
	 * @return string Slug, or '' if nothing usable.
	 */
	public static function sanitize_slug( $input ) {
		$input = trim( (string) $input );
		if ( '' === $input ) {
			return '';
		}
		if ( preg_match( '#^https?://#i', $input ) ) {
			$path     = (string) wp_parse_url( $input, PHP_URL_PATH );
			$segments = array_values( array_filter( explode( '/', $path ), 'strlen' ) );
			// /{locale}/widget/{type}/{slug} → slug follows the widget type.
			$widget_at = array_search( 'widget', $segments, true );
			if ( false !== $widget_at && isset( $segments[ $widget_at + 2 ] ) ) {
				$input = $segments[ $widget_at + 2 ];
			} elseif ( $segments ) {
				$input = end( $segments );
			} else {
				return '';
			}
		}
		return sanitize_title( rawurldecode( $input ) );
	}

	/**
	 * Picks the widget locale: explicit value, else the setting, else the site language.
	 *
	 * @param string $locale Requested locale or '' / 'auto'.
	 * @return string One of self::LOCALES.
	 */
	public static function resolve_locale( $locale = '' ) {
		$locale = strtolower( (string) $locale );
		if ( '' === $locale || 'auto' === $locale ) {
			$locale = (string) Cpatrut_BW_Settings::get( 'locale' );
		}
		if ( '' === $locale || 'auto' === $locale ) {
			$locale = strtolower( substr( determine_locale(), 0, 2 ) );
		}
		// Accept regional tags such as pt-BR / pt_BR.
		$locale = strtolower( substr( $locale, 0, 2 ) );
		return in_array( $locale, self::LOCALES, true ) ? $locale : 'en';
	}

	/**
	 * Builds the widget URL.
	 *
	 * @param string $type   Widget type.
	 * @param string $slug   Business slug.
	 * @param string $locale Locale.
	 * @return string
	 */
	public static function url( $type, $slug, $locale ) {
		$url = sprintf(
			'%s/%s/widget/%s/%s',
			self::base_url(),
			rawurlencode( $locale ),
			rawurlencode( $type ),
			rawurlencode( $slug )
		);
		/**
		 * Filters the widget URL, e.g. to add tracking parameters.
		 *
		 * @param string $url    Widget URL.
		 * @param string $type   Widget type.
		 * @param string $slug   Business slug.
		 * @param string $locale Locale.
		 */
		return apply_filters( 'cpatrut_bw_widget_url', $url, $type, $slug, $locale );
	}

	/**
	 * Renders a widget iframe.
	 *
	 * @param array $args {
	 *     @type string $widget Widget type. Default 'booking'.
	 *     @type string $slug   Business slug or URL. Default: the slug from settings.
	 *     @type string $locale Locale or 'auto'.
	 *     @type int    $height Height in px. Default: recommended height.
	 *     @type string $align  'left', 'center' or 'right'. Default 'center'.
	 *     @type string $class  Extra CSS classes for the wrapper.
	 * }
	 * @return string HTML.
	 */
	public static function render( $args ) {
		$args  = wp_parse_args(
			$args,
			array(
				'widget' => 'booking',
				'slug'   => '',
				'locale' => '',
				'height' => 0,
				'align'  => 'center',
				'class'  => '',
			)
		);
		$types = self::types();
		$type  = isset( $types[ $args['widget'] ] ) ? $args['widget'] : 'booking';
		$spec  = $types[ $type ];

		$slug = self::sanitize_slug( $args['slug'] );
		if ( '' === $slug ) {
			$slug = (string) Cpatrut_BW_Settings::get( 'slug' );
		}
		if ( '' === $slug ) {
			if ( current_user_can( 'manage_options' ) ) {
				return '<p class="cpatrut-bw-widget-notice">' . sprintf(
					/* translators: %s: link to the plugin settings */
					esc_html__( 'Cpatrut Booking Widgets: add your business link in %s to show the booking widget. Only admins see this message.', 'cpatrut-booking-widgets' ),
					'<a href="' . esc_url( admin_url( 'options-general.php?page=cpatrut-booking-widgets' ) ) . '">' . esc_html__( 'Settings → Cpatrut Booking Widgets', 'cpatrut-booking-widgets' ) . '</a>'
				) . '</p>';
			}
			return '';
		}

		$height = absint( $args['height'] );
		$height = $height >= 200 ? min( $height, 4000 ) : $spec['height'];
		$align  = in_array( $args['align'], array( 'left', 'center', 'right' ), true ) ? $args['align'] : 'center';
		$locale = self::resolve_locale( $args['locale'] );

		self::enqueue_frontend_assets();

		$classes = array( 'cpatrut-bw-widget', 'cpatrut-bw-widget--' . $type, 'cpatrut-bw-widget--align-' . $align );
		foreach ( preg_split( '/\s+/', (string) $args['class'] ) as $extra ) {
			$extra = sanitize_html_class( $extra );
			if ( '' !== $extra ) {
				$classes[] = $extra;
			}
		}

		return sprintf(
			'<div class="%1$s" style="max-width:%2$dpx"><iframe class="cpatrut-bw-widget__frame" src="%3$s" width="100%%" height="%4$d" title="%5$s" loading="lazy" referrerpolicy="strict-origin-when-cross-origin" data-cpatrut-bw-widget="%6$s"></iframe></div>',
			esc_attr( implode( ' ', $classes ) ),
			(int) $spec['max_width'],
			esc_url( self::url( $type, $slug, $locale ) ),
			(int) $height,
			esc_attr( $spec['title'] ),
			esc_attr( $type )
		);
	}

	/**
	 * Enqueues the small front-end script (auto-height, floating button) and styles.
	 */
	public static function enqueue_frontend_assets() {
		if ( ! wp_script_is( 'cpatrut-booking-widgets', 'registered' ) ) {
			self::register_frontend_assets();
		}
		wp_enqueue_style( 'cpatrut-booking-widgets' );
		wp_enqueue_script( 'cpatrut-booking-widgets' );
	}

	/**
	 * Registers the front-end assets.
	 */
	public static function register_frontend_assets() {
		wp_register_style( 'cpatrut-booking-widgets', CPATRUT_BW_URL . 'assets/cpatrut-booking-widgets.css', array(), CPATRUT_BW_VERSION );
		wp_register_script(
			'cpatrut-booking-widgets',
			CPATRUT_BW_URL . 'assets/cpatrut-booking-widgets.js',
			array(),
			CPATRUT_BW_VERSION,
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);
		wp_localize_script(
			'cpatrut-booking-widgets',
			'cpatrutBwBooking',
			array(
				'origin' => self::base_origin(),
				'close'  => __( 'Close', 'cpatrut-booking-widgets' ),
			)
		);
	}
}
