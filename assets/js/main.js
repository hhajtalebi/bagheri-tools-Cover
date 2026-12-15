/**
 * Bagheri Tools — front-end scripts (vanilla JS, no dependencies).
 *
 * Modules:
 *  1. Helpers (toast, debounce, storage)
 *  2. Hero slider
 *  3. Sticky header
 *  4. Mega menu
 *  5. Mobile navigation
 *  6. Live search
 *  7. Cart dropdown
 *  8. Wishlist toggle
 *  9. Quantity steppers
 * 10. Shop filters drawer + auto submit
 * 11. Grid / list switch
 * 12. Catalog ordering (keeps filters)
 * 13. Countdown
 * 14. Misc (focus search, external links)
 */
( function () {
	'use strict';

	/* ---------------------------------------------------------------------
	 * 1. Helpers
	 * ------------------------------------------------------------------ */
	const data = window.btData || { i18n: {} };

	const toastEl = document.getElementById( 'bt-toast' );
	let toastTimer = null;

	function toast( message ) {
		if ( ! toastEl || ! message ) {
			return;
		}
		toastEl.textContent = message;
		toastEl.classList.add( 'is-visible' );
		window.clearTimeout( toastTimer );
		toastTimer = window.setTimeout( function () {
			toastEl.classList.remove( 'is-visible' );
		}, 2800 );
	}

	function debounce( fn, wait ) {
		let timer = null;
		return function () {
			const args = arguments;
			const context = this;
			window.clearTimeout( timer );
			timer = window.setTimeout( function () {
				fn.apply( context, args );
			}, wait );
		};
	}

	function toPersian( value ) {
		return String( value ).replace( /\d/g, function ( d ) {
			return '۰۱۲۳۴۵۶۷۸۹'[ d ];
		} );
	}

	const storage = {
		get( key, fallback ) {
			try {
				const value = window.localStorage.getItem( key );
				return value === null ? fallback : value;
			} catch ( e ) {
				return fallback;
			}
		},
		set( key, value ) {
			try {
				window.localStorage.setItem( key, value );
			} catch ( e ) {
				/* ignore */
			}
		}
	};

	const prefersReduced = window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;

	/* ---------------------------------------------------------------------
	 * 2. Hero slider
	 * ------------------------------------------------------------------ */
	function initSlider( root ) {
		const track = root.querySelector( '[data-bt-slider-track]' );
		const slides = Array.from( root.querySelectorAll( '[data-bt-slide]' ) );
		const dots = Array.from( root.querySelectorAll( '[data-bt-slider-dot]' ) );
		const prev = root.querySelector( '[data-bt-slider-prev]' );
		const next = root.querySelector( '[data-bt-slider-next]' );

		if ( ! track || slides.length < 1 ) {
			return;
		}

		let index = 0;
		let autoplayTimer = null;
		const delay = parseInt( root.getAttribute( 'data-autoplay' ), 10 ) || 0;
		const rtl = document.documentElement.getAttribute( 'dir' ) === 'rtl';

		function go( target ) {
			index = ( target + slides.length ) % slides.length;
			const offset = rtl ? index * 100 : index * -100;
			track.style.transform = 'translateX(' + offset + '%)';

			slides.forEach( function ( slide, i ) {
				slide.classList.toggle( 'is-active', i === index );
				slide.setAttribute( 'aria-hidden', i === index ? 'false' : 'true' );
			} );

			dots.forEach( function ( dot, i ) {
				dot.classList.toggle( 'is-active', i === index );
				dot.setAttribute( 'aria-selected', i === index ? 'true' : 'false' );
			} );
		}

		function startAutoplay() {
			if ( ! delay || prefersReduced || slides.length < 2 ) {
				return;
			}
			stopAutoplay();
			autoplayTimer = window.setInterval( function () {
				go( index + 1 );
			}, delay );
		}

		function stopAutoplay() {
			if ( autoplayTimer ) {
				window.clearInterval( autoplayTimer );
				autoplayTimer = null;
			}
		}

		if ( prev ) {
			prev.addEventListener( 'click', function () {
				go( index - 1 );
				startAutoplay();
			} );
		}

		if ( next ) {
			next.addEventListener( 'click', function () {
				go( index + 1 );
				startAutoplay();
			} );
		}

		dots.forEach( function ( dot ) {
			dot.addEventListener( 'click', function () {
				go( parseInt( dot.getAttribute( 'data-bt-slider-dot' ), 10 ) || 0 );
				startAutoplay();
			} );
		} );

		root.addEventListener( 'mouseenter', stopAutoplay );
		root.addEventListener( 'mouseleave', startAutoplay );
		root.addEventListener( 'focusin', stopAutoplay );
		root.addEventListener( 'focusout', startAutoplay );

		root.addEventListener( 'keydown', function ( event ) {
			if ( event.key === 'ArrowLeft' ) {
				go( rtl ? index + 1 : index - 1 );
			} else if ( event.key === 'ArrowRight' ) {
				go( rtl ? index - 1 : index + 1 );
			}
		} );

		/* Touch swipe. */
		let startX = 0;
		let isTouching = false;

		root.addEventListener(
			'touchstart',
			function ( event ) {
				isTouching = true;
				startX = event.touches[ 0 ].clientX;
				stopAutoplay();
			},
			{ passive: true }
		);

		root.addEventListener(
			'touchend',
			function ( event ) {
				if ( ! isTouching ) {
					return;
				}
				isTouching = false;
				const endX = event.changedTouches[ 0 ].clientX;
				const diff = endX - startX;

				if ( Math.abs( diff ) > 45 ) {
					const forward = rtl ? diff > 0 : diff < 0;
					go( forward ? index + 1 : index - 1 );
				}
				startAutoplay();
			},
			{ passive: true }
		);

		/* Pause when the tab is hidden. */
		document.addEventListener( 'visibilitychange', function () {
			if ( document.hidden ) {
				stopAutoplay();
			} else {
				startAutoplay();
			}
		} );

		go( 0 );
		startAutoplay();
	}

	/* ---------------------------------------------------------------------
	 * 3. Sticky header
	 * ------------------------------------------------------------------ */
	function initStickyHeader() {
		const header = document.getElementById( 'bt-header' );

		if ( ! header || header.getAttribute( 'data-bt-sticky' ) !== '1' ) {
			return;
		}

		let lastState = false;

		function onScroll() {
			const state = window.scrollY > 140;

			if ( state !== lastState ) {
				header.classList.toggle( 'is-sticky', state );
				lastState = state;
			}
		}

		onScroll();
		window.addEventListener( 'scroll', onScroll, { passive: true } );
	}

	/* ---------------------------------------------------------------------
	 * 4. Mega menu
	 * ------------------------------------------------------------------ */
	function initMegaMenu() {
		const toggle = document.querySelector( '[data-bt-mega-toggle]' );
		const mega = document.getElementById( 'bt-mega' );

		if ( ! toggle || ! mega ) {
			return;
		}

		function close() {
			mega.setAttribute( 'hidden', '' );
			toggle.setAttribute( 'aria-expanded', 'false' );
		}

		function open() {
			mega.removeAttribute( 'hidden' );
			toggle.setAttribute( 'aria-expanded', 'true' );
		}

		toggle.addEventListener( 'click', function ( event ) {
			event.preventDefault();
			if ( toggle.getAttribute( 'aria-expanded' ) === 'true' ) {
				close();
			} else {
				open();
			}
		} );

		document.addEventListener( 'click', function ( event ) {
			if ( mega.hasAttribute( 'hidden' ) ) {
				return;
			}
			if ( ! mega.contains( event.target ) && ! toggle.contains( event.target ) ) {
				close();
			}
		} );

		document.addEventListener( 'keydown', function ( event ) {
			if ( event.key === 'Escape' ) {
				close();
			}
		} );

		/* Mobile nav: tapping a category row opens the sub list. */
		document.querySelectorAll( '.bt-mobile-nav__toggle' ).forEach( function ( btn ) {
			btn.addEventListener( 'click', function () {
				const sub = btn.closest( '.bt-mobile-nav__item' ).querySelector( '.bt-mobile-nav__sub' );
				if ( ! sub ) {
					return;
				}
				const expanded = btn.getAttribute( 'aria-expanded' ) === 'true';
				btn.setAttribute( 'aria-expanded', expanded ? 'false' : 'true' );
				sub.hidden = expanded;
			} );
		} );
	}

	/* ---------------------------------------------------------------------
	 * 5. Mobile navigation
	 * ------------------------------------------------------------------ */
	function initMobileNav() {
		const nav = document.getElementById( 'bt-mobile-nav' );

		if ( ! nav ) {
			return;
		}

		const openers = document.querySelectorAll( '[data-bt-menu-open]' );
		const closers = nav.querySelectorAll( '[data-bt-menu-close]' );
		let lastFocused = null;

		function open() {
			lastFocused = document.activeElement;
			nav.classList.add( 'is-open' );
			nav.setAttribute( 'aria-hidden', 'false' );
			document.body.classList.add( 'bt-modal-open' );
			openers.forEach( function ( b ) {
				b.setAttribute( 'aria-expanded', 'true' );
			} );
			const closeBtn = nav.querySelector( '[data-bt-menu-close]' );
			if ( closeBtn ) {
				closeBtn.focus();
			}
		}

		function close() {
			nav.classList.remove( 'is-open' );
			nav.setAttribute( 'aria-hidden', 'true' );
			document.body.classList.remove( 'bt-modal-open' );
			openers.forEach( function ( b ) {
				b.setAttribute( 'aria-expanded', 'false' );
			} );
			if ( lastFocused ) {
				lastFocused.focus();
			}
		}

		openers.forEach( function ( btn ) {
			btn.addEventListener( 'click', function ( event ) {
				event.preventDefault();
				open();
			} );
		} );

		closers.forEach( function ( btn ) {
			btn.addEventListener( 'click', close );
		} );

		document.addEventListener( 'keydown', function ( event ) {
			if ( event.key === 'Escape' && nav.classList.contains( 'is-open' ) ) {
				close();
			}
		} );
	}

	/* ---------------------------------------------------------------------
	 * 6. Live search
	 * ------------------------------------------------------------------ */
	function initLiveSearch() {
		const form = document.querySelector( '[data-bt-search-form]' );

		if ( ! form ) {
			return;
		}

		const input = form.querySelector( '[data-bt-live-search]' );
		const results = form.querySelector( '[data-bt-search-results]' );

		if ( ! input || ! results ) {
			return;
		}

		let controller = null;

		function safeHttpUrl( value ) {
			try {
				const url = new URL( String( value || '' ), window.location.href );
				return ( url.protocol === 'http:' || url.protocol === 'https:' ) ? url.href : '';
			} catch ( error ) {
				return '';
			}
		}

		function render( payload ) {
			const items = ( payload && Array.isArray( payload.items ) ) ? payload.items : [];
			const fragment = document.createDocumentFragment();

			if ( ! items.length ) {
				const state = document.createElement( 'div' );
				state.className = 'bt-live-state';
				state.textContent = ( payload && payload.label ) || data.i18n.noResults || '';
				fragment.appendChild( state );
				results.textContent = '';
				results.appendChild( fragment );
				results.removeAttribute( 'hidden' );
				return;
			}

			items.forEach( function ( item ) {
				const href = safeHttpUrl( item.url );
				if ( ! href ) {
					return;
				}

				const link = document.createElement( 'a' );
				link.className = 'bt-live-item';
				link.href = href;

				const imageUrl = safeHttpUrl( item.thumb );
				if ( imageUrl ) {
					const image = document.createElement( 'img' );
					image.src = imageUrl;
					image.alt = '';
					image.loading = 'lazy';
					image.width = 48;
					image.height = 48;
					link.appendChild( image );
				}

				const body = document.createElement( 'span' );
				body.className = 'bt-live-item__body';

				const title = document.createElement( 'span' );
				title.className = 'bt-live-item__title';
				title.textContent = String( item.title || '' );
				body.appendChild( title );

				if ( item.price_html ) {
					const price = document.createElement( 'span' );
					price.className = 'bt-live-item__price';
					const parsedPrice = new DOMParser().parseFromString( String( item.price_html ), 'text/html' );
					price.textContent = parsedPrice.body.textContent || '';
					body.appendChild( price );
				}

				link.appendChild( body );
				fragment.appendChild( link );
			} );

			const allUrl = safeHttpUrl( payload && payload.all );
			if ( allUrl ) {
				const footer = document.createElement( 'div' );
				footer.className = 'bt-live-footer';
				const allLink = document.createElement( 'a' );
				allLink.href = allUrl;
				allLink.textContent = ( payload && payload.allLabel ) || '';
				footer.appendChild( allLink );
				fragment.appendChild( footer );
			}

			results.textContent = '';
			results.appendChild( fragment );
			results.removeAttribute( 'hidden' );
		}

		const search = debounce( function ( term ) {
			if ( ! data.ajaxUrl ) {
				return;
			}

			if ( controller ) {
				controller.abort();
			}
			controller = new AbortController();

			const body = new URLSearchParams();
			body.append( 'action', 'bt_live_search' );
			body.append( 'nonce', data.nonce );
			body.append( 'term', term );

			results.textContent = '';
			const loading = document.createElement( 'div' );
			loading.className = 'bt-live-state';
			loading.textContent = data.i18n.searching || '';
			results.appendChild( loading );
			results.removeAttribute( 'hidden' );

			fetch( data.ajaxUrl, {
				method: 'POST',
				credentials: 'same-origin',
				headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
				body: body.toString(),
				signal: controller.signal
			} )
				.then( function ( response ) {
					return response.json();
				} )
				.then( function ( json ) {
					if ( json && json.success ) {
						render( json.data );
					}
				} )
				.catch( function ( error ) {
					if ( error.name !== 'AbortError' ) {
						results.setAttribute( 'hidden', '' );
					}
				} );
		}, 320 );

		input.addEventListener( 'input', function () {
			const term = input.value.trim();

			if ( term.length < 2 ) {
				results.setAttribute( 'hidden', '' );
				results.innerHTML = '';
				return;
			}
			search( term );
		} );

		input.addEventListener( 'keydown', function ( event ) {
			if ( event.key === 'Escape' ) {
				results.setAttribute( 'hidden', '' );
				input.blur();
			}
		} );

		document.addEventListener( 'click', function ( event ) {
			if ( ! form.contains( event.target ) ) {
				results.setAttribute( 'hidden', '' );
			}
		} );
	}

	/* ---------------------------------------------------------------------
	 * 7. Cart dropdown (click support for touch devices)
	 * ------------------------------------------------------------------ */
	function initCartDropdown() {
		document.querySelectorAll( '.bt-cart-wrap' ).forEach( function ( wrap ) {
			const link = wrap.querySelector( '.bt-header__action-link' );

			if ( ! link ) {
				return;
			}

			link.addEventListener( 'click', function ( event ) {
				if ( window.matchMedia( '(hover: none)' ).matches ) {
					event.preventDefault();
					wrap.classList.toggle( 'is-open' );
				}
			} );
		} );
	}

	/* ---------------------------------------------------------------------
	 * 8. Wishlist toggle
	 * ------------------------------------------------------------------ */
	function initWishlist() {
		document.addEventListener( 'click', function ( event ) {
			const btn = event.target.closest( '[data-bt-wishlist]' );

			if ( ! btn ) {
				return;
			}

			event.preventDefault();

			const productId = btn.getAttribute( 'data-bt-wishlist' );
			const body = new URLSearchParams();
			body.append( 'action', 'bt_toggle_wishlist' );
			body.append( 'nonce', data.nonce );
			body.append( 'product_id', productId );

			btn.classList.add( 'is-loading' );

			fetch( data.ajaxUrl, {
				method: 'POST',
				credentials: 'same-origin',
				headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
				body: body.toString()
			} )
				.then( function ( response ) {
					return response.json();
				} )
				.then( function ( json ) {
					btn.classList.remove( 'is-loading' );

					if ( ! json || ! json.success ) {
						toast( data.i18n.error );
						return;
					}

					const added = json.data.added;
					btn.classList.toggle( 'is-active', added );
					btn.setAttribute( 'aria-pressed', added ? 'true' : 'false' );
					btn.innerHTML =
						json.data.html + '<span class="bt-wishlist-btn__text">' + json.data.label + '</span>';

					document.querySelectorAll( '.bt-wishlist-count' ).forEach( function ( el ) {
						el.textContent = toPersian( json.data.count );
					} );

					toast( json.data.message );
				} )
				.catch( function () {
					btn.classList.remove( 'is-loading' );
					toast( data.i18n.error );
				} );
		} );
	}

	/* ---------------------------------------------------------------------
	 * 9. Quantity steppers
	 * ------------------------------------------------------------------ */
	function initQuantity() {
		document.querySelectorAll( '.quantity input.qty' ).forEach( function ( input ) {
			if ( input.dataset.btQty === '1' ) {
				return;
			}
			input.dataset.btQty = '1';

			const wrap = document.createElement( 'span' );
			wrap.className = 'bt-qty';
			input.parentNode.insertBefore( wrap, input );
			wrap.appendChild( input );

			const minus = document.createElement( 'button' );
			minus.type = 'button';
			minus.className = 'bt-qty__btn';
			minus.innerHTML = '−';
			minus.setAttribute( 'aria-label', 'کاهش تعداد' );

			const plus = document.createElement( 'button' );
			plus.type = 'button';
			plus.className = 'bt-qty__btn';
			plus.innerHTML = '+';
			plus.setAttribute( 'aria-label', 'افزایش تعداد' );

			wrap.insertBefore( minus, input );
			wrap.appendChild( plus );

			function step( dir ) {
				const stepValue = parseFloat( input.getAttribute( 'step' ) ) || 1;
				const min = parseFloat( input.getAttribute( 'min' ) );
				const max = parseFloat( input.getAttribute( 'max' ) );
				let value = parseFloat( input.value ) || 0;

				value += dir * stepValue;

				if ( ! isNaN( min ) && value < min ) {
					value = min;
				}
				if ( ! isNaN( max ) && max > 0 && value > max ) {
					value = max;
				}

				input.value = value;
				input.dispatchEvent( new Event( 'change', { bubbles: true } ) );
			}

			minus.addEventListener( 'click', function () {
				step( -1 );
			} );
			plus.addEventListener( 'click', function () {
				step( 1 );
			} );
		} );
	}

	/* ---------------------------------------------------------------------
	 * 10. Shop filters drawer + auto submit
	 * ------------------------------------------------------------------ */
	function initShopFilters() {
		const panel = document.querySelector( '[data-bt-filters]' );
		const openBtn = document.querySelector( '[data-bt-filters-open]' );
		const closeBtn = document.querySelector( '[data-bt-filters-close]' );
		const form = document.querySelector( '[data-bt-filter-form]' );

		if ( panel && openBtn ) {
			openBtn.addEventListener( 'click', function () {
				panel.classList.add( 'is-open' );
				document.body.classList.add( 'bt-modal-open' );
			} );
		}

		function closePanel() {
			if ( panel ) {
				panel.classList.remove( 'is-open' );
				document.body.classList.remove( 'bt-modal-open' );
			}
		}

		if ( closeBtn ) {
			closeBtn.addEventListener( 'click', closePanel );
		}

		document.addEventListener( 'keydown', function ( event ) {
			if ( event.key === 'Escape' ) {
				closePanel();
			}
		} );

		document.addEventListener( 'click', function ( event ) {
			if (
				panel &&
				panel.classList.contains( 'is-open' ) &&
				! panel.contains( event.target ) &&
				openBtn &&
				! openBtn.contains( event.target )
			) {
				closePanel();
			}
		} );

		if ( form ) {
			form.querySelectorAll( '[data-bt-auto-submit]' ).forEach( function ( input ) {
				input.addEventListener( 'change', function () {
					form.submit();
				} );
			} );
		}
	}

	/* ---------------------------------------------------------------------
	 * 11. Grid / list switch
	 * ------------------------------------------------------------------ */
	function initViewSwitch() {
		const buttons = document.querySelectorAll( '[data-bt-view]' );
		const list = document.querySelector( 'ul.products' );

		if ( ! buttons.length || ! list ) {
			return;
		}

		function apply( mode ) {
			list.classList.toggle( 'bt-view-list', mode === 'list' );
			buttons.forEach( function ( btn ) {
				const active = btn.getAttribute( 'data-bt-view' ) === mode;
				btn.classList.toggle( 'is-active', active );
				btn.setAttribute( 'aria-pressed', active ? 'true' : 'false' );
			} );
		}

		const saved = storage.get( 'btView', 'grid' );
		apply( saved );

		buttons.forEach( function ( btn ) {
			btn.addEventListener( 'click', function () {
				const mode = btn.getAttribute( 'data-bt-view' );
				storage.set( 'btView', mode );
				apply( mode );
			} );
		} );
	}

	/* ---------------------------------------------------------------------
	 * 12. Catalog ordering keeps active filters
	 * ------------------------------------------------------------------ */
	function initOrdering() {
		const selects = document.querySelectorAll( '[data-bt-ordering], .woocommerce-ordering select' );

		selects.forEach( function ( select ) {
			select.addEventListener( 'change', function () {
				const url = new URL( window.location.href );
				url.searchParams.set( 'orderby', select.value );
				url.searchParams.delete( 'paged' );
				url.searchParams.delete( 'product-page' );
				window.location.href = url.toString();
			} );
		} );
	}

	/* ---------------------------------------------------------------------
	 * 12b. Horizontal product rails (home page carousels)
	 * ------------------------------------------------------------------ */
	function initRails() {
		document.querySelectorAll( '[data-bt-rail]' ).forEach( function ( rail ) {
			/* The scroll container is the [data-bt-rail] element itself; the
			   <ul> inside is the flex track and never scrolls on its own. */
			const track = rail.querySelector( '.bt-rail__track' ) || rail.querySelector( 'ul' );

			if ( ! track ) {
				return;
			}

			const scope = rail.closest( '.bt-section' ) || rail.parentElement;
			const prev = scope.querySelector( '[data-bt-rail-prev]' );
			const next = scope.querySelector( '[data-bt-rail-next]' );
			const isRTL = 'rtl' === ( getComputedStyle( rail ).direction || 'rtl' );
			const maxScroll = function () {
				return Math.max( 0, rail.scrollWidth - rail.clientWidth );
			};

			/* Browsers report RTL scrollLeft as a negative number (0 at the
			   start), so work with its absolute value everywhere. */
			function position() {
				return Math.min( maxScroll(), Math.abs( rail.scrollLeft ) );
			}

			function step() {
				const first = track.firstElementChild;
				const gap = parseFloat( getComputedStyle( track ).columnGap ) || 14;

				return first ? first.getBoundingClientRect().width + gap : Math.round( rail.clientWidth * 0.8 );
			}

			function scrollTo( pos ) {
				rail.scrollTo( { left: isRTL ? -pos : pos, behavior: 'smooth' } );
			}

			function sync() {
				const max = maxScroll();
				const pos = position();
				const idle = max < 4;

				rail.classList.toggle( 'is-static', idle );

				if ( prev ) {
					prev.disabled = idle || pos <= 2;
				}

				if ( next ) {
					next.disabled = idle || pos >= max - 2;
				}
			}

			if ( prev ) {
				prev.addEventListener( 'click', function () {
					scrollTo( Math.max( 0, position() - step() ) );
				} );
			}

			if ( next ) {
				next.addEventListener( 'click', function () {
					scrollTo( Math.min( maxScroll(), position() + step() ) );
				} );
			}

			rail.addEventListener( 'scroll', function () {
				window.clearTimeout( rail.__btSyncTimer );
				rail.__btSyncTimer = window.setTimeout( sync, 80 );
			}, { passive: true } );

			/* ---- Drag with mouse / pen -------------------------------------
			   Touch already pans natively (momentum included); this makes the
			   carousels draggable with a mouse too, like a native app. */
			let dragStart = 0;
			let dragScroll = 0;
			let dragged = false;
			let pointerHeld = false;
			let dragPointerId = null;

			/* Important: the pointer is captured only *after* the drag really
			   starts. Capturing it on pointerdown moved the click target from
			   the product link to the rail, so clicking a product (or a
			   category circle) no longer opened anything — the whole carousel
			   counted as a drag surface. */
			rail.addEventListener( 'pointerdown', function ( event ) {
				if ( 'mouse' !== event.pointerType && 'pen' !== event.pointerType ) {
					return;
				}

				if ( 'number' === typeof event.button && 0 !== event.button ) {
					return;
				}

				dragged = false;
				pointerHeld = true;
				dragPointerId = event.pointerId;
				dragStart = event.clientX;
				dragScroll = rail.scrollLeft;
			} );

			rail.addEventListener( 'pointermove', function ( event ) {
				if ( ! pointerHeld ) {
					return;
				}

				const delta = event.clientX - dragStart;

				if ( ! dragged ) {
					if ( Math.abs( delta ) < 6 ) {
						return;
					}

					dragged = true;
					rail.classList.add( 'is-dragging' );

					if ( rail.setPointerCapture && null !== dragPointerId ) {
						try {
							rail.setPointerCapture( dragPointerId );
						} catch ( e ) {
							/* pointer capture is a nice-to-have */
						}
					}
				}

				/* RTL content scrolls to negative values, so the delta is
				   applied with the opposite sign there. */
				rail.scrollLeft = dragScroll + ( isRTL ? delta : -delta );
			} );

			function endDrag() {
				if ( ! pointerHeld ) {
					return;
				}

				pointerHeld = false;

				if ( rail.classList.contains( 'is-dragging' ) ) {
					rail.classList.remove( 'is-dragging' );
				}

				if ( rail.releasePointerCapture && null !== dragPointerId ) {
					try {
						rail.releasePointerCapture( dragPointerId );
					} catch ( e ) {
						/* already released */
					}
				}

				dragPointerId = null;
				sync();

				/* A drag must never open the product behind it. */
				if ( dragged ) {
					rail.__btSuppressClick = true;
					window.setTimeout( function () {
						rail.__btSuppressClick = false;
					}, 150 );
				}
			}

			/* ---- Swipe with a finger ---------------------------------------
			   Touch is left to the browser: an overflow container already pans
			   with real momentum and follow-the-finger tracking. Hijacking the
			   gesture (preventDefault + manual scrollLeft, which is what we did
			   in 1.5.0) is exactly what made swiping feel slow and sticky on a
			   real phone — the manual writes fight the native momentum and the
			   scroll-snap, so the rail only moves in visible steps.

			   The handler below therefore never calls preventDefault: it only
			   watches. If the container does not follow the finger (a few
			   in-app browsers — Instagram, Telegram — block horizontal pans),
			   it takes over for that single gesture and pans by itself. */
			let tStartX = 0;
			let tStartY = 0;
			let tScrollStart = 0;
			let tAxis = '';
			let tManual = false;
			let tMoveStart = 0;
			let tLastT = 0;
			let tVelocity = 0;
			let tInertia = 0;

			function stopTouchInertia() {
				window.clearInterval( tInertia );
			}

			rail.addEventListener( 'touchstart', function ( event ) {
				if ( 1 !== event.touches.length ) {
					return;
				}

				stopTouchInertia();

				tStartX = event.touches[ 0 ].clientX;
				tStartY = event.touches[ 0 ].clientY;
				tScrollStart = rail.scrollLeft;
				tAxis = '';
				tManual = false;
				tMoveStart = 0;
				tLastT = Date.now();
				tVelocity = 0;
			}, { passive: true } );

			rail.addEventListener( 'touchmove', function ( event ) {
				if ( 1 !== event.touches.length ) {
					return;
				}

				const x = event.touches[ 0 ].clientX;
				const y = event.touches[ 0 ].clientY;
				const dx = x - tStartX;
				const dy = y - tStartY;

				if ( ! tAxis ) {
					if ( Math.abs( dx ) < 10 && Math.abs( dy ) < 10 ) {
						return;
					}

					tAxis = Math.abs( dx ) > Math.abs( dy ) ? 'x' : 'y';

					if ( 'x' === tAxis ) {
						tMoveStart = Date.now();
					}
				}

				if ( 'x' !== tAxis ) {
					return;
				}

				/* Native panning is doing the job — stay out of the way.
				   Only checked before we take over: once we are writing
				   scrollLeft ourselves the container obviously moves, and
				   comparing then would make us bail after the first frame. */
				if ( ! tManual && Math.abs( rail.scrollLeft - tScrollStart ) > 2 ) {
					tAxis = 'native';
					return;
				}

				/* Give the browser ~80ms to prove it moves the container
				   before taking the gesture over. */
				if ( ! tManual ) {
					if ( Date.now() - tMoveStart < 80 ) {
						return;
					}

					tManual = true;
					tScrollStart = rail.scrollLeft;
					rail.classList.add( 'is-dragging', 'is-touch-panning' );
				}

				const now = Date.now();
				const previous = rail.scrollLeft;

				/* RTL content scrolls to negative values. */
				rail.scrollLeft = tScrollStart + ( isRTL ? dx : -dx );

				tVelocity = ( rail.scrollLeft - previous ) / Math.max( 1, now - tLastT );
				tLastT = now;
			}, { passive: true } );

			rail.addEventListener( 'touchend', function () {
				if ( 'x' !== tAxis || ! tManual ) {
					tAxis = '';
					return;
				}

				rail.classList.remove( 'is-dragging' );
				tAxis = '';

				/* A swipe must never open the card behind it. */
				rail.__btSuppressClick = true;
				window.setTimeout( function () {
					rail.__btSuppressClick = false;
				}, 150 );

				if ( Math.abs( tVelocity ) < 0.05 ) {
					rail.classList.remove( 'is-touch-panning' );
					sync();
					return;
				}

				stopTouchInertia();

				let speed = tVelocity * 16;

				tInertia = window.setInterval( function () {
					const max = maxScroll();

					speed *= 0.94;

					if ( isRTL ) {
						rail.scrollLeft = Math.max( -max, Math.min( 0, rail.scrollLeft + speed ) );
					} else {
						rail.scrollLeft = Math.max( 0, Math.min( max, rail.scrollLeft + speed ) );
					}

					if ( Math.abs( speed ) < 0.4 ) {
						stopTouchInertia();
						rail.classList.remove( 'is-touch-panning' );
						sync();
					}
				}, 16 );
			}, { passive: true } );

			rail.addEventListener( 'pointerup', endDrag );
			rail.addEventListener( 'pointercancel', endDrag );
			/* A release outside the rail (or on a captured pointer) still has
			   to finish the gesture. */
			window.addEventListener( 'pointerup', endDrag );
			window.addEventListener( 'pointercancel', endDrag );

			rail.addEventListener( 'click', function ( event ) {
				if ( rail.__btSuppressClick ) {
					event.preventDefault();
					event.stopPropagation();
				}
			}, true );

			window.addEventListener( 'resize', sync );
			sync();

			/* Keyboard + trackpad support. */
			rail.setAttribute( 'tabindex', '0' );
		} );
	}

	/* ---------------------------------------------------------------------
	 * 13. Countdown
	 * ------------------------------------------------------------------ */
	function initCountdown() {
		document.querySelectorAll( '[data-bt-countdown]' ).forEach( function ( el ) {
			const deadline = parseInt( el.getAttribute( 'data-bt-countdown' ), 10 );

			if ( ! deadline ) {
				return;
			}

			function update() {
				const diff = deadline * 1000 - Date.now();

				if ( diff <= 0 ) {
					el.innerHTML = '<span class="bt-countdown__label">پایان یافت</span>';
					window.clearInterval( timer );
					return;
				}

				const days = Math.floor( diff / 86400000 );
				const hours = Math.floor( ( diff % 86400000 ) / 3600000 );
				const minutes = Math.floor( ( diff % 3600000 ) / 60000 );
				const seconds = Math.floor( ( diff % 60000 ) / 1000 );

				const map = { days: days, hours: hours, minutes: minutes, seconds: seconds };

				Object.keys( map ).forEach( function ( key ) {
					const cell = el.querySelector( '[data-bt-cd="' + key + '"]' );
					if ( cell ) {
						cell.textContent = toPersian( map[ key ] < 10 ? '0' + map[ key ] : map[ key ] );
					}
				} );
			}

			update();
			const timer = window.setInterval( update, 1000 );
		} );
	}

	/* ---------------------------------------------------------------------
	 * 14. Misc
	 * ------------------------------------------------------------------ */
	function initMisc() {
		document.querySelectorAll( '[data-bt-focus-search]' ).forEach( function ( btn ) {
			btn.addEventListener( 'click', function () {
				/* On phones the app shell (mobile.js) opens the search sheet. */
				if ( document.documentElement.classList.contains( 'bt-mobile-shell' ) ) {
					return;
				}

				const input = document.querySelector( '[data-bt-live-search]' );

				if ( ! input ) {
					window.location.href = data.searchUrl || '/';
					return;
				}

				const rect = input.getBoundingClientRect();
				if ( rect.top < 0 || rect.bottom > window.innerHeight ) {
					input.scrollIntoView( { behavior: 'smooth', block: 'center' } );
				}
				window.setTimeout( function () {
					input.focus();
				}, 200 );
			} );
		} );

		/* Keyboard support for dropdown menus in the primary nav. */
		document.querySelectorAll( '.bt-nav__menu > li > a' ).forEach( function ( link ) {
			link.addEventListener( 'keydown', function ( event ) {
				if ( event.key === 'ArrowDown' ) {
					const parent = link.parentElement;
					parent.classList.add( 'is-open' );
					const first = parent.querySelector( '.sub-menu a' );
					if ( first ) {
						event.preventDefault();
						first.focus();
					}
				}
			} );
		} );
	}

	/* ---------------------------------------------------------------------
	 * Boot
	 * ------------------------------------------------------------------ */
	function boot() {
		document.querySelectorAll( '[data-bt-slider]' ).forEach( initSlider );
		initRails();
		initStickyHeader();
		initMegaMenu();
		initMobileNav();
		initLiveSearch();
		initCartDropdown();
		initWishlist();
		initQuantity();
		initShopFilters();
		initViewSwitch();
		initOrdering();
		initCountdown();
		initMisc();
	}

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', boot );
	} else {
		boot();
	}
} )();
