<?php
/**
 * Approved COPY fallbacks for home chrome, hero, scenarios, solutions,
 * compact Approach and closing CTA.
 *
 * Seed source: content.json / COPY.md. Do not rewrite public English strings.
 *
 * ACF Free (later):
 * - get_field() string fields on the front page once they exist.
 * - Scenario / solution arrays stay in this helper until ACF Pro Repeaters.
 * - No Options page and no Repeater until the owner approves ACF Pro.
 */

if (!defined('ABSPATH')) {
	exit;
}

function sct_copy_map() {
	return array(
		'home.hero.eyebrow'            => 'Production support for indie & growing game studios',
		'home.hero.heading'            => 'We help game studios ship.',
		'home.hero.highlight'          => 'ship.',
		'home.hero.description'        => 'From your first game to your next big project. We help studios navigate modern production challenges, sharing practical knowledge and hands-on experience to build stronger, more independent teams.',
		'home.hero.primaryCTA'         => 'Let’s talk about your game ↗',
		'home.hero.secondaryCTA'       => 'Explore our services',
		'home.customerContext.heading' => 'Making games is hard enough.',
		'home.customerContext.intro'   => "Every project brings new challenges. Sometimes, it's not about making a better game, but finding a better way to make it.",
		'home.customerContext.closing' => "Whatever stage you're at, you don't have to figure it all out alone.",
		'home.solutions.heading'       => "Let's make production work for you.",
		'home.solutions.intro'         => "Every studio is different. We adapt our support to your needs, whether you're looking for expert guidance, hands-on production leadership or a fresh perspective.",
		'home.approach.eyebrow'        => 'APPROACH',
		'home.approach.heading'        => 'Expertise. Methodology. Technology.',
		'home.approach.description'    => 'We combine hands-on production experience with practical methodologies, automation and AI to help studios build smarter, more efficient ways of working.',
		'home.approach.secondaryCTA'   => 'Explore the approach ↗',
		'home.closing.heading'         => "Tell us what you're building.",
		'home.closing.description'     => "Let's talk about your game, your team and where you want to go next.",
		'home.closing.primaryCTA'      => "Let's talk about your game ↗",
		'footer.brand'                 => 'SCT Production',
	);
}

function sct_get_copy($key, $post_id = false) {
	$map      = sct_copy_map();
	$fallback = isset($map[$key]) ? $map[$key] : '';

	if (function_exists('get_field')) {
		$acf_key = 'sct_' . str_replace('.', '_', $key);
		$value   = get_field($acf_key, $post_id);
		if (is_string($value) && '' !== trim($value)) {
			return $value;
		}
	}

	return $fallback;
}

function sct_home_scenarios() {
	return array(
		array(
			'title'       => 'Your first big step',
			'description' => "You're finally bringing your own game to life. You have a passionate team and plenty of ideas, but you're still figuring out how to turn them into a manageable production.",
			'question'    => 'How do we turn our vision into a realistic production plan?',
		),
		array(
			'title'       => 'Growing pains',
			'description' => 'Your production is becoming more complex. Managing multiple development streams, coordinating a growing team and balancing competing priorities requires a different set of skills and a more structured approach.',
			'question'    => 'How do we manage increasing complexity without losing focus?',
		),
		array(
			'title'       => 'Getting back on track',
			'description' => "Milestones are slipping, priorities keep changing and it's becoming increasingly difficult to understand where your project really stands.",
			'question'    => 'What needs to change to get our production back on track?',
		),
		array(
			'title'       => 'Uncharted territory',
			'description' => "Console porting, animation production, external development or simply more complex production requirements. You're entering territory where your team has limited experience.",
			'question'    => "How do we approach something we've never done before?",
		),
		array(
			'title'       => 'Beyond the game',
			'description' => "You're preparing to approach publishers or potential partners. A compelling game vision needs to be backed by a credible production plan, realistic timelines and well-founded budget assumptions.",
			'question'    => 'Are our production plans ready for publisher conversations?',
		),
		array(
			'title'       => 'Experience when you need it',
			'description' => "Your team needs experienced production guidance, but hiring a full-time senior producer isn't necessarily the right step for your studio.",
			'question'    => 'How can we bring in the right experience without a full-time commitment?',
		),
	);
}

