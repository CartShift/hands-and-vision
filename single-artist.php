<?php
/**
 * Single Template: Artist
 *
 * @package HandAndVision
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();

$artist_id   = get_the_ID();
$is_hebrew   = function_exists( 'handandvision_is_hebrew' ) ? handandvision_is_hebrew() : ( get_locale() === 'he_IL' );
$artist_name = get_the_title();

$artist_logo = '';
foreach ( handandvision_get_artist_translation_ids( $artist_id ) as $translation_id ) {
    $logo_id = absint( get_post_meta( $translation_id, 'artist_logo', true ) );
    if ( ! $logo_id ) {
        continue;
    }

    $artist_logo = wp_get_attachment_image( $logo_id, 'medium', false, array(
        'class' => 'hv-artist-cinema-hero__logo',
        'alt'   => '',
    ) );
    if ( $artist_logo ) {
        break;
    }
}

$portrait     = get_field( 'artist_portrait', $artist_id );
$portrait_url = ( is_array( $portrait ) && isset( $portrait['url'] ) ) ? $portrait['url'] : get_the_post_thumbnail_url( $artist_id, 'full' );
$has_portrait = ! empty( $portrait_url );
$video_url    = get_field( 'artist_video', $artist_id );

$biography_language = function_exists( 'pll_get_post_language' ) ? pll_get_post_language( $artist_id ) : false;
$biography_language = $biography_language ?: strtok( get_locale(), '_-' );
$current_language = handandvision_get_current_language();
$show_localized_bio = $biography_language === $current_language;
$use_english_fields = ! $show_localized_bio && 'en' === $current_language && ! function_exists( 'pll_get_post' );

$short_bio_field = $use_english_fields ? 'field_artist_short_biography_en' : 'artist_short_biography';
$short_bio = $show_localized_bio || $use_english_fields ? (string) get_field( $short_bio_field, $artist_id, false ) : '';
$has_short_bio = '' !== trim( $short_bio );
if ( $has_short_bio ) {
	$name_line = '/\A(' . preg_quote( $artist_name, '/' ) . ')\R(?!\R)/u';
	$short_bio = wpautop( esc_html( preg_replace( $name_line, '$1' . "\n\n", $short_bio ) ), false );
}

$full_bio_field = $use_english_fields ? 'field_artist_full_autobiography_en' : 'artist_full_autobiography';
$full_bio_raw = $show_localized_bio || $use_english_fields ? (string) get_field( $full_bio_field, $artist_id, false ) : '';
if ( trim( $full_bio_raw ) === wp_strip_all_tags( $full_bio_raw ) ) {
	// Plain-text sources often use a single newline between paragraphs as well as within them.
	$full_bio_raw = preg_replace( '/\A([^\r\n]{1,56})\R(?=[^\r\n]{1,64}\R\R)/u', '$1' . "\n\n", $full_bio_raw );
	$full_bio_raw = preg_replace( '/([.!?…]["״”’]?)\R(?=[^\s])/u', '$1' . "\n\n", $full_bio_raw );
	$full_bio_raw = preg_replace( '/(^|\R\R)([^\r\n.!?…]{1,64})\R(?=[^\r\n]{65})/u', '$1$2' . "\n\n", $full_bio_raw );
}
$full_bio = wp_kses_post( wpautop( $full_bio_raw, false ) );
// Discard blank spacer paragraphs pasted from the editor. The stylesheet controls chapter spacing.
$full_bio = preg_replace( '~<p\b[^>]*>(?:[\s\x{00A0}]|&nbsp;|&#160;|&#x0*a0;|<br\s*/?>)*</p>~iu', '', $full_bio );
$has_full_bio = 1 === preg_match( '/[^\s\p{Z}]/u', html_entity_decode( wp_strip_all_tags( $full_bio ), ENT_QUOTES | ENT_HTML5, 'UTF-8' ) );

$legacy_bio = get_field( 'artist_biography', $artist_id ) ?: get_field( 'artist_bio', $artist_id ) ?: '';
$legacy_bio = wp_kses_post( wpautop( (string) $legacy_bio ) );
$legacy_bio_text = trim( wp_strip_all_tags( $legacy_bio ) );
$has_legacy_bio = 1 === preg_match( '/[^\s\p{Z}]/u', html_entity_decode( $legacy_bio_text, ENT_QUOTES | ENT_HTML5, 'UTF-8' ) );
$bio_excerpt = ! $has_short_bio && $has_legacy_bio ? wp_trim_words( $legacy_bio_text, 22, '…' ) : '';

$social_raw = get_field( 'artist_social', $artist_id );
if ( empty( $social_raw ) || ! is_array( $social_raw ) ) {
	$social_raw = array(
		'instagram' => get_field( 'artist_instagram', $artist_id ) ?: '',
		'facebook'  => get_field( 'artist_facebook', $artist_id ) ?: '',
		'website'   => get_field( 'artist_website', $artist_id ) ?: '',
	);
}
$social_links = array_filter( $social_raw, function ( $url ) { return is_string( $url ) && $url !== ''; } );
$has_statement = $has_short_bio || $has_full_bio || $has_legacy_bio || ! empty( $social_links );

