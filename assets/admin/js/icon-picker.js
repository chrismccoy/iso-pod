/**
 * Admin icon picker.
 */
( function () {
	'use strict';

	var data = window.isoPodIcons || {};
	var groups = data.groups || {};
	var modal = null;
	var grid = null;
	var search = null;
	var tabs = null;
	var empty = null;
	var activeInput = null;
	var lastFocus = null;
	var activeGroup = '*';

	/**
	 * Flatten the grouped dataset into renderable entries.
	 */
	function flatten() {
		var out = [];

		Object.keys( groups ).forEach( function ( label ) {
			( groups[ label ] || [] ).forEach( function ( icon ) {
				out.push( { icon: icon, group: label } );
			} );
		} );

		return out;
	}

	var entries = flatten();

	/**
	 * Add the solid style when a stored value carries no style token.
	 */
	function renderClass( icon ) {
		var styles = [ 'fa-solid', 'fa-regular', 'fa-brands', 'fa-light', 'fa-thin', 'fa-duotone' ];
		var tokens = icon.split( /\s+/ );
		var hasStyle = tokens.some( function ( token ) {
			return styles.indexOf( token ) !== -1;
		} );

		return hasStyle ? icon : 'fa-solid ' + icon;
	}

	/**
	 * Human-readable label for an icon identifier.
	 */
	function labelFor( icon ) {
		return icon.replace( /fa-brands\s+/, '' ).replace( /^fa-/, '' ).replace( /-/g, ' ' );
	}

	function cacheNodes() {
		modal = document.getElementById( 'ip-icon-modal' );

		if ( ! modal ) {
			return false;
		}

		grid = modal.querySelector( '.ip-icon-grid' );
		search = modal.querySelector( '.ip-icon-search' );
		tabs = modal.querySelector( '.ip-icon-groups' );
		empty = modal.querySelector( '.ip-icon-empty' );

		return true;
	}

	function buildTabs() {
		var labels = [ '*' ].concat( Object.keys( groups ) );

		tabs.innerHTML = '';

		labels.forEach( function ( label ) {
			var button = document.createElement( 'button' );

			button.type = 'button';
			button.className = 'ip-icon-tab';
			button.textContent = '*' === label ? ( data.allGroup || 'All' ) : label;
			button.setAttribute( 'role', 'tab' );
			button.dataset.group = label;
			button.setAttribute( 'aria-selected', label === activeGroup ? 'true' : 'false' );

			tabs.appendChild( button );
		} );
	}

	function renderGrid() {
		var term = ( search.value || '' ).trim().toLowerCase();
		var fragment = document.createDocumentFragment();
		var shown = 0;

		grid.innerHTML = '';

		entries.forEach( function ( entry ) {
			if ( '*' !== activeGroup && entry.group !== activeGroup ) {
				return;
			}

			if ( term && entry.icon.toLowerCase().indexOf( term ) === -1 ) {
				return;
			}

			var button = document.createElement( 'button' );
			var glyph = document.createElement( 'i' );
			var name = document.createElement( 'span' );

			button.type = 'button';
			button.className = 'ip-icon-choice';
			button.dataset.icon = entry.icon;
			button.setAttribute( 'role', 'option' );
			button.setAttribute( 'aria-selected', 'false' );
			button.title = entry.icon;

			glyph.className = renderClass( entry.icon );
			glyph.setAttribute( 'aria-hidden', 'true' );

			name.className = 'ip-icon-choice__label';
			name.textContent = labelFor( entry.icon );

			button.appendChild( glyph );
			button.appendChild( name );
			fragment.appendChild( button );
			shown++;
		} );

		grid.appendChild( fragment );
		empty.hidden = shown > 0;
	}

	function openModal( input ) {
		activeInput = input;
		lastFocus = document.activeElement;
		activeGroup = '*';
		search.value = '';

		buildTabs();
		renderGrid();

		modal.hidden = false;
		document.body.classList.add( 'ip-icon-modal-open' );
		search.focus();
	}

	function closeModal() {
		if ( ! modal || modal.hidden ) {
			return;
		}

		modal.hidden = true;
		document.body.classList.remove( 'ip-icon-modal-open' );

		if ( lastFocus && document.contains( lastFocus ) ) {
			lastFocus.focus();
		}

		activeInput = null;
	}

	/**
	 * Write a value into a control and refresh its preview glyph.
	 */
	function setValue( input, icon ) {
		var control = input.closest( '.ip-icon-control' );
		var preview = control ? control.querySelector( '.ip-icon-preview' ) : null;
		var glyph = control ? control.querySelector( '.ip-icon-preview__glyph' ) : null;

		input.value = icon;

		if ( glyph ) {
			glyph.className = 'ip-icon-preview__glyph ' + ( icon ? renderClass( icon ) : '' );
		}

		if ( preview ) {
			preview.classList.toggle( 'is-set', Boolean( icon ) );
		}

		input.dispatchEvent( new Event( 'change', { bubbles: true } ) );
	}

	document.addEventListener( 'click', function ( event ) {
		var open = event.target.closest( '.ip-icon-open' );
		var clear = event.target.closest( '.ip-icon-clear' );
		var choice = event.target.closest( '.ip-icon-choice' );
		var tab = event.target.closest( '.ip-icon-tab' );

		if ( open ) {
			event.preventDefault();

			var target = document.getElementById( open.dataset.target );

			if ( target && cacheNodes() ) {
				openModal( target );
			}

			return;
		}

		if ( clear ) {
			event.preventDefault();

			var input = document.getElementById( clear.dataset.target );

			if ( input ) {
				setValue( input, '' );
			}

			return;
		}

		if ( tab ) {
			event.preventDefault();
			activeGroup = tab.dataset.group;

			Array.prototype.forEach.call( tabs.querySelectorAll( '.ip-icon-tab' ), function ( node ) {
				node.setAttribute( 'aria-selected', node === tab ? 'true' : 'false' );
			} );

			renderGrid();

			return;
		}

		if ( choice && activeInput ) {
			event.preventDefault();
			setValue( activeInput, choice.dataset.icon );
			closeModal();

			return;
		}

		if ( event.target.closest( '[data-ip-close]' ) ) {
			event.preventDefault();
			closeModal();
		}
	} );

	document.addEventListener( 'input', function ( event ) {
		if ( event.target.classList.contains( 'ip-icon-search' ) ) {
			renderGrid();
		}
	} );

	document.addEventListener( 'keydown', function ( event ) {
		if ( 'Escape' === event.key ) {
			closeModal();
		}
	} );
}() );

/**
 * Pill colour swatch preview.
 */
( function () {
	'use strict';

	document.addEventListener( 'change', function ( event ) {
		var select = event.target.closest( '.ip-pill-select' );

		if ( ! select ) {
			return;
		}

		var control = select.closest( '.ip-pill-control' );
		var swatch = control ? control.querySelector( '.ip-pill-swatch' ) : null;
		var option = select.options[ select.selectedIndex ];

		if ( swatch && option ) {
			swatch.style.background = option.dataset.swatch || '';
		}
	} );
}() );
