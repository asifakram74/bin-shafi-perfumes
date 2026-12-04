/* Bin Shafi green design: home hero rotation, notes panel, reveals. Content stays visible without JS. */
(function () {
	var reduce = window.matchMedia && matchMedia('(prefers-reduced-motion: reduce)').matches;
	var $ = function (id) { return document.getElementById(id); };

	/* Headline words rise in (punctuation stays glued to its word) */
	var t = document.querySelector('.bs-g-title');
	if (t && !reduce) {
		var i = 0;
		(function walk(node) {
			[].slice.call(node.childNodes).forEach(function (n) {
				if (n.nodeType === 3) {
					var frag = document.createDocumentFragment();
					n.textContent.split(/(\s+)/).forEach(function (w) {
						if (!w) return;
						if (/^\s+$/.test(w)) { frag.appendChild(document.createTextNode(w)); return; }
						var o = document.createElement('span'), s = document.createElement('span');
						o.className = 'bs-g-w'; s.textContent = w; s.style.animationDelay = (0.15 + i++ * 0.09) + 's';
						o.appendChild(s); frag.appendChild(o);
					});
					n.parentNode.replaceChild(frag, n);
				} else if (n.nodeType === 1) { walk(n); }
			});
		})(t);
		t.classList.add('bs-g-split');
	}

	/* Hero rotation + notes panel */
	var P = (window.BS_GREEN && BS_GREEN.p) || [];
	var bottle = $('bs-g-bottle'), name = $('bs-g-name'), dots = $('bs-g-dots');
	var esc = function (s) { var d = document.createElement('div'); d.textContent = s || ''; return d.innerHTML; };
	function notes(i) {
		var box = $('bs-g-notes'), p = P[i];
		if (!box || !p) return;
		box.classList.add('bs-g-out');
		setTimeout(function () {
			box.innerHTML = [['Top', p.t], ['Heart', p.h], ['Base', p.b]].map(function (a) {
				return '<div class="bs-g-note"><p class="bs-g-k">' + esc(p.n) + '</p><h3>' + a[0] + ' notes</h3><p>' + esc(a[1]) + '</p></div>';
			}).join('');
			box.classList.remove('bs-g-out');
		}, 300);
		document.querySelectorAll('.bs-g-tabs button').forEach(function (b, k) { b.classList.toggle('is-on', k === i); b.setAttribute('aria-selected', k === i); });
	}
	document.querySelectorAll('.bs-g-tabs button').forEach(function (b) {
		b.addEventListener('click', function () { notes(+b.getAttribute('data-i')); });
	});

	if (bottle && P.length > 1) {
		P.forEach(function (p) { var im = new Image(); im.src = p.img; });
		var cur = 0, timer, paused = false;
		P.forEach(function (p, i) {
			var d = document.createElement('button');
			d.type = 'button'; d.setAttribute('aria-label', 'Show ' + p.n);
			d.addEventListener('click', function () { go(i); });
			dots.appendChild(d);
		});
		function paint(i) {
			var p = P[i];
			bottle.src = p.img; bottle.alt = p.n + ' eau de parfum by Bin Shafi Perfumes';
			$('bs-g-nm').textContent = p.n; $('bs-g-fam').textContent = p.f;
			name.href = p.url; $('bs-g-link').href = p.url;
			document.documentElement.style.setProperty('--bs-g-tint', p.c);
			[].forEach.call(dots.children, function (d, k) {
				d.classList.remove('on');
				if (k === i) { void d.offsetWidth; d.classList.add('on'); }
			});
		}
		function go(i) {
			cur = i;
			bottle.classList.add('bs-g-out'); name.classList.add('bs-g-out');
			setTimeout(function () { paint(i); bottle.classList.remove('bs-g-out'); name.classList.remove('bs-g-out'); }, 430);
			notes(i);
			schedule();
		}
		function schedule() {
			clearTimeout(timer);
			if (!reduce && !paused) timer = setTimeout(function () { go((cur + 1) % P.length); }, 3600);
		}
		var hero = document.querySelector('.bs-g-hero');
		hero.addEventListener('mouseenter', function () { paused = true; clearTimeout(timer); hero.classList.add('bs-g-paused'); });
		hero.addEventListener('mouseleave', function () { paused = false; hero.classList.remove('bs-g-paused'); schedule(); });
		paint(0); schedule();
	}

	/* Scroll reveal for the story block */
	if ('IntersectionObserver' in window && !reduce) {
		var els = document.querySelectorAll('.bs-g-reveal');
		els.forEach(function (e) { e.classList.add('bs-g-pre'); });
		var io = new IntersectionObserver(function (es) {
			es.forEach(function (e) { if (e.isIntersecting) { e.target.classList.add('bs-g-in-view'); io.unobserve(e.target); } });
		}, { threshold: 0.12 });
		els.forEach(function (e) { io.observe(e); });
	}
})();

