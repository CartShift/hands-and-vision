<?php
/** Bilingual homepage community signup. */

if ( ! defined( 'ABSPATH' ) ) {
    return;
}

$is_hebrew = handandvision_is_hebrew();
$status    = isset( $_GET['hv_community'] ) && is_string( $_GET['hv_community'] ) ? sanitize_key( wp_unslash( $_GET['hv_community'] ) ) : '';
$messages  = array(
    'success' => $is_hebrew ? 'תודה שהצטרפת! נתראה במייל ובאירוע הבא.' : 'Thanks for joining! See you in your inbox and at our next event.',
    'invalid' => $is_hebrew ? 'הזינו כתובת מייל תקינה ונסו שוב.' : 'Enter a valid email address and try again.',
    'retry'   => $is_hebrew ? 'לא הצלחנו לשמור את ההרשמה. נסו שוב בעוד רגע.' : 'We couldn’t save your signup. Please try again in a moment.',
);
$privacy_url = get_privacy_policy_url();
?>
<section id="community-signup" class="hv-section hv-home-community" aria-labelledby="community-heading">
    <div class="hv-container hv-text-center">
        <h2 id="community-heading" class="hv-headline-2"><?php if ( $is_hebrew ) : ?>הצטרפו לקהילה של <bdi dir="ltr">Hands and Vision</bdi><?php else : ?>Join the Hands and Vision Community<?php endif; ?></h2>
        <p class="hv-home-community__copy" id="community-description"><?php echo esc_html( $is_hebrew ? 'קבלו למייל הזמנות לתערוכות ולאירועי אמנות, הכירו את האמנים שלנו וקבלו הצצה לעבודות חדשות ולמה שקורה מאחורי הקלעים.' : 'Get invitations to exhibitions and art events in your inbox, get to know our artists, and be among the first to see new work and go behind the scenes.' ); ?></p>

        <?php if ( isset( $messages[ $status ] ) ) : ?>
            <p class="hv-home-community__message" role="<?php echo 'success' === $status ? 'status' : 'alert'; ?>"><?php echo esc_html( $messages[ $status ] ); ?></p>
        <?php endif; ?>

        <?php if ( 'success' !== $status ) : ?>
            <form class="hv-home-community__form" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post" aria-describedby="community-description">
                <input type="hidden" name="action" value="hv_community_signup">
                <input type="hidden" name="community_language" value="<?php echo $is_hebrew ? 'he' : 'en'; ?>">
                <?php wp_nonce_field( 'hv_community_signup', 'hv_community_nonce', false ); ?>
                <div class="hv-home-community__trap" aria-hidden="true">
                    <input type="text" name="community_website" tabindex="-1" autocomplete="off" aria-label="Website">
                </div>
                <label for="community-email" class="hv-form-label"><?php echo esc_html( $is_hebrew ? 'כתובת המייל שלך' : 'Your email address' ); ?></label>
                <input id="community-email" name="community_email" class="hv-form-input" type="email" inputmode="email" autocomplete="email" maxlength="254" dir="ltr" required>
                <button class="hv-btn hv-btn--primary" type="submit"><?php echo esc_html( $is_hebrew ? 'אני רוצה לקבל עדכונים' : 'Sign me up for updates' ); ?></button>
            </form>
            <?php if ( $privacy_url ) : ?>
                <a class="hv-home-community__privacy" href="<?php echo esc_url( $privacy_url ); ?>"><?php echo esc_html( $is_hebrew ? 'מדיניות פרטיות' : 'Privacy policy' ); ?></a>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</section>
