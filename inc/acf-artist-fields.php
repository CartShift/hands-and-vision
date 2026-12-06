<?php
/**
 * ACF Field Group Configuration for Artists
 *
 * This file registers ACF fields for the Artist post type.
 * Labels and instructions in Hebrew.
 *
 * @package HandAndVision
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Register ACF Field Groups for Artists
 */
function handandvision_register_acf_artist_fields() {
    if ( ! function_exists( 'acf_add_local_field_group' ) ) {
        return;
    }

    $artist_location = array(
        array(
            array(
                'param' => 'post_type',
                'operator' => '==',
                'value' => 'artist',
            ),
        ),
    );

    $english_biography = array();
    if ( ! function_exists( 'pll_get_post' ) ) {
        $english_biography = array(
            array(
                'key' => 'field_artist_biography_tab',
                'label' => 'עברית / שפת המקור',
                'type' => 'tab',
            ),
            array(
                'key' => 'field_artist_biography_en_tab',
                'label' => 'English',
                'type' => 'tab',
            ),
            array(
                'key' => 'field_artist_short_biography_en',
                'label' => 'Short Biography',
                'name' => 'artist_short_biography_en',
                'type' => 'textarea',
                'rows' => 5,
            ),
            array(
                'key' => 'field_artist_full_autobiography_en',
                'label' => 'Full Autobiography',
                'name' => 'artist_full_autobiography_en',
                'type' => 'wysiwyg',
                'toolbar' => 'basic',
                'media_upload' => 0,
            ),
        );
    }

    acf_add_local_field_group( array(
        'key' => 'group_artist_biographies',
        'title' => 'ביוגרפיות האמן',
        'fields' => array_merge( array_slice( $english_biography, 0, 1 ), array(
            array(
                'key' => 'field_artist_short_biography',
                'label' => 'ביוגרפיה קצרה',
                'name' => 'artist_short_biography',
                'type' => 'textarea',
                'rows' => 5,
                'instructions' => 'הטקסט שמופיע מיד מתחת לשם ולתמונת האמן.',
            ),
            array(
                'key' => 'field_artist_full_autobiography',
                'label' => 'אוטוביוגרפיה מלאה',
                'name' => 'artist_full_autobiography',
                'type' => 'wysiwyg',
                'toolbar' => 'basic',
                'media_upload' => 0,
                'instructions' => 'הטקסט שיופיע בלחיצה על Go deeper. אפשר להוסיף כותרות ופסקאות בעורך.',
            ),
        ), array_slice( $english_biography, 1 ) ),
        'location' => $artist_location,
        'menu_order' => 0,
        'position' => 'acf_after_title',
        'style' => 'default',
        'label_placement' => 'top',
        'instruction_placement' => 'label',
    ) );

    acf_add_local_field_group( array(
        'key' => 'group_artist_services',
        'title' => 'תחומי השירות של האמן',
        'fields' => array(
            array(
                'key' => 'field_artist_services',
                'label' => 'שירותים להצגה בעמוד האמן',
                'name' => 'artist_services',
                'type' => 'relationship',
                'post_type' => array( 'service' ),
                'post_status' => array( 'publish' ),
                'filters' => array( 'search' ),
                'return_format' => 'id',
                'instructions' => 'בחרו את השירותים שהאמן מציע וגררו אותם לפי סדר ההצגה. כשאין בחירה ידנית, יוצגו השירותים שהאמן או עבודותיו משויכים אליהם.',
            ),
            array(
                'key' => 'field_artist_service_gallery',
                'label' => 'הצגת כרטיס גלריית אמנות',
                'name' => 'artist_service_gallery',
                'type' => 'true_false',
                'ui' => 1,
            ),
        ),
        'location' => $artist_location,
        'menu_order' => 1,
        'position' => 'acf_after_title',
    ) );

    acf_add_local_field_group( array(
        'key' => 'group_artist_fields',
        'title' => 'פרטי האמן',
        'fields' => array(
            // Portrait Tab - לשונית דיוקן
            array(
                'key' => 'field_artist_portrait_tab',
                'label' => 'דיוקן',
                'name' => '',
                'type' => 'tab',
            ),
            array(
                'key' => 'field_artist_portrait',
                'label' => 'תמונת דיוקן',
                'name' => 'artist_portrait',
                'type' => 'image',
                'return_format' => 'array',
                'preview_size' => 'medium',
                'instructions' => 'תמונת דיוקן מרובעת. מומלץ: 600x600 פיקסלים או יותר.',
            ),
            array(
                'key' => 'field_artist_logo',
                'label' => 'לוגו האמן',
                'name' => 'artist_logo',
                'type' => 'image',
                'return_format' => 'id',
                'preview_size' => 'medium',
                'instructions' => 'הלוגו יוצג בקטן ובמרכז מתחת לשם האמן. מומלץ לבחור תמונה עם רקע שקוף.',
            ),
            array(
                'key' => 'field_artist_video',
                'label' => 'וידאו דיוקן (אופציונלי)',
                'name' => 'artist_video',
                'type' => 'url',
                'instructions' => 'קישור לוידאו (MP4) שיוצג במקום תמונת הדיוקן בעמוד האמן. השאירו ריק אם אין.',
            ),
            array(
                'key' => 'field_artist_biography',
                'label' => 'ביוגרפיה קודמת',
                'name' => 'artist_biography',
                'type' => 'wysiwyg',
                'toolbar' => 'basic',
                'media_upload' => 0,
                'instructions' => 'הביוגרפיה הקיימת משמשת כגיבוי כשאין ביוגרפיה קצרה, וגם למטא־נתונים של העמוד.',
            ),

            // Social Links Tab - לשונית קישורים חברתיים
            array(
                'key' => 'field_artist_social_tab',
                'label' => 'קישורים לרשתות חברתיות',
                'name' => '',
                'type' => 'tab',
            ),
            array(
                'key' => 'field_artist_instagram',
                'label' => 'קישור לאינסטגרם',
                'name' => 'artist_instagram',
                'type' => 'url',
                'placeholder' => 'https://instagram.com/username',
            ),
            array(
                'key' => 'field_artist_facebook',
                'label' => 'קישור לפייסבוק',
                'name' => 'artist_facebook',
                'type' => 'url',
                'placeholder' => 'https://facebook.com/username',
            ),
            array(
                'key' => 'field_artist_website',
                'label' => 'אתר אישי',
                'name' => 'artist_website',
                'type' => 'url',
                'placeholder' => 'https://example.com',
            ),

            // Gallery Tab - לשונית גלריה
            array(
                'key' => 'field_artist_gallery_tab',
                'label' => 'גלריית האמן',
                'name' => '',
                'type' => 'tab',
            ),
            array(
                'key' => 'field_artist_gallery',
                'label' => 'תמונות גלריה',
                'name' => 'artist_gallery',
                'type' => 'gallery',
                'return_format' => 'array',
                'preview_size' => 'medium',
                'insert' => 'append',
                'instructions' => 'תמונות גלריה לא מסחריות של עבודות האמן. גרור כדי לסדר מחדש.',
            ),
        ),
        'location' => $artist_location,
        'menu_order' => 0,
        'position' => 'normal',
        'style' => 'default',
        'label_placement' => 'top',
        'instruction_placement' => 'label',
    ) );
}
add_action( 'acf/init', 'handandvision_register_acf_artist_fields' );

