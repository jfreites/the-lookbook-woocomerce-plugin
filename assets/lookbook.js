( function() {
	const hotspots = document.querySelectorAll( '[data-lookbook-hotspot]' );

	if ( ! hotspots.length ) {
		return;
	}

	hotspots.forEach( function( hotspot ) {
		const trigger = hotspot.querySelector( '.lookbook-woocommerce__hotspot-marker' );

		if ( ! trigger ) {
			return;
		}

		trigger.addEventListener( 'click', function() {
			const isActive = hotspot.classList.contains( 'is-active' );

			hotspots.forEach( function( item ) {
				item.classList.remove( 'is-active' );
				const itemTrigger = item.querySelector( '.lookbook-woocommerce__hotspot-marker' );

				if ( itemTrigger ) {
					itemTrigger.setAttribute( 'aria-expanded', 'false' );
				}
			} );

			if ( ! isActive ) {
				hotspot.classList.add( 'is-active' );
				trigger.setAttribute( 'aria-expanded', 'true' );
			}
		} );
	} );

	document.addEventListener( 'click', function( event ) {
		if ( event.target.closest( '[data-lookbook-hotspot]' ) ) {
			return;
		}

		hotspots.forEach( function( hotspot ) {
			hotspot.classList.remove( 'is-active' );
			const trigger = hotspot.querySelector( '.lookbook-woocommerce__hotspot-marker' );

			if ( trigger ) {
				trigger.setAttribute( 'aria-expanded', 'false' );
			}
		} );
	} );
}() );
