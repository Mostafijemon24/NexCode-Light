/*!
 * NexCode Light front end script. Vanilla, deferred, no dependencies.
 */
( function () {
	'use strict';

	var doc = document;
	var root = doc.documentElement;
	var cfg = window.nexcodeCfg || {};

	function $( sel, ctx ) {
		return ( ctx || doc ).querySelector( sel );
	}

	function $$( sel, ctx ) {
		return Array.prototype.slice.call( ( ctx || doc ).querySelectorAll( sel ) );
	}

	/* Preloader ------------------------------------------------------------- */
	function loaded() {
		root.classList.add( 'v-loaded' );
	}
	if ( 'complete' === doc.readyState ) {
		loaded();
	} else {
		window.addEventListener( 'load', loaded );
		setTimeout( loaded, 4000 );
	}

	/* Panels: mobile menu and search ---------------------------------------- */
	var lastFocus = null;

	function panelFor( btn ) {
		var id = btn.getAttribute( 'aria-controls' ) || ( 'search' === btn.dataset.vToggle ? 'v-search' : 'v-mmenu' );
		return doc.getElementById( id );
	}

	function setExpanded( panel, state ) {
		$$( '[data-v-toggle][aria-expanded]' ).forEach( function ( b ) {
			if ( panelFor( b ) === panel ) {
				b.setAttribute( 'aria-expanded', state ? 'true' : 'false' );
			}
		} );
	}

	function isModal( panel ) {
		return ! panel.classList.contains( 'v-mmenu--dropdown' ) && ! panel.classList.contains( 'v-hsearch__drop' );
	}

	function openPanel( panel, trigger ) {
		lastFocus = trigger || doc.activeElement;
		panel.hidden = false;
		void panel.offsetWidth; // let the transition start from the hidden state
		panel.classList.add( 'is-open' );
		setExpanded( panel, true );
		if ( isModal( panel ) ) {
			doc.body.classList.add( 'v-lock' );
		}
		var field = $( 'input[type="search"]', panel );
		if ( field ) {
			setTimeout( function () {
				field.focus();
			}, 60 );
		}
	}

	function closePanel( panel ) {
		if ( ! panel || panel.hidden ) {
			return;
		}
		panel.classList.remove( 'is-open' );
		setExpanded( panel, false );
		doc.body.classList.remove( 'v-lock' );
		setTimeout( function () {
			if ( ! panel.classList.contains( 'is-open' ) ) {
				panel.hidden = true;
			}
		}, isModal( panel ) ? 320 : 0 );
		if ( lastFocus && lastFocus.focus ) {
			lastFocus.focus();
		}
	}

	doc.addEventListener( 'click', function ( e ) {
		var t = e.target;

		var toggle = t.closest( '[data-v-toggle]' );
		if ( toggle ) {
			var panel = panelFor( toggle );
			if ( panel ) {
				e.preventDefault();
				if ( panel.hidden ) {
					openPanel( panel, toggle );
				} else {
					closePanel( panel );
				}
			}
			return;
		}

		// Submenu accordion (mobile menu, vertical header, touch devices).
		var sub = t.closest( '.v-sub-toggle' );
		if ( sub ) {
			e.preventDefault();
			var li = sub.parentElement;
			var open = li.classList.toggle( 'is-open' );
			sub.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
			return;
		}

		// Same page links close the mobile menu.
		var link = t.closest( '.v-mmenu a[href*="#"]' );
		if ( link ) {
			closePanel( link.closest( '.v-mmenu' ) );
		}

		var copy = t.closest( '[data-v-copy]' );
		if ( copy && navigator.clipboard ) {
			navigator.clipboard.writeText( copy.dataset.vCopy ).then( function () {
				copy.classList.add( 'is-copied' );
				setTimeout( function () {
					copy.classList.remove( 'is-copied' );
				}, 1600 );
			} );
			return;
		}

		if ( t.closest( '[data-v-totop]' ) ) {
			window.scrollTo( { top: 0, behavior: 'smooth' } );
			return;
		}

		// Dropdown search closes on an outside click.
		var drop = $( '.v-hsearch__drop:not([hidden])' );
		if ( drop && ! t.closest( '.v-hsearch' ) ) {
			closePanel( drop );
		}
	} );

	doc.addEventListener( 'keydown', function ( e ) {
		if ( 'Escape' !== e.key ) {
			return;
		}
		$$( '.v-mmenu.is-open, .v-search-overlay.is-open, .v-hsearch__drop.is-open' ).forEach( closePanel );
		$$( '.v-menu li.is-open' ).forEach( function ( li ) {
			li.classList.remove( 'is-open' );
		} );
	} );

	/* Keep dropdowns inside the viewport ------------------------------------ */
	$$( '.v-menu .menu-item-has-children' ).forEach( function ( li ) {
		li.addEventListener( 'mouseenter', function () {
			var menu = li.querySelector( ':scope > .sub-menu' );
			if ( ! menu || li.classList.contains( 'v-mega' ) || li.closest( '.v-mega, .v-header--vertical' ) ) {
				return;
			}
			menu.classList.remove( 'is-flip' );
			var rect = menu.getBoundingClientRect();
			if ( rect.right > window.innerWidth - 8 || rect.left < 8 ) {
				menu.classList.add( 'is-flip' );
			}
		} );
	} );

	/* Sticky header and go to top ------------------------------------------- */
	var header = $( '.v-header:not(.v-header--vertical)' );
	var topbar = header ? $( '.v-topbar', header ) : null;
	var totop = $( '[data-v-totop]' );
	var sticky = header && cfg.sticky && 'none' !== cfg.sticky;
	var lastY = window.scrollY;
	var ticking = false;

	if ( totop ) {
		totop.hidden = false;
	}

	function measure() {
		if ( sticky ) {
			root.style.setProperty( '--v-topbar-h', ( topbar ? topbar.offsetHeight : 0 ) + 'px' );
		}
	}

	function onScroll() {
		var y = window.scrollY;
		ticking = false;

		if ( sticky ) {
			var offset = topbar ? topbar.offsetHeight : 0;
			header.classList.toggle( 'is-stuck', y > offset + 8 );

			if ( 'smart' === cfg.sticky ) {
				if ( y > header.offsetHeight + 120 && y > lastY + 4 && ! doc.body.classList.contains( 'v-lock' ) ) {
					header.classList.add( 'is-hidden' );
				} else if ( y < lastY - 4 || y < header.offsetHeight ) {
					header.classList.remove( 'is-hidden' );
				}
			}
		}

		if ( totop ) {
			totop.classList.toggle( 'is-visible', y > 480 );
		}
		lastY = y;
	}

	if ( sticky || totop ) {
		measure();
		onScroll();
		window.addEventListener( 'scroll', function () {
			if ( ! ticking ) {
				ticking = true;
				requestAnimationFrame( onScroll );
			}
		}, { passive: true } );
		window.addEventListener( 'resize', measure, { passive: true } );
	}

	/* Load more and infinite scroll ----------------------------------------- */
	function loadMore( wrap ) {
		var link = $( 'a[data-v-loadmore]', wrap );
		var list = wrap.previousElementSibling;
		if ( ! link || ! list || wrap.classList.contains( 'is-loading' ) ) {
			return;
		}

		var label = link.textContent;
		wrap.classList.add( 'is-loading' );
		link.textContent = cfg.loading || label;

		fetch( link.href, { credentials: 'same-origin' } )
			.then( function ( r ) {
				return r.text();
			} )
			.then( function ( html ) {
				var page = new DOMParser().parseFromString( html, 'text/html' );
				var next = $( '.v-loadmore a[data-v-loadmore]', page );
				var items = $( '#primary [data-v-posts]', page );

				if ( items ) {
					$$( ':scope > .v-post', items ).forEach( function ( item ) {
						list.appendChild( doc.importNode( item, true ) );
					} );
				}
				if ( next ) {
					link.href = next.href;
					link.textContent = label;
					wrap.classList.remove( 'is-loading' );
				} else {
					wrap.remove();
				}
			} )
			.catch( function () {
				window.location.href = link.href;
			} );
	}

	$$( '.v-loadmore' ).forEach( function ( wrap ) {
		$( 'a', wrap ).addEventListener( 'click', function ( e ) {
			e.preventDefault();
			loadMore( wrap );
		} );

		if ( 'infinite' === wrap.dataset.mode && 'IntersectionObserver' in window ) {
			new IntersectionObserver( function ( entries ) {
				if ( entries[ 0 ].isIntersecting ) {
					loadMore( wrap );
				}
			}, { rootMargin: '400px' } ).observe( wrap );
		}
	} );

	/* Collapsible sidebar widgets -------------------------------------------- */
	if ( cfg.widgets ) {
		$$( '.v-sidebar .widget' ).forEach( function ( widget ) {
			var title = $( '.widget-title', widget );
			if ( ! title ) {
				return;
			}
			widget.classList.add( 'is-toggle' );
			widget.classList.toggle( 'is-collapsed', 'closed' === cfg.widgets );
			title.setAttribute( 'role', 'button' );
			title.tabIndex = 0;

			function flip() {
				widget.classList.toggle( 'is-collapsed' );
			}
			title.addEventListener( 'click', flip );
			title.addEventListener( 'keydown', function ( e ) {
				if ( 'Enter' === e.key || ' ' === e.key ) {
					e.preventDefault();
					flip();
				}
			} );
		} );
	}

	/* Image fade in ----------------------------------------------------------- */
	if ( doc.body.classList.contains( 'v-img-fade' ) ) {
		root.classList.add( 'v-img-ready' );
		$$( 'img[loading="lazy"]' ).forEach( function ( img ) {
			if ( img.complete ) {
				img.classList.add( 'is-loaded' );
			} else {
				img.addEventListener( 'load', function () {
					img.classList.add( 'is-loaded' );
				} );
				img.addEventListener( 'error', function () {
					img.classList.add( 'is-loaded' );
				} );
			}
		} );
	}
} )();
