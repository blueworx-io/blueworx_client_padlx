/**
 * The membership feature in the block editor. Headings and lines are typed in place; the price,
 * photo, lists and buttons are in the sidebar.
 */
( function () {
	'use strict';

	var p = window.padlxBlocks;
	var el = p.el;
	var __ = p.__;
	var D = p.D;

	function list( items ) {
		return el(
			'ul',
			{ className: 'padlx-membership-feature__list' },
			( Array.isArray( items ) ? items : [] ).map( function ( item, i ) {
				return el( 'li', { key: i, className: 'padlx-small' }, item.text );
			} )
		);
	}

	p.section(
		'padlx/section-membership-feature',
		'padlx-membership-feature',
		function ( props ) {
			var a = props.attributes;
			return el(
				'div',
				{ className: 'padlx-section__inner padlx-membership-feature__inner' },
				el(
					'div',
					{ className: 'padlx-membership-feature__media' },
					a.imageUrl ? el( 'img', { className: 'padlx-membership-feature__photo', src: a.imageUrl, alt: '' } ) : null,
					el(
						'div',
						{ className: 'padlx-membership-feature__price' },
						el( 'p', { className: 'padlx-h2' }, a.priceTitle ),
						el( 'p', { className: 'padlx-eyebrow' }, a.priceNote )
					),
					a.photoNote ? el( 'p', { className: 'padlx-small padlx-membership-feature__note' }, a.photoNote ) : null
				),
				el(
					'div',
					{ className: 'padlx-membership-feature__words' },
					p.text( props, 'heading', { tag: 'h2', className: 'padlx-h1', placeholder: __( 'Membership name', D ) } ),
					p.text( props, 'text', { className: 'padlx-lede', placeholder: __( 'Where it applies (optional)', D ) } ),
					p.text( props, 'listHeading', { tag: 'h3', className: 'padlx-h3', placeholder: __( 'What’s included', D ) } ),
					list( a.features ),
					a.moreFeatures && a.moreFeatures.length ? el( 'p', { className: 'padlx-eyebrow' }, a.moreLabel || __( 'View more benefits', D ) ) : null,
					el(
						'div',
						{ className: 'padlx-buttons' },
						p.button( a.buttonLabel, a.buttonUrl, 'padlx-button' ),
						p.button( a.buttonTwoLabel, a.buttonTwoUrl, 'padlx-button padlx-button--outline' )
					)
				)
			);
		},
		function ( props ) {
			var a = props.attributes;
			var line = [ { key: 'text', label: __( 'Words', D ) } ];
			return [
				p.fieldsPanel( props, __( 'Price on the photo', D ), [
					{ key: 'priceTitle', label: __( 'Price', D ), help: __( 'For example $99 a month, or Coming soon.', D ) },
					{ key: 'priceNote', label: __( 'Under the price', D ) },
					{ key: 'photoNote', label: __( 'Small print at the foot of the photo', D ), multiline: true },
				] ),
				p.imageControl( { label: __( 'Photo', D ), id: a.imageId, url: a.imageUrl, alt: a.imageAlt, onChange: props.setAttributes } ),
				p.blockList( props, 'features', { label: __( 'What’s included', D ), open: true, itemLabel: __( 'Line', D ), addLabel: __( 'Add a line', D ), max: 8, fields: line } ),
				p.fieldsPanel( props, __( 'More benefits', D ), [ { key: 'moreLabel', label: __( 'Words that open the rest', D ), help: __( 'Leave empty for “View more benefits”.', D ) } ] ),
				p.blockList( props, 'moreFeatures', { label: __( 'More benefits list', D ), itemLabel: __( 'Line', D ), addLabel: __( 'Add a line', D ), max: 12, fields: line } ),
				p.linkControl( {
					label: __( 'First button', D ),
					text: a.buttonLabel,
					url: a.buttonUrl,
					onChange: function ( v ) { props.setAttributes( { buttonLabel: v.text, buttonUrl: v.url } ); },
				} ),
				p.linkControl( {
					label: __( 'Second button', D ),
					text: a.buttonTwoLabel,
					url: a.buttonTwoUrl,
					onChange: function ( v ) { props.setAttributes( { buttonTwoLabel: v.text, buttonTwoUrl: v.url } ); },
				} ),
			];
		}
	);
}() );
