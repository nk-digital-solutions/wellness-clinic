(function () {
	const toggle = document.querySelector('.nav-toggle');
	const header = document.querySelector('.site-header');

	// Slimmer header once the page is scrolled.
	if (header) {
		const onScroll = () => header.classList.toggle('is-scrolled', window.scrollY > 60);
		window.addEventListener('scroll', onScroll, { passive: true });
		onScroll();
	}

	if (toggle) {
		toggle.addEventListener('click', () => {
			const open = header.classList.toggle('is-open');
			toggle.setAttribute('aria-expanded', open);
		});
		document.addEventListener('keydown', (e) => {
			if (e.key === 'Escape' && header.classList.contains('is-open')) {
				toggle.click();
				toggle.focus();
			}
		});
	}

	// Dropdown buttons for touch and keyboard users.
	document.querySelectorAll('.site-nav .menu-item-has-children').forEach((item) => {
		const link = item.querySelector('a');
		const button = document.createElement('button');
		button.type = 'button';
		button.className = 'sub-toggle';
		button.setAttribute('aria-expanded', 'false');
		button.setAttribute('aria-label', 'Show ' + link.textContent.trim() + ' menu');
		link.after(button);
		button.addEventListener('click', () => {
			button.setAttribute('aria-expanded', item.classList.toggle('is-open'));
		});
	});

	// Fade content in as it is scrolled to.
	if ('IntersectionObserver' in window && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
		const observer = new IntersectionObserver((entries) => {
			entries.forEach((entry) => {
				if (entry.isIntersecting) {
					entry.target.classList.add('is-visible');
					observer.unobserve(entry.target);
				}
			});
		}, { rootMargin: '0px 0px -40px' });
		document.querySelectorAll('.path, .section-head, .carousel, .card-grid > li, .split > div').forEach((el) => {
			if (el.getBoundingClientRect().top > window.innerHeight) {
				el.classList.add('reveal');
				observer.observe(el);
			}
		});
	}

	document.querySelectorAll('[data-carousel]').forEach((carousel) => {
		const track = carousel.querySelector('.carousel__track');
		carousel.querySelectorAll('[data-dir]').forEach((button) => {
			button.addEventListener('click', () => {
				track.scrollBy({ left: button.dataset.dir * track.clientWidth * 0.8, behavior: 'smooth' });
			});
		});
	});
})();
