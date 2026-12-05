<?php
/**
 * Admin metabox for service artist artwork sections.
 *
 * @package HandAndVision
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the service artist sections metabox.
 */
function handandvision_add_service_artist_sections_metabox() {
	add_meta_box(
		'hv_service_artist_sections',
		'עבודות לפי אמנים בעמוד השירות',
		'handandvision_render_service_artist_sections_metabox',
		'service',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes_service', 'handandvision_add_service_artist_sections_metabox' );

/**
 * Enqueue admin assets for the service artist sections editor.
 *
 * @param string $hook_suffix Current admin hook.
 */
function handandvision_enqueue_service_artist_sections_admin_assets( $hook_suffix ) {
	if ( ! in_array( $hook_suffix, array( 'post.php', 'post-new.php' ), true ) ) {
		return;
	}

	$screen = get_current_screen();
	if ( ! $screen || 'service' !== $screen->post_type ) {
		return;
	}

	wp_enqueue_media();
	wp_enqueue_style(
		'hv-service-artist-sections-admin',
		get_stylesheet_directory_uri() . '/assets/css/hv-service-artist-sections-admin.css',
		array(),
		(string) filemtime( get_stylesheet_directory() . '/assets/css/hv-service-artist-sections-admin.css' )
	);
	wp_enqueue_script(
		'hv-service-artist-sections-admin',
		get_stylesheet_directory_uri() . '/assets/js/hv-service-artist-sections-admin.js',
		array( 'jquery' ),
		(string) filemtime( get_stylesheet_directory() . '/assets/js/hv-service-artist-sections-admin.js' ),
		true
	);
}
add_action( 'admin_enqueue_scripts', 'handandvision_enqueue_service_artist_sections_admin_assets' );

/**
 * Render the metabox.
 *
 * @param WP_Post $post Current service post.
 */
function handandvision_render_service_artist_sections_metabox( $post ) {
	wp_nonce_field( 'hv_save_service_artist_sections', 'hv_service_artist_sections_nonce' );

	$sections       = handandvision_get_service_artist_sections_meta( $post->ID );
	$is_art_gallery = 'art-gallery' === $post->post_name;
	$artists        = get_posts(
		array(
			'post_type'              => 'artist',
			'posts_per_page'         => -1,
			'orderby'                => 'title',
			'order'                  => 'ASC',
			'post_status'            => 'publish',
			'no_found_rows'          => true,
			'update_post_term_cache' => false,
		)
	);
	if ( empty( $sections ) ) {
		$sections = handandvision_get_service_artist_sections_editor_defaults( $post->ID );
	}

	?>
	<div class="hv-service-admin" dir="rtl">
		<div class="hv-service-admin__toolbar">
			<button type="button" class="button" aria-expanded="false" aria-controls="hv_service_artist_sections" data-hv-expand-gallery>הרחיבי את אזור התמונות</button>
		</div>
		<p class="hv-service-admin__intro">
			<?php echo esc_html( $is_art_gallery ? 'בחרי אמן/ית והוסיפי תמונה אחת או כמה תמונות יחד.' : 'כאן מעלים את התמונות שמופיעות בעמוד השירות לפי הסקיצה: בוחרים אמן/ית, מוסיפים עד 6 יצירות, ואפשר להוסיף עוד סקשנים לאמנים נוספים.' ); ?>
		</p>

		<div class="hv-service-admin__sections" data-hv-service-artist-sections>
			<?php
			foreach ( $sections as $index => $section ) {
				handandvision_render_service_artist_section_row( (int) $index, $section, $artists, $is_art_gallery );
			}
			?>
		</div>

		<button type="button" class="button button-primary hv-service-admin__add" data-hv-add-artist-section>
			הוסף סקשן אמן
		</button>

		<script type="text/template" id="hv-service-artist-section-template">
			<?php handandvision_render_service_artist_section_row( '__index__', array(), $artists, $is_art_gallery ); ?>
		</script>
		<?php if ( $is_art_gallery ) : ?>
			<template id="hv-service-image-template">
				<?php handandvision_render_service_artist_image_slot( '', 0, 0, true ); ?>
			</template>
		<?php endif; ?>
	</div>
	<?php
}

/**
 * Return editor defaults that match the front-end fallback for configured services.
 *
 * @param int $service_id Service post ID.
 * @return array
 */
function handandvision_get_service_artist_sections_editor_defaults( $service_id ) {
	if ( ! function_exists( 'handandvision_service_uses_artist_sections' ) || ! handandvision_service_uses_artist_sections( $service_id ) ) {
		return array( array() );
	}

	if ( ! function_exists( 'handandvision_is_digital_art_service' ) || ! handandvision_is_digital_art_service( $service_id ) ) {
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

		$defaults = array();

		foreach ( array_slice( $fallback_artists, 0, 12 ) as $artist ) {
			$artist_id = is_object( $artist ) ? (int) $artist->ID : (int) $artist;
			if ( ! $artist_id ) {
				continue;
			}

			$defaults[] = array(
				'artist_id'   => $artist_id,
				'artwork_ids' => array(),
				'deeper_text' => '',
			);
		}

		return ! empty( $defaults ) ? $defaults : array( array() );
	}

	$defaults = array();
	$artists  = array(
		array( 'daniel philosoph', 'daniel philosof', 'דניאל פילוסוף' ),
		array( 'noa afriat', 'noa efrati', 'נועה אפריאט', 'נועה אפרתי' ),
	);

	foreach ( $artists as $terms ) {
		$artist_id = function_exists( 'handandvision_find_artist_id_by_terms' ) ? handandvision_find_artist_id_by_terms( $terms ) : 0;

		$defaults[] = array(
			'artist_id'   => $artist_id,
			'artwork_ids' => array(),
			'deeper_text' => '',
		);
	}

	return $defaults;
}

/**
 * Render one artist section row.
 *
 * @param int|string $index   Row index.
 * @param array      $section Saved section.
 * @param array      $artists Artist posts.
 * @param bool       $is_art_gallery Whether this section belongs to the Art Gallery.
 */
function handandvision_render_service_artist_section_row( $index, $section, $artists, $is_art_gallery ) {
	$artist_id   = isset( $section['artist_id'] ) ? (int) $section['artist_id'] : 0;
	$artwork_ids = isset( $section['artwork_ids'] ) && is_array( $section['artwork_ids'] ) ? $section['artwork_ids'] : array();
	$deeper_text = isset( $section['deeper_text'] ) ? (string) $section['deeper_text'] : '';
	?>
	<div class="hv-service-admin-section" data-hv-artist-section>
		<div class="hv-service-admin-section__header">
			<h3>סקשן אמן</h3>
			<div class="hv-service-admin-section__actions">
				<button type="button" class="button hv-service-admin-section__move" data-hv-move-artist-section="up">
					העלה למעלה
				</button>
				<button type="button" class="button hv-service-admin-section__move" data-hv-move-artist-section="down">
					הורד למטה
				</button>
				<button type="button" class="button-link-delete hv-service-admin-section__remove" data-hv-remove-artist-section>
					הסר סקשן
				</button>
			</div>
		</div>

		<label class="hv-service-admin-field">
			<span>בחרו אמן/ית</span>
			<select name="hv_service_artist_sections[<?php echo esc_attr( $index ); ?>][artist_id]">
				<option value="">בחרו אמן/ית</option>
				<?php foreach ( $artists as $artist ) : ?>
					<option value="<?php echo esc_attr( $artist->ID ); ?>" <?php selected( $artist_id, $artist->ID ); ?>>
						<?php echo esc_html( handandvision_strip_dashes_from_copy( get_the_title( $artist->ID ) ) ); ?>
					</option>
				<?php endforeach; ?>
			</select>
		</label>

		<?php if ( $is_art_gallery ) : ?>
			<p><button type="button" class="button" data-hv-add-gallery-images>הוסיפי תמונות</button></p>
			<input type="hidden" name="hv_service_artist_sections[<?php echo esc_attr( $index ); ?>][gallery_artwork_ids]" value="<?php echo esc_attr( implode( ',', $artwork_ids ) ); ?>" data-hv-gallery-image-ids>
		<?php endif; ?>
		<div class="hv-service-admin-layout">
			<p>גררי תמונה או השתמשי בכפתורי הקדימי ואחרי. הסדר נקרא מימין לשמאל, שלוש תמונות בשורה.</p>
			<label>
				תצוגה מקדימה
				<select data-hv-gallery-preview>
					<option value="desktop">מחשב</option>
					<option value="mobile">נייד</option>
				</select>
			</label>
		</div>
		<p class="screen-reader-text" role="status" data-hv-gallery-status></p>
		<div class="hv-service-admin-artworks" role="group" aria-label="תמונות לעבודות של האמן" data-hv-artworks data-hv-preview="desktop">
			<?php foreach ( $is_art_gallery ? $artwork_ids : array_pad( array_slice( $artwork_ids, 0, 6 ), 6, 0 ) as $slot => $attachment_id ) : ?>
				<?php handandvision_render_service_artist_image_slot( $index, $slot, (int) $attachment_id, $is_art_gallery ); ?>
			<?php endforeach; ?>
		</div>

		<label class="hv-service-admin-field">
			<span>טקסט Go deeper, אופציונלי</span>
			<input
				type="text"
				name="hv_service_artist_sections[<?php echo esc_attr( $index ); ?>][deeper_text]"
				value="<?php echo esc_attr( $deeper_text ); ?>"
				placeholder="Go deeper"
			>
		</label>
	</div>
	<?php
}

/**
 * Render one sortable artwork or empty slot in the service editor.
 *
 * @param int|string $index Section index.
 * @param int        $slot Slot index.
 * @param int        $attachment_id Attachment ID.
 * @param bool       $is_art_gallery Whether this section belongs to the Art Gallery.
 */
function handandvision_render_service_artist_image_slot( $index, $slot, $attachment_id, $is_art_gallery ) {
	$image_url = $attachment_id ? wp_get_attachment_image_url( $attachment_id, 'medium' ) : '';
	?>
	<div class="hv-service-admin-image-slot <?php echo $attachment_id ? 'is-filled' : ''; ?>" data-hv-image-slot>
		<input type="hidden"
			<?php if ( ! $is_art_gallery ) : ?>
				name="hv_service_artist_sections[<?php echo esc_attr( $index ); ?>][artwork_ids][<?php echo esc_attr( $slot ); ?>]"
			<?php endif; ?>
			value="<?php echo esc_attr( $attachment_id ); ?>" data-hv-image-id>
		<div class="hv-service-admin-image-slot__order" data-hv-image-order <?php if ( ! $attachment_id ) : ?>hidden<?php endif; ?>>
			<span class="hv-service-admin-image-slot__handle" data-hv-drag-image>גררי <span data-hv-image-position><?php echo esc_html( $slot + 1 ); ?></span></span>
			<button type="button" class="button" data-hv-move-image="earlier">הקדימי</button>
			<button type="button" class="button" data-hv-move-image="later">אחרי</button>
		</div>
		<div class="hv-service-admin-image-slot__preview" data-hv-image-preview>
			<?php if ( $image_url ) : ?>
				<img src="<?php echo esc_url( $image_url ); ?>" alt="" loading="lazy" draggable="false">
			<?php else : ?>
				<span>תמונה <?php echo esc_html( sprintf( '%02d', $slot + 1 ) ); ?></span>
			<?php endif; ?>
		</div>
		<div class="hv-service-admin-image-slot__actions">
			<button type="button" class="button" data-hv-select-image>בחרי תמונה</button>
			<button type="button" class="button-link-delete" data-hv-remove-image <?php disabled( ! $attachment_id ); ?>>הסירי</button>
		</div>
	</div>
	<?php
}

/**
 * Save the service artist sections.
 *
 * @param int $post_id Post ID.
 */
function handandvision_save_service_artist_sections( $post_id ) {
	if ( ! isset( $_POST['hv_service_artist_sections_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['hv_service_artist_sections_nonce'] ) ), 'hv_save_service_artist_sections' ) ) {
		return;
	}

	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$raw_sections = isset( $_POST['hv_service_artist_sections'] ) && is_array( $_POST['hv_service_artist_sections'] )
		? wp_unslash( $_POST['hv_service_artist_sections'] )
		: array();
	$sections     = array();
	$is_art_gallery = 'art-gallery' === get_post_field( 'post_name', $post_id );

	foreach ( $raw_sections as $raw_section ) {
		if ( ! is_array( $raw_section ) ) {
			continue;
		}

		$artist_id = isset( $raw_section['artist_id'] ) ? (int) $raw_section['artist_id'] : 0;
		$ids       = isset( $raw_section['artwork_ids'] ) && is_array( $raw_section['artwork_ids'] ) ? $raw_section['artwork_ids'] : array();
		if ( $is_art_gallery && isset( $raw_section['gallery_artwork_ids'] ) && is_string( $raw_section['gallery_artwork_ids'] ) ) {
			$ids = explode( ',', $raw_section['gallery_artwork_ids'] );
		}
		$ids = array_values( array_filter( array_map( 'absint', $ids ) ) );
		if ( ! $is_art_gallery ) {
			$ids = array_slice( $ids, 0, 6 );
		}

		if ( ! $artist_id && empty( $ids ) ) {
			continue;
		}

		$sections[] = array(
			'artist_id'    => $artist_id,
			'artwork_ids'  => $ids,
			'deeper_text'  => isset( $raw_section['deeper_text'] ) ? sanitize_text_field( $raw_section['deeper_text'] ) : '',
		);
	}

	if ( empty( $sections ) ) {
		delete_post_meta( $post_id, '_hv_service_artist_sections' );
		return;
	}

	update_post_meta( $post_id, '_hv_service_artist_sections', $sections );
}
add_action( 'save_post_service', 'handandvision_save_service_artist_sections' );
