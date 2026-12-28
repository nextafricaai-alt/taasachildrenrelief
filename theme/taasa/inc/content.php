<?php
/**
 * Homepage wording, figures and photos. Edit text here; the layout is in home-redesign.php.
 */

defined( 'ABSPATH' ) || exit;

function taasa_contact() {
	return array(
		'phone'    => '+256 775 188099',
		'email'    => 'info@taasachildrenrelief.org',
		'location' => 'Kitebi Star, Bunamwaya, Kampala District, Uganda',
	);
}

function taasa_programmes() {
	return array(
		array(
			'title' => 'Education for vulnerable children',
			'text'  => 'Many children miss school because their families cannot pay for fees, uniforms or books. We help them enrol, and we stay with them so they can remain in class.',
			'items' => array( 'Safe shelter and child protection', 'Emotional support and mentorship', 'School enrolment and learning materials', 'Continued educational and child support' ),
			'page'  => 'education-for-vulnerable-children',
			'link'  => 'See the education programme',
			'photo' => array( 'file' => 'school-books.webp', 'w' => 1280, 'h' => 720, 'alt' => 'Learning materials being handed over in front of a blackboard as pupils sit and watch' ),
		),
		array(
			'title' => 'Health and nutrition',
			'text'  => 'In underserved areas such as Karamoja, many children face hunger, malnutrition and little access to healthcare. We bring meals, food relief and basic care to them and their families.',
			'items' => array( 'Nutritious meals and feeding support', 'Emergency food relief for households', 'Health education and nutrition awareness', 'Essential healthcare and medical support' ),
			'page'  => 'health-and-nutrition-program',
			'link'  => 'See the health programme',
			'photo' => array( 'file' => 'health-visit.webp', 'w' => 1280, 'h' => 726, 'alt' => 'A Taasa team member sitting with mothers and a young child during a community visit' ),
		),
		array(
			'title' => 'Climate-resilient communities',
			'text'  => 'Deforestation, worn-out land and changing weather threaten the families we serve. We work with communities to plant trees and protect the resources their children will depend on.',
			'items' => array( 'Community tree planting and restoration', 'Community-led conservation', 'Environmental education and awareness', 'Climate resilience and sustainable practices' ),
			'page'  => 'climate-resilient-program',
			'link'  => 'See the climate programme',
			'photo' => array( 'file' => 'solar-borehole.webp', 'w' => 1400, 'h' => 933, 'alt' => 'Children collecting water at a borehole with a solar panel above it' ),
		),
	);
}

function taasa_campaigns() {
	return array(
		array(
			'title' => 'Back to school',
			'lead'  => array( '$25', 'gives one child a complete school kit: uniform, shoes, backpack, books and pens.' ),
			'more'  => array( array( '$100', 'School kits for 4 children' ), array( '$250', 'School kits for 10 children' ) ),
			'page'  => 'back-to-school-campaign',
			'cta'   => 'Give a school kit',
		),
		array(
			'title' => 'Feed a child',
			'lead'  => array( '$40', 'feeds one child for a month, with daily porridge, balanced meals and clean water.' ),
			'more'  => array( array( '$120', 'A month of meals for 3 children' ), array( '$400', 'A month of meals for 10 children' ) ),
			'page'  => 'feed-a-vulnerable-child',
			'cta'   => 'Feed a child',
		),
		array(
			'title' => 'Clean water',
			'lead'  => array( '$50', 'gives one family access to clean, safe water close to home.' ),
			'more'  => array( array( '$250', 'Borehole parts, repairs and water testing' ), array( '$1,000', 'Earthworks and materials for a valley dam' ) ),
			'page'  => 'clean-water-valley-dams-campaign',
			'cta'   => 'Give clean water',
		),
	);
}

function taasa_figures() {
	return array(
		array( '250+', 'children getting school meals' ),
		array( '130+', 'households given food relief' ),
		array( '400+', 'trees planted in communities' ),
	);
}

function taasa_reasons() {
	return array(
		'We develop solutions around the real needs of communities.',
		'We use resources responsibly and build trust.',
		'We work with partners to create greater impact.',
		'We welcome everyone who wants to contribute.',
	);
}
