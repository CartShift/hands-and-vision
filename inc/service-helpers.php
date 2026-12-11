<?php
/**
 * Service helpers – icon SVGs for service cards
 *
 * @package HandAndVision
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function handandvision_get_service_icon_svg( $index = 0 ) {
	$index = (int) $index % 6;
	$icons = array(
		'<svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="8" y="8" width="32" height="32" rx="2"/><rect x="12" y="12" width="24" height="24" rx="1"/></svg>',
		'<svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="24" cy="24" r="14"/><circle cx="18" cy="20" r="3"/><circle cx="30" cy="18" r="3"/><circle cx="24" cy="28" r="3"/></svg>',
		'<svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 8v32M24 8v32M34 8v32"/><path d="M10 14h28M10 24h28M10 34h28"/></svg>',
		'<svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M24 8c-4 4-8 8-8 14a8 8 0 1 0 16 0c0-6-4-10-8-14Z"/><path d="M24 22v10"/></svg>',
		'<svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M24 6l12 18H12L24 6z"/><path d="M24 42l12-18H12l12 18z"/></svg>',
		'<svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="24" cy="24" r="10"/><circle cx="24" cy="22" r="4"/><path d="M24 32c-3 0-5 2-6 4"/></svg>',
	);
	return $icons[ $index ];
}

/**
 * Return the artist's published services, using existing service assignments by default.
 *
 * @param int $artist_id Artist post ID.
 * @return WP_Post[]
 */
function handandvision_get_artist_services( $artist_id ) {
    $artist_ids = handandvision_get_artist_translation_ids( $artist_id );
    $service_ids = null;
    foreach ( $artist_ids as $source_id ) {
        // A translation can override the shared selection, including clearing it.
        if ( metadata_exists( 'post', $source_id, 'artist_services' ) ) {
            $service_ids = get_post_meta( $source_id, 'artist_services', true );
            break;
        }
    }
    $selection = array_filter( wp_parse_id_list( (array) $service_ids ) );
    if ( ! $selection ) {
        $selection = handandvision_get_linked_artist_service_ids( $artist_ids );
    }
    if ( ! $selection && null === $service_ids && handandvision_is_kojo_artist( $artist_id ) ) {
        $selection = handandvision_get_kojo_default_services();
    }

    $services = array();
    $language = handandvision_get_current_language();
    foreach ( $selection as $service_id ) {
        $translated_id = function_exists( 'pll_get_post' ) ? pll_get_post( $service_id, $language ) : 0;
        $service = get_post( $translated_id ?: $service_id );
        if ( $service && 'service' === $service->post_type && 'publish' === $service->post_status && ! $service->post_password ) {
            $services[ $service->ID ] = $service;
        }
    }

    return array_values( $services );
}

/** Find published services that explicitly include an artist or their work. */
function handandvision_get_linked_artist_service_ids( array $artist_ids ) {
    $artist_lookup = array_fill_keys( $artist_ids, true );
    $services = get_posts( array(
        'post_type'      => 'service',
        'post_status'    => 'publish',
        'posts_per_page' => -1,
        'orderby'        => array( 'menu_order' => 'ASC', 'ID' => 'ASC' ),
        'has_password'   => false,
    ) );

    $service_ids = array();
    foreach ( $services as $service ) {
        $service_id = $service->ID;
        $linked = wp_parse_id_list( (array) get_post_meta( $service_id, 'service_related_artists', true ) );
        if ( array_intersect( $artist_ids, $linked ) ) {
            $service_ids[] = $service_id;
            continue;
        }

        foreach ( handandvision_get_service_artist_sections_meta( $service_id ) as $section ) {
            if ( isset( $artist_lookup[ $section['artist_id'] ?? 0 ] ) && ! empty( $section['artwork_ids'] ) ) {
                $service_ids[] = $service_id;
                continue 2;
            }
        }

        $projects = function_exists( 'get_field' ) ? get_field( 'service_project_gallery', $service_id ) : array();
        foreach ( (array) $projects as $project ) {
            $artist = $project['artist'] ?? 0;
            $project_artist_id = is_object( $artist ) ? $artist->ID : (int) $artist;
            if ( isset( $artist_lookup[ $project_artist_id ] ) && ! empty( $project['image']['url'] ) ) {
                $service_ids[] = $service_id;
                break;
            }
        }
    }

    return $service_ids;
}

/**
 * Return the current artist and any translated versions.
 */
function handandvision_get_artist_translation_ids( $artist_id ) {
    $translations = function_exists( 'pll_get_post_translations' ) ? pll_get_post_translations( $artist_id ) : array();
    return array_unique( array_merge( array( $artist_id ), array_values( $translations ) ) );
}

