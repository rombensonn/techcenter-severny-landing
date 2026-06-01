(function () {
    'use strict';

    var forms = Array.from(document.querySelectorAll('[data-lead-form]'));
    var mainForm = document.querySelector('#lead-form [data-lead-form]');
    var mainServiceInput = mainForm ? mainForm.querySelector('input[name="service"]') : document.querySelector('#service');
    var formTitle = document.querySelector('#form-title');
    var isStaticPreview = document.documentElement.hasAttribute('data-static-preview')
        || window.location.hostname.endsWith('github.io');

    function onlyDigits(value) {
        return String(value || '').replace(/\D/g, '');
    }

    function formatRuPhone(value) {
        var digits = onlyDigits(value);

        if (digits.charAt(0) === '8') {
            digits = '7' + digits.slice(1);
        }
        if (digits.charAt(0) !== '7' && digits.length > 0) {
            digits = '7' + digits;
        }

        digits = digits.slice(0, 11);

        var result = '+7';
        var rest = digits.charAt(0) === '7' ? digits.slice(1) : digits;

        if (rest.length > 0) {
            result += ' (' + rest.slice(0, 3);
        }
        if (rest.length >= 3) {
            result += ')';
        }
        if (rest.length > 3) {
            result += ' ' + rest.slice(3, 6);
        }
        if (rest.length > 6) {
            result += '-' + rest.slice(6, 8);
        }
        if (rest.length > 8) {
            result += '-' + rest.slice(8, 10);
        }

        return rest.length === 0 ? value : result;
    }

    function setHiddenMeta() {
        var params = new URLSearchParams(window.location.search);

        document.querySelectorAll('[data-page-url]').forEach(function (field) {
            field.value = window.location.href;
        });
        document.querySelectorAll('[data-referrer]').forEach(function (field) {
            field.value = document.referrer || '';
        });
        document.querySelectorAll('[data-utm]').forEach(function (field) {
            var key = field.getAttribute('data-utm');
            field.value = params.get(key) || '';
        });
    }

    function setStatus(form, message, type) {
        var statusBox = form.querySelector('[data-form-status]');
        if (!statusBox) {
            return;
        }

        statusBox.textContent = message || '';
        statusBox.classList.remove('is-success', 'is-error');
        if (type) {
            statusBox.classList.add(type === 'success' ? 'is-success' : 'is-error');
        }
    }

    function validateSoft(form) {
        var phoneInput = form.querySelector('input[name="phone"]');
        var serviceInput = form.querySelector('input[name="service"], textarea[name="service"]');
        var consent = form.querySelector('input[name="consent"]');
        var errors = [];

        if (!phoneInput || onlyDigits(phoneInput.value).length < 10) {
            errors.push('укажите телефон');
        }
        if (!serviceInput || serviceInput.value.trim() === '') {
            errors.push('опишите услугу или симптом');
        }
        if (consent && !consent.checked) {
            errors.push('подтвердите согласие на обработку данных');
        }

        if (errors.length > 0) {
            setStatus(form, 'Проверьте форму: ' + errors.join(', ') + '.', 'error');
            return false;
        }

        return true;
    }

    function setSubmitting(form, isSubmitting) {
        var submitButton = form.querySelector('.submit-button');
        if (!submitButton) {
            return;
        }

        submitButton.disabled = isSubmitting;
        submitButton.setAttribute('aria-busy', isSubmitting ? 'true' : 'false');

        var label = submitButton.querySelector('span');
        if (label) {
            label.textContent = isSubmitting ? 'Отправляем...' : (submitButton.getAttribute('data-submit-text') || 'Отправить');
        }
    }

    function resetSubmitLabels() {
        document.querySelectorAll('.submit-button').forEach(function (button) {
            var label = button.querySelector('span');
            if (label) {
                label.textContent = button.getAttribute('data-submit-text') || 'Отправить';
            }
        });
    }

    function allowMotion() {
        return window.matchMedia('(min-width: 761px) and (hover: hover) and (pointer: fine)').matches
            && !window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    }

    function prefillService(button) {
        var service = button.getAttribute('data-service') || '';
        var title = button.getAttribute('data-form-title') || 'Записаться в техцентр';

        document.querySelectorAll('[data-lead-form] input[name="service"]').forEach(function (field) {
            field.value = service;
        });

        if (formTitle) {
            formTitle.textContent = title;
        }

        if (mainForm) {
            var mainSubmit = mainForm.querySelector('.submit-button');
            if (mainSubmit) {
                mainSubmit.setAttribute('data-submit-text', service ? 'Отправить заявку по выбранной услуге' : 'Записаться в техцентр');
                resetSubmitLabels();
            }
        }

        var target = document.querySelector('#lead-form');
        if (target) {
            target.scrollIntoView({ behavior: allowMotion() ? 'smooth' : 'auto', block: 'start' });
        }
        if (mainServiceInput) {
            setTimeout(function () {
                mainServiceInput.focus({ preventScroll: true });
            }, allowMotion() ? 450 : 0);
        }
    }

    setHiddenMeta();

    document.querySelectorAll('[data-service]').forEach(function (button) {
        button.addEventListener('click', function () {
            prefillService(button);
        });
    });

    document.querySelectorAll('input[type="tel"], input[name="phone"]').forEach(function (phoneInput) {
        phoneInput.addEventListener('input', function () {
            phoneInput.value = formatRuPhone(phoneInput.value);
            try {
                phoneInput.setSelectionRange(phoneInput.value.length, phoneInput.value.length);
            } catch (error) {
                // Some older browsers do not allow selection control on every input type.
            }
        });
    });

    forms.forEach(function (form) {
        form.addEventListener('submit', function (event) {
            if (!window.fetch) {
                return;
            }

            event.preventDefault();
            setStatus(form, '', null);

            if (!validateSoft(form)) {
                return;
            }

            if (isStaticPreview) {
                setStatus(form, 'Это демо на GitHub Pages: PHP-обработчик заявок здесь не запускается. Для записи позвоните: +7 (985) 522-30-20.', 'error');
                return;
            }

            setSubmitting(form, true);

            fetch(form.action, {
                method: 'POST',
                body: new FormData(form),
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'fetch'
                }
            })
                .then(function (response) {
                    return response.json().then(function (payload) {
                        return {
                            ok: response.ok,
                            payload: payload
                        };
                    });
                })
                .then(function (result) {
                    if (result.ok && result.payload.ok) {
                        setStatus(form, result.payload.message || 'Заявка принята. Мы свяжемся с вами в рабочее время.', 'success');
                        form.reset();
                        setHiddenMeta();
                        if (form === mainForm && formTitle) {
                            formTitle.textContent = 'Записаться в техцентр';
                        }
                        return;
                    }

                    var message = result.payload && result.payload.message
                        ? result.payload.message
                        : 'Не удалось отправить заявку. Можно позвонить: +7 (985) 522-30-20.';
                    setStatus(form, message + ' Если срочно, позвоните: +7 (985) 522-30-20.', 'error');
                })
                .catch(function () {
                    setStatus(form, 'Не удалось отправить заявку. Можно позвонить: +7 (985) 522-30-20.', 'error');
                })
                .finally(function () {
                    setSubmitting(form, false);
                });
        });
    });
}());
