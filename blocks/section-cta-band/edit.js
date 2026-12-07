/**
 * The call-to-action band in the block editor. Words are typed in place; the colour and buttons sit in the sidebar.
 */
( function () {
	'use strict';

	var p = window.padlxBlocks;
	var el = p.el;
	var __ = p.__;
	var D = p.D;

	p.section(
		'padlx/section-cta-band',
		function ( props ) { return 'padlx-cta-band padlx-tone--' + ( props.attributes.tone || 'terracotta' ); },
		function ( props ) {
			var a = props.attributes;
			return [
				el( 'img', { key: 'wave', className: 'padlx-cta-band__wave', src: window.padlxBlocksData.assets + 'wave.png', alt: '' } ),
				el(
					'div',
					{ key: 'inner', className: 'padlx-section__inner padlx-cta-band__inner' },
					p.text( props, 'heading', { tag: 'h2', className: 'padlx-display', placeholder: __( 'Heading', D ) } ),
					p.text( props, 'text', { className: 'padlx-body', placeholder: __( 'A line of text', D ), formats: [ 'core/bold', 'core/italic', 'core/link' ] } ),
					el(
						'div',
						{ className: 'padlx-buttons' },
						p.button( a.buttonLabel, a.buttonUrl, 'padlx-button padlx-button--light' ),
						p.button( a.buttonTwoLabel, a.buttonTwoUrl, 'padlx-button padlx-button--light' )
					)
				),
			];
		},
		function ( props ) {
			var a = props.attributes;
			return [
				p.fieldsPanel( props, __( 'Colour', D ), [ { key: 'tone', label: __( 'Band colour', D ), options: p.tones } ] ),
				p.linkControl( { label: __( 'Button', D ), text: a.buttonLabel, url: a.buttonUrl, onChange: function ( v ) { props.setAttributes( { buttonLabel: v.text, buttonUrl: v.url } ); } } ),
				p.linkControl( { label: __( 'Second button', D ), text: a.buttonTwoLabel, url: a.buttonTwoUrl, onChange: function ( v ) { props.setAttributes( { buttonTwoLabel: v.text, buttonTwoUrl: v.url } ); } } ),
			];
		}
	);
}() );
