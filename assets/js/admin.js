/* NexCode Light – meta box tabs and image pickers */
( function () {
	'use strict';

	document.addEventListener( 'click', function ( e ) {
		var tab = e.target.closest( '.nexcode-mb__tabs button' );
		if ( tab ) {
			var box = tab.closest( '.nexcode-mb' );
			box.querySelectorAll( '.nexcode-mb__tabs button' ).forEach( function ( b ) {
				b.classList.toggle( 'is-active', b === tab );
			} );
			box.querySelectorAll( '.nexcode-mb__panel' ).forEach( function ( p ) {
				p.classList.toggle( 'is-active', p.dataset.panel === tab.dataset.tab );
			} );
			return;
		}

		var pick = e.target.closest( '.nexcode-mb__pick' );
		if ( pick && window.wp && wp.media ) {
			e.preventDefault();
			var wrap = pick.closest( '.nexcode-mb__image' );
			var frame = wp.media( { multiple: false, library: { type: 'image' } } );
			frame.on( 'select', function () {
				var file = frame.state().get( 'selection' ).first().toJSON();
				wrap.querySelector( 'input' ).value = 'id' === wrap.dataset.return ? file.id : file.url;
				var img = wrap.querySelector( 'img' );
				img.src = file.sizes && file.sizes.medium ? file.sizes.medium.url : file.url;
				img.hidden = false;
				wrap.querySelector( '.nexcode-mb__clear' ).hidden = false;
			} );
			frame.open();
			return;
		}

		var clear = e.target.closest( '.nexcode-mb__clear' );
		if ( clear ) {
			e.preventDefault();
			var w = clear.closest( '.nexcode-mb__image' );
			w.querySelector( 'input' ).value = '';
			w.querySelector( 'img' ).hidden = true;
			clear.hidden = true;
		}
	} );
} )();
