<?php
/**
 * FAQ section with accordion
 *
 * @package Servants_Of_Mary
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$faq_defaults = array(
	array( 'q' => __( 'What is the Society of Servants of Mary?', 'servantsofmary' ), 'a' => __( 'The Congregation of Servants of Mary is a pontifical International Missionary Congregation of women religious founded by Blessed Louis Edward Cestac in France in 1842. In India, we started in 1982 in the diocese of Udagamandalam, Erode district, Tamil Nadu. We work for the welfare of the poor in education, social work, health care, pastoral work, home for the aged and family apostolate.', 'servantsofmary' ) ),
	array( 'q' => __( 'Where do you work in India?', 'servantsofmary' ), 'a' => __( 'We work in the states of Andhra Pradesh, Tamil Nadu, Karnataka, Chhattisgarh and Kerala. Our main office is at Panakahalli P.O, Thalavadi-638461, Erode District, Tamil Nadu.', 'servantsofmary' ) ),
	array( 'q' => __( 'How can I contact you?', 'servantsofmary' ), 'a' => __( 'You can reach us by phone at 8300952864 or visit our office at The Society of Servants of Mary, Panakahalli P.O, Thalavadi-638461, Erode (Dt), Tamil Nadu, S. India. You can also use the Contact page to send us a message.', 'servantsofmary' ) ),
	array( 'q' => __( 'How can I support your work?', 'servantsofmary' ), 'a' => __( 'You can support us by becoming a donor, volunteering your time, or spreading the word about our mission. Visit our Contact or Donate page for more information on how to contribute.', 'servantsofmary' ) ),
);
$faqs       = array();
$faq_title  = get_theme_mod( 'som_faq_title', __( 'FAQs', 'servantsofmary' ) );
for ( $i = 1; $i <= 6; $i++ ) {
	$q = get_theme_mod( "som_faq_{$i}_q", $faq_defaults[ $i - 1 ]['q'] ?? '' );
	$a = get_theme_mod( "som_faq_{$i}_a", $faq_defaults[ $i - 1 ]['a'] ?? '' );
	if ( ! empty( $q ) ) {
		$faqs[] = array( 'q' => $q, 'a' => $a );
	}
}
if ( empty( $faqs ) ) {
	$faqs = $faq_defaults;
}
?>
<section class="section section--faq" id="faq">
	<div class="container">
		<h2 class="section-title"><?php echo esc_html( $faq_title ); ?></h2>
		<div class="faq-list">
			<?php foreach ( $faqs as $i => $faq ) : ?>
				<div class="faq-item">
					<button type="button" class="faq-question" aria-expanded="false" aria-controls="faq-answer-<?php echo (int) $i; ?>" id="faq-question-<?php echo (int) $i; ?>">
						<?php echo esc_html( $faq['q'] ); ?>
					</button>
					<div class="faq-answer" id="faq-answer-<?php echo (int) $i; ?>" role="region" aria-labelledby="faq-question-<?php echo (int) $i; ?>">
						<p><?php echo esc_html( $faq['a'] ); ?></p>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
