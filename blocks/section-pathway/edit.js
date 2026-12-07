/**
 * The pathway section in the block editor. Words are typed in place; the levels are a list in the sidebar.
 */
( function () {
	'use strict';

	var p = window.padlxBlocks;
	var el = p.el;
	var __ = p.__;
	var D = p.D;

	p.section(
		'padlx/section-pathway',
		'padlx-pathway',
		function ( props ) {
			var a = props.attributes;
			var steps = Array.isArray( a.steps ) ? a.steps : [];
			return el(
				'div',
				{ className: 'padlx-section__inner' },
				el(
					'div',
					{ className: 'padlx-pathway__intro' },
					p.text( props, 'eyebrow', { className: 'padlx-eyebrow padlx-pathway__eyebrow', placeholder: __( 'Eyebrow', D ) } ),
					p.text( props, 'heading', { tag: 'h2', className: 'padlx-h2', placeholder: __( 'Heading', D ) } ),
					p.text( props, 'text', { className: 'padlx-body padlx-pathway__text', placeholder: __( 'A line of text', D ) } )
				),
				el(
					'ol',
					{ className: 'padlx-pathway__steps' },
					steps.map( function ( step, i ) {
						return el(
							'li',
							{ key: i, className: 'padlx-pathway__step' },
							el( 'p', { className: 'padlx-display padlx-pathway__number' }, step.number ),
							el( 'h3', { className: 'padlx-h3' }, step.title ),
							el( 'p', { className: 'padlx-small' }, step.text )
						);
					} )
				),
				el(
					'div',
					{ className: 'padlx-pathway__note' },
					p.text( props, 'note', { className: 'padlx-body', placeholder: __( 'A note', D ) } ),
					p.button( a.buttonLabel, a.buttonUrl, 'padlx-button padlx-button--light' )
				)
			);
		},
		function ( props ) {
			var a = props.attributes;
			return [
				p.blockList( props, 'steps', {
					label: __( 'Levels', D ),
					open: true,
					itemLabel: __( 'Level', D ),
					addLabel: __( 'Add a level', D ),
					max: 3,
					fields: [
						{ key: 'number', label: __( 'Number', D ) },
						{ key: 'title', label: __( 'Title', D ) },
						{ key: 'text', label: __( 'Text', D ), type: 'textarea' },
					],
				} ),
				p.linkControl( { label: __( 'Button', D ), text: a.buttonLabel, url: a.buttonUrl, onChange: function ( v ) { props.setAttributes( { buttonLabel: v.text, buttonUrl: v.url } ); } } ),
			];
		}
	);
}() );
