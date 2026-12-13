/**
 * Hero widget demo — same animation as the Guidami website hero.
 *
 * Motion policy (WCAG 2.2.2 / 2.3.3), same as the website:
 * - An explicit Pause/Play choice wins.
 * - Otherwise the sequence does not run while the OS asks for reduced motion, or while something
 *   on the page pauses CSS animations (the Guidami widget's "Stop Animations"); a probe reports it.
 * - While it may not run, it holds one representative frame.
 */
( function () {
	'use strict';

	var root = document.querySelector( '.gd-mockup' );
	if ( ! root ) {
		return;
	}

	var ZOOM_FONT_PX = [ 28, 32, 38 ];
	var ZOOM_LABEL = [ '100%', '125%', '150%' ];
	var SATURATION_FILTER = [ 'none', 'saturate(1.9)', 'saturate(0.35)', 'grayscale(1)' ];

	var stage = root.querySelector( '.gd-stage' );
	var site = root.querySelector( '.gd-site' );
	var sample = root.querySelector( '.gd-sample' );
	var captions = root.querySelectorAll( '.gd-caption' );
	var cursor = root.querySelector( '.gd-cursor' );
	var ring = root.querySelector( '.gd-ring' );
	var probe = root.querySelector( '.gd-probe' );
	var scroller = root.querySelector( '.gd-scroll' );
	var zoomBtn = root.querySelector( '.gd-item[data-fid="zoom"]' );
	var satBtn = root.querySelector( '.gd-item[data-fid="saturation"]' );
	var descBtn = root.querySelector( '.gd-item[data-fid="show-descriptions"]' );
	var resetBtn = root.querySelector( '.gd-reset' );
	var toggle = root.querySelector( '.gd-playpause' );

	var zoomName = root.getAttribute( 'data-zoom-name' );
	var satNames = JSON.parse( root.getAttribute( 'data-sat-names' ) || '[]' );
	var sampleBefore = root.getAttribute( 'data-sample-before' );
	var sampleAfter = root.getAttribute( 'data-sample-after' );
	var labelPause = root.getAttribute( 'data-label-pause' );
	var labelPlay = root.getAttribute( 'data-label-play' );

	// Fit the website-sized stage (1012px wide) into the frame.
	var body = root.querySelector( '.gd-frame__body' );
	var scale = 1;
	function fit() {
		scale = body.clientWidth / 1012 || 1;
		stage.style.setProperty( '--gd-scale', scale );
	}
	fit();
	if ( window.ResizeObserver ) {
		new ResizeObserver( fit ).observe( body );
	} else {
		window.addEventListener( 'resize', fit );
	}

	var userPaused = null; // null until the visitor presses the button.
	var reportedPaused = null;
	var reducedMotion = window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' );

	// ── frame state ──────────────────────────────────────────────
	function setLabel( item, text ) {
		item.querySelector( '.gd-item__label' ).textContent = text;
	}
	function setZoom( level ) {
		sample.style.fontSize = ZOOM_FONT_PX[ level ] + 'px';
		sample.textContent = level === 0 ? sampleBefore : sampleAfter;
		setLabel( zoomBtn, zoomName + ': ' + ZOOM_LABEL[ level ] );
		zoomBtn.setAttribute( 'data-active', level > 0 ? 'true' : 'false' );
	}
	function setSaturation( level ) {
		site.style.filter = SATURATION_FILTER[ level ];
		setLabel( satBtn, satNames[ level ] || satNames[ 0 ] );
		satBtn.setAttribute( 'data-active', level > 0 ? 'true' : 'false' );
	}
	function setDescriptions( on ) {
		captions.forEach( function ( c ) {
			c.setAttribute( 'data-show', on ? 'true' : 'false' );
		} );
		descBtn.setAttribute( 'data-active', on ? 'true' : 'false' );
	}
	function setCursorVisible( on ) {
		cursor.setAttribute( 'data-show', on ? 'true' : 'false' );
	}
	function clearFrame() {
		setZoom( 0 );
		setSaturation( 0 );
		setDescriptions( false );
	}
	function showStaticFrame() {
		setCursorVisible( false );
		setZoom( 2 );
		setSaturation( 0 );
		setDescriptions( true );
	}

	// ── playback control ─────────────────────────────────────────
	function animationsPausedByPage() {
		try {
			return getComputedStyle( probe ).animationPlayState === 'paused';
		} catch ( e ) {
			return false;
		}
	}
	function motionAllowed() {
		if ( userPaused === true ) {
			return false;
		}
		if ( userPaused === false ) {
			return true;
		}
		if ( reducedMotion && reducedMotion.matches ) {
			return false;
		}
		return ! animationsPausedByPage();
	}
	function report( isPaused ) {
		if ( reportedPaused === isPaused ) {
			return;
		}
		reportedPaused = isPaused;
		toggle.setAttribute( 'data-paused', isPaused ? 'true' : 'false' );
		toggle.querySelector( 'span' ).textContent = isPaused ? labelPlay : labelPause;
	}
	toggle.addEventListener( 'click', function () {
		userPaused = ! ( reportedPaused === true );
		report( userPaused );
	} );

	function sleep( ms ) {
		return new Promise( function ( resolve ) {
			setTimeout( resolve, ms );
		} );
	}
	async function wait( ms ) {
		await sleep( ms );
		while ( ! motionAllowed() ) {
			report( true );
			await sleep( 250 );
		}
		report( false );
	}

	// ── cursor helpers ───────────────────────────────────────────
	function centerOf( el ) {
		// Rects are in screen pixels; the cursor lives in the unscaled stage.
		var sr = stage.getBoundingClientRect();
		var r = el.getBoundingClientRect();
		return {
			x: ( r.left - sr.left + r.width / 2 ) / scale,
			y: ( r.top - sr.top + r.height / 2 ) / scale,
		};
	}
	async function moveCursorTo( el ) {
		var p = centerOf( el );
		setCursorVisible( true );
		cursor.style.left = ( p.x - 13 ) + 'px';
		cursor.style.top = ( p.y - 13 ) + 'px';
		await wait( 650 );
	}
	async function clickPulse( el ) {
		var p = centerOf( el );
		ring.style.left = ( p.x - 13 ) + 'px';
		ring.style.top = ( p.y - 13 ) + 'px';
		ring.removeAttribute( 'data-play' );
		void ring.offsetWidth; // Restart the CSS animation.
		ring.setAttribute( 'data-play', 'true' );
		el.setAttribute( 'data-clicked', 'true' );
		await wait( 140 );
		el.removeAttribute( 'data-clicked' );
	}
	async function scrollWidgetTo( el ) {
		var target = Math.max( 0, el.offsetTop - 90 );
		var start = scroller.scrollTop;
		var dist = target - start;
		if ( Math.abs( dist ) < 4 ) {
			return;
		}
		for ( var i = 1; i <= 16; i++ ) {
			scroller.scrollTop = start + dist * ( i / 16 );
			await wait( 14 );
		}
	}
	async function doReset() {
		await moveCursorTo( resetBtn );
		await clickPulse( resetBtn );
		clearFrame();
		await wait( 900 );
	}

	// ── the sequence ─────────────────────────────────────────────
	async function runLoop() {
		if ( ! motionAllowed() ) {
			showStaticFrame();
			await wait( 0 );
			clearFrame();
			await sleep( 400 );
		}

		for ( ;; ) {
			await wait( 900 );

			await scrollWidgetTo( zoomBtn );
			await moveCursorTo( zoomBtn );
			await clickPulse( zoomBtn );
			setZoom( 1 );
			await wait( 900 );
			await clickPulse( zoomBtn );
			setZoom( 2 );
			await wait( 1100 );

			await doReset();

			await scrollWidgetTo( satBtn );
			await moveCursorTo( satBtn );
			for ( var lvl = 1; lvl <= 3; lvl++ ) {
				await clickPulse( satBtn );
				setSaturation( lvl );
				await wait( 1000 );
			}

			await doReset();

			await scrollWidgetTo( descBtn );
			await moveCursorTo( descBtn );
			await clickPulse( descBtn );
			setDescriptions( true );
			await wait( 2200 );

			await doReset();

			await scrollWidgetTo( scroller.firstElementChild );
			setCursorVisible( false );
			await wait( 1200 );
		}
	}

	clearFrame();
	runLoop();
}() );