function sct_home_solutions() {
	return array(
		array(
			'title'       => 'Founder Partnership',
			'engagement'  => 'Expert Consultation · Ongoing Partnership',
			'description' => 'An experienced partner to discuss your ideas, navigate difficult decisions and build the foundations for a sustainable studio.',
			'scope'       => array(
				'Founder Advisory',
				'Team Structure & Ownership',
				'Scaling Strategy',
				'Operational Foundations',
			),
			'link'        => 'Explore service ↗',
			'route'       => '/games/founder-partnership',
			'glyph'       => '<path d="M16 3L29 16L16 29L3 16Z M16 11V21 M11 16H21"></path>',
		),
		array(
			'title'       => 'Production Recovery Assessment',
			'engagement'  => 'Focused Consulting',
			'description' => 'Get an independent perspective on your production. Understand where your project stands, whether your commitments are realistic and what needs to change.',
			'scope'       => array(
				'Project Health Assessment',
				'Commitment & Feasibility Review',
				'Recovery Recommendations',
			),
			'link'        => 'Explore service ↗',
			'route'       => '/games/recovery-assessment',
			'glyph'       => '<path d="M4 26V5 M4 26H28 M8 21L15 12L20 17L28 5"></path>',
		),
		array(
			'title'       => 'Production Leadership',
			'engagement'  => 'Ongoing Partnership · Guided Enablement',
			'description' => 'Bring experienced production leadership into your team or learn how to manage production independently by developing the skills, processes and tools your team needs.',
			'scope'       => array(
				'Fractional Production Leadership',
				'Production Enablement',
				'Planning & Production Control',
				'Team Alignment & Efficiency',
			),
			'link'        => 'Explore service ↗',
			'route'       => '/games/production-leadership',
			'glyph'       => '<path d="M3 5H13V15H3Z M19 5H29V15H19Z M11 22H21V30H11Z M8 15V18H24V15 M16 18V22"></path>',
		),
		array(
			'title'       => 'Pitch & Pre-sales Support',
			'engagement'  => 'Focused Consulting',
			'description' => "Give your game's vision a solid production foundation. Strengthen your production plans and pitch materials before approaching publishers or potential partners.",
			'scope'       => array(
				'Publisher Pitch Support',
				'Production Readiness Review',
				'Production Assumptions & Risks',
			),
			'link'        => 'Explore service ↗',
			'route'       => '/games/pitch-pre-sales',
			'glyph'       => '<path d="M4 26L26 4 M17 4H26V13 M5 10V27H22"></path>',
		),
	);
}

function sct_hero_heading_html() {
	$heading   = sct_get_copy('home.hero.heading', get_queried_object_id());
	$highlight = sct_get_copy('home.hero.highlight', get_queried_object_id());

	$safe_heading = esc_html($heading);
	$safe_mark    = esc_html($highlight);

	if ('' !== $safe_mark && false !== strpos($safe_heading, $safe_mark)) {
		return str_replace($safe_mark, '<em>' . $safe_mark . '</em>', $safe_heading);
	}

	return $safe_heading;
}

function sct_cta_label_html($label) {
	$label = (string) $label;
	$arrow = '↗';
	if (false !== strpos($label, $arrow)) {
		$text = trim(str_replace($arrow, '', $label));
		return esc_html($text) . ' <span class="sct-arrow" aria-hidden="true">' . $arrow . '</span>';
	}
	return esc_html($label);
}

/**
 * Service prev/next label: keep approved COPY, glue the arrow to the text.
 *
 * @param string $label Approved navigation label.
 * @return string
 */
function sct_service_nav_label_html($label) {
	$safe = esc_html((string) $label);
	if (0 === strpos($safe, '← ')) {
		$safe = '←&nbsp;' . substr($safe, 4);
	}
	if (' →' === substr($safe, -4)) {
		$safe = substr($safe, 0, -4) . '&nbsp;<span class="sct-nav-arrow" aria-hidden="true">→</span>';
	}
	return $safe;
}

function sct_route_url($route) {
	$route = (string) $route;
	if ('/#services' === $route || '#services' === $route) {
		return home_url('/#services');
	}
	return home_url($route);
}

/**
 * P0 service pages. Same template; only this map changes.
 *
 * @return array<string, array<string, mixed>>
 */
