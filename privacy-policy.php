<?php
/** Privacy policy in the active site language. */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();

$is_hebrew   = handandvision_is_hebrew();
$contact_url = add_query_arg( 'lang', $is_hebrew ? 'he' : 'en', handandvision_get_contact_url() );
$title       = $is_hebrew ? 'מדיניות פרטיות' : 'Privacy Policy';

$sections = $is_hebrew ? array(
    'יצירת קשר' => 'כשאתם שולחים לנו פנייה, אנו מקבלים את השם וכתובת המייל שמסרתם, את נושא הפנייה ואת ההודעה, וכן מספר טלפון אם בחרתם לציין אותו. אנו משתמשים בפרטים כדי לענות ולטפל בפנייה. הטופס שולח את הפנייה לצוות שלנו בדואר אלקטרוני. אפשר לבחור אם למסור את הפרטים, אך בלי כתובת מייל לא נוכל להשיב דרך הטופס. שליחת פנייה אינה מצרפת אתכם לרשימת התפוצה.',
    'הרשמה לדיוור של הקהילה' => 'ההרשמה היא לבחירתכם. בעת ההרשמה נשמרים בוורדפרס כתובת המייל, שפת ההרשמה ומועד ההצטרפות. הרשימה מיועדת לשליחת הזמנות לתערוכות ולאירועי אמנות, וכן חדשות על האמנים, עבודות חדשות ותכנים מאחורי הקלעים. ניתן לגלוש באתר ולפנות אלינו גם בלי להירשם.',
    'עוגיות, מדידה ותוכן חיצוני' => 'האתר יכול להשתמש בעוגיות כדי לזכור את בחירת השפה, לשמור על תפקוד סל הקניות ולהפעיל תכונות של האתר. כלי מדידה עשויים לאסוף נתוני שימוש, כגון העמודים שנצפו ומידע על הדפדפן או המכשיר. שירותי תוכן חיצוניים, למשל להצגת תמונות או מדיה, עשויים לקבל נתוני חיבור כשהתוכן נטען. אפשר לנהל עוגיות בהגדרות הדפדפן. חסימה שלהן עשויה להשפיע על חלק מתכונות האתר.',
    'גישה למידע ושמירתו' => 'צוות Hands and Vision משתמש במידע לצרכים המתוארים כאן. ספקי אחסון, אבטחה, מדידה ודואר אלקטרוני עשויים לעבד מידע כדי להפעיל את השירותים שלהם. אם נשתמש בספק דיוור, הוא יקבל את המידע הדרוש להפצת העדכונים ולניהול ההסרה. אנו שומרים פרטי פניות כל עוד הם דרושים לטיפול בהן ולמטרות תפעוליות או מחויבויות החלות עלינו. פרטי ההרשמה נשמרים ברשימת התפוצה עד לבקשת הסרה או עד לסיום השימוש ברשימה.',
) : array(
    'Contacting us' => 'When you send us an enquiry, we receive your name, email address, subject and message, along with your phone number if you choose to provide it. We use these details to respond and handle your enquiry. The form sends your message to our team by email. Sharing your details is voluntary, but we need an email address to reply through the form. Sending an enquiry does not add you to our mailing list.',
    'Community email updates' => 'Signing up is optional. When you sign up, WordPress stores your email address, signup language and signup date. We use the list to send invitations to exhibitions and art events, along with news about our artists, new work and behind-the-scenes stories. You can browse the site and contact us without subscribing.',
    'Cookies, analytics and external content' => 'The site may use cookies to remember your language, keep your shopping cart working and support other site features. Analytics tools may collect usage data, such as pages viewed and information about your browser or device. External services that display images or other media may receive connection data when the content loads. You can manage cookies in your browser settings. Blocking cookies may affect some site features.',
    'Access and retention' => 'The Hands and Vision team uses information for the purposes described here. Hosting, security, analytics and email providers may process information to deliver their services. If we use a mailing service, it will receive the information needed to send updates and manage unsubscribes. We keep enquiry details for as long as needed to handle enquiries and meet our operational or applicable obligations. Signup details stay on the mailing list until you ask to unsubscribe or we stop using the list.',
);
?>
<main id="primary" class="hv-section hv-section--white">
    <div class="hv-container hv-container--narrow hv-privacy-policy">
        <h1 class="hv-headline-1"><?php echo esc_html( $title ); ?></h1>
        <p><?php echo esc_html( $is_hebrew ? 'מדיניות זו מסבירה כיצד צוות Hands and Vision משתמש במידע אישי שנמסר או נאסף באתר.' : 'This policy explains how the Hands and Vision team uses personal information submitted or collected through this website.' ); ?></p>
        <?php foreach ( $sections as $heading => $text ) : ?>
            <section>
                <h2 class="hv-headline-3"><?php echo esc_html( $heading ); ?></h2>
                <p><?php echo esc_html( $text ); ?></p>
            </section>
        <?php endforeach; ?>
        <section id="unsubscribe">
            <h2 class="hv-headline-3"><?php echo esc_html( $is_hebrew ? 'הסרה מרשימת התפוצה' : 'Unsubscribing' ); ?></h2>
            <?php if ( $is_hebrew ) : ?>
                <p>אפשר לבקש הסרה בכל עת. ב<a href="<?php echo esc_url( $contact_url ); ?>">טופס יצירת הקשר</a> בחרו ״פרטיות והסרה מדיוור״, הזינו את כתובת המייל שנרשמה לדיוור ובקשו להסיר אותה בהודעה. אם הודעת דיוור כוללת קישור הסרה, אפשר להשתמש גם בו.</p>
            <?php else : ?>
                <p>You can unsubscribe at any time. In the <a href="<?php echo esc_url( $contact_url ); ?>">contact form</a>, select “Privacy and unsubscribe”, enter the email address you subscribed with, and request removal in the message. You can also use the unsubscribe link when one is included in a mailing.</p>
            <?php endif; ?>
        </section>
        <section>
            <h2 class="hv-headline-3"><?php echo esc_html( $is_hebrew ? 'בקשות בנוגע למידע אישי' : 'Requests about your personal information' ); ?></h2>
            <?php if ( $is_hebrew ) : ?>
                <p>לשאלות על פרטיות או לבקשות לעיון, לתיקון או למחיקה של מידע אישי, פנו דרך <a href="<?php echo esc_url( $contact_url ); ?>">טופס יצירת הקשר</a>. במידת הצורך נבקש פרטים כדי לאמת את זהותכם לפני שנוכל לטפל בבקשה.</p>
            <?php else : ?>
                <p>For privacy questions or to request access to, correction of, or deletion of personal information, use our <a href="<?php echo esc_url( $contact_url ); ?>">contact form</a>. We may need to verify your identity before handling the request.</p>
            <?php endif; ?>
        </section>
    </div>
</main>
<?php get_footer(); ?>