$artist_gallery_items = handandvision_get_artist_gallery_items( $artist_id );
$projects_count       = is_array( $artist_gallery_items ) ? count( $artist_gallery_items ) : 0;
$artist_services      = handandvision_get_artist_services( $artist_id );
$is_kojo              = handandvision_is_kojo_artist( $artist_id );
$show_service_gallery = ! empty( $artist_gallery_items )
    && ! in_array( 'art-gallery', wp_list_pluck( $artist_services, 'post_name' ), true )
    && (bool) get_field( 'field_artist_service_gallery', $artist_id );

$archive_url     = get_post_type_archive_link( 'artist' );
$initial_letter  = function_exists( 'mb_substr' ) ? mb_substr( $artist_name, 0, 1, 'UTF-8' ) : substr( $artist_name, 0, 1 );

$social_label = array(
	'instagram' => $is_hebrew ? 'אינסטגרם' : 'Instagram',
	'facebook'  => $is_hebrew ? 'פייסבוק'  : 'Facebook',
	'website'   => $is_hebrew ? 'אתר'       : 'Website',
);
?>

<main id="primary" class="hv-single-artist-premium hv-single-artist-v2 hv-artist-editorial">

	<?php
    $hero_modifier = '';
    if ( ! $video_url && ! $has_portrait ) {
        $hero_modifier = ' hv-artist-cinema-hero--text';
    } else {
        $hero_modifier = ' hv-artist-cinema-hero--split';
        if ( ! $video_url ) {
            $hero_modifier .= ' hv-artist-cinema-hero--portrait';
        }
    }
	?>
	<section class="hv-artist-cinema-hero<?php echo esc_attr( $hero_modifier ); ?>" aria-labelledby="hv-artist-cinema-name">
		<div class="hv-artist-cinema-hero__media">
			<?php if ( $video_url ) : ?>
				<video class="hv-artist-cinema-hero__visual" autoplay muted loop playsinline<?php if ( $has_portrait ) : ?> poster="<?php echo esc_url( $portrait_url ); ?>"<?php endif; ?>>
					<source src="<?php echo esc_url( $video_url ); ?>" type="video/mp4">
				</video>
			<?php elseif ( $has_portrait ) : ?>
				<img src="<?php echo esc_url( $portrait_url ); ?>" alt="<?php echo esc_attr( $artist_name ); ?>" class="hv-artist-cinema-hero__visual">
			<?php else : ?>
				<div class="hv-artist-cinema-hero__monogram" aria-hidden="true"><span><?php echo esc_html( mb_strtoupper( $initial_letter ) ); ?></span></div>
			<?php endif; ?>
			<div class="hv-artist-cinema-hero__scrim" aria-hidden="true"></div>
		</div>

		<div class="hv-artist-cinema-hero__inner hv-container">
			<?php if ( $archive_url ) : ?>
				<a href="<?php echo esc_url( $archive_url ); ?>" class="hv-artist-cinema-hero__back">
					<span class="hv-artist-cinema-hero__back-arrow" aria-hidden="true"><?php echo $is_hebrew ? '→' : '←'; ?></span>
					<span><?php echo $is_hebrew ? 'כל האמנים' : 'All Artists'; ?></span>
				</a>
			<?php endif; ?>

			<div class="hv-artist-cinema-hero__caption">
				<h1 id="hv-artist-cinema-name" class="hv-artist-cinema-hero__name"><?php echo esc_html( $artist_name ); ?></h1>
				<?php if ( $artist_logo ) : ?>
					<?php echo $artist_logo; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Generated by wp_get_attachment_image(). ?>
				<?php endif; ?>
				<?php if ( $bio_excerpt ) : ?>
					<p class="hv-artist-cinema-hero__tagline"><?php echo esc_html( $bio_excerpt ); ?></p>
				<?php endif; ?>

				<div class="hv-artist-cinema-hero__meta">
					<?php if ( $projects_count ) : ?>
						<span class="hv-artist-cinema-hero__meta-item">
							<span class="hv-artist-cinema-hero__meta-num"><?php echo esc_html( str_pad( (string) $projects_count, 2, '0', STR_PAD_LEFT ) ); ?></span>
							<span class="hv-artist-cinema-hero__meta-label"><?php echo $is_hebrew ? 'עבודות' : 'Works'; ?></span>
						</span>
					<?php endif; ?>
					<?php if ( ! empty( $social_links ) ) : ?>
						<span class="hv-artist-cinema-hero__meta-divider" aria-hidden="true"></span>
						<span class="hv-artist-cinema-hero__socials">
							<?php foreach ( $social_links as $platform => $url ) : ?>
								<a href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener" class="hv-artist-cinema-hero__social"><?php echo esc_html( $social_label[ $platform ] ?? ucfirst( (string) $platform ) ); ?></a>
							<?php endforeach; ?>
						</span>
					<?php endif; ?>
				</div>
			</div>

			<?php $scroll_target = $has_statement ? '#hv-artist-bio' : '#hv-artist-services'; ?>
			<a href="<?php echo esc_attr( $scroll_target ); ?>" class="hv-artist-cinema-hero__scroll" aria-label="<?php echo esc_attr( $is_hebrew ? 'גלול לתוכן' : 'Scroll to content' ); ?>">
				<span class="hv-artist-cinema-hero__scroll-line" aria-hidden="true"></span>
				<span class="hv-artist-cinema-hero__scroll-text"><?php echo $is_hebrew ? 'גלול' : 'Scroll'; ?></span>
			</a>
		</div>
	</section>

	<?php if ( $has_statement ) : ?>
	<section id="hv-artist-bio" class="hv-section hv-artist-statement" aria-label="<?php echo esc_attr( $is_hebrew ? 'על האמן' : 'About the artist' ); ?>">
		<div class="hv-container">
			<div class="hv-artist-statement__body">
				<?php if ( $has_short_bio ) : ?>
					<div class="hv-artist-statement__prose hv-artist-statement__short"><?php echo $short_bio; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Text escaped before paragraph formatting. ?></div>
				<?php elseif ( $has_legacy_bio ) : ?>
					<div class="hv-artist-statement__prose"><?php echo $legacy_bio; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Sanitized above with wp_kses_post(). ?></div>
				<?php endif; ?>

				<?php if ( $has_full_bio ) : ?>
					<details class="hv-artist-statement__details">
						<summary class="hv-artist-statement__toggle"><span lang="en">go deeper</span></summary>
						<div class="hv-artist-statement__prose hv-artist-statement__full"><?php echo $full_bio; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Sanitized above with wp_kses_post(). ?></div>
					</details>
				<?php endif; ?>

				<?php if ( ! empty( $social_links ) ) : ?>
					<div class="hv-artist-statement__socials">
						<span class="hv-artist-statement__socials-label"><?php echo $is_hebrew ? 'עקבו' : 'Follow'; ?></span>
						<?php foreach ( $social_links as $platform => $url ) : ?>
							<a href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener" class="hv-artist-statement__social-link"><?php echo esc_html( $social_label[ $platform ] ?? ucfirst( (string) $platform ) ); ?></a>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</section>
	<?php endif; ?>

	<?php
	get_template_part( 'template-parts/artist/services', null, array(
		'services'     => $artist_services,
		'artist_id'    => $artist_id,
		'is_hebrew'    => $is_hebrew,
		'is_kojo'      => $is_kojo,
		'artist_name'  => $is_kojo ? 'Kojo' : $artist_name,
		'show_gallery' => $show_service_gallery,
		'gallery_items' => $artist_gallery_items,
	) );
	?>

	<?php if ( ! empty( $artist_gallery_items ) ) : ?>
	<section id="hv-artist-works" class="hv-section hv-artist-projects-carousel-section hv-artist-projects-editorial">
		<div class="hv-container">
			<header class="hv-section-header hv-artist-section-header">
				<h2 class="hv-headline-3 hv-artist-section-header__title"><?php echo $is_hebrew ? 'עבודות נבחרות' : 'Selected Works'; ?></h2>
				<?php
				if ( $is_hebrew ) {
					$count_label = ( 1 === $projects_count ) ? 'עבודה אחת' : sprintf( '%d עבודות', $projects_count );
				} else {
					$count_label = sprintf( _n( '%d work', '%d works', $projects_count, 'astra' ), $projects_count );
				}
				?>
				<span class="hv-artist-section-header__count"><?php echo esc_html( $count_label ); ?></span>
			</header>
		</div>
		<div class="hv-artist-projects-carousel-bleed hv-carousel-bleed">
			<div class="hv-artist-projects-carousel swiper">
				<div class="swiper-wrapper">
					<?php $i = 0; foreach ( $artist_gallery_items as $item ) : $i++; ?>
						<article class="swiper-slide hv-artist-project-slide">
							<a href="<?php echo esc_url( $item['url'] ); ?>" class="hv-artist-project-slide__link hv-lightbox" data-gallery="artist-gallery" data-caption="<?php echo esc_attr( $item['caption'] ?: $item['title'] ); ?>">
								<div class="hv-artist-project-slide__media">
									<img src="<?php echo esc_url( $item['url'] ); ?>" alt="<?php echo esc_attr( $item['caption'] ?: $item['title'] ); ?>" loading="lazy">
									<span class="hv-artist-project-slide__index" aria-hidden="true"><?php echo esc_html( str_pad( (string) $i, 2, '0', STR_PAD_LEFT ) ); ?></span>
								</div>
								<?php if ( ! empty( $item['caption'] ) || ! empty( $item['title'] ) ) : ?>
									<p class="hv-artist-project-slide__caption"><?php echo esc_html( $item['caption'] ?: $item['title'] ); ?></p>
								<?php endif; ?>
							</a>
						</article>
					<?php endforeach; ?>
				</div>
				<div class="swiper-pagination"></div>
			</div>
		</div>
	</section>
	<?php endif; ?>

</main>

<?php get_footer(); ?>
