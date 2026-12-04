<?php
/**
 * Plugin Name: Bin Shafi FAQs
 * Description: One list of customer questions. The FAQs page shows all of them by topic ([bs_faq_page]),
 *              the home page shows the top 5 (bs_faq_top()), and the FAQ schema is built from the same list.
 *              Answers only use facts already published on the site (policies, product pages).
 *              Questions waiting for the client's answer are in bs_faq_pending() and are NOT shown.
 */
defined( 'ABSPATH' ) || exit;

/**
 * Topics => questions. Each question: q, a (simple HTML: links allowed), top (1–5 = order on the home page).
 * Links use {shop}, {track}, {shipping}, {returns}, {payment}, {discovery}, {wa}.
 */
function bs_faq_data() {
	return array(
		'Ordering & delivery' => array(
			array( 'q' => 'Do you deliver across Pakistan?', 'a' => 'Yes. We deliver to addresses all over Pakistan, including Karachi, Lahore, Islamabad, Rawalpindi, Faisalabad, Multan and Peshawar. We do not ship outside Pakistan at the moment.' ),
			array( 'q' => 'When will my parcel reach me?', 'top' => 2, 'a' => 'Orders usually arrive within 4–5 working days of confirmation. Remote areas can take a little longer, and courier delays, public holidays or weather can affect timings.' ),
			array( 'q' => 'How much is delivery?', 'top' => 3, 'a' => 'Delivery is free anywhere in Pakistan when you pay by Bank Transfer in advance. With Cash on Delivery, standard delivery charges apply and are shown at checkout before you confirm.' ),
			array( 'q' => 'Can I order on WhatsApp?', 'a' => 'Yes. Message us on <a href="{wa}">WhatsApp at 0328 0328481</a> with the fragrance and your city, and we will confirm your order and dispatch it.' ),
			array( 'q' => 'Will you confirm my order?', 'a' => 'Yes. We confirm every order by phone, WhatsApp or email before it is dispatched, so please give a phone number you can answer.' ),
			array( 'q' => 'How can I track my order?', 'a' => 'Once your parcel is with the courier we send you the tracking details. You can also check the status any time on the <a href="{track}">Order Tracking</a> page with your order number and billing email.' ),
			array( 'q' => 'Can I cancel my order?', 'a' => 'Yes, as long as it has not been dispatched yet. If you already paid by Bank Transfer, we refund you in full.' ),
		),
		'Payment' => array(
			array( 'q' => 'Is Cash on Delivery available?', 'top' => 1, 'a' => 'Yes. You can pay the courier in cash when your parcel arrives, anywhere we deliver in Pakistan. Standard delivery charges apply with Cash on Delivery.' ),
			array( 'q' => 'How do I pay by Bank Transfer?', 'a' => 'Choose Bank Transfer at checkout and you will see our account details. Transfer the total, then enter the reference at checkout or send the receipt on WhatsApp with your order number. We dispatch as soon as the payment is confirmed. Orders not paid within 3 days may be cancelled.' ),
			array( 'q' => 'Is it safe to pay?', 'a' => 'We will never ask for card numbers, PINs, passwords or one-time codes. Only pay into the account shown on this website or confirmed on our official WhatsApp number, 0328 0328481.' ),
		),
		'Our fragrances' => array(
			array( 'q' => 'What size are the bottles?', 'a' => 'Every Bin Shafi Eau de Parfum comes in a 50 ml bottle with a crystal-cut cap, presented in our black-and-gold crest gift box.' ),
			array( 'q' => 'Which fragrance should I choose?', 'top' => 5, 'a' => 'For fresh, everyday wear choose <strong>Silver Edge</strong> (fresh, aromatic, woody) or <strong>Zevaro</strong> (fresh, marine, woody). For warm, evening scents choose <strong>Black Monarch</strong> (warm, sweet, woody) or <strong>Noble Empire</strong> (amber, woody, spicy). For a fruity floral choose <strong>Velora</strong>. Still unsure? Try them all in the <a href="{discovery}">Discovery Set</a>.' ),
			array( 'q' => 'Which perfumes are for men, women or both?', 'a' => 'Black Monarch, Silver Edge and Zevaro are made for men, Velora for women, and Noble Empire is unisex. Fragrance is personal, so wear whichever one you love.' ),
			array( 'q' => 'Which perfume is best for the office?', 'a' => 'Fresh scents are the easiest choice for daytime and office wear: Silver Edge and Zevaro. Save the warmer Black Monarch and Noble Empire for evenings and occasions.' ),
			array( 'q' => 'What is the difference between Eau de Parfum and Eau de Toilette?', 'a' => 'Eau de Parfum has a higher concentration of perfume oils than Eau de Toilette, so it usually smells richer and lasts longer. All Bin Shafi fragrances are Eau de Parfum.' ),
			array( 'q' => 'What is in the Discovery Set?', 'a' => 'A tester of each of our five fragrances (Noble Empire, Black Monarch, Silver Edge, Velora and Zevaro) in a black gift box with the gold-foil crest. It is the easiest way to find your signature, or a ready-made gift. <a href="{discovery}">See the Discovery Set</a>.' ),
			array( 'q' => 'Can I try a fragrance before buying a full bottle?', 'a' => 'Yes. The <a href="{discovery}">Discovery Set</a> has a tester of every fragrance, so you can wear each one before choosing a 50 ml bottle.' ),
			array( 'q' => 'Do the perfumes come gift-ready?', 'a' => 'Yes. Every 50 ml bottle is presented in our black-and-gold crest box, and the Discovery Set comes in its own gift box.' ),
		),
		'Wearing & care' => array(
			array( 'q' => 'How should I apply perfume?', 'a' => 'Spray from about 15 cm onto your pulse points: wrists, neck and behind the ears. It lasts longer on moisturised skin. Avoid rubbing your wrists together, which can dull the top notes.' ),
			array( 'q' => 'What is the best way to store perfume?', 'a' => 'Keep the bottle closed, upright and in a cool, dry place away from direct sunlight and heat, such as a drawer or its box. Avoid leaving it in the bathroom or a hot car.' ),
		),
		'Returns & exchanges' => array(
			array( 'q' => 'What is your return policy?', 'top' => 4, 'a' => 'You can return a product that is unopened, unused and still sealed if you contact us within 14 days of delivery. For hygiene reasons we cannot take back opened fragrances unless they are faulty. <a href="{returns}">Read the full Returns &amp; Refunds Policy</a>.' ),
			array( 'q' => 'What if my parcel arrives damaged or leaking?', 'a' => 'Check that the parcel is sealed and undamaged before accepting it. If the product arrives damaged, leaking or incorrect, contact us within 48 hours of delivery with clear photos and we will arrange a replacement or refund.' ),
			array( 'q' => 'How long does a refund take?', 'a' => 'For an approved return you can choose a replacement or a refund. Refunds are sent by bank transfer within 5–10 working days of us receiving and checking the parcel.' ),
			array( 'q' => 'Can I return an opened Discovery Set?', 'a' => 'No. Testers and Discovery Sets cannot be returned once opened, unless they arrived faulty.' ),
		),
	);
}

