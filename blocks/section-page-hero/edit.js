/**
 * The page hero in the block editor. Words are typed in place; the buttons and photo sit in the sidebar.
 */
( function () {
	'use strict';

	var p = window.padlxBlocks;
	var el = p.el;
	var __ = p.__;
	var D = p.D;

	p.section(
		'padlx/section-page-hero',
		'padlx-page-hero',
		function ( props ) {
			var a = props.attributes;
			return [
				a.imageUrl ? el( 'img', { key: 'photo', className: 'padlx-page-hero__photo', src: a.imageUrl, alt: '' } ) : null,
				el(
					'div',
					{ key: 'inner', className: 'padlx-section__inner padlx-page-hero__inner' },
					el(
						'div',
						{ className: 'padlx-page-hero__content' },
						p.text( props, 'tag', { className: 'padlx-tag', placeholder: __( 'Tag', D ) } ),
						p.text( props, 'heading', { tag: 'h1', className: 'padlx-display', placeholder: __( 'Page heading', D ) } ),
						p.text( props, 'text', { className: 'padlx-intro', placeholder: __( 'A line of text', D ), formats: [ 'core/bold', 'core/italic', 'core/link' ] } ),
						el(
							'div',
							{ className: 'padlx-buttons' },
							p.button( a.buttonLabel, a.buttonUrl, 'padlx-button' ),
							p.button( a.buttonTwoLabel, a.buttonTwoUrl, 'padlx-button padlx-button--light' )
						)
					)
				),
			];
		},
		function ( props ) {
			var a = props.attributes;
			return [
				p.linkControl( { label: __( 'Button', D ), text: a.buttonLabel, url: a.buttonUrl, onChange: function ( v ) { props.setAttributes( { buttonLabel: v.text, buttonUrl: v.url } ); } } ),
				p.linkControl( { label: __( 'Second button', D ), text: a.buttonTwoLabel, url: a.buttonTwoUrl, onChange: function ( v ) { props.setAttributes( { buttonTwoLabel: v.text, buttonTwoUrl: v.url } ); } } ),
				p.imageControl( { label: __( 'Photo', D ), id: a.imageId, url: a.imageUrl, alt: a.imageAlt, onChange: props.setAttributes } ),
			];
		}
	);
}() );
