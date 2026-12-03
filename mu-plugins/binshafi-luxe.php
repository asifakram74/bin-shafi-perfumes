<?php
/**
 * Plugin Name: Bin Shafi Luxe Storefront
 * Description: Header icons (wishlist, account, bag), slide-in cart drawer, product-card wishlist hearts, discount badges, quick view, footer social + payment info, home collection tiles styling.
 * Version: 1.0.0
 */
defined( 'ABSPATH' ) || exit;

function bs_luxe_opt( $k ) {
	$o = get_option( 'bs_settings', array() );
	return isset( $o[ $k ] ) ? $o[ $k ] : '';
}

/* ---------- Cart count + drawer fragments ---------- */
add_filter( 'woocommerce_add_to_cart_fragments', function ( $f ) {
	$f['span.bs-cart-count'] = '<span class="bs-cart-count">' . (int) WC()->cart->get_cart_contents_count() . '</span>';
	return $f;
} );

/* ---------- Discount % on the sale badge ---------- */
add_filter( 'woocommerce_sale_flash', function ( $html, $post, $product ) {
	if ( $product && $product->is_type( 'simple' ) && (float) $product->get_regular_price() > 0 && $product->get_sale_price() !== '' ) {
		$pct = round( ( 1 - (float) $product->get_sale_price() / (float) $product->get_regular_price() ) * 100 );
		return '<span class="onsale bs-sale">-' . (int) $pct . '%</span>';
	}
	return $html;
}, 20, 3 );

/* ---------- Product card tools: wishlist heart + quick view ---------- */
add_action( 'woocommerce_before_shop_loop_item', function () {
	global $product;
	if ( ! $product ) {
		return;
	}
	$id   = $product->get_id();
	$name = esc_attr( $product->get_name() );
	echo '<div class="bs-card-tools">'
		. '<button type="button" class="bs-heart" data-id="' . (int) $id . '" aria-pressed="false" aria-label="Save ' . $name . ' to wishlist"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 21s-7.5-4.6-9.6-9.2C.9 8.4 3 5 6.4 5c2 0 3.5 1.1 4.3 2.5h.6C12.1 6.1 13.6 5 15.6 5 19 5 21.1 8.4 19.6 11.8 19.5 11.8 12 21 12 21z"/></svg></button>'
		. '<button type="button" class="bs-qv" data-id="' . (int) $id . '">Quick view</button>'
		. '</div>';
}, 5 );

add_action( 'wp_ajax_bs_quickview', 'bs_quickview' );
add_action( 'wp_ajax_nopriv_bs_quickview', 'bs_quickview' );
function bs_quickview() {
	$p = wc_get_product( isset( $_GET['id'] ) ? absint( $_GET['id'] ) : 0 ); // phpcs:ignore WordPress.Security.NonceVerification
	if ( ! $p || 'publish' !== get_post_status( $p->get_id() ) ) {
		wp_die( 'Not found', '', array( 'response' => 404 ) );
	}
	$id    = $p->get_id();
	$notes = array_filter( array( get_post_meta( $id, '_bs_top_notes', true ), get_post_meta( $id, '_bs_heart_notes', true ), get_post_meta( $id, '_bs_base_notes', true ) ) );
	echo '<div class="bs-qv-grid"><div class="bs-qv-img">' . $p->get_image( 'large' ) . '</div><div class="bs-qv-info">'; // phpcs:ignore WordPress.Security.EscapeOutput
	echo '<p class="bs-qv-fam">' . esc_html( get_post_meta( $id, '_bs_family', true ) ) . '</p>';
	echo '<h2>' . esc_html( $p->get_name() ) . '</h2>';
	if ( $p->get_rating_count() ) {
		echo wc_get_rating_html( $p->get_average_rating() ); // phpcs:ignore WordPress.Security.EscapeOutput
	}
	echo '<p class="bs-qv-price">' . $p->get_price_html() . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput
	echo '<div class="bs-qv-desc">' . wp_kses_post( wpautop( $p->get_short_description() ) ) . '</div>';
	if ( $notes ) {
		echo '<p class="bs-qv-notes"><strong>Notes:</strong> ' . esc_html( implode( ' &middot; ', array_map( 'trim', array_map( function ( $n ) {
			return strtok( $n, ',' );
		}, $notes ) ) ) ) . '</p>';
	}
	if ( $p->is_purchasable() && $p->is_in_stock() && $p->is_type( 'simple' ) ) {
		echo '<div class="bs-qv-actions"><button type="button" class="bs-qv-add" data-id="' . (int) $id . '">Add to bag</button> ';
	} else {
		echo '<div class="bs-qv-actions">';
	}
	echo '<a class="bs-qv-more" href="' . esc_url( get_permalink( $id ) ) . '">View full details</a></div></div></div>';
	wp_die();
}