/**
 * Questions customers ask often (seen on other perfume shops) that need the client's own answer.
 * Not shown anywhere until an answer is added to bs_faq_data().
 */
function bs_faq_pending() {
	return array(
		'How long does the fragrance last on skin?',
		'What is the perfume oil concentration?',
		'Do your perfumes contain alcohol? (and the namaz question)',
		'Are these original / your own fragrances or inspired by other brands?',
		'Do you have a shop or outlet I can visit?',
		'Can the perfume cause allergies or rashes? (ingredients)',
	);
}

function bs_faq_links( $html ) {
	$page = function ( $slug, $fallback ) {
		$p = get_page_by_path( $slug );
		return $p ? get_permalink( $p ) : home_url( $fallback );
	};
	$disc = get_page_by_path( 'discovery-set', OBJECT, 'product' );
	$map  = array(
		'{shop}'      => function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' ),
		'{track}'     => $page( 'order-tracking', '/order-tracking/' ),
		'{shipping}'  => $page( 'shipping-delivery', '/shipping-delivery/' ),
		'{returns}'   => $page( 'returns-refunds', '/returns-refunds/' ),
		'{payment}'   => $page( 'payment-policy', '/payment-policy/' ),
		'{discovery}' => $disc ? get_permalink( $disc ) : home_url( '/product/discovery-set/' ),
		'{wa}'        => function_exists( 'bs_wa_link' ) && bs_wa_link() ? bs_wa_link() : 'https://wa.me/923280328481',
	);
	foreach ( $map as $k => $url ) {
		$html = str_replace( $k, esc_url( $url ), $html );
	}
	return wp_kses( $html, array( 'a' => array( 'href' => true ), 'strong' => array() ) );
}

