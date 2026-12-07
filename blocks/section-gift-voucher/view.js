/**
 * Keeps the gift voucher preview, total and button in step with the amount chosen. A typed amount
 * clears the chosen chip, and choosing a chip clears the typed amount, so only one ever counts.
 * Without this script the form still works: the server takes a typed amount over a chosen one.
 */
( function () {
	'use strict';

	function money( n ) {
		return '$' + n.toLocaleString( 'en-AU' );
	}

	document.querySelectorAll( '[data-padlx-voucher]' ).forEach( function ( form ) {
		var section = form.closest( '.padlx-gift-voucher' );
		var custom = form.querySelector( '[name="bwpx[custom]"]' );
		var chips = form.querySelectorAll( '[name="bwpx[amount]"]' );

		function update() {
			var typed = parseInt( ( custom.value || '' ).replace( /[^0-9]/g, '' ), 10 );
			var chosen = form.querySelector( '[name="bwpx[amount]"]:checked' );
			var amount = typed > 0 ? typed : ( chosen ? parseInt( chosen.value, 10 ) : 0 );
			section.querySelectorAll( '[data-padlx-voucher-show]' ).forEach( function ( node ) {
				node.textContent = money( amount );
			} );
			var label = form.querySelector( '[data-padlx-voucher-label]' );
			if ( label ) {
				label.textContent = amount > 0 ? ' · ' + money( amount ) : '';
			}
		}

		custom.addEventListener( 'input', function () {
			if ( custom.value.trim() ) {
				chips.forEach( function ( chip ) { chip.checked = false; } );
			}
			update();
		} );
		chips.forEach( function ( chip ) {
			chip.addEventListener( 'change', function () {
				custom.value = '';
				update();
			} );
		} );
	} );
}() );