/* ---------- Drawer, modal, header icons, footer extras ---------- */
add_action( 'wp_footer', function () {
	if ( is_admin() ) {
		return;
	}
	$socials = array();
	foreach ( array( 'instagram' => 'Instagram', 'facebook' => 'Facebook', 'tiktok' => 'TikTok', 'youtube' => 'YouTube' ) as $k => $label ) {
		if ( bs_luxe_opt( $k ) ) {
			$socials[ $label ] = bs_luxe_opt( $k );
		}
	}
	$wa = preg_replace( '/\D/', '', bs_luxe_opt( 'whatsapp' ) );
	if ( $wa ) {
		$socials['WhatsApp'] = 'https://wa.me/' . $wa;
	}
	$cfg = array(
		'ajax'     => admin_url( 'admin-ajax.php' ),
		'wcajax'   => home_url( '/?wc-ajax=add_to_cart' ),
		'account'  => wc_get_page_permalink( 'myaccount' ),
		'wishlist' => get_permalink( get_page_by_path( 'wishlist' ) ) ?: home_url( '/wishlist/' ),
		'cart'     => wc_get_cart_url(),
		'cartN'    => WC()->cart ? (int) WC()->cart->get_cart_contents_count() : 0,
		'social'   => $socials,
	);
	?>
	<div class="bs-drawer" id="bs-drawer" aria-hidden="true">
		<div class="bs-drawer-overlay" data-close></div>
		<aside class="bs-drawer-panel" role="dialog" aria-modal="true" aria-label="Shopping bag">
			<header><h2>Your bag</h2><button type="button" class="bs-x" data-close aria-label="Close bag">&times;</button></header>
			<div class="bs-drawer-body"><div class="widget_shopping_cart_content"><?php woocommerce_mini_cart(); ?></div></div>
			<footer><p>Free delivery on bank transfer &middot; Cash on Delivery available</p></footer>
		</aside>
	</div>
	<div class="bs-modal" id="bs-qv" aria-hidden="true">
		<div class="bs-drawer-overlay" data-close></div>
		<div class="bs-modal-box" role="dialog" aria-modal="true" aria-label="Quick view"><button type="button" class="bs-x" data-close aria-label="Close quick view">&times;</button><div class="bs-qv-body"></div></div>
	</div>
	<script>
	window.BSLUXE = <?php echo wp_json_encode( $cfg ); ?>;
	(function(){
	  var C=window.BSLUXE,d=document,$=window.jQuery;
	  function wish(){try{return JSON.parse(localStorage.getItem('bs-wish')||'[]');}catch(e){return [];}}
	  function saveWish(a){try{localStorage.setItem('bs-wish',JSON.stringify(a));}catch(e){}}
	  function paintWish(){var a=wish();d.querySelectorAll('.bs-wish-count').forEach(function(n){n.textContent=a.length;n.hidden=!a.length;});
	    d.querySelectorAll('.bs-heart').forEach(function(b){var on=a.indexOf(+b.dataset.id)>-1;b.classList.toggle('on',on);b.setAttribute('aria-pressed',on?'true':'false');});} window.bsPaintWish=paintWish;

	  /* header icons */
	  var host=d.querySelector('#et-top-navigation');
	  if(host&&!d.querySelector('.bs-hdr-icons')){
	    var ic=d.createElement('div');ic.className='bs-hdr-icons';
	    ic.innerHTML='<a class="bs-ic bs-ic-wish" href="'+C.wishlist+'" aria-label="Wishlist"><svg viewBox="0 0 24 24"><path d="M12 21s-7.5-4.6-9.6-9.2C.9 8.4 3 5 6.4 5c2 0 3.5 1.1 4.3 2.5h.6C12.1 6.1 13.6 5 15.6 5 19 5 21.1 8.4 19.6 11.8 19.5 11.8 12 21 12 21z"/></svg><span class="bs-wish-count" hidden>0</span></a>'
	     +'<a class="bs-ic bs-ic-acc" href="'+C.account+'" aria-label="My account"><svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4.4 3.6-7 8-7s8 2.6 8 7"/></svg></a>'
	     +'<button type="button" class="bs-ic bs-ic-bag" aria-label="Open shopping bag"><svg viewBox="0 0 24 24"><path d="M5 8h14l-1 12H6L5 8z"/><path d="M9 8V6a3 3 0 0 1 6 0v2"/></svg><span class="bs-cart-count">'+C.cartN+'</span></button>';
	    var s=host.querySelector('#et_top_search');(s&&s.parentNode===host)?host.insertBefore(ic,s.nextSibling):host.appendChild(ic);
	  }

	  /* drawer + modal */
	  var drawer=d.getElementById('bs-drawer'),qv=d.getElementById('bs-qv'),last=null;
	  function open(el){last=d.activeElement;el.classList.add('open');el.setAttribute('aria-hidden','false');d.documentElement.classList.add('bs-lock');var f=el.querySelector('.bs-x');f&&f.focus();}
	  function close(el){el.classList.remove('open');el.setAttribute('aria-hidden','true');if(!d.querySelector('.bs-drawer.open,.bs-modal.open'))d.documentElement.classList.remove('bs-lock');last&&last.focus&&last.focus();}
	  d.addEventListener('click',function(e){
	    if(e.target.closest('.bs-ic-bag')){e.preventDefault();open(drawer);return;}
	    var cartLink=e.target.closest('a[href="'+C.cart+'"]');
	    if(cartLink&&cartLink.closest('#main-header,#top-header')){e.preventDefault();open(drawer);return;}
	    if(e.target.closest('[data-close]')){var m=e.target.closest('.bs-drawer,.bs-modal');m&&close(m);return;}
	    var h=e.target.closest('.bs-heart');
	    if(h){var a=wish(),id=+h.dataset.id,i=a.indexOf(id);i>-1?a.splice(i,1):a.push(id);saveWish(a);paintWish();return;}
	    if(e.target.closest('.bs-fav')){setTimeout(paintWish,50);}
	    var q=e.target.closest('.bs-qv');
	    if(q){var body=qv.querySelector('.bs-qv-body');body.innerHTML='<div class="bs-load">Loading&hellip;</div>';open(qv);
	      fetch(C.ajax+'?action=bs_quickview&id='+q.dataset.id).then(function(r){return r.ok?r.text():Promise.reject();}).then(function(h){body.innerHTML=h;}).catch(function(){body.innerHTML='<p>Sorry, this product could not be loaded.</p>';});return;}
	    var add=e.target.closest('.bs-qv-add');
	    if(add){add.disabled=true;add.textContent='Adding…';
	      var fd=new FormData();fd.append('product_id',add.dataset.id);fd.append('quantity',1);
	      fetch(C.wcajax,{method:'POST',body:fd}).then(function(r){return r.json();}).then(function(){close(qv);if($)$(d.body).trigger('wc_fragment_refresh');setTimeout(function(){open(drawer);},250);}).catch(function(){add.disabled=false;add.textContent='Add to bag';});return;}
	  });
	  d.addEventListener('keydown',function(e){if(e.key==='Escape'){var o=d.querySelector('.bs-drawer.open,.bs-modal.open');o&&close(o);}});
	  if($){$(d.body).on('added_to_cart',function(){setTimeout(function(){open(drawer);},200);});}
	  var msg=d.querySelector('.woocommerce-message');if(msg&&/added to your cart|has been added/i.test(msg.textContent)&&!/checkout|cart/.test(location.pathname)){open(drawer);}

	  /* footer extras */
	  var fb=d.querySelector('#footer-bottom .container');
	  if(fb&&!d.querySelector('.bs-foot-extras')){
	    var soc='';for(var k in C.social){soc+='<a href="'+C.social[k]+'" target="_blank" rel="noopener" aria-label="'+k+'">'+k+'</a>';}
	    var x=d.createElement('div');x.className='bs-foot-extras';
	    x.innerHTML='<div class="bs-pay" aria-label="Payment methods"><span>We accept</span><b>Cash on Delivery</b><b>Bank Transfer</b></div>';
	    fb.insertBefore(x,fb.firstChild);
	  }
	  paintWish();addEventListener('storage',paintWish);
	})();
	</script>
	<?php
}, 60 );

