<?php
/**
 * Title: Page — Industry: HOA
 * Slug: cc-modern/page-industry-hoa
 * Categories: cc-page-starters
 * Block Types: core/post-content
 * Post Types: page
 * Description: HOA bookkeeping landing page from the approved Lovable design: photo hero, board intro with quote card, six HOA challenges, three reasons, expertise list, client feedback, FAQ, consultation form and closing call to action.
 * Keywords: hoa, homeowner association, community, industry, landing page, full page
 * Viewport Width: 1400
 *
 * @package cc-modern
 */

if ( ! function_exists( 'cc_modern_hoa_icon' ) ) {
	/**
	 * Outline icons used by the approved HOA design (Lucide, ISC licence).
	 *
	 * @param string $name Icon key.
	 * @return string Inline SVG markup.
	 */
	function cc_modern_hoa_icon( $name ) {
		$paths = array(
			'receipt'   => '<path d="M4 2v20l2-1 2 1 2-1 2 1 2-1 2 1 2-1 2 1V2l-2 1-2-1-2 1-2-1-2 1-2-1-2 1Z"/><path d="M16 8h-6a2 2 0 1 0 0 4h4a2 2 0 1 1 0 4H8"/><path d="M12 17.5v-11"/>',
			'piggy'     => '<path d="M19 5c-1.5 0-2.8 1.4-3 2-3.5-1.5-11-.3-11 5 0 1.8 0 3 2 4.5V20h4v-2h3v2h4v-4c1-.5 1.7-1 2-2h2v-4h-2c0-1-.5-1.5-1-2V5z"/><path d="M2 9v1c0 1.1.9 2 2 2h1"/><path d="M16 11h.01"/>',
			'truck'     => '<path d="M14 18V6a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2v11a1 1 0 0 0 1 1h2"/><path d="M15 18H9"/><path d="M19 18h2a1 1 0 0 0 1-1v-3.65a1 1 0 0 0-.22-.62l-3.48-4.35A1 1 0 0 0 17.52 8H14"/><circle cx="17" cy="18" r="2"/><circle cx="7" cy="18" r="2"/>',
			'report'    => '<path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/><path d="M8 18v-2"/><path d="M12 18v-6"/><path d="M16 18v-4"/>',
			'clipboard' => '<rect x="8" y="2" width="8" height="4" rx="1"/><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><path d="m9 14 2 2 4-4"/>',
			'users'     => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>',
			'usercheck' => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="m16 11 2 2 4-4"/>',
			'cloud'     => '<path d="M17.5 19H9a7 7 0 1 1 6.71-9h1.79a4.5 4.5 0 1 1 0 9Z"/>',
			'shield'    => '<path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/><path d="m9 12 2 2 4-4"/>',
			'check'     => '<path d="M20 6 9 17l-5-5"/>',
		);
		return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $paths[ $name ] . '</svg>';
	}

	/**
	 * A checked list item rendered inside a core list block.
	 *
	 * @param string $text Item text.
	 * @return string Block markup.
	 */
	function cc_modern_hoa_li( $text ) {
		return "<!-- wp:list-item -->\n<li>" . esc_html( $text ) . "</li>\n<!-- /wp:list-item -->\n";
	}

	/**
	 * The orange quote button. Each one opens the consultation form on this page.
	 *
	 * @param string $extra Extra class names.
	 * @return string Block markup.
	 */
	function cc_modern_hoa_button( $extra = '' ) {
		$class = trim( 'cc-actions ' . $extra );
		return '<!-- wp:buttons {"className":"' . $class . '"} -->' . "\n"
			. '<div class="wp-block-buttons ' . $class . '">' . "\n"
			. '<!-- wp:button {"className":"cc-btn cc-hoa-btn"} -->' . "\n"
			. '<div class="wp-block-button cc-btn cc-hoa-btn"><a class="wp-block-button__link wp-element-button" href="#consultation">' . esc_html__( 'Get a Free Quote', 'cc-modern' ) . "</a></div>\n"
			. "<!-- /wp:button -->\n</div>\n<!-- /wp:buttons -->\n";
	}
}

