<?php
/**
 * Content for the site's trust pages (About, Contact, Privacy, Terms, Disclaimer).
 * Used by deploy/ssk-setup.php. Edit freely, then run: php deploy/ssk-setup.php --force
 */

if ( 'cli' !== PHP_SAPI && isset( $_SERVER['REQUEST_METHOD'] ) ) {
	http_response_code( 404 );
	exit;
}

function ssk_b_h( $text, $level = 2 ) {
	$attr = 2 === $level ? '' : ' {"level":' . $level . '}';
	return "<!-- wp:heading$attr -->\n<h$level class=\"wp-block-heading\">$text</h$level>\n<!-- /wp:heading -->\n\n";
}
function ssk_b_p( $text ) {
	return "<!-- wp:paragraph -->\n<p>$text</p>\n<!-- /wp:paragraph -->\n\n";
}
function ssk_b_ul( array $items ) {
	$li = '';
	foreach ( $items as $i ) {
		$li .= "<!-- wp:list-item -->\n<li>$i</li>\n<!-- /wp:list-item -->\n";
	}
	return "<!-- wp:list -->\n<ul class=\"wp-block-list\">\n$li</ul>\n<!-- /wp:list -->\n\n";
}

function ssk_pages_content() {
	$site    = 'SSK Digital Marketing';
	$url     = 'https://sskdigitalmarketing.com';
	$email   = 'contact@sskdigitalmarketing.com';
	$mail    = '<a href="mailto:' . $email . '">' . $email . '</a>';
	$updated = 'Last updated: ' . gmdate( 'F j, Y' );

	$pages = array();

	/* ------------------------------------------------------------ About */
	$pages['about-us'] = array(
		'title'   => 'About Us',
		'content' =>
			ssk_b_p( "<strong>$site</strong> is an independent online publication about digital marketing. We publish practical, step-by-step guides that help founders, freelancers, marketers and small teams grow their traffic, leads and revenue online." )
			. ssk_b_h( 'What we write about' )
			. ssk_b_ul(
				array(
					'<strong>Search engine optimisation (SEO)</strong> &ndash; keyword research, content strategy, technical SEO and link building.',
					'<strong>Paid media</strong> &ndash; Google Ads, Meta (Facebook &amp; Instagram) ads, LinkedIn ads, budgeting and measurement.',
					'<strong>Marketing automation &amp; AI</strong> &ndash; email workflows, CRM automation and using AI tools responsibly.',
					'<strong>Conversion optimisation</strong> &ndash; landing pages, funnels, A/B testing and analytics.',
				)
			)
			. ssk_b_h( 'Our editorial standards' )
			. ssk_b_ul(
				array(
					'Every article is written to be genuinely useful: clear steps, real examples and honest limitations.',
					'We review and update older guides when platforms such as Google or Meta change their tools or policies.',
					'We never promise guaranteed results. Marketing outcomes depend on your product, market and budget.',
					'If you spot an error, tell us and we will correct it promptly.',
				)
			)
			. ssk_b_h( 'How this site is funded' )
			. ssk_b_p( 'Our articles are free to read. To cover hosting and writing costs we may display advertising (for example Google AdSense). Advertisers have no influence over what we write. See our <a href="/privacy-policy/">Privacy Policy</a> and <a href="/disclaimer/">Disclaimer</a> for details.' )
			. ssk_b_h( 'Get in touch' )
			. ssk_b_p( "Have a question, correction or topic suggestion? Visit our <a href=\"/contact-us/\">Contact page</a> or email $mail." ),
	);

	/* ---------------------------------------------------------- Contact */
	$pages['contact-us'] = array(
		'title'   => 'Contact Us',
		'content' =>
			ssk_b_p( "We would love to hear from you. Whether you have a question about one of our guides, found a mistake, want to suggest a topic or have a business enquiry, please get in touch." )
			. ssk_b_h( 'Email' )
			. ssk_b_p( $mail )
			. ssk_b_p( 'We usually reply within 1&ndash;2 business days.' )
			. ssk_b_h( 'What you can contact us about' )
			. ssk_b_ul(
				array(
					'Questions or feedback about an article',
					'Corrections and factual updates',
					'Topic suggestions',
					'Privacy requests (access or deletion of your data)',
					'Advertising and partnership enquiries',
				)
			)
			. ssk_b_p( 'Please do not send passwords, payment details or other sensitive personal information by email.' ),
	);

	/* ---------------------------------------------------------- Privacy */
	$pages['privacy-policy'] = array(
		'title'   => 'Privacy Policy',
		'content' =>
			ssk_b_p( "<em>$updated</em>" )
			. ssk_b_p( "This Privacy Policy explains how $site (&ldquo;we&rdquo;, &ldquo;us&rdquo;) collects, uses and protects information when you visit <a href=\"$url\">$url</a> (the &ldquo;Site&rdquo;). By using the Site you agree to this policy." )
			. ssk_b_h( 'Information we collect' )
			. ssk_b_ul(
				array(
					'<strong>Information you give us</strong> &ndash; for example your name and email address when you email us or leave a comment.',
					'<strong>Usage data</strong> &ndash; such as pages visited, time on page, browser type, device type, referring website and approximate location, collected through cookies and similar technologies.',
					'<strong>Server logs</strong> &ndash; our hosting provider automatically records IP addresses and request details for security and troubleshooting.',
				)
			)
			. ssk_b_h( 'How we use information' )
			. ssk_b_ul(
				array(
					'To operate, maintain and improve the Site and its content.',
					'To understand how visitors use the Site (analytics).',
					'To reply to messages and comments.',
					'To display advertising that helps keep the Site free.',
					'To protect the Site against spam, fraud and abuse.',
				)
			)
			. ssk_b_h( 'Cookies' )
			. ssk_b_p( 'Cookies are small text files stored on your device. We and our partners use cookies to remember preferences, measure traffic and serve ads. You can block or delete cookies in your browser settings; some features of the Site may not work properly without them.' )
			. ssk_b_h( 'Google AdSense and advertising cookies' )
			. ssk_b_p( 'We use Google AdSense to display ads. Please note:' )
			. ssk_b_ul(
				array(
					'Third-party vendors, including Google, use cookies to serve ads based on your prior visits to this website or other websites.',
					'Google&rsquo;s use of advertising cookies enables it and its partners to serve ads to you based on your visits to this Site and/or other sites on the Internet.',
					'You may opt out of personalised advertising by visiting <a href="https://adssettings.google.com" rel="nofollow noopener" target="_blank">Google Ads Settings</a>. You can also opt out of some third-party vendors&rsquo; use of cookies for personalised advertising at <a href="https://www.aboutads.info/choices/" rel="nofollow noopener" target="_blank">www.aboutads.info</a> or <a href="https://www.youronlinechoices.eu/" rel="nofollow noopener" target="_blank">www.youronlinechoices.eu</a>.',
					'Learn more in <a href="https://policies.google.com/technologies/partner-sites" rel="nofollow noopener" target="_blank">How Google uses information from sites or apps that use its services</a>.',
				)
			)
			. ssk_b_p( 'Where required by law (for example for visitors in the EEA, UK and Switzerland) we ask for your consent before personalised ads or non-essential cookies are used, through a consent message shown on the Site.' )
			. ssk_b_h( 'Google Analytics' )
			. ssk_b_p( 'We may use Google Analytics to understand how visitors use the Site. Google Analytics collects information such as pages visited and time spent, using cookies. You can opt out by installing the <a href="https://tools.google.com/dlpage/gaoptout" rel="nofollow noopener" target="_blank">Google Analytics Opt-out Browser Add-on</a>.' )
			. ssk_b_h( 'Comments' )
			. ssk_b_p( 'When visitors leave comments we collect the data shown in the comment form, plus the visitor&rsquo;s IP address and browser user-agent string to help detect spam. An anonymised string created from your email address (a hash) may be provided to the Gravatar service to check whether you use it.' )
			. ssk_b_h( 'Embedded content from other websites' )
			. ssk_b_p( 'Articles may include embedded content (for example videos). Embedded content behaves as if you visited the other website and that website may collect data about you, use cookies and track your interaction.' )
			. ssk_b_h( 'How long we keep data' )
			. ssk_b_p( 'We keep personal information only as long as needed for the purposes above. Messages are deleted when no longer needed; comments and their metadata are kept indefinitely unless you ask us to remove them.' )
			. ssk_b_h( 'Your rights' )
			. ssk_b_p( "Depending on where you live (for example under the GDPR, UK GDPR, CCPA/CPRA or India&rsquo;s Digital Personal Data Protection Act), you may have the right to access, correct, delete or restrict the use of your personal data, to object to processing and to withdraw consent. To make a request, email $mail. We do not sell your personal information." )
			. ssk_b_h( 'Children&rsquo;s information' )
			. ssk_b_p( 'The Site is not directed at children under 13 (or the equivalent minimum age in your country) and we do not knowingly collect their personal information. If you believe a child has provided us with personal data, please contact us and we will delete it.' )
			. ssk_b_h( 'Security' )
			. ssk_b_p( 'The Site uses HTTPS encryption and we take reasonable measures to protect information. No method of transmission over the Internet is 100% secure, so we cannot guarantee absolute security.' )
			. ssk_b_h( 'Changes to this policy' )
			. ssk_b_p( 'We may update this policy from time to time. Changes are posted on this page with a new &ldquo;Last updated&rdquo; date.' )
			. ssk_b_h( 'Contact' )
			. ssk_b_p( "Questions about this policy? Email $mail or use our <a href=\"/contact-us/\">Contact page</a>." ),
	);

	/* ------------------------------------------------------------ Terms */
	$pages['terms-of-service'] = array(
		'title'   => 'Terms of Service',
		'content' =>
			ssk_b_p( "<em>$updated</em>" )
			. ssk_b_p( "These Terms of Service govern your use of <a href=\"$url\">$url</a>. By accessing the Site you agree to these terms. If you do not agree, please do not use the Site." )
			. ssk_b_h( 'Use of content' )
			. ssk_b_p( "All articles, images and other content on the Site are owned by $site unless stated otherwise and are protected by copyright. You may read, share links to and quote short excerpts from our content with clear attribution and a link back to the original article. You may not republish, copy or sell full articles without our written permission." )
			. ssk_b_h( 'Acceptable use' )
			. ssk_b_ul(
				array(
					'Do not use the Site for anything unlawful, harmful or fraudulent.',
					'Do not attempt to gain unauthorised access to the Site, its server or database.',
					'Do not post spam, abusive or misleading comments. We may remove any comment at our discretion.',
					'Do not interfere with advertising shown on the Site, including clicking ads artificially.',
				)
			)
			. ssk_b_h( 'Information only' )
			. ssk_b_p( 'Content on the Site is provided for general information and education. It is not professional, legal, financial or tax advice. Please read our <a href="/disclaimer/">Disclaimer</a>.' )
			. ssk_b_h( 'Third-party links and ads' )
			. ssk_b_p( 'The Site contains links to other websites and displays third-party advertising. We are not responsible for the content, products, services or privacy practices of those websites or advertisers.' )
			. ssk_b_h( 'Limitation of liability' )
			. ssk_b_p( "The Site is provided &ldquo;as is&rdquo; without warranties of any kind. To the fullest extent permitted by law, $site is not liable for any loss or damage arising from your use of the Site or reliance on its content." )
			. ssk_b_h( 'Changes' )
			. ssk_b_p( 'We may update these terms at any time. The latest version will always be on this page. Continued use of the Site after changes means you accept the updated terms.' )
			. ssk_b_h( 'Contact' )
			. ssk_b_p( "Questions about these terms? Email $mail." ),
	);

	/* ------------------------------------------------------- Disclaimer */
	$pages['disclaimer'] = array(
		'title'   => 'Disclaimer',
		'content' =>
			ssk_b_p( "<em>$updated</em>" )
			. ssk_b_h( 'General information' )
			. ssk_b_p( "All content published on $site is for general information and educational purposes only. While we work hard to keep our guides accurate and up to date, digital marketing platforms change frequently and we make no guarantees about the completeness, reliability or accuracy of the information." )
			. ssk_b_h( 'No guarantee of results' )
			. ssk_b_p( 'Examples, numbers and case studies in our articles are illustrations. Your results will depend on many factors, including your product, market, budget, competition and execution. Nothing on this Site is a promise of specific traffic, rankings, leads or income.' )
			. ssk_b_h( 'Not professional advice' )
			. ssk_b_p( 'Our content is not legal, financial, tax or other professional advice. Please consult a qualified professional before making decisions that could affect your business.' )
			. ssk_b_h( 'Advertising and affiliate disclosure' )
			. ssk_b_p( 'This Site may display ads served by Google AdSense and other ad networks, and some articles may contain affiliate links. If you buy through an affiliate link we may earn a small commission at no extra cost to you. Ads and commissions never influence our editorial opinions.' )
			. ssk_b_h( 'Trademarks' )
			. ssk_b_p( 'Google, Meta, Facebook, Instagram, LinkedIn and other product names mentioned on this Site are trademarks of their respective owners. We are not affiliated with or endorsed by these companies unless stated.' )
			. ssk_b_h( 'Contact' )
			. ssk_b_p( "If you have questions about this disclaimer, email $mail." ),
	);

	return $pages;
}