/**
 * Show the current services in the relationship editor before its first save.
 */
function handandvision_load_artist_services( $value, $post_id ) {
    if ( null !== $value || ! is_numeric( $post_id ) || 'artist' !== get_post_type( $post_id ) ) {
        return $value;
    }

    return wp_list_pluck( handandvision_get_artist_services( (int) $post_id ), 'ID' );
}
add_filter( 'acf/load_value/name=artist_services', 'handandvision_load_artist_services', 10, 2 );

function handandvision_load_artist_service_gallery( $value, $post_id ) {
    if ( ! is_numeric( $post_id ) || 'artist' !== get_post_type( $post_id ) ) {
        return $value;
    }

    foreach ( handandvision_get_artist_translation_ids( (int) $post_id ) as $translation_id ) {
        if ( metadata_exists( 'post', $translation_id, 'artist_service_gallery' ) ) {
            return (int) get_post_meta( $translation_id, 'artist_service_gallery', true );
        }
    }

    return (int) handandvision_is_kojo_artist( (int) $post_id );
}
add_filter( 'acf/load_value/name=artist_service_gallery', 'handandvision_load_artist_service_gallery', 10, 2 );

/**
 * Resolve the best available portrait image ID for an artist.
 * Priority: Featured Image -> artist_portrait -> artist_image -> profile_image.
 * Uses the postmeta cache so repeated calls in a loop don't trigger N+1 queries.
 *
 * @param int $artist_id Artist post ID.
 * @return int Attachment ID, or 0 if none found.
 */
function handandvision_get_artist_portrait_id( $artist_id ) {
    $artist_id = (int) $artist_id;
    if ( ! $artist_id ) {
        return 0;
    }

    $img_id = (int) get_post_thumbnail_id( $artist_id );
    if ( $img_id ) {
        return $img_id;
    }

    foreach ( array( 'artist_portrait', 'artist_image', 'profile_image' ) as $field ) {
        $raw = get_field( $field, $artist_id );
        if ( is_array( $raw ) && ! empty( $raw['ID'] ) ) {
            return (int) $raw['ID'];
        }
        if ( is_numeric( $raw ) && (int) $raw > 0 ) {
            return (int) $raw;
        }
    }

    return 0;
}
