/**
 * Catalog: instant filters, sort dropdown, load more, and the filters
 * drawer (641px to 1279px) and bottom sheet (up to 640px).
 *
 * Each filter change builds the WooCommerce filter URL, updates the address
 * bar and fetches that page, then swaps the parts marked data-cs-region.
 * Everything is a normal link or form field, so the page also works without
 * this script.
 */
(function () {
	'use strict';

	var root = document.querySelector('[data-cs-catalog]');
	if (!root) {
		return;
	}

	document.documentElement.classList.add('cs-js');

	var form = document.querySelector('[data-cs-filters-form]');
	var drawer = document.querySelector('[data-cs-filters]');
	var drawerQuery = window.matchMedia('(max-width: 1279.98px)');
	var canFetch = !!(window.fetch && window.DOMParser && window.history && window.history.pushState);
	var request = null;
	var lastFocus = null;

	/* ------------------------------------------------------------------
	 * Loading pages and swapping regions
	 * ------------------------------------------------------------------ */

	function parse(html) {
		return new DOMParser().parseFromString(html, 'text/html');
	}

	function get(url) {
		if (request) {
			request.abort();
		}
		request = window.AbortController ? new AbortController() : null;
		return fetch(url, {
			credentials: 'same-origin',
			signal: request ? request.signal : undefined,
			headers: { 'X-Requested-With': 'cs-catalog' }
		}).then(function (response) {
			if (!response.ok) {
				throw new Error('HTTP ' + response.status);
			}
			return response.text();
		}).then(parse);
	}

	function swapRegions(doc) {
		doc.querySelectorAll('[data-cs-region]').forEach(function (fresh) {
			var name = fresh.getAttribute('data-cs-region');
			var current = document.querySelector('[data-cs-region="' + name + '"]');
			if (!current) {
				return;
			}
			if (current.getAttribute('data-cs-swap') === 'text') {
				current.textContent = fresh.textContent.trim();
				return;
			}
			current.replaceWith(document.importNode(fresh, true));
		});
	}

	function load(url, push) {
		if (!canFetch) {
			window.location.href = url;
			return;
		}
		showSkeleton(false);
		get(url).then(function (doc) {
			swapRegions(doc);
			syncForm(doc);
			var count = document.querySelector('[data-cs-region="count"]');
			if (count) {
				count.classList.remove('cs-skel-text');
			}
			if (push) {
				window.history.pushState({ csCatalog: true }, '', url);
			}
			root.classList.remove('is-loading');
		}).catch(function (error) {
			if (error && error.name === 'AbortError') {
				return;
			}
			window.location.href = url;
		});
	}

	window.addEventListener('popstate', function () {
		if (window.location.pathname !== currentPath) {
			goCategory(window.location.href, false);
		} else {
			load(window.location.href, false);
		}
	});

	/* ------------------------------------------------------------------
	 * Filter URL from the form
	 * ------------------------------------------------------------------ */

	function buildUrl() {
		var url = new URL(form.getAttribute('action'), window.location.href);
		var params = new URLSearchParams();
		var groups = {};

		form.querySelectorAll('input[data-cs-tax]:checked').forEach(function (input) {
			var tax = input.getAttribute('data-cs-tax');
			(groups[tax] = groups[tax] || []).push(input.value);
		});

		Object.keys(groups).forEach(function (tax) {
			if (tax === 'product_brand') {
				params.set('product_brand', groups[tax].join(','));
			} else {
				var name = tax.replace(/^pa_/, '');
				params.set('filter_' + name, groups[tax].join(','));
				params.set('query_type_' + name, 'or');
			}
		});

		if (price) {
			// The text fields hold the exact amounts (the sliders snap to
			// steps of 100), so a typed 1,250 stays 1,250.
			var lo = digits(price.minInput.value, price.min);
			var hi = digits(price.maxInput.value, price.max);
			if (lo > price.min) {
				params.set('min_price', lo);
			}
			if (hi < price.max) {
				params.set('max_price', hi);
			}
		}

		var instock = form.querySelector('[data-cs-instock]');
		if (instock && instock.checked) {
			params.set('instock', '1');
		}

		var orderby = new URL(window.location.href).searchParams.get('orderby');
		if (orderby) {
			params.set('orderby', orderby);
		}

		url.search = params.toString().replace(/%2C/gi, ',');
		return url.toString();
	}

	function commit() {
		load(buildUrl(), true);
	}

	// Bring the form in line with the page that was just loaded (removing a
	// chip or "Clear all" unchecks the matching options).
	function syncForm(doc) {
		var fresh = doc.querySelector('[data-cs-filters-form]');
		if (!fresh || !form) {
			return;
		}

		form.querySelectorAll('input[data-cs-tax]').forEach(function (input) {
			var match = fresh.querySelector('input[data-cs-tax="' + input.getAttribute('data-cs-tax') + '"][value="' + CSS.escape(input.value) + '"]');
			if (match) {
				input.checked = match.checked;
				input.disabled = match.disabled;
				input.closest('label').classList.toggle('is-off', match.disabled);
				// Faceted counts change with the other filters.
				var count = input.closest('label').querySelector('.cs-fopt__count');
				var freshCount = match.closest('label').querySelector('.cs-fopt__count');
				if (count && freshCount) {
					count.textContent = freshCount.textContent;
				}
			}
		});

		var instock = form.querySelector('[data-cs-instock]');
		var freshInstock = fresh.querySelector('[data-cs-instock]');
		if (instock && freshInstock) {
			instock.checked = freshInstock.checked;
		}

		if (price) {
			var lo = fresh.querySelector('[data-cs-price-min]');
			var hi = fresh.querySelector('[data-cs-price-max]');
			// Skip while the user is typing in a price field: the result of
			// the previous change must not wipe what they are entering now.
			var typing = document.activeElement === price.minInput || document.activeElement === price.maxInput;
			if (lo && hi && !typing) {
				setPrice(digits(lo.value, price.min), digits(hi.value, price.max));
			}
			var picks = fresh.querySelectorAll('.cs-price__pick');
			form.querySelectorAll('.cs-price__pick').forEach(function (pick, index) {
				pick.classList.toggle('is-active', !!(picks[index] && picks[index].classList.contains('is-active')));
			});
		}
	}

	/* ------------------------------------------------------------------
	 * Form controls
	 * ------------------------------------------------------------------ */

	var price = null;

	function bindForm() {
		if (!form) {
			return;
		}

		form.addEventListener('change', function (event) {
			var target = event.target;
			if (target.matches('input[data-cs-tax], [data-cs-instock]')) {
				commit();
			}
		});

		form.addEventListener('submit', function (event) {
			event.preventDefault();
			commit();
		});

		// Group toggles.
		form.addEventListener('click', function (event) {
			var toggle = event.target.closest('.cs-fgroup__toggle');
			if (toggle) {
				var group = toggle.closest('.cs-fgroup');
				var open = group.classList.toggle('is-closed') === false;
				toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
				return;
			}

			var more = event.target.closest('[data-cs-brand-more]');
			if (more) {
				var brands = more.closest('.cs-fgroup');
				var expanded = brands.classList.toggle('is-expanded');
				more.setAttribute('aria-expanded', expanded ? 'true' : 'false');
				// The label (desktop / mobile count, or "Show less") follows
				// .is-expanded in catalog.css.
				return;
			}

			var pick = event.target.closest('.cs-price__pick');
			if (pick && price) {
				event.preventDefault();
				var min = pick.getAttribute('data-min');
				var max = pick.getAttribute('data-max');
				setPrice(min === '' ? price.min : Number(min), max === '' ? price.max : Number(max));
				form.querySelectorAll('.cs-price__pick').forEach(function (item) {
					item.classList.toggle('is-active', item === pick);
				});
				commit();
			}
		});

		// Brand search.
		var search = form.querySelector('[data-cs-brand-search]');
		if (search) {
			search.addEventListener('input', function () {
				var term = search.value.trim().toLowerCase();
				var group = search.closest('.cs-fgroup');
				group.classList.toggle('is-searching', term !== '');
				group.querySelectorAll('.cs-fopt').forEach(function (option) {
					option.hidden = term !== '' && option.getAttribute('data-cs-name').indexOf(term) === -1;
				});
			});
			search.addEventListener('keydown', function (event) {
				if (event.key === 'Enter') {
					event.preventDefault();
				}
			});
		}

		setupPrice();
	}

	bindForm();

	/* ------------------------------------------------------------------
	 * Price: two native range inputs, number fields, histogram and tooltip
	 * ------------------------------------------------------------------ */

	function money(value) {
		return (price.symbol ? price.symbol + ' ' : '') + Number(value).toLocaleString('en-US');
	}

	function setupPrice() {
		var box = form.querySelector('[data-cs-price]');
		if (!box) {
			return;
		}

		price = {
			box: box,
			range: box.querySelector('.cs-price__range'),
			lo: box.querySelector('[data-cs-price-lo]'),
			hi: box.querySelector('[data-cs-price-hi]'),
			minInput: box.querySelector('[data-cs-price-min]'),
			maxInput: box.querySelector('[data-cs-price-max]'),
			tip: box.querySelector('[data-cs-price-tip]'),
			bars: box.querySelectorAll('.cs-price__hist span'),
			symbol: box.getAttribute('data-symbol') || '',
			step: Number(box.getAttribute('data-step')) || 100
		};
		price.min = Number(price.lo.min);
		price.max = Number(price.lo.max);
		price.applied = [digits(price.minInput.value, price.min), digits(price.maxInput.value, price.max)];

		function onInput(event) {
			var moving = event.target;
			var lo = Number(price.lo.value);
			var hi = Number(price.hi.value);
			if (lo > hi) {
				if (moving === price.lo) {
					lo = hi;
				} else {
					hi = lo;
				}
			}
			setPrice(lo, hi);
			showTip(moving === price.lo ? lo : hi);
		}

		[price.lo, price.hi].forEach(function (input) {
			input.addEventListener('input', onInput);
			input.addEventListener('change', function () {
				price.tip.hidden = true;
				clearPicks();
				commit();
			});
			input.addEventListener('pointerup', function () {
				price.tip.hidden = true;
			});
			input.addEventListener('blur', function () {
				price.tip.hidden = true;
			});
		});

		[price.minInput, price.maxInput].forEach(function (input) {
			input.addEventListener('keydown', function (event) {
				if (event.key === 'Enter') {
					event.preventDefault();
					input.blur();
				}
			});
			input.addEventListener('change', function () {
				var lo = clamp(digits(price.minInput.value, price.min));
				var hi = clamp(digits(price.maxInput.value, price.max));
				// Nothing changed (e.g. the field was only focused): no reload.
				if (lo === price.applied[0] && hi === price.applied[1]) {
					setPrice(lo, hi);
					return;
				}
				if (lo > hi) {
					var swap = lo;
					lo = hi;
					hi = swap;
				}
				setPrice(lo, hi);
				clearPicks();
				commit();
			});
		});
	}

	// Number typed in a price field, which may contain commas.
	function digits(text, fallback) {
		var value = parseFloat(String(text).replace(/[^0-9.]/g, ''));
		return isNaN(value) ? fallback : value;
	}

	// Typed amounts are kept exact, only held inside the available range.
	function clamp(value) {
		return Math.min(price.max, Math.max(price.min, Math.round(value)));
	}

	function clearPicks() {
		form.querySelectorAll('.cs-price__pick').forEach(function (item) {
			item.classList.remove('is-active');
		});
	}

	function setPrice(lo, hi) {
		var span = Math.max(1, price.max - price.min);
		lo = Math.min(price.max, Math.max(price.min, lo));
		hi = Math.min(price.max, Math.max(price.min, hi));

		price.lo.value = lo;
		price.hi.value = hi;
		price.applied = [lo, hi];
		price.minInput.value = Number(lo).toLocaleString('en-US');
		price.maxInput.value = Number(hi).toLocaleString('en-US');

		price.range.style.setProperty('--lo', ((lo - price.min) / span * 100) + '%');
		price.range.style.setProperty('--hi', ((hi - price.min) / span * 100) + '%');

		// Keep the low thumb reachable when both thumbs sit at the top end.
		price.lo.classList.toggle('is-top', lo > price.min + span * 0.9);

		var width = span / price.bars.length;
		price.bars.forEach(function (bar, index) {
			var from = price.min + width * index;
			bar.classList.toggle('is-in', from + width > lo && from < hi);
		});
	}

	function showTip(value) {
		var span = Math.max(1, price.max - price.min);
		price.tip.textContent = money(value);
		price.tip.style.setProperty('--p', (value - price.min) / span);
		price.tip.hidden = false;
	}

	/* ------------------------------------------------------------------
	 * Links: chips, Clear all, sort items, quick picks without JS state
	 * ------------------------------------------------------------------ */

	document.addEventListener('click', function (event) {
		var link = event.target.closest('a[data-cs-link]');
		if (link && !event.defaultPrevented && !event.metaKey && !event.ctrlKey && !event.shiftKey && event.button === 0) {
			event.preventDefault();
			closeSorts();
			load(link.href, true);
			return;
		}

		var more = event.target.closest('a[data-cs-more]');
		if (more && canFetch && !event.metaKey && !event.ctrlKey) {
			event.preventDefault();
			loadMore(more);
			return;
		}

		var sortBtn = event.target.closest('.cs-sort__btn');
		if (sortBtn) {
			var sort = sortBtn.closest('.cs-sort');
			var open = !sort.classList.contains('is-open');
			closeSorts();
			sort.classList.toggle('is-open', open);
			sortBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
			return;
		}

		if (!event.target.closest('.cs-sort')) {
			closeSorts();
		}

		// Chip dropdowns ("Bat type (2)"): one open at a time, close outside.
		var drop = event.target.closest('[data-cs-chipdrop]');
		document.querySelectorAll('[data-cs-chipdrop][open]').forEach(function (other) {
			if (other !== drop) {
				other.removeAttribute('open');
			}
		});
	});

	function closeSorts() {
		document.querySelectorAll('.cs-sort.is-open').forEach(function (sort) {
			sort.classList.remove('is-open');
			var btn = sort.querySelector('.cs-sort__btn');
			if (btn) {
				btn.setAttribute('aria-expanded', 'false');
			}
		});
	}

	/* ------------------------------------------------------------------
	 * Load more
	 * ------------------------------------------------------------------ */

	function loadMore(button) {
		button.classList.add('is-loading');
		button.setAttribute('aria-busy', 'true');

		// Placeholder cards for the products on their way.
		var list = document.querySelector('#cs-cat-grid .cs-cat__products');
		var wanted = parseInt(button.getAttribute('data-cs-next-count'), 10) || 3;
		var placeholders = [];
		if (list) {
			var cards = skeletonCards(Math.min(12, wanted));
			placeholders = Array.prototype.slice.call(cards.childNodes);
			list.appendChild(cards);
		}
		var clear = function () {
			placeholders.forEach(function (card) {
				card.remove();
			});
		};

		fetch(button.href, { credentials: 'same-origin', headers: { 'X-Requested-With': 'cs-catalog' } })
			.then(function (response) {
				if (!response.ok) {
					throw new Error('HTTP ' + response.status);
				}
				return response.text();
			})
			.then(function (html) {
				var doc = parse(html);
				clear();
				var items = doc.querySelectorAll('#cs-cat-grid .cs-cat__products > li.product');
				var first = null;
				items.forEach(function (item) {
					var node = document.importNode(item, true);
					list.appendChild(node);
					first = first || node;
				});
				var fresh = doc.querySelector('[data-cs-region="more"]');
				var current = document.querySelector('[data-cs-region="more"]');
				if (fresh && current) {
					current.replaceWith(document.importNode(fresh, true));
				}
				var focusable = first && first.querySelector('.cs-card__link');
				if (focusable) {
					focusable.focus({ preventScroll: true });
				}
			})
			.catch(function () {
				clear();
				window.location.href = button.href;
			});
	}

	/* ------------------------------------------------------------------
	 * Sub-category chips: open the category without a page reload. The
	 * grid shows a skeleton while it loads, then the hero, chips, filters,
	 * products and the text block are swapped and the filters re-bound.
	 * ------------------------------------------------------------------ */

	var currentPath = window.location.pathname;

	function skeletonGrid(count) {
		var list = document.createElement('ul');
		list.className = 'products cs-products cs-cat__products cs-skel-grid';
		list.setAttribute('aria-hidden', 'true');
		list.appendChild(skeletonCards(count));
		return list;
	}

	function skeletonCards(count) {
		var list = document.createDocumentFragment();
		for (var i = 0; i < count; i++) {
			var card = document.createElement('li');
			card.className = 'cs-skel-card';
			card.innerHTML = '<span class="cs-skel cs-skel--media"></span>' +
				'<span class="cs-skel-card__body">' +
				'<span class="cs-skel cs-skel--line cs-skel--short"></span>' +
				'<span class="cs-skel cs-skel--line"></span>' +
				'<span class="cs-skel cs-skel--line cs-skel--price"></span>' +
				'</span>';
			list.appendChild(card);
		}
		return list;
	}

	function showSkeleton(hero) {
		var grid = document.getElementById('cs-cat-grid');
		if (grid) {
			var shown = grid.querySelectorAll('li.product').length;
			grid.textContent = '';
			grid.appendChild(skeletonGrid(Math.max(4, Math.min(8, shown || 8))));
			grid.setAttribute('aria-busy', 'true');
		}
		var more = document.querySelector('[data-cs-region="more"]');
		if (more) {
			more.textContent = '';
		}
		var count = document.querySelector('[data-cs-region="count"]');
		if (count) {
			count.classList.add('cs-skel-text');
		}
		if (hero) {
			document.querySelectorAll('.cs-chero__title, .cs-chero__text').forEach(function (el) {
				el.classList.add('cs-skel-fade');
			});
		}
	}

	// Replace a page section with the one from the fetched page (or remove
	// it, or add it after an anchor when it is new).
	function swapSection(doc, selector, after) {
		var current = document.querySelector(selector);
		var fresh = doc.querySelector(selector);
		if (fresh) {
			var node = document.importNode(fresh, true);
			node.classList.add('is-in');
			if (current) {
				current.replaceWith(node);
			} else if (after && document.querySelector(after)) {
				document.querySelector(after).after(node);
			}
		} else if (current) {
			current.remove();
		}
	}

	function goCategory(url, push) {
		if (!canFetch) {
			window.location.href = url;
			return;
		}
		closeDrawer();
		closeSorts();
		showSkeleton(true);

		get(url).then(function (doc) {
			if (!doc.querySelector('[data-cs-catalog]')) {
				throw new Error('Not a catalog page');
			}
			swapSection(doc, '.cs-chero');
			swapSection(doc, '.cs-subcats', '.cs-chero');
			swapSection(doc, '#cs-cat');
			swapSection(doc, '.cs-cat-seo', '#cs-cat');
			document.title = doc.title;
			document.body.className = doc.body.className;

			if (push) {
				window.history.pushState({ csCatalog: true }, '', url);
			}
			currentPath = new URL(url, window.location.href).pathname;

			// The filters belong to the new category: bind them again.
			root = document.querySelector('[data-cs-catalog]');
			form = document.querySelector('[data-cs-filters-form]');
			drawer = document.querySelector('[data-cs-filters]');
			price = null;
			bindForm();
			watchSidebar();

			// Bring the chips into view if the hero above changed height.
			var chips = document.querySelector('.cs-subcats');
			if (chips && chips.getBoundingClientRect().top < 0) {
				chips.scrollIntoView({ block: 'start' });
			}
		}).catch(function (error) {
			if (error && error.name === 'AbortError') {
				return;
			}
			window.location.href = url;
		});
	}

	document.addEventListener('click', function (event) {
		var chip = event.target.closest('.cs-subcats__chip');
		if (!chip || event.defaultPrevented || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey || event.button !== 0) {
			return;
		}
		event.preventDefault();
		if (chip.classList.contains('is-active') && new URL(chip.href).pathname === currentPath) {
			return;
		}
		// Show the choice at once.
		document.querySelectorAll('.cs-subcats__chip').forEach(function (other) {
			other.classList.toggle('is-active', other === chip);
			if (other === chip) {
				other.setAttribute('aria-current', 'page');
			} else {
				other.removeAttribute('aria-current');
			}
		});
		goCategory(chip.href, true);
	});

	/* ------------------------------------------------------------------
	 * Drawer and bottom sheet
	 * ------------------------------------------------------------------ */

	function focusables() {
		return Array.prototype.filter.call(
			drawer.querySelectorAll('a[href], button:not([disabled]), input:not([disabled]):not([type="hidden"]), [tabindex]:not([tabindex="-1"])'),
			function (el) {
				return el.offsetParent !== null || el === document.activeElement;
			}
		);
	}

	function openDrawer() {
		if (!drawer || !drawerQuery.matches) {
			return;
		}
		lastFocus = document.activeElement;
		drawer.classList.add('is-open');
		drawer.setAttribute('role', 'dialog');
		drawer.setAttribute('aria-modal', 'true');
		document.body.classList.add('cs-lock');
		document.querySelectorAll('[data-cs-filters-open]').forEach(function (btn) {
			btn.setAttribute('aria-expanded', 'true');
		});
		var close = drawer.querySelector('.cs-filters__close');
		window.setTimeout(function () {
			if (close) {
				close.focus();
			}
		}, 50);
	}

	function closeDrawer() {
		if (!drawer || !drawer.classList.contains('is-open')) {
			return;
		}
		drawer.classList.remove('is-open');
		drawer.removeAttribute('role');
		drawer.removeAttribute('aria-modal');
		document.body.classList.remove('cs-lock');
		document.querySelectorAll('[data-cs-filters-open]').forEach(function (btn) {
			btn.setAttribute('aria-expanded', 'false');
		});
		if (lastFocus && lastFocus.focus) {
			lastFocus.focus();
		}
	}

	document.addEventListener('click', function (event) {
		if (event.target.closest('[data-cs-filters-open]')) {
			openDrawer();
		} else if (event.target.closest('[data-cs-filters-close]')) {
			closeDrawer();
		}
	});

	document.addEventListener('keydown', function (event) {
		if (event.key === 'Escape') {
			var openDrop = document.querySelector('[data-cs-chipdrop][open]');
			if (openDrop) {
				openDrop.removeAttribute('open');
				openDrop.querySelector('summary').focus();
				return;
			}
			var openSort = document.querySelector('.cs-sort.is-open');
			if (openSort) {
				closeSorts();
				var btn = openSort.querySelector('.cs-sort__btn');
				if (btn) {
					btn.focus();
				}
				return;
			}
			closeDrawer();
			return;
		}

		// Keep focus inside the open drawer.
		if (event.key === 'Tab' && drawer && drawer.classList.contains('is-open')) {
			var items = focusables();
			if (!items.length) {
				return;
			}
			var first = items[0];
			var last = items[items.length - 1];
			if (event.shiftKey && document.activeElement === first) {
				event.preventDefault();
				last.focus();
			} else if (!event.shiftKey && document.activeElement === last) {
				event.preventDefault();
				first.focus();
			}
		}
	});

	/* ------------------------------------------------------------------
	 * Sidebar (1280px and up): one page scroll. The sidebar sticks below
	 * the header; when it is taller than the screen it scrolls with the
	 * page until its bottom shows, then holds there.
	 * ------------------------------------------------------------------ */

	var sideObserver = window.ResizeObserver ? new ResizeObserver(function () {
		fitSidebar();
	}) : null;

	function fitSidebar() {
		if (!drawer) {
			return;
		}
		if (drawerQuery.matches) {
			drawer.style.removeProperty('--cs-filters-top');
			return;
		}
		var header = document.querySelector('.cs-header');
		var gap = 24;
		var below = gap;
		if (header && 'sticky' === window.getComputedStyle(header).position) {
			below = (parseFloat(window.getComputedStyle(header).top) || 0) + header.offsetHeight + gap;
		}
		var top = Math.min(below, window.innerHeight - drawer.offsetHeight - gap);
		drawer.style.setProperty('--cs-filters-top', Math.round(top) + 'px');
	}

	function watchSidebar() {
		if (sideObserver) {
			sideObserver.disconnect();
			if (drawer) {
				sideObserver.observe(drawer);
			}
		}
		fitSidebar();
	}

	watchSidebar();
	window.addEventListener('resize', fitSidebar);

	var onQuery = function () {
		if (!drawerQuery.matches) {
			closeDrawer();
		}
		fitSidebar();
	};
	if (drawerQuery.addEventListener) {
		drawerQuery.addEventListener('change', onQuery);
	} else if (drawerQuery.addListener) {
		drawerQuery.addListener(onQuery);
	}
})();
