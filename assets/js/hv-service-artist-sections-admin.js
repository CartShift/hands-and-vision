(function ($) {
	'use strict';

	function renumberSections($wrap) {
		$wrap.find('[data-hv-artist-section]').each(function (sectionIndex) {
			$(this).find('[name]').each(function () {
				this.name = this.name.replace(/hv_service_artist_sections\[[^\]]+\]/, 'hv_service_artist_sections[' + sectionIndex + ']');
			});
		});
	}

	function emptyPreview($slot) {
		var slotIndex = $slot.index() + 1;
		$slot.removeClass('is-filled');
		$slot.find('[data-hv-image-id]').val('');
		$slot.find('[data-hv-image-preview]').html('<span>תמונה ' + String(slotIndex).padStart(2, '0') + '</span>');
		$slot.find('[data-hv-remove-image]').prop('disabled', true);
	}

	function setImage($slot, attachment) {
		var preview = attachment.sizes && attachment.sizes.medium ? attachment.sizes.medium.url : attachment.url;
		$slot.addClass('is-filled');
		$slot.find('[data-hv-image-id]').val(attachment.id);
		$slot.find('[data-hv-image-preview]').empty().append($('<img>', { src: preview, alt: '', loading: 'lazy' }));
		$slot.find('[data-hv-remove-image]').prop('disabled', false);
	}

	function syncGalleryImages($section) {
		var ids = $section.find('[data-hv-image-id]').map(function () {
			return this.value;
		}).get();
		$section.find('[data-hv-gallery-image-ids]').val(ids.join(','));
	}

	$(document).on('click', '[data-hv-add-artist-section]', function () {
		var $wrap = $('[data-hv-service-artist-sections]');
		var template = $('#hv-service-artist-section-template').html();

		if (!template) {
			return;
		}

		$wrap.append(template.replace(/__index__/g, $wrap.find('[data-hv-artist-section]').length));
		renumberSections($wrap);
	});

	$(document).on('click', '[data-hv-remove-artist-section]', function () {
		var $wrap = $('[data-hv-service-artist-sections]');

		$(this).closest('[data-hv-artist-section]').remove();
		renumberSections($wrap);
	});

	$(document).on('click', '[data-hv-move-artist-section]', function () {
		var direction = $(this).data('hv-move-artist-section');
		var $section = $(this).closest('[data-hv-artist-section]');
		var $wrap = $('[data-hv-service-artist-sections]');

		if (direction === 'up') {
			$section.prev('[data-hv-artist-section]').before($section);
		}

		if (direction === 'down') {
			$section.next('[data-hv-artist-section]').after($section);
		}

		renumberSections($wrap);
	});

	$(document).on('click', '[data-hv-select-image]', function () {
		var $slot = $(this).closest('[data-hv-image-slot]');
		var frame = wp.media({
			title: 'בחירת תמונה לעבודה',
			button: {
				text: 'השתמשי בתמונה'
			},
			library: { type: 'image' },
			multiple: false
		});

		frame.on('select', function () {
			setImage($slot, frame.state().get('selection').first().toJSON());
			syncGalleryImages($slot.closest('[data-hv-artist-section]'));
		});

		frame.open();
	});

	$(document).on('click', '[data-hv-add-gallery-images]', function () {
		var $section = $(this).closest('[data-hv-artist-section]');
		var $grid = $section.find('[data-hv-artworks]');
		var frame = wp.media({
			title: 'בחירת תמונות לגלריה',
			button: { text: 'הוסיפי לגלריה' },
			library: { type: 'image' },
			multiple: 'add'
		});

		frame.on('select', function () {
			var ids = new Set($section.find('[data-hv-gallery-image-ids]').val().split(','));
			frame.state().get('selection').each(function (model) {
				var attachment = model.toJSON();
				var id = String(attachment.id);
				if (ids.has(id)) {
					return;
				}

				var $slot = $('<div class="hv-service-admin-image-slot" data-hv-image-slot>' +
					'<input type="hidden" data-hv-image-id>' +
					'<div class="hv-service-admin-image-slot__preview" data-hv-image-preview></div>' +
					'<div class="hv-service-admin-image-slot__actions">' +
					'<button type="button" class="button" data-hv-select-image>בחרי תמונה</button>' +
					'<button type="button" class="button-link-delete" data-hv-remove-image>הסירי</button>' +
					'</div></div>');
				setImage($slot, attachment);
				$grid.append($slot);
				ids.add(id);
			});
			syncGalleryImages($section);
		});

		frame.open();
	});

	$(document).on('click', '[data-hv-remove-image]', function () {
		var $slot = $(this).closest('[data-hv-image-slot]');
		var $section = $slot.closest('[data-hv-artist-section]');
		if ($section.find('[data-hv-gallery-image-ids]').length) {
			var $nextSlot = $slot.next().add($slot.prev()).last();
			$slot.remove();
			syncGalleryImages($section);
			($nextSlot.length ? $nextSlot.find('[data-hv-remove-image]') : $section.find('[data-hv-add-gallery-images]')).trigger('focus');
			return;
		}
		emptyPreview($slot);
	});
})(jQuery);
