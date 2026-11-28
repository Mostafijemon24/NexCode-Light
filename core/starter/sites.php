<?php
/**
 * Starter site definitions.
 *
 * Each site lists its palette, fonts and pages. A page is a list of sections;
 * a section is array( builder, arguments ) and is rendered by the matching
 * NexCode_Starter::s_{builder}() method. All copy is placeholder text meant to
 * be replaced.
 *
 * @package NexCode_Light
 */

defined( 'ABSPATH' ) || exit;

$contact_info = array(
	array( 'map-marker-alt', '120 Market Street, Suite 400, Springfield' ),
	array( 'phone', '(555) 010-0199' ),
	array( 'envelope', 'hello@example.com' ),
	array( 'clock', 'Mon – Fri, 9:00 – 18:00' ),
);

$contact_page = function ( $title, $text ) use ( $contact_info ) {
	return array(
		'title'    => 'Contact',
		'sections' => array(
			array( 'page_hero', array( 'eyebrow' => 'Contact', 'title' => $title, 'text' => $text ) ),
			array( 'contact', array( 'title' => 'Talk to us', 'text' => 'Call, write or drop by. We answer every message within one business day.', 'info' => $contact_info ) ),
		),
	);
};

$blog_page = array( 'title' => 'Blog', 'sections' => array() );

$testimonials = function ( $title, $a, $b, $c ) {
	return array(
		'testimonials',
		array(
			'eyebrow' => 'Testimonials',
			'title'   => $title,
			'items'   => array(
				array( $a, 'Jordan Ellis', 'Operations Director' ),
				array( $b, 'Priya Raman', 'Founder' ),
				array( $c, 'Marcus Lee', 'Customer since 2021' ),
			),
		),
	);
};

