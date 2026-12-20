// Opens and closes the header menu on small screens.
( function () {
	const button = document.querySelector( '.menu-toggle' );
	const nav = document.getElementById( 'main-nav' );
	if ( ! button || ! nav ) {
		return;
	}

	// The menu only collapses once this script is running, so it still works without JavaScript.
	document.documentElement.classList.add( 'has-menu-toggle' );

	function setOpen( open ) {
		button.setAttribute( 'aria-expanded', String( open ) );
		nav.classList.toggle( 'is-open', open );
	}

	button.addEventListener( 'click', function () {
		setOpen( button.getAttribute( 'aria-expanded' ) !== 'true' );
	} );

	// Close after choosing a link to a section of the same page.
	nav.addEventListener( 'click', function ( event ) {
		if ( event.target.closest( 'a' ) ) {
			setOpen( false );
		}
	} );

	document.addEventListener( 'keydown', function ( event ) {
		if ( event.key === 'Escape' && nav.classList.contains( 'is-open' ) ) {
			setOpen( false );
			button.focus();
		}
	} );
} )();