/** Return the stable destination of an artist card on a service page. */
function handandvision_get_service_artist_anchor( $artist_id ) {
    return 'hv-service-artist-profile-' . absint( $artist_id );
}

/** Resolve an incoming artist link without changing the service's saved gallery. */
function handandvision_target_service_artist( array $showcase, $service_id, $artist_id ) {
    $artist = get_post( $artist_id );
    if ( ! $artist || 'artist' !== $artist->post_type || 'publish' !== $artist->post_status || $artist->post_password ) {
        return $showcase;
    }

    $translations = array_map( 'absint', handandvision_get_artist_translation_ids( $artist_id ) );
    foreach ( $showcase as $index => $entry ) {
        if ( in_array( (int) $entry['id'], $translations, true ) ) {
            $showcase[ $index ]['link_artist_id'] = $artist_id;
            return $showcase;
        }
    }

    $assigned_services = wp_list_pluck( handandvision_get_artist_services( $artist_id ), 'ID' );
    if ( in_array( $service_id, $assigned_services, true ) ) {
        $entry = handandvision_get_service_artist_group_base( $artist_id );
        $entry['projects'] = handandvision_get_service_projects_for_artist( $service_id, $artist_id, 0, false );
        $showcase[] = $entry;
    }

    return $showcase;
}

function handandvision_is_kojo_artist( $artist_id ) {
    foreach ( handandvision_get_artist_translation_ids( $artist_id ) as $translation_id ) {
        if ( 'kojo-alexander-green' === get_post_field( 'post_name', $translation_id ) ) {
            return true;
        }
    }

    return false;
}

/**
 * Identify a catalog service independently of its display label.
 */
function handandvision_get_service_category( $service_id ) {
    $slug = get_post_field( 'post_name', $service_id );

    if ( 'art-gallery' === $slug ) {
        return 'art-gallery';
    }

    if ( 'live-art' === $slug || handandvision_is_live_event_art_service( $service_id ) ) {
        return 'live';
    }
    if ( 'stage-design' === $slug || false !== strpos( $slug, 'deco-install' ) || handandvision_is_decorative_event_objects_service( $service_id ) ) {
        return 'deco';
    }
    if ( handandvision_is_digital_art_service( $service_id ) ) {
        return 'digital';
    }
    if ( false !== strpos( $slug, 'immersive' ) || handandvision_is_spatial_art_service( $service_id ) ) {
        return 'immersive';
    }

    return handandvision_is_object_design_service( $service_id ) ? 'industrial' : '';
}

/**
 * Return the shared service title used throughout the site.
 */
function handandvision_get_service_display_title( $service_id, $is_hebrew ) {
    $title = get_the_title( $service_id );
    if ( $is_hebrew ) {
        return $title;
    }

    $labels = array(
        'live'       => 'Live Art',
        'deco'       => 'Deco Installations',
        'digital'    => 'Digital Art & Branding',
        'immersive' => 'Immersive Art',
        'industrial' => 'Industrial Art Objects',
        'art-gallery' => 'Art Gallery',
    );
    $category = handandvision_get_service_category( $service_id );
    if ( ! $category && function_exists( 'pll_get_post' ) ) {
        $hebrew_id = pll_get_post( $service_id, 'he' );
        $category  = $hebrew_id ? handandvision_get_service_category( $hebrew_id ) : '';
    }
    if ( isset( $labels[ $category ] ) ) {
        return $labels[ $category ];
    }

    $english_title = function_exists( 'get_field' ) ? get_field( 'service_title_en', $service_id ) : '';
    return $english_title ?: $title;
}

/**
 * Supply Kojo's catalog services until an editor saves a selection.
 *
 * @return int[]
 */
function handandvision_get_kojo_default_services() {
    $services = get_posts( array(
        'post_type'      => 'service',
        'post_status'    => 'publish',
        'posts_per_page' => -1,
        'orderby'        => array( 'menu_order' => 'ASC', 'ID' => 'ASC' ),
        'fields'         => 'ids',
        'has_password'   => false,
    ) );

    $selection = array_fill_keys( array( 'live', 'deco', 'digital', 'immersive', 'industrial', 'art-gallery' ), 0 );
    foreach ( $services as $service_id ) {
        $category = handandvision_get_service_category( $service_id );
        if ( isset( $selection[ $category ] ) && ! $selection[ $category ] ) {
            $selection[ $category ] = $service_id;
        }
    }

    return array_values( array_filter( $selection ) );
}

/** Find the published service that replaces the public gallery. */
function handandvision_get_art_gallery_service_id() {
    $service = get_page_by_path( 'art-gallery', OBJECT, 'service' );
    return $service && 'publish' === $service->post_status && ! $service->post_password ? $service->ID : 0;
}

