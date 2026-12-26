/**
 * Phoenix Electric — front-end behaviour.
 *
 * Plain JavaScript, no libraries, loaded deferred. Everything here is an
 * enhancement: the menu, the guide and the worksheet all work without it.
 */
( function () {
	'use strict';

	var reduceMotion = window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;

	function $( sel, root ) {
		return ( root || document ).querySelector( sel );
	}
	function $$( sel, root ) {
		return Array.prototype.slice.call( ( root || document ).querySelectorAll( sel ) );
	}

	/* ---------------------------------------------------------------------
	 * Menu
	 * ------------------------------------------------------------------ */
	function initNav() {
		var toggle = $( '[data-pe-nav-toggle]' );
		var nav = $( '[data-pe-nav]' );
		if ( ! toggle || ! nav ) {
			return;
		}

		function setOpen( open ) {
			toggle.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
			nav.classList.toggle( 'is-open', open );
		}

		toggle.addEventListener( 'click', function () {
			setOpen( toggle.getAttribute( 'aria-expanded' ) !== 'true' );
		} );

		var subToggles = $$( '[data-pe-sub-toggle]', nav );

		function closeSubs( except ) {
			subToggles.forEach( function ( btn ) {
				if ( btn !== except ) {
					btn.setAttribute( 'aria-expanded', 'false' );
				}
			} );
		}

		subToggles.forEach( function ( btn ) {
			btn.addEventListener( 'click', function () {
				var open = btn.getAttribute( 'aria-expanded' ) !== 'true';
				closeSubs( btn );
				btn.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
			} );
		} );

		document.addEventListener( 'keydown', function ( event ) {
			if ( event.key !== 'Escape' ) {
				return;
			}
			var openSub = subToggles.filter( function ( btn ) {
				return btn.getAttribute( 'aria-expanded' ) === 'true';
			} )[ 0 ];
			if ( openSub ) {
				closeSubs();
				openSub.focus();
			} else if ( toggle.getAttribute( 'aria-expanded' ) === 'true' ) {
				setOpen( false );
				toggle.focus();
			}
		} );

		document.addEventListener( 'click', function ( event ) {
			if ( ! nav.contains( event.target ) ) {
				closeSubs();
			}
		} );
	}

	/* ---------------------------------------------------------------------
	 * Reveal on scroll: the design system's 250ms fade + 8px rise.
	 * Only applied to things below the first screen, so nothing flashes.
	 * ------------------------------------------------------------------ */
	function initReveal() {
		if ( reduceMotion || ! ( 'IntersectionObserver' in window ) ) {
			return;
		}
		var targets = $$( '.pe-main .pe-card, .pe-main .pe-step, .pe-main .pe-service, .pe-main .pe-intro, .pe-main .pe-strip' ).filter( function ( el ) {
			return el.getBoundingClientRect().top > window.innerHeight && ! el.closest( '.pe-guide, .pe-worksheet' );
		} );
		if ( ! targets.length ) {
			return;
		}
		var observer = new IntersectionObserver( function ( entries ) {
			entries.forEach( function ( entry ) {
				if ( entry.isIntersecting ) {
					entry.target.classList.add( 'is-in' );
					observer.unobserve( entry.target );
				}
			} );
		}, { rootMargin: '0px 0px -40px 0px' } );
		targets.forEach( function ( el ) {
			el.classList.add( 'pe-reveal' );
			observer.observe( el );
		} );
	}

	/* ---------------------------------------------------------------------
	 * "What do I need?" guide
	 * ------------------------------------------------------------------ */
	function initGuide( form ) {
		var steps = $$( '[data-pe-step]', form );
		var back = $( '[data-pe-guide-back]', form );
		var next = $( '[data-pe-guide-next]', form );
		var submit = $( '[data-pe-guide-submit]', form );
		var error = $( '[data-pe-guide-error]', form );
		var progress = $( '[data-pe-guide-progress]', form );
		var alertBox = $( '[data-pe-emergency]', form );
		var summary = $( '[data-pe-guide-summary]', form );
		var summaryList = $( '[data-pe-guide-summary-list]', form );
		var index = 0;

		function picked( name ) {
			var input = $( 'input[name="' + name + '"]:checked', form );
			return input ? input.value : '';
		}

		function labelOf( input ) {
			var label = input.closest( 'label' );
			var text = label ? ( $( '.pe-choice__label', label ) || label ).textContent : '';
			return text.replace( /\s+/g, ' ' ).trim();
		}

		function updateAlert() {
			if ( ! alertBox ) {
				return;
			}
			var burn = $( 'input[value="pw_burn"]', form );
			var need = picked( 'pe_need' );
			var urgent = picked( 'pe_urgency' ) === 'emergency' || ( need === 'power' && burn && burn.checked );
			alertBox.hidden = ! urgent;
		}

		function buildSummary() {
			var need = picked( 'pe_need' );
			var items = [];
			[ 'pe_need', 'pe_urgency', 'pe_property' ].forEach( function ( name ) {
				var input = $( 'input[name="' + name + '"]:checked', form );
				if ( input ) {
					items.push( labelOf( input ) );
				}
			} );
			$$( '[data-pe-detail="' + need + '"] input:checked', form ).forEach( function ( input ) {
				items.push( input.closest( 'label' ).textContent.replace( /\s+/g, ' ' ).trim() );
			} );
			summaryList.textContent = '';
			items.forEach( function ( text ) {
				var li = document.createElement( 'li' );
				li.textContent = text;
				summaryList.appendChild( li );
			} );
			summary.hidden = ! items.length;
		}

		function show( i, moveFocus ) {
			index = Math.max( 0, Math.min( steps.length - 1, i ) );
			var need = picked( 'pe_need' );
			var name = steps[ index ].getAttribute( 'data-pe-step' );

			steps.forEach( function ( step, n ) {
				step.classList.toggle( 'is-current', n === index );
			} );
			$$( '[data-pe-detail]', form ).forEach( function ( el ) {
				var match = el.getAttribute( 'data-pe-detail' ) === need;
				if ( ! match && need && ! $( '[data-pe-detail="' + need + '"]', form ) ) {
					match = el.getAttribute( 'data-pe-detail' ) === 'other';
				}
				el.classList.toggle( 'is-current', match );
			} );
			$$( '[data-pe-rec]', form ).forEach( function ( el ) {
				el.classList.toggle( 'is-current', el.getAttribute( 'data-pe-rec' ) === need );
			} );

			var last = index === steps.length - 1;
			back.hidden = index === 0;
			next.hidden = last;
			submit.hidden = ! last;
			error.hidden = true;
			progress.textContent = last ? 'Done' : 'Step ' + ( index + 1 ) + ' of ' + ( steps.length - 1 );
			if ( name === 'result' ) {
				buildSummary();
			}
			updateAlert();

			if ( moveFocus ) {
				var target = name === 'result' ? steps[ index ] : ( $( 'input:checked', steps[ index ] ) || $( '.is-current input', steps[ index ] ) || $( 'input', steps[ index ] ) );
				if ( target ) {
					target.focus( { preventScroll: true } );
				}
				var top = form.getBoundingClientRect().top + window.pageYOffset - 110;
				window.scrollTo( { top: top, behavior: reduceMotion ? 'auto' : 'smooth' } );
			}
		}

		function valid() {
			var name = steps[ index ].getAttribute( 'data-pe-step' );
			var map = { need: 'pe_need', urgency: 'pe_urgency', property: 'pe_property' };
			if ( map[ name ] && ! picked( map[ name ] ) ) {
				error.hidden = false;
				var first = $( 'input', steps[ index ] );
				if ( first ) {
					first.focus();
				}
				return false;
			}
			return true;
		}

		function forward() {
			if ( valid() ) {
				show( index + 1, true );
			}
		}

		form.classList.add( 'is-enhanced' );
		steps[ steps.length - 1 ].setAttribute( 'tabindex', '-1' );
		next.addEventListener( 'click', forward );
		back.addEventListener( 'click', function () {
			show( index - 1, true );
		} );
		form.addEventListener( 'change', function () {
			error.hidden = true;
			updateAlert();
		} );
		form.addEventListener( 'submit', function ( event ) {
			if ( index < steps.length - 1 ) {
				event.preventDefault();
				forward();
				return;
			}
			// Only send the details that belong to the chosen need.
			var need = picked( 'pe_need' );
			$$( '[data-pe-detail] input', form ).forEach( function ( input ) {
				input.disabled = input.closest( '[data-pe-detail]' ).getAttribute( 'data-pe-detail' ) !== need;
			} );
		} );
		// Coming back with the browser's Back button: re-enable everything.
		window.addEventListener( 'pageshow', function () {
			$$( '[data-pe-detail] input', form ).forEach( function ( input ) {
				input.disabled = false;
			} );
		} );

		show( picked( 'pe_need' ) ? 1 : 0, false );
	}

	/* ---------------------------------------------------------------------
	 * Generator load worksheet. Arithmetic only: watts = volts x amps.
	 * ------------------------------------------------------------------ */
	function initWorksheet( form ) {
		var rowsBox = $( '[data-pe-ws-rows]', form );
		var result = $( '[data-pe-ws-result]', form );
		var kwOut = $( '[data-pe-ws-kw]', form );
		var notes = $( '[data-pe-ws-notes]', form );
		var presets = $( '[data-pe-ws-presets]', form );
		var counter = 100;
		var MOTORS = /a\/c|air con|heat pump|pump|refriger|fridge|freezer|furnace|air handler|compressor|fan/i;

		function rows() {
			return $$( '[data-pe-ws-row]', rowsBox );
		}

		function parts( row ) {
			return {
				label: $( 'input[type="text"]', row ),
				volts: $( 'select', row ),
				amps: $( 'input[type="number"]', row ),
				watts: $( '[data-pe-ws-watts]', row ),
				remove: $( '[data-pe-ws-remove]', row )
			};
		}

		function fmt( n ) {
			return Math.round( n ).toLocaleString( 'en-US' );
		}

		function addNote( text ) {
			var li = document.createElement( 'li' );
			li.textContent = text;
			notes.appendChild( li );
		}

		function update() {
			var total = 0;
			var motors = false;
			var filled = 0;
			rows().forEach( function ( row ) {
				var p = parts( row );
				var amps = parseFloat( p.amps.value );
				var volts = parseInt( p.volts.value, 10 ) === 240 ? 240 : 120;
				if ( amps > 0 && amps <= 400 ) {
					var watts = amps * volts;
					total += watts;
					filled++;
					p.watts.textContent = fmt( watts ) + ' W';
					if ( MOTORS.test( p.label.value ) ) {
						motors = true;
					}
				} else {
					p.watts.textContent = '';
				}
			} );

			result.hidden = filled === 0;
			if ( filled === 0 ) {
				return;
			}
			kwOut.textContent = ( total / 1000 ).toFixed( 1 );
			notes.textContent = '';

			var cov = $( 'input[name="pe_cov"]:checked', form );
			var main = $( 'input[name="pe_main"]:checked', form );
			var mainAmps = main ? parseInt( main.value, 10 ) : 0;

			if ( cov && cov.value === 'essential' ) {
				addNote( 'Essentials only: the generator is sized for these circuits, and only these are moved onto it.' );
			} else if ( cov && cov.value === 'managed' ) {
				addNote( 'Managed whole home: load management holds the largest loads off when the generator is busy, so it can be smaller than everything added together.' );
			} else {
				addNote( 'Full whole home: with an automatic transfer switch and no load management, the generator has to carry the whole calculated load of the house, not just this list (NEC 702.4).' );
			}

			if ( mainAmps ) {
				var ceiling = 240 * mainAmps;
				if ( total > ceiling ) {
					addNote( 'This list adds up to more than a ' + mainAmps + '-amp service can deliver (' + ( ceiling / 1000 ).toFixed( 0 ) + ' kW). Breaker sizes overstate what an appliance draws; check the nameplates.' );
				} else {
					addNote( 'Your ' + mainAmps + '-amp service tops out at ' + ( ceiling / 1000 ).toFixed( 0 ) + ' kW. This list is ' + Math.round( ( total / ceiling ) * 100 ) + '% of that.' );
				}
			}
			if ( motors ) {
				addNote( 'Some of these have motors. They draw a short surge when they start, which is added in the real sizing.' );
			}
			addNote( 'Altitude is not applied here. The manufacturer\'s derating for your elevation is.' );
			addNote( 'Rough guide only. A licensed electrician confirms the size with a load calculation.' );
		}

		function addRow( label, volts ) {
			var all = rows();
			var empty = all.filter( function ( row ) {
				var p = parts( row );
				return ! p.label.value && ! p.amps.value;
			} )[ 0 ];
			var row = empty;
			if ( ! row ) {
				if ( all.length >= 20 ) {
					return;
				}
				row = all[ 0 ].cloneNode( true );
				counter++;
				$$( '[id]', row ).forEach( function ( el ) {
					var old = el.id;
					var fresh = old.replace( /-\d+$/, '-' + counter );
					el.id = fresh;
					var lab = $( 'label[for="' + old + '"]', row );
					if ( lab ) {
						lab.setAttribute( 'for', fresh );
					}
				} );
				rowsBox.appendChild( row );
			}
			var p = parts( row );
			p.label.value = label || '';
			p.volts.value = String( volts || 120 );
			p.amps.value = '';
			p.watts.textContent = '';
			p.remove.hidden = false;
			( label ? p.amps : p.label ).focus();
			update();
		}

		form.classList.add( 'is-enhanced' );
		presets.hidden = false;

		// Start with two rows; more arrive as they are needed.
		rows().forEach( function ( row, n ) {
			if ( n > 1 ) {
				row.parentNode.removeChild( row );
			} else {
				parts( row ).remove.hidden = false;
			}
		} );

		$$( '[data-pe-ws-add]', form ).forEach( function ( btn ) {
			btn.hidden = false;
			btn.addEventListener( 'click', function () {
				addRow( btn.getAttribute( 'data-label' ), parseInt( btn.getAttribute( 'data-volts' ), 10 ) );
			} );
		} );

		rowsBox.addEventListener( 'click', function ( event ) {
			var btn = event.target.closest( '[data-pe-ws-remove]' );
			if ( ! btn ) {
				return;
			}
			var row = btn.closest( '[data-pe-ws-row]' );
			if ( rows().length > 1 ) {
				row.parentNode.removeChild( row );
			} else {
				var p = parts( row );
				p.label.value = '';
				p.amps.value = '';
			}
			update();
			var first = rows()[ 0 ];
			if ( first ) {
				parts( first ).label.focus();
			}
		} );

		form.addEventListener( 'input', update );
		form.addEventListener( 'change', update );
		form.addEventListener( 'submit', function () {
			// Send only rows that have a number in them.
			rows().forEach( function ( row ) {
				var p = parts( row );
				var keep = parseFloat( p.amps.value ) > 0;
				p.label.disabled = p.volts.disabled = p.amps.disabled = ! keep;
			} );
		} );
		window.addEventListener( 'pageshow', function () {
			$$( 'input, select', rowsBox ).forEach( function ( el ) {
				el.disabled = false;
			} );
		} );
		update();
	}

	/* ---------------------------------------------------------------------
	 * Service-area check
	 * ------------------------------------------------------------------ */
	function initArea( box ) {
		var input = $( '[data-pe-area-input]', box );
		var status = $( '[data-pe-area-status]', box );
		var towns = $$( '[data-pe-town]', box );
		if ( ! input ) {
			return;
		}
		input.addEventListener( 'input', function () {
			var q = input.value.trim().toLowerCase();
			var hits = 0;
			towns.forEach( function ( town ) {
				var match = q && town.textContent.toLowerCase().indexOf( q ) !== -1;
				town.classList.toggle( 'is-match', !! match );
				town.classList.toggle( 'is-dim', !! q && ! match );
				if ( match ) {
					hits++;
				}
			} );
			if ( ! q ) {
				status.textContent = '';
			} else if ( hits ) {
				status.textContent = hits === 1 ? 'Yes, that is on our list.' : hits + ' matches on our list.';
			} else {
				status.textContent = 'Not on the list. Ask us; put the address in your estimate request.';
			}
		} );
	}

	function init() {
		initNav();
		$$( '[data-pe-guide]' ).forEach( initGuide );
		$$( '[data-pe-worksheet]' ).forEach( initWorksheet );
		$$( '[data-pe-area]' ).forEach( initArea );
		initReveal();
	}

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', init );
	} else {
		init();
	}
}() );
