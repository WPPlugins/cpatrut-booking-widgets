/* Cpatrut Booking Widgets block – plain ES5, no build step needed. */
( function ( wp ) {
	var el = wp.element.createElement;
	var __ = wp.i18n.__;
	var InspectorControls = wp.blockEditor.InspectorControls;
	var useBlockProps = wp.blockEditor.useBlockProps;
	var BlockControls = wp.blockEditor.BlockControls;
	var AlignmentToolbar = wp.blockEditor.AlignmentToolbar;
	var PanelBody = wp.components.PanelBody;
	var SelectControl = wp.components.SelectControl;
	var TextControl = wp.components.TextControl;
	var RangeControl = wp.components.RangeControl;
	var Disabled = wp.components.Disabled;
	var ServerSideRender = wp.serverSideRender;

	var widgetOptions = [
		{ value: 'booking', label: __( 'Booking', 'cpatrut-booking-widgets' ) },
		{ value: 'services-availability', label: __( 'Services + availability', 'cpatrut-booking-widgets' ) },
		{ value: 'availability', label: __( 'Live availability', 'cpatrut-booking-widgets' ) },
		{ value: 'calendar', label: __( 'Full calendar', 'cpatrut-booking-widgets' ) },
		{ value: 'reviews', label: __( 'Reviews', 'cpatrut-booking-widgets' ) },
		{ value: 'business-card', label: __( 'Mini business card', 'cpatrut-booking-widgets' ) }
	];

	var localeOptions = [
		{ value: 'auto', label: __( 'Default (from settings)', 'cpatrut-booking-widgets' ) },
		{ value: 'en', label: 'English' },
		{ value: 'de', label: 'Deutsch' },
		{ value: 'fr', label: 'Français' },
		{ value: 'it', label: 'Italiano' },
		{ value: 'es', label: 'Español' },
		{ value: 'pt', label: 'Português (Brasil)' },
		{ value: 'ro', label: 'Română' }
	];

	wp.blocks.registerBlockType( 'cpatrut-booking-widgets/widget', {
		edit: function ( props ) {
			var a = props.attributes;
			var set = props.setAttributes;

			return el(
				'div',
				useBlockProps(),
				el(
					BlockControls,
					null,
					el( AlignmentToolbar, {
						value: a.align,
						onChange: function ( v ) { set( { align: v || 'center' } ); }
					} )
				),
				el(
					InspectorControls,
					null,
					el(
						PanelBody,
						{ title: __( 'Widget', 'cpatrut-booking-widgets' ), initialOpen: true },
						el( SelectControl, {
							label: __( 'Show', 'cpatrut-booking-widgets' ),
							value: a.widget,
							options: widgetOptions,
							onChange: function ( v ) { set( { widget: v } ); }
						} ),
						el( SelectControl, {
							label: __( 'Language', 'cpatrut-booking-widgets' ),
							value: a.locale,
							options: localeOptions,
							onChange: function ( v ) { set( { locale: v } ); }
						} ),
						el( RangeControl, {
							label: __( 'Height (px, 0 = recommended)', 'cpatrut-booking-widgets' ),
							value: a.height,
							min: 0,
							max: 2000,
							step: 10,
							onChange: function ( v ) { set( { height: v || 0 } ); }
						} )
					),
					el(
						PanelBody,
						{ title: __( 'Advanced', 'cpatrut-booking-widgets' ), initialOpen: false },
						el( TextControl, {
							label: __( 'Different business (optional)', 'cpatrut-booking-widgets' ),
							help: __( 'Leave empty to use the business from Settings → Cpatrut Booking Widgets.', 'cpatrut-booking-widgets' ),
							value: a.slug,
							onChange: function ( v ) { set( { slug: v } ); }
						} )
					)
				),
				el(
					Disabled,
					null,
					el( ServerSideRender, { block: 'cpatrut-booking-widgets/widget', attributes: a } )
				)
			);
		},
		save: function () {
			return null; // Rendered in PHP so the embed always matches the plugin version.
		}
	} );
} )( window.wp );