function handandvision_get_gallery_navigation_url() {
    $service_id = handandvision_get_art_gallery_service_id();
    return $service_id ? get_permalink( $service_id ) : get_post_type_archive_link( 'gallery_item' );
}

/**
 * Pick the first usable service image, including on local imports with missing uploads.
 *
 * @param int $service_id Service post ID.
 * @param int $artist_id Optional artist whose card is being displayed.
 * @return string
 */
function handandvision_get_artist_service_cover( $service_id, $artist_id = 0 ) {
    $uploads = wp_get_upload_dir();
    $check_local_file = in_array( wp_parse_url( home_url(), PHP_URL_HOST ), array( 'localhost', '127.0.0.1', '[::1]' ), true )
        || in_array( wp_get_environment_type(), array( 'local', 'development' ), true );
    $upload_path = trailingslashit( (string) wp_parse_url( $uploads['baseurl'], PHP_URL_PATH ) );
    $upload_host = wp_parse_url( $uploads['baseurl'], PHP_URL_HOST );

    $image_ids = handandvision_get_service_carousel_image_ids( $service_id );
    if ( $artist_id ) {
        $artist_ids = array_map( 'absint', handandvision_get_artist_translation_ids( $artist_id ) );
        foreach ( handandvision_get_service_artist_sections_meta( $service_id ) as $section ) {
            if ( ! empty( $section['cover_id'] ) && in_array( (int) ( $section['artist_id'] ?? 0 ), $artist_ids, true ) ) {
                array_unshift( $image_ids, (int) $section['cover_id'] );
                break;
            }
        }
    }

    foreach ( $image_ids as $image_id ) {
        foreach ( array( 'medium_large', 'full' ) as $size ) {
            $url = wp_get_attachment_image_url( $image_id, $size );
            if ( ! $url ) {
                continue;
            }

            $path = (string) wp_parse_url( $url, PHP_URL_PATH );
            if ( $check_local_file && $upload_host === wp_parse_url( $url, PHP_URL_HOST ) && 0 === strpos( $path, $upload_path ) ) {
                $relative_path = rawurldecode( substr( $path, strlen( $upload_path ) ) );
                if ( ! is_file( trailingslashit( $uploads['basedir'] ) . $relative_path ) ) {
                    continue;
                }
            }

            return $url;
        }
    }

    return '';
}

/**
 * Detect the Digital Art service for editorial fallback copy.
 *
 * @param int $service_id Service post ID.
 * @return bool
 */
function handandvision_is_digital_art_service( $service_id ) {
	$slug  = mb_strtolower( (string) get_post_field( 'post_name', $service_id ) );
	$title = mb_strtolower( (string) get_the_title( $service_id ) );
	$key   = $slug . ' ' . $title;

	return false !== mb_strpos( $key, 'digital' )
		|| false !== mb_strpos( $key, 'דיגיטל' );
}

/** Labels and stable keys shared by the service gallery editor and public filters. */
function handandvision_get_service_work_categories( $service_id, $is_hebrew ) {
	switch ( handandvision_get_service_category( $service_id ) ) {
		case 'digital':
			return array(
				'digital-art'    => 'Digital Art',
				'album-covers'   => $is_hebrew ? 'עטיפות אלבומים' : 'Album Covers',
				'apparel'        => $is_hebrew ? 'עיצוב לבוש' : 'Apparel Design',
				'event-graphics' => $is_hebrew ? 'גרפיקה לאירועים' : 'Event Graphics',
				'branding'       => $is_hebrew ? 'לוגואים ומיתוג' : 'Logos & Branding',
			);
		case 'deco':
			return array(
				'compact-designs' => $is_hebrew ? 'עיצובים קומפקטיים' : 'Compact Designs',
				'large-scale'     => $is_hebrew ? 'מיצבים בקנה מידה גדול' : 'Large Scale Designs',
			);
		default:
			return array();
	}
}

function handandvision_get_published_services() {
    static $services = null;
    if ( null === $services ) {
        $services = handandvision_sort_services_for_display(
            get_posts(
                array(
                    'post_type'              => 'service',
                    'post_status'            => 'publish',
                    'posts_per_page'         => -1,
                    'orderby'                => 'menu_order',
                    'order'                  => 'ASC',
                    'update_post_term_cache' => false,
                )
            )
        );
    }
    return $services;
}

function handandvision_get_home_services_url() {
    return add_query_arg( 'lang', handandvision_get_current_language(), home_url( '/' ) ) . '#services-heading';
}

/** Find the published service used by the digital category cards. */
function handandvision_get_digital_home_service() {
    $digital = get_page_by_path( 'digital-art', OBJECT, 'service' );
    if ( $digital && 'publish' === $digital->post_status ) {
        return $digital;
    }
    foreach ( handandvision_get_published_services() as $service ) {
        if ( 'digital' === handandvision_get_service_category( $service->ID ) ) {
            return $service;
        }
    }
    return null;
}

