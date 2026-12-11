(function ($) {
	'use strict';
	var draggedImage = null;

	function renumberSections($wrap) {
		$wrap.find('[data-hv-artist-section]').each(function (sectionIndex) {
			$(this).find('[name]').each(function () {
				this.name = this.name.replace(/hv_service_artist_sections\[[^\]]+\]/, 'hv_service_artist_sections[' + sectionIndex + ']');
			});
		});
	}

	function setArtwork($slot, attachment) {
		var preview;
		if (attachment.type === 'video') {
			preview = $('<span>').text('סרטון · ' + (attachment.title || attachment.filename || ''));
		} else {
			var image = document.createElement('img');
			image.alt = '';
			image.loading = 'lazy';
			image.draggable = false;
			image.src = attachment.sizes && attachment.sizes.medium ? attachment.sizes.medium.url : attachment.url;
			preview = image;
		}
		$slot.addClass('is-filled');
		$slot.find('[data-hv-image-id]').val(attachment.id);
		$slot.find('[data-hv-image-preview]').empty().append(preview);
		$slot.find('[data-hv-remove-image]').prop('disabled', false);
	}

	function syncGalleryImages($section) {
		var ids = [];
		var categories = {};
		var counts = {};
		var $slots = $section.find('[data-hv-image-slot]');
		var total = $slots.length;

		$slots.each(function (index) {
			var $slot = $(this);
			var id = $slot.find('[data-hv-image-id]').val();
			var category = $slot.find('[data-hv-image-category]').val();
			ids.push(id);
			if (category) {
				categories[id] = category;
				counts[category] = (counts[category] || 0) + 1;
			}
			$slot.find('[data-hv-image-position]').text(index + 1);
			$slot.find('[data-hv-move-image="earlier"]').attr('aria-disabled', String(index === 0));
			$slot.find('[data-hv-move-image="later"]').attr('aria-disabled', String(index === total - 1));
		});
		var $galleryIds = $section.find('[data-hv-gallery-image-ids]');
		var order = ids.join(',');
		if ($galleryIds.val() !== order) {
			$galleryIds.val(order).trigger('change');
		}
		var $categories = $section.find('[data-hv-gallery-categories]');
		var encoded = JSON.stringify(categories);
		if ($categories.length && $categories.val() !== encoded) {
			$categories.val(encoded).trigger('change');
		}
		$section.find('button[data-hv-upload-category]').each(function () {
			$(this).find('[data-hv-category-count]').text('עבודות: ' + (counts[this.dataset.hvUploadCategory] || 0));
		});
	}

	function moveImage($slot, $target, earlier) {
		if (earlier) {
			$slot.insertBefore($target);
		} else {
			$slot.insertAfter($target);
		}
		var $section = $slot.closest('[data-hv-artist-section]');
		syncGalleryImages($section);
		$section.find('[data-hv-gallery-status]').text('מיקום חדש: ' + $slot.find('[data-hv-image-position]').text());
	}

	$(function () {
		var expanded = document.querySelector('.edit-post-meta-boxes-main [data-hv-expand-gallery][aria-expanded="true"]');
		if (expanded) {
			expanded.closest('.edit-post-meta-boxes-main').querySelector('.edit-post-meta-boxes-main__presenter > button[aria-expanded="false"]')?.click();
		}
		$('[data-hv-artist-section]').each(function () {
			syncGalleryImages($(this));
		});
	});

	$(document).on('click', '[data-hv-expand-gallery]', function () {
		var button = this;
		var expanded = button.getAttribute('aria-expanded') !== 'true';
		$(button).attr('aria-expanded', String(expanded)).text(expanded ? 'חזרי לעורך השירות' : 'הרחיבי את אזור התמונות');
		button.scrollIntoView({ block: 'nearest' });
	});

	$(document).on('click', '[data-hv-add-artist-section]', function () {
		var $wrap = $('[data-hv-service-artist-sections]');
		var template = $('#hv-service-artist-section-template').html();

		if (!template) {
			return;
		}

		$wrap.append(template.replace(/__index__/g, $wrap.find('[data-hv-artist-section]').length));
		renumberSections($wrap);
		$wrap.find('[data-hv-artist-section]').last().find('select').first().trigger('focus');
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

	$(document).on('change', '[data-hv-gallery-preview]', function () {
		$(this).closest('[data-hv-artist-section]').find('[data-hv-artworks]').attr('data-hv-preview', this.value);
	});

	$(document).on('change', '[data-hv-image-category]', function () {
		syncGalleryImages($(this).closest('[data-hv-artist-section]'));
	});

	$(document).on('click', '[data-hv-move-image]', function () {
		var $slot = $(this).closest('[data-hv-image-slot]');
		var earlier = this.dataset.hvMoveImage === 'earlier';
		var $target = earlier ? $slot.prevAll('.is-filled').first() : $slot.nextAll('.is-filled').first();
		if ($target.length) {
			moveImage($slot, $target, earlier);
			this.focus();
		}
	});

	$(document).on('pointerdown', '[data-hv-drag-image]', function (event) {
		var pointer = event.originalEvent;
		if (draggedImage || !pointer.isPrimary || pointer.button !== 0) {
			return;
		}
		draggedImage = {
			slot: this.closest('[data-hv-image-slot]'),
			pointerId: pointer.pointerId,
			x: pointer.clientX,
			y: pointer.clientY
		};
		this.setPointerCapture(pointer.pointerId);
	});

	$(document).on('pointermove pointerup pointercancel lostpointercapture', '[data-hv-drag-image]', function (event) {
		var pointer = event.originalEvent;
		if (!draggedImage || draggedImage.pointerId !== pointer.pointerId) {
			return;
		}
		var $slot = $(draggedImage.slot);
		var moved = Math.hypot(pointer.clientX - draggedImage.x, pointer.clientY - draggedImage.y) >= 6;
		var hit = moved ? document.elementFromPoint(pointer.clientX, pointer.clientY) : null;
		var $target = hit ? $(hit).closest('[data-hv-image-slot].is-filled') : $();

		if (!$target.length || $target[0] === $slot[0] || $target[0].parentNode !== $slot[0].parentNode) {
			$target = $();
		}

		$slot.siblings('.is-drop-target').not($target).removeClass('is-drop-target');
		if (event.type === 'pointermove') {
			$slot.toggleClass('is-dragging', moved);
			$target.addClass('is-drop-target');
			return;
		}
		$slot.removeClass('is-dragging');
		$target.removeClass('is-drop-target');
		draggedImage = null;
		if (event.type === 'pointerup' && $target.length) {
			moveImage($slot, $target, $slot.index() > $target.index());
		}
	});

	$(document).on('click', '[data-hv-select-artist-cover]', function () {
		var $cover = $(this).closest('[data-hv-artist-cover]');
		var frame = wp.media({
			title: $cover.attr('data-hv-picker-title'),
			button: { text: $(this).text().trim() },
			library: { type: 'image' },
			multiple: false
		});

		frame.on('select', function () {
			var attachment = frame.state().get('selection').first().toJSON();
			$cover.find('[data-hv-artist-cover-id]').val(attachment.id).trigger('change');
			$cover.find('[data-hv-artist-cover-preview]').attr('src', attachment.sizes?.medium?.url || attachment.url).prop('hidden', false);
			$cover.find('[data-hv-remove-artist-cover]').prop('disabled', false);
		});
		frame.open();
	});

	$(document).on('click', '[data-hv-remove-artist-cover]', function () {
		var $cover = $(this).closest('[data-hv-artist-cover]');
		$cover.find('[data-hv-artist-cover-id]').val('').trigger('change');
		$cover.find('[data-hv-artist-cover-preview]').removeAttr('src').prop('hidden', true);
		$(this).prop('disabled', true);
		$cover.find('[data-hv-select-artist-cover]').trigger('focus');
	});

	$(document).on('click', '[data-hv-select-image]', function () {
		var $slot = $(this).closest('[data-hv-image-slot]');
		var frame = wp.media({
			title: 'בחירת תמונה או סרטון',
			button: {
				text: 'בחרי'
			},
			library: { type: ['image', 'video'] },
			multiple: false
		});

		frame.on('select', function () {
			setArtwork($slot, frame.state().get('selection').first().toJSON());
			syncGalleryImages($slot.closest('[data-hv-artist-section]'));
		});

		frame.open();
	});

	$(document).on('click', '[data-hv-add-gallery-images]', function () {
		var $section = $(this).closest('[data-hv-artist-section]');
		var $grid = $section.find('[data-hv-artworks]');
		var category = this.dataset.hvUploadCategory || '';
		var frame = wp.media({
			title: category ? 'הוספה לקטגוריה ' + this.dataset.hvCategoryLabel : 'בחירת תמונות וסרטונים לגלריה',
			button: { text: 'הוסיפי לגלריה' },
			library: { type: ['image', 'video'] },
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

				var $slot = $(document.getElementById('hv-service-image-template').content.firstElementChild.cloneNode(true));
				setArtwork($slot, attachment);
				$slot.find('[data-hv-image-category]').val(category);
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
		var $nextSlot = $slot.next().add($slot.prev()).last();
		$slot.remove();
		syncGalleryImages($section);
		($nextSlot.length ? $nextSlot.find('[data-hv-remove-image]') : $section.find('[data-hv-add-gallery-images]')).trigger('focus');
	});
})(jQuery);
