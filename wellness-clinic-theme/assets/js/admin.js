jQuery(function ($) {
	const box = $('#wac-fields');

	box.on('click', '.wac-pick', function () {
		const wrap = $(this).closest('.wac-image');
		const frame = wp.media({ title: 'Choose image', multiple: false, library: { type: 'image' } });
		frame.on('select', () => {
			const image = frame.state().get('selection').first().toJSON();
			const thumb = (image.sizes && image.sizes.thumbnail) || image;
			wrap.find('input').val(image.id);
			wrap.find('img').attr('src', thumb.url).prop('hidden', false);
		});
		frame.open();
	});

	box.on('click', '.wac-clear', function () {
		const wrap = $(this).closest('.wac-image');
		wrap.find('input').val('');
		wrap.find('img').prop('hidden', true);
	});

	box.on('click', '.wac-add', function () {
		const rows = $(this).closest('.wac-rows');
		const next = rows.data('next');
		rows.data('next', next + 1);
		$(this).before(rows.children('template').html().replace(/__i__/g, next));
	});

	box.on('click', '.wac-remove', function () {
		$(this).closest('.wac-row').remove();
	});

	box.on('click', '.wac-up', function () {
		const row = $(this).closest('.wac-row');
		row.prev('.wac-row').before(row);
	});
});