function handandvision_get_digital_home_card_labels( $service_id, $is_hebrew ) {
    $labels = array_intersect_key(
        handandvision_get_service_work_categories( $service_id, $is_hebrew ),
        array_flip( array( 'album-covers', 'apparel', 'event-graphics', 'branding' ) )
    );
    if ( ! $is_hebrew && $labels ) {
        $labels['apparel'] = 'Apparel';
        $labels['event-graphics'] = 'Event Cover Designs';
        $labels['branding'] = 'Logos';
    }
    return $labels;
}

function handandvision_get_digital_home_cover_field_name( $category ) {
    return 'service_home_cover_' . str_replace( '-', '_', $category );
}

/** Build homepage cards from the existing digital service and its work categories. */
function handandvision_get_digital_service_home_cards( $is_hebrew ) {
    $digital = handandvision_get_digital_home_service();
    if ( ! $digital ) {
        return array();
    }
    $labels = handandvision_get_digital_home_card_labels( $digital->ID, $is_hebrew );
    $covers = array();
    foreach ( $labels as $key => $label ) {
        $cover_id = (int) get_post_meta( $digital->ID, handandvision_get_digital_home_cover_field_name( $key ), true );
        if ( $cover_id && wp_attachment_is_image( $cover_id ) && wp_get_attachment_image_url( $cover_id, 'medium_large' ) ) {
            $covers[ $key ] = $cover_id;
        }
    }
    foreach ( handandvision_get_service_artist_showcase( $digital->ID ) as $artist ) {
        foreach ( $artist['projects'] as $project ) {
            $category = $project['category'] ?? '';
            if ( isset( $labels[ $category ] ) && ! isset( $covers[ $category ] ) && ! empty( $project['id'] ) && ! empty( $project['image'] ) ) {
                $covers[ $category ] = (int) $project['id'];
            }
        }
    }
    $fallback_ids = handandvision_get_service_carousel_image_ids( $digital->ID );
    $cards = array();
    foreach ( $labels as $key => $label ) {
        $cards[] = array(
            'service_item' => $digital,
            'img_id'       => $covers[ $key ] ?? ( $fallback_ids[0] ?? 0 ),
            'title'        => $label,
            'link'         => add_query_arg( array( 'lang' => $is_hebrew ? 'he' : 'en', 'hv_work_category' => $key ), get_permalink( $digital ) ) . '#hv-service-sketch-heading',
        );
    }
    return $cards;
}

/**
 * Detect the object / industrial design service.
 *
 * @param int $service_id Service post ID.
 * @return bool
 */
function handandvision_is_object_design_service( $service_id ) {
	$slug  = mb_strtolower( (string) get_post_field( 'post_name', $service_id ) );
	$title = mb_strtolower( (string) get_the_title( $service_id ) );
	$key   = $slug . ' ' . $title;

	return false !== mb_strpos( $key, 'object' )
		|| false !== mb_strpos( $key, 'industrial' )
		|| false !== mb_strpos( $key, 'אובייקט' )
		|| false !== mb_strpos( $key, 'תעשייתי' );
}

/**
 * Detect the decorative event objects service.
 *
 * @param int $service_id Service post ID.
 * @return bool
 */
function handandvision_is_decorative_event_objects_service( $service_id ) {
	$slug  = mb_strtolower( (string) get_post_field( 'post_name', $service_id ) );
	$title = mb_strtolower( (string) get_the_title( $service_id ) );
	$key   = $slug . ' ' . $title;

	return ( false !== mb_strpos( $key, 'decorative' )
		|| false !== mb_strpos( $key, 'event' )
		|| false !== mb_strpos( $key, 'דקורט' )
		|| false !== mb_strpos( $key, 'אירוע' ) )
		&& ( false !== mb_strpos( $key, 'object' )
			|| false !== mb_strpos( $key, 'אובייקט' ) );
}

/**
 * Detect the live art at events service.
 *
 * @param int $service_id Service post ID.
 * @return bool
 */
function handandvision_is_live_event_art_service( $service_id ) {
	$slug  = mb_strtolower( (string) get_post_field( 'post_name', $service_id ) );
	$title = mb_strtolower( (string) get_the_title( $service_id ) );
	$key   = $slug . ' ' . $title;

	return ( false !== mb_strpos( $key, 'live' )
		|| false !== mb_strpos( $key, 'לייב' ) )
		&& ( false !== mb_strpos( $key, 'event' )
			|| false !== mb_strpos( $key, 'אירוע' ) );
}

/**
 * Detect the spatial art service.
 *
 * @param int $service_id Service post ID.
 * @return bool
 */
