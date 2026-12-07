/**
 * The coaches section in the block editor. The heading is typed in place; the button and the
 * coaches sit in the sidebar. For a new coach, use a cut-out photo with a clear background.
 */
( function () {
	'use strict';

	var p = window.padlxBlocks;
	var el = p.el;
	var __ = p.__;
	var D = p.D;

	p.section(
		'padlx/section-coaches',
		'padlx-coaches',
		function ( props ) {
			var a = props.attributes;
			var coaches = Array.isArray( a.coaches ) ? a.coaches : [];
			var assets = window.padlxBlocksData.assets;
			return el(
				'div',
				{ className: 'padlx-section__inner' },
				el(
					'div',
					{ className: 'padlx-coaches__head' },
					p.text( props, 'heading', { tag: 'h2', className: 'padlx-h2', placeholder: __( 'Heading', D ) } ),
					p.button( a.buttonLabel, a.buttonUrl, 'padlx-button padlx-button--outline' )
				),
				coaches.map( function ( coach, i ) {
					return el(
						'article',
						{ key: i, className: 'padlx-coach' },
						el(
							'div',
							{ className: 'padlx-coach__visual' },
							el( 'img', { className: 'padlx-coach__wave', src: assets + 'wave.png', alt: '' } ),
							el( 'img', { className: 'padlx-coach__logo', src: assets + 'logo-light.svg', alt: '' } ),
							el( 'p', { className: 'padlx-eyebrow padlx-coach__label' }, __( 'Meet the team', D ) ),
							coach.quote ? el( 'p', { className: 'padlx-h3 padlx-coach__quote' }, coach.quote ) : null,
							coach.imageUrl ? el( 'img', { className: 'padlx-coach__photo', src: coach.imageUrl, alt: '' } ) : null
						),
						el(
							'div',
							{ className: 'padlx-coach__info' },
							el( 'p', { className: 'padlx-eyebrow padlx-coach__role' }, coach.role ),
							el( 'h3', { className: 'padlx-h2 padlx-coach__name' }, coach.name ),
							el(
								'dl',
								{ className: 'padlx-coach__facts' },
								( coach.facts || [] ).map( function ( fact, n ) {
									return el( 'div', { key: n }, el( 'dt', { className: 'padlx-eyebrow' }, fact.label ), el( 'dd', { className: 'padlx-body' }, fact.value ) );
								} )
							)
						)
					);
				} )
			);
		},
		function ( props ) {
			var a = props.attributes;
			return [
				p.linkControl( { label: __( 'Button', D ), text: a.buttonLabel, url: a.buttonUrl, onChange: function ( v ) { props.setAttributes( { buttonLabel: v.text, buttonUrl: v.url } ); } } ),
				p.blockList( props, 'coaches', {
					label: __( 'Coaches', D ),
					open: true,
					itemLabel: __( 'Coach', D ),
					addLabel: __( 'Add a coach', D ),
					max: 8,
					fields: [
						{ key: 'name', label: __( 'Name', D ) },
						{ key: 'role', label: __( 'Role and centres', D ) },
						{ key: 'quote', label: __( 'Quote', D ) },
						{ type: 'image' },
						{
							key: 'facts',
							type: 'list',
							label: __( 'Facts', D ),
							itemLabel: __( 'Fact', D ),
							addLabel: __( 'Add a fact', D ),
							max: 3,
							fields: [
								{ key: 'label', label: __( 'Label, such as On court', D ) },
								{ key: 'value', label: __( 'Answer', D ) },
							],
						},
					],
				} ),
			];
		}
	);
}() );
