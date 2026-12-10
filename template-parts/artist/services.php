<?php
/**
 * Service cards below an artist's biography.
 *
 * @package HandAndVision
 */

if ( ! defined( 'ABSPATH' ) ) {
    return;
}

$services  = $args['services'];
$is_hebrew = $args['is_hebrew'];
$artist    = $args['artist_name'];
$artist_id = $args['artist_id'];
$hebrew_labels = array(
    'live'       => 'אמנות לייב',
    'deco'       => 'מיצבים דקורטיביים',
    'digital'    => 'אמנות דיגיטלית ומיתוג',
    'immersive'  => 'אמנות חווייתית',
    'industrial' => 'אובייקטים אמנותיים ועיצוב תעשייתי',
);

$cards = array();
foreach ( $services as $service ) {
    $service_id = $service->ID;
    $title    = handandvision_get_service_display_title( $service_id, $is_hebrew );
    $title    = html_entity_decode( $title, ENT_QUOTES | ENT_HTML5, 'UTF-8' );
    $category = $is_hebrew && $args['is_kojo'] ? handandvision_get_service_category( $service_id ) : '';
    $service_url = add_query_arg( array( 'hv_artist' => $artist_id, 'lang' => $is_hebrew ? 'he' : 'en' ), get_permalink( $service_id ) );
    $cards[]  = array(
        'title' => $title,
        'label' => $hebrew_labels[ $category ] ?? preg_split( '/\s+[–—-]\s+/u', $title, 2 )[0],
        'cover' => handandvision_get_artist_service_cover( $service_id, $artist_id ),
        'url'   => $service_url . '#' . handandvision_get_service_artist_anchor( $artist_id ),
    );
}

if ( $args['show_gallery'] ) {
    $gallery_label = $is_hebrew ? 'גלריית אמנות' : 'Art Gallery';
    $gallery_items = $args['gallery_items'];
    $cards[]       = array(
        'title' => $gallery_label,
        'label' => $gallery_label,
        'cover' => $gallery_items[0]['url'] ?? '',
        'url'   => $gallery_items ? '#hv-artist-works' : '',
    );
}

$show_catalog = ! $cards;
if ( $show_catalog ) {
    $catalog_label = $is_hebrew ? 'לכל השירותים' : 'Browse all services';
    $cards[] = array(
        'title' => $catalog_label,
        'label' => $catalog_label,
        'cover' => '',
        'url'   => get_post_type_archive_link( 'service' ),
    );
}
?>
<section id="hv-artist-services" class="hv-section hv-artist-services<?php echo $show_catalog ? ' hv-artist-services--catalog' : ''; ?>" aria-labelledby="hv-artist-services-title" dir="<?php echo $is_hebrew ? 'rtl' : 'ltr'; ?>">
    <div class="hv-artist-services__inner">
        <header class="hv-artist-services__header">
            <h2 id="hv-artist-services-title" class="hv-headline-3">
                <?php if ( $is_hebrew ) : ?>
                    תחומי השירות של <bdi><?php echo esc_html( $artist ); ?></bdi>
                <?php else : ?>
                    <bdi><?php echo esc_html( $artist ); ?></bdi>’s Services
                <?php endif; ?>
            </h2>
        </header>
        <div class="hv-artist-services__rail">
            <div class="hv-artist-services__carousel swiper" id="hv-artist-services-track"<?php if ( $args['is_kojo'] && count( $cards ) > 3 ) : ?> data-hv-loop-services<?php endif; ?>>
                <div class="swiper-wrapper">
                    <?php foreach ( $cards as $card ) :
                        $tag = $card['url'] ? 'a' : 'div';
                        ?>
                        <article class="hv-artist-services__slide swiper-slide">
                            <<?php echo esc_html( $tag ); ?> class="hv-artist-services__card"<?php if ( $card['url'] ) : ?> href="<?php echo esc_url( $card['url'] ); ?>"<?php endif; ?><?php if ( $card['label'] !== $card['title'] ) : ?> title="<?php echo esc_attr( $card['title'] ); ?>"<?php endif; ?>>
                                <?php if ( ! $show_catalog ) : ?>
                                    <div class="hv-artist-services__image" aria-hidden="true">
                                        <?php if ( $card['cover'] ) : ?>
                                            <img src="<?php echo esc_url( $card['cover'] ); ?>" alt="" loading="lazy" decoding="async">
                                        <?php endif; ?>
                                    </div>
                                <?php endif; ?>
                                <h3 class="hv-artist-services__name"><bdi><?php echo esc_html( $card['label'] ); ?></bdi></h3>
                            </<?php echo esc_html( $tag ); ?>>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php if ( count( $cards ) > 1 ) : ?>
                <button type="button" class="hv-artist-services__arrow hv-artist-services__arrow--prev" aria-controls="hv-artist-services-track" aria-label="<?php echo $is_hebrew ? 'לתחום השירות הקודם' : 'Previous service'; ?>">
                    <span aria-hidden="true"><?php echo $is_hebrew ? '→' : '←'; ?></span>
                </button>
                <button type="button" class="hv-artist-services__arrow hv-artist-services__arrow--next" aria-controls="hv-artist-services-track" aria-label="<?php echo $is_hebrew ? 'לתחום השירות הבא' : 'Next service'; ?>">
                    <span aria-hidden="true"><?php echo $is_hebrew ? '←' : '→'; ?></span>
                </button>
            <?php endif; ?>
        </div>
    </div>
</section>