function handandvision_is_spatial_art_service( $service_id ) {
	$slug  = mb_strtolower( (string) get_post_field( 'post_name', $service_id ) );
	$title = mb_strtolower( (string) get_the_title( $service_id ) );
	$key   = $slug . ' ' . $title;

	return false !== mb_strpos( $key, 'spatial' )
		|| false !== mb_strpos( $key, 'mural' )
		|| false !== mb_strpos( $key, 'wall art' )
		|| false !== mb_strpos( $key, 'מרחבית' )
		|| false !== mb_strpos( $key, 'אמנות קיר' )
		|| false !== mb_strpos( $key, 'ציור בהזמנה' );
}

/**
 * Detect services that use artist-led artwork sections.
 *
 * @param int $service_id Service post ID.
 * @return bool
 */
function handandvision_service_uses_artist_sections( $service_id ) {
	return 'art-gallery' === get_post_field( 'post_name', $service_id )
		|| handandvision_is_digital_art_service( $service_id )
		|| handandvision_is_live_event_art_service( $service_id )
		|| handandvision_is_spatial_art_service( $service_id )
		|| handandvision_is_decorative_event_objects_service( $service_id )
		|| handandvision_is_object_design_service( $service_id );
}

/**
 * Return the artist section heading for a service.
 *
 * @param int  $service_id Service post ID.
 * @param bool $is_hebrew  Whether the current language is Hebrew.
 * @return string
 */
function handandvision_get_service_artist_sections_heading( $service_id, $is_hebrew ) {
	if ( handandvision_is_live_event_art_service( $service_id ) ) {
		return $is_hebrew ? 'עבודות אמנות לייב באירועים לפי אמן' : 'Live Event Art by Artist';
	}

	if ( handandvision_is_spatial_art_service( $service_id ) ) {
		return $is_hebrew ? 'עבודות אמנות מרחבית לפי אמן' : 'Spatial Art by Artist';
	}

	if ( handandvision_is_decorative_event_objects_service( $service_id ) ) {
		return $is_hebrew ? 'עבודות עיצוב אובייקטים דקורטיביים לאירועים לפי אמן' : 'Decorative Object Design for Events by Artist';
	}

	if ( handandvision_is_object_design_service( $service_id ) ) {
		return $is_hebrew ? 'עבודות אובייקטים ועיצוב תעשייתי לפי אמן' : 'Object and Industrial Design Work by Artist';
	}

	if ( handandvision_is_digital_art_service( $service_id ) ) {
		return $is_hebrew ? 'עבודות דיגיטליות לפי אמן' : 'Digital Work by Artist';
	}

	return $is_hebrew ? 'עבודות לפי אמן' : 'Work by Artist';
}

/**
 * Build artist-led project groups for a service page.
 *
 * @param int   $service_id      Service post ID.
 * @param array $related_artists Related artist posts from ACF.
 * @return array
 */
function handandvision_get_service_artist_project_groups( $service_id, $related_artists = array() ) {
	$groups       = array();
	$project_rows = function_exists( 'get_field' ) ? get_field( 'service_project_gallery', $service_id ) : array();
	$project_rows = is_array( $project_rows ) ? $project_rows : array();
	$artists_pool = is_array( $related_artists ) ? $related_artists : array();

	foreach ( $project_rows as $row ) {
		$image = $row['image'] ?? null;
		if ( ! is_array( $image ) || empty( $image['url'] ) ) {
			continue;
		}

		$artist_obj = $row['artist'] ?? null;
		$artist_id  = is_object( $artist_obj ) ? (int) $artist_obj->ID : 0;
		if ( ! $artist_id ) {
			continue;
		}

		if ( empty( $groups[ $artist_id ] ) ) {
			$groups[ $artist_id ] = handandvision_get_service_artist_group_base( $artist_id );
		}

		$groups[ $artist_id ]['projects'][] = array(
			'image'   => $image['sizes']['large'] ?? $image['url'],
			'alt'     => $image['alt'] ?? get_the_title( $artist_id ),
			'title'   => handandvision_strip_dashes_from_copy( (string) ( $row['project_title'] ?? '' ) ),
			'link'    => get_permalink( $artist_id ),
		);
	}

	if ( empty( $artists_pool ) && handandvision_service_uses_artist_sections( $service_id ) ) {
		$artists_pool = get_posts(
			array(
				'post_type'              => 'artist',
				'posts_per_page'         => 8,
				'orderby'                => 'date',
				'order'                  => 'ASC',
				'post_status'            => 'publish',
				'no_found_rows'          => true,
				'update_post_term_cache' => false,
			)
		);
	}

	foreach ( $artists_pool as $artist ) {
		$artist_id = is_object( $artist ) ? (int) $artist->ID : (int) $artist;
		if ( ! $artist_id || ! empty( $groups[ $artist_id ] ) ) {
			continue;
		}

		$groups[ $artist_id ] = handandvision_get_service_artist_group_base( $artist_id );
		$artist_gallery       = function_exists( 'handandvision_get_artist_gallery_items' ) ? handandvision_get_artist_gallery_items( $artist_id, 6 ) : array();

		foreach ( $artist_gallery as $item ) {
			$image_url = isset( $item['image'] ) ? $item['image'] : ( $item['url'] ?? '' );
			if ( ! $image_url ) {
				continue;
			}

			$groups[ $artist_id ]['projects'][] = array(
				'image' => $image_url,
				'alt'   => $item['alt'] ?? get_the_title( $artist_id ),
				'title' => handandvision_strip_dashes_from_copy( (string) ( $item['title'] ?? '' ) ),
				'link'  => get_permalink( $artist_id ),
			);
		}
	}

	return array_values(
		array_filter(
			$groups,
			function ( $group ) {
				return ! empty( $group['projects'] ) && count( $group['projects'] ) >= 3;
			}
		)
	);
}