function bs_faq_item( $x, $open = false ) {
	return '<details class="bs-g-qa"' . ( $open ? ' open' : '' ) . '><summary>' . esc_html( $x['q'] ) . '</summary><p>' . bs_faq_links( $x['a'] ) . '</p></details>';
}

/** The top 5 for the home page, in order. */
function bs_faq_top( $n = 5 ) {
	$top = array();
	foreach ( bs_faq_data() as $items ) {
		foreach ( $items as $x ) {
			if ( ! empty( $x['top'] ) ) {
				$top[ $x['top'] ] = $x;
			}
		}
	}
	ksort( $top );
	return array_slice( array_values( $top ), 0, $n );
}

/* ---------- FAQs page: [bs_faq_page] ---------- */
add_shortcode( 'bs_faq_page', function () {
	$data  = bs_faq_data();
	$nav   = '';
	$body  = '';
	foreach ( $data as $topic => $items ) {
		$id    = 'faq-' . sanitize_title( $topic );
		$nav  .= '<a href="#' . $id . '">' . esc_html( $topic ) . '</a>';
		$list  = '';
		foreach ( $items as $x ) {
			$list .= bs_faq_item( $x );
		}
		$body .= '<section class="bs-faqp-group" id="' . $id . '"><h2>' . esc_html( $topic ) . '</h2><div class="bs-faqp-list">' . $list . '</div></section>';
	}
	$wa = function_exists( 'bs_wa_link' ) && bs_wa_link() ? bs_wa_link() : 'https://wa.me/923280328481';
	return '<div class="bs-faqp">'
		. '<nav class="bs-faqp-nav" aria-label="FAQ topics">' . $nav . '</nav>'
		. $body
		. '<div class="bs-faqp-cta"><div><p class="bs-g-k">Still curious?</p><h2>Ask us on <em>WhatsApp</em></h2><p>Tell us what you like to wear and we will help you choose. We reply quickly.</p></div>'
		. '<a class="bs-g-btn" href="' . esc_url( $wa ) . '">Chat on WhatsApp</a></div>'
		. '</div>';
} );

/* FAQ schema for the FAQs page, from the same list (the seo plugin's own FAQ schema needs <details> in the stored content, which this page no longer has). */
add_action( 'wp_head', function () {
	if ( ! is_page( 'faqs' ) || false === strpos( (string) get_post_field( 'post_content', get_queried_object_id() ), '[bs_faq_page]' ) ) {
		return;
	}
	$items = array();
	foreach ( bs_faq_data() as $list ) {
		foreach ( $list as $x ) {
			$items[] = array(
				'@type'          => 'Question',
				'name'           => $x['q'],
				'acceptedAnswer' => array( '@type' => 'Answer', 'text' => html_entity_decode( wp_strip_all_tags( bs_faq_links( $x['a'] ) ) ) ),
			);
		}
	}
	echo '<script type="application/ld+json">' . wp_json_encode( array( '@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => $items ), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . "</script>\n";
}, 30 );
