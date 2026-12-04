/**
 * Web de una sola página (tema Consejo Iberoamericano 0.6.0).
 * - Guarda la altura de la cabecera fija para que las secciones no queden debajo.
 * - Marca en el menú la sección que se está viendo.
 * - Cierra el menú del móvil al elegir una sección.
 */
( function () {
	var root = document.documentElement;
	var header = document.querySelector( '.wp-site-blocks > header' );

	function setHeaderHeight() {
		if ( header ) {
			root.style.setProperty( '--cipe-header-h', header.offsetHeight + 'px' );
		}
	}

	function normPath( path ) {
		return path.replace( /\/+$/, '' );
	}

	var here = normPath( window.location.pathname );
	var items = [];

	document.querySelectorAll( '.wp-block-navigation a.wp-block-navigation-item__content' ).forEach( function ( link ) {
		var url;
		try {
			url = new URL( link.href, window.location.href );
		} catch ( e ) {
			return;
		}
		if ( normPath( url.pathname ) !== here ) {
			return;
		}
		var id = url.hash ? decodeURIComponent( url.hash.slice( 1 ) ) : '';
		var target = id ? document.getElementById( id ) : null;
		if ( id && ! target ) {
			return;
		}
		items.push( { link: link, li: link.closest( 'li' ), target: target } );
	} );

	var hasSections = items.some( function ( item ) {
		return item.target;
	} );

	function update() {
		if ( header ) {
			header.classList.toggle( 'is-scrolled', window.scrollY > 4 );
		}
		if ( ! hasSections ) {
			return;
		}
		var offset = ( header ? header.offsetHeight : 0 ) + 120;
		var current = null;
		items.forEach( function ( item ) {
			if ( ! item.target ) {
				if ( ! current ) {
					current = item;
				}
				return;
			}
			if ( item.target.getBoundingClientRect().top - offset <= 0 ) {
				current = item;
			}
		} );
		// Al llegar al final de la página se marca la última sección.
		if ( window.innerHeight + window.scrollY >= root.scrollHeight - 2 ) {
			for ( var i = items.length - 1; i >= 0; i-- ) {
				if ( items[ i ].target ) {
					current = items[ i ];
					break;
				}
			}
		}
		items.forEach( function ( item ) {
			var on = item === current;
			if ( item.li ) {
				item.li.classList.toggle( 'current-menu-item', on );
			}
			if ( on ) {
				item.link.setAttribute( 'aria-current', item.target ? 'location' : 'page' );
			} else {
				item.link.removeAttribute( 'aria-current' );
			}
		} );
	}

	var ticking = false;
	function onScroll() {
		if ( ticking ) {
			return;
		}
		ticking = true;
		window.requestAnimationFrame( function () {
			ticking = false;
			update();
		} );
	}

	document.addEventListener( 'click', function ( event ) {
		var link = event.target.closest ? event.target.closest( 'a' ) : null;
		if ( ! link ) {
			return;
		}
		// En el menú del móvil, cerrarlo antes de ir a la sección.
		var overlay = link.closest( '.wp-block-navigation__responsive-container.is-menu-open' );
		if ( overlay ) {
			var close = overlay.querySelector( '.wp-block-navigation__responsive-container-close' );
			if ( close ) {
				close.click();
			}
		}
		// «Inicio» estando ya en el Inicio: subir arriba sin recargar.
		var match = items.filter( function ( item ) {
			return item.link === link && ! item.target;
		} )[ 0 ];
		if ( match && hasSections ) {
			event.preventDefault();
			window.scrollTo( { top: 0, behavior: 'smooth' } );
			if ( window.history && window.history.replaceState ) {
				window.history.replaceState( null, '', window.location.pathname + window.location.search );
			}
		}
	} );

	setHeaderHeight();
	update();
	window.addEventListener( 'resize', function () {
		setHeaderHeight();
		onScroll();
	} );
	window.addEventListener( 'scroll', onScroll, { passive: true } );
} )();