/**
 * Build the curated artist sketch requested for service pages.
 *
 * @param int $service_id Service post ID.
 * @return array
 */
function handandvision_get_service_artist_showcase( $service_id ) {
	$configured_sections = handandvision_get_service_artist_sections_meta( $service_id );
	if ( empty( $configured_sections ) ) {
		$configured_sections = function_exists( 'get_field' ) ? get_field( 'service_artist_sections', $service_id ) : array();
	}
	$configured_sections = is_array( $configured_sections ) ? $configured_sections : array();
	$showcase            = array();

	foreach ( $configured_sections as $section ) {
		$artist_obj = $section['artist'] ?? null;
		$artist_id  = isset( $section['artist_id'] ) ? (int) $section['artist_id'] : 0;
		$artist_id  = $artist_id ? $artist_id : ( is_object( $artist_obj ) ? (int) $artist_obj->ID : (int) $artist_obj );
		if ( ! $artist_id ) {
			continue;
		}

		$artworks = isset( $section['artworks'] ) && is_array( $section['artworks'] ) ? $section['artworks'] : array();
		if ( empty( $artworks ) && ! empty( $section['artwork_ids'] ) && is_array( $section['artwork_ids'] ) ) {
			$artworks = array_map(
				function ( $attachment_id ) {
					$attachment_id = (int) $attachment_id;
					if ( ! $attachment_id ) {
						return array();
					}

					if ( wp_attachment_is( 'video', $attachment_id ) ) {
						return array(
							'id'     => $attachment_id,
							'video'  => wp_get_attachment_url( $attachment_id ),
							'poster' => wp_get_attachment_image_url( get_post_thumbnail_id( $attachment_id ), 'large' ),
							'title'  => wp_get_attachment_caption( $attachment_id ) ?: get_the_title( $attachment_id ),
						);
					}

					$full_url  = wp_get_attachment_image_url( $attachment_id, 'full' );
					$large_url = wp_get_attachment_image_url( $attachment_id, 'large' );

					return array(
						'id'      => $attachment_id,
						'url'     => $full_url,
						'alt'     => get_post_meta( $attachment_id, '_wp_attachment_image_alt', true ),
						'title'   => get_the_title( $attachment_id ),
						'caption' => wp_get_attachment_caption( $attachment_id ),
						'sizes'   => array(
							'large' => $large_url ? $large_url : $full_url,
						),
					);
				},
				$section['artwork_ids']
			);
		}
		$projects   = array();
		$categories = $section['artwork_categories'] ?? array();

		foreach ( $artworks as $image ) {
			if ( ! is_array( $image ) ) {
				continue;
			}
			$category = $categories[ $image['id'] ?? $image['ID'] ?? 0 ] ?? '';
			if ( ! empty( $image['video'] ) ) {
				$image['category'] = $category;
				$projects[] = $image;
				continue;
			}

			if ( empty( $image['url'] ) ) {
				continue;
			}

			$projects[] = array(
				'id'       => (int) ( $image['id'] ?? $image['ID'] ?? 0 ),
				'image'    => $image['sizes']['large'] ?? $image['url'],
				'full'     => $image['url'],
				'alt'      => $image['alt'] ?? get_the_title( $artist_id ),
				'title'    => handandvision_strip_dashes_from_copy( (string) ( $image['caption'] ?? ( $image['title'] ?? '' ) ) ),
				'link'     => get_permalink( $artist_id ),
				'category' => $category,
			);
		}

		$showcase[] = array(
			'id'          => $artist_id,
			'name'        => handandvision_strip_dashes_from_copy( get_the_title( $artist_id ) ),
			'home_gallery_image_id' => absint( $section['home_gallery_image_id'] ?? 0 ),
			'link'        => get_permalink( $artist_id ),
			'portrait'    => handandvision_get_service_artist_portrait_url( $artist_id ),
			'deeper_text' => handandvision_strip_dashes_from_copy( (string) ( $section['deeper_text'] ?? '' ) ),
			'projects'    => $projects,
		);
	}

	if ( ! empty( $showcase ) || 'art-gallery' === get_post_field( 'post_name', $service_id ) ) {
		return $showcase;
	}

	if ( ! handandvision_is_digital_art_service( $service_id ) ) {
		if ( ! handandvision_service_uses_artist_sections( $service_id ) ) {
			return array();
		}

		$fallback_artists = function_exists( 'get_field' ) ? get_field( 'service_related_artists', $service_id ) : array();
		$fallback_artists = is_array( $fallback_artists ) ? array_filter( $fallback_artists ) : array();

		if ( empty( $fallback_artists ) ) {
			$fallback_artists = get_posts(
				array(
					'post_type'              => 'artist',
					'posts_per_page'         => 2,
					'orderby'                => 'date',
					'order'                  => 'ASC',
					'post_status'            => 'publish',
					'no_found_rows'          => true,
					'update_post_term_cache' => false,
				)
			);
		}

		$fallback_showcase = array();

		foreach ( array_slice( $fallback_artists, 0, 12 ) as $artist ) {
			$artist_id = is_object( $artist ) ? (int) $artist->ID : (int) $artist;
			if ( ! $artist_id ) {
				continue;
			}

			$fallback_showcase[] = array(
				'id'          => $artist_id,
				'name'        => handandvision_strip_dashes_from_copy( get_the_title( $artist_id ) ),
				'link'        => get_permalink( $artist_id ),
				'portrait'    => handandvision_get_service_artist_portrait_url( $artist_id ),
				'deeper_text' => '',
				'projects'    => array(),
			);
		}

		return $fallback_showcase;
	}

	$artists = array(
		array(
			'name'  => 'Daniel Philosoph',
			'terms' => array( 'daniel philosoph', 'daniel philosof', 'דניאל פילוסוף' ),
		),
		array(
			'name'  => 'Noa Afriat',
			'terms' => array( 'noa afriat', 'noa efrati', 'נועה אפריאט', 'נועה אפרתי' ),
		),
	);

	foreach ( $artists as $index => $artist ) {
		$artist_id = handandvision_find_artist_id_by_terms( $artist['terms'] );
		$projects  = $artist_id ? handandvision_get_service_projects_for_artist( $service_id, $artist_id, 0 ) : array();

		$artists[ $index ]['id']       = $artist_id;
		$artists[ $index ]['link']     = $artist_id ? get_permalink( $artist_id ) : '';
		$artists[ $index ]['portrait'] = $artist_id ? handandvision_get_service_artist_portrait_url( $artist_id ) : '';
		$artists[ $index ]['deeper_text'] = '';
		$artists[ $index ]['projects'] = $projects;
	}

	return $artists;
}

