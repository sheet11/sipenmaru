function scroll_to_class(element_class, removed_height) {
	var $element = $(element_class).first();
	if (!$element.length) return;

	var scroll_to = Math.max(0, $element.offset().top - (removed_height || 20));
	$('html, body').stop(true).animate({ scrollTop: scroll_to }, 220);
}

$(document).ready(function() {
	var $form = $('.f1');
	var $steps = $form.find('.f1-step');
	var $fieldsets = $form.find('fieldset');
	var animationDuration = window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 0 : 180;
	var showPendingFields = false;
	var isSubmitting = false;

	if (!$form.length || !$fieldsets.length) return;

	function updateStepState(index) {
		$steps.each(function(stepIndex) {
			$(this)
				.toggleClass('active', stepIndex === index)
				.toggleClass('activated', stepIndex < index);
		});

		var progress = ($fieldsets.length > 1) ? (index / ($fieldsets.length - 1)) * 100 : 100;
		$form.find('.f1-progress-line').stop(true).css('width', progress + '%');
	}

	function showStep(index, callback) {
		index = Math.max(0, Math.min(index, $fieldsets.length - 1));
		var $target = $fieldsets.eq(index);

		$fieldsets.not($target).stop(true, true).hide();
		updateStepState(index);
		$target.stop(true, true).fadeIn(animationDuration, function() {
			if (typeof callback === 'function') callback();
		});
	}

	function isConditionallyHidden($field) {
		return $field.parents('.form-group, .group').filter(function() {
			return $(this).css('display') === 'none';
		}).length > 0;
	}

	function isRequiredField(element) {
		return element.required || $(element).hasClass('required');
	}

	function isEmptyField(element) {
		var $field = $(element);
		var type = ($field.attr('type') || '').toLowerCase();
		var required = isRequiredField(element);

		if (type === 'hidden' || type === 'button' || type === 'submit' || type === 'reset' || $field.is(':disabled') || isConditionallyHidden($field)) {
			return false;
		}

		if (type === 'file') {
			return required && (!element.files || element.files.length === 0);
		}

		if (type === 'checkbox' || type === 'radio') {
			return required && !$field.is(':checked');
		}

		if (element.tagName.toLowerCase() === 'select' && element.selectedIndex >= 0) {
			var selectedText = $.trim($(element.options[element.selectedIndex]).text());
			if (required && element.selectedIndex === 0 && selectedText.indexOf('--') === 0) return true;
		}

		var value = $field.val();
		return required && (value == null || $.trim(String(value)) === '');
	}

	function isFieldInvalid(element) {
		if (isEmptyField(element)) return true;
		if (element.disabled || isConditionallyHidden($(element))) return false;
		return typeof element.checkValidity === 'function' && !element.checkValidity();
	}

	function validateBirthDate() {
		var input = $form.find('input[name="tanggal_lahir"]')[0];
		if (!input) return true;

		var $error = $('#tanggal-lahir-error');
		var message = '';
		if (input.value) {
			var parts = input.value.split('-');
			var birthDate = new Date(Number(parts[0]), Number(parts[1]) - 1, Number(parts[2]));
			var today = new Date();
			var oldestAllowedDate = new Date(today.getFullYear() - 25, today.getMonth(), today.getDate());
			if (birthDate < oldestAllowedDate) {
				message = 'Usia maksimal pendaftar adalah 25 tahun.';
			}
		}

		input.setCustomValidity(message);
		$(input).toggleClass('input-error', !!message);
		$error.text(message).toggle(!!message);
		return !message;
	}

	function validateForm(markErrors) {
		var invalidFields = [];

		$form.find('input, select, textarea').each(function() {
			var $field = $(this);
			if (isFieldInvalid(this)) {
				if (markErrors) $field.addClass('input-error');
				invalidFields.push(this);
			} else if (markErrors) {
				$field.removeClass('input-error');
			}
		});

		return invalidFields;
	}

	function updateCompletionState() {
		var incompleteFields = validateForm(false);
		var incompleteSteps = {};

		$form.find('input, select, textarea').each(function() {
			$(this).toggleClass('input-pending', showPendingFields && isFieldInvalid(this));
		});

		$.each(incompleteFields, function(_, field) {
			var stepIndex = $fieldsets.index($(field).closest('fieldset'));
			if (stepIndex >= 0) incompleteSteps[stepIndex] = true;
		});

		$steps.each(function(index) {
			var isIncomplete = !!incompleteSteps[index];
			$(this)
				.toggleClass('has-errors', isIncomplete)
				.toggleClass('is-complete', !isIncomplete);
		});

		var $submitButton = $form.find('.btn-submit');
		var isIncomplete = incompleteFields.length > 0;
		$submitButton
			.prop('disabled', isSubmitting)
			.attr('aria-disabled', (isIncomplete || isSubmitting) ? 'true' : 'false')
			.toggleClass('is-blocked', isIncomplete && !isSubmitting);

		return incompleteFields;
	}

	// Mulai dari langkah pertama dan siapkan perpindahan bebas antar langkah.
	$fieldsets.hide();
	showStep(0);
	validateBirthDate();
	updateCompletionState();

	$steps.attr({ role: 'button', tabindex: '0' });
	$steps.on('click', function() {
		showStep($steps.index(this));
	});
	$steps.on('keydown', function(event) {
		if (event.key === 'Enter' || event.key === ' ') {
			event.preventDefault();
			showStep($steps.index(this));
		}
	});

	$form.on('click', '.btn-next', function() {
		showStep($fieldsets.index($(this).closest('fieldset')) + 1);
	});

	$form.on('click', '.btn-previous', function() {
		showStep($fieldsets.index($(this).closest('fieldset')) - 1);
	});

	$form.on('change', 'input[type="file"][name="pas_foto"]', function() {
		var input = this;
		var maxPhotoSize = 1024 * 1024;
		var $input = $(input);
		var $error = $('#pas-foto-error');
		var file = input.files && input.files.length ? input.files[0] : null;

		if (file && file.size > maxPhotoSize) {
			input.value = '';
			$input.addClass('input-error');
			$error.text('Ukuran foto ' + (file.size / (1024 * 1024)).toFixed(2) + ' MB. Maksimal 1 MB; silakan pilih foto yang lebih kecil.')
				.show();
		} else {
			$error.text('').hide();
			if (!isFieldInvalid(input)) $input.removeClass('input-error');
		}
		updateCompletionState();
	});

	$form.on('input change', 'input, select, textarea', function() {
		if (this.name === 'tanggal_lahir') validateBirthDate();
		if (!isFieldInvalid(this)) $(this).removeClass('input-error');
		updateCompletionState();
	});

	function revealPendingFields() {
		showPendingFields = true;
		updateCompletionState();
	}

	$form.on('mouseenter pointerdown focusin', '.btn-submit', function() {
		if ($(this).attr('aria-disabled') === 'true') revealPendingFields();
	});

	$form.on('click', '.btn-submit', function(event) {
		if ($(this).attr('aria-disabled') !== 'true') return;

		event.preventDefault();
		event.stopImmediatePropagation();
		revealPendingFields();
		var incompleteFields = validateForm(false);
		if (incompleteFields.length) {
			var firstInvalid = incompleteFields[0];
			var stepIndex = $fieldsets.index($(firstInvalid).closest('fieldset'));
			showStep(stepIndex, function() {
				scroll_to_class(firstInvalid, 100);
			});
		}
		return false;
	});

	$form.on('submit', function(event) {
		event.preventDefault();

		var invalidFields = validateForm(true);
		if (invalidFields.length) {
			showPendingFields = true;
			var firstInvalid = invalidFields[0];
			var stepIndex = $fieldsets.index($(firstInvalid).closest('fieldset'));
			updateCompletionState();

			showStep(stepIndex, function() {
				scroll_to_class(firstInvalid, 100);
				$(firstInvalid).trigger('focus');
			});
			return false;
		}

		var formData = new FormData($form[0]);
		var $submitButton = $form.find('.btn-submit');
		var originalButton = $submitButton.html();

		$.ajax({
			url: $form.attr('action'),
			type: 'POST',
			data: formData,
			contentType: false,
			processData: false,
			dataType: 'html',
			beforeSend: function() {
				isSubmitting = true;
				$submitButton.prop('disabled', true).attr('aria-disabled', 'true').html('<i class="fa fa-spinner fa-spin"></i> Memproses...');
			},
			success: function(response) {
				window.location.href = response.trim();
			},
			error: function(xhr, status, error) {
				isSubmitting = false;
				$submitButton.html(originalButton);
				updateCompletionState();

				var redirectUrl = xhr.getResponseHeader('Location');
				if (redirectUrl) {
					window.location.href = redirectUrl;
				} else {
					alert('Terjadi kendala saat mengirim pendaftaran. Silakan coba kembali.');
					scroll_to_class($form, 20);
				}
			}
		});

		return false;
	});
});
