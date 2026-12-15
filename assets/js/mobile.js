/* ==========================================================================
   Mobile app shell (v1.6.0)
   --------------------------------------------------------------------------
   The phone-side behaviours that CSS cannot do on its own:
     · compact header measurement + drop-down search sheet
     · bottom sheets (shop filters, sort)
     · sticky "buy" bar on the single product page
     · tab-bar cart badge kept in sync after AJAX add-to-cart
   Desktop never runs any of it.
   ========================================================================== */
( function () {
	'use strict';

	var mq = window.matchMedia( '(max-width: 900px)' );
	var root = document.documentElement;
	var body = document.body;

	function isMobile() {
		return mq.matches;
	}

	if ( isMobile() ) {
		root.classList.add( 'bt-mobile-shell' );
	}

	mq.addEventListener( 'change', function ( event ) {
		root.classList.toggle( 'bt-mobile-shell', event.matches );

		if ( ! event.matches ) {
			closeSearch();
			document.querySelectorAll( '.bt-sheet.is-open' ).forEach( function ( sheet ) {
				sheet.classList.remove( 'is-open' );
				body.classList.remove( 'bt-sheet-open' );
			} );
		}
	} );

	/* ------------------------------------------------------------------
	 * 1. Header height → CSS variable (sticky toolbar/search dock under it)
	 * --------------------------------------------------------------- */
	function setHeaderHeight() {
		var header = document.querySelector( '.bt-header' );

		if ( ! header ) {
			return;
		}

		root.style.setProperty( '--bt-header-h', Math.round( header.getBoundingClientRect().height ) + 'px' );
	}

	/* ------------------------------------------------------------------
	 * 2. Search sheet
	 * --------------------------------------------------------------- */
	var searchWrap = document.getElementById( 'bt-header-search' );
	var searchToggle = document.querySelector( '[data-bt-search-toggle]' );

	function closeSearch() {
		body.classList.remove( 'bt-search-open' );

		if ( searchToggle ) {
			searchToggle.setAttribute( 'aria-expanded', 'false' );
		}
	}

	function openSearch() {
		if ( ! searchWrap ) {
			return;
		}

		body.classList.add( 'bt-search-open' );

		if ( searchToggle ) {
			searchToggle.setAttribute( 'aria-expanded', 'true' );
		}

		var input = searchWrap.querySelector( 'input[type="search"]' );

		if ( input ) {
			window.setTimeout( function () {
				input.focus( { preventScroll: true } );
			}, 80 );
		}
	}

	function toggleSearch() {
		if ( body.classList.contains( 'bt-search-open' ) ) {
			closeSearch();
		} else {
			openSearch();
		}
	}

	if ( searchToggle ) {
		searchToggle.addEventListener( 'click', function ( event ) {
			event.preventDefault();
			toggleSearch();
		} );
	}

	document.querySelectorAll( '[data-bt-focus-search]' ).forEach( function ( btn ) {
		btn.addEventListener( 'click', function ( event ) {
			if ( ! isMobile() ) {
				return;
			}

			event.preventDefault();
			openSearch();
		} );
	} );

	document.addEventListener( 'click', function ( event ) {
		if ( ! body.classList.contains( 'bt-search-open' ) ) {
			return;
		}

		if ( searchWrap && searchWrap.contains( event.target ) ) {
			return;
		}

		if ( searchToggle && searchToggle.contains( event.target ) ) {
			return;
		}

		closeSearch();
	}, true );

	document.addEventListener( 'keydown', function ( event ) {
		if ( 'Escape' === event.key ) {
			closeSearch();
		}
	} );

	if ( searchWrap ) {
		searchWrap.addEventListener( 'submit', function () {
			closeSearch();
		} );

		/* Opening the drawer closes the search sheet and vice versa. */
		document.querySelectorAll( '[data-bt-menu-open]' ).forEach( function ( btn ) {
			btn.addEventListener( 'click', closeSearch );
		} );
	}

	/* ------------------------------------------------------------------
	 * 3. Bottom sheet helper
	 * --------------------------------------------------------------- */
	var openSheet = null;

	function buildSheet( id, title ) {
		var sheet = document.createElement( 'div' );
		sheet.className = 'bt-sheet';
		sheet.id = id;
		sheet.setAttribute( 'role', 'dialog' );
		sheet.setAttribute( 'aria-modal', 'true' );
		sheet.setAttribute( 'aria-label', title );
		sheet.innerHTML =
			'<div class="bt-sheet__backdrop" data-bt-sheet-close></div>' +
			'<div class="bt-sheet__panel" role="document">' +
				'<div class="bt-sheet__handle" aria-hidden="true"></div>' +
				'<div class="bt-sheet__head">' +
					'<span class="bt-sheet__title"></span>' +
					'<button type="button" class="bt-sheet__close" data-bt-sheet-close aria-label="بستن">' +
						'<svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18"/></svg>' +
					'</button>' +
				'</div>' +
				'<div class="bt-sheet__body"></div>' +
				'<div class="bt-sheet__foot"></div>' +
			'</div>';

		sheet.querySelector( '.bt-sheet__title' ).textContent = title;
		document.body.appendChild( sheet );

		sheet.addEventListener( 'click', function ( event ) {
			if ( event.target.closest( '[data-bt-sheet-close]' ) ) {
				hideSheet( sheet );
			}
		} );

		return sheet;
	}

	function showSheet( sheet ) {
		sheet.classList.add( 'is-open' );
		body.classList.add( 'bt-sheet-open' );
		openSheet = sheet;

		var first = sheet.querySelector( '.bt-sheet__close' );

		if ( first ) {
			first.focus( { preventScroll: true } );
		}
	}

	function hideSheet( sheet ) {
		if ( ! sheet ) {
			return;
		}

		sheet.classList.remove( 'is-open' );

		if ( ! document.querySelector( '.bt-sheet.is-open' ) ) {
			body.classList.remove( 'bt-sheet-open' );
		}

		if ( openSheet === sheet ) {
			openSheet = null;
		}
	}

	document.addEventListener( 'keydown', function ( event ) {
		if ( 'Escape' === event.key && openSheet ) {
			hideSheet( openSheet );
		}
	} );

	/* Swipe the sheet down to dismiss it (native app habit). */
	function enableSheetSwipe( sheet ) {
		var panel = sheet.querySelector( '.bt-sheet__panel' );
		var startY = 0;
		var delta = 0;
		var dragging = false;

		panel.addEventListener( 'touchstart', function ( event ) {
			if ( panel.scrollHeight > panel.clientHeight && panel.querySelector( '.bt-sheet__body' ).scrollTop > 0 ) {
				return;
			}

			dragging = true;
			startY = event.touches[ 0 ].clientY;
			delta = 0;
			panel.style.transition = 'none';
		}, { passive: true } );

		panel.addEventListener( 'touchmove', function ( event ) {
			if ( ! dragging ) {
				return;
			}

			delta = event.touches[ 0 ].clientY - startY;

			if ( delta < 0 ) {
				delta = 0;
			}

			panel.style.transform = 'translateY(' + delta + 'px)';
		}, { passive: true } );

		panel.addEventListener( 'touchend', function () {
			if ( ! dragging ) {
				return;
			}

			dragging = false;
			panel.style.transition = '';
			panel.style.transform = '';

			if ( delta > 90 ) {
				hideSheet( sheet );
			}
		} );
	}

	/* ------------------------------------------------------------------
	 * 4. Shop archive: the filter panel becomes a bottom sheet
	 * ---------------------------------------------------------------
	 * The theme already prints its own toolbar (result count, sort select,
	 * grid/list switch, "فیلترها" button), so nothing is duplicated here —
	 * the existing button is simply pointed at a phone-friendly sheet.
	 * --------------------------------------------------------------- */
	function initShopFiltersSheet() {
		var openBtn = document.querySelector( '[data-bt-filters-open]' );

		if ( ! openBtn ) {
			return;
		}

		var filters = document.querySelector( '[data-bt-filters]' );

		if ( ! filters ) {
			return;
		}

		var sheet = null;
		var form = filters.querySelector( 'form' );

		function build() {
			sheet = buildSheet( 'bt-filter-sheet', 'فیلتر محصولات' );

			var sheetBody = sheet.querySelector( '.bt-sheet__body' );
			var sheetFoot = sheet.querySelector( '.bt-sheet__foot' );

			sheetBody.appendChild( filters );
			filters.classList.add( 'bt-filters--sheet' );

			/* The template's own close button and head work as-is; the footer
			   adds the two actions a thumb needs. */
			var reset = document.createElement( 'a' );
			reset.className = 'bt-btn bt-btn--ghost';
			reset.textContent = 'حذف همه';
			reset.href = ( form && form.getAttribute( 'action' ) ) || window.location.pathname;

			var apply = document.createElement( 'button' );
			apply.type = 'button';
			apply.className = 'bt-btn bt-btn--primary';
			apply.textContent = 'نمایش نتیجه‌ها';
			apply.addEventListener( 'click', function () {
				if ( form && typeof form.requestSubmit === 'function' ) {
					form.requestSubmit();
				} else if ( form ) {
					form.submit();
				} else {
					window.location.href = reset.href;
				}
			} );

			sheetFoot.appendChild( reset );
			sheetFoot.appendChild( apply );

			enableSheetSwipe( sheet );
		}

		openBtn.addEventListener( 'click', function ( event ) {
			if ( ! isMobile() ) {
				return;
			}

			event.preventDefault();
			event.stopImmediatePropagation();

			if ( ! sheet ) {
				build();
			}

			showSheet( sheet );
			openBtn.classList.add( 'is-active' );
			sheet.addEventListener( 'click', function ( clickEvent ) {
				if ( clickEvent.target.closest( '[data-bt-sheet-close], .bt-filters__close' ) ) {
					openBtn.classList.remove( 'is-active' );
				}
			} );
		}, true );

		/* The in-panel close button has to close the sheet, not just the panel. */
		var closeBtn = filters.querySelector( '[data-bt-filters-close]' );

		if ( closeBtn ) {
			closeBtn.addEventListener( 'click', function () {
				if ( sheet ) {
					hideSheet( sheet );
				}
			} );
		}
	}

	/* ------------------------------------------------------------------
	 * 5. Sticky buy bar on the product page
	 * --------------------------------------------------------------- */
	function initBuyBar() {
		var form = document.querySelector( 'form.cart' );

		if ( ! form || ! document.body.classList.contains( 'single-product' ) ) {
			if ( ! form ) {
				return;
			}
		}

		var realButton = form.querySelector( '.single_add_to_cart_button, button[type="submit"]' );
		var priceBox = document.querySelector( '.summary .price' );

		if ( ! realButton || ! priceBox ) {
			return;
		}

		var bar = document.createElement( 'div' );
		bar.className = 'bt-buybar';

		var price = document.createElement( 'div' );
		price.className = 'bt-buybar__price';

		var amount = priceBox.querySelector( 'ins .amount' ) || priceBox.querySelector( '.amount' );
		var amountText = amount ? amount.textContent.trim() : priceBox.textContent.trim();

		price.innerHTML = '<span>' + amountText + '</span><small>قیمت با احتساب تخفیف</small>';

		var btn = document.createElement( 'button' );
		btn.type = 'button';
		btn.className = 'bt-buybar__btn';
		btn.textContent = realButton.textContent.trim() || 'افزودن به سبد خرید';

		bar.appendChild( price );
		bar.appendChild( btn );
		document.body.appendChild( bar );

		btn.addEventListener( 'click', function () {
			if ( realButton.disabled ) {
				realButton.scrollIntoView( { behavior: 'smooth', block: 'center' } );
				return;
			}

			realButton.click();
		} );

		function setVisible( show ) {
			bar.classList.toggle( 'is-visible', show );
			body.classList.toggle( 'bt-buybar-open', show );
		}

		if ( 'IntersectionObserver' in window ) {
			var observer = new IntersectionObserver(
				function ( entries ) {
					var entry = entries[ 0 ];
					/* Show once the real button has scrolled out of view. */
					var scrolledPast = entry.boundingClientRect.top < 0;

					setVisible( ! entry.isIntersecting && scrolledPast );
				},
				{ threshold: 0, rootMargin: '0px 0px -60px 0px' }
			);

			observer.observe( realButton );
		}
	}

	/* ------------------------------------------------------------------
	 * 6. Cart badge stays correct after AJAX add-to-cart
	 * --------------------------------------------------------------- */
	function bumpCartCount() {
		var badge = document.querySelector( '.bt-mobile-bar .bt-cart-count' );

		if ( ! badge ) {
			return;
		}

		var value = parseInt( badge.textContent.replace( /[۰-۹]/g, function ( d ) {
			return String( '۰۱۲۳۴۵۶۷۸۹'.indexOf( d ) );
		} ), 10 );

		badge.textContent = String( ( isNaN( value ) ? 0 : value ) + 1 ).replace( /\d/g, function ( d ) {
			return '۰۱۲۳۴۵۶۷۸۹'[ d ];
		} );

		badge.classList.remove( 'is-bump' );
		void badge.offsetWidth;
		badge.classList.add( 'is-bump' );
	}

	if ( window.jQuery ) {
		window.jQuery( document.body ).on( 'added_to_cart', function () {
			if ( isMobile() ) {
				bumpCartCount();
			}
		} );
	}

	/* ------------------------------------------------------------------
	 * 6a. Swipe the home hero slider (it only had arrows + dots)
	 * --------------------------------------------------------------- */
	function initHeroSwipe() {
		var isRtl = 'rtl' === ( document.documentElement.getAttribute( 'dir' ) || 'rtl' );

		document.querySelectorAll( '.bt-slider' ).forEach( function ( slider ) {
			var next = slider.querySelector( '[data-bt-slider-next]' );
			var prev = slider.querySelector( '[data-bt-slider-prev]' );

			if ( ! next && ! prev ) {
				return;
			}

			var startX = 0;
			var startY = 0;
			var axis = '';
			var moved = false;

			slider.addEventListener( 'touchstart', function ( event ) {
				if ( 1 !== event.touches.length ) {
					return;
				}

				startX = event.touches[ 0 ].clientX;
				startY = event.touches[ 0 ].clientY;
				axis = '';
				moved = false;
			}, { passive: true } );

			slider.addEventListener( 'touchmove', function ( event ) {
				if ( axis || 1 !== event.touches.length ) {
					return;
				}

				var dx = event.touches[ 0 ].clientX - startX;
				var dy = event.touches[ 0 ].clientY - startY;

				if ( Math.abs( dx ) > 14 || Math.abs( dy ) > 14 ) {
					axis = Math.abs( dx ) > Math.abs( dy ) ? 'x' : 'y';
				}
			}, { passive: true } );

			slider.addEventListener( 'touchend', function ( event ) {
				if ( 'x' !== axis || ! event.changedTouches.length ) {
					axis = '';
					return;
				}

				var dx = event.changedTouches[ 0 ].clientX - startX;
				axis = '';

				if ( Math.abs( dx ) < 40 ) {
					return;
				}

				/* In an RTL slider the next slide sits to the left, so a swipe
				   to the right brings it in. */
				var forward = isRtl ? dx > 0 : dx < 0;
				var button = forward ? next : prev;

				if ( button ) {
					moved = true;
					button.click();
				}
			}, { passive: true } );

			/* A swipe must not trigger the slide's own link. */
			slider.addEventListener( 'click', function ( event ) {
				if ( moved ) {
					event.preventDefault();
					event.stopPropagation();
					moved = false;
				}
			}, true );
		} );
	}

	/* ------------------------------------------------------------------
	 * 6b. Footer columns as accordions
	 * --------------------------------------------------------------- */
	function initFooterAccordions() {
		var cols = document.querySelectorAll( '.bt-footer__col:not(.bt-footer__col--about)' );

		cols.forEach( function ( col ) {
			var title = col.querySelector( '.bt-footer__title' );

			if ( ! title ) {
				return;
			}

			title.setAttribute( 'role', 'button' );
			title.setAttribute( 'tabindex', '0' );
			title.setAttribute( 'aria-expanded', 'false' );

			function toggle() {
				var open = col.classList.toggle( 'is-open' );
				title.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
			}

			title.addEventListener( 'click', toggle );
			title.addEventListener( 'keydown', function ( event ) {
				if ( 'Enter' === event.key || ' ' === event.key ) {
					event.preventDefault();
					toggle();
				}
			} );
		} );

		/* The first column starts open so the footer never looks empty. */
		var first = cols[ 0 ];

		if ( first ) {
			first.classList.add( 'is-open' );
			var firstTitle = first.querySelector( '.bt-footer__title' );

			if ( firstTitle ) {
				firstTitle.setAttribute( 'aria-expanded', 'true' );
			}
		}
	}

	/* ------------------------------------------------------------------
	 * 7. Boot
	 * --------------------------------------------------------------- */
	function boot() {
		if ( ! isMobile() ) {
			return;
		}

		setHeaderHeight();
		window.addEventListener( 'resize', setHeaderHeight );
		window.addEventListener( 'orientationchange', function () {
			window.setTimeout( setHeaderHeight, 250 );
		} );

		initShopFiltersSheet();
		initBuyBar();
		initFooterAccordions();
		initHeroSwipe();
	}

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', boot );
	} else {
		boot();
	}

	window.addEventListener( 'load', function () {
		if ( isMobile() ) {
			setHeaderHeight();
		}
	} );
} )();
