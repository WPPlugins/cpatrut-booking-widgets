<?php
/**
 * Settings page (Settings → Cpatrut Booking Widgets).
 *
 * @package Cpatrut_Booking_Widgets
 */

defined( 'ABSPATH' ) || exit;

/**
 * Stores the business link, language and floating-button options.
 */
class Cpatrut_BW_Settings {

	/** Widgets that make sense inside the floating button's popup. */
	const BUTTON_WIDGETS = array( 'booking', 'services-availability', 'calendar' );

	/**
	 * Default values.
	 *
	 * @return array
	 */
	public static function defaults() {
		return array(
			'slug'            => '',
			'locale'          => 'auto',
			'button_enabled'  => 0,
			'button_label'    => '',
			'button_color'    => '#111827',
			'button_position' => 'right',
			'button_widget'   => 'booking',
		);
	}

	/**
	 * Reads one setting.
	 *
	 * @param string $key Setting key.
	 * @return mixed
	 */
	public static function get( $key ) {
		$options = wp_parse_args( (array) get_option( CPATRUT_BW_OPTION, array() ), self::defaults() );
		return isset( $options[ $key ] ) ? $options[ $key ] : null;
	}

	/**
	 * Hooks.
	 */
	public static function init() {
		add_action( 'admin_menu', array( __CLASS__, 'add_page' ) );
		add_action( 'admin_init', array( __CLASS__, 'register' ) );
		add_action( 'admin_enqueue_scripts', array( __CLASS__, 'admin_assets' ) );
	}

	/**
	 * Adds the page under Settings.
	 */
	public static function add_page() {
		add_options_page(
			__( 'Cpatrut Booking Widgets', 'cpatrut-booking-widgets' ),
			__( 'Cpatrut Booking Widgets', 'cpatrut-booking-widgets' ),
			'manage_options',
			'cpatrut-booking-widgets',
			array( __CLASS__, 'render_page' )
		);
	}

	/**
	 * Color picker on our page only.
	 *
	 * @param string $hook Current admin page.
	 */
	public static function admin_assets( $hook ) {
		if ( 'settings_page_cpatrut-booking-widgets' !== $hook ) {
			return;
		}
		wp_enqueue_style( 'wp-color-picker' );
		wp_enqueue_script( 'wp-color-picker' );
		wp_add_inline_script( 'wp-color-picker', 'jQuery(function($){$(".cpatrut-bw-color").wpColorPicker();});' );
	}

	/**
	 * Registers the option and fields.
	 */
	public static function register() {
		register_setting(
			'cpatrut-booking-widgets',
			CPATRUT_BW_OPTION,
			array(
				'type'              => 'array',
				'sanitize_callback' => array( __CLASS__, 'sanitize' ),
				'default'           => self::defaults(),
			)
		);

		add_settings_section( 'cpatrut_bw_business', __( 'Your business', 'cpatrut-booking-widgets' ), '__return_false', 'cpatrut-booking-widgets' );
		add_settings_field( 'slug', __( 'Booking link', 'cpatrut-booking-widgets' ), array( __CLASS__, 'field_slug' ), 'cpatrut-booking-widgets', 'cpatrut_bw_business', array( 'label_for' => 'cpatrut-bw-slug' ) );
		add_settings_field( 'locale', __( 'Widget language', 'cpatrut-booking-widgets' ), array( __CLASS__, 'field_locale' ), 'cpatrut-booking-widgets', 'cpatrut_bw_business', array( 'label_for' => 'cpatrut-bw-locale' ) );

		add_settings_section(
			'cpatrut_bw_button',
			__( 'Floating "Book now" button', 'cpatrut-booking-widgets' ),
			static function () {
				echo '<p>' . esc_html__( 'Shows a button in the corner of every page. Clicking it opens your booking widget in a popup.', 'cpatrut-booking-widgets' ) . '</p>';
			},
			'cpatrut-booking-widgets'
		);
		add_settings_field( 'button_enabled', __( 'Show button', 'cpatrut-booking-widgets' ), array( __CLASS__, 'field_button_enabled' ), 'cpatrut-booking-widgets', 'cpatrut_bw_button' );
		add_settings_field( 'button_label', __( 'Button text', 'cpatrut-booking-widgets' ), array( __CLASS__, 'field_button_label' ), 'cpatrut-booking-widgets', 'cpatrut_bw_button', array( 'label_for' => 'cpatrut-bw-button-label' ) );
		add_settings_field( 'button_color', __( 'Button colour', 'cpatrut-booking-widgets' ), array( __CLASS__, 'field_button_color' ), 'cpatrut-booking-widgets', 'cpatrut_bw_button', array( 'label_for' => 'cpatrut-bw-button-color' ) );
		add_settings_field( 'button_position', __( 'Position', 'cpatrut-booking-widgets' ), array( __CLASS__, 'field_button_position' ), 'cpatrut-booking-widgets', 'cpatrut_bw_button', array( 'label_for' => 'cpatrut-bw-button-position' ) );
		add_settings_field( 'button_widget', __( 'Popup shows', 'cpatrut-booking-widgets' ), array( __CLASS__, 'field_button_widget' ), 'cpatrut-booking-widgets', 'cpatrut_bw_button', array( 'label_for' => 'cpatrut-bw-button-widget' ) );
	}