/* ---------- Styles ---------- */
add_action( 'wp_head', function () {
	?>
	<style id="bs-luxe-css">
	html{scroll-behavior:smooth}@media (prefers-reduced-motion:reduce){html{scroll-behavior:auto}}
	html.bs-lock{overflow:hidden}
	/* header icons */
	.bs-hdr-icons{display:flex;align-items:center;gap:4px;margin-left:8px}
	.bs-ic{position:relative;display:inline-flex;align-items:center;justify-content:center;width:40px;height:40px;border-radius:50%;background:transparent;border:0;cursor:pointer;color:#e8cf8f;transition:background .25s,transform .25s}
	.bs-ic:hover{background:rgba(232,207,143,.12);transform:translateY(-1px)}
	.bs-ic svg{width:21px;height:21px;fill:none;stroke:currentColor;stroke-width:1.6;stroke-linecap:round;stroke-linejoin:round}
	.bs-wish-count,.bs-cart-count{position:absolute;top:2px;right:0;min-width:17px;height:17px;padding:0 4px;border-radius:9px;background:#d4af5a;color:#0b0a09;font:600 11px/17px var(--bs-sans,sans-serif);text-align:center}
	.bs-wish-count[hidden]{display:none}
	@media (max-width:980px){.bs-hdr-icons{margin-left:0}.bs-ic-acc{display:none}.bs-ic{width:36px;height:36px}}
	/* card tools */
	.woocommerce ul.products li.product{position:relative}
	.bs-card-tools{position:absolute;top:0;left:0;right:0;aspect-ratio:1/1;pointer-events:none;z-index:6}
	.bs-heart{pointer-events:auto;position:absolute;top:12px;right:12px;width:38px;height:38px;border-radius:50%;border:0;background:rgba(11,10,9,.55);backdrop-filter:blur(6px);cursor:pointer;display:flex;align-items:center;justify-content:center;transition:transform .25s,background .25s}
	.bs-heart svg{width:19px;height:19px;fill:none;stroke:#f2e3b6;stroke-width:1.7;transition:fill .25s,stroke .25s}
	.bs-heart:hover{transform:scale(1.08)}.bs-heart.on{background:#d4af5a}.bs-heart.on svg{fill:#0b0a09;stroke:#0b0a09}
	.bs-qv{pointer-events:auto;position:absolute;left:50%;bottom:14px;transform:translate(-50%,10px);opacity:0;padding:9px 20px;border-radius:999px;border:1px solid rgba(232,207,143,.6);background:rgba(11,10,9,.78);backdrop-filter:blur(6px);color:#f2e3b6;font:500 13px var(--bs-sans,sans-serif);letter-spacing:.04em;cursor:pointer;transition:opacity .3s,transform .3s}
	.woocommerce ul.products li.product:hover .bs-qv,.bs-qv:focus-visible{opacity:1;transform:translate(-50%,0)}
	@media (hover:none){.bs-qv{opacity:1;transform:translate(-50%,0);padding:7px 14px;font-size:12px}}
	.woocommerce span.onsale.bs-sale{background:#d4af5a;color:#0b0a09;border-radius:999px;min-height:0;line-height:1;padding:7px 12px;font-weight:700;top:12px;left:12px;right:auto}
	/* drawer + modal */
	.bs-drawer,.bs-modal{position:fixed;inset:0;z-index:100002;visibility:hidden}
	.bs-drawer.open,.bs-modal.open{visibility:visible}
	.bs-drawer-overlay{position:absolute;inset:0;background:rgba(0,0,0,.55);opacity:0;transition:opacity .35s}
	.open .bs-drawer-overlay{opacity:1}
	.bs-drawer-panel{position:absolute;top:0;right:0;bottom:0;width:min(420px,100%);background:var(--surface,#fbf7ef);color:var(--text,#2a2622);display:flex;flex-direction:column;transform:translateX(100%);transition:transform .45s cubic-bezier(.2,.7,.2,1);box-shadow:-20px 0 60px rgba(0,0,0,.35)}
	.bs-drawer.open .bs-drawer-panel{transform:none}
	.bs-drawer-panel header{display:flex;align-items:center;justify-content:space-between;padding:20px 24px;border-bottom:1px solid var(--line,rgba(0,0,0,.1))}
	.bs-drawer-panel h2{margin:0;font-size:26px}
	.bs-x{border:0;background:transparent;font-size:32px;line-height:1;cursor:pointer;color:inherit;width:40px;height:40px;border-radius:50%}
	.bs-x:hover{background:rgba(128,128,128,.15)}
	.bs-drawer-body{flex:1;overflow:auto;padding:8px 24px}
	.bs-drawer-panel footer{padding:14px 24px;border-top:1px solid var(--line,rgba(0,0,0,.1));font-size:13px;text-align:center;color:var(--muted,#7a7066)}
	.bs-drawer .woocommerce-mini-cart{list-style:none;margin:0;padding:0}
	.bs-drawer .woocommerce-mini-cart-item{position:relative;padding:16px 28px 16px 84px;min-height:92px;border-bottom:1px solid var(--line,rgba(0,0,0,.08))}
	.bs-drawer .woocommerce-mini-cart-item img,.bs-drawer.bs-drawer ul.cart_list li img{position:absolute!important;left:0!important;top:16px!important;width:68px!important;height:68px!important;max-width:none!important;border-radius:12px;object-fit:cover;float:none!important;margin:0!important}
	.bs-drawer ul.cart_list li,.bs-drawer .woocommerce-mini-cart-item{padding-left:84px!important}
	.bs-drawer .woocommerce-mini-cart-item>a:not(.remove){display:block;padding-top:6px}
	.bs-drawer .woocommerce-mini-cart-item a:not(.remove){font-weight:600;color:var(--heading,#111)}
	.bs-drawer .woocommerce-mini-cart-item a.remove{position:absolute;right:0;top:14px;width:24px;height:24px;line-height:22px;text-align:center;border-radius:50%;color:inherit!important;background:rgba(128,128,128,.15)}
	.bs-drawer .quantity{display:block;margin-top:6px;font-size:14px;color:var(--muted,#7a7066)}
	.bs-drawer .woocommerce-mini-cart__total{display:flex;justify-content:space-between;padding:18px 0 6px;font-size:17px}
	.bs-drawer .woocommerce-mini-cart__buttons{display:grid;gap:10px;padding-bottom:14px}
	.bs-drawer .woocommerce-mini-cart__buttons .button{display:block;text-align:center;border-radius:999px!important;padding:14px!important}
	.bs-drawer .woocommerce-mini-cart__empty-message{padding:40px 0;text-align:center;color:var(--muted,#7a7066)}
	.bs-modal-box{position:absolute;top:50%;left:50%;width:min(940px,92vw);max-height:90vh;overflow:auto;transform:translate(-50%,-46%);opacity:0;background:var(--surface,#fbf7ef);color:var(--text,#2a2622);border-radius:26px;box-shadow:0 30px 90px rgba(0,0,0,.5);transition:transform .4s cubic-bezier(.2,.7,.2,1),opacity .3s}
	.bs-modal.open .bs-modal-box{transform:translate(-50%,-50%);opacity:1}
	.bs-modal-box>.bs-x{position:absolute;top:12px;right:12px;z-index:2;background:rgba(0,0,0,.35);color:#fff}
	.bs-qv-grid{display:grid;grid-template-columns:1fr 1fr}
	.bs-qv-img img{width:100%;height:100%;object-fit:cover;display:block;border-radius:26px 0 0 26px}
	.bs-qv-info{padding:44px 40px}.bs-qv-info h2{font-size:40px;margin:4px 0 8px}
	.bs-qv-fam{letter-spacing:.14em;text-transform:uppercase;font-size:12px;color:var(--bs-gold,#b8913a);margin:0}
	.bs-qv-price{font-size:22px;font-weight:600;margin:6px 0 14px}
	.bs-qv-actions{display:flex;gap:12px;flex-wrap:wrap;align-items:center;margin-top:22px}
	.bs-qv-add{border:0;border-radius:999px;background:var(--btn-bg,#0b0a09);color:var(--btn-text,#f2e3b6);padding:14px 30px;font-weight:600;cursor:pointer}
	.bs-qv-more{color:inherit;text-decoration:underline;text-underline-offset:4px}
	.bs-load{padding:80px;text-align:center}
	@media (max-width:760px){.bs-qv-grid{grid-template-columns:1fr}.bs-qv-img img{border-radius:26px 26px 0 0;max-height:320px}.bs-qv-info{padding:26px 24px}.bs-qv-info h2{font-size:32px}}
	/* footer extras */
	.bs-foot-extras{display:flex;flex-wrap:wrap;gap:18px 32px;align-items:center;justify-content:space-between;padding:6px 0 18px;border-bottom:1px solid rgba(232,207,143,.14);margin-bottom:14px}
	.bs-pay{display:flex;gap:10px;align-items:center;flex-wrap:wrap;font-size:13px;color:#cdbf9f}
	.bs-pay b{font-weight:500;padding:6px 14px;border:1px solid rgba(232,207,143,.35);border-radius:999px;color:#ecd9a8}
	.bs-soc{display:flex;gap:10px;flex-wrap:wrap}
	.bs-soc a{padding:6px 14px;border:1px solid rgba(232,207,143,.35);border-radius:999px;color:#ecd9a8!important;font-size:13px;transition:background .25s}
	.bs-soc a:hover{background:rgba(232,207,143,.14)}
	#footer-bottom .et-social-icons{display:none!important}
	/* home: collections + offer */
	.bs-colls{display:grid;grid-template-columns:repeat(3,1fr);gap:22px}
	.bs-coll-tile{position:relative;display:block;aspect-ratio:4/5;border-radius:28px;overflow:hidden;background:#0b0a09;box-shadow:0 18px 50px rgba(0,0,0,.18)}
	.bs-coll-tile img{position:absolute;inset:0;width:100%!important;height:100%!important;object-fit:cover;transition:transform 1.1s cubic-bezier(.2,.7,.2,1)}
	.bs-coll-tile:hover img{transform:scale(1.06)}
	.bs-coll-tile::after{content:"";position:absolute;inset:0;background:linear-gradient(180deg,transparent 35%,rgba(0,0,0,.86))}
	.bs-coll-label{position:absolute;left:28px;right:28px;bottom:26px;z-index:2;color:#f6ecd2;display:grid;gap:2px}
	.bs-coll-label small{letter-spacing:.2em;text-transform:uppercase;font-size:11px;color:#e8cf8f}
	.bs-coll-label strong{font-family:var(--bs-serif,serif);font-size:32px;font-weight:500;line-height:1.1}
	.bs-coll-label em{font-style:normal;font-size:14px;opacity:.85;transition:transform .3s}
	.bs-coll-tile:hover em{transform:translateX(6px)}
	@media (max-width:980px){.bs-colls{grid-template-columns:1fr;gap:16px}.bs-coll-tile{aspect-ratio:16/10}}
	.bs-offer{display:flex;gap:28px;align-items:center;justify-content:space-between;flex-wrap:wrap;padding:46px 52px;border-radius:30px;background:linear-gradient(120deg,#16120d,#2a2014 60%,#3a2c18);color:#f3e7c8;border:1px solid rgba(232,207,143,.25);box-shadow:0 20px 60px rgba(0,0,0,.25)}
	.bs-offer h2{color:#f6ecd2;margin:6px 0 10px}.bs-offer p{max-width:620px;color:#d9ccaa;margin:0}
	@media (max-width:760px){.bs-offer{padding:30px 24px}}
	/* mobile: stack Divi flex rows, tidy header controls */
	@media (max-width:980px){
	#main-content .et_pb_row.et_flex_row{flex-wrap:wrap}
	#main-content .et_pb_row.et_flex_row>.et_pb_column{width:100%!important;max-width:100%!important;flex:1 1 100%!important}
	#main-header #et-top-navigation{display:flex!important;align-items:center;justify-content:flex-end;padding:0!important;float:right!important}
	#main-header #et_mobile_nav_menu{float:none!important;margin:0 0 0 2px!important;display:block}
	#main-header .mobile_menu_bar{position:static!important;padding:0!important;display:flex;align-items:center;height:36px}
	#main-header #et_top_search{margin:0 0 0 4px!important;float:none!important;height:auto!important;display:flex;align-items:center}
	#main-header .container.et_menu_container{display:flex;align-items:center;justify-content:space-between}
	#main-header .logo_container{position:static!important;height:auto!important;width:auto!important;display:flex;align-items:center}
	#main-header #logo{height:44px!important;max-height:44px!important;width:auto!important}
	#main-header #et_top_search #et_search_icon{position:static!important;display:flex;align-items:center;justify-content:center;width:36px;height:36px;top:auto!important;padding:0!important;margin:0!important}
	#main-header #et_top_search #et_search_icon:before{position:static!important;top:auto!important;line-height:1}
	}
	</style>
	<?php
}, 30 );


/* ===== Home product feed: shows every product, loading more as the visitor scrolls ===== */

/** Product cards in every listing: rest on a second picture of the perfume, hover shows its hero slider picture (the featured image). */
add_filter( 'woocommerce_product_get_image', function ( $html, $product, $size ) {
	// Cards ask for "large" (binshafi-gallery.php) rather than the default thumbnail size.
	// The loop-title hook is where every product card (shop, category, home rows, related) prints its picture.
	if ( ! doing_action( 'woocommerce_before_shop_loop_item_title' ) || ! in_array( $size, array( 'large', 'woocommerce_thumbnail' ), true ) ) {
		return $html;
	}
	$titles = array(
		'BS-ZEVARO-30'       => 'bin-shafi-client-zevaro-table',
		'BS-VELORA-30'       => 'bin-shafi-client-velora-marble',
		'BS-SILVEREDGE-30'   => 'bin-shafi-client-silver-edge-tray-crest',
		'BS-BLACKMONARCH-30' => 'bin-shafi-client-black-monarch-petals-crest',
		'BS-NOBLEEMPIRE-30'  => 'bin-shafi-client-noble-empire-garden-crest',
	);
	$sku = $product->get_sku();
	if ( ! isset( $titles[ $sku ] ) || ! $product->get_image_id() ) {
		return $html;
	}
	$ids = get_posts( array( 'post_type' => 'attachment', 'post_status' => 'inherit', 'title' => $titles[ $sku ], 'posts_per_page' => 1, 'fields' => 'ids' ) );
	if ( ! $ids ) {
		return $html;
	}
	return wp_get_attachment_image( $ids[0], $size, false, array( 'alt' => $product->get_name() . ' by Bin Shafi Perfumes', 'loading' => 'lazy' ) )
		. wp_get_attachment_image( $product->get_image_id(), $size, false, array( 'class' => 'bs-hover-img', 'alt' => $product->get_name() . ', styled scene', 'loading' => 'lazy' ) );
}, 20, 3 );

function bs_feed_cards( $page, $per ) {
	$res = wc_get_products( array(
		'status'   => 'publish',
		'limit'    => $per,
		'page'     => $page,
		'paginate' => true,
		'orderby'  => 'menu_order',
		'order'    => 'ASC',
	) );
	$html = '';
	global $post, $product;
	foreach ( $res->products as $p ) {
		$post    = get_post( $p->get_id() ); // phpcs:ignore
		setup_postdata( $post );
		$product = $p; // phpcs:ignore
		ob_start();
		wc_get_template_part( 'content', 'product' );
		$html .= ob_get_clean();
	}
	wp_reset_postdata();
	return array( $html, (int) $res->max_num_pages );
}
add_shortcode( 'bs_product_feed', function ( $atts ) {
	if ( ! function_exists( 'wc_get_products' ) ) {
		return '';
	}
	$a   = shortcode_atts( array( 'per_page' => 4 ), $atts );
	$per = max( 1, (int) $a['per_page'] );
	list( $html, $max ) = bs_feed_cards( 1, $per );
	wc_set_loop_prop( 'columns', 4 );
	$out  = '<div class="bs-feed woocommerce columns-4" data-per="' . $per . '" data-page="1" data-max="' . $max . '">';
	$out .= '<ul class="products columns-4">' . $html . '</ul>';
	$out .= '<div class="bs-feed-end" aria-live="polite"' . ( $max > 1 ? '' : ' hidden' ) . '><span class="bs-feed-dots"><i></i><i></i><i></i></span></div>';
	$out .= '</div>';
	return $out;
} );
add_action( 'wp_ajax_bs_feed', 'bs_feed_ajax' );
add_action( 'wp_ajax_nopriv_bs_feed', 'bs_feed_ajax' );
function bs_feed_ajax() {
	$page = max( 1, (int) ( $_GET['page'] ?? 1 ) );
	$per  = min( 12, max( 1, (int) ( $_GET['per'] ?? 4 ) ) );
	list( $html, $max ) = bs_feed_cards( $page, $per );
	wp_send_json( array( 'html' => $html, 'max' => $max ) );
}
add_action( 'wp_footer', function () {
	if ( ! is_front_page() ) {
		return;
	}
	?>
	<style>
	.bs-feed-end{display:flex;justify-content:center;padding:10px 0 0;min-height:16px}
	.bs-feed-end[hidden]{display:none}
	.bs-feed-dots i{display:inline-block;width:8px;height:8px;margin:0 4px;border-radius:50%;background:#c9a14a;animation:bs-feed-b 1s ease-in-out infinite}
	.bs-feed-dots i:nth-child(2){animation-delay:.15s}.bs-feed-dots i:nth-child(3){animation-delay:.3s}
	@keyframes bs-feed-b{0%,80%,100%{transform:scale(.5);opacity:.4}40%{transform:scale(1);opacity:1}}
	.bs-feed ul.products li.product.bs-new{animation:bs-feed-in .7s cubic-bezier(.2,.7,.2,1) both}
	@keyframes bs-feed-in{from{opacity:0;transform:translateY(26px)}to{opacity:1;transform:none}}
	@media (prefers-reduced-motion:reduce){.bs-feed ul.products li.product.bs-new{animation:none}}
	</style>
	<script>
	(function(){
	  var f=document.querySelector('.bs-feed'); if(!f) return;
	  var end=f.querySelector('.bs-feed-end'), busy=false;
	  function more(){
	    var page=+f.dataset.page, max=+f.dataset.max; if(busy||page>=max) return; busy=true;
	    var url='<?php echo esc_js( admin_url( 'admin-ajax.php' ) ); ?>?action=bs_feed&page='+(page+1)+'&per='+f.dataset.per;
	    fetch(url,{credentials:'same-origin'}).then(function(r){return r.json();}).then(function(j){
	      var ul=f.querySelector('ul.products'), t=document.createElement('div'); t.innerHTML=j.html;
	      [].slice.call(t.children).forEach(function(li){li.classList.add('bs-new');ul.appendChild(li);});
	      f.dataset.page=page+1; f.dataset.max=j.max; busy=false;
	      if(window.bsPaintWish) window.bsPaintWish();
	      if(page+1>=j.max){ end.hidden=true; io&&io.disconnect(); }
	    }).catch(function(){busy=false;});
	  }
	  var io=null;
	  if('IntersectionObserver' in window && !end.hidden){
	    io=new IntersectionObserver(function(es){ if(es[0].isIntersecting) more(); },{rootMargin:'400px 0px'});
	    io.observe(end);
	  } else if(!end.hidden){ while(+f.dataset.page<+f.dataset.max){ more(); break; } }
	})();
	</script>
	<?php
}, 40 );

