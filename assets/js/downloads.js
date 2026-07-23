( function () {
	'use strict';
	var tabs   = document.querySelectorAll( '.ndl-tab' );
	var panels = document.querySelectorAll( '.ndl-panel' );
	if ( ! tabs.length ) return;

	function activateTab( target, updateHash ) {
		var tab = document.querySelector( '.ndl-tab[data-tab="' + target + '"]' );
		var panel = document.getElementById( 'tab-' + target );
		if ( ! tab || ! panel ) return;

		tabs.forEach( function ( t ) {
			t.classList.remove( 'is-active' );
		} );
		panels.forEach( function ( p ) {
			p.classList.remove( 'is-active' );
			p.hidden = true;
		} );

		tab.classList.add( 'is-active' );
		panel.classList.add( 'is-active' );
		panel.hidden = false;

		if ( updateHash && window.history && window.history.replaceState ) {
			window.history.replaceState( null, '', '#tab-' + target );
		}
	}

	tabs.forEach( function ( tab ) {
		tab.addEventListener( 'click', function () {
			activateTab( this.dataset.tab, true );
		} );
	} );

	if ( window.location.hash ) {
		activateTab( window.location.hash.replace( '#tab-', '' ), false );
	}
} )();
