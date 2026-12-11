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

	$sections   = handandvision_get_service_artist_sections_meta( $post->ID );
	$categories = handandvision_get_service_work_categories( $post->ID, true );
	$is_art_gallery = 'art-gallery' === $post->post_name;
	$artists    = get_posts(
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
			<button type="button" class="button" aria-expanded="<?php echo $categories ? 'true' : 'false'; ?>" aria-controls="hv_service_artist_sections" data-hv-expand-gallery><?php echo esc_html( $categories ? 'חזרי לעורך השירות' : 'הרחיבי את אזור התמונות' ); ?></button>
		</div>
		<p class="hv-service-admin__intro">
			<?php echo esc_html( $categories ? 'לכל אמן יש חלק אחד עם כל הקטגוריות. לחצי על הקטגוריה שאליה תרצי להוסיף תמונות או סרטונים.' : 'בחרי אמן/ית והוסיפי תמונות וסרטונים.' ); ?>
		</p>

		<div class="hv-service-admin__sections" data-hv-service-artist-sections>
			<?php
			foreach ( $sections as $index => $section ) {
				handandvision_render_service_artist_section_row( (int) $index, $section, $artists, $categories, $is_art_gallery );
			}
			?>
		</div>

		<button type="button" class="button button-primary hv-service-admin__add" data-hv-add-artist-section>
			הוסף סקשן אמן
		</button>

		<script type="text/template" id="hv-service-artist-section-template">
			<?php handandvision_render_service_artist_section_row( '__index__', array(), $artists, $categories, $is_art_gallery ); ?>
		</script>
		<template id="hv-service-image-template">
			<?php handandvision_render_service_artist_image_slot( 0, 0, $categories ); ?>
		</template>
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
 * @param array      $categories Optional category labels.
 */
function handandvision_render_service_artist_section_row( $index, $section, $artists, $categories = array(), $is_art_gallery = false ) {
	$artist_id   = isset( $section['artist_id'] ) ? (int) $section['artist_id'] : 0;
	$artwork_ids = isset( $section['artwork_ids'] ) && is_array( $section['artwork_ids'] ) ? array_values( array_filter( array_map( 'absint', $section['artwork_ids'] ) ) ) : array();
	$deeper_text = isset( $section['deeper_text'] ) ? (string) $section['deeper_text'] : '';
	$artwork_categories = $section['artwork_categories'] ?? array();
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
		<?php
		handandvision_render_service_artist_cover_field( $index, 'cover_id', $section['cover_id'] ?? 0, 'תמונת הכרטיס בעמוד האמן', 'בחרי תמונת כרטיס', 'אפסי לתמונת השירות' );
		if ( $is_art_gallery ) {
			handandvision_render_service_artist_cover_field( $index, 'home_gallery_image_id', $section['home_gallery_image_id'] ?? 0, 'תמונה לקרוסלת גלריית האמנות בדף הבית', 'בחרי תמונה לדף הבית', 'הסירי את הבחירה' );
		}
		?>

		<?php if ( $categories ) : ?>
			<?php $counts = array_count_values( $artwork_categories ); ?>
			<input type="hidden" name="hv_service_artist_sections[<?php echo esc_attr( $index ); ?>][artwork_categories]" value="<?php echo esc_attr( wp_json_encode( $artwork_categories ) ); ?>" data-hv-gallery-categories>
			<div class="hv-service-admin-categories" role="group" aria-label="העלאת עבודות לפי קטגוריה">
				<?php foreach ( $categories as $key => $label ) : ?>
					<button type="button" class="button hv-service-admin-category" data-hv-add-gallery-images data-hv-upload-category="<?php echo esc_attr( $key ); ?>" data-hv-category-label="<?php echo esc_attr( $label ); ?>">
						<span><?php echo esc_html( $label ); ?></span>
						<span class="hv-service-admin-category__count" data-hv-category-count><?php echo esc_html( sprintf( 'עבודות: %d', $counts[ $key ] ?? 0 ) ); ?></span>
						<span class="hv-service-admin-category__action">הוסיפי תמונות או סרטונים</span>
					</button>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
		<p><button type="button" class="button" data-hv-add-gallery-images><?php echo esc_html( $categories ? 'הוסיפי ללא קטגוריה' : 'הוסיפי תמונות או סרטונים' ); ?></button></p>
		<input type="hidden" name="hv_service_artist_sections[<?php echo esc_attr( $index ); ?>][gallery_artwork_ids]" value="<?php echo esc_attr( implode( ',', $artwork_ids ) ); ?>" data-hv-gallery-image-ids>
		<div class="hv-service-admin-layout">
			<p>גררי תמונה או סרטון, או השתמשי בכפתורי הקדימי ואחרי. הסדר נקרא מימין לשמאל, שלוש עבודות בשורה.</p>
			<label>
				תצוגה מקדימה
				<select data-hv-gallery-preview>
					<option value="desktop">מחשב</option>
					<option value="mobile">נייד</option>
				</select>
			</label>
		</div>
		<p class="screen-reader-text" role="status" data-hv-gallery-status></p>
		<div class="hv-service-admin-artworks" role="group" aria-label="תמונות וסרטונים של האמן" data-hv-artworks data-hv-preview="desktop">
			<?php foreach ( $artwork_ids as $slot => $attachment_id ) : ?>
				<?php handandvision_render_service_artist_image_slot( $slot, $attachment_id, $categories, $artwork_categories[ $attachment_id ] ?? '' ); ?>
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
 * Render a single-image picker in an artist section.
 */
function handandvision_render_service_artist_cover_field( $index, $name, $image_id, $label, $choose_label, $remove_label ) {
	$image_id = absint( $image_id );
	$url      = $image_id ? wp_get_attachment_image_url( $image_id, 'medium' ) : '';
	?>
	<div class="hv-service-admin-field" data-hv-artist-cover data-hv-picker-title="<?php echo esc_attr( $label ); ?>">
		<span><?php echo esc_html( $label ); ?></span>
		<input type="hidden" name="hv_service_artist_sections[<?php echo esc_attr( $index ); ?>][<?php echo esc_attr( $name ); ?>]" value="<?php echo esc_attr( $image_id ); ?>" data-hv-artist-cover-id>
		<img class="hv-service-admin-cover-preview" alt="" data-hv-artist-cover-preview <?php if ( $url ) : ?>src="<?php echo esc_url( $url ); ?>"<?php else : ?>hidden<?php endif; ?>>
		<div>
			<button type="button" class="button" data-hv-select-artist-cover><?php echo esc_html( $choose_label ); ?></button>
			<button type="button" class="button-link-delete" data-hv-remove-artist-cover <?php disabled( ! $image_id ); ?>><?php echo esc_html( $remove_label ); ?></button>
		</div>
	</div>
	<?php
}

/**
 * Render one sortable artwork card in the service editor.
 *
 * @param int $slot Slot index.
 * @param int $attachment_id Attachment ID (zero for the card template).
 * @param array $categories Optional category labels.
 * @param string $category Saved category key.
 */
function handandvision_render_service_artist_image_slot( $slot, $attachment_id, $categories = array(), $category = '' ) {
	$is_video  = $attachment_id && wp_attachment_is( 'video', $attachment_id );
	$image_url = $attachment_id && ! $is_video ? wp_get_attachment_image_url( $attachment_id, 'medium' ) : '';
	?>
	<div class="hv-service-admin-image-slot <?php echo $attachment_id ? 'is-filled' : ''; ?>" data-hv-image-slot>
		<input type="hidden" value="<?php echo esc_attr( $attachment_id ); ?>" data-hv-image-id>
		<div class="hv-service-admin-image-slot__order">
			<span class="hv-service-admin-image-slot__handle" data-hv-drag-image>גררי <span data-hv-image-position><?php echo esc_html( $slot + 1 ); ?></span></span>
			<button type="button" class="button" data-hv-move-image="earlier">הקדימי</button>
			<button type="button" class="button" data-hv-move-image="later">אחרי</button>
		</div>
		<div class="hv-service-admin-image-slot__preview" data-hv-image-preview>
			<?php if ( $is_video ) : ?>
				<span><?php echo esc_html( 'סרטון · ' . get_the_title( $attachment_id ) ); ?></span>
			<?php elseif ( $image_url ) : ?>
				<img src="<?php echo esc_url( $image_url ); ?>" alt="" loading="lazy" draggable="false">
			<?php elseif ( $attachment_id ) : ?>
				<span>תמונה <?php echo esc_html( sprintf( '%02d', $slot + 1 ) ); ?></span>
			<?php endif; ?>
		</div>
		<?php if ( $categories ) : ?>
			<label class="hv-service-admin-field">
				<span>קטגוריית העבודה</span>
				<select data-hv-image-category><?php handandvision_render_service_category_options( $categories, $category ); ?></select>
			</label>
		<?php endif; ?>
		<div class="hv-service-admin-image-slot__actions">
			<button type="button" class="button" data-hv-select-image>החליפי</button>
			<button type="button" class="button-link-delete" data-hv-remove-image <?php disabled( ! $attachment_id ); ?>>הסירי</button>
		</div>
	</div>
	<?php
}

/** Render the available categories in the service gallery editor. */
function handandvision_render_service_category_options( array $categories, $current = '' ) {
	?>
	<option value="">ללא קטגוריה</option>
	<?php foreach ( $categories as $key => $label ) : ?>
		<option value="<?php echo esc_attr( $key ); ?>" <?php selected( $current, $key ); ?>><?php echo esc_html( $label ); ?></option>
	<?php endforeach; ?>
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
	$categories   = handandvision_get_service_work_categories( $post_id, true );
	$is_art_gallery = 'art-gallery' === get_post_field( 'post_name', $post_id );

	foreach ( $raw_sections as $raw_section ) {
		if ( ! is_array( $raw_section ) ) {
			continue;
		}

		$artist_id = isset( $raw_section['artist_id'] ) ? (int) $raw_section['artist_id'] : 0;
		$ids       = isset( $raw_section['artwork_ids'] ) && is_array( $raw_section['artwork_ids'] ) ? $raw_section['artwork_ids'] : array();
		if ( isset( $raw_section['gallery_artwork_ids'] ) && is_string( $raw_section['gallery_artwork_ids'] ) ) {
			$ids = explode( ',', $raw_section['gallery_artwork_ids'] );
		}
		$ids = array_values( array_filter( array_map( 'absint', $ids ) ) );

		if ( ! $artist_id && empty( $ids ) ) {
			continue;
		}

		$section = array(
			'artist_id'    => $artist_id,
			'artwork_ids'  => $ids,
			'deeper_text'  => isset( $raw_section['deeper_text'] ) ? sanitize_text_field( $raw_section['deeper_text'] ) : '',
		);
		$cover_id = absint( $raw_section['cover_id'] ?? 0 );
		if ( $cover_id && wp_attachment_is_image( $cover_id ) ) {
			$section['cover_id'] = $cover_id;
		}
		$home_image_id = absint( $raw_section['home_gallery_image_id'] ?? 0 );
		if ( $is_art_gallery && $artist_id && $home_image_id && wp_attachment_is_image( $home_image_id ) ) {
			$section['home_gallery_image_id'] = $home_image_id;
		}
		if ( $categories && isset( $raw_section['artwork_categories'] ) && is_string( $raw_section['artwork_categories'] ) ) {
			$submitted = (array) json_decode( $raw_section['artwork_categories'], true );
			$section['artwork_categories'] = array();
			foreach ( $ids as $id ) {
				$key = $submitted[ $id ] ?? '';
				if ( is_string( $key ) && isset( $categories[ $key ] ) ) {
					$section['artwork_categories'][ $id ] = $key;
				}
			}
		}
		$sections[] = $section;
	}

	if ( empty( $sections ) ) {
		delete_post_meta( $post_id, '_hv_service_artist_sections' );
		return;
	}

	update_post_meta( $post_id, '_hv_service_artist_sections', $sections );
}
add_action( 'save_post_service', 'handandvision_save_service_artist_sections' );