/**
 * Backwards-compatible wrapper for the Digital Art showcase function name.
 *
 * @param int $service_id Service post ID.
 * @return array
 */
function handandvision_get_digital_art_artist_showcase( $service_id ) {
	return handandvision_get_service_artist_showcase( $service_id );
}

/**
 * Return artist sections saved by the custom service editor metabox.
 *
 * @param int $service_id Service post ID.
 * @return array
 */
function handandvision_get_service_artist_sections_meta( $service_id ) {
	$sections = get_post_meta( $service_id, '_hv_service_artist_sections', true );

	if ( ! is_array( $sections ) ) {
		return array();
	}

	return array_values(
		array_filter(
			$sections,
			function ( $section ) {
				if ( ! is_array( $section ) ) {
					return false;
				}

				$artist_id = isset( $section['artist_id'] ) ? (int) $section['artist_id'] : 0;
				$image_ids = isset( $section['artwork_ids'] ) && is_array( $section['artwork_ids'] ) ? array_filter( array_map( 'absint', $section['artwork_ids'] ) ) : array();

				return $artist_id || ! empty( $image_ids );
			}
		)
	);
}

/**
 * Find an artist by title or slug fragments.
 *
 * @param array $terms Search terms.
 * @return int
 */
function handandvision_find_artist_id_by_terms( $terms ) {
	$artist_posts = get_posts(
		array(
			'post_type'              => 'artist',
			'posts_per_page'         => 100,
			'orderby'                => 'date',
			'order'                  => 'ASC',
			'post_status'            => 'publish',
			'no_found_rows'          => true,
			'update_post_term_cache' => false,
		)
	);

	foreach ( $artist_posts as $artist ) {
		$key = mb_strtolower( get_the_title( $artist->ID ) . ' ' . str_replace( '-', ' ', get_post_field( 'post_name', $artist->ID ) ) );
		foreach ( $terms as $term ) {
			if ( false !== mb_strpos( $key, mb_strtolower( $term ) ) ) {
				return (int) $artist->ID;
			}
		}
	}

	return 0;
}

