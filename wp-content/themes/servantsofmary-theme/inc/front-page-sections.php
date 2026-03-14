<?php
/**
 * Front Page Sections - Customizer options for all homepage content
 *
 * @package Servants_Of_Mary
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function som_front_page_sections_register( $wp_customize ) {
	/* Panel som_front_page is created in customizer.php. Add remaining front page sections here. */

	/* Section: Welcome Title */
	$wp_customize->add_section( 'som_welcome', array(
		'title'    => __( 'Welcome Title', 'servantsofmary' ),
		'panel'    => 'som_front_page',
		'priority' => 10,
	) );
	$wp_customize->add_setting( 'som_welcome_text', array(
		'default'           => __( 'Welcome to the Society of Servants of Mary', 'servantsofmary' ),
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'som_welcome_text', array(
		'label'   => __( 'Welcome Text (Typewriter)', 'servantsofmary' ),
		'section' => 'som_welcome',
		'type'    => 'text',
	) );

	/* Section: About */
	$wp_customize->add_section( 'som_about', array(
		'title'    => __( 'About Section', 'servantsofmary' ),
		'panel'    => 'som_front_page',
		'priority' => 20,
	) );
	$about_defaults = array(
		'som_about_title'   => __( 'SERVANTS OF MARY (S M)', 'servantsofmary' ),
		'som_about_tagline' => __( 'To liberate all men in his integrity by Human promotion especially empowering women and girl children.', 'servantsofmary' ),
		'som_about_para1'   => __( 'The Congregation of Servants of Mary is originated in France in the year 1842. The Generalate is at Anglet in France. The Congregation of Servants of Mary is a pontifical International Missionary Congregation of women religious founded by Blessed Louis Edward Cestac, on January 6, 1842 at Bayonne, in France. He served as vicar of the Cathedral in Bayonne where he gave his full attention to the poor and the down trodden after the French Revolution, particularly for young women and girls.', 'servantsofmary' ),
		'som_about_para2'   => __( 'The congregation started in India, in the state of Tamilnadu, Erode district in the diocese of Udagamandalam, in the year 1982. In India we are working in the states of Andhra, Tamilnadu, Karnataka Chhattisgarh and Kerala. We work for the welfare of the poor in the field of education, social work, health care, pastoral work, home for the aged and family apostolate.', 'servantsofmary' ),
		'som_about_vision'  => __( 'To liberate all men in his integrity by Human promotion especially empowering women and girl children.', 'servantsofmary' ),
		'som_about_mission' => __( 'Through Social work, Education, Care of the sick, Pastoral work, Family apostolate we create healthy and dignified families in the society by reading the signs of the time.', 'servantsofmary' ),
		'som_about_image'   => 'https://picsum.photos/id/218/600/500',
	);
	foreach ( $about_defaults as $key => $default ) {
		$wp_customize->add_setting( $key, array(
			'default'           => $default,
			'sanitize_callback' => $key === 'som_about_image' ? 'esc_url_raw' : 'sanitize_textarea_field',
		) );
	}
	$wp_customize->add_control( 'som_about_title', array( 'label' => __( 'Section Title', 'servantsofmary' ), 'section' => 'som_about', 'type' => 'text' ) );
	$wp_customize->add_control( 'som_about_tagline', array( 'label' => __( 'Tagline', 'servantsofmary' ), 'section' => 'som_about', 'type' => 'textarea' ) );
	$wp_customize->add_control( 'som_about_para1', array( 'label' => __( 'Paragraph 1', 'servantsofmary' ), 'section' => 'som_about', 'type' => 'textarea' ) );
	$wp_customize->add_control( 'som_about_para2', array( 'label' => __( 'Paragraph 2', 'servantsofmary' ), 'section' => 'som_about', 'type' => 'textarea' ) );
	$wp_customize->add_control( 'som_about_vision', array( 'label' => __( 'Vision', 'servantsofmary' ), 'section' => 'som_about', 'type' => 'textarea' ) );
	$wp_customize->add_control( 'som_about_mission', array( 'label' => __( 'Mission', 'servantsofmary' ), 'section' => 'som_about', 'type' => 'textarea' ) );
	$wp_customize->add_control( 'som_about_image', array( 'label' => __( 'About Image URL', 'servantsofmary' ), 'section' => 'som_about', 'type' => 'url' ) );

	/* Section: Fields of Work */
	$wp_customize->add_section( 'som_fields', array(
		'title'    => __( 'Fields of Work', 'servantsofmary' ),
		'panel'    => 'som_front_page',
		'priority' => 25,
	) );
	$field_items = array( 'education', 'social_work', 'health_care', 'pastoral_work', 'home_aged', 'family_apostolate' );
	$field_labels = array(
		'education'      => 'Education',
		'social_work'    => 'Social Work',
		'health_care'    => 'Health Care',
		'pastoral_work'  => 'Pastoral Work',
		'home_aged'      => 'Home for the Aged',
		'family_apostolate' => 'Family Apostolate',
	);
	foreach ( $field_items as $i => $slug ) {
		$label = $field_labels[ $slug ] ?? $slug;
		$wp_customize->add_setting( "som_field_{$slug}_title", array( 'default' => __( $label, 'servantsofmary' ), 'sanitize_callback' => 'sanitize_text_field' ) );
		$wp_customize->add_setting( "som_field_{$slug}_link", array( 'default' => '#', 'sanitize_callback' => 'esc_url_raw' ) );
		$wp_customize->add_control( "som_field_{$slug}_title", array( 'label' => sprintf( __( 'Item %d: Title', 'servantsofmary' ), $i + 1 ), 'section' => 'som_fields', 'type' => 'text' ) );
		$wp_customize->add_control( "som_field_{$slug}_link", array( 'label' => sprintf( __( 'Item %d: Link', 'servantsofmary' ), $i + 1 ), 'section' => 'som_fields', 'type' => 'url' ) );
	}
	$wp_customize->add_setting( 'som_fields_section_title', array( 'default' => __( 'Our Fields of Work', 'servantsofmary' ), 'sanitize_callback' => 'sanitize_text_field' ) );
	$wp_customize->add_control( 'som_fields_section_title', array( 'label' => __( 'Section Title', 'servantsofmary' ), 'section' => 'som_fields', 'type' => 'text' ) );

	/* Section: Our Presence */
	$wp_customize->add_section( 'som_presence', array(
		'title'    => __( 'Our Presence in India', 'servantsofmary' ),
		'panel'    => 'som_front_page',
		'priority' => 30,
	) );
	$wp_customize->add_setting( 'som_presence_title', array( 'default' => __( 'Our Presence in India', 'servantsofmary' ), 'sanitize_callback' => 'sanitize_text_field' ) );
	$wp_customize->add_setting( 'som_presence_intro', array(
		'default' => __( 'In India we are working in the states of Andhra, Tamil Nadu, Karnataka, Chhattisgarh and Kerala. We work for the welfare of the poor in the field of education, social work, health care, pastoral work, home for the aged and family apostolate.', 'servantsofmary' ),
		'sanitize_callback' => 'sanitize_textarea_field',
	) );
	$wp_customize->add_setting( 'som_presence_note', array(
		'default' => __( 'The congregation started in India in the diocese of Udagamandalam, Erode district, Tamil Nadu in the year 1982.', 'servantsofmary' ),
		'sanitize_callback' => 'sanitize_textarea_field',
	) );
	$wp_customize->add_control( 'som_presence_title', array( 'label' => __( 'Section Title', 'servantsofmary' ), 'section' => 'som_presence', 'type' => 'text' ) );
	$wp_customize->add_control( 'som_presence_intro', array( 'label' => __( 'Intro Text', 'servantsofmary' ), 'section' => 'som_presence', 'type' => 'textarea' ) );
	$wp_customize->add_control( 'som_presence_note', array( 'label' => __( 'Note', 'servantsofmary' ), 'section' => 'som_presence', 'type' => 'textarea' ) );
	$states = array( 'tamil_nadu', 'andhra_pradesh', 'karnataka', 'chhattisgarh', 'kerala' );
	$state_defaults = array(
		'tamil_nadu'     => array( 'name' => 'Tamil Nadu', 'image' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/f/f6/India_Tamil_Nadu_location_map.svg/400px-India_Tamil_Nadu_location_map.svg.png' ),
		'andhra_pradesh' => array( 'name' => 'Andhra Pradesh', 'image' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/9/93/India_Andhra_Pradesh_location_map_%28current%29.svg/400px-India_Andhra_Pradesh_location_map_%28current%29.svg.png' ),
		'karnataka'      => array( 'name' => 'Karnataka', 'image' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/9/9c/India_Karnataka_location_map.svg/400px-India_Karnataka_location_map.svg.png' ),
		'chhattisgarh'   => array( 'name' => 'Chhattisgarh', 'image' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/6/6b/India_Chhattisgarh_location_map.svg/400px-India_Chhattisgarh_location_map.svg.png' ),
		'kerala'        => array( 'name' => 'Kerala', 'image' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/6/6c/India_Kerala_location_map.svg/400px-India_Kerala_location_map.svg.png' ),
	);
	foreach ( $states as $i => $state ) {
		$def = $state_defaults[ $state ] ?? array( 'name' => $state, 'image' => '' );
		$wp_customize->add_setting( "som_presence_state_{$state}_name", array( 'default' => $def['name'], 'sanitize_callback' => 'sanitize_text_field' ) );
		$wp_customize->add_setting( "som_presence_state_{$state}_image", array( 'default' => $def['image'], 'sanitize_callback' => 'esc_url_raw' ) );
		$wp_customize->add_control( "som_presence_state_{$state}_name", array( 'label' => sprintf( __( 'State %d: Name', 'servantsofmary' ), $i + 1 ), 'section' => 'som_presence', 'type' => 'text' ) );
		$wp_customize->add_control( "som_presence_state_{$state}_image", array( 'label' => sprintf( __( 'State %d: Image URL', 'servantsofmary' ), $i + 1 ), 'section' => 'som_presence', 'type' => 'url' ) );
	}

	/* Section: Success Stories */
	$wp_customize->add_section( 'som_success_stories', array(
		'title'       => __( 'Success Stories', 'servantsofmary' ),
		'panel'       => 'som_front_page',
		'priority'    => 35,
		'description' => __( 'Main content comes from Success Stories posts. Edit section title and intro here.', 'servantsofmary' ),
	) );
	$wp_customize->add_setting( 'som_success_stories_title', array( 'default' => __( 'SUCCESS STORIES', 'servantsofmary' ), 'sanitize_callback' => 'sanitize_text_field' ) );
	$wp_customize->add_setting( 'som_success_stories_intro', array(
		'default' => __( 'Our interventions have empowered countless marginalised individuals to transform their own lives. From rural communities to urban areas, we have witnessed stories of triumph in the face of adversity—empowering women, caring for the sick, and supporting families to thrive with dignity and hope.', 'servantsofmary' ),
		'sanitize_callback' => 'sanitize_textarea_field',
	) );
	$wp_customize->add_control( 'som_success_stories_title', array( 'label' => __( 'Section Title', 'servantsofmary' ), 'section' => 'som_success_stories', 'type' => 'text' ) );
	$wp_customize->add_control( 'som_success_stories_intro', array( 'label' => __( 'Intro Text', 'servantsofmary' ), 'section' => 'som_success_stories', 'type' => 'textarea' ) );

	/* Section: Awards */
	$wp_customize->add_section( 'som_awards', array(
		'title'    => __( 'Awards & Recognitions', 'servantsofmary' ),
		'panel'    => 'som_front_page',
		'priority' => 40,
	) );
	$wp_customize->add_setting( 'som_awards_title', array( 'default' => __( 'Awards & Recognitions', 'servantsofmary' ), 'sanitize_callback' => 'sanitize_text_field' ) );
	$wp_customize->add_setting( 'som_awards_intro', array(
		'default' => __( 'Recognition for our work in education, health care, social work and community development continues to reflect our commitment to serving the poor and marginalised.', 'servantsofmary' ),
		'sanitize_callback' => 'sanitize_textarea_field',
	) );
	$wp_customize->add_setting( 'som_awards_placeholder', array(
		'default' => __( 'Awards and recognitions will be displayed here as they are received.', 'servantsofmary' ),
		'sanitize_callback' => 'sanitize_textarea_field',
	) );
	$wp_customize->add_control( 'som_awards_title', array( 'label' => __( 'Section Title', 'servantsofmary' ), 'section' => 'som_awards', 'type' => 'text' ) );
	$wp_customize->add_control( 'som_awards_intro', array( 'label' => __( 'Intro Text', 'servantsofmary' ), 'section' => 'som_awards', 'type' => 'textarea' ) );
	$wp_customize->add_control( 'som_awards_placeholder', array( 'label' => __( 'Placeholder Text', 'servantsofmary' ), 'section' => 'som_awards', 'type' => 'textarea' ) );

	/* Section: Campaigns */
	$wp_customize->add_section( 'som_campaigns', array(
		'title'    => __( 'Ongoing Campaigns', 'servantsofmary' ),
		'panel'    => 'som_front_page',
		'priority' => 45,
	) );
	$wp_customize->add_setting( 'som_campaigns_title', array( 'default' => __( 'Ongoing Campaigns Which Need Your Support', 'servantsofmary' ), 'sanitize_callback' => 'sanitize_text_field' ) );
	$wp_customize->add_control( 'som_campaigns_title', array( 'label' => __( 'Section Title', 'servantsofmary' ), 'section' => 'som_campaigns', 'type' => 'text' ) );
	for ( $i = 1; $i <= 3; $i++ ) {
		$defs = array(
			1 => array( 'title' => __( 'Support Education', 'servantsofmary' ), 'desc' => __( "Education empowers every future. Support quality learning for children in underserved communities. Together, let's ensure no child is left behind.", 'servantsofmary' ), 'category' => __( 'Education', 'servantsofmary' ) ),
			2 => array( 'title' => __( 'Support Healthcare', 'servantsofmary' ), 'desc' => __( 'Help us provide healthcare and nutrition to those in need. Our initiatives reach the poor and sick in rural and urban areas.', 'servantsofmary' ), 'category' => __( 'Health', 'servantsofmary' ) ),
			3 => array( 'title' => __( 'General Donation', 'servantsofmary' ), 'desc' => __( 'Your support allows us to reach more people in need. Choose how you would like to make a difference through social work, pastoral care, or family apostolate.', 'servantsofmary' ), 'category' => __( 'General', 'servantsofmary' ) ),
		);
		$d = $defs[ $i ] ?? array( 'title' => '', 'desc' => '', 'category' => '' );
		$wp_customize->add_setting( "som_campaign_{$i}_title", array( 'default' => $d['title'], 'sanitize_callback' => 'sanitize_text_field' ) );
		$wp_customize->add_setting( "som_campaign_{$i}_desc", array( 'default' => $d['desc'], 'sanitize_callback' => 'sanitize_textarea_field' ) );
		$wp_customize->add_setting( "som_campaign_{$i}_category", array( 'default' => $d['category'], 'sanitize_callback' => 'sanitize_text_field' ) );
		$wp_customize->add_setting( "som_campaign_{$i}_url", array( 'default' => '', 'sanitize_callback' => 'esc_url_raw' ) );
		$wp_customize->add_control( "som_campaign_{$i}_title", array( 'label' => sprintf( __( 'Campaign %d: Title', 'servantsofmary' ), $i ), 'section' => 'som_campaigns', 'type' => 'text' ) );
		$wp_customize->add_control( "som_campaign_{$i}_desc", array( 'label' => sprintf( __( 'Campaign %d: Description', 'servantsofmary' ), $i ), 'section' => 'som_campaigns', 'type' => 'textarea' ) );
		$wp_customize->add_control( "som_campaign_{$i}_category", array( 'label' => sprintf( __( 'Campaign %d: Category', 'servantsofmary' ), $i ), 'section' => 'som_campaigns', 'type' => 'text' ) );
		$wp_customize->add_control( "som_campaign_{$i}_url", array( 'label' => sprintf( __( 'Campaign %d: Link URL (leave blank for Donate/Contact page)', 'servantsofmary' ), $i ), 'section' => 'som_campaigns', 'type' => 'url' ) );
	}

	/* Section: Blog */
	$wp_customize->add_section( 'som_blog', array(
		'title'       => __( 'News & Updates', 'servantsofmary' ),
		'panel'       => 'som_front_page',
		'priority'    => 50,
		'description' => __( 'Content comes from blog posts. Edit section title here.', 'servantsofmary' ),
	) );
	$wp_customize->add_setting( 'som_blog_title', array( 'default' => __( 'News & Updates', 'servantsofmary' ), 'sanitize_callback' => 'sanitize_text_field' ) );
	$wp_customize->add_control( 'som_blog_title', array( 'label' => __( 'Section Title', 'servantsofmary' ), 'section' => 'som_blog', 'type' => 'text' ) );

	/* Section: Newsletter */
	$wp_customize->add_section( 'som_newsletter', array(
		'title'    => __( 'Newsletter', 'servantsofmary' ),
		'panel'    => 'som_front_page',
		'priority' => 55,
	) );
	$wp_customize->add_setting( 'som_newsletter_title', array( 'default' => __( 'Stay Connected', 'servantsofmary' ), 'sanitize_callback' => 'sanitize_text_field' ) );
	$wp_customize->add_setting( 'som_newsletter_intro', array(
		'default' => __( 'Subscribe to our newsletter for updates on our mission, stories of impact, and ways you can help.', 'servantsofmary' ),
		'sanitize_callback' => 'sanitize_textarea_field',
	) );
	$wp_customize->add_setting( 'som_newsletter_success', array( 'default' => __( 'Thank you for subscribing!', 'servantsofmary' ), 'sanitize_callback' => 'sanitize_text_field' ) );
	$wp_customize->add_control( 'som_newsletter_title', array( 'label' => __( 'Section Title', 'servantsofmary' ), 'section' => 'som_newsletter', 'type' => 'text' ) );
	$wp_customize->add_control( 'som_newsletter_intro', array( 'label' => __( 'Intro Text', 'servantsofmary' ), 'section' => 'som_newsletter', 'type' => 'textarea' ) );
	$wp_customize->add_control( 'som_newsletter_success', array( 'label' => __( 'Success Message', 'servantsofmary' ), 'section' => 'som_newsletter', 'type' => 'text' ) );

	/* Section: Take Action */
	$wp_customize->add_section( 'som_take_action', array(
		'title'    => __( 'Take Action', 'servantsofmary' ),
		'panel'    => 'som_front_page',
		'priority' => 60,
	) );
	$wp_customize->add_setting( 'som_take_action_title', array( 'default' => __( 'Take Action', 'servantsofmary' ), 'sanitize_callback' => 'sanitize_text_field' ) );
	$wp_customize->add_setting( 'som_take_action_intro', array(
		'default' => __( 'Join us in making a difference. Your support transforms lives and builds stronger communities.', 'servantsofmary' ),
		'sanitize_callback' => 'sanitize_textarea_field',
	) );
	$wp_customize->add_setting( 'som_take_action_btn_support', array( 'default' => __( 'Become a Supporter', 'servantsofmary' ), 'sanitize_callback' => 'sanitize_text_field' ) );
	$wp_customize->add_setting( 'som_take_action_btn_contact', array( 'default' => __( 'Contact Us', 'servantsofmary' ), 'sanitize_callback' => 'sanitize_text_field' ) );
	$wp_customize->add_control( 'som_take_action_title', array( 'label' => __( 'Section Title', 'servantsofmary' ), 'section' => 'som_take_action', 'type' => 'text' ) );
	$wp_customize->add_control( 'som_take_action_intro', array( 'label' => __( 'Intro Text', 'servantsofmary' ), 'section' => 'som_take_action', 'type' => 'textarea' ) );
	$wp_customize->add_control( 'som_take_action_btn_support', array( 'label' => __( 'Support Button Text', 'servantsofmary' ), 'section' => 'som_take_action', 'type' => 'text' ) );
	$wp_customize->add_control( 'som_take_action_btn_contact', array( 'label' => __( 'Contact Button Text', 'servantsofmary' ), 'section' => 'som_take_action', 'type' => 'text' ) );

	/* Section: Testimonials */
	$wp_customize->add_section( 'som_testimonials', array(
		'title'       => __( 'Testimonials', 'servantsofmary' ),
		'panel'       => 'som_front_page',
		'priority'    => 65,
		'description' => __( 'Content comes from Testimonials posts. Edit section title and intro here.', 'servantsofmary' ),
	) );
	$wp_customize->add_setting( 'som_testimonials_title', array( 'default' => __( 'WHAT DONOR SAYS', 'servantsofmary' ), 'sanitize_callback' => 'sanitize_text_field' ) );
	$wp_customize->add_setting( 'som_testimonials_intro', array(
		'default' => __( 'Donors and supporters across the country share our commitment to empowering women, children, and families. Here you can read inspiring words about how they value investing in education, healthcare, and dignity for the marginalized. Through their words, you will discover that every contribution and every person matters in our common journey towards a better tomorrow.', 'servantsofmary' ),
		'sanitize_callback' => 'sanitize_textarea_field',
	) );
	$wp_customize->add_control( 'som_testimonials_title', array( 'label' => __( 'Section Title', 'servantsofmary' ), 'section' => 'som_testimonials', 'type' => 'text' ) );
	$wp_customize->add_control( 'som_testimonials_intro', array( 'label' => __( 'Intro Text', 'servantsofmary' ), 'section' => 'som_testimonials', 'type' => 'textarea' ) );

	/* Section: FAQ */
	$wp_customize->add_section( 'som_faq', array(
		'title'    => __( 'FAQs', 'servantsofmary' ),
		'panel'    => 'som_front_page',
		'priority' => 70,
	) );
	$wp_customize->add_setting( 'som_faq_title', array( 'default' => __( 'FAQs', 'servantsofmary' ), 'sanitize_callback' => 'sanitize_text_field' ) );
	$wp_customize->add_control( 'som_faq_title', array( 'label' => __( 'Section Title', 'servantsofmary' ), 'section' => 'som_faq', 'type' => 'text' ) );
	for ( $i = 1; $i <= 6; $i++ ) {
		$defs = array(
			1 => array( 'q' => __( 'What is the Society of Servants of Mary?', 'servantsofmary' ), 'a' => __( 'The Congregation of Servants of Mary is a pontifical International Missionary Congregation of women religious founded by Blessed Louis Edward Cestac in France in 1842. In India, we started in 1982 in the diocese of Udagamandalam, Erode district, Tamil Nadu. We work for the welfare of the poor in education, social work, health care, pastoral work, home for the aged and family apostolate.', 'servantsofmary' ) ),
			2 => array( 'q' => __( 'Where do you work in India?', 'servantsofmary' ), 'a' => __( 'We work in the states of Andhra Pradesh, Tamil Nadu, Karnataka, Chhattisgarh and Kerala. Our main office is at Panakahalli P.O, Thalavadi-638461, Erode District, Tamil Nadu.', 'servantsofmary' ) ),
			3 => array( 'q' => __( 'How can I contact you?', 'servantsofmary' ), 'a' => __( 'You can reach us by phone at 8300952864 or visit our office at The Society of Servants of Mary, Panakahalli P.O, Thalavadi-638461, Erode (Dt), Tamil Nadu, S. India. You can also use the Contact page to send us a message.', 'servantsofmary' ) ),
			4 => array( 'q' => __( 'How can I support your work?', 'servantsofmary' ), 'a' => __( 'You can support us by becoming a donor, volunteering your time, or spreading the word about our mission. Visit our Contact or Donate page for more information on how to contribute.', 'servantsofmary' ) ),
		);
		$d = $defs[ $i ] ?? array( 'q' => '', 'a' => '' );
		$wp_customize->add_setting( "som_faq_{$i}_q", array( 'default' => $d['q'], 'sanitize_callback' => 'sanitize_text_field' ) );
		$wp_customize->add_setting( "som_faq_{$i}_a", array( 'default' => $d['a'], 'sanitize_callback' => 'sanitize_textarea_field' ) );
		$wp_customize->add_control( "som_faq_{$i}_q", array( 'label' => sprintf( __( 'FAQ %d: Question', 'servantsofmary' ), $i ), 'section' => 'som_faq', 'type' => 'text' ) );
		$wp_customize->add_control( "som_faq_{$i}_a", array( 'label' => sprintf( __( 'FAQ %d: Answer', 'servantsofmary' ), $i ), 'section' => 'som_faq', 'type' => 'textarea' ) );
	}
}
add_action( 'customize_register', 'som_front_page_sections_register', 20 );
