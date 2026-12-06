(() => {
	const form = document.getElementById('contact-form');
	if (!form) return;

	const status = form.querySelector('.form-status');
	const button = form.querySelector('button[type="submit"]');

	const setErrors = (errors = {}) => {
		form.querySelectorAll('[data-error-for]').forEach((el) => {
			const key = el.dataset.errorFor;
			const message = errors[key] || '';
			el.textContent = message;
			form.elements[key]?.setAttribute('aria-invalid', message ? 'true' : 'false');
		});
	};

	const show = (message, ok) => {
		status.textContent = message;
		status.className = 'form-status ' + (ok ? 'is-success' : 'is-error');
	};

	const validate = () => {
		const value = (name) => form.elements[name].value.trim();
		const errors = {};
		if (value('name').length < 2) errors.name = 'نام خود را وارد کنید.';
		if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value('email'))) errors.email = 'ایمیل معتبر وارد کنید.';
		if (!value('subject')) errors.subject = 'موضوع را انتخاب کنید.';
		if (value('message').length < 10) errors.message = 'پیام باید حداقل ۱۰ کاراکتر باشد.';
		return errors;
	};

	form.addEventListener('submit', async (event) => {
		event.preventDefault();

		const errors = validate();
		setErrors(errors);
		if (Object.keys(errors).length) {
			show('لطفاً خطاهای فرم را اصلاح کنید.', false);
			form.querySelector('[aria-invalid="true"]')?.focus();
			return;
		}

		button.disabled = true;
		show('در حال ارسال…', true);
		try {
			const response = await fetch(form.action, {
				method: 'POST',
				body: new FormData(form),
				headers: { Accept: 'application/json' },
			});
			const data = await response.json();
			setErrors(data.errors);
			show(data.message, data.ok);
			if (data.ok) form.reset();
		} catch (error) {
			show('ارسال انجام نشد. لطفاً دوباره تلاش کنید.', false);
		} finally {
			button.disabled = false;
		}
	});
})();