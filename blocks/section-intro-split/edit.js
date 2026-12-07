/**
 * The intro split in the block editor. All its words are typed in place.
 */
( function () {
	'use strict';

	var p = window.padlxBlocks;
	var el = p.el;
	var __ = p.__;
	var D = p.D;
	var rich = [ 'core/bold', 'core/italic', 'core/link' ];

	p.section(
		'padlx/section-intro-split',
		'padlx-intro-split',
		function ( props ) {
			return el(
				'div',
				{ className: 'padlx-section__inner padlx-intro-split__inner' },
				p.text( props, 'heading', { tag: 'h2', className: 'padlx-h1', placeholder: __( 'Heading', D ) } ),
				el(
					'div',
					{ className: 'padlx-intro-split__words' },
					p.text( props, 'text', { className: 'padlx-body', placeholder: __( 'A paragraph', D ), formats: rich } ),
					p.text( props, 'note', { className: 'padlx-body padlx-muted', placeholder: __( 'A short note (optional)', D ), formats: rich } )
				)
			);
		}
	);
}() );