function sct_service_pages() {
	return array(
		'founder-partnership'     => array(
			'slug'       => 'founder-partnership',
			'title'      => 'Founder Partnership',
			'hero'       => array(
				'eyebrow'     => 'Founder Partnership',
				'heading'     => 'An experienced partner for your next big decision.',
				'description' => "Running a game studio means making decisions that go far beyond making games. You don't have to make all of them alone.",
				'primaryCTA'  => "Let's talk about your studio ↗",
			),
			'value'      => array(
				'heading'  => 'Build your studio. Your way.',
				'manifest' => 'An independent perspective. Practical knowledge. Your decisions.',
				'actions'  => array(
					'Navigate complex production decisions.',
					'Build a team with clear ownership.',
					'Develop the capabilities to grow.',
					'Find better ways of working.',
				),
			),
			'engagement' => array(
				'heading' => 'A conversation or a partnership.',
				'models'  => array(
					array(
						'label'       => 'On demand · Hourly',
						'title'       => 'Expert Consultation',
						'description' => 'Expert advice when you need it.',
					),
					array(
						'label'       => 'Ongoing · Retainer',
						'title'       => 'Ongoing Partnership',
						'description' => "Continuous support tailored to your studio's needs.",
					),
				),
			),
			'closing'    => array(
				'heading'     => "What's your next big decision?",
				'description' => "Let's talk about your studio and where you want to take it.",
				'primaryCTA'  => "Let's talk ↗",
			),
			'navigation' => array(
				array(
					'label' => '← All services',
					'route' => '/#services',
				),
				array(
					'label' => 'Production Recovery Assessment →',
					'route' => '/games/recovery-assessment',
				),
			),
		),
		'recovery-assessment'     => array(
			'slug'       => 'recovery-assessment',
			'title'      => 'Production Recovery Assessment',
			'hero'       => array(
				'eyebrow'     => 'Production Recovery Assessment',
				'heading'     => 'Understand where you stand. Find your way forward.',
				'description' => 'When production becomes unpredictable, making the right decisions gets harder. Get an independent perspective on your project and a clearer direction for what comes next.',
				'primaryCTA'  => "Let's talk about your project ↗",
			),
			'value'      => array(
				'heading'  => 'See the bigger picture.',
				'manifest' => 'Independent assessment. Evidence-based insights. Practical recommendations.',
				'actions'  => array(
					'Understand the real state of your production.',
					"Identify what's putting your project at risk.",
					'Find out if your commitments are still realistic.',
					'Explore your options and prioritize what comes next.',
				),
			),
			'engagement' => array(
				'heading' => 'Expertise when it matters.',
				'models'  => array(
					array(
						'label'       => 'Project-based · Hourly',
						'title'       => 'Focused Consulting',
						'description' => 'Expert support for a specific goal or challenge.',
					),
				),
			),
			'closing'    => array(
				'heading'     => 'Not sure where your project stands?',
				'description' => "Let's talk about what's happening and explore your options.",
				'primaryCTA'  => "Let's talk ↗",
			),
			'navigation' => array(
				array(
					'label' => '← Founder Partnership',
					'route' => '/games/founder-partnership',
				),
				array(
					'label' => 'Production Leadership →',
					'route' => '/games/production-leadership',
				),
			),
		),
		'production-leadership'   => array(
			'slug'       => 'production-leadership',
			'title'      => 'Production Leadership',
			'hero'       => array(
				'eyebrow'     => 'Production Leadership',
				'heading'     => 'Make production work for your team.',
				'description' => 'Bring experienced production leadership into your team or learn how to run production independently. We work with you to build a way of working that fits your game and your people.',
				'primaryCTA'  => "Let's talk about your team ↗",
			),
			'value'      => array(
				'heading'  => 'Keep your production moving.',
				'manifest' => 'Practical experience. Shared knowledge. Stronger teams.',
				'actions'  => array(
					'Turn your roadmap into a realistic plan.',
					'Keep teams aligned and working at a sustainable pace.',
					'Stay ahead of risks and dependencies.',
					'Keep publishers and stakeholders in the loop.',
				),
			),
			'engagement' => array(
				'heading' => 'Work with us. Learn with us.',
				'models'  => array(
					array(
						'label'       => 'Fractional leadership · Retainer',
						'title'       => 'Ongoing Partnership',
						'description' => "Continuous support tailored to your studio's needs.",
					),
					array(
						'label'       => 'Coaching & implementation · Hourly',
						'title'       => 'Guided Enablement',
						'description' => 'Learn by doing, with experienced guidance and practical tools.',
					),
				),
			),
			'closing'    => array(
				'heading'     => 'What would make your production run better?',
				'description' => "Let's talk about your team and the support you need.",
				'primaryCTA'  => "Let's talk ↗",
			),
			'navigation' => array(
				array(
					'label' => '← Production Recovery Assessment',
					'route' => '/games/recovery-assessment',
				),
				array(
					'label' => 'Pitch & Pre-sales Support →',
					'route' => '/games/pitch-pre-sales',
				),
			),
		),
		'pitch-pre-sales'         => array(
			'slug'       => 'pitch-pre-sales',
			'title'      => 'Pitch & Pre-sales Support',
			'hero'       => array(
				'eyebrow'     => 'Pitch & Pre-sales Support',
				'heading'     => 'Give your pitch a solid production foundation.',
				'description' => "Your game has a vision. Make sure your production plans tell an equally convincing story. We help you prepare for conversations with publishers and potential partners.",
				'primaryCTA'  => "Let's talk about your pitch ↗",
			),
			'value'      => array(
				'heading'  => 'Be ready for the next conversation.',
				'manifest' => 'Clear assumptions. Credible plans. Better conversations.',
				'actions'  => array(
					'Strengthen the production side of your pitch.',
					'Build confidence in your timelines and budget assumptions.',
					'Spot gaps in your production plans.',
					'Understand the risks behind your proposed milestones.',
				),
			),
			'engagement' => array(
				'heading' => 'A fresh perspective before you pitch.',
				'models'  => array(
					array(
						'label'       => 'Project-based · Hourly',
						'title'       => 'Focused Consulting',
						'description' => 'Expert support for a specific goal or challenge.',
					),
				),
			),
			'closing'    => array(
				'heading'     => 'Getting ready to pitch?',
				'description' => "Let's talk about your game and the plans behind it.",
				'primaryCTA'  => "Let's talk ↗",
			),
			'navigation' => array(
				array(
					'label' => '← Production Leadership',
					'route' => '/games/production-leadership',
				),
				array(
					'label' => 'All services →',
					'route' => '/#services',
				),
			),
		),
	);
}

