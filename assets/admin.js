/* Bouwt de shortcode op uit de evenementkeuze en kopieert hem naar het klembord. */
( function () {
	var select = document.getElementById( 'mijnetickets-event' );
	var output = document.getElementById( 'mijnetickets-shortcode' );
	var button = document.getElementById( 'mijnetickets-copy' );

	if ( ! output ) {
		return;
	}

	function render() {
		var shopId = select ? select.value : '';

		output.value = '[mijnetickets' + ( shopId ? ' shop_id=' + shopId : '' ) + ']';
	}

	if ( select ) {
		select.addEventListener( 'change', render );
	}

	render();

	if ( ! button ) {
		return;
	}

	button.addEventListener( 'click', function () {
		var label = button.textContent;

		function done( ok ) {
			button.textContent = ok ? 'Gekopieerd!' : 'Kopiëren mislukt';
			window.setTimeout( function () {
				button.textContent = label;
			}, 2000 );
		}

		output.focus();
		output.select();
		output.setSelectionRange( 0, output.value.length );

		// navigator.clipboard bestaat alleen in een secure context (https of
		// localhost), dus op een http-installatie is execCommand nodig.
		if ( window.navigator.clipboard && window.isSecureContext ) {
			window.navigator.clipboard.writeText( output.value ).then(
				function () {
					done( true );
				},
				function () {
					done( document.execCommand( 'copy' ) );
				}
			);

			return;
		}

		try {
			done( document.execCommand( 'copy' ) );
		} catch ( e ) {
			done( false );
		}
	} );
} )();