/**
 * Get the best portrait URL for a service artist block.
 *
 * @param int $artist_id Artist post ID.
 * @return string
 */
function handandvision_get_service_artist_portrait_url( $artist_id ) {
	$portrait_id = function_exists( 'handandvision_get_artist_portrait_id' ) ? handandvision_get_artist_portrait_id( $artist_id ) : 0;
	if ( $portrait_id ) {
		return (string) wp_get_attachment_image_url( $portrait_id, 'thumbnail' );
	}

	return (string) get_the_post_thumbnail_url( $artist_id, 'thumbnail' );
}

/**
 * Collect service-specific projects first, then artist gallery items.
 *
 * @param int $service_id Service post ID.
 * @param int $artist_id  Artist post ID.
 * @param int $limit      Maximum projects, or zero to include all service projects.
 * @param bool $include_artist_gallery Whether to fill gaps from the separate artist gallery.
 * @return array
 */
function handandvision_get_service_projects_for_artist( $service_id, $artist_id, $limit = 6, $include_artist_gallery = true ) {
	$projects     = array();
	$project_rows = function_exists( 'get_field' ) ? get_field( 'service_project_gallery', $service_id ) : array();
	$project_rows = is_array( $project_rows ) ? $project_rows : array();

	foreach ( $project_rows as $row ) {
		$artist_obj = $row['artist'] ?? null;
		$row_artist = is_object( $artist_obj ) ? (int) $artist_obj->ID : (int) $artist_obj;
		$image      = $row['image'] ?? null;

		if ( $row_artist !== (int) $artist_id || ! is_array( $image ) || empty( $image['url'] ) ) {
			continue;
		}

		$projects[] = array(
			'image' => $image['sizes']['large'] ?? $image['url'],
			'full'  => $image['url'],
			'alt'   => $image['alt'] ?? get_the_title( $artist_id ),
			'title' => handandvision_strip_dashes_from_copy( (string) ( $row['project_title'] ?? '' ) ),
			'link'  => get_permalink( $artist_id ),
		);
	}

	// Keep the existing small fallback from the artist's separate gallery.
	$fallback_size = $limit > 0 ? $limit : 6;
	if ( $include_artist_gallery && count( $projects ) < $fallback_size && function_exists( 'handandvision_get_artist_gallery_items' ) ) {
		$artist_gallery = handandvision_get_artist_gallery_items( $artist_id, $fallback_size );
		foreach ( $artist_gallery as $item ) {
			$image_url = isset( $item['image'] ) ? $item['image'] : ( $item['url'] ?? '' );
			if ( ! $image_url ) {
				continue;
			}

			$projects[] = array(
				'image' => $image_url,
				'full'  => ! empty( $item['image_id'] ) ? wp_get_attachment_image_url( (int) $item['image_id'], 'full' ) : $image_url,
				'alt'   => $item['alt'] ?? get_the_title( $artist_id ),
				'title' => handandvision_strip_dashes_from_copy( (string) ( $item['title'] ?? '' ) ),
				'link'  => get_permalink( $artist_id ),
			);

			if ( count( $projects ) >= $fallback_size ) {
				break;
			}
		}
	}

	return $limit > 0 ? array_slice( $projects, 0, $limit ) : $projects;
}

/**
 * Return normalized artist details for the service page.
 *
 * @param int $artist_id Artist post ID.
 * @return array
 */
function handandvision_get_service_artist_group_base( $artist_id ) {
	$portrait_id = function_exists( 'handandvision_get_artist_portrait_id' ) ? handandvision_get_artist_portrait_id( $artist_id ) : 0;
	$portrait    = $portrait_id ? wp_get_attachment_image_url( $portrait_id, 'thumbnail' ) : get_the_post_thumbnail_url( $artist_id, 'thumbnail' );
	$statement   = function_exists( 'get_field' ) ? get_field( 'artist_quote', $artist_id ) : '';
	if ( ! $statement && function_exists( 'get_field' ) ) {
		$statement = get_field( 'artist_discipline', $artist_id );
	}

	return array(
		'id'        => $artist_id,
		'name'      => handandvision_strip_dashes_from_copy( get_the_title( $artist_id ) ),
		'portrait'  => $portrait,
		'statement' => handandvision_strip_dashes_from_copy( (string) $statement ),
		'link'      => get_permalink( $artist_id ),
		'projects'  => array(),
	);
}
