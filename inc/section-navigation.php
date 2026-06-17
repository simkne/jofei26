<?php
/**
 * Section-based navigation resolution.
 *
 * Replaces the old work-only sidebar with a generic system that resolves
 * section sidebars for Work, Exhibitions, and About pages.
 *
 * Menus are resolved by slug (not hardcoded ID) so exports survive migration.
 *
 * @package jofei
 */

// ---------------------------------------------------------------------------
// 1. Section detection
// ---------------------------------------------------------------------------

if ( ! function_exists( 'jofei_get_current_section' ) ) :
	/**
	 * Determine which major section the current page belongs to.
	 *
	 * @return string|null 'work', 'exhibitions', 'about', or null.
	 */
	function jofei_get_current_section(): ?string {
		if ( ! is_singular( 'page' ) ) {
			return null;
		}

		$current_id = get_queried_object_id();

		$sections = array(
			'work'        => array( 'work', 'werke', 'works' ),
			'exhibitions' => array( 'exhibitions', 'ausstellungen' ),
			'about'       => array( 'about', 'uber', 'ueber', 'ueber-uns' ),
		);

		foreach ( $sections as $section => $slugs ) {
			foreach ( $slugs as $slug ) {
				$page = get_page_by_path( $slug );
				if ( ! $page ) {
					continue;
				}

				$page_id = (int) $page->ID;

				// Exact match or descendant.
				if ( $current_id === $page_id ) {
					return $section;
				}

				$ancestors = get_post_ancestors( $current_id );
				if ( ! empty( $ancestors ) && in_array( $page_id, array_map( 'intval', $ancestors ), true ) ) {
					return $section;
				}
			}
		}

		return null;
	}
endif;


// ---------------------------------------------------------------------------
// 2. Menu resolution helpers
// ---------------------------------------------------------------------------

if ( ! function_exists( 'jofei_get_nav_menu_id_by_slug' ) ) :
	/**
	 * Look up a wp_navigation post ID by its slug.
	 *
	 * @param string $slug Menu slug.
	 * @return int 0 if not found.
	 */
	function jofei_get_nav_menu_id_by_slug( string $slug ): int {
		static $cache = array();

		if ( isset( $cache[ $slug ] ) ) {
			return $cache[ $slug ];
		}

		$nav = get_posts(
			array(
				'post_type'      => 'wp_navigation',
				'name'           => $slug,
				'posts_per_page' => 1,
				'post_status'    => 'publish',
			)
		);

		$id = ! empty( $nav ) ? (int) $nav[0]->ID : 0;

		$cache[ $slug ] = $id;
		return $id;
	}
endif;


// ---------------------------------------------------------------------------
// 3. Block data filter: inject menu refs by className
// ---------------------------------------------------------------------------

if ( ! function_exists( 'jofei_resolve_navigation_refs' ) ) :
	/**
	 * Resolve Navigation block refs by className at parse time.
	 *
	 * This keeps template parts pure (export-safe) while still wiring
	 * nav blocks to the correct menus dynamically.
	 *
	 * @param array $parsed_block Parsed block data.
	 * @param array $source_block Raw source block.
	 * @return array Modified parsed block.
	 */
	function jofei_resolve_navigation_refs( array $parsed_block, array $source_block ): array {
		if ( empty( $parsed_block['blockName'] ) || 'core/navigation' !== $parsed_block['blockName'] ) {
			return $parsed_block;
		}

		$class_name = $parsed_block['attrs']['className'] ?? '';

		// Header: desktop — 1st level only.
		if ( str_contains( $class_name, 'jofei-nav-main' ) ) {
			$ref = jofei_get_nav_menu_id_by_slug( 'navigation' );
			if ( $ref ) {
				$parsed_block['attrs']['ref'] = $ref;
			}
			return $parsed_block;
		}

		// Header: mobile — full tree with hamburger.
		if ( str_contains( $class_name, 'jofei-nav-mobile' ) ) {
			$ref = jofei_get_nav_menu_id_by_slug( 'main-mobile' );
			if ( $ref ) {
				$parsed_block['attrs']['ref'] = $ref;
			}
			return $parsed_block;
		}

		// Sidebar: direct subnav template parts (export-safe, class-based).
		$subnav_map = array(
			'jofei-subnav-work'        => 'subnav-work',
			'jofei-subnav-exhibitions' => 'subnav-exhibitions',
			'jofei-subnav-about'       => 'subnav-about',
		);
		foreach ( $subnav_map as $css_class => $menu_slug ) {
			if ( str_contains( $class_name, $css_class ) ) {
				$ref = jofei_get_nav_menu_id_by_slug( $menu_slug );
				if ( $ref ) {
					$parsed_block['attrs']['ref'] = $ref;
				}
				return $parsed_block;
			}
		}

		// Sidebar: legacy generic section sidebar (resolved by current section).
		if ( str_contains( $class_name, 'jofei-section-sidebar-nav' ) ) {
			$section = jofei_get_current_section();
			$map     = array(
				'work'        => 'work',
				'exhibitions' => 'exhibitions',
				'about'       => 'about',
			);

			$slug = $map[ $section ] ?? null;
			if ( $slug ) {
				$ref = jofei_get_nav_menu_id_by_slug( $slug );
				if ( $ref ) {
					$parsed_block['attrs']['ref'] = $ref;
				}
			}
			return $parsed_block;
		}

		return $parsed_block;
	}
endif;
add_filter( 'render_block_data', 'jofei_resolve_navigation_refs', 10, 2 );


// ---------------------------------------------------------------------------
// 4. Body classes
// ---------------------------------------------------------------------------

if ( ! function_exists( 'jofei_section_body_classes' ) ) :
	/**
	 * Add body classes for the current section and sidebar presence.
	 *
	 * @param string[] $classes Existing body classes.
	 * @return string[] Modified classes.
	 */
	function jofei_section_body_classes( array $classes ): array {
		$section = jofei_get_current_section();

		if ( $section ) {
			$classes[] = 'jofei-section--' . sanitize_html_class( $section );
			$classes[] = 'jofei-has-section-sidebar';
		}

		return $classes;
	}
endif;
add_filter( 'body_class', 'jofei_section_body_classes' );