return array(

	/* ----------------------------------------------------------------------- */
	'agency' => array(
		'name'         => 'Agency',
		'category'     => 'Business',
		'tagline'      => 'Bold studio site with a split hero, services, process and case studies.',
		'palette'      => array( 'primary' => '#e8532b', 'hover' => '#c9401c', 'secondary' => '#14213d', 'heading' => '#111827', 'text' => '#4b5563', 'alt' => '#f6f5f2' ),
		'fonts'        => array( 'Sora', 'Inter', '700' ),
		'cta'          => array( 'Start a project', '#' ),
		'footer_title' => '{site}',
		'footer_text'  => 'An independent studio designing brands, websites and campaigns that people remember.',
		'contact'      => $contact_info,
		'pages'        => array(
			'home'     => array(
				'title'    => 'Home',
				'sections' => array(
					array( 'hero', array( 'style' => 'split', 'eyebrow' => 'Design & growth studio', 'title' => 'Brands that look sharp and sell harder', 'text' => 'We pair strategy with craft to build identities, websites and campaigns that move the numbers you care about.', 'buttons' => array( array( 'See our work', '#' ), array( 'How we work', '#' ) ) ) ),
					array( 'stats', array( 'bg' => 'dark', 'items' => array( array( 180, '+', 'Projects delivered' ), array( 12, '', 'Years in business' ), array( 96, '%', 'Client retention' ), array( 24, '', 'Industry awards' ) ) ) ),
					array( 'features', array( 'eyebrow' => 'What we do', 'title' => 'One team for the whole journey', 'text' => 'From the first workshop to launch day and beyond, the same people stay on your project.', 'items' => array( array( 'bullseye', 'Brand strategy', 'Positioning, naming and messaging that give your business a clear point of view.' ), array( 'pen-nib', 'Identity design', 'Logos, type and color systems built to work everywhere your brand shows up.' ), array( 'code', 'Web design & build', 'Fast, accessible websites that are easy for your team to keep up to date.' ), array( 'chart-line', 'Performance marketing', 'Search, social and email campaigns measured against revenue, not vanity metrics.' ), array( 'camera', 'Content production', 'Photography, video and copy made by specialists who know your audience.' ), array( 'sync', 'Ongoing support', 'Monthly improvement sprints so the work keeps getting better after launch.' ) ) ) ),
					array( 'split', array( 'bg' => 'alt', 'eyebrow' => 'Why us', 'title' => 'Senior people, plain language, shipped on time', 'text' => 'You work directly with the designers and developers doing the work. No account layers, no surprises on the invoice.', 'bullets' => array( 'Fixed scope and price before we start', 'Weekly demos you can click through', 'Everything handed over, nothing locked in' ), 'buttons' => array( array( 'Meet the team', '#' ) ) ) ),
					array( 'features', array( 'eyebrow' => 'Process', 'title' => 'Four steps from idea to launch', 'numbered' => true, 'plain' => true, 'cols' => 4, 'items' => array( array( '', 'Discover', 'We learn your market, customers and goals in a focused workshop.' ), array( '', 'Define', 'A clear plan: what we will build, in what order, and why.' ), array( '', 'Design', 'Concepts become a working product you can review every week.' ), array( '', 'Deliver', 'We launch, measure and refine against the targets we agreed.' ) ) ) ),
					$testimonials( 'Clients who came back for more', 'They rebuilt our site in six weeks and enquiries doubled in the first quarter. The process was calm from start to finish.', 'The first agency that explained every decision in terms of our business. We finally understand our own brand.', 'Honest advice, beautiful work and deadlines that were actually met. We have used them for three projects now.' ),
					array( 'posts', array( 'eyebrow' => 'Journal', 'title' => 'Notes from the studio' ) ),
					array( 'cta', array( 'title' => 'Have a project in mind?', 'text' => 'Tell us what you are trying to achieve and we will reply with ideas, a timeline and a price.', 'buttons' => array( array( 'Start a project', '#' ), array( 'Book a call', '#' ) ) ) ),
				),
			),
			'about'    => array(
				'title'    => 'About',
				'sections' => array(
					array( 'page_hero', array( 'eyebrow' => 'About us', 'title' => 'A small studio with big standards', 'text' => 'Founded in 2013, we are fourteen strategists, designers and developers who like solving hard problems together.' ) ),
					array( 'split', array( 'eyebrow' => 'Our story', 'title' => 'Started at a kitchen table, still run by its founders', 'text' => 'We stayed small on purpose. It keeps us close to the work and close to the people we do it for.', 'bullets' => array( 'Independent and owner led', 'Clients in eleven countries', 'Carbon neutral since 2020' ), 'reverse' => true ) ),
					array( 'team', array( 'eyebrow' => 'Team', 'title' => 'The people you will work with', 'members' => array( array( 'Alex Morgan', 'Creative Director' ), array( 'Sam Carter', 'Strategy Lead' ), array( 'Riley Chen', 'Head of Development' ), array( 'Taylor Brooks', 'Client Partner' ) ) ) ),
					array( 'cta', array( 'title' => 'Want to join us?', 'text' => 'We are always glad to meet curious, kind and talented people.', 'buttons' => array( array( 'See open roles', '#' ) ), 'dark' => true ) ),
				),
			),
			'services' => array(
				'title'    => 'Services',
				'sections' => array(
					array( 'page_hero', array( 'eyebrow' => 'Services', 'title' => 'Everything you need to launch and grow', 'text' => 'Pick a single service or bring us in for the whole thing.' ) ),
					array( 'features', array( 'cols' => 3, 'items' => array( array( 'bullseye', 'Brand strategy', 'Research, positioning and messaging.' ), array( 'pen-nib', 'Identity design', 'Logo, guidelines and brand assets.' ), array( 'code', 'Websites', 'Design, build and care plans.' ), array( 'chart-line', 'Marketing', 'Search, social and email.' ), array( 'camera', 'Content', 'Photo, video and copywriting.' ), array( 'lightbulb', 'Workshops', 'Training and facilitation for your team.' ) ) ) ),
					array( 'pricing', array( 'bg' => 'alt', 'eyebrow' => 'Pricing', 'title' => 'Simple packages, no hourly billing', 'plans' => array( array( 'Starter', '$2,900', 'One page site and a brand refresh.', array( 'Single page website', 'Logo refinement', 'Two rounds of revisions', 'Launch in three weeks' ) ), array( 'Growth', '$7,500', 'Our most popular package.', array( 'Up to ten pages', 'Full identity system', 'Copywriting included', 'Analytics and SEO setup' ), true ), array( 'Scale', '$14,000', 'For established teams.', array( 'Unlimited pages', 'Custom integrations', 'Content production', 'Three months of support' ) ) ) ) ),
					array( 'faq', array( 'eyebrow' => 'FAQ', 'title' => 'Questions we hear a lot', 'items' => array( array( 'How long does a project take?', 'Most websites take six to ten weeks from kickoff to launch, depending on scope and how quickly feedback comes back.' ), array( 'Do you work with small businesses?', 'Yes. About half of our clients are teams of fewer than twenty people.' ), array( 'Who owns the work?', 'You do. Files, code and accounts are transferred to you on final payment.' ), array( 'Can you maintain the site afterwards?', 'We offer monthly care plans covering updates, backups and small improvements.' ) ) ) ),
				),
			),
			'contact'  => $contact_page( 'Let us build something good', 'Tell us a little about your project and we will get back to you within a day.' ),
			'blog'     => $blog_page,
		),
	),

	/* ----------------------------------------------------------------------- */
	'medical' => array(
		'name'         => 'Medical Clinic',
		'category'     => 'Health',
		'tagline'      => 'Calm, trustworthy clinic site with services, doctors and appointment calls to action.',
		'palette'      => array( 'primary' => '#0f8f8c', 'hover' => '#0b6f6d', 'secondary' => '#0d2b3e', 'heading' => '#0f2233', 'text' => '#4a5a67', 'alt' => '#f1f7f7' ),
		'fonts'        => array( 'Plus Jakarta Sans', 'Inter', '700' ),
		'cta'          => array( 'Book appointment', '#' ),
		'footer_title' => '{site}',
		'footer_text'  => 'Primary and specialist care for the whole family, with same week appointments and on site diagnostics.',
		'contact'      => $contact_info,
		'pages'        => array(
			'home'     => array(
				'title'    => 'Home',
				'sections' => array(
					array( 'hero', array( 'style' => 'split', 'eyebrow' => 'Family & specialist care', 'title' => 'Care that listens first', 'text' => 'Board certified physicians, same week appointments and clear answers. Your health, explained in plain language.', 'buttons' => array( array( 'Book an appointment', '#' ), array( 'Call (555) 010-0199', 'tel:5550100199' ) ) ) ),
					array( 'features', array( 'cols' => 4, 'plain' => true, 'items' => array( array( 'calendar-check', 'Same week visits', 'Most patients are seen within three working days.' ), array( 'user-md', 'Experienced doctors', 'A team with decades of combined practice.' ), array( 'shield-alt', 'Insurance friendly', 'We work with all major insurance plans.' ), array( 'heart', 'Whole person care', 'Prevention, treatment and follow up in one place.' ) ) ) ),
					array( 'features', array( 'bg' => 'alt', 'eyebrow' => 'Services', 'title' => 'Comprehensive care under one roof', 'text' => 'From annual check ups to chronic condition management.', 'items' => array( array( 'stethoscope', 'Primary care', 'Check ups, vaccinations and everyday illnesses for adults and children.' ), array( 'heartbeat', 'Cardiology', 'Heart health screening, monitoring and long term treatment plans.' ), array( 'x-ray', 'Diagnostics', 'On site lab work, imaging and same day results for common tests.' ), array( 'baby', 'Pediatrics', 'Gentle, patient care from newborn visits through the teenage years.' ), array( 'brain', 'Mental health', 'Confidential counselling and medication management.' ), array( 'running', 'Sports medicine', 'Injury assessment, rehabilitation and return to play guidance.' ) ) ) ),
					array( 'split', array( 'eyebrow' => 'About the clinic', 'title' => 'Modern medicine with a personal touch', 'text' => 'We opened with a simple idea: longer visits, fewer handoffs and a doctor who knows your name.', 'bullets' => array( 'Thirty minute standard appointments', 'Secure online results and messaging', 'Evening and Saturday hours' ), 'buttons' => array( array( 'Meet our doctors', '#' ) ), 'reverse' => true ) ),
					array( 'stats', array( 'bg' => 'primary', 'items' => array( array( 25, '+', 'Years of practice' ), array( 18, '', 'Doctors and nurses' ), array( 40, 'k', 'Patients cared for' ), array( 98, '%', 'Would recommend us' ) ) ) ),
					$testimonials( 'What our patients say', 'I never feel rushed. My doctor explains the options and we decide together. That has changed how I look after myself.', 'Booking was easy, the front desk was kind and I had my results the same afternoon. Exactly what a clinic should be.', 'They have looked after three generations of my family. I would not go anywhere else.' ),
					array( 'cta', array( 'title' => 'Ready to feel looked after?', 'text' => 'New patients are welcome. Book online in two minutes or call our front desk.', 'buttons' => array( array( 'Book an appointment', '#' ), array( 'Call us', 'tel:5550100199' ) ) ) ),
				),
			),
			'about'    => array(
				'title'    => 'About',
				'sections' => array(
					array( 'page_hero', array( 'eyebrow' => 'About us', 'title' => 'A clinic built around patients', 'text' => 'Independent, physician owned and part of this community for twenty five years.' ) ),
					array( 'split', array( 'eyebrow' => 'Our approach', 'title' => 'Time to listen, time to explain', 'text' => 'Good care starts with a conversation. We schedule fewer patients each day so every visit gets the attention it deserves.', 'bullets' => array( 'Evidence based treatment', 'Clear, upfront pricing', 'Coordinated referrals when you need a specialist' ) ) ),
					array( 'team', array( 'bg' => 'alt', 'eyebrow' => 'Our doctors', 'title' => 'Meet the care team', 'members' => array( array( 'Dr. Elena Park', 'Family Medicine' ), array( 'Dr. Omar Haddad', 'Cardiology' ), array( 'Dr. Grace Nwosu', 'Pediatrics' ), array( 'Dr. Daniel Reyes', 'Internal Medicine' ) ) ) ),
				),
			),
			'services' => array(
				'title'    => 'Services',
				'sections' => array(
					array( 'page_hero', array( 'eyebrow' => 'Services', 'title' => 'Care for every stage of life', 'text' => 'Preventive, acute and long term care delivered by one connected team.' ) ),
					array( 'features', array( 'items' => array( array( 'stethoscope', 'Primary care', 'Annual physicals, vaccinations and everyday illnesses.' ), array( 'heartbeat', 'Cardiology', 'Screening, monitoring and treatment.' ), array( 'x-ray', 'Diagnostics', 'Lab work and imaging on site.' ), array( 'baby', 'Pediatrics', 'Newborn to teen.' ), array( 'brain', 'Mental health', 'Counselling and support.' ), array( 'syringe', 'Vaccinations', 'Travel, seasonal and routine immunisations.' ) ) ) ),
					array( 'faq', array( 'bg' => 'alt', 'eyebrow' => 'FAQ', 'title' => 'Before your visit', 'items' => array( array( 'Do I need a referral?', 'No referral is needed for primary care. Some specialist visits may require one depending on your insurance.' ), array( 'Which insurance plans do you accept?', 'We accept all major plans. Call the front desk and we will confirm your coverage before your visit.' ), array( 'Can I get my results online?', 'Yes. Results are posted to your secure patient portal, usually within one working day.' ), array( 'What should I bring?', 'Photo ID, your insurance card and a list of current medications.' ) ) ) ),
					array( 'cta', array( 'title' => 'Need to see a doctor this week?', 'text' => 'Same week appointments are available for new and existing patients.', 'buttons' => array( array( 'Book an appointment', '#' ) ) ) ),
				),
			),
			'contact'  => $contact_page( 'We are here to help', 'Book a visit, ask a question or find your way to the clinic.' ),
			'blog'     => $blog_page,
		),
	),

	/* ----------------------------------------------------------------------- */
	'dental' => array(
		'name'         => 'Dental Studio',
		'category'     => 'Health',
		'tagline'      => 'Bright and friendly dental practice with treatments, fees and smile focused calls to action.',
		'palette'      => array( 'primary' => '#2563eb', 'hover' => '#1d4ed8', 'secondary' => '#0b1f44', 'heading' => '#0f1f3d', 'text' => '#51607a', 'alt' => '#f2f6fd' ),
		'fonts'        => array( 'Outfit', 'DM Sans', '600' ),
		'cta'          => array( 'Book a visit', '#' ),
		'footer_title' => '{site}',
		'footer_text'  => 'Gentle general, cosmetic and emergency dentistry for children and adults.',
		'contact'      => $contact_info,
		'pages'        => array(
			'home'     => array(
				'title'    => 'Home',
				'sections' => array(
					array( 'hero', array( 'style' => 'split', 'bg' => 'alt', 'eyebrow' => 'Family & cosmetic dentistry', 'title' => 'A healthier smile, without the stress', 'text' => 'Gentle dentists, honest advice and appointments that run on time. New patients and nervous patients are especially welcome.', 'buttons' => array( array( 'Book a visit', '#' ), array( 'Emergency? Call now', 'tel:5550100199' ) ), 'image' => 'square' ) ),
					array( 'features', array( 'eyebrow' => 'Treatments', 'title' => 'Everything your smile needs', 'items' => array( array( 'tooth', 'Check ups & cleaning', 'Thorough exams and hygiene visits that keep small problems small.' ), array( 'smile', 'Teeth whitening', 'Safe, professional whitening with results you can see in one visit.' ), array( 'teeth', 'Clear aligners', 'Straighten your teeth discreetly with removable aligners.' ), array( 'crown', 'Crowns & veneers', 'Natural looking restorations made to match your smile.' ), array( 'teeth-open', 'Dental implants', 'A permanent, comfortable replacement for missing teeth.' ), array( 'first-aid', 'Emergency care', 'Same day appointments for pain, breaks and lost fillings.' ) ) ) ),
					array( 'split', array( 'bg' => 'alt', 'eyebrow' => 'Nervous patients', 'title' => 'We go at your pace', 'text' => 'If the dentist makes you anxious, you are not alone. We explain every step, stop whenever you ask and offer sedation options.', 'bullets' => array( 'Longer first appointments', 'Numbing gel before every injection', 'Noise cancelling headphones and blankets' ), 'buttons' => array( array( 'Plan your first visit', '#' ) ) ) ),
					array( 'pricelist', array( 'eyebrow' => 'Fees', 'title' => 'Clear prices, no surprises', 'items' => array( array( 'New patient exam', 'Full examination, X-rays and a written treatment plan.', '$89' ), array( 'Hygiene visit', 'Scale, polish and personalised advice.', '$95' ), array( 'White filling', 'Tooth colored composite filling.', 'from $140' ), array( 'Teeth whitening', 'In studio treatment with take home kit.', '$349' ), array( 'Porcelain crown', 'Custom made, color matched crown.', 'from $890' ), array( 'Clear aligners', 'Full course including retainers.', 'from $2,900' ) ) ) ),
					$testimonials( 'Reasons to smile', 'I had avoided the dentist for ten years. They were patient, kind and never once made me feel judged.', 'My kids actually look forward to their check ups. The whole team is wonderful with children.', 'Whitening and two veneers later, I cannot stop smiling in photos. Worth every cent.' ),
					array( 'cta', array( 'title' => 'New patient exam for $89', 'text' => 'Includes a full check up, X-rays and a clear plan for your smile.', 'buttons' => array( array( 'Book your exam', '#' ) ) ) ),
				),
			),
			'about'    => array(
				'title'    => 'About',
				'sections' => array(
					array( 'page_hero', array( 'eyebrow' => 'About us', 'title' => 'Dentistry that feels different', 'text' => 'A modern studio, a friendly team and all the time you need.' ) ),
					array( 'split', array( 'eyebrow' => 'Our promise', 'title' => 'Honest advice, gentle hands', 'text' => 'We only recommend treatment we would choose for our own families, and we always explain the alternatives.', 'bullets' => array( 'Digital X-rays with minimal radiation', 'Strict sterilisation standards', 'Payment plans available' ), 'reverse' => true ) ),
					array( 'team', array( 'bg' => 'alt', 'eyebrow' => 'Team', 'title' => 'Friendly faces you will get to know', 'members' => array( array( 'Dr. Hannah Cole', 'Principal Dentist' ), array( 'Dr. Luis Ortega', 'Cosmetic Dentist' ), array( 'Mia Jensen', 'Dental Hygienist' ), array( 'Noah Williams', 'Practice Manager' ) ) ) ),
				),
			),
			'services' => array(
				'title'    => 'Treatments',
				'sections' => array(
					array( 'page_hero', array( 'eyebrow' => 'Treatments', 'title' => 'General, cosmetic and emergency care', 'text' => 'Every treatment starts with a conversation about what you want.' ) ),
					array( 'features', array( 'items' => array( array( 'tooth', 'Check ups', 'Exams, X-rays and oral cancer screening.' ), array( 'smile', 'Whitening', 'In studio and take home options.' ), array( 'teeth', 'Aligners', 'Discreet orthodontics for adults and teens.' ), array( 'crown', 'Crowns', 'Durable, natural looking restorations.' ), array( 'teeth-open', 'Implants', 'Permanent tooth replacement.' ), array( 'child', 'Children', 'Fun, gentle visits for little ones.' ) ) ) ),
					array( 'faq', array( 'bg' => 'alt', 'eyebrow' => 'FAQ', 'title' => 'Good to know', 'items' => array( array( 'How often should I have a check up?', 'For most people every six months, but we will recommend an interval based on your own risk.' ), array( 'Does whitening damage teeth?', 'No. Professional whitening is safe when supervised by a dentist. Some temporary sensitivity is normal.' ), array( 'Do you offer payment plans?', 'Yes, interest free plans are available for treatments over $500.' ), array( 'What if I have a dental emergency?', 'Call us first thing. We keep appointments free every day for urgent care.' ) ) ) ),
				),
			),
			'contact'  => $contact_page( 'Book your visit', 'Choose a time that suits you, or call and we will find one together.' ),
			'blog'     => $blog_page,
		),
	),

	/* ----------------------------------------------------------------------- */
	'law' => array(
		'name'         => 'Law Firm',
		'category'     => 'Professional',
		'tagline'      => 'Confident serif typography, a dark hero and practice areas for legal and advisory firms.',
		'palette'      => array( 'primary' => '#a67c37', 'hover' => '#86632a', 'secondary' => '#16202d', 'heading' => '#16202d', 'text' => '#55606e', 'alt' => '#f7f4ee' ),
		'fonts'        => array( 'Fraunces', 'Inter', '600' ),
		'cta'          => array( 'Free consultation', '#' ),
		'footer_title' => '{site}',
		'footer_text'  => 'Straight answers and determined representation for individuals, families and businesses.',
		'contact'      => $contact_info,
		'pages'        => array(
			'home'     => array(
				'title'    => 'Home',
				'sections' => array(
					array( 'hero', array( 'style' => 'dark', 'eyebrow' => 'Attorneys at law', 'title' => 'Clear counsel when the stakes are high', 'text' => 'For over thirty years we have helped people and companies protect what matters most, with advice you can understand and act on.', 'buttons' => array( array( 'Request a free consultation', '#' ), array( 'Our practice areas', '#' ) ) ) ),
					array( 'features', array( 'eyebrow' => 'Practice areas', 'title' => 'Focused expertise where you need it', 'items' => array( array( 'balance-scale', 'Personal injury', 'Fair compensation after accidents, with no fee unless we win.' ), array( 'users', 'Family law', 'Divorce, custody and support handled with care and discretion.' ), array( 'briefcase', 'Business law', 'Formation, contracts and disputes for growing companies.' ), array( 'home', 'Real estate', 'Purchases, sales, leases and title matters.' ), array( 'file-contract', 'Wills & estates', 'Plans that protect your family and your wishes.' ), array( 'gavel', 'Litigation', 'Experienced trial lawyers when negotiation is not enough.' ) ) ) ),
					array( 'stats', array( 'bg' => 'alt', 'items' => array( array( 30, '+', 'Years of practice' ), array( 4200, '', 'Cases resolved' ), array( 95, '%', 'Success rate' ), array( 60, 'M', 'Recovered for clients' ) ) ) ),
					array( 'split', array( 'eyebrow' => 'Why clients choose us', 'title' => 'Prepared, responsive and on your side', 'text' => 'You will always know where your matter stands, what happens next and what it will cost.', 'bullets' => array( 'A partner leads every case', 'Calls returned the same day', 'Flat fees wherever possible' ), 'buttons' => array( array( 'About the firm', '#' ) ), 'reverse' => true ) ),
					$testimonials( 'Trusted by the people we represent', 'They took the time to understand my situation and fought for an outcome I did not think was possible.', 'Clear, practical advice that saved our company from an expensive dispute. Highly recommended.', 'During the hardest year of my life they were calm, honest and always available.' ),
					array( 'cta', array( 'dark' => true, 'title' => 'Speak with an attorney today', 'text' => 'Your first consultation is free and completely confidential.', 'buttons' => array( array( 'Request a consultation', '#' ), array( 'Call (555) 010-0199', 'tel:5550100199' ) ) ) ),
				),
			),
			'about'    => array(
				'title'    => 'About',
				'sections' => array(
					array( 'page_hero', array( 'eyebrow' => 'The firm', 'title' => 'Three decades of steady judgement', 'text' => 'A full service firm with the attention of a boutique practice.' ) ),
					array( 'split', array( 'eyebrow' => 'Our values', 'title' => 'Candour, diligence and respect', 'text' => 'We tell clients what they need to hear, prepare every matter as if it will go to trial, and treat everyone involved with respect.', 'bullets' => array( 'Recognised by peers and bar associations', 'Active in pro bono work', 'Multilingual team' ) ) ),
					array( 'team', array( 'bg' => 'alt', 'eyebrow' => 'Attorneys', 'title' => 'Our partners', 'members' => array( array( 'Katherine Doyle', 'Managing Partner' ), array( 'Robert Mensah', 'Litigation' ), array( 'Sofia Alvarez', 'Family Law' ), array( 'James Whitfield', 'Business Law' ) ) ) ),
				),
			),
			'services' => array(
				'title'    => 'Practice Areas',
				'sections' => array(
					array( 'page_hero', array( 'eyebrow' => 'Practice areas', 'title' => 'How we can help', 'text' => 'Choose an area to learn more, or contact us to discuss your matter.' ) ),
					array( 'features', array( 'items' => array( array( 'balance-scale', 'Personal injury', 'Accidents, negligence and insurance claims.' ), array( 'users', 'Family law', 'Divorce, custody and adoption.' ), array( 'briefcase', 'Business law', 'Contracts, formation and compliance.' ), array( 'home', 'Real estate', 'Residential and commercial property.' ), array( 'file-contract', 'Wills & estates', 'Planning, probate and trusts.' ), array( 'gavel', 'Litigation', 'Civil and commercial disputes.' ) ) ) ),
					array( 'faq', array( 'bg' => 'alt', 'eyebrow' => 'FAQ', 'title' => 'Common questions', 'items' => array( array( 'What does the first consultation cost?', 'Nothing. The first meeting is free and carries no obligation.' ), array( 'How are your fees structured?', 'Depending on the matter we offer flat fees, hourly rates or contingency arrangements, always agreed in writing up front.' ), array( 'How long will my case take?', 'It varies widely. We will give you a realistic estimate at the outset and update it as things progress.' ), array( 'Will my information stay confidential?', 'Yes. Everything you tell us is protected by attorney client privilege.' ) ) ) ),
				),
			),
			'contact'  => $contact_page( 'Request a consultation', 'Tell us briefly what has happened and an attorney will call you back.' ),
			'blog'     => $blog_page,
		),
	),

	/* ----------------------------------------------------------------------- */
	'contractor' => array(
		'name'         => 'Contractor',
		'category'     => 'Local Service',
		'tagline'      => 'Hard working layout for trades: welding, concrete, roofing, plumbing and other local services.',
		'palette'      => array( 'primary' => '#f59e0b', 'hover' => '#d97706', 'secondary' => '#1c1f24', 'heading' => '#1c1f24', 'text' => '#555b64', 'alt' => '#f4f4f2' ),
		'fonts'        => array( 'Barlow', 'Barlow', '700' ),
		'cta'          => array( 'Get a free quote', '#' ),
		'footer_title' => '{site}',
		'footer_text'  => 'Licensed and insured. Serving homeowners and businesses across the region since 2005.',
		'contact'      => $contact_info,
		'pages'        => array(
			'home'     => array(
				'title'    => 'Home',
				'sections' => array(
					array( 'hero', array( 'style' => 'dark', 'eyebrow' => 'Licensed · Insured · Local', 'title' => 'Built right the first time', 'text' => 'Quality workmanship, fair prices and crews that show up when they say they will. Free on site estimates within 48 hours.', 'buttons' => array( array( 'Get a free quote', '#' ), array( 'Call (555) 010-0199', 'tel:5550100199' ) ) ) ),
					array( 'features', array( 'eyebrow' => 'Services', 'title' => 'What we do best', 'items' => array( array( 'hard-hat', 'New construction', 'Foundations, framing and finishing for homes and commercial units.' ), array( 'tools', 'Repairs & maintenance', 'Fast, tidy fixes that last, with a written guarantee.' ), array( 'fire', 'Welding & fabrication', 'Structural steel, gates, railings and custom metalwork.' ), array( 'road', 'Concrete & paving', 'Driveways, slabs, patios and decorative finishes.' ), array( 'ruler-combined', 'Remodelling', 'Kitchens, bathrooms and full interior renovations.' ), array( 'truck', 'Mobile service', 'Fully equipped trucks that bring the workshop to you.' ) ) ) ),
					array( 'stats', array( 'bg' => 'primary', 'items' => array( array( 20, '', 'Years in business' ), array( 1500, '+', 'Jobs completed' ), array( 48, 'h', 'Quote turnaround' ), array( 5, '★', 'Average rating' ) ) ) ),
					array( 'split', array( 'eyebrow' => 'Why hire us', 'title' => 'Straight talk and solid work', 'text' => 'We give you a fixed written quote, keep the site clean and do not ask for the final payment until you are happy.', 'bullets' => array( 'Fully licensed, bonded and insured', 'Written warranty on all work', 'Local references on request' ), 'buttons' => array( array( 'See recent projects', '#' ) ) ) ),
					array( 'features', array( 'bg' => 'alt', 'eyebrow' => 'How it works', 'title' => 'Three easy steps', 'numbered' => true, 'cols' => 3, 'items' => array( array( '', 'Tell us about the job', 'Call or send a few photos. We will ask the right questions.' ), array( '', 'Get a fixed quote', 'A clear written price within 48 hours, with no hidden extras.' ), array( '', 'We get it done', 'On schedule, on budget and cleaned up when we leave.' ) ) ) ),
					$testimonials( 'Neighbours who recommend us', 'They quoted on Monday, started Thursday and finished a day early. The driveway looks fantastic.', 'Professional from the first call. The crew was polite, tidy and clearly knew their trade.', 'We have used them for three jobs on our building. Reliable every single time.' ),
					array( 'cta', array( 'title' => 'Need it done properly?', 'text' => 'Get a free, no obligation quote today.', 'buttons' => array( array( 'Request a quote', '#' ), array( 'Call now', 'tel:5550100199' ) ) ) ),
				),
			),
			'about'    => array(
				'title'    => 'About',
				'sections' => array(
					array( 'page_hero', array( 'eyebrow' => 'About us', 'title' => 'Family owned, locally trusted', 'text' => 'Two brothers, one truck and a promise to do honest work. Twenty years later the promise has not changed.' ) ),
					array( 'split', array( 'eyebrow' => 'Our standards', 'title' => 'We treat your property like our own', 'text' => 'Every job has a named supervisor, a daily clean up and a final walk through with you.', 'bullets' => array( 'Trained, background checked crews', 'Safety first on every site', 'Quality materials from trusted suppliers' ), 'reverse' => true ) ),
					array( 'gallery', array( 'bg' => 'alt', 'eyebrow' => 'Recent work', 'title' => 'Projects we are proud of', 'items' => array( array( 'Hillside residence', 'Foundation and retaining walls' ), array( 'Riverside warehouse', 'Structural steel and mezzanine' ), array( 'Oak Avenue driveway', 'Stamped concrete finish' ) ) ) ),
				),
			),
			'services' => array(
				'title'    => 'Services',
				'sections' => array(
					array( 'page_hero', array( 'eyebrow' => 'Services', 'title' => 'One call covers it all', 'text' => 'Residential and commercial work, large and small.' ) ),
					array( 'features', array( 'items' => array( array( 'hard-hat', 'Construction', 'Ground up builds and extensions.' ), array( 'tools', 'Repairs', 'Emergency and scheduled maintenance.' ), array( 'fire', 'Welding', 'On site and workshop fabrication.' ), array( 'road', 'Concrete', 'Pouring, finishing and repair.' ), array( 'ruler-combined', 'Remodelling', 'Kitchens, baths and interiors.' ), array( 'truck', 'Mobile crews', 'We come to you, fully equipped.' ) ) ) ),
					array( 'faq', array( 'bg' => 'alt', 'eyebrow' => 'FAQ', 'title' => 'Before you hire us', 'items' => array( array( 'Are estimates really free?', 'Yes. We visit the site, measure up and give you a written quote at no charge.' ), array( 'Are you licensed and insured?', 'Fully. We are happy to send copies of our licence and insurance certificates.' ), array( 'How soon can you start?', 'Small jobs usually start within a week. Larger projects are scheduled when you accept the quote.' ), array( 'Do you guarantee your work?', 'All workmanship carries a written warranty. Details are included with your quote.' ) ) ) ),
				),
			),
			'contact'  => $contact_page( 'Get your free quote', 'Describe the job and we will be in touch within one business day.' ),
			'blog'     => $blog_page,
		),
	),

	/* ----------------------------------------------------------------------- */
	'restaurant' => array(
		'name'         => 'Restaurant',
		'category'     => 'Food',
		'tagline'      => 'Warm, elegant restaurant site with a menu, opening hours and reservation prompts.',
		'palette'      => array( 'primary' => '#b4532a', 'hover' => '#93401d', 'secondary' => '#221a15', 'heading' => '#221a15', 'text' => '#5f554d', 'alt' => '#f8f3ec' ),
		'fonts'        => array( 'Cormorant Garamond', 'Jost', '600' ),
		'cta'          => array( 'Reserve a table', '#' ),
		'footer_title' => '{site}',
		'footer_text'  => 'Seasonal cooking over fire, natural wines and a room made for long evenings.',
		'contact'      => array( array( 'map-marker-alt', '48 Harbour Lane, Old Town' ), array( 'phone', '(555) 010-0142' ), array( 'envelope', 'table@example.com' ), array( 'clock', 'Tue – Sun, 17:00 – 23:00' ) ),
		'pages'        => array(
			'home'     => array(
				'title'    => 'Home',
				'sections' => array(
					array( 'hero', array( 'style' => 'dark', 'eyebrow' => 'Wood fired kitchen & wine bar', 'title' => 'Simple food, cooked over fire', 'text' => 'A short menu that changes with the seasons, built around what our growers and fishermen bring to the door each morning.', 'buttons' => array( array( 'Reserve a table', '#' ), array( 'View the menu', '#' ) ) ) ),
					array( 'split', array( 'eyebrow' => 'Our kitchen', 'title' => 'Seasonal by nature', 'text' => 'We work with a handful of farms within an hour of the restaurant. When something is at its best we put it on the menu, and when it is gone, it is gone.', 'bullets' => array( 'Whole animal and whole vegetable cooking', 'Bread baked every afternoon', 'Vegetarian tasting menu available' ), 'image' => 'tall' ) ),
					array( 'pricelist', array( 'bg' => 'alt', 'eyebrow' => 'From the menu', 'title' => 'This week at the table', 'items' => array( array( 'Grilled sourdough', 'Cultured butter, smoked salt', '$7' ), array( 'Burrata', 'Roast peach, basil, aged vinegar', '$16' ), array( 'Charred leeks', 'Hazelnut, brown butter, pecorino', '$14' ), array( 'Whole sea bream', 'Fennel, lemon, green olive', '$32' ), array( 'Ember roasted lamb', 'White beans, salsa verde', '$34' ), array( 'Burnt honey custard', 'Fig leaf, shortbread', '$11' ) ) ) ),
					array( 'features', array( 'cols' => 3, 'plain' => true, 'items' => array( array( 'wine-glass-alt', 'Natural wine list', 'Eighty bottles from small producers, twelve by the glass.' ), array( 'users', 'Private dining', 'A long table for up to sixteen guests in the cellar room.' ), array( 'gift', 'Gift vouchers', 'Give someone a very good evening.' ) ) ) ),
					$testimonials( 'Kind words from our guests', 'The lamb was the best thing I ate all year. Warm service, no fuss, perfect.', 'We came for a quick glass of wine and stayed four hours. That says everything.', 'Thoughtful cooking that lets the ingredients speak. Book ahead, it fills up.' ),
					array( 'cta', array( 'dark' => true, 'title' => 'Join us for dinner', 'text' => 'Reservations open thirty days ahead. Walk ins are always welcome at the bar.', 'buttons' => array( array( 'Reserve a table', '#' ), array( 'Call (555) 010-0142', 'tel:5550100142' ) ) ) ),
				),
			),
			'about'    => array(
				'title'    => 'Our Story',
				'sections' => array(
					array( 'page_hero', array( 'eyebrow' => 'Our story', 'title' => 'A neighbourhood restaurant, first and always', 'text' => 'Opened in 2016 in a former boat workshop on the harbour.' ) ),
					array( 'split', array( 'eyebrow' => 'The idea', 'title' => 'Fire, time and good ingredients', 'text' => 'No foams, no tweezers. Just a hearth, a few cast iron pans and produce we are proud of.', 'bullets' => array( 'Run by its chef and its sommelier', 'A team that has been together for years', 'Menus printed daily' ), 'reverse' => true ) ),
					array( 'team', array( 'bg' => 'alt', 'eyebrow' => 'The team', 'title' => 'Who is cooking tonight', 'members' => array( array( 'Isabel Marin', 'Chef & co-owner' ), array( 'Theo Laurent', 'Sommelier & co-owner' ), array( 'Aiko Tanaka', 'Head of pastry' ) ) ) ),
				),
			),
			'services' => array(
				'title'    => 'Menu',
				'sections' => array(
					array( 'page_hero', array( 'eyebrow' => 'Menu', 'title' => 'What we are cooking', 'text' => 'A sample menu. Dishes change often with the seasons.' ) ),
					array( 'pricelist', array( 'eyebrow' => 'To start', 'title' => 'Small plates', 'items' => array( array( 'Grilled sourdough', 'Cultured butter, smoked salt', '$7' ), array( 'Marinated olives', 'Orange, thyme, chilli', '$6' ), array( 'Burrata', 'Roast peach, basil, aged vinegar', '$16' ), array( 'Charred leeks', 'Hazelnut, brown butter, pecorino', '$14' ) ) ) ),
					array( 'pricelist', array( 'bg' => 'alt', 'eyebrow' => 'From the hearth', 'title' => 'Mains', 'items' => array( array( 'Whole sea bream', 'Fennel, lemon, green olive', '$32' ), array( 'Ember roasted lamb', 'White beans, salsa verde', '$34' ), array( 'Wood roast chicken', 'Bread sauce, bitter leaves', '$28' ), array( 'Hearth baked squash', 'Goat curd, sage, pumpkin seed', '$24' ) ) ) ),
					array( 'pricelist', array( 'eyebrow' => 'To finish', 'title' => 'Desserts', 'items' => array( array( 'Burnt honey custard', 'Fig leaf, shortbread', '$11' ), array( 'Chocolate tart', 'Sea salt, crème fraîche', '$12' ), array( 'Farmhouse cheese', 'Three cheeses, quince, crackers', '$15' ), array( 'Seasonal sorbet', 'Ask what is churning today', '$8' ) ) ) ),
				),
			),
			'contact'  => array(
				'title'    => 'Reservations',
				'sections' => array(
					array( 'page_hero', array( 'eyebrow' => 'Reservations', 'title' => 'Book a table', 'text' => 'For parties of more than eight, please call us directly.' ) ),
					array( 'contact', array( 'title' => 'Find us', 'text' => 'We are on the harbour front, two minutes from the old market.', 'info' => array( array( 'map-marker-alt', '48 Harbour Lane, Old Town' ), array( 'phone', '(555) 010-0142' ), array( 'envelope', 'table@example.com' ), array( 'clock', 'Tue – Sun, 17:00 – 23:00' ) ), 'form_title' => 'Reserve online', 'form' => 'Place your booking form here: add a Shortcode widget and paste the shortcode from your reservation plugin.' ) ),
				),
			),
			'blog'     => $blog_page,
		),
	),

	/* ----------------------------------------------------------------------- */
	'saas' => array(
		'name'         => 'SaaS',
		'category'     => 'Technology',
		'tagline'      => 'Centered product landing page with features, pricing tiers and a frequently asked questions block.',
		'palette'      => array( 'primary' => '#4f46e5', 'hover' => '#4338ca', 'secondary' => '#0f172a', 'heading' => '#0f172a', 'text' => '#475569', 'alt' => '#f5f6fb' ),
		'fonts'        => array( 'Manrope', 'Manrope', '700' ),
		'cta'          => array( 'Start free trial', '#' ),
		'footer_title' => '{site}',
		'footer_text'  => 'The simple way for small teams to plan work, share updates and ship on time.',
		'contact'      => array( array( 'envelope', 'support@example.com' ), array( 'comments', 'Live chat, weekdays 9 – 18' ), array( 'map-marker-alt', 'Remote first, worldwide' ) ),
		'pages'        => array(
			'home'     => array(
				'title'    => 'Home',
				'sections' => array(
					array( 'hero', array( 'style' => 'center', 'bg' => 'alt', 'eyebrow' => 'New: timeline view is here', 'title' => 'Plan the work. Skip the busywork.', 'text' => 'One calm place for your team to plan projects, track progress and share updates, without the meetings about meetings.', 'buttons' => array( array( 'Start your free trial', '#' ), array( 'Watch a 2 minute demo', '#' ) ), 'image' => 'wide' ) ),
					array( 'features', array( 'eyebrow' => 'Features', 'title' => 'Everything your team needs, nothing it does not', 'items' => array( array( 'layer-group', 'Projects & boards', 'Organise work the way you think: lists, boards or timelines.' ), array( 'bolt', 'Automations', 'Hand repetitive steps to rules that run while you sleep.' ), array( 'comments', 'Updates in context', 'Discuss tasks where they live and cut the status meetings.' ), array( 'chart-line', 'Live reports', 'See workload and progress at a glance, always up to date.' ), array( 'lock', 'Enterprise security', 'Single sign on, audit logs and encryption by default.' ), array( 'plug', '120+ integrations', 'Connect the tools you already use in a couple of clicks.' ) ) ) ),
					array( 'split', array( 'bg' => 'alt', 'eyebrow' => 'Built for focus', 'title' => 'See what matters today', 'text' => 'A personal inbox gathers everything assigned to you across projects, sorted by what is due next.', 'bullets' => array( 'Smart priorities that learn from your week', 'Quiet hours and digest notifications', 'Works offline on every device' ), 'buttons' => array( array( 'Explore the product', '#' ) ), 'image' => 'wide' ) ),
					array( 'stats', array( 'bg' => 'dark', 'items' => array( array( 30, 'k', 'Teams on board' ), array( 99.9, '%', 'Uptime' ), array( 4.8, '/5', 'Average review' ), array( 120, '+', 'Integrations' ) ) ) ),
					array( 'pricing', array( 'eyebrow' => 'Pricing', 'title' => 'Fair pricing that grows with you', 'text' => 'Try any plan free for fourteen days. No card required.', 'button' => 'Start free trial', 'plans' => array( array( 'Free', '$0', 'For individuals getting organised.', array( 'Up to 3 projects', 'Unlimited tasks', 'Mobile apps', 'Community support' ) ), array( 'Team', '$9', 'Per member, per month.', array( 'Unlimited projects', 'Timelines and reports', 'Automations', 'Priority support' ), true ), array( 'Business', '$19', 'Per member, per month.', array( 'Single sign on', 'Advanced permissions', 'Audit log', 'Dedicated manager' ) ) ) ) ),
					array( 'faq', array( 'bg' => 'alt', 'eyebrow' => 'FAQ', 'title' => 'Answers before you ask', 'items' => array( array( 'Is there a free plan?', 'Yes. The free plan never expires and includes unlimited tasks for up to three projects.' ), array( 'Can I import from other tools?', 'You can import from spreadsheets and most popular project tools in a few clicks.' ), array( 'How does billing work?', 'Plans are billed monthly or annually per active member. You can change or cancel at any time.' ), array( 'Is my data secure?', 'All data is encrypted in transit and at rest, and we run independent security audits every year.' ) ) ) ),
					array( 'cta', array( 'title' => 'Give your team its time back', 'text' => 'Set up your first project in under five minutes.', 'buttons' => array( array( 'Start your free trial', '#' ) ) ) ),
				),
			),
			'about'    => array(
				'title'    => 'About',
				'sections' => array(
					array( 'page_hero', array( 'eyebrow' => 'Company', 'title' => 'We build software for calmer work', 'text' => 'A remote team of forty, spread across nine time zones.' ) ),
					array( 'split', array( 'eyebrow' => 'Mission', 'title' => 'Less noise, more progress', 'text' => 'We started this company after too many years of chasing updates across email, chat and spreadsheets.', 'bullets' => array( 'Profitable and independent', 'Customer funded from day one', 'Four day work week' ), 'reverse' => true ) ),
					array( 'team', array( 'bg' => 'alt', 'eyebrow' => 'Leadership', 'title' => 'The team behind the product', 'members' => array( array( 'Nina Kovac', 'Chief Executive' ), array( 'David Okafor', 'Head of Product' ), array( 'Lena Fischer', 'Head of Engineering' ), array( 'Ravi Patel', 'Head of Customer Success' ) ) ) ),
				),
			),
			'services' => array(
				'title'    => 'Features',
				'sections' => array(
					array( 'page_hero', array( 'eyebrow' => 'Features', 'title' => 'A closer look at the product', 'text' => 'Powerful where it counts and simple everywhere else.' ) ),
					array( 'split', array( 'eyebrow' => 'Plan', 'title' => 'Map out the work your way', 'text' => 'Switch between list, board and timeline views without losing a thing.', 'bullets' => array( 'Drag and drop scheduling', 'Dependencies and milestones', 'Reusable project templates' ), 'image' => 'wide' ) ),
					array( 'split', array( 'bg' => 'alt', 'eyebrow' => 'Track', 'title' => 'Know where everything stands', 'text' => 'Dashboards update in real time, so the answer to “how is it going?” is always one click away.', 'bullets' => array( 'Workload by person or team', 'Burn up and velocity charts', 'Scheduled email summaries' ), 'reverse' => true, 'image' => 'wide' ) ),
					array( 'cta', array( 'title' => 'See it with your own projects', 'text' => 'Start a free trial and import your work in minutes.', 'buttons' => array( array( 'Start free trial', '#' ) ) ) ),
				),
			),
			'contact'  => $contact_page( 'How can we help?', 'Sales questions, support requests and feedback are all welcome.' ),
			'blog'     => $blog_page,
		),
	),

	/* ----------------------------------------------------------------------- */
	'portfolio' => array(
		'name'         => 'Portfolio',
		'category'     => 'Creative',
		'tagline'      => 'Minimal personal portfolio with selected work, services and a short biography.',
		'palette'      => array( 'primary' => '#111111', 'hover' => '#3d3d3d', 'secondary' => '#111111', 'heading' => '#111111', 'text' => '#5a5a5a', 'alt' => '#f3f2ee' ),
		'fonts'        => array( 'Space Grotesk', 'Inter', '600' ),
		'cta'          => array( 'Say hello', '#' ),
		'footer_title' => '{site}',
		'footer_text'  => 'Independent designer working with founders and small teams on brands and digital products.',
		'contact'      => array( array( 'envelope', 'hello@example.com' ), array( 'map-marker-alt', 'Based in Lisbon, working worldwide' ) ),
		'pages'        => array(
			'home'     => array(
				'title'    => 'Home',
				'sections' => array(
					array( 'hero', array( 'style' => 'center', 'eyebrow' => 'Designer & art director', 'title' => 'I design brands and products people enjoy using', 'text' => 'Ten years of helping startups and studios turn rough ideas into clear, distinctive and useful things.', 'buttons' => array( array( 'View selected work', '#' ), array( 'About me', '#' ) ) ) ),
					array( 'gallery', array( 'eyebrow' => 'Selected work', 'title' => 'Recent projects', 'items' => array( array( 'Northwind', 'Brand identity for a sustainable outdoor label' ), array( 'Ledger', 'Product design for a finance app' ), array( 'Atelier Nine', 'Website for an architecture studio' ), array( 'Field Notes', 'Editorial design and art direction' ), array( 'Loop', 'Mobile app for shared playlists' ), array( 'Common Ground', 'Packaging for a coffee roaster' ) ) ) ),
					array( 'features', array( 'bg' => 'alt', 'eyebrow' => 'Services', 'title' => 'How I can help', 'cols' => 3, 'plain' => true, 'items' => array( array( 'pen-nib', 'Brand identity', 'Naming, logos and visual systems with room to grow.' ), array( 'mobile-alt', 'Product design', 'Research, flows, interface design and prototypes.' ), array( 'palette', 'Art direction', 'Campaigns, shoots and editorial with a clear point of view.' ) ) ) ),
					$testimonials( 'Nice things people said', 'A rare designer who thinks like a founder. Our brand finally feels like us.', 'Fast, thoughtful and a pleasure to work with. The product tested brilliantly with users.', 'Brought clarity to a messy brief and delivered more than we asked for.' ),
					array( 'cta', array( 'dark' => true, 'title' => 'Have something in mind?', 'text' => 'I take on a small number of projects each year. Tell me about yours.', 'buttons' => array( array( 'Get in touch', '#' ) ) ) ),
				),
			),
			'about'    => array(
				'title'    => 'About',
				'sections' => array(
					array( 'page_hero', array( 'eyebrow' => 'About', 'title' => 'Hello, nice to meet you', 'text' => 'I am a designer who likes simple ideas, careful typography and honest materials.' ) ),
					array( 'split', array( 'eyebrow' => 'Background', 'title' => 'A decade of making things', 'text' => 'I studied graphic design, spent six years in agencies and have worked independently since 2019.', 'bullets' => array( 'Clients across Europe and North America', 'Speaker and occasional lecturer', 'Available for select collaborations' ), 'image' => 'tall' ) ),
					array( 'stats', array( 'bg' => 'alt', 'items' => array( array( 10, '', 'Years of practice' ), array( 85, '+', 'Projects shipped' ), array( 14, '', 'Awards' ), array( 9, '', 'Countries' ) ) ) ),
				),
			),
			'services' => array(
				'title'    => 'Work',
				'sections' => array(
					array( 'page_hero', array( 'eyebrow' => 'Work', 'title' => 'Selected projects', 'text' => 'A few favourites from the last few years.' ) ),
					array( 'gallery', array( 'cols' => 2, 'items' => array( array( 'Northwind', 'Brand identity' ), array( 'Ledger', 'Product design' ), array( 'Atelier Nine', 'Website' ), array( 'Field Notes', 'Editorial' ) ) ) ),
					array( 'cta', array( 'dark' => true, 'title' => 'Like what you see?', 'text' => 'I would love to hear about your project.', 'buttons' => array( array( 'Start a conversation', '#' ) ) ) ),
				),
			),
			'contact'  => array(
				'title'    => 'Contact',
				'sections' => array(
					array( 'page_hero', array( 'eyebrow' => 'Contact', 'title' => 'Let us talk', 'text' => 'The best way to reach me is by email. I reply within two days.' ) ),
					array( 'contact', array( 'title' => 'Say hello', 'text' => 'Tell me about your project, timeline and budget.', 'info' => array( array( 'envelope', 'hello@example.com' ), array( 'map-marker-alt', 'Based in Lisbon, working worldwide' ) ) ) ),
				),
			),
			'blog'     => $blog_page,
		),
	),
);
