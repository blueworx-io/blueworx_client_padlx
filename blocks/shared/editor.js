/**
 * Shared editor helpers for the PadlX sections: window.padlxBlocks.
 * Plain JavaScript on wp.element, no build step.
 *
 * Words are typed straight onto the section (text()). Buttons, pictures and lists of items sit in
 * the block's sidebar (linkControl(), imageControl(), listControl()). A list is stored inside the
 * section's own data, so it can be added to, removed from and reordered on a locked page.
 */
( function () {
	'use strict';

	var el = wp.element.createElement;
	var __ = wp.i18n.__;
	var c = wp.components;
	var be = wp.blockEditor;
	var D = 'blueworx-client-padlx';

	// A piece of words edited in place. o: { tag, className, placeholder, formats, multiline }.
	function text( props, key, o ) {
		o = o || {};
		return el( be.RichText, {
			tagName: o.tag || 'p',
			className: o.className,
			placeholder: o.placeholder || '',
			value: props.attributes[ key ] || '',
			// Headings and labels are drawn as plain text, so offer no formatting there.
			allowedFormats: o.formats || [],
			disableLineBreaks: ! o.lineBreaks,
			onChange: function ( v ) {
				var next = {};
				next[ key ] = v;
				props.setAttributes( next );
			},
		} );
	}

	// A button as drawn on the page, when it has words and an address.
	function button( label, url, className ) {
		return label && url ? el( 'span', { className: className }, label ) : null;
	}

	// A button or link in the sidebar: its words and its address.
	function linkControl( o ) {
		return el(
			c.PanelBody,
			{ title: o.label, initialOpen: false },
			el( c.TextControl, {
				__nextHasNoMarginBottom: true,
				label: __( 'Words', D ),
				value: o.text || '',
				onChange: function ( v ) { o.onChange( { text: v, url: o.url || '' } ); },
			} ),
			el( c.TextControl, {
				__nextHasNoMarginBottom: true,
				label: __( 'Address', D ),
				help: __( 'A web address, an email (mailto:name@padlx.com.au) or a place on this page (#register).', D ),
				value: o.url || '',
				onChange: function ( v ) { o.onChange( { text: o.text || '', url: v } ); },
			} )
		);
	}

	// A picture from the media library, with its description. Reports { imageId, imageUrl, imageAlt }.
	function imagePicker( o ) {
		return [
			el( be.MediaUploadCheck, { key: 'pick' },
				el( be.MediaUpload, {
					allowedTypes: [ 'image' ],
					onSelect: function ( m ) { o.onChange( { imageId: m.id, imageUrl: m.url, imageAlt: m.alt || '' } ); },
					render: function ( p ) {
						return el( c.Button, { variant: 'secondary', onClick: p.open }, o.url ? __( 'Change picture', D ) : __( 'Choose picture', D ) );
					},
				} )
			),
			o.url ? el( 'img', { key: 'preview', src: o.url, alt: '', style: { display: 'block', maxWidth: '100%', margin: '12px 0' } } ) : null,
			o.url ? el( c.Button, {
				key: 'remove',
				variant: 'tertiary',
				isDestructive: true,
				onClick: function () { o.onChange( { imageId: 0, imageUrl: '', imageAlt: '' } ); },
			}, __( 'Remove picture', D ) ) : null,
			el( c.TextControl, {
				key: 'alt',
				__nextHasNoMarginBottom: true,
				label: __( 'Describe the picture (leave empty if it is only decoration)', D ),
				value: o.alt || '',
				onChange: function ( v ) { o.onChange( { imageId: o.id || 0, imageUrl: o.url || '', imageAlt: v } ); },
			} ),
		];
	}

	function imageControl( o ) {
		return el.apply( null, [ c.PanelBody, { title: o.label, initialOpen: false } ].concat( imagePicker( o ) ) );
	}

	// A sidebar panel of plain fields, each bound to one attribute: [ { key, label, help, multiline, options } ].
	function fieldsPanel( props, title, fields ) {
		return el(
			c.PanelBody,
			{ title: title, initialOpen: false },
			fields.map( function ( f ) {
				var common = {
					key: f.key,
					__nextHasNoMarginBottom: true,
					label: f.label,
					help: f.help,
					value: props.attributes[ f.key ] || '',
					onChange: function ( v ) {
						var next = {};
						next[ f.key ] = v;
						props.setAttributes( next );
					},
				};
				if ( f.options ) {
					return el( c.SelectControl, Object.assign( common, { options: f.options } ) );
				}
				return el( f.multiline ? c.TextareaControl : c.TextControl, common );
			} )
		);
	}

	function blank( fields ) {
		var item = {};
		fields.forEach( function ( f ) {
			if ( 'image' === f.type ) {
				item.imageId = 0;
				item.imageUrl = '';
				item.imageAlt = '';
			} else {
				item[ f.key ] = 'list' === f.type ? [] : ( f.options ? f.options[ 0 ].value : '' );
			}
		} );
		return item;
	}

	// The rows of a list: each row's fields, then move up, move down, remove, and an add button.
	// o: { items, fields: [ { key, label, type: 'text'|'textarea'|'image'|'list', options, fields, min, max } ], min, max, itemLabel, addLabel, onChange }.
	function listBody( o ) {
		var items = Array.isArray( o.items ) ? o.items : [];
		var min = o.min || 0;
		var max = o.max || 0;

		function update( next ) { o.onChange( next ); }
		function change( i, patch ) {
			update( items.map( function ( item, n ) { return n === i ? Object.assign( {}, item, patch ) : item; } ) );
		}
		function move( i, by ) {
			var j = i + by;
			if ( j < 0 || j >= items.length ) { return; }
			var next = items.slice();
			next[ i ] = items[ j ];
			next[ j ] = items[ i ];
			update( next );
		}

		var rows = items.map( function ( item, i ) {
			return el(
				'div',
				{ key: i, role: 'group', 'aria-label': ( o.itemLabel || __( 'Item', D ) ) + ' ' + ( i + 1 ), style: { marginBottom: '16px', paddingBottom: '12px', borderBottom: '1px solid #ddd' } },
				el( 'p', { style: { margin: '0 0 8px', fontWeight: 600 } }, ( o.itemLabel || __( 'Item', D ) ) + ' ' + ( i + 1 ) ),
				o.fields.map( function ( f ) {
					if ( 'image' === f.type ) {
						return el.apply( null, [ 'div', { key: f.key || 'image', style: { margin: '8px 0' } } ].concat( imagePicker( {
							id: item.imageId,
							url: item.imageUrl,
							alt: item.imageAlt,
							onChange: function ( v ) { change( i, v ); },
						} ) ) );
					}
					if ( 'list' === f.type ) {
						return el.apply( null, [ 'div', { key: f.key, style: { margin: '8px 0 8px 8px', paddingLeft: '8px', borderLeft: '2px solid #ddd' } },
							el( 'p', { style: { margin: '0 0 4px' } }, f.label ),
						].concat( listBody( {
							items: item[ f.key ],
							fields: f.fields,
							min: f.min,
							max: f.max,
							itemLabel: f.itemLabel,
							addLabel: f.addLabel,
							onChange: function ( v ) {
								var patch = {};
								patch[ f.key ] = v;
								change( i, patch );
							},
						} ) ) );
					}
					var common = {
						key: f.key,
						__nextHasNoMarginBottom: true,
						label: f.label,
						help: f.help,
						value: item[ f.key ] || '',
						onChange: function ( v ) {
							var patch = {};
							patch[ f.key ] = v;
							change( i, patch );
						},
					};
					if ( f.options ) {
						return el( c.SelectControl, Object.assign( common, { options: f.options } ) );
					}
					return el( 'textarea' === f.type ? c.TextareaControl : c.TextControl, common );
				} ),
				el(
					'div',
					{ style: { display: 'flex', gap: '4px', marginTop: '8px' } },
					el( c.Button, { size: 'small', variant: 'secondary', disabled: 0 === i, onClick: function () { move( i, -1 ); } }, __( 'Move up', D ) ),
					el( c.Button, { size: 'small', variant: 'secondary', disabled: i === items.length - 1, onClick: function () { move( i, 1 ); } }, __( 'Move down', D ) ),
					el( c.Button, {
						size: 'small',
						variant: 'tertiary',
						isDestructive: true,
						disabled: items.length <= min,
						onClick: function () { update( items.filter( function ( _, n ) { return n !== i; } ) ); },
					}, __( 'Remove', D ) )
				)
			);
		} );

		var full = !! max && items.length >= max;
		return rows.concat( [
			max ? el( 'p', { key: 'limit', style: { margin: '0 0 8px', fontSize: '12px' } }, full ? __( 'That is the most this list can hold.', D ) : __( 'This list can hold up to', D ) + ' ' + max + '.' ) : null,
			el( c.Button, { key: 'add', variant: 'secondary', disabled: full, onClick: function () { update( items.concat( [ blank( o.fields ) ] ) ); } }, o.addLabel || __( 'Add', D ) ),
		] );
	}

	// A list edited in its own sidebar panel. o: listBody's options plus { label, open }.
	function listControl( o ) {
		return el.apply( null, [ c.PanelBody, { title: o.label, initialOpen: !! o.open } ].concat( listBody( o ) ) );
	}

	// The sidebar for a list attribute of this block.
	function blockList( props, key, o ) {
		return listControl( Object.assign( {}, o, {
			items: props.attributes[ key ],
			onChange: function ( v ) {
				var next = {};
				next[ key ] = v;
				props.setAttributes( next );
			},
		} ) );
	}

	// Registers a section: edit( props ) draws it, sidebar( props ) returns its sidebar panels.
	// className is the section's classes, or a function of props returning them.
	// The colour a section's buttons, cards and chosen answers take, for sections that offer one
	// (an "accent" attribute): olive on the Christmas page, navy on the Corporate page.
	var accents = [
		{ label: __( 'Terracotta', D ), value: '' },
		{ label: __( 'Olive', D ), value: 'olive' },
		{ label: __( 'Navy', D ), value: 'navy' },
		{ label: __( 'Charcoal', D ), value: 'charcoal' },
	];

	function section( name, className, edit, sidebar ) {
		wp.blocks.registerBlockType( name, {
			edit: function ( props ) {
				var classes = 'function' === typeof className ? className( props ) : className;
				var hasAccent = 'accent' in props.attributes;
				if ( hasAccent && props.attributes.accent ) {
					classes += ' padlx-accent--' + props.attributes.accent;
				}
				var blockProps = be.useBlockProps( { className: 'padlx-section ' + classes } );
				var panels = sidebar ? sidebar( props ) : [];
				if ( hasAccent ) {
					panels = [ fieldsPanel( props, __( 'Colour', D ), [ { key: 'accent', label: __( 'Button and card colour', D ), options: accents } ] ) ].concat( panels );
				}
				return el(
					wp.element.Fragment,
					null,
					el.apply( null, [ be.InspectorControls, null ].concat( panels ) ),
					el( 'section', blockProps, edit( props ) )
				);
			},
			// Nothing is saved but the attributes: render.php draws the section.
			save: function () { return null; },
		} );
	}

	window.padlxBlocks = {
		el: el,
		__: __,
		D: D,
		text: text,
		button: button,
		linkControl: linkControl,
		imageControl: imageControl,
		fieldsPanel: fieldsPanel,
		listControl: listControl,
		blockList: blockList,
		section: section,
		tones: [
			{ label: __( 'Terracotta', D ), value: 'terracotta' },
			{ label: __( 'Olive', D ), value: 'olive' },
			{ label: __( 'Navy', D ), value: 'navy' },
			{ label: __( 'Charcoal', D ), value: 'charcoal' },
		],
	};
}() );