$cc_hoa_challenges = array(
	array( 'receipt', __( 'Assessment Collection Tracking', 'cc-modern' ), __( 'Keeping homeowner payments organized and accurate.', 'cc-modern' ) ),
	array( 'piggy', __( 'Reserve Fund Visibility', 'cc-modern' ), __( 'Understanding available reserves and future obligations.', 'cc-modern' ) ),
	array( 'truck', __( 'Vendor Management', 'cc-modern' ), __( 'Managing landscaping, maintenance, security, and service providers.', 'cc-modern' ) ),
	array( 'report', __( 'Board Reporting', 'cc-modern' ), __( 'Preparing financial information that board members can understand.', 'cc-modern' ) ),
	array( 'clipboard', __( 'Audit Preparation', 'cc-modern' ), __( 'Maintaining organized records year-round.', 'cc-modern' ) ),
	array( 'users', __( 'Volunteer Board Limitations', 'cc-modern' ), __( 'Limited time and accounting expertise among board members.', 'cc-modern' ) ),
);

$cc_hoa_reasons = array(
	array( 'usercheck', __( 'Dedicated Team', 'cc-modern' ), __( 'Consistent bookkeeping professionals who understand your association.', 'cc-modern' ) ),
	array( 'cloud', __( 'Powerful Technology', 'cc-modern' ), __( 'Secure cloud systems and document storage.', 'cc-modern' ) ),
	array( 'shield', __( 'Financial Expertise', 'cc-modern' ), __( 'Accurate books and board-ready reporting.', 'cc-modern' ) ),
);

$cc_hoa_expertise = array(
	__( 'Operating Funds', 'cc-modern' ),
	__( 'Reserve Funds', 'cc-modern' ),
	__( 'Assessment Income', 'cc-modern' ),
	__( 'Special Assessments', 'cc-modern' ),
	__( 'Vendor Payments', 'cc-modern' ),
	__( 'Budget vs Actual Reporting', 'cc-modern' ),
	__( 'Community Maintenance Expenses', 'cc-modern' ),
	__( 'Annual Audit Preparation', 'cc-modern' ),
	__( 'Board Financial Reporting', 'cc-modern' ),
);

$cc_hoa_quotes = array(
	array( __( 'It was a breath of fresh air having someone understand our complex accounting needs and I finally have a high degree of confidence to step back and let Complete Controller run the show.', 'cc-modern' ), 'Roger Lloyd', __( 'Jackson Ross Development', 'cc-modern' ) ),
	array( __( 'My Bookkeeper has been absolutely fantastic, answered all my questions, and really held my hand through the process.', 'cc-modern' ), 'Rena Clancy', __( 'Director, Coronado Chamber of Commerce', 'cc-modern' ) ),
	array( __( "You guys were a real godsend for me. Things keep looking better and I'm so appreciative of how nice and understanding and helpful you were through everything.", 'cc-modern' ), 'Bill Welch', __( 'Owner/Broker, Performance Realty', 'cc-modern' ) ),
);

$cc_hoa_faqs = array(
	array( __( 'Can Complete Controller help our HOA maintain accurate financial records and reporting?', 'cc-modern' ), __( 'Yes. Complete Controller provides professional bookkeeping services that help homeowner associations maintain accurate financial records, reconcile accounts, track income and expenses, and generate clear financial reports. Our goal is to provide the financial visibility HOA boards need to make informed decisions and maintain transparency within their communities.', 'cc-modern' ) ),
	array( __( 'How does Complete Controller help with HOA assessments and dues tracking?', 'cc-modern' ), __( 'Our team helps record and organize assessment income, homeowner payments, and other financial transactions within your bookkeeping system. By maintaining accurate records and reporting, we help boards and management teams gain better visibility into community finances and cash flow.', 'cc-modern' ) ),
	array( __( 'Can Complete Controller work with our HOA management company, CPA, or auditor?', 'cc-modern' ), __( 'Absolutely. We regularly collaborate with management companies, CPAs, auditors, and other financial professionals. Our bookkeeping services help ensure financial records remain organized, accurate, and CPA-ready, making year-end reviews and audits more efficient.', 'cc-modern' ) ),
	array( __( 'How does Complete Controller support reserve fund and operating account management?', 'cc-modern' ), __( 'We help maintain accurate bookkeeping records for both operating and reserve fund activity, providing clear reporting that helps boards understand their financial position. While we do not provide reserve studies or investment advice, we help ensure transactions are properly recorded and reported.', 'cc-modern' ) ),
	array( __( 'Is Complete Controller a good fit for self-managed HOAs and volunteer boards?', 'cc-modern' ), __( 'Yes. Many self-managed associations and volunteer board members choose Complete Controller to reduce administrative burdens and improve financial organization. Our cloud-based bookkeeping solutions help provide the financial support and reporting needed without requiring board members to manage day-to-day bookkeeping tasks themselves.', 'cc-modern' ) ),
);

