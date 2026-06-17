/**
 * Content slider (Embla): horizontal row of any blocks, left/right arrows only.
 * Targets: .wp-block-group.is-style-content-slider
 */
( function () {
	'use strict';

	if ( typeof EmblaCarousel === 'undefined' ) {
		return;
	}

	const SLIDER_SELECTOR = '.wp-block-group.is-style-content-slider';
	const i18n = window.jofeiContentSlider?.i18n || {};

	document.querySelectorAll( SLIDER_SELECTOR ).forEach( ( slider ) => {
		try {
			initSlider( slider );
		} catch ( err ) {
			// eslint-disable-next-line no-console
			if ( typeof console !== 'undefined' && console.error ) {
				console.error( 'Content slider init failed:', err );
			}
		}
	} );

	function initSlider( slider ) {
		if ( slider.dataset.jofeiSlider === '1' ) {
			return;
		}

		const slides = Array.from( slider.children );
		if ( slides.length < 2 ) {
			return;
		}

		slider.dataset.jofeiSlider = '1';
		slider.classList.add( 'is-slider-ready' );

		const viewport = document.createElement( 'div' );
		viewport.className = 'jofei-content-slider__viewport';

		const container = document.createElement( 'div' );
		container.className = 'jofei-content-slider__container';

		slides.forEach( ( slide, index ) => {
			slide.classList.add( 'jofei-content-slider__slide' );
			slide.dataset.slideIndex = String( index );
			container.appendChild( slide );
		} );

		viewport.appendChild( container );

		const prevBtn = createArrow(
			'jofei-content-slider__arrow--prev',
			i18n.prev || 'Previous',
			'&#8592;'
		);
		const nextBtn = createArrow(
			'jofei-content-slider__arrow--next',
			i18n.next || 'Next',
			'&#8594;'
		);

		slider.prepend( prevBtn );
		slider.append( viewport, nextBtn );

		const embla = EmblaCarousel( viewport, {
			align: 'start',
			loop: false,
			containScroll: 'trimSnaps',
			dragFree: false,
		} );

		function updateArrows() {
			prevBtn.disabled = ! embla.canScrollPrev();
			nextBtn.disabled = ! embla.canScrollNext();
		}

		prevBtn.addEventListener( 'click', () => embla.scrollPrev() );
		nextBtn.addEventListener( 'click', () => embla.scrollNext() );

		embla.on( 'select', updateArrows );
		embla.on( 'reInit', updateArrows );

		updateArrows();

		// Re-init after images load
		waitForImages( slider.querySelectorAll( 'img' ), () => {
			embla.reInit();
			updateArrows();
		} );

		// Resize
		let resizeTimer;
		const scheduleReInit = () => {
			window.clearTimeout( resizeTimer );
			resizeTimer = window.setTimeout( () => {
				embla.reInit();
				updateArrows();
			}, 150 );
		};

		window.addEventListener( 'resize', scheduleReInit, { passive: true } );
		window.addEventListener( 'orientationchange', scheduleReInit, { passive: true } );

		if ( typeof ResizeObserver !== 'undefined' ) {
			const ro = new ResizeObserver( scheduleReInit );
			ro.observe( slider );
			ro.observe( viewport );
		}

		// Reduced motion
		if ( window.matchMedia ) {
			const mq = window.matchMedia( '(prefers-reduced-motion: reduce)' );
			const onChange = () => {
				slider.classList.toggle( 'jofei-content-slider--reduce-motion', mq.matches );
			};
			onChange();
			if ( typeof mq.addEventListener === 'function' ) {
				mq.addEventListener( 'change', onChange );
			} else if ( typeof mq.addListener === 'function' ) {
				mq.addListener( onChange );
			}
		}
	}

	function createArrow( className, label, iconHtml ) {
		const btn = document.createElement( 'button' );
		btn.type = 'button';
		btn.className = 'jofei-content-slider__arrow ' + className;
		btn.setAttribute( 'aria-label', label );
		btn.innerHTML = '<span aria-hidden="true">' + iconHtml + '</span>';
		return btn;
	}

	function waitForImages( images, callback ) {
		let pending = images.length;
		if ( ! pending ) {
			callback();
			return;
		}
		function done() {
			pending -= 1;
			if ( pending <= 0 ) {
				callback();
			}
		}
		images.forEach( ( img ) => {
			if ( img.complete ) {
				done();
			} else {
				img.addEventListener( 'load', done, { once: true } );
				img.addEventListener( 'error', done, { once: true } );
			}
		} );
	}
} )();
