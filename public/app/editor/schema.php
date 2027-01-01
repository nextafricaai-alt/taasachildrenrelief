<?php
/**
 * What the editor can change. Each section is one screen; each field points at a place in the content files:
 * 'about.title' is "title" in about.json.
 *
 * Field types: text (one line), long (a paragraph), url, email, choice, photo and list.
 * A list holds texts ('item' => 'text' or 'long'), photos ('item' => 'photo') or groups ('fields' => ...).
 */

declare(strict_types=1);

function editor_sections(): array {
	$text   = fn( string $at, string $label, array $more = array() ): array => array( 'at' => $at, 'type' => 'text', 'label' => $label ) + $more;
	$long   = fn( string $at, string $label, array $more = array() ): array => array( 'at' => $at, 'type' => 'long', 'label' => $label ) + $more;
	$photo  = fn( string $at, string $label, array $more = array() ): array => array( 'at' => $at, 'type' => 'photo', 'label' => $label ) + $more;
	$list   = fn( string $at, string $label, string $one, array $more ): array => array( 'at' => $at, 'type' => 'list', 'label' => $label, 'one' => $one ) + $more;
	$hero   = fn( string $at ): array => array(
		$photo( "$at.hero", 'Photo at the top', array( 'focus' => true, 'wide' => true ) ),
		array( 'at' => "$at.hero.tint", 'type' => 'choice', 'label' => 'Colour of the paint behind the top photo', 'options' => array( 'brown' => 'Orange', 'brown-deep' => 'Pink', 'green' => 'Green', 'teal' => 'Blue', 'ochre' => 'Yellow' ) ),
	);
	$faqs   = fn( string $at ): array => $list( $at, 'Questions and answers', 'question', array( 'min' => 1, 'max' => 30, 'fields' => array( $text( 'question', 'Question' ), $long( 'answer', 'Answer' ) ) ) );
	$lines  = fn( string $at, string $label, string $one, int $max ): array => $list( $at, $label, $one, array( 'min' => 1, 'max' => $max, 'item' => 'text' ) );
	$paras  = fn( string $at, string $label ): array => $list( $at, $label, 'paragraph', array( 'min' => 1, 'max' => 8, 'item' => 'long' ) );
	$people = fn( string $at, string $label, int $max ): array => $list( $at, $label, 'person', array( 'min' => 0, 'max' => $max, 'help' => 'Only add people who agreed to be shown here. The section stays hidden while this is empty.', 'fields' => array( $text( 'name', 'Name', array( 'max' => 60 ) ), $text( 'role', 'Role', array( 'max' => 60, 'help' => 'For example: Chairperson' ) ), $photo( 'photo', 'Portrait photo', array( 'focus' => true, 'optional' => true, 'describe' => false ) ) ) ) );
	$number = array( 'max' => 12, 'help' => 'For example 250+' );

	$sections = array(
		'home'         => array(
			'group'  => 'Pages',
			'title'  => 'Home',
			'page'   => '/',
			'fields' => array(
				$text( 'home.hero.label', 'Small label at the top', array( 'max' => 40 ) ),
				$text( 'home.hero.title', 'Big words at the top', array( 'max' => 60 ) ),
				$photo( 'home.hero.photo', 'Photo at the top', array( 'focus' => true ) ),
				$text( 'home.hero.button', 'Button at the top', array( 'max' => 30 ) ),
				$text( 'home.impact.label', 'Impact numbers: small label', array( 'max' => 40 ) ),
				$text( 'home.impact.title', 'Impact numbers: heading' ),
				$list( 'home.figures', 'Impact numbers', 'number', array( 'min' => 4, 'max' => 4, 'fields' => array( $text( 'number', 'Number', $number ), $text( 'label', 'What it counts', array( 'max' => 60 ) ) ) ) ),
				$text( 'home.about.title', 'About: heading' ),
				$long( 'home.about.lead', 'About: first sentence' ),
				$long( 'home.about.text', 'About: more' ),
				$photo( 'home.about.photo', 'About: photo' ),
				$text( 'home.programmes_label', 'Programmes: small label', array( 'max' => 40 ) ),
				$text( 'home.programmes_title', 'Heading above the programmes' ),
				$text( 'home.feature.title', 'Prosthetic legs: heading' ),
				$long( 'home.feature.text', 'Prosthetic legs: text' ),
				$text( 'home.feature.number', 'Prosthetic legs: big number', $number ),
				$text( 'home.feature.label', 'Prosthetic legs: words beside the number', array( 'max' => 60 ) ),
				$text( 'home.feature.button', 'Prosthetic legs: button', array( 'max' => 30 ) ),
				$photo( 'home.feature.photo', 'Prosthetic legs: photo' ),
				$text( 'home.give.title', 'Giving: heading', array( 'help' => 'Also used on the Ways to give page.' ) ),
				$long( 'home.give.text', 'Giving: text' ),
				$text( 'home.testimonials.title', 'Testimonials: heading' ),
				$list( 'home.testimonials.items', 'Testimonials', 'testimonial', array( 'min' => 0, 'max' => 8, 'help' => 'Real words from real people who agreed to be named here. The section stays hidden while this is empty.', 'fields' => array( $long( 'quote', 'What they said', array( 'max' => 320 ) ), $text( 'name', 'Name', array( 'max' => 60 ) ), $text( 'role', 'Who they are', array( 'max' => 80, 'optional' => true, 'help' => 'For example: Teacher, Karamoja' ) ) ) ) ),
				$text( 'home.partners.title', 'Partner logos: heading', array( 'help' => 'The partners are also shown on the About us page.' ) ),
				$list( 'home.partners.items', 'Partner logos', 'partner', array( 'min' => 0, 'max' => 16, 'help' => 'Only add partners who agreed to be shown. The strip stays hidden while this is empty.', 'fields' => array( $text( 'name', 'Name', array( 'max' => 60 ) ), $photo( 'logo', 'Logo, in colour or black', array( 'optional' => true, 'describe' => false ) ), array( 'at' => 'link', 'type' => 'url', 'label' => 'Their website', 'optional' => true ) ) ) ),
				$text( 'home.partner.title', 'Partner with us: heading' ),
				$long( 'home.partner.text', 'Partner with us: text' ),
				$lines( 'home.partner.reasons', 'Partner with us: reasons', 'reason', 8 ),
				$photo( 'home.partner.photo', 'Partner with us: photo' ),
				...array_merge( ...array_map( fn( string $key, string $name ): array => array( $text( "home.closing.$key.title", "$name card: heading", array( 'max' => 40 ) ), $text( "home.closing.$key.link", "$name card: link", array( 'max' => 40 ) ), $photo( "home.closing.$key.photo", "$name card: photo" ) ), array( 'team', 'volunteer' ), array( 'Team', 'Volunteer' ) ) ),
			),
		),
		'about'        => array(
			'group'  => 'Pages',
			'title'  => 'About us',
			'page'   => '/about',
			'fields' => array(
				$text( 'about.title', 'Heading' ),
				...$hero( 'about' ),
				$text( 'about.story_label', 'Our story: small label', array( 'max' => 40 ) ),
				$text( 'about.story_title', 'Our story: heading' ),
				$paras( 'about.intro', 'Our story: text' ),
				$list( 'about.chapters', 'Our story: chapters', 'chapter', array( 'min' => 1, 'max' => 10, 'fields' => array( $text( 'title', 'Heading', array( 'max' => 60 ) ), $long( 'text', 'Text' ), $photo( 'photo', 'Photo', array( 'focus' => true ) ) ) ) ),
				$text( 'about.next.title', 'End of the story: heading' ),
				$long( 'about.next.text', 'End of the story: text' ),
				$text( 'about.next.button', 'End of the story: button', array( 'max' => 30 ) ),
				...array_merge( ...array_map( fn( string $key, string $name ): array => array( $text( "about.purpose.{$key}_title", "$name: heading", array( 'help' => 'Also shown on the Home page.' ) ), $long( "about.purpose.$key", "$name: text" ) ), array( 'vision', 'mission', 'reach' ), array( 'Vision', 'Mission', 'Reach' ) ) ),
				$text( 'about.team.label', 'Team: small label', array( 'max' => 40 ) ),
				$text( 'about.team.title', 'Team: heading' ),
				$people( 'about.team.items', 'Team', 24 ),
				$text( 'about.board.label', 'Board: small label', array( 'max' => 40 ) ),
				$text( 'about.board.title', 'Board: heading' ),
				$people( 'about.board.items', 'Board members and directors', 16 ),
				$text( 'about.reels.title', 'Behind the scenes: heading' ),
				$long( 'about.reels.text', 'Behind the scenes: text' ),
				...array_map( fn( int $n ): array => $text( "about.reels.items.$n.title", 'Behind the scenes: name of clip ' . ( $n + 1 ), array( 'max' => 40 ) ), array_keys( content( 'about' )['reels']['items'] ) ),
				$text( 'about.projects.title', 'Impact: heading' ),
				$list( 'about.projects.items', 'Impact cards', 'card', array( 'min' => 1, 'max' => 12, 'fields' => array( $text( 'title', 'Name of the project', array( 'max' => 60 ) ), $text( 'number', 'Impact number', $number ), $text( 'label', 'What the number counts', array( 'max' => 60 ) ), $long( 'summary', 'Short summary', array( 'max' => 220 ) ), $photo( 'photo', 'Photo', array( 'focus' => true ) ) ) ) ),
				$text( 'about.leaders.title', 'Government leaders: heading' ),
				$long( 'about.leaders.text', 'Government leaders: text' ),
				$list( 'about.leaders.photos', 'Government leaders: photos', 'photo', array( 'min' => 1, 'max' => 6, 'item' => 'photo' ) ),
				$text( 'about.video.title', 'Video: heading' ),
				$long( 'about.video.text', 'Video: text' ),
				$text( 'about.gallery.title', 'Photos: heading' ),
				$list( 'about.gallery.photos', 'Photos', 'photo', array( 'min' => 1, 'max' => 12, 'item' => 'photo' ) ),
				$text( 'about.pillars_title', 'Heading above the programmes' ),
			),
		),
		'what-we-do'   => array(
			'group'  => 'Pages',
			'title'  => 'Programmes',
			'page'   => '/programmes',
			'fields' => array( $text( 'pages.programmes.title', 'Heading' ), $long( 'pages.programmes.text', 'Text under the heading' ), ...$hero( 'pages.programmes' ), ...array( $text( 'pages.programmes.work_title', 'Heading above our work' ) ) ),
		),
		'projects'     => array(
			'group'  => 'Pages',
			'title'  => 'Done projects',
			'page'   => '/projects',
			'fields' => array(
				$text( 'pages.projects.title', 'Heading' ),
				$long( 'pages.projects.text', 'Text under the heading' ),
				...$hero( 'pages.projects' ),
				$list( 'projects', 'Finished projects', 'project', array( 'min' => 1, 'max' => 30, 'fields' => array( $text( 'title', 'Name of the project', array( 'max' => 60 ) ), $text( 'place', 'Place', array( 'max' => 60, 'optional' => true ) ), $text( 'partner', 'Partner', array( 'max' => 80, 'optional' => true ) ), $text( 'number', 'Impact number', array( 'optional' => true ) + $number ), $text( 'label', 'What the number counts', array( 'max' => 80, 'optional' => true ) ), $long( 'text', 'What was done' ), $photo( 'photo', 'Main photo', array( 'focus' => true ) ), $list( 'photos', 'More photos', 'photo', array( 'min' => 0, 'max' => 6, 'item' => 'photo' ) ) ) ) ),
				$text( 'pages.projects.next_title', 'End of the page: heading' ),
				$long( 'pages.projects.next_text', 'End of the page: text' ),
				$text( 'pages.projects.button', 'End of the page: button', array( 'max' => 30 ) ),
			),
		),
		'donate'       => array(
			'group'  => 'Pages',
			'title'  => 'Ways to give',
			'page'   => '/donate',
			'fields' => array( $text( 'pages.donate.hero_words', 'Big words at the top', array( 'max' => 24 ) ), ...$hero( 'pages.donate' ), ...array( $text( 'pages.donate.title', 'Heading above the payment details' ), $long( 'pages.donate.text', 'Short description for search engines' ) ) ),
		),
		'get-involved' => array(
			'group'  => 'Pages',
			'title'  => 'Get involved',
			'page'   => '/get-involved',
			'fields' => array(
				$text( 'pages.get_involved.title', 'Heading' ),
				$long( 'pages.get_involved.text', 'Text under the heading' ),
				...$hero( 'pages.get_involved' ),
				$list(
					'pages.get_involved.ways',
					'Cards and their forms',
					'card',
					array(
						'min'    => 1,
						'max'    => 8,
						'unique' => 'title',
						'fields' => array(
							$text( 'title', 'Name', array( 'max' => 60, 'help' => 'Also the subject of the emails you receive.' ) ),
							$long( 'text', 'Text' ),
							$text( 'cta', 'Button', array( 'max' => 40 ) ),
							$text( 'form_title', 'Heading of the form', array( 'max' => 60 ) ),
							$list( 'fields', 'Questions in the form', 'question', array( 'min' => 1, 'max' => 6, 'fields' => array( $text( 'label', 'Question', array( 'max' => 120 ) ), $list( 'options', 'Answers to choose from', 'answer', array( 'min' => 0, 'max' => 12, 'item' => 'text', 'optional' => true, 'help' => 'Leave empty to let people type their own answer.' ) ) ) ) ),
						),
					)
				),
			),
		),
		'gallery'      => array(
			'group'  => 'Pages',
			'title'  => 'Gallery',
			'page'   => '/gallery',
			'fields' => array(
				$text( 'pages.gallery.title', 'Heading' ),
				$long( 'pages.gallery.text', 'Text under the heading' ),
				...$hero( 'pages.gallery' ),
				$list( 'gallery', 'Albums', 'album', array( 'min' => 1, 'max' => 20, 'fields' => array( $text( 'title', 'Name of the album', array( 'max' => 80 ) ), $list( 'photos', 'Photos', 'photo', array( 'min' => 1, 'max' => 40, 'item' => 'photo' ) ) ) ) ),
			),
		),
		'faqs'         => array(
			'group'  => 'Pages',
			'title'  => 'Questions and answers',
			'page'   => '/faqs',
			'fields' => array( $text( 'pages.faqs.title', 'Heading' ), $long( 'pages.faqs.text', 'Text under the heading' ), ...$hero( 'pages.faqs' ), ...array( $faqs( 'faqs' ) ) ),
		),
		'contact'      => array(
			'group'  => 'Pages',
			'title'  => 'Contact',
			'page'   => '/contact',
			'fields' => array( $text( 'pages.contact.title', 'Heading' ), $long( 'pages.contact.text', 'Text under the heading' ), ...$hero( 'pages.contact' ), ...array( $lines( 'pages.contact.topics', 'Subjects people can choose in the form', 'subject', 12 ) ) ),
		),
	);

	foreach ( content( 'programmes' ) as $slug => $programme ) {
		$at                             = "programmes.$slug";
		$sections[ "programme-$slug" ] = array(
			'group'  => 'Our work',
			'title'  => $programme['title'],
			'page'   => "/programmes/$slug",
			'fields' => array(
				$text( "$at.title", 'Name' ),
				$long( "$at.summary", 'Short summary', array( 'help' => 'Shown on the Home, About us and Programmes pages.' ) ),
				$lines( "$at.highlights", 'Short points', 'point', 6 ),
				$list( "$at.results", 'Impact numbers', 'number', array( 'min' => 0, 'max' => 4, 'fields' => array( $text( 'number', 'Number', $number ), $text( 'label', 'What it counts', array( 'max' => 60 ) ) ) ) ),
				$text( "$at.link", 'Link to this page', array( 'max' => 60 ) ),
				...$hero( $at ),
				$paras( "$at.intro", 'Introduction' ),
				$photo( "$at.photo", 'Photo beside the introduction' ),
				$list( "$at.areas", 'How we help', 'part', array( 'min' => 1, 'max' => 8, 'fields' => array( $text( 'title', 'Heading' ), $long( 'text', 'Text' ) ) ) ),
				$text( "$at.promise.title", 'Our promise: heading' ),
				$paras( "$at.promise.text", 'Our promise: text' ),
				$photo( "$at.second_photo", 'Our promise: photo' ),
				$faqs( "$at.faqs" ),
			),
		);
	}

	foreach ( content( 'campaigns' ) as $slug => $campaign ) {
		$at                            = "campaigns.$slug";
		$sponsor                       = isset( $campaign['form'] );
		$maybe                         = $sponsor ? array( 'optional' => true, 'help' => 'Leave the amount empty to hide it.' ) : array();
		$sections[ "campaign-$slug" ] = array(
			'group'  => 'Programmes and giving',
			'title'  => $campaign['title'],
			'page'   => "/give/$slug",
			'fields' => array(
				$text( "$at.title", 'Name', array( 'max' => 60 ) + ( empty( $campaign['programme'] ) ? array() : array( 'help' => 'Also shown in the menu.' ) ) ),
				$text( "$at.heading", 'Heading' ),
				$long( "$at.intro", 'Text under the heading' ),
				...$hero( $at ),
				$text( "$at.lead.amount", 'Main gift: amount', array( 'max' => 16 ) + $maybe ),
				$long( "$at.lead.text", 'Main gift: what it does', $sponsor ? array( 'optional' => true ) : array() ),
				$text( "$at.cta", 'Button', array( 'max' => 40 ) ),
				...$sponsor ? array( $text( "$at.form.title", 'Form: heading' ), $long( "$at.form.text", 'Form: text beside it' ) ) : array( $list( "$at.tiers", 'Other gifts', 'gift', array( 'min' => 1, 'max' => 8, 'help' => 'The first two also appear on the giving cards.', 'fields' => array( $text( 'amount', 'Amount', array( 'max' => 16 ) ), $text( 'text', 'What it does' ) ) ) ) ),
				$lines( "$at.provides", 'What a gift provides', 'item', 12 ),
				$photo( "$at.photo", 'Photo' ),
			),
		);
	}

	$optional               = array( 'optional' => true );
	$sections['details']  = array(
		'group'  => 'Whole website',
		'title'  => 'Contact details and social media',
		'page'   => '/contact',
		'fields' => array(
			$text( 'site.phone', 'Phone number', array( 'max' => 40 ) ),
			array( 'at' => 'site.email', 'type' => 'email', 'label' => 'Email address shown on the website' ),
			$text( 'site.location', 'Address' ),
			array( 'at' => 'site.form_to', 'type' => 'email', 'label' => 'Send messages from the forms to', 'help' => 'Everything visitors send with a form goes to this inbox.' ),
			...array_map(
				fn( string $key, string $label ): array => array( 'at' => "site.social.$key", 'type' => 'url', 'label' => $label, 'help' => 'Full address, starting with https://. Leave empty to hide the icon.' ) + $optional,
				array( 'facebook', 'instagram', 'x', 'youtube', 'linkedin', 'tiktok' ),
				array( 'Facebook page', 'Instagram page', 'X page', 'YouTube channel', 'LinkedIn page', 'TikTok page' )
			),
			$long( 'site.description', 'Description of the website for search engines' ),
		),
	);
	$sections['payments'] = array(
		'group'  => 'Whole website',
		'title'  => 'Payment details',
		'page'   => '/donate',
		'note'   => 'This is where donors send money. Changing it asks for your password again.',
		'fields' => array(
			array( 'at' => 'site.donate_url', 'type' => 'url', 'label' => 'Online payment page', 'help' => 'Every “Donate online” button opens this address.' ),
			$text( 'site.bank.account_name', 'Account name' ),
			$text( 'site.bank.account_usd', 'Account number, US dollars', array( 'max' => 40, 'help' => 'While both numbers are empty, donors are asked to email you.' ) + $optional ),
			$text( 'site.bank.account_ugx', 'Account number, Uganda shillings', array( 'max' => 40 ) + $optional ),
			$text( 'site.bank.bank_name', 'Bank' ),
			$text( 'site.bank.swift', 'SWIFT code', array( 'max' => 11 ) ),
			$text( 'site.bank.country', 'Country' ),
		),
	);
	return $sections;
}
