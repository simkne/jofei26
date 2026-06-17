/**
 * Artwork gallery carousel (Embla): focus slide, uniform height, side arrows, thumbnails.
 */
( function () {
	'use strict';

	if ( typeof EmblaCarousel === 'undefined' ) {
		return;
	}

	const GALLERY_SELECTOR =
		'.wp-block-gallery.is-style-artwork-carousel.has-nested-images';

	const config = window.jofeiCarousel || {};
	const i18n = config.i18n || {};

	document.querySelectorAll( GALLERY_SELECTOR ).forEach( initGallery );

	function initGallery( gallery ) {
		if ( gallery.dataset.jofeiCarousel === '1' ) {
			return;
		}

		const slides = [
			...gallery.querySelectorAll( ':scope > figure.wp-block-image' ),
		];

		if ( slides.length < 2 ) {
			return;
		}

		gallery.dataset.jofeiCarousel = '1';
		gallery.classList.add( 'jofei-artwork-carousel', 'is-carousel-ready' );

		const stage = document.createElement( 'div' );
		stage.className = 'jofei-artwork-carousel__stage';

		const prevBtn = createArrowButton(
			'jofei-artwork-carousel__btn--prev',
			i18n.prev || 'Previous slide',
			'&#8592;'
		);
		const nextBtn = createArrowButton(
			'jofei-artwork-carousel__btn--next',
			i18n.next || 'Next slide',
			'&#8594;'
		);

		const mainViewport = document.createElement( 'div' );
		mainViewport.className =
			'jofei-artwork-carousel__viewport jofei-artwork-carousel__viewport--main';

		const mainContainer = document.createElement( 'div' );
		mainContainer.className = 'jofei-artwork-carousel__container';

		slides.forEach( ( slide, index ) => {
			slide.classList.add( 'jofei-artwork-carousel__slide' );
			slide.dataset.slideIndex = String( index );
			wrapSlideMedia( slide );
			mainContainer.appendChild( slide );
		} );

		mainViewport.appendChild( mainContainer );
		stage.append( prevBtn, mainViewport, nextBtn );

		const thumbsRoot = document.createElement( 'div' );
		thumbsRoot.className = 'jofei-artwork-carousel__thumbs';

		const thumbsViewport = document.createElement( 'div' );
		thumbsViewport.className =
			'jofei-artwork-carousel__viewport jofei-artwork-carousel__viewport--thumbs';

		const thumbsContainer = document.createElement( 'div' );
		thumbsContainer.className =
			'jofei-artwork-carousel__container jofei-artwork-carousel__container--thumbs';

		slides.forEach( ( slide, index ) => {
			thumbsContainer.appendChild( createThumbButton( slide, index ) );
		} );

		thumbsViewport.appendChild( thumbsContainer );
		thumbsRoot.appendChild( thumbsViewport );

		gallery.append( stage, thumbsRoot );

		const loop = slides.length > 2;
		const emblaMain = EmblaCarousel( mainViewport, {
			align: 'center',
			loop,
			containScroll: 'trimSnaps',
			dragFree: false,
		} );

		const emblaThumbs = EmblaCarousel( thumbsViewport, {
			align: 'start',
			containScroll: 'keepSnaps',
			dragFree: true,
		} );

		const thumbButtons = thumbsContainer.querySelectorAll(
			'.jofei-artwork-carousel__thumb'
		);

		function setActiveSlide( index ) {
			slides.forEach( ( slide, i ) => {
				slide.classList.toggle( 'is-active', i === index );
			} );
			thumbButtons.forEach( ( thumb, i ) => {
				const isActive = i === index;
				thumb.classList.toggle( 'is-active', isActive );
				thumb.setAttribute( 'aria-current', isActive ? 'true' : 'false' );
			} );
		}

		function syncThumbs() {
			emblaThumbs.scrollTo( emblaMain.selectedScrollSnap() );
			setActiveSlide( emblaMain.selectedScrollSnap() );
		}

		function updateArrows() {
			if ( loop ) {
				prevBtn.disabled = false;
				nextBtn.disabled = false;
				return;
			}
			prevBtn.disabled = ! emblaMain.canScrollPrev();
			nextBtn.disabled = ! emblaMain.canScrollNext();
		}

		prevBtn.addEventListener( 'click', () => emblaMain.scrollPrev() );
		nextBtn.addEventListener( 'click', () => emblaMain.scrollNext() );

		thumbButtons.forEach( ( thumb, index ) => {
			thumb.addEventListener( 'click', () => emblaMain.scrollTo( index ) );
		} );

		emblaMain.on( 'select', () => {
			if ( emblaThumbs.selectedScrollSnap() !== emblaMain.selectedScrollSnap() ) {
				emblaThumbs.scrollTo( emblaMain.selectedScrollSnap() );
			}
			setActiveSlide( emblaMain.selectedScrollSnap() );
			updateArrows();
		} );

		emblaThumbs.on( 'select', () => {
			if ( emblaMain.selectedScrollSnap() !== emblaThumbs.selectedScrollSnap() ) {
				emblaMain.scrollTo( emblaThumbs.selectedScrollSnap() );
			}
		} );

		emblaMain.on( 'reInit', () => {
			syncThumbs();
			updateArrows();
		} );

		syncThumbs();
		updateArrows();

		function reInitCarousels() {
			emblaMain.reInit();
			emblaThumbs.reInit();
			syncThumbs();
		}

		waitForImages( gallery.querySelectorAll( 'img' ), reInitCarousels );

		let resizeTimer;
		const scheduleReInit = () => {
			window.clearTimeout( resizeTimer );
			resizeTimer = window.setTimeout( reInitCarousels, 150 );
		};

		window.addEventListener( 'resize', scheduleReInit, { passive: true } );
		window.addEventListener( 'orientationchange', scheduleReInit, {
			passive: true,
		} );

		if ( typeof ResizeObserver !== 'undefined' ) {
			const resizeObserver = new ResizeObserver( scheduleReInit );
			resizeObserver.observe( gallery );
			resizeObserver.observe( mainViewport );
		}

		if ( window.matchMedia ) {
			const motionQuery = window.matchMedia(
				'(prefers-reduced-motion: reduce)'
			);
			const onMotionChange = () => {
				gallery.classList.toggle(
					'jofei-artwork-carousel--reduce-motion',
					motionQuery.matches
				);
			};
			onMotionChange();
			if ( typeof motionQuery.addEventListener === 'function' ) {
				motionQuery.addEventListener( 'change', onMotionChange );
			} else if ( typeof motionQuery.addListener === 'function' ) {
				motionQuery.addListener( onMotionChange );
			}
		}
	}

	function wrapSlideMedia( slide ) {
		if ( slide.querySelector( '.jofei-artwork-carousel__media' ) ) {
			return;
		}
		const media = document.createElement( 'div' );
		media.className = 'jofei-artwork-carousel__media';
		while ( slide.firstChild ) {
			media.appendChild( slide.firstChild );
		}
		slide.appendChild( media );
	}

	function createThumbButton( slide, index ) {
		const img = slide.querySelector( 'img' );
		const button = document.createElement( 'button' );
		button.type = 'button';
		button.className = 'jofei-artwork-carousel__thumb';
		button.setAttribute(
			'aria-label',
			formatSlideLabel( index )
		);
		button.setAttribute( 'aria-current', 'false' );

		if ( img ) {
			const thumbImg = document.createElement( 'img' );
			thumbImg.src = img.currentSrc || img.src;
			thumbImg.alt = '';
			thumbImg.loading = 'lazy';
			thumbImg.decoding = 'async';
			thumbImg.width = img.width || undefined;
			thumbImg.height = img.height || undefined;
			button.appendChild( thumbImg );
		}

		return button;
	}

	function createArrowButton( className, label, iconHtml ) {
		const button = document.createElement( 'button' );
		button.type = 'button';
		button.className = 'jofei-artwork-carousel__btn ' + className;
		button.setAttribute( 'aria-label', label );
		button.innerHTML = '<span aria-hidden="true">' + iconHtml + '</span>';
		return button;
	}

	function formatSlideLabel( index ) {
		const template = i18n.slide || 'Go to slide %1$d';
		return template.replace( '%1$d', String( index + 1 ) );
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
