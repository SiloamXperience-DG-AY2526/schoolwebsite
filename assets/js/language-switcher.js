/**
 * Language switcher. Google Translate translates the current page in place (same URL),
 * remembered by its "googtrans" cookie. Its script (~100 KB) loads only when a visitor
 * picks a language, or already chose one earlier. The bar copy moves into the phone menu
 * panel on phones (without JS it simply stays in the bar).
 */
( function () {
	var cfg = window.svltiLang || {};
	var root = document.querySelector( '[data-svlti-lang]' );
	if ( ! root ) {
		return;
	}
	var loaded = false;

	function current() {
		var m = document.cookie.match( /(?:^|; )googtrans=\/en\/([^;]+)/ );
		return m ? decodeURIComponent( m[ 1 ] ) : 'en';
	}

	function setCookie( code ) {
		var v = code === 'en' ? '' : '/en/' + code;
		var exp = code === 'en' ? '; expires=Thu, 01 Jan 1970 00:00:00 GMT' : '; max-age=31536000';
		document.cookie = 'googtrans=' + v + '; path=/' + exp;
		var host = location.hostname;
		if ( host.indexOf( '.' ) > 0 ) {
			document.cookie = 'googtrans=' + v + '; path=/; domain=' + host + exp;
		}
	}

	function load() {
		if ( loaded ) {
			return;
		}
		loaded = true;
		var holder = document.createElement( 'div' );
		holder.id = 'google_translate_element';
		holder.hidden = true;
		document.body.appendChild( holder );
		window.googleTranslateElementInit = function () {
			new window.google.translate.TranslateElement( {
				pageLanguage: 'en',
				includedLanguages: cfg.codes,
				autoDisplay: false
			}, 'google_translate_element' );
		};
		var s = document.createElement( 'script' );
		s.src = 'https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit';
		s.async = true;
		document.body.appendChild( s );
	}

	var selects = [];
	function sync( code ) {
		selects.forEach( function ( s ) {
			s.value = code;
		} );
	}

	function onChange( e ) {
		var code = e.target.value;
		var had = current();
		sync( code );
		setCookie( code );
		// Reload the same URL when going back to English or switching between languages.
		if ( code === 'en' || had !== 'en' ) {
			location.reload();
		} else {
			load();
		}
	}

	function bind( box ) {
		var sel = box.querySelector( 'select' );
		sel.addEventListener( 'change', onChange );
		selects.push( sel );
	}

	bind( root );

	// Phone: also offer it inside the menu panel.
	var dialog = document.querySelector( '.site-header .wp-block-navigation__responsive-dialog' );
	if ( dialog ) {
		var copy = root.cloneNode( true );
		var sel = copy.querySelector( 'select' );
		sel.id = 'svlti-lang-select-menu';
		copy.querySelector( 'label' ).setAttribute( 'for', sel.id );
		copy.classList.add( 'svlti-lang--menu' );
		dialog.appendChild( copy );
		bind( copy );
		document.documentElement.classList.add( 'svlti-lang-in-menu' );
	}

	var saved = current();
	sync( saved );
	if ( saved !== 'en' ) {
		load();
	}
}() );
