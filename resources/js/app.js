// /resources/js/app.js
import './bootstrap';
import Swal from 'sweetalert2';


/*
import intlTelInput from 'intl-tel-input';
import 'intl-tel-input/styles';

document.documentElement.style.setProperty(
    '--iti-path-flags-1x',
    'url("/vendor/intl-tel-input/img/flags.webp")'
);

document.documentElement.style.setProperty(
    '--iti-path-flags-2x',
    'url("/vendor/intl-tel-input/img/flags@2x.webp")'
);
*/
let intlTelInputLoader = null;

function loadIntlTelInput() {
    if (!intlTelInputLoader) {
        intlTelInputLoader = Promise.all([
            import('intl-tel-input'),
            import('intl-tel-input/styles'),
        ]).then(([module]) => module.default);
    }

    return intlTelInputLoader;
}

import PhotoSwipe from 'photoswipe';
import PhotoSwipeUI_Default from 'photoswipe/dist/photoswipe-ui-default';

window.Swal = Swal;


document.addEventListener('DOMContentLoaded', () => {
    initBookingForm();
    initScrollToTop();
    initSimpleReviewsSlider();
    initPhotoSwipeGallery();
    initCounters();
    initCopyrightYear();
    initFloatingLabels();
});

function initBookingForm() {
    const form = document.querySelector('.form-order');
    const phoneInput = document.getElementById('phone_inp');
    const phoneHidden = document.getElementById('pnoneHidden');
    const submitBtn = document.getElementById('info_order_btn');
    const messageBox = document.getElementById('form_order_message');

    if (!form || !phoneInput || !phoneHidden || !submitBtn) {
        return;
    }

    const showPopup = (icon, title, text) => {
        if (!window.Swal) return;

        window.Swal.fire({
            icon,
            title,
            text,
            confirmButtonText: 'OK',
            confirmButtonColor: '#d6b812',
        });
    };



    // phone start *****************************************
    let iti = null;
    let phoneUtilsReady = false;
    let phonePluginReady = false;

    const initPhonePlugin = async () => {
        if (phonePluginReady) {
            return;
        }

        phonePluginReady = true;

        document.documentElement.style.setProperty(
            '--iti-path-flags-1x',
            'url("/vendor/intl-tel-input/img/flags.min.webp")'
        );

        document.documentElement.style.setProperty(
            '--iti-path-flags-2x',
            'url("/vendor/intl-tel-input/img/flags.min.webp")'
        );

        const intlTelInput = await loadIntlTelInput();

        iti = intlTelInput(phoneInput, {
            initialCountry: 'ua',
            onlyCountries: ['ua', 'pl', 'tr', 'ru', 'by', 'lv', 'lt', 'de', 'kz'],
            separateDialCode: true,
            nationalMode: false,
            loadUtils: () => import('intl-tel-input/utils'),
        });

        phoneInput.addEventListener('countrychange', updateButtonState);

        iti.promise.then(() => {
            phoneUtilsReady = true;
            updateButtonState();
        }).catch(() => {
            phoneUtilsReady = false;
            updateButtonState();
        });

        updateButtonState();
    };

    // Важно: запускаем сразу, чтобы флаг был виден при загрузке страницы
    setTimeout(() => {
        initPhonePlugin();
    }, 100);
    // phone end ******************************************



    const clearErrors = () => {
        form.querySelectorAll('.has-error').forEach((group) => {
            group.classList.remove('has-error');
        });

        form.querySelectorAll('.form-validation').forEach((error) => {
            error.textContent = '';
        });

        if (messageBox) {
            messageBox.hidden = true;
            messageBox.textContent = '';
            messageBox.className = 'form-order-message';
        }
    };

    const setFieldError = (fieldName, message) => {
        const field = form.querySelector(`[name="${fieldName}"]`);
        if (!field) return;

        const group = field.closest('.form-group');
        if (!group) return;

        group.classList.add('has-error');

        let error = group.querySelector('.form-validation');

        if (!error) {
            error = document.createElement('span');
            error.className = 'form-validation';
            group.appendChild(error);
        }

        error.textContent = message;
    };

    const setFormMessage = (type, message) => {
        if (!messageBox) return;

        messageBox.hidden = false;
        messageBox.className = `form-order-message form-order-message--${type}`;
        messageBox.textContent = message;
    };

    const validateClient = async () => {
        clearErrors();

        let isValid = true;

        const requiredFields = {
            date: 'Оберіть день броні',
            start_time: 'Оберіть час початку броні',
            end_time: 'Оберіть час кінця броні',
            table: 'Оберіть стіл',
        };

        Object.entries(requiredFields).forEach(([name, message]) => {
            const field = form.querySelector(`[name="${name}"]`);

            if (!field || !field.value.trim()) {
                setFieldError(name, message);
                isValid = false;
            }
        });

        // phoneHidden.value = iti.getNumber();

        const rawPhone = phoneInput.value.trim();

        if (phoneUtilsReady) {

            phoneHidden.value = iti.getNumber();

        } else {

            phoneHidden.value = rawPhone;

        }

        if (!rawPhone || (phoneUtilsReady && !iti.isValidNumber())) {
            //if (!phoneInput.value.trim() || !iti.isValidNumber()) {
            const group = phoneInput.closest('.form-group');

            if (group) {
                group.classList.add('has-error');

                let error = group.querySelector('.form-validation');

                if (!error) {
                    error = document.createElement('span');
                    error.className = 'form-validation';
                    group.appendChild(error);
                }

                error.textContent = 'Введіть коректний номер телефону';
            }

            isValid = false;
        }

        const email = form.querySelector('[name="email"]');

        if (email && email.value.trim() && !email.checkValidity()) {
            setFieldError('email', 'Введіть коректний E-mail або залиште поле порожнім');
            isValid = false;
        }

        return isValid;
    };

    const updateButtonState = () => {
        const rawPhone = phoneInput.value.trim();
        if (!phoneUtilsReady) {
            phoneHidden.value = rawPhone;
            submitBtn.disabled = rawPhone === '';
            submitBtn.classList.toggle('is-disabled', rawPhone === '');
            return;
        }
        phoneHidden.value = iti.getNumber();
        const isPhoneValid = rawPhone !== '' && iti.isValidNumber();
        submitBtn.disabled = !isPhoneValid;
        submitBtn.classList.toggle('is-disabled', !isPhoneValid);
    };

    phoneInput.addEventListener('input', updateButtonState);
    phoneInput.addEventListener('countrychange', updateButtonState);

    form.addEventListener('submit', async (event) => {
        event.preventDefault();

        if (!(await validateClient())) {
            const message = 'Будь ласка, заповніть обовʼязкові поля.';

            setFormMessage('error', message);
            showPopup('error', 'Помилка', message);

            return;
        }

        submitBtn.disabled = true;
        submitBtn.classList.add('is-loading');
        submitBtn.textContent = 'Відправляємо...';

        try {
            const response = await axios.post(form.action, new FormData(form));

            if (response.data?.status === 'MF000') {
                const message = 'Дякуємо! Вашу заявку прийнято.';

                clearErrors();
                setFormMessage('success', message);
                showPopup('success', 'Заявку прийнято', message);

                form.reset();
                updateButtonState();
                initFloatingLabels();

                return;
            }
            throw new Error('Unexpected response');
        } catch (error) {
            if (error.response?.status === 422 && error.response?.data?.errors) {
                Object.entries(error.response.data.errors).forEach(([field, messages]) => {
                    setFieldError(field, messages[0] || 'Поле заповнено некоректно');
                });
            }

            const message = 'Не вдалося відправити заявку. Перевірте поля та спробуйте ще раз.';

            setFormMessage('error', message);
            showPopup('error', 'Помилка відправки', message);
        } finally {
            submitBtn.classList.remove('is-loading');
            submitBtn.textContent = 'Забронювати';
            updateButtonState();
        }
    });

    updateButtonState();
}

