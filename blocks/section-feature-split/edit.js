/**
 * The feature split in the block editor. Words are typed in place; the detail rows, button and
 * photo sit in the sidebar.
 */
( function () {
	'use strict';

	var p = window.padlxBlocks;
	var el = p.el;
	var __ = p.__;
	var D = p.D;

	p.section(
		'padlx/section-feature-split',
		'padlx-feature-split',
		function ( props ) {
			var a = props.attributes;
			var rows = Array.isArray( a.rows ) ? a.rows : [];
			return el(
				'div',
				{ className: 'padlx-section__inner padlx-feature-split__inner' },
				a.imageUrl ? el( 'img', { className: 'padlx-feature-split__photo', src: a.imageUrl, alt: '' } ) : el( 'div', { className: 'padlx-feature-split__photo' } ),
				el(
					'div',
					{ className: 'padlx-feature-split__content' },
					p.text( props, 'eyebrow', { className: 'padlx-eyebrow padlx-muted', placeholder: __( 'Eyebrow', D ) } ),
					p.text( props, 'heading', { tag: 'h2', className: 'padlx-h2', placeholder: __( 'Heading', D ) } ),
					p.text( props, 'text', { className: 'padlx-body padlx-muted', placeholder: __( 'Text', D ) } ),
					el(
						'dl',
						{ className: 'padlx-feature-split__rows' },
						rows.map( function ( row, i ) {
							return el( 'div', { key: i, className: 'padlx-feature-split__row' }, el( 'dt', null, row.label ), el( 'dd', null, row.value ) );
						} )
					),
					el( 'div', { className: 'padlx-buttons' }, p.button( a.buttonLabel, a.buttonUrl, 'padlx-button' ) )
				)
			);
		},
		function ( props ) {
			var a = props.attributes;
			return [
				p.blockList( props, 'rows', {
					label: __( 'Details', D ),
					open: true,
					itemLabel: __( 'Row', D ),
					addLabel: __( 'Add a row', D ),
					max: 8,
					fields: [
						{ key: 'label', label: __( 'Label', D ) },
						{ key: 'value', label: __( 'Detail', D ) },
					],
				} ),
				p.linkControl( { label: __( 'Button', D ), text: a.buttonLabel, url: a.buttonUrl, onChange: function ( v ) { props.setAttributes( { buttonLabel: v.text, buttonUrl: v.url } ); } } ),
				p.imageControl( { label: __( 'Photo', D ), id: a.imageId, url: a.imageUrl, alt: a.imageAlt, onChange: props.setAttributes } ),
			];
		}
	);
}() );