function sct_service_slugs() {
	return array_keys(sct_service_pages());
}

function sct_current_service() {
	$slug = '';
	if (function_exists('get_queried_object')) {
		$object = get_queried_object();
		if ($object && !empty($object->post_name)) {
			$slug = (string) $object->post_name;
		}
	}

	$pages = sct_service_pages();
	return isset($pages[$slug]) ? $pages[$slug] : null;
}

function sct_is_service_page() {
	if (!function_exists('is_page') || !is_page()) {
		return false;
	}
	$object = get_queried_object();
	return $object && !empty($object->post_name) && in_array($object->post_name, sct_service_slugs(), true);
}

function sct_approach_page() {
	return array(
		'eyebrow'        => 'Approach',
		'headingLines'   => array('Expertise.', 'Methodology.', 'Technology.'),
		'manifest'       => 'Sometimes the right solution is already in your toolbox. Sometimes we need to build something new.',
		'pillarsHeading' => 'Production is more than management.',
		'pillars'        => array(
			array(
				'title'       => 'Expertise.',
				'lead'        => 'Experience worth sharing.',
				'description' => 'Hands-on production experience, lessons learned from real projects and practical knowledge your team can build on.',
			),
			array(
				'title'       => 'Methodology.',
				'lead'        => 'Your team. Your way of working.',
				'description' => 'We adapt production practices to your game, your people and your studio. Not the other way around.',
			),
			array(
				'title'       => 'Technology.',
				'lead'        => 'Tools should work for people.',
				'description' => 'We combine production tools, automation and AI solutions to simplify workflows, improve visibility and support better decisions.',
			),
		),
		'automation'     => array(
			'eyebrow'     => 'AI & Automation',
			'heading'     => 'Less managing. More making.',
			'description' => "Technology shouldn't add another layer of complexity. It should give your team more time to focus on what matters.",
			'examples'    => array(
				'Production intelligence',
				'Knowledge & documentation',
				'Workflow automation',
				'Custom production tools',
			),
		),
		'closing'        => array(
			'heading'     => 'Find a better way to make games.',
			'description' => "Let's explore what could work better for your studio.",
			'primaryCTA'  => "Let's talk about your studio ↗",
		),
	);
}