function initScrollToTop() {
    const btn = document.createElement('a');
    btn.href = '#';
    btn.id = 'ui-to-top';
    btn.className = 'ui-to-top fa fa-angle-up';
    btn.setAttribute('aria-label', 'Повернутися нагору');

    document.body.appendChild(btn);

    window.addEventListener('scroll', () => {
        btn.classList.toggle('active', window.scrollY > 500);
    });

    btn.addEventListener('click', (event) => {
        event.preventDefault();

        window.scrollTo({
            top: 0,
            behavior: 'smooth',
        });
    });
}


function initPhotoSwipeGallery() {
    const galleryLinks = document.querySelectorAll('[data-photo-swipe-item]');
    const pswpElement = document.querySelector('.pswp');

    if (!galleryLinks.length || !pswpElement) {
        return;
    }

    document.addEventListener('click', function (event) {
        const clickedLink = event.target.closest('[data-photo-swipe-item]');

        if (!clickedLink) {
            return;
        }

        event.preventDefault();

        const gallery = clickedLink.closest('[data-photo-swipe-gallery]');
        const links = gallery
            ? Array.from(gallery.querySelectorAll('a[data-photo-swipe-item]'))
            : [clickedLink];

        const encounteredItems = {};
        const pswpItems = [];
        let pswpIndex = 0;

        links.forEach((link) => {
            const src = link.getAttribute('href');
            const sizeAttr = link.getAttribute('data-size') || '1000x667';
            const [width, height] = sizeAttr.split('x').map((value) => parseInt(value, 10));

            if (!src || encounteredItems[src]) {
                return;
            }

            const item = {
                src: src,
                w: width || 1000,
                h: height || 667,
                el: link,
            };

            encounteredItems[src] = {
                item: item,
                index: pswpIndex,
            };

            pswpItems.push(item);
            pswpIndex++;
        });
        const clickedSrc = clickedLink.getAttribute('href');
        if (!encounteredItems[clickedSrc]) {
            return;
        }
        const options = {
            index: encounteredItems[clickedSrc].index,
            getThumbBoundsFn: function (index) {
                const link = pswpItems[index].el;
                const rect = link.getBoundingClientRect();

                return {
                    x: rect.left + window.scrollX,
                    y: rect.top + window.scrollY,
                    w: rect.width,
                };
            },
        };
        const pswp = new PhotoSwipe(pswpElement, PhotoSwipeUI_Default, pswpItems, options);
        pswp.init();
    });
}