	/**
	 * Sanitizes the whole option array.
	 *
	 * @param mixed $input Submitted values.
	 * @return array
	 */
	public static function sanitize( $input ) {
		$input    = is_array( $input ) ? $input : array();
		$defaults = self::defaults();
		$out      = $defaults;

		$raw_slug    = isset( $input['slug'] ) ? (string) $input['slug'] : '';
		$out['slug'] = Cpatrut_BW_Widgets::sanitize_slug( $raw_slug );
		if ( '' !== trim( $raw_slug ) && '' === $out['slug'] ) {
			add_settings_error( CPATRUT_BW_OPTION, 'cpatrut-bw-slug', __( 'That booking link could not be read. Paste the link from pointr.org → My business → Widgets.', 'cpatrut-booking-widgets' ) );
		}

		$locale        = isset( $input['locale'] ) ? (string) $input['locale'] : 'auto';
		$out['locale'] = ( 'auto' === $locale || in_array( $locale, Cpatrut_BW_Widgets::LOCALES, true ) ) ? $locale : 'auto';

		$out['button_enabled'] = empty( $input['button_enabled'] ) ? 0 : 1;
		$out['button_label']   = isset( $input['button_label'] ) ? sanitize_text_field( $input['button_label'] ) : '';

		$color               = isset( $input['button_color'] ) ? sanitize_hex_color( $input['button_color'] ) : '';
		$out['button_color'] = $color ? $color : $defaults['button_color'];

		$out['button_position'] = ( isset( $input['button_position'] ) && 'left' === $input['button_position'] ) ? 'left' : 'right';

		$widget               = isset( $input['button_widget'] ) ? (string) $input['button_widget'] : 'booking';
		$out['button_widget'] = in_array( $widget, self::BUTTON_WIDGETS, true ) ? $widget : 'booking';

		return $out;
	}

	/**
	 * Field name helper.
	 *
	 * @param string $key Key.
	 * @return string
	 */
	private static function name( $key ) {
		return CPATRUT_BW_OPTION . '[' . $key . ']';
	}

	/** Slug field. */
	public static function field_slug() {
		printf(
			'<input type="text" id="cpatrut-bw-slug" class="regular-text code" name="%s" value="%s" placeholder="https://pointr.org/en/widget/booking/your-business" />',
			esc_attr( self::name( 'slug' ) ),
			esc_attr( (string) self::get( 'slug' ) )
		);
		echo '<p class="description">';
		printf(
			/* translators: %s: link to the widgets page on pointr.org */
			esc_html__( 'Paste a widget link from pointr.org, or the business name from that link. Find it in %s.', 'cpatrut-booking-widgets' ),
			'<a href="' . esc_url( Cpatrut_BW_Widgets::base_url() . '/en/app/my-business/widgets' ) . '" target="_blank" rel="noopener noreferrer">' . esc_html__( 'pointr.org → My business → Widgets', 'cpatrut-booking-widgets' ) . '</a>'
		);
		echo '</p>';
	}

	/** Locale field. */
	public static function field_locale() {
		$labels  = array(
			'auto' => __( 'Same as this website', 'cpatrut-booking-widgets' ),
			'en'   => 'English',
			'de'   => 'Deutsch',
			'fr'   => 'Français',
			'it'   => 'Italiano',
			'es'   => 'Español',
			'pt'   => 'Português (Brasil)',
			'ro'   => 'Română',
		);
		$current = (string) self::get( 'locale' );
		printf( '<select id="cpatrut-bw-locale" name="%s">', esc_attr( self::name( 'locale' ) ) );
		foreach ( $labels as $value => $label ) {
			printf( '<option value="%s"%s>%s</option>', esc_attr( $value ), selected( $current, $value, false ), esc_html( $label ) );
		}
		echo '</select>';
		echo '<p class="description">' . esc_html__( '"Same as this website" also follows the page language on multilingual sites (WPML, Polylang). Unsupported languages fall back to English.', 'cpatrut-booking-widgets' ) . '</p>';
	}

