<?php
/** Homepage mailing-list signup and administrator export. */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function handandvision_community_email_key( $email ) {
    return 'hv_community_email_' . hash( 'sha256', strtolower( $email ) );
}

function handandvision_submit_community_signup() {
    if ( 'POST' !== ( $_SERVER['REQUEST_METHOD'] ?? '' ) ) {
        wp_die( 'Method not allowed', '', array( 'response' => 405 ) );
    }

    $language = 'en' === ( $_POST['community_language'] ?? '' ) ? 'en' : 'he';
    $nonce    = isset( $_POST['hv_community_nonce'] ) && is_string( $_POST['hv_community_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['hv_community_nonce'] ) ) : '';
    $status   = 'retry';

    if ( wp_verify_nonce( $nonce, 'hv_community_signup' ) ) {
        $email = isset( $_POST['community_email'] ) && is_string( $_POST['community_email'] ) ? trim( wp_unslash( $_POST['community_email'] ) ) : '';

        if ( '' !== ( $_POST['community_website'] ?? '' ) ) {
            $status = 'success';
        } elseif ( strlen( $email ) > 254 || ! is_email( $email ) ) {
            $status = 'invalid';
        } else {
            $key = handandvision_community_email_key( $email );
            $ip  = $_SERVER['REMOTE_ADDR'] ?? '';
            $rate_key = 'hv_community_rate_' . hash_hmac( 'sha256', $ip, wp_salt( 'nonce' ) );

            if ( false !== get_option( $key ) ) {
                $status = 'success';
            } elseif ( false === get_transient( $rate_key ) ) {
                set_transient( $rate_key, 1, 15 );
                $record = array( 'email' => $email, 'language' => $language, 'subscribed_at' => gmdate( 'c' ) );
                if ( add_option( $key, $record, '', false ) || false !== get_option( $key ) ) {
                    $status = 'success';
                }
            }
        }
    }

    $home = function_exists( 'pll_home_url' ) ? pll_home_url( $language ) : home_url( '/' );
    wp_safe_redirect( add_query_arg( array( 'lang' => $language, 'hv_community' => $status ), $home ) . '#community-signup', 303 );
    exit;
}
add_action( 'admin_post_hv_community_signup', 'handandvision_submit_community_signup' );
add_action( 'admin_post_nopriv_hv_community_signup', 'handandvision_submit_community_signup' );

function handandvision_community_result_headers() {
    if ( is_front_page() && isset( $_GET['hv_community'] ) ) {
        nocache_headers();
    }
}
add_action( 'template_redirect', 'handandvision_community_result_headers' );

function handandvision_community_signup_menu() {
    add_management_page( 'רשימת תפוצה', 'רשימת תפוצה', 'manage_options', 'hv-community', 'handandvision_render_community_signup_admin' );
}
add_action( 'admin_menu', 'handandvision_community_signup_menu' );

function handandvision_render_community_signup_admin() {
    if ( ! current_user_can( 'manage_options' ) ) {
        return;
    }

    $export_url = wp_nonce_url( admin_url( 'admin-post.php?action=hv_community_export' ), 'hv_community_export' );
    $status = isset( $_GET['community_removal'] ) && is_string( $_GET['community_removal'] ) ? sanitize_key( wp_unslash( $_GET['community_removal'] ) ) : '';
    $messages = array(
        'removed' => 'כתובת המייל הוסרה מרשימת התפוצה באתר.',
        'missing' => 'כתובת המייל לא נמצאה ברשימת התפוצה באתר.',
        'invalid' => 'יש להזין כתובת מייל תקינה.',
    );
    ?>
    <div class="wrap">
        <h1>רשימת תפוצה</h1>
        <p>כתובות המייל שנרשמו דרך דף הבית, שפת ההרשמה ומועד ההצטרפות.</p>
        <a class="button button-primary" href="<?php echo esc_url( $export_url ); ?>">הורדת רשימת הנרשמים (CSV)</a>
        <h2>הסרה מרשימת התפוצה</h2>
        <p>להסרה בעקבות פנייה, הזינו את הכתובת שנרשמה. אם הרשימה מיוצאת למערכת דיוור, יש להסיר את הכתובת גם שם.</p>
        <?php if ( isset( $messages[ $status ] ) ) : ?>
            <p role="status"><?php echo esc_html( $messages[ $status ] ); ?></p>
        <?php endif; ?>
        <form action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post">
            <input type="hidden" name="action" value="hv_community_remove">
            <?php wp_nonce_field( 'hv_community_remove' ); ?>
            <label for="hv-community-remove-email">כתובת מייל להסרה</label>
            <input id="hv-community-remove-email" name="email" type="email" dir="ltr" required maxlength="254">
            <button class="button" type="submit">הסרה מהרשימה</button>
        </form>
    </div>
    <?php
}

function handandvision_remove_community_signup() {
    if ( 'POST' !== ( $_SERVER['REQUEST_METHOD'] ?? '' ) || ! current_user_can( 'manage_options' ) ) {
        wp_die( 'גישה למנהלי האתר בלבד.', '', array( 'response' => 403 ) );
    }
    check_admin_referer( 'hv_community_remove' );

    $email = isset( $_POST['email'] ) && is_string( $_POST['email'] ) ? trim( wp_unslash( $_POST['email'] ) ) : '';
    $status = 'invalid';
    if ( is_email( $email ) ) {
        $status = delete_option( handandvision_community_email_key( $email ) ) ? 'removed' : 'missing';
    }
    wp_safe_redirect( add_query_arg( 'community_removal', $status, admin_url( 'tools.php?page=hv-community' ) ), 303 );
    exit;
}
add_action( 'admin_post_hv_community_remove', 'handandvision_remove_community_signup' );

function handandvision_export_community_signup() {
    if ( ! current_user_can( 'manage_options' ) ) {
        wp_die( 'גישה למנהלי האתר בלבד.', '', array( 'response' => 403 ) );
    }
    check_admin_referer( 'hv_community_export' );

    global $wpdb;
    $prefix  = $wpdb->esc_like( 'hv_community_email_' ) . '%';
    $records = $wpdb->get_col( $wpdb->prepare( "SELECT option_value FROM {$wpdb->options} WHERE option_name LIKE %s ORDER BY option_id", $prefix ) );

    nocache_headers();
    header( 'Content-Type: text/csv; charset=UTF-8' );
    header( 'Content-Disposition: attachment; filename="hands-and-vision-community.csv"' );
    $output = fopen( 'php://output', 'w' );
    fputcsv( $output, array( 'email', 'language', 'subscribed_at_utc' ), ',', '"', '' );
    foreach ( $records as $stored ) {
        $record = maybe_unserialize( $stored );
        if ( is_array( $record ) && is_email( $record['email'] ?? '' ) ) {
            // Prevent spreadsheet apps from interpreting an address as a formula.
            $email = preg_match( '/^[=+\-@]/', $record['email'] ) ? "'" . $record['email'] : $record['email'];
            fputcsv( $output, array( $email, $record['language'], $record['subscribed_at'] ), ',', '"', '' );
        }
    }
    fclose( $output );
    exit;
}
add_action( 'admin_post_hv_community_export', 'handandvision_export_community_signup' );