/* Product page buttons: row 1 = quantity, Add to cart, heart (wishlist); row 2 = Buy Now, Order on WhatsApp */
(function () {
	var form = document.querySelector('.single-product div.product .summary form.cart');
	if (!form) return;
	var add = form.querySelector('.single_add_to_cart_button:not(.bs-buy-now)');
	var buy = form.querySelector('.bs-buy-now');
	var summary = form.closest('.summary') || document;
	var fav = summary.querySelector('.bs-fav');
	var wa = summary.querySelector('.bs-wa-order .bs-wa-btn');
	if (fav && add) {
		fav.setAttribute('aria-label', 'Save to wishlist'); fav.title = 'Save to wishlist';
		add.insertAdjacentElement('beforebegin', fav); // quantity · heart · Add to cart
		form.classList.add('bs-g-has-fav');
	}
	if (buy && wa) {
		var row = document.createElement('div');
		row.className = 'bs-g-buyrow';
		buy.parentNode.insertBefore(row, buy);
		row.appendChild(buy); row.appendChild(wa);
	}
	// The wishlist script rewrites the button text; keep a matching label for screen readers.
	if (fav && 'MutationObserver' in window) {
		new MutationObserver(function () {
			var t = fav.classList.contains('on') ? 'Saved to wishlist' : 'Save to wishlist';
			if (fav.getAttribute('aria-label') !== t) { fav.setAttribute('aria-label', t); fav.title = t; }
		}).observe(fav, { attributes: true, attributeFilter: ['class'] });
	}
})();

/* FAQ answers slide open and closed (native <details> snaps). Works for every .bs-g-qa (home and FAQs page). */
(function () {
	var reduce = window.matchMedia && matchMedia('(prefers-reduced-motion: reduce)').matches;
	if (reduce || !Element.prototype.animate) return;
	var EASE = 'cubic-bezier(.2,.7,.2,1)', MS = 420;
	document.addEventListener('click', function (e) {
		var s = e.target.closest && e.target.closest('details.bs-g-qa > summary');
		if (!s) return;
		e.preventDefault();
		var d = s.parentNode, ans = d.querySelector('p');
		if (d._bsAnim) { d._bsAnim.cancel(); }
		var from = d.getBoundingClientRect().height;
		var closing = d.open && !d.classList.contains('bs-closing');
		var to;
		if (closing) {
			d.classList.add('bs-closing');
			to = s.getBoundingClientRect().height + (d.offsetHeight - d.clientHeight);
		} else {
			d.classList.remove('bs-closing');
			d.open = true;
			to = d.getBoundingClientRect().height;
		}
		d.style.overflow = 'hidden';
		var a = d.animate({ height: [from + 'px', to + 'px'] }, { duration: MS, easing: EASE });
		if (ans) ans.animate({ opacity: closing ? [1, 0] : [0, 1], transform: closing ? ['none', 'translateY(-6px)'] : ['translateY(-6px)', 'none'] }, { duration: closing ? MS * 0.6 : MS, easing: EASE, fill: 'both' });
		d._bsAnim = a;
		a.onfinish = function () {
			if (closing) { d.open = false; d.classList.remove('bs-closing'); }
			if (ans) ans.getAnimations().forEach(function (x) { x.cancel(); });
			d.style.overflow = ''; d._bsAnim = null;
		};
		a.oncancel = function () { d.style.overflow = ''; };
	});
})();

/* Film cards: play each loop only while it is on screen; arrows scroll one card. */
(function () {
	var track = document.querySelector('.bs-g-films-track');
	if (!track) return;
	var still = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	var vids = track.querySelectorAll('video');
	if ('IntersectionObserver' in window && !still) {
		var io = new IntersectionObserver(function (list) {
			list.forEach(function (e) {
				var v = e.target;
				if (e.isIntersecting) { if (v.preload !== 'auto') { v.preload = 'auto'; } var p = v.play(); if (p && p.catch) p.catch(function () {}); }
				else { v.pause(); }
			});
		}, { threshold: 0.35 });
		vids.forEach(function (v) { io.observe(v); });
	}
	document.querySelectorAll('.bs-g-films-nav button').forEach(function (b) {
		b.addEventListener('click', function () {
			var card = track.querySelector('.bs-g-film');
			var step = card ? card.getBoundingClientRect().width + 24 : track.clientWidth / 3;
			track.scrollBy({ left: step * Number(b.getAttribute('data-d')), behavior: 'smooth' });
		});
	});
})();
