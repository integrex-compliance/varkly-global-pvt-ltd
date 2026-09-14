(() => {
    const getAppBaseUrl = () => {
        try {
            const el =
                document.currentScript ||
                document.querySelector('script[src*="varkly-query-popup.js"]');
            if (el && el.src) {
                return new URL('..', el.src);
            }
        } catch (_) {
        }
        return new URL('.', window.location.href);
    };

    const appBaseUrl = getAppBaseUrl();

    const config = {
        delayMs: 10000,
        cooldownMs: 24 * 60 * 60 * 1000,
        storageKey: 'varkly_query_popup_dismissed_at_v1',
        endpoint: new URL('contactUSPopupSubmit.php', appBaseUrl).toString()
    };

    const applyConfig = {
        delayMs: 10000,
        target: new URL('application.php', appBaseUrl).toString()
    };

    let applyTimer = null;
    let queryTimer = null;

    const shouldSkip = () => {
        try {
            const path = (location.pathname || '').toLowerCase();
            if (path.endsWith('/contactus.php') || path.endsWith('/contactus')) return true;
            if (path.endsWith('/login.php') || path.endsWith('/login')) return true;
            const raw = localStorage.getItem(config.storageKey);
            if (!raw) return false;
            const ts = Number(raw);
            if (!Number.isFinite(ts)) return false;
            return Date.now() - ts < config.cooldownMs;
        } catch (_) {
            return false;
        }
    };

    const shouldSkipApply = () => {
        try {
            const path = (location.pathname || '').toLowerCase();
            if (path.endsWith('/application.php') || path.endsWith('/application')) return true;
            if (path.endsWith('/login.php') || path.endsWith('/login')) return true;
            return false;
        } catch (_) {
            return false;
        }
    };

    const markDismissed = () => {
        try {
            localStorage.setItem(config.storageKey, String(Date.now()));
        } catch (_) {
        }
    };

    const markApplyDismissed = () => {
        return;
    };

    const lockScroll = (locked) => {
        const body = document.body;
        if (!body) return;
        if (locked) {
            body.dataset.vqpScrollLock = '1';
            body.style.overflow = 'hidden';
        } else {
            if (body.dataset.vqpScrollLock === '1') {
                body.style.overflow = '';
                delete body.dataset.vqpScrollLock;
            }
        }
    };

    const createDom = () => {
        const overlay = document.createElement('div');
        overlay.className = 'vqp-overlay';
        overlay.id = 'vqp-overlay';
        overlay.setAttribute('role', 'dialog');
        overlay.setAttribute('aria-modal', 'true');
        overlay.setAttribute('aria-labelledby', 'vqp-title');

        overlay.innerHTML = `
            <div class="vqp-modal" role="document">
                <div class="vqp-header">
                    <div>
                        <h3 class="vqp-title" id="vqp-title">Send your query</h3>
                        <p class="vqp-subtitle">We will contact you shortly. You can close this anytime.</p>
                    </div>
                    <button type="button" class="vqp-close" aria-label="Close popup" id="vqp-close">×</button>
                </div>
                <div class="vqp-body">
                    <form id="vqp-form" autocomplete="on" novalidate>
                        <input class="vqp-noshow" type="text" name="website" tabindex="-1" autocomplete="off" />
                        <div class="vqp-grid">
                            <div class="vqp-field">
                                <label for="vqp-name">Name *</label>
                                <input id="vqp-name" name="name" type="text" required />
                            </div>
                            <div class="vqp-field">
                                <label for="vqp-email">Email *</label>
                                <input id="vqp-email" name="email" type="email" required />
                            </div>
                            <div class="vqp-field">
                                <label for="vqp-mobile">Mobile *</label>
                                <input id="vqp-mobile" name="mobile" type="tel" inputmode="tel" required />
                            </div>
                            <div class="vqp-field">
                                <label for="vqp-company">Company *</label>
                                <input id="vqp-company" name="company" type="text" required />
                            </div>
                        </div>

                        <div class="vqp-services" aria-label="Certifications">
                            <p class="vqp-services-title">Certification interested *</p>
                            <div class="vqp-services-grid">
                                <label class="vqp-check"><input type="checkbox" name="services[]" value="ISO 9001" required /> ISO 9001</label>
                                <label class="vqp-check"><input type="checkbox" name="services[]" value="ISO 45001" /> ISO 45001</label>
                                <label class="vqp-check"><input type="checkbox" name="services[]" value="ISO 14001" /> ISO 14001</label>
                            </div>
                        </div>

                        <div class="vqp-field" style="margin-top: 12px;">
                            <label for="vqp-about">About / Requirement *</label>
                            <textarea id="vqp-about" name="about" required></textarea>
                        </div>

                        <div class="vqp-alert" id="vqp-alert" aria-live="polite"></div>

                        <div class="vqp-footer">
                            <div class="vqp-hint">Press Esc to close</div>
                            <button class="vqp-btn" type="submit" id="vqp-submit">Send</button>
                        </div>
                    </form>
                </div>
            </div>
        `.trim();

        document.body.appendChild(overlay);
        return overlay;
    };

    const createApplyDom = () => {
        const toast = document.createElement('div');
        toast.className = 'vqa-toast';
        toast.id = 'vqa-toast';
        toast.setAttribute('role', 'dialog');
        toast.setAttribute('aria-label', 'Apply online');

        toast.innerHTML = `
            <div class="vqa-top">
                <div>
                    <p class="vqa-title">You can apply application form online</p>
                    <p class="vqa-desc">Click apply now to open the online application.</p>
                </div>
                <button type="button" class="vqa-close" aria-label="Close" id="vqa-close">×</button>
            </div>
            <div class="vqa-body">
                <div class="vqa-actions">
                    <button type="button" class="vqa-link" id="vqa-notnow">Not now</button>
                    <button type="button" class="vqa-btn" id="vqa-apply">Apply Now</button>
                </div>
            </div>
        `.trim();

        document.body.appendChild(toast);
        return toast;
    };

    const openApplyToast = () => {
        const toast = document.getElementById('vqa-toast') || createApplyDom();
        if (toast.classList.contains('vqa-open')) return;
        const closeBtn = toast.querySelector('#vqa-close');
        const notNowBtn = toast.querySelector('#vqa-notnow');
        const applyBtn = toast.querySelector('#vqa-apply');

        const close = () => {
            toast.classList.remove('vqa-open');
            markApplyDismissed();
            closeBtn.removeEventListener('click', close);
            notNowBtn.removeEventListener('click', close);
            applyBtn.removeEventListener('click', onApply);
            document.removeEventListener('keydown', onKeydown, true);
        };

        const onApply = () => {
            markApplyDismissed();
            try {
                window.location.href = applyConfig.target;
            } catch (_) {
                close();
            }
        };

        const onKeydown = (e) => {
            if (e.key === 'Escape') {
                e.preventDefault();
                close();
            }
        };

        toast.classList.add('vqa-open');
        closeBtn.addEventListener('click', close);
        notNowBtn.addEventListener('click', close);
        applyBtn.addEventListener('click', onApply);
        document.addEventListener('keydown', onKeydown, true);
    };

    const getFocusable = (root) => {
        const els = root.querySelectorAll('a[href], button:not([disabled]), textarea, input, select, [tabindex]:not([tabindex="-1"])');
        return Array.from(els).filter((el) => !!(el.offsetWidth || el.offsetHeight || el.getClientRects().length));
    };

    const openPopup = () => {
        const overlay = document.getElementById('vqp-overlay') || createDom();
        if (overlay.classList.contains('vqp-open')) return;
        const closeBtn = overlay.querySelector('#vqp-close');
        const form = overlay.querySelector('#vqp-form');
        const submitBtn = overlay.querySelector('#vqp-submit');
        const alertBox = overlay.querySelector('#vqp-alert');
        const nameInput = overlay.querySelector('#vqp-name');
        const previouslyFocused = document.activeElement;

        const showAlert = (type, msg) => {
            alertBox.textContent = msg || '';
            alertBox.className = 'vqp-alert vqp-show ' + (type === 'ok' ? 'vqp-ok' : 'vqp-err');
        };

        const clearAlert = () => {
            alertBox.textContent = '';
            alertBox.className = 'vqp-alert';
        };

        const close = () => {
            overlay.classList.remove('vqp-open');
            lockScroll(false);
            markDismissed();
            document.removeEventListener('keydown', onKeydown, true);
            overlay.removeEventListener('click', onOverlayClick);
            closeBtn.removeEventListener('click', close);
            form.removeEventListener('submit', onSubmit);
            try {
                if (previouslyFocused && previouslyFocused.focus) previouslyFocused.focus();
            } catch (_) {
            }
        };

        const onOverlayClick = (e) => {
            if (e.target === overlay) close();
        };

        const onKeydown = (e) => {
            if (e.key === 'Escape') {
                e.preventDefault();
                close();
                return;
            }
            if (e.key !== 'Tab') return;
            const focusable = getFocusable(overlay);
            if (focusable.length === 0) return;
            const first = focusable[0];
            const last = focusable[focusable.length - 1];
            const active = document.activeElement;
            if (e.shiftKey && active === first) {
                e.preventDefault();
                last.focus();
            } else if (!e.shiftKey && active === last) {
                e.preventDefault();
                first.focus();
            }
        };

        const validateServices = () => {
            const checked = overlay.querySelectorAll('input[name="services[]"]:checked');
            return checked.length > 0;
        };

        const onSubmit = async (e) => {
            e.preventDefault();
            clearAlert();

            if (!form.checkValidity() || !validateServices()) {
                showAlert('err', 'Please fill all required fields and select at least one certification.');
                return;
            }

            submitBtn.disabled = true;
            const oldText = submitBtn.textContent;
            submitBtn.textContent = 'Sending...';

            try {
                const fd = new FormData(form);
                const res = await fetch(config.endpoint, {
                    method: 'POST',
                    body: fd,
                    credentials: 'same-origin'
                });

                const data = await res.json().catch(() => null);
                if (!res.ok || !data || !data.ok) {
                    const msg = (data && data.message) ? data.message : 'Something went wrong. Please try again.';
                    showAlert('err', msg);
                    submitBtn.disabled = false;
                    submitBtn.textContent = oldText;
                    return;
                }

                showAlert('ok', data.message || 'Thank you! We will get back to you shortly.');
                markDismissed();
                setTimeout(close, 1400);
            } catch (_) {
                showAlert('err', 'Network error. Please try again.');
                submitBtn.disabled = false;
                submitBtn.textContent = oldText;
            }
        };

        overlay.classList.add('vqp-open');
        lockScroll(true);
        overlay.addEventListener('click', onOverlayClick);
        closeBtn.addEventListener('click', close);
        form.addEventListener('submit', onSubmit);
        document.addEventListener('keydown', onKeydown, true);
        setTimeout(() => {
            try {
                nameInput.focus();
            } catch (_) {
            }
        }, 50);
    };

    const scheduleApplyToast = () => {
        if (applyTimer) clearTimeout(applyTimer);
        if (shouldSkipApply()) return;
        applyTimer = setTimeout(() => {
            if (shouldSkipApply()) return;
            if (!document.body) return;
            openApplyToast();
        }, applyConfig.delayMs);
    };

    const scheduleQueryPopup = () => {
        if (queryTimer) clearTimeout(queryTimer);
        if (shouldSkip()) return;
        queryTimer = setTimeout(() => {
            if (shouldSkip()) return;
            if (!document.body) return;
            if (document.getElementById('vqa-toast')?.classList.contains('vqa-open')) {
                queryTimer = setTimeout(() => {
                    if (shouldSkip()) return;
                    openPopup();
                }, 6000);
                return;
            }
            openPopup();
        }, config.delayMs);
    };

    const init = () => {
        scheduleApplyToast();
        scheduleQueryPopup();
    };

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }

    window.addEventListener('pageshow', () => {
        init();
    });
})();