function sct_my_story_page() {
	return array(
		'eyebrow'        => 'My Story',
		'heading'        => 'Every project has something to teach us.',
		'paragraphs'     => array(
			'Working in game development is a dream for many. Turning that dream into a career took years of hard work, learning and curiosity.',
			'My journey started in software development, where I had the opportunity to explore different roles and work on a variety of digital products. By the time I moved into game development, I had gained valuable experience and a broader understanding of what makes digital products successful.',
			"Today, after working on a range of game projects, I bring together lessons from both worlds, with a belief that people come first and there's rarely just one right way to do things.",
		),
		'manifest'       => 'SCT Production is my way of sharing that experience while continuing to explore better ways of making games.',
		'storiesHeading' => 'Lessons from real production.',
		'storiesCTA'     => 'Read story ↗',
		'exploreCTA'     => 'Explore all insights ↗',
		'gamesHeading'   => "Games I've worked on.",
		// Personal experience projects (not SCT contracts). Order from portfolio.json.
		'games'          => array(
			array(
				'slug'       => 'timberborn',
				'title'      => 'Timberborn',
				'steam_url'  => 'https://store.steampowered.com/app/1062090/',
				'competency' => 'Release Preparation & Production Coordination',
				'asset'      => 'assets/images/portfolio/timberborn.webp',
				'width'      => 920,
				'height'     => 430,
			),
			array(
				'slug'       => 'rogue-waters',
				'title'      => 'Rogue Waters',
				'steam_url'  => 'https://store.steampowered.com/app/1691190/',
				'competency' => 'Development Coordination & Release Delivery',
				'asset'      => 'assets/images/portfolio/rogue-waters.webp',
				'width'      => 920,
				'height'     => 430,
			),
			array(
				'slug'       => 'scythe',
				'title'      => 'Scythe: Digital Edition',
				'steam_url'  => 'https://store.steampowered.com/app/718560/',
				'competency' => 'Live Operations & Production Management',
				'asset'      => 'assets/images/portfolio/scythe.webp',
				'width'      => 460,
				'height'     => 215,
			),
			array(
				'slug'       => 'solasta',
				'title'      => 'Solasta: Crown of the Magister',
				'steam_url'  => 'https://store.steampowered.com/app/1096530/',
				'competency' => 'Console Porting & Certification',
				'asset'      => 'assets/images/portfolio/solasta.webp',
				'width'      => 920,
				'height'     => 430,
			),
			array(
				'slug'       => 'broken-roads',
				'title'      => 'Broken Roads',
				'steam_url'  => 'https://store.steampowered.com/app/1403440/',
				'competency' => 'Production Recovery & Team Leadership',
				'asset'      => 'assets/images/portfolio/broken-roads.webp',
				'width'      => 460,
				'height'     => 215,
			),
		),
		'socialHeading'  => 'Let’s stay connected.',
		'socials'        => array(
			array(
				'label' => 'LinkedIn ↗',
				'url'   => 'https://www.linkedin.com/in/bskotarek/',
			),
			array(
				'label' => 'GitHub ↗',
				'url'   => 'https://github.com/Smok3b',
			),
		),
	);
}

/**
 * Contact page copy from COPY.md / content.json. Do not rewrite.
 *
 * ACF Free (later): individual text fields may override these strings.
 */
function sct_contact_page() {
	return array(
		'heading'     => "Tell us what you're building.",
		'description' => "Whether you have a specific challenge in mind or just want to explore your options, let's start with a conversation.",
		'tabs'        => array(
			array(
				'title'       => 'Send a message',
				'description' => 'Tell us a little about your project.',
			),
			array(
				'title'       => 'Book a call',
				'description' => "Let's meet and talk about your ideas.",
			),
		),
		'fields'      => array(
			array(
				'label'       => 'Name',
				'placeholder' => 'Your name',
				'required'    => true,
			),
			array(
				'label'       => 'Email',
				'placeholder' => 'Your email address',
				'required'    => true,
			),
			array(
				'label'       => 'What are you working on?',
				'placeholder' => 'A little about your game, your team or your current challenge...',
				'required'    => true,
			),
		),
		'submit'      => 'Send message ↗',
		'booking'     => array(
			'heading'             => 'An introductory conversation.',
			'duration'            => '30 minutes',
			'durationProvisional' => true,
			'mode'                => 'Online',
			'description'         => 'An opportunity to get to know each other, discuss your project and explore how we could work together.',
			'provider'            => null,
		),
		'socialPrompt' => 'Prefer to connect on social media?',
		'socialCTA'    => 'Connect on LinkedIn ↗',
		'socialUrl'    => 'https://www.linkedin.com/in/bskotarek/',
	);
}

/**
 * Honest Privacy placeholder — not a legal policy.
 * Owner must supply approved text in the page editor before data collection.
 */
function sct_privacy_placeholder() {
	return 'Owner-approved Privacy Policy text has not been supplied yet. This page intentionally does not invent legal policy. Publish the approved Privacy Policy here before collecting personal data through the contact form or any other channel on this site.';
}

/**
 * Insights archive copy from COPY.md / content.json.
 */
function sct_insights_page() {
	return array(
		'eyebrow'       => 'INSIGHTS',
		'heading'      => 'Lessons from real production.',
		'description'  => 'Experiences, perspectives and experiments. Exploring better ways of making games.',
		'storyCTA'     => 'Read story ↗',
		'experimentCTA'=> 'Explore project ↗',
		'articleBack'  => 'Back to insights ↗',
	);
}
