/**
 * The FAQ section in the block editor. The heading and lede are typed in place; the questions are
 * a list in the sidebar. A question with no answer yet is not shown on the page.
 */
( function () {
	'use strict';

	var p = window.padlxBlocks;
	var el = p.el;
	var __ = p.__;
	var D = p.D;

	p.section(
		'padlx/section-faq',
		'padlx-faq',
		function ( props ) {
			var items = Array.isArray( props.attributes.items ) ? props.attributes.items : [];
			return el(
				'div',
				{ className: 'padlx-section__inner padlx-faq__inner' },
				el(
					'div',
					{ className: 'padlx-faq__side' },
					p.text( props, 'heading', { tag: 'h2', className: 'padlx-h1', placeholder: __( 'Heading', D ) } ),
					p.text( props, 'lede', { className: 'padlx-lede', placeholder: __( 'A line under the heading', D ) } )
				),
				el(
					'div',
					{ className: 'padlx-faq__items' },
					items.map( function ( item, i ) {
						return el(
							'details',
							{ key: i, className: 'padlx-faq__item', open: 0 === i },
							el( 'summary', { className: 'padlx-h3' }, el( 'span', null, item.question ) ),
							item.answer
								? el( 'p', { className: 'padlx-small', style: { whiteSpace: 'pre-line' } }, item.answer )
								: el( 'p', { className: 'padlx-small' }, el( 'em', null, __( 'No answer yet, so this question is hidden on the page.', D ) ) )
						);
					} )
				)
			);
		},
		function ( props ) {
			return [
				p.blockList( props, 'items', {
					label: __( 'Questions', D ),
					open: true,
					itemLabel: __( 'Question', D ),
					addLabel: __( 'Add a question', D ),
					max: 12,
					fields: [
						{ key: 'question', label: __( 'Question', D ) },
						{ key: 'answer', label: __( 'Answer', D ), type: 'textarea' },
					],
				} ),
			];
		}
	);
}() );
