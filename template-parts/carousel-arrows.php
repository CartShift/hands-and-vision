<?php
/**
 * Previous and next controls for the homepage carousels.
 *
 * @package HandAndVision
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>
<div class="hv-carousel-controls <?php echo esc_attr( $args['controls_class'] ); ?>">
    <button type="button" class="hv-carousel-arrow <?php echo esc_attr( $args['button_class'] . ' ' . $args['button_class'] . '--prev' ); ?>" aria-controls="<?php echo esc_attr( $args['track_id'] ); ?>" aria-label="<?php echo esc_attr( $args['previous_label'] ); ?>">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M15 18l-6-6 6-6"/></svg>
    </button>
    <button type="button" class="hv-carousel-arrow <?php echo esc_attr( $args['button_class'] . ' ' . $args['button_class'] . '--next' ); ?>" aria-controls="<?php echo esc_attr( $args['track_id'] ); ?>" aria-label="<?php echo esc_attr( $args['next_label'] ); ?>">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M9 18l6-6-6-6"/></svg>
    </button>
</div>
