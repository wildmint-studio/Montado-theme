/**
 * Natrul Theme Admin Scripts
 * WordPress Media Library integration for settings page.
 */
(function($) {
	'use strict';

	$(document).ready(function() {
		initMediaUploaders();
		initTabPersistence();
	});

	/**
	 * Initialize WordPress Media Library uploaders for all media fields.
	 */
	function initMediaUploaders() {
		$('.natrul-media-field').each(function() {
			var $field = $(this);
			var $input = $field.find('.natrul-media-url');
			var $preview = $field.find('.natrul-media-preview');
			var $selectBtn = $field.find('.natrul-media-select');
			var $removeBtn = $field.find('.natrul-media-remove');
			var type = $field.data('type') || 'image';
			var frame;

			// Select media button click
			$selectBtn.on('click', function(e) {
				e.preventDefault();

				// If frame already exists, reopen it
				if (frame) {
					frame.open();
					return;
				}

				// Create media frame
				frame = wp.media({
					title: type === 'video' ? natrulAdmin.selectVideo : natrulAdmin.selectImage,
					button: {
						text: natrulAdmin.useThis
					},
					library: {
						type: type === 'video' ? 'video' : 'image'
					},
					multiple: false
				});

				// Handle selection
				frame.on('select', function() {
					var attachment = frame.state().get('selection').first().toJSON();
					var url = attachment.url;

					// Update input
					$input.val(url);

					// Update preview
					updatePreview($preview, url, type);

					// Show remove button
					$removeBtn.show();
				});

				frame.open();
			});

			// Remove media button click
			$removeBtn.on('click', function(e) {
				e.preventDefault();

				$input.val('');
				$preview.hide().html('');
				$(this).hide();
			});

			// Manual URL input change
			$input.on('change', function() {
				var url = $(this).val();

				if (url) {
					updatePreview($preview, url, type);
					$removeBtn.show();
				} else {
					$preview.hide().html('');
					$removeBtn.hide();
				}
			});
		});
	}

	/**
	 * Update the media preview element.
	 */
	function updatePreview($preview, url, type) {
		if (!url) {
			$preview.hide().html('');
			return;
		}

		var html;
		if (type === 'video') {
			html = '<video src="' + escapeHtml(url) + '" muted loop style="max-width:300px;max-height:150px;"></video>';
		} else {
			html = '<img src="' + escapeHtml(url) + '" alt="" style="max-width:300px;max-height:150px;">';
		}

		$preview.html(html).show();
	}

	/**
	 * Escape HTML special characters.
	 */
	function escapeHtml(text) {
		var div = document.createElement('div');
		div.textContent = text;
		return div.innerHTML;
	}

	/**
	 * Persist active tab in URL for better UX.
	 */
	function initTabPersistence() {
		// Highlight current tab based on URL
		var urlParams = new URLSearchParams(window.location.search);
		var currentTab = urlParams.get('tab') || 'general';

		$('.natrul-tabs .nav-tab').each(function() {
			var $tab = $(this);
			var href = $tab.attr('href');

			if (href) {
				var tabParam = new URLSearchParams(href.split('?')[1] || '').get('tab') || 'general';
				if (tabParam === currentTab) {
					$tab.addClass('nav-tab-active');
				} else {
					$tab.removeClass('nav-tab-active');
				}
			}
		});
	}

})(jQuery);
