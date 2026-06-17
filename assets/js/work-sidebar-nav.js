/**
 * Work sidebar navigation: force all submenus to be permanently expanded
 * and animate each item in with a staggered delay.
 *
 * On work pages, the sidebar nav shows the full tree (Indoor, Outdoor, Prints
 * with all children visible). This runs only on desktop where the sidebar is
 * visible — on mobile the sidebar is hidden so this is a no-op.
 *
 * @package jofei
 */
(function () {
	'use strict';

	// Only run on work pages where the sidebar is present.
	if ( ! document.body.classList.contains( 'jofei-section--work' ) ) {
		return;
	}

	const sidebar = document.querySelector( '.jofei-section-sidebar' );
	if ( ! sidebar ) {
		return;
	}

	/**
	 * Open all submenus and assign staggered animation delays to each item.
	 */
	function initWorkSidebar() {
		const nav = sidebar.querySelector( '.wp-block-navigation' );
		if ( ! nav ) {
			return;
		}

		// 1. Force all parent items open (remove WP's collapsed state).
		const parentItems = nav.querySelectorAll( '.wp-block-navigation-item.has-child' );
		parentItems.forEach( function ( item ) {
			item.classList.add( 'is-open' );
			const submenu = item.querySelector( ':scope > .wp-block-navigation__submenu-container' );
			if ( submenu ) {
				submenu.style.removeProperty( 'display' );
				submenu.style.removeProperty( 'visibility' );
				submenu.style.removeProperty( 'opacity' );
			}
		} );

		// 2. Assign staggered delays to every submenu item.
		//    Walk each submenu level separately so delays are grouped by level.
		const submenus = nav.querySelectorAll( '.wp-block-navigation__submenu-container' );
		let globalDelayIndex = 0;

		submenus.forEach( function ( submenu ) {
			const items = submenu.querySelectorAll( ':scope > .wp-block-navigation-item' );
			items.forEach( function ( item ) {
				// 0.08s between each item — adjust for tighter/looser staggering.
				const delay = ( globalDelayIndex * 0.08 ).toFixed( 3 ) + 's';
				item.style.setProperty( '--jofei-delay', delay );
				globalDelayIndex++;
			} );
		} );

		// 3. Trigger the CSS animation.
		sidebar.classList.add( 'jofei-sidebar-animated' );
	}

	// Run immediately — sidebar is in the static HTML.
	initWorkSidebar();
})();
