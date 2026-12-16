(function () {
	const toggle = document.querySelector('.nav-toggle');
	const header = document.querySelector('.site-header');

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

	document.querySelectorAll('[data-carousel]').forEach((carousel) => {
		const track = carousel.querySelector('.carousel__track');
		carousel.querySelectorAll('[data-dir]').forEach((button) => {
			button.addEventListener('click', () => {
				track.scrollBy({ left: button.dataset.dir * track.clientWidth * 0.8, behavior: 'smooth' });
			});
		});
	});
})();
