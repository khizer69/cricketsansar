/**
 * Product page: gallery, video, share, size (variation)
 * switching, match-ready add-ons, quantity, live Add to cart total,
 * "Finish the setup" accessories and the review form toggle.
 *
 * The add to cart form also works without this script.
 */
(function () {
	'use strict';

	/* ------------------------------------------------------------------
	 * Gallery: a scroll-snap track of photos, thumbnails, dots, counter
	 * ------------------------------------------------------------------ */
	var gallery = document.querySelector('[data-cs-gallery]');
	var track = gallery && gallery.querySelector('[data-cs-track]');
	var slides = track ? Array.prototype.slice.call(track.querySelectorAll('.cs-pdp-slide')) : [];
	var thumbs = gallery ? Array.prototype.slice.call(gallery.querySelectorAll('[data-cs-thumb]')) : [];
	var dots = gallery ? Array.prototype.slice.call(gallery.querySelectorAll('.cs-pdp-pager span')) : [];
	var counter = gallery && gallery.querySelector('[data-cs-counter]');
	var current = 0;

	function show(index, smooth) {
		if (!track || !slides[index]) {
			return;
		}
		track.scrollTo({ left: slides[index].offsetLeft - track.offsetLeft, behavior: smooth === false ? 'auto' : 'smooth' });
		mark(index);
	}

	function mark(index) {
		current = index;
		thumbs.forEach(function (thumb, i) {
			thumb.classList.toggle('is-active', i === index);
			if (i === index) {
				thumb.setAttribute('aria-current', 'true');
			} else {
				thumb.removeAttribute('aria-current');
			}
		});
		dots.forEach(function (dot, i) {
			dot.classList.toggle('is-active', i === index);
		});
		if (counter) {
			counter.textContent = index + 1;
		}
	}

	if (track && slides.length) {
		thumbs.forEach(function (thumb) {
			thumb.addEventListener('click', function () {
				show(parseInt(thumb.getAttribute('data-cs-thumb'), 10));
			});
		});

		var ticking = false;
		track.addEventListener('scroll', function () {
			if (ticking) {
				return;
			}
			ticking = true;
			window.requestAnimationFrame(function () {
				ticking = false;
				var index = Math.round(track.scrollLeft / Math.max(1, track.clientWidth));
				if (index !== current) {
					mark(Math.max(0, Math.min(slides.length - 1, index)));
				}
			});
		}, { passive: true });

		track.addEventListener('keydown', function (event) {
			if (event.key === 'ArrowRight' || event.key === 'ArrowLeft') {
				event.preventDefault();
				show(Math.max(0, Math.min(slides.length - 1, current + (event.key === 'ArrowRight' ? 1 : -1))));
			}
		});
	}

	/* Video in a pop-up (YouTube or a video file). */
	var modal = document.querySelector('[data-cs-video-modal]');
	var frame = modal && modal.querySelector('[data-cs-video-frame]');
	var lastFocus = null;

	function youtubeId(url) {
		var match = String(url).match(/(?:youtube\.com\/(?:watch\?v=|embed\/|shorts\/)|youtu\.be\/)([\w-]{6,})/);
		return match ? match[1] : '';
	}

	function closeVideo() {
		if (!modal || modal.hidden) {
			return;
		}
		modal.hidden = true;
		frame.textContent = '';
		document.body.classList.remove('cs-lock');
		if (lastFocus) {
			lastFocus.focus();
		}
	}

	document.addEventListener('click', function (event) {
		var open = event.target.closest('[data-cs-video]');
		if (open && modal) {
			lastFocus = open;
			var url = open.getAttribute('data-cs-video');
			var id = youtubeId(url);
			frame.textContent = '';
			if (id) {
				var iframe = document.createElement('iframe');
				iframe.src = 'https://www.youtube-nocookie.com/embed/' + encodeURIComponent(id) + '?autoplay=1&rel=0';
				iframe.title = open.getAttribute('aria-label') || '';
				iframe.allow = 'autoplay; encrypted-media; picture-in-picture';
				iframe.allowFullscreen = true;
				frame.appendChild(iframe);
			} else {
				var video = document.createElement('video');
				video.src = url;
				video.controls = true;
				video.autoplay = true;
				video.playsInline = true;
				frame.appendChild(video);
			}
			modal.hidden = false;
			document.body.classList.add('cs-lock');
			modal.querySelector('.cs-pdp-video__close').focus();
			return;
		}
		if (event.target.closest('[data-cs-video-close]')) {
			closeVideo();
		}
	});

	document.addEventListener('keydown', function (event) {
		if (event.key === 'Escape') {
			closeVideo();
		}
	});

	/* Share. */
	var share = document.querySelector('[data-cs-share]');
	if (share) {
		share.addEventListener('click', function () {
			var data = { title: document.title, url: window.location.href.split('#')[0] };
			if (navigator.share) {
				navigator.share(data).catch(function () {});
			} else if (navigator.clipboard) {
				navigator.clipboard.writeText(data.url).then(function () {
					share.classList.add('is-copied');
					window.setTimeout(function () {
						share.classList.remove('is-copied');
					}, 1500);
				});
			}
		});
	}

	/* ------------------------------------------------------------------
	 * Buy panel form
	 * ------------------------------------------------------------------ */
	var form = document.querySelector('[data-cs-pdp]');
	if (!form) {
		return;
	}

	var data = {};
	try {
		data = JSON.parse(form.getAttribute('data-product')) || {};
	} catch (e) {
		data = {};
	}
	var fmt = data.format || { symbol: '', position: 'left_space', decimals: 0, thousand: ',', decimal: '.' };
	var t = data.i18n || {};
	var variations = data.variations || [];
	var price = Number(data.price) || 0;
	var inStock = true;

	var qtyInput = form.querySelector('[data-cs-qty-input]');
	var addBtn = form.querySelector('[data-cs-add]');
	var addLabel = form.querySelector('[data-cs-add-label]');
	var buyBtn = form.querySelector('.cs-pdp-buy');
	var priceEl = document.querySelector('[data-cs-price]');
	var wasEl = document.querySelector('[data-cs-was]');
	var skuEl = document.querySelector('[data-cs-sku]');
	var stockTag = document.querySelector('[data-cs-stock-tag]');
	var variationInput = form.querySelector('[data-cs-variation]');

	// Same output as wc_price(): symbol, non-breaking space, number.
	function money(amount) {
		var fixed = Number(amount).toFixed(fmt.decimals);
		var parts = fixed.split('.');
		parts[0] = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, fmt.thousand);
		var number = parts.join(fmt.decimal);
		var symbol = '<span class="woocommerce-Price-currencySymbol">' + fmt.symbol + '</span>';
		var map = {
			left: symbol + number,
			right: number + symbol,
			left_space: symbol + '&nbsp;' + number,
			right_space: number + '&nbsp;' + symbol
		};
		return '<span class="woocommerce-Price-amount amount"><bdi>' + (map[fmt.position] || map.left_space) + '</bdi></span>';
	}

	function servicesTotal() {
		var sum = 0;
		form.querySelectorAll('[data-cs-service]').forEach(function (row) {
			var yes = row.querySelector('input[type="radio"][value="1"]');
			if (yes && yes.checked) {
				sum += Number(row.getAttribute('data-price')) || 0;
			}
		});
		return sum;
	}

	function quantity() {
		return Math.max(1, parseInt(qtyInput && qtyInput.value, 10) || 1);
	}

	function updateTotal() {
		if (!addLabel) {
			return;
		}
		if (!inStock) {
			addLabel.textContent = t.soldOut || '';
			return;
		}
		if (variationInput && !Number(variationInput.value)) {
			addLabel.textContent = t.choose || '';
			return;
		}
		addLabel.innerHTML = (t.add || '') + '&nbsp; · &nbsp;' + money((price + servicesTotal()) * quantity());
	}

	/* Sizes (variations). */
	function selected() {
		var choice = {};
		form.querySelectorAll('[data-cs-attr]').forEach(function (group) {
			choice[group.getAttribute('data-cs-attr')] = group.querySelector('[data-cs-attr-input]').value;
		});
		return choice;
	}

	function matches(variation, choice, skip) {
		return Object.keys(choice).every(function (key) {
			if (key === skip || !choice[key]) {
				return true;
			}
			var value = variation.attrs[key];
			return !value || value === choice[key];
		});
	}

	function refreshOptions() {
		var choice = selected();
		form.querySelectorAll('[data-cs-attr]').forEach(function (group) {
			var key = group.getAttribute('data-cs-attr');
			group.querySelectorAll('.cs-pdp-size__option').forEach(function (button) {
				var test = Object.assign({}, choice);
				test[key] = button.getAttribute('data-value');
				var available = variations.some(function (variation) {
					return variation.stock && matches(variation, test);
				});
				button.classList.toggle('is-off', !available);
				button.setAttribute('aria-disabled', available ? 'false' : 'true');
			});
		});
	}

	function applyVariation() {
		if (!variationInput) {
			return;
		}
		var choice = selected();
		var found = null;
		variations.some(function (variation) {
			if (matches(variation, choice) && Object.keys(choice).every(function (key) { return choice[key]; })) {
				found = variation;
				return true;
			}
			return false;
		});

		variationInput.value = found ? found.id : 0;
		if (found) {
			price = found.price;
			inStock = !!found.stock;
			if (priceEl) {
				priceEl.innerHTML = money(found.price);
			}
			if (wasEl) {
				wasEl.innerHTML = money(found.regular);
				wasEl.hidden = !(found.regular > found.price);
			}
			if (skuEl && found.sku) {
				skuEl.textContent = found.sku;
			}
			if (qtyInput) {
				qtyInput.max = found.max > 0 ? found.max : '';
			}
			if (stockTag) {
				stockTag.hidden = inStock && !found.low;
				stockTag.textContent = (inStock ? t.lowStock : t.soldOut) || '';
			}
			if (found.image) {
				slides.some(function (slide, index) {
					if (Number(slide.getAttribute('data-image-id')) === found.image) {
						show(index);
						return true;
					}
					return false;
				});
			}
		} else {
			inStock = false;
		}
		if (addBtn) {
			addBtn.disabled = !inStock;
		}
		if (buyBtn) {
			buyBtn.disabled = !inStock;
		}
		refreshOptions();
		updateTotal();
	}

	form.querySelectorAll('[data-cs-attr]').forEach(function (group) {
		var input = group.querySelector('[data-cs-attr-input]');
		var name = group.querySelector('[data-cs-attr-name]');
		group.addEventListener('click', function (event) {
			var button = event.target.closest('.cs-pdp-size__option');
			if (!button || button.classList.contains('is-off')) {
				return;
			}
			group.querySelectorAll('.cs-pdp-size__option').forEach(function (other) {
				var on = other === button;
				other.classList.toggle('is-active', on);
				other.setAttribute('aria-checked', on ? 'true' : 'false');
			});
			input.value = button.getAttribute('data-value');
			if (name) {
				name.textContent = button.getAttribute('data-long');
			}
			applyVariation();
		});
	});

	/* Match-ready add-ons: Yes / No, and the name field when needed. */
	form.querySelectorAll('[data-cs-service]').forEach(function (row) {
		var field = row.querySelector('[data-cs-service-text]');
		var sync = function () {
			var yes = row.querySelector('input[type="radio"][value="1"]').checked;
			row.classList.toggle('is-on', yes);
			var sw = row.querySelector('.cs-pdp-switch');
			if (sw) {
				sw.setAttribute('aria-checked', yes ? 'true' : 'false');
			}
			if (field) {
				field.required = yes;
				if (yes && document.activeElement && row.contains(document.activeElement) && document.activeElement.type === 'radio') {
					field.focus();
				}
			}
			updateTotal();
		};
		row.addEventListener('change', sync);
		// The mobile switch: one tap toggles Yes / No.
		var toggle = row.querySelector('.cs-pdp-switch');
		if (toggle) {
			toggle.addEventListener('click', function () {
				var yes = row.querySelector('input[type="radio"][value="1"]');
				var no = row.querySelector('input[type="radio"][value="0"]');
				(yes.checked ? no : yes).checked = true;
				sync();
			});
		}
		sync();
	});

	/* Quantity. */
	form.querySelectorAll('[data-cs-qty]').forEach(function (button) {
		button.addEventListener('click', function () {
			var max = parseInt(qtyInput.max, 10) || Infinity;
			qtyInput.value = Math.max(1, Math.min(max, quantity() + parseInt(button.getAttribute('data-cs-qty'), 10)));
			updateTotal();
		});
	});
	if (qtyInput) {
		qtyInput.addEventListener('input', updateTotal);
	}

	/* Finish the setup: ticks and "Add all". */
	var setup = form.querySelector('[data-cs-setup]');
	if (setup) {
		var boxes = Array.prototype.slice.call(setup.querySelectorAll('input[type="checkbox"]'));
		var allBtn = setup.querySelector('[data-cs-setup-all]');
		var allLabel = allBtn ? allBtn.innerHTML : '';
		var syncSetup = function () {
			boxes.forEach(function (box) {
				box.closest('.cs-pdp-setup__item').classList.toggle('is-checked', box.checked);
			});
			if (allBtn) {
				var all = boxes.every(function (box) {
					return box.checked;
				});
				allBtn.innerHTML = all ? (t.removeAll || '') : allLabel;
			}
		};
		setup.addEventListener('change', syncSetup);
		if (allBtn) {
			allBtn.addEventListener('click', function () {
				var all = boxes.every(function (box) {
					return box.checked;
				});
				boxes.forEach(function (box) {
					box.checked = !all;
				});
				syncSetup();
			});
		}
		syncSetup();
	}

	// Stop a double click from adding twice.
	form.addEventListener('submit', function () {
		window.setTimeout(function () {
			form.querySelectorAll('button[type="submit"]').forEach(function (button) {
				button.classList.add('is-loading');
			});
		}, 0);
	});

	applyVariation();
	updateTotal();

	/* Reviews: "Write a review" opens the form. */
	var reviewToggle = document.querySelector('[data-cs-reviews-toggle]');
	var reviewPanel = document.getElementById('cs-pdp-reviews-panel');
	if (reviewToggle && reviewPanel) {
		reviewToggle.addEventListener('click', function () {
			var open = !reviewPanel.classList.contains('is-open');
			reviewPanel.classList.toggle('is-open', open);
			reviewToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
			if (open) {
				var formWrap = reviewPanel.querySelector('#review_form_wrapper') || reviewPanel;
				formWrap.scrollIntoView({ behavior: 'smooth', block: 'start' });
				var first = reviewPanel.querySelector('#review_form input, #review_form textarea, #review_form select');
				if (first) {
					window.setTimeout(function () {
						first.focus({ preventScroll: true });
					}, 400);
				}
			}
		});
		// Open straight away after a review error or "#reviews" link.
		if (/#(reviews|review_form|comment)/.test(window.location.hash)) {
			reviewToggle.click();
		}
	}

	/* ------------------------------------------------------------------
	 * Bat size guide (inc/size-guide.php): opens on the size picked on
	 * the product; a bat in the lineup highlights its row.
	 * ------------------------------------------------------------------ */
	var guide = document.querySelector('[data-cs-size-guide]');
	if (guide) {
		var guideBody = guide.querySelector('.cs-sg__body');
		var guideClose = guide.querySelector('.cs-sg__close');
		var guideFocus = null;
		var guideTimer;

		var setGuideSize = function (key, scroll) {
			var row = null;
			guide.querySelectorAll('[data-cs-sg-size]').forEach(function (bat) {
				var on = bat.getAttribute('data-cs-sg-size') === key;
				bat.classList.toggle('is-active', on);
				bat.setAttribute('aria-pressed', on ? 'true' : 'false');
			});
			guide.querySelectorAll('[data-cs-sg-row]').forEach(function (item) {
				var on = item.getAttribute('data-cs-sg-row') === key;
				item.classList.toggle('is-active', on);
				if (on) {
					row = item;
				}
			});
			// Bring the row into view inside the modal, not the page.
			if (scroll && row) {
				var top = row.getBoundingClientRect().top - guideBody.getBoundingClientRect().top;
				var bottom = top + row.offsetHeight;
				if (top < 0 || bottom > guideBody.clientHeight) {
					guideBody.scrollBy({ top: bottom - guideBody.clientHeight + 24, behavior: 'smooth' });
				}
			}
		};

		var openGuide = function (opener) {
			var picked = document.querySelector('[name="attribute_pa_size"]');
			if (picked && picked.value && guide.querySelector('[data-cs-sg-size="' + picked.value + '"]')) {
				setGuideSize(picked.value, false);
			}
			guideFocus = opener || document.activeElement;
			window.clearTimeout(guideTimer);
			guide.hidden = false;
			guideBody.scrollTop = 0;
			document.body.classList.add('cs-drawer-open');
			// Next frame, so the opening transition runs.
			window.requestAnimationFrame(function () {
				window.requestAnimationFrame(function () {
					guide.classList.add('is-open');
				});
			});
			guideClose.focus({ preventScroll: true });
		};

		var closeGuide = function () {
			if (guide.hidden) {
				return;
			}
			guide.classList.remove('is-open');
			document.body.classList.remove('cs-drawer-open');
			guideTimer = window.setTimeout(function () {
				guide.hidden = true;
			}, 400);
			if (guideFocus && guideFocus.focus) {
				guideFocus.focus({ preventScroll: true });
			}
		};

		document.addEventListener('click', function (event) {
			var opener = event.target.closest('[data-cs-sg-open]');
			if (opener) {
				event.preventDefault();
				openGuide(opener);
				return;
			}
			if (guide.hidden) {
				return;
			}
			if (event.target.closest('[data-cs-sg-close]')) {
				closeGuide();
				return;
			}
			var bat = event.target.closest('[data-cs-sg-size]');
			if (bat) {
				setGuideSize(bat.getAttribute('data-cs-sg-size'), true);
			}
		});

		guide.addEventListener('keydown', function (event) {
			if (event.key === 'Escape') {
				closeGuide();
				return;
			}
			if (event.key !== 'Tab') {
				return;
			}
			var items = Array.prototype.filter.call(
				guide.querySelectorAll('a[href], button:not([disabled])'),
				function (el) {
					return el.offsetParent !== null;
				}
			);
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
		});
	}
})();
