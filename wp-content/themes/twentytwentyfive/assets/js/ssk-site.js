/* SSK Digital Marketing – mobile menu toggle. */
( function () {
	var btn = document.querySelector( '.ssk-menu-btn' );
	var header = document.querySelector( '.ssk-header' );
	if ( ! btn || ! header ) {
		return;
	}
	btn.addEventListener( 'click', function () {
		var open = header.classList.toggle( 'is-open' );
		btn.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
	} );
	document.addEventListener( 'keydown', function ( e ) {
		if ( 'Escape' === e.key && header.classList.contains( 'is-open' ) ) {
			header.classList.remove( 'is-open' );
			btn.setAttribute( 'aria-expanded', 'false' );
			btn.focus();
		}
	} );
} )();
