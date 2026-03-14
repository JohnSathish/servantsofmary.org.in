<?php
/**
 * Template Name: About Us
 *
 * @package Servants_Of_Mary
 */

get_header();
?>

<main id="main" class="site-main template-about">
	<section class="about-page-content">
		<div class="container">
			<h1 class="page-title"><?php the_title(); ?></h1>
			<?php
			while ( have_posts() ) {
				the_post();
				the_content();
			}
			?>
		</div>
	</section>
</main>

<?php
get_footer();