?>
<!-- wp:group {"className":"cc-starter-page cc-starter-page--hoa","layout":{"type":"default"}} -->
<div class="wp-block-group cc-starter-page cc-starter-page--hoa">

<!-- wp:group {"tagName":"section","className":"cc-section cc-hoa-hero","templateLock":"contentOnly","layout":{"type":"default"}} -->
<section class="wp-block-group cc-section cc-hoa-hero">
<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"cc-hoa-hero__media"} -->
<figure class="wp-block-image size-full cc-hoa-hero__media"><img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/hoa/hoa-hero.jpg' ); ?>" alt="<?php esc_attr_e( 'Bright community clubhouse overlooking a pool and townhomes', 'cc-modern' ); ?>" width="1920" height="1088"/></figure>
<!-- /wp:image -->
<!-- wp:group {"className":"cc-container cc-hoa-hero__copy","layout":{"type":"default"}} -->
<div class="wp-block-group cc-container cc-hoa-hero__copy">
<!-- wp:paragraph {"className":"cc-eyebrow cc-hoa-eyebrow--accent"} -->
<p class="cc-eyebrow cc-hoa-eyebrow--accent"><?php esc_html_e( 'HOA Bookkeeping', 'cc-modern' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><?php esc_html_e( 'HOA Bookkeeping Services for', 'cc-modern' ); ?> <em><?php esc_html_e( 'Stronger', 'cc-modern' ); ?></em> <?php esc_html_e( 'Community Management', 'cc-modern' ); ?></h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"cc-hoa-lead"} -->
<p class="cc-hoa-lead"><?php esc_html_e( 'Keep your reserve funds clean and separate from operating cash. Complete Controller helps homeowner associations maintain accurate books, improve financial transparency, track assessments, and provide board-ready reporting that supports better decisions for your community.', 'cc-modern' ); ?></p>
<!-- /wp:paragraph -->
<?php echo cc_modern_hoa_button(); ?>
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","className":"cc-section cc-hoa-intro","templateLock":"contentOnly","layout":{"type":"default"}} -->
<section class="wp-block-group cc-section cc-hoa-intro">
<!-- wp:group {"className":"cc-container cc-hoa-intro__grid","layout":{"type":"default"}} -->
<div class="wp-block-group cc-container cc-hoa-intro__grid">
<!-- wp:group {"className":"cc-hoa-intro__copy","layout":{"type":"default"}} -->
<div class="wp-block-group cc-hoa-intro__copy">
<!-- wp:paragraph {"className":"cc-eyebrow"} -->
<p class="cc-eyebrow"><?php esc_html_e( 'For boards & managers', 'cc-modern' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Stay organized, transparent, and prepared.', 'cc-modern' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Managing an HOA means balancing homeowner expectations, vendor relationships, reserve planning, and financial accountability.', 'cc-modern' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p><?php esc_html_e( "Whether you're a self-managed association, HOA board, or community management company, maintaining accurate financial records is critical to protecting your community's long-term financial health.", 'cc-modern' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Complete Controller provides outsourced bookkeeping solutions designed to help associations stay organized, transparent, and prepared for every board meeting, audit, and budgeting season.', 'cc-modern' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"cc-hoa-quote-card","layout":{"type":"default"}} -->
<div class="wp-block-group cc-hoa-quote-card">
<!-- wp:paragraph {"className":"cc-eyebrow cc-hoa-eyebrow--accent"} -->
<p class="cc-eyebrow cc-hoa-eyebrow--accent"><?php esc_html_e( 'Free consultation', 'cc-modern' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'See what clean HOA books cost.', 'cc-modern' ); ?></h3>
<!-- /wp:heading -->
<!-- wp:list {"className":"cc-hoa-checks"} -->
<ul class="wp-block-list cc-hoa-checks">
<?php
foreach ( array( __( 'Custom quote for your association', 'cc-modern' ), __( 'No long-term commitment to start', 'cc-modern' ), __( 'Board-ready reports from month one', 'cc-modern' ) ) as $cc_hoa_item ) {
	echo cc_modern_hoa_li( $cc_hoa_item );
}
?>
</ul>
<!-- /wp:list -->
<?php echo cc_modern_hoa_button(); ?>
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","className":"cc-section cc-hoa-challenges","templateLock":"contentOnly","layout":{"type":"default"}} -->
<section class="wp-block-group cc-section cc-hoa-challenges">
<!-- wp:group {"className":"cc-container","layout":{"type":"default"}} -->
<div class="wp-block-group cc-container">
<!-- wp:paragraph {"className":"cc-eyebrow"} -->
<p class="cc-eyebrow"><?php esc_html_e( 'The challenge', 'cc-modern' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Common financial challenges facing HOAs', 'cc-modern' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:group {"className":"cc-hoa-cards","layout":{"type":"default"}} -->
<div class="wp-block-group cc-hoa-cards">
<?php foreach ( $cc_hoa_challenges as $cc_hoa_c ) : ?>
<!-- wp:group {"tagName":"article","className":"cc-hoa-card","layout":{"type":"default"}} -->
<article class="wp-block-group cc-hoa-card">
<!-- wp:html -->
<span class="cc-hoa-card__icon"><?php echo cc_modern_hoa_icon( $cc_hoa_c[0] ); ?></span>
<!-- /wp:html -->
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php echo esc_html( $cc_hoa_c[1] ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p><?php echo esc_html( $cc_hoa_c[2] ); ?></p>
<!-- /wp:paragraph -->
</article>
<!-- /wp:group -->
<?php endforeach; ?>
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","className":"cc-section cc-hoa-reasons","templateLock":"contentOnly","layout":{"type":"default"}} -->
<section class="wp-block-group cc-section cc-hoa-reasons">
<!-- wp:group {"className":"cc-container","layout":{"type":"default"}} -->
<div class="wp-block-group cc-container">
<!-- wp:paragraph {"className":"cc-eyebrow"} -->
<p class="cc-eyebrow"><?php esc_html_e( 'Why us', 'cc-modern' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Why HOA boards choose Complete Controller', 'cc-modern' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:group {"className":"cc-hoa-reasons__grid","layout":{"type":"default"}} -->
<div class="wp-block-group cc-hoa-reasons__grid">
<?php foreach ( $cc_hoa_reasons as $cc_hoa_i => $cc_hoa_r ) : ?>
<!-- wp:group {"className":"cc-hoa-reason","layout":{"type":"default"}} -->
<div class="wp-block-group cc-hoa-reason">
<!-- wp:html -->
<span class="cc-hoa-reason__icon"><?php echo cc_modern_hoa_icon( $cc_hoa_r[0] ); ?></span>
<!-- /wp:html -->
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php echo esc_html( $cc_hoa_r[1] ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p><?php echo esc_html( $cc_hoa_r[2] ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:html -->
<span class="cc-hoa-reason__num" aria-hidden="true">0<?php echo absint( $cc_hoa_i + 1 ); ?></span>
<!-- /wp:html -->
</div>
<!-- /wp:group -->
<?php endforeach; ?>
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","className":"cc-section cc-section--dark cc-hoa-expertise","templateLock":"contentOnly","layout":{"type":"default"}} -->
<section class="wp-block-group cc-section cc-section--dark cc-hoa-expertise">
<!-- wp:group {"className":"cc-container cc-hoa-expertise__grid","layout":{"type":"default"}} -->
<div class="wp-block-group cc-container cc-hoa-expertise__grid">
<!-- wp:group {"className":"cc-hoa-expertise__copy","layout":{"type":"default"}} -->
<div class="wp-block-group cc-hoa-expertise__copy">
<!-- wp:paragraph {"className":"cc-eyebrow cc-hoa-eyebrow--accent"} -->
<p class="cc-eyebrow cc-hoa-eyebrow--accent"><?php esc_html_e( 'Industry expertise', 'cc-modern' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'We understand HOA financial operations.', 'cc-modern' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'HOAs face unique financial responsibilities that require accurate tracking, organized records, and ongoing transparency.', 'cc-modern' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Because we understand how homeowner associations operate, we can help create cleaner books and more meaningful financial reporting.', 'cc-modern' ); ?></p>
<!-- /wp:paragraph -->
<?php echo cc_modern_hoa_button(); ?>
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"cc-hoa-expertise__list","layout":{"type":"default"}} -->
<div class="wp-block-group cc-hoa-expertise__list">
<!-- wp:paragraph {"className":"cc-eyebrow"} -->
<p class="cc-eyebrow"><?php esc_html_e( 'Our team understands', 'cc-modern' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:list {"className":"cc-hoa-checks cc-hoa-checks--ruled"} -->
<ul class="wp-block-list cc-hoa-checks cc-hoa-checks--ruled">
<?php
foreach ( $cc_hoa_expertise as $cc_hoa_item ) {
	echo cc_modern_hoa_li( $cc_hoa_item );
}
?>
</ul>
<!-- /wp:list -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","className":"cc-section cc-hoa-feedback","templateLock":"contentOnly","layout":{"type":"default"}} -->
<section class="wp-block-group cc-section cc-hoa-feedback">
<!-- wp:group {"className":"cc-container","layout":{"type":"default"}} -->
<div class="wp-block-group cc-container">
<!-- wp:group {"className":"cc-hoa-centered","layout":{"type":"default"}} -->
<div class="wp-block-group cc-hoa-centered">
<!-- wp:paragraph {"className":"cc-eyebrow"} -->
<p class="cc-eyebrow"><?php esc_html_e( 'Client feedback', 'cc-modern' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Trusted by businesses that value financial clarity', 'cc-modern' ); ?></h2>
<!-- /wp:heading -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"cc-hoa-quotes","layout":{"type":"default"}} -->
<div class="wp-block-group cc-hoa-quotes">
<?php foreach ( $cc_hoa_quotes as $cc_hoa_q ) : ?>
<!-- wp:group {"tagName":"figure","className":"cc-hoa-quote","layout":{"type":"default"}} -->
<figure class="wp-block-group cc-hoa-quote">
<!-- wp:paragraph {"className":"cc-hoa-quote__text"} -->
<p class="cc-hoa-quote__text"><?php echo esc_html( $cc_hoa_q[0] ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"cc-hoa-quote__name"} -->
<p class="cc-hoa-quote__name"><?php echo esc_html( $cc_hoa_q[1] ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"cc-hoa-quote__org"} -->
<p class="cc-hoa-quote__org"><?php echo esc_html( $cc_hoa_q[2] ); ?></p>
<!-- /wp:paragraph -->
</figure>
<!-- /wp:group -->
<?php endforeach; ?>
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","className":"cc-section cc-hoa-faq","templateLock":"contentOnly","layout":{"type":"default"}} -->
<section class="wp-block-group cc-section cc-hoa-faq">
<!-- wp:group {"className":"cc-container cc-hoa-narrow","layout":{"type":"default"}} -->
<div class="wp-block-group cc-container cc-hoa-narrow">
<!-- wp:paragraph {"className":"cc-eyebrow cc-hoa-centered"} -->
<p class="cc-eyebrow cc-hoa-centered"><?php esc_html_e( 'FAQ', 'cc-modern' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"className":"cc-hoa-centered"} -->
<h2 class="wp-block-heading cc-hoa-centered"><?php esc_html_e( 'Questions from HOA boards', 'cc-modern' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:group {"className":"cc-hoa-faqs","layout":{"type":"default"}} -->
<div class="wp-block-group cc-hoa-faqs">
<?php foreach ( $cc_hoa_faqs as $cc_hoa_f ) : ?>
<!-- wp:details {"className":"cc-hoa-faq__item"} -->
<details class="wp-block-details cc-hoa-faq__item"><summary><?php echo esc_html( $cc_hoa_f[0] ); ?></summary>
<!-- wp:paragraph -->
<p><?php echo esc_html( $cc_hoa_f[1] ); ?></p>
<!-- /wp:paragraph -->
</details>
<!-- /wp:details -->
<?php endforeach; ?>
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->

<?php include CC_MODERN_DIR . '/patterns/contact-form.php'; ?>

<!-- wp:group {"tagName":"section","className":"cc-section cc-hoa-cta","templateLock":"contentOnly","layout":{"type":"default"}} -->
<section class="wp-block-group cc-section cc-hoa-cta">
<!-- wp:group {"className":"cc-container cc-hoa-narrow cc-hoa-centered","layout":{"type":"default"}} -->
<div class="wp-block-group cc-container cc-hoa-narrow cc-hoa-centered">
<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Ready for board-ready books?', 'cc-modern' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Give your community the financial transparency it deserves.', 'cc-modern' ); ?></p>
<!-- /wp:paragraph -->
<?php echo cc_modern_hoa_button(); ?>
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->

<?php
$cc_hoa_schema = array(
	'@context'   => 'https://schema.org',
	'@type'      => 'FAQPage',
	'mainEntity' => array_map(
		function ( $f ) {
			return array(
				'@type'          => 'Question',
				'name'           => $f[0],
				'acceptedAnswer' => array( '@type' => 'Answer', 'text' => $f[1] ),
			);
		},
		$cc_hoa_faqs
	),
);
echo "<!-- wp:html -->\n<script type=\"application/ld+json\">" . str_replace( '</', '<\/', wp_json_encode( $cc_hoa_schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) ) . "</script>\n<!-- /wp:html -->\n";
?>
</div>
<!-- /wp:group -->
