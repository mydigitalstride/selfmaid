/* SelfMaid Customizer gallery control: pick, reorder and remove carousel photos. */
(function ($) {
	'use strict';

	function sync($wrap) {
		var ids = $wrap.find('.selfmaid-gallery__list li').map(function () {
			return $(this).data('id');
		}).get();
		$wrap.find('.selfmaid-gallery__input').val(ids.join(',')).trigger('change');
		$wrap.find('.selfmaid-gallery__empty').prop('hidden', ids.length > 0);
	}

	function addThumb($wrap, id, url) {
		var $li = $('<li/>').attr('data-id', id).data('id', id);
		$li.append($('<img/>').attr({ src: url, alt: '' }));
		$li.append('<button type="button" class="selfmaid-gallery__remove" aria-label="Remove">&times;</button>');
		$wrap.find('.selfmaid-gallery__list').append($li);
	}

	function init($wrap) {
		if ($wrap.data('smReady')) { return; }
		$wrap.data('smReady', true);

		$wrap.find('.selfmaid-gallery__list').sortable({
			tolerance: 'pointer',
			update: function () { sync($wrap); }
		});

		$wrap.on('click', '.selfmaid-gallery__remove', function (e) {
			e.preventDefault();
			$(this).closest('li').remove();
			sync($wrap);
		});

		$wrap.on('click', '.selfmaid-gallery__clear', function (e) {
			e.preventDefault();
			$wrap.find('.selfmaid-gallery__list').empty();
			sync($wrap);
		});

		$wrap.on('click', '.selfmaid-gallery__add', function (e) {
			e.preventDefault();
			var frame = wp.media({
				title: 'Choose carousel photos',
				button: { text: 'Use these photos' },
				library: { type: 'image' },
				multiple: 'add'
			});

			frame.on('open', function () {
				var selection = frame.state().get('selection');
				$wrap.find('.selfmaid-gallery__list li').each(function () {
					var att = wp.media.attachment($(this).data('id'));
					att.fetch();
					selection.add(att);
				});
			});

			frame.on('select', function () {
				var $list = $wrap.find('.selfmaid-gallery__list');
				var existing = {};
				$list.find('li').each(function () { existing[$(this).data('id')] = $(this); });
				var chosen = frame.state().get('selection').toJSON();
				var keep = {};
				chosen.forEach(function (att) {
					keep[att.id] = true;
					if (!existing[att.id]) {
						var url = (att.sizes && att.sizes.thumbnail) ? att.sizes.thumbnail.url : att.url;
						addThumb($wrap, att.id, url);
					}
				});
				// Drop photos that were deselected in the media window.
				$list.find('li').each(function () {
					if (!keep[$(this).data('id')]) { $(this).remove(); }
				});
				sync($wrap);
			});

			frame.open();
		});
	}

	$(function () {
		$('.selfmaid-gallery').each(function () { init($(this)); });
	});
	if (window.wp && wp.customize) {
		wp.customize.bind('ready', function () {
			$('.selfmaid-gallery').each(function () { init($(this)); });
		});
	}
})(jQuery);
