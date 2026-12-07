/**
 * The locations section in the block editor. The heading and line are typed in place; the button and
 * the centre cards are in the sidebar. The editor shows each card's front only.
 */
( function () {
	'use strict';

	var p = window.padlxBlocks;
	var el = p.el;
	var __ = p.__;
	var D = p.D;

	p.section(
		'padlx/section-locations',
		'padlx-locations',
		function ( props ) {
			var a = props.attributes;
			var venues = Array.isArray( a.venues ) ? a.venues : [];
			return el(
				'div',
				{ className: 'padlx-section__inner padlx-locations__inner' },
				el(
					'div',
					{ className: 'padlx-locations__intro' },
					p.text( props, 'heading', { tag: 'h2', className: 'padlx-h1', placeholder: __( 'Heading', D ) } ),
					p.text( props, 'text', { className: 'padlx-lede', placeholder: __( 'A line under the heading (optional)', D ) } ),
					el( 'div', { className: 'padlx-buttons' }, p.button( a.buttonLabel, a.buttonUrl, 'padlx-button' ) )
				),
				el(
					'ul',
					{ className: 'padlx-locations__cards' },
					venues.map( function ( v, i ) {
						return el(
							'li',
							{ key: i, className: 'padlx-location' },
							el(
								'div',
								{ className: 'padlx-location__card' },
								el(
									'div',
									{ className: 'padlx-location__front' },
									v.imageUrl ? el( 'img', { className: 'padlx-location__photo', src: v.imageUrl, alt: '' } ) : null,
									el(
										'div',
										{ className: 'padlx-location__words' },
										v.status ? el( 'p', { className: 'padlx-eyebrow padlx-location__status' }, v.status ) : null,
										el( 'h3', { className: 'padlx-h2' }, v.name )
									)
								)
							)
						);
					} )
				)
			);
		},
		function ( props ) {
			var a = props.attributes;
			return [
				p.linkControl( {
					label: __( 'Button', D ),
					text: a.buttonLabel,
					url: a.buttonUrl,
					onChange: function ( v ) { props.setAttributes( { buttonLabel: v.text, buttonUrl: v.url } ); },
				} ),
				p.blockList( props, 'venues', {
					label: __( 'Centres', D ),
					open: true,
					itemLabel: __( 'Centre', D ),
					addLabel: __( 'Add a centre', D ),
					min: 1,
					max: 3,
					fields: [
						{ key: 'status', label: __( 'Label on the photo', D ), help: __( 'For example NOW OPEN.', D ) },
						{ key: 'name', label: __( 'Name', D ) },
						{ type: 'image' },
						{ key: 'address', label: __( 'Address (on the back)', D ), help: __( 'Leave the back empty and the card does not turn over.', D ) },
						{ key: 'text', label: __( 'Description (on the back)', D ), type: 'textarea' },
						{
							key: 'rows',
							type: 'list',
							label: __( 'Details (on the back)', D ),
							itemLabel: __( 'Detail', D ),
							addLabel: __( 'Add a detail', D ),
							max: 4,
							fields: [
								{ key: 'label', label: __( 'Label', D ), help: __( 'For example OPEN HOURS.', D ) },
								{ key: 'value', label: __( 'Value', D ) },
								{ key: 'note', label: __( 'Small print', D ), type: 'textarea' },
							],
						},
					],
				} ),
			];
		}
	);
}() );