function initCopyrightYear() {
    const year = document.getElementById('copyright-year');
    if (year) {
        year.textContent = new Date().getFullYear();
    }
}

function initCounters() {
    const counters = document.querySelectorAll('.counter');

    if (!counters.length) {
        return;
    }

    const animateCounter = (counter) => {
        if (counter.classList.contains('animated')) {
            return;
        }

        const from = parseInt(counter.dataset.from || '0', 10);
        const to = parseInt(counter.dataset.to || '0', 10);
        const speed = parseInt(counter.dataset.speed || '1000', 10);
        const refreshInterval = 40;

        const steps = Math.max(Math.ceil(speed / refreshInterval), 1);
        const increment = (to - from) / steps;

        let current = from;
        let step = 0;

        counter.classList.add('animated');
        counter.textContent = from;

        const timer = setInterval(() => {
            step++;
            current += increment;

            if (step >= steps) {
                counter.textContent = to;
                clearInterval(timer);
                return;
            }

            counter.textContent = Math.round(current);
        }, refreshInterval);
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) {
                return;
            }

            animateCounter(entry.target);
            observer.unobserve(entry.target);
        });
    }, {
        threshold: 0.35,
    });

    counters.forEach((counter) => {
        counter.textContent = counter.dataset.from || '0';
        observer.observe(counter);
    });
}

function initSimpleReviewsSlider() {
    const slider = document.querySelector('.owl-carousel');

    if (!slider) {
        return;
    }

    const slides = Array.from(slider.children).filter((child) => {
        return child.matches('blockquote, .quote, div, article');
    });

    if (!slides.length) {
        return;
    }

    let current = 0;

    // Compatibility with old Owl CSS
    slider.classList.add('owl-loaded', 'bc-simple-slider');
    slider.style.display = 'block';

    slides.forEach((slide, index) => {
        slide.classList.add('bc-simple-slider-slide');
        slide.style.display = index === 0 ? 'block' : 'none';
        slide.style.opacity = index === 0 ? '1' : '0';
    });

    if (slides.length <= 1) {
        return;
    }

    const nav = document.createElement('div');
    nav.className = 'bc-simple-slider-nav';

    const prev = document.createElement('button');
    prev.type = 'button';
    prev.className = 'bc-simple-slider-btn bc-simple-slider-btn-prev';
    prev.setAttribute('aria-label', 'Попередній відгук');
    prev.innerHTML = '<span aria-hidden="true">‹</span>';

    const next = document.createElement('button');
    next.type = 'button';
    next.className = 'bc-simple-slider-btn bc-simple-slider-btn-next';
    next.setAttribute('aria-label', 'Наступний відгук');
    next.innerHTML = '<span aria-hidden="true">›</span>';

    nav.appendChild(prev);
    nav.appendChild(next);
    slider.after(nav);

    const showSlide = (index) => {
        slides[current].style.display = 'none';
        slides[current].style.opacity = '0';

        current = (index + slides.length) % slides.length;

        slides[current].style.display = 'block';
        slides[current].style.opacity = '1';
    };

    prev.addEventListener('click', () => showSlide(current - 1));
    next.addEventListener('click', () => showSlide(current + 1));
}

function initFloatingLabels() {
    const labels = document.querySelectorAll('.form-label');

    labels.forEach(label => {
        const input = document.getElementById(label.getAttribute('for'));

        if (!input) return;

        input.style.color = 'inherit';
        input.classList.add('rd-input-target');
        label.classList.add('rd-input-label');

        const update = () => {
            const hasValue = input.value && input.value.trim() !== '';

            label.classList.toggle('not-empty', hasValue);
            input.classList.toggle('not-empty', hasValue);
        };

        input.addEventListener('focus', () => {
            label.classList.add('focus');
        });

        input.addEventListener('blur', () => {
            label.classList.remove('focus');
            update();
        });

        input.addEventListener('input', update);
        input.addEventListener('change', update);

        update();
    });
}