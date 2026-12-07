/**
 * The brand hero in the block editor. Words are typed in place; the buttons and photo sit in the sidebar.
 */
( function () {
	'use strict';

	var p = window.padlxBlocks;
	var el = p.el;
	var __ = p.__;
	var D = p.D;

	p.section(
		'padlx/section-brand-hero',
		'padlx-brand-hero',
		function ( props ) {
			var a = props.attributes;
			return [
				a.imageUrl ? el( 'img', { key: 'photo', className: 'padlx-brand-hero__photo', src: a.imageUrl, alt: '' } ) : null,
				el(
					'div',
					{ key: 'inner', className: 'padlx-section__inner padlx-brand-hero__inner' },
					el( 'img', { className: 'padlx-brand-hero__logo', src: window.padlxBlocksData.assets + 'logo-light.svg', alt: 'PADLX' } ),
					p.text( props, 'heading', { tag: 'h1', className: 'padlx-display', placeholder: __( 'Page heading', D ) } ),
					p.text( props, 'tag', { className: 'padlx-h3 padlx-brand-hero__tag', placeholder: __( 'A short line, e.g. NOW OPEN · BURLEIGH HEADS', D ) } ),
					el(
						'div',
						{ className: 'padlx-buttons' },
						p.button( a.buttonLabel, a.buttonUrl, 'padlx-button padlx-button--light' ),
						p.button( a.buttonTwoLabel, a.buttonTwoUrl, 'padlx-button' )
					)
				),
			];
		},
		function ( props ) {
			var a = props.attributes;
			return [
				p.linkControl( { label: __( 'Cream button', D ), text: a.buttonLabel, url: a.buttonUrl, onChange: function ( v ) { props.setAttributes( { buttonLabel: v.text, buttonUrl: v.url } ); } } ),
				p.linkControl( { label: __( 'Brown button', D ), text: a.buttonTwoLabel, url: a.buttonTwoUrl, onChange: function ( v ) { props.setAttributes( { buttonTwoLabel: v.text, buttonTwoUrl: v.url } ); } } ),
				p.imageControl( { label: __( 'Photo', D ), id: a.imageId, url: a.imageUrl, alt: a.imageAlt, onChange: props.setAttributes } ),
			];
		}
	);
}() );