	/** Button toggle. */
	public static function field_button_enabled() {
		printf(
			'<label><input type="checkbox" name="%s" value="1"%s /> %s</label>',
			esc_attr( self::name( 'button_enabled' ) ),
			checked( (int) self::get( 'button_enabled' ), 1, false ),
			esc_html__( 'Show a "Book now" button on every page', 'cpatrut-booking-widgets' )
		);
	}

	/** Button label. */
	public static function field_button_label() {
		printf(
			'<input type="text" id="cpatrut-bw-button-label" class="regular-text" name="%s" value="%s" placeholder="%s" />',
			esc_attr( self::name( 'button_label' ) ),
			esc_attr( (string) self::get( 'button_label' ) ),
			esc_attr__( 'Book now', 'cpatrut-booking-widgets' )
		);
	}

	/** Button colour. */
	public static function field_button_color() {
		printf(
			'<input type="text" id="cpatrut-bw-button-color" class="cpatrut-bw-color" name="%s" value="%s" data-default-color="%s" />',
			esc_attr( self::name( 'button_color' ) ),
			esc_attr( (string) self::get( 'button_color' ) ),
			esc_attr( self::defaults()['button_color'] )
		);
	}

	/** Button position. */
	public static function field_button_position() {
		$current = (string) self::get( 'button_position' );
		printf( '<select id="cpatrut-bw-button-position" name="%s">', esc_attr( self::name( 'button_position' ) ) );
		printf( '<option value="right"%s>%s</option>', selected( $current, 'right', false ), esc_html__( 'Bottom right', 'cpatrut-booking-widgets' ) );
		printf( '<option value="left"%s>%s</option>', selected( $current, 'left', false ), esc_html__( 'Bottom left', 'cpatrut-booking-widgets' ) );
		echo '</select>';
	}

	/** Popup widget. */
	public static function field_button_widget() {
		$types   = Cpatrut_BW_Widgets::types();
		$current = (string) self::get( 'button_widget' );
		printf( '<select id="cpatrut-bw-button-widget" name="%s">', esc_attr( self::name( 'button_widget' ) ) );
		foreach ( self::BUTTON_WIDGETS as $type ) {
			printf( '<option value="%s"%s>%s</option>', esc_attr( $type ), selected( $current, $type, false ), esc_html( $types[ $type ]['label'] ) );
		}
		echo '</select>';
	}

	/**
	 * Renders the page with a live preview.
	 */
	public static function render_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		$slug = (string) self::get( 'slug' );
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'Cpatrut Booking Widgets', 'cpatrut-booking-widgets' ); ?></h1>
			<div style="display:flex;gap:32px;flex-wrap:wrap;align-items:flex-start">
				<div style="flex:1 1 480px;min-width:320px">
					<form action="options.php" method="post">
						<?php
						settings_fields( 'cpatrut-booking-widgets' );
						do_settings_sections( 'cpatrut-booking-widgets' );
						submit_button();
						?>
					</form>
					<h2><?php esc_html_e( 'Add a widget to a page', 'cpatrut-booking-widgets' ); ?></h2>
					<p><?php esc_html_e( 'In the block editor, add the "Cpatrut Booking Widgets" block. In other editors (Elementor, Divi, classic editor), use a shortcode:', 'cpatrut-booking-widgets' ); ?></p>
					<p><code>[cpatrut_booking]</code> &nbsp; <code>[cpatrut_booking widget="reviews"]</code> &nbsp; <code>[cpatrut_booking widget="calendar" locale="de"]</code></p>
					<p class="description">
						<?php
						printf(
							/* translators: %s: list of widget types */
							esc_html__( 'Widget types: %s', 'cpatrut-booking-widgets' ),
							'<code>' . implode( '</code>, <code>', array_map( 'esc_html', array_keys( Cpatrut_BW_Widgets::types() ) ) ) . '</code>'
						);
						?>
					</p>
				</div>
				<div style="flex:0 1 480px">
					<h2><?php esc_html_e( 'Preview', 'cpatrut-booking-widgets' ); ?></h2>
					<?php
					if ( '' === $slug ) {
						echo '<p>' . esc_html__( 'Save your booking link to see the preview.', 'cpatrut-booking-widgets' ) . '</p>';
					} else {
						printf(
							'<iframe src="%s" width="100%%" height="720" style="border:0;border-radius:12px;background:#fff;max-width:480px" title="%s"></iframe>',
							esc_url( Cpatrut_BW_Widgets::url( 'booking', $slug, Cpatrut_BW_Widgets::resolve_locale() ) ),
							esc_attr__( 'Booking widget preview', 'cpatrut-booking-widgets' )
						);
						echo '<p class="description">' . esc_html__( 'If this says the business was not found, check the booking link above.', 'cpatrut-booking-widgets' ) . '</p>';
					}
					?>
				</div>
			</div>
		</div>
		<?php
	}
}
