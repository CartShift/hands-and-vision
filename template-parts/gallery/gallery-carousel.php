<?php
/**
 * Homepage gallery carousel section
 * Expects args['items']: array of { url, title, caption, id }
 *
 * @package HandAndVision
 */

if ( ! defined( 'ABSPATH' ) ) {
	return;
}
$items = isset( $args['items'] ) && is_array( $args['items'] ) ? $args['items'] : ( function_exists( 'handandvision_get_home_gallery_images' ) ? handandvision_get_home_gallery_images( (int) get_option( 'page_on_front' ) ?: get_the_ID() ) : array() );

if ( empty( $items ) ) {
	return;
}
?>
<section class="hv-section hv-section--dark hv-gallery-carousel-section hv-home-gallery" aria-labelledby="gallery-heading">
	<div class="hv-container">
		<header class="hv-section-header hv-text-center hv-animate hv-home-section-header hv-home-section-header--dark">
			<span class="hv-home-section-header__eyebrow hv-home-section-header__eyebrow--light">
				<span class="hv-home-section-header__label"><?php echo esc_html( handandvision_is_hebrew() ? 'מהאוסף' : 'From the Collection' ); ?></span>
			</span>
			<h2 id="gallery-heading" class="hv-headline-2 hv-text-white"><?php echo esc_html( handandvision_is_hebrew() ? 'גלריית אמנות' : 'Art Gallery' ); ?></h2>
		</header>
	</div>

	<div class="hv-gallery-carousel-bleed hv-carousel-bleed">
		<div id="hv-home-gallery-track" class="hv-gallery-carousel swiper">
		<?php get_template_part( 'template-parts/carousel-arrows', null, array(
			'track_id'       => 'hv-home-gallery-track',
			'controls_class' => 'hv-gallery-carousel__controls',
			'button_class'   => 'hv-gallery-carousel__btn',
			'previous_label' => handandvision_is_hebrew() ? 'לעבודה הקודמת' : 'Previous artwork',
			'next_label'     => handandvision_is_hebrew() ? 'לעבודה הבאה' : 'Next artwork',
		) ); ?>

		<div class="swiper-wrapper">
			<?php foreach ( $items as $i => $img ) :
				$title = $img['title'] ?? '';
				$caption = $img['caption'] ?? '';
				$data_caption = trim( $title . ' ' . $caption );
			?>
				<div class="hv-gallery-carousel__item swiper-slide" role="listitem">
					<a href="<?php echo esc_url( $img['url'] ); ?>" class="hv-lightbox hv-gallery-carousel__link" data-caption="<?php echo esc_attr( $data_caption ); ?>">
						<div class="hv-gallery-carousel__img-wrap">
							<?php
							if ( ! empty( $img['id'] ) ) {
								echo wp_get_attachment_image( $img['id'], 'medium_large', false, array( 'class' => 'hv-gallery-carousel__img', 'loading' => 'lazy' ) );
							} else {
								echo '<img src="' . esc_url( $img['url'] ) . '" alt="' . esc_attr( $title ) . '" class="hv-gallery-carousel__img" loading="lazy">';
							}
							?>
						</div>
						<div class="hv-gallery-carousel__info">
							<?php if ( $title ) : ?><h3 class="hv-gallery-carousel__title"><?php echo esc_html( $title ); ?></h3><?php endif; ?>
							<?php if ( $caption ) : ?><span class="hv-gallery-carousel__artist"><?php echo esc_html( $caption ); ?></span><?php endif; ?>
						</div>
					</a>
				</div>
			<?php endforeach; ?>
		</div>
		<div class="swiper-pagination"></div>
		</div>
	</div>

	<div class="hv-container hv-text-center hv-mt-12">
		<a href="<?php echo esc_url( handandvision_get_gallery_navigation_url() ); ?>" class="hv-btn hv-btn--outline-light"><?php echo esc_html( handandvision_is_hebrew() ? 'לגלריה המלאה' : 'Full Gallery' ); ?></a>
	</div>
</section>
