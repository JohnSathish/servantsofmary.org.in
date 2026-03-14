<?php
/**
 * About Section - History, Vision, Mission
 *
 * @package Servants_Of_Mary
 */

$about_image   = get_theme_mod( 'som_about_image', 'https://picsum.photos/id/218/600/500' );
$about_title   = get_theme_mod( 'som_about_title', __( 'SERVANTS OF MARY (S M)', 'servantsofmary' ) );
$about_tagline = get_theme_mod( 'som_about_tagline', __( 'To liberate all men in his integrity by Human promotion especially empowering women and girl children.', 'servantsofmary' ) );
$about_para1   = get_theme_mod( 'som_about_para1', __( 'The Congregation of Servants of Mary is originated in France in the year 1842. The Generalate is at Anglet in France. The Congregation of Servants of Mary is a pontifical International Missionary Congregation of women religious founded by Blessed Louis Edward Cestac, on January 6, 1842 at Bayonne, in France. He served as vicar of the Cathedral in Bayonne where he gave his full attention to the poor and the down trodden after the French Revolution, particularly for young women and girls.', 'servantsofmary' ) );
$about_para2   = get_theme_mod( 'som_about_para2', __( 'The congregation started in India, in the state of Tamilnadu, Erode district in the diocese of Udagamandalam, in the year 1982. In India we are working in the states of Andhra, Tamilnadu, Karnataka Chhattisgarh and Kerala. We work for the welfare of the poor in the field of education, social work, health care, pastoral work, home for the aged and family apostolate.', 'servantsofmary' ) );
$about_vision  = get_theme_mod( 'som_about_vision', __( 'To liberate all men in his integrity by Human promotion especially empowering women and girl children.', 'servantsofmary' ) );
$about_mission = get_theme_mod( 'som_about_mission', __( 'Through Social work, Education, Care of the sick, Pastoral work, Family apostolate we create healthy and dignified families in the society by reading the signs of the time.', 'servantsofmary' ) );
?>
<section id="about" class="section section--about">
	<div class="container">
		<div class="about-inner">
			<div class="about-image">
				<img src="<?php echo esc_url( $about_image ); ?>" alt="<?php esc_attr_e( 'Servants of Mary', 'servantsofmary' ); ?>" class="about-image__img" loading="lazy">
			</div>
			<div class="about-content">
				<h2 class="section-title"><?php echo esc_html( $about_title ); ?></h2>
				<p class="about-tagline"><?php echo esc_html( $about_tagline ); ?></p>

				<div class="about-text about-text--short">
					<p><?php echo esc_html( $about_para1 ); ?></p>
					<p><?php echo esc_html( $about_para2 ); ?></p>
				</div>

				<div class="about-text about-text--more" style="display:none;">
					<p><strong><?php esc_html_e( 'Vision:', 'servantsofmary' ); ?></strong> <?php echo esc_html( $about_vision ); ?></p>
					<p><strong><?php esc_html_e( 'Mission:', 'servantsofmary' ); ?></strong> <?php echo esc_html( $about_mission ); ?></p>
				</div>

				<button type="button" class="btn btn--outline read-more-toggle" aria-expanded="false">
					<span class="read-more-text"><?php esc_html_e( 'Read more', 'servantsofmary' ); ?></span>
					<span class="read-less-text" style="display:none;"><?php esc_html_e( 'Read less', 'servantsofmary' ); ?></span>
				</button>
			</div>
		</div>
	</div>
</section>
