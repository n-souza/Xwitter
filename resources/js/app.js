/**
 * AccessControl/Xwitter - UI behavior (vanilla JS)
 * - Auto-dismiss de alertas
 * - Fechamento manual de alertas
 * - Confirmação de ações destrutivas
 * - Auto-resize de textareas
 * - Contador de caracteres (textarea com maxlength)
 * - Preview de imagem no criar post
 * - UX de resposta em comentários (<details class="reply-box">)
 * - Proteção contra duplo submit
 * - Reset de estado no bfcache
 */

const SUBMIT_LOADING_TEXT = 'Enviando...';
const DEFAULT_ALERT_DISMISS_MS = 4000;
const IMAGE_MAX_BYTES = 2 * 1024 * 1024; // 2MB
const IMAGE_ALLOWED_TYPES = new Set(['image/png', 'image/jpeg', 'image/webp']);
const IMAGE_ALLOWED_LABEL = 'PNG, JPG ou WEBP';

document.addEventListener('DOMContentLoaded', () => {
    initPasswordToggles();
    initAutoDismissAlerts();
    initAlertCloseButtons();
    initConfirmActions();
    initAutoResizeTextareas();
    initCharCounters();
    initImagePreview();
    initReplyDetailsUX();
    initSubmitGuards();
    initBfcacheReset();
});

/* ----------------------------------------------------------
 * Utils
 * ---------------------------------------------------------- */
function prefersReducedMotion() {
    return window.matchMedia('(prefers-reduced-motion: reduce)').matches;
}

function toInt(value, fallback) {
    const n = Number(value);
    return Number.isFinite(n) ? n : fallback;
}

function normalizeText(value) {
    return String(value || '').replace(/\s+/g, ' ').trim();
}

/* ----------------------------------------------------------
 * Alertas
 * ---------------------------------------------------------- */
function initAutoDismissAlerts() {
    const alerts = document.querySelectorAll('[data-auto-dismiss]');
    alerts.forEach((alertEl) => {
        const delay = Math.max(0, toInt(alertEl.dataset.autoDismiss, DEFAULT_ALERT_DISMISS_MS));
        window.setTimeout(() => dismissAlert(alertEl), delay);
    });
}

function initAlertCloseButtons() {
    // Suporta botão manual se existir no HTML: <button class="alert-close" ...>
    document.addEventListener('click', (event) => {
        const target = event.target;
        if (!(target instanceof Element)) return;

        const closeBtn = target.closest('.alert-close');
        if (!closeBtn) return;

        const alertEl = closeBtn.closest('.alert');
        if (!alertEl) return;

        event.preventDefault();
        dismissAlert(alertEl);
    });

    // Melhora acessibilidade de alertas existentes (sem alterar markup do Blade)
    document.querySelectorAll('.alert').forEach((alertEl) => {
        if (!alertEl.getAttribute('role')) {
            alertEl.setAttribute('role', alertEl.classList.contains('alert-error') ? 'alert' : 'status');
        }
        // Se já houver botão de fechar, garante classe para espaçamento
        if (alertEl.querySelector('.alert-close')) {
            alertEl.classList.add('has-close');
        }
    });
}

function dismissAlert(alertEl) {
    if (!(alertEl instanceof HTMLElement)) return;
    if (alertEl.dataset.dismissing === 'true') return;
    alertEl.dataset.dismissing = 'true';

    if (prefersReducedMotion()) {
        alertEl.remove();
        return;
    }

    alertEl.style.transition =
        'opacity 220ms ease, transform 220ms ease, max-height 220ms ease, margin 220ms ease, padding 220ms ease';
    alertEl.style.overflow = 'hidden';
    alertEl.style.maxHeight = `${alertEl.offsetHeight}px`;

    // Força layout antes da transição
    alertEl.getBoundingClientRect();

    alertEl.classList.add('is-dismissing');
    alertEl.style.maxHeight = '0px';
    alertEl.style.marginTop = '0px';
    alertEl.style.marginBottom = '0px';
    alertEl.style.paddingTop = '0px';
    alertEl.style.paddingBottom = '0px';
    alertEl.style.borderWidth = '0px';

    window.setTimeout(() => {
        if (alertEl.isConnected) alertEl.remove();
    }, 240);
}

/* ----------------------------------------------------------
 * Confirmação de ações destrutivas
 * ---------------------------------------------------------- */
function initConfirmActions() {
    document.addEventListener('submit', (event) => {
        const form = event.target;
        if (!(form instanceof HTMLFormElement)) return;

        const confirmSource = form.closest('[data-confirm]');
        if (!(confirmSource instanceof HTMLElement) || !confirmSource.dataset.confirm) return;

        const message = confirmSource.dataset.confirm || 'Tem certeza?';
        if (!window.confirm(message)) {
            event.preventDefault();
            event.stopImmediatePropagation();
            // Se outro handler já marcou submitting, desfaz.
            resetSubmittingState(form);
        }
    });
}

/* ----------------------------------------------------------
 * Password visibility toggle
 * ---------------------------------------------------------- */
function initPasswordToggles() {
    const inputs = document.querySelectorAll('input[type="password"]');

    inputs.forEach((input) => {
        if (!(input instanceof HTMLInputElement)) return;
        if (input.dataset.passwordToggleBound === 'true') return;
        if (input.closest('.password-wrap')) return;

        input.dataset.passwordToggleBound = 'true';

        const wrap = document.createElement('div');
        wrap.className = 'password-wrap';

        const parent = input.parentNode;
        if (!parent) return;
        parent.insertBefore(wrap, input);
        wrap.appendChild(input);

        const button = document.createElement('button');
        button.type = 'button';
        button.className = 'password-toggle';
        button.setAttribute('aria-label', 'Mostrar senha');
        button.setAttribute('aria-pressed', 'false');
        button.setAttribute('title', 'Mostrar senha');
        button.innerHTML = `
            <svg class="icon-eye" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6-10-6-10-6Z"/>
                <circle cx="12" cy="12" r="2.5"/>
            </svg>
            <svg class="icon-eye-off" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M10.73 5.08A10.94 10.94 0 0 1 12 5c6.5 0 10 7 10 7a16.13 16.13 0 0 1-3.87 4.35"/>
                <path d="M6.61 6.61A16.38 16.38 0 0 0 2 12s3.5 7 10 7c1.68 0 3.22-.47 4.61-1.11"/>
                <line x1="2" y1="2" x2="22" y2="22"/>
                <path d="M9.88 9.88a3 3 0 0 0 4.24 4.24"/>
            </svg>
        `;

        button.addEventListener('click', () => {
            const isHidden = input.type === 'password';
            input.type = isHidden ? 'text' : 'password';
            button.setAttribute('aria-pressed', String(isHidden));
            button.setAttribute('aria-label', isHidden ? 'Ocultar senha' : 'Mostrar senha');
            button.setAttribute('title', isHidden ? 'Ocultar senha' : 'Mostrar senha');
            wrap.classList.toggle('is-visible', isHidden);

            // Mantém foco no input para continuidade de digitação
            try {
                input.focus({ preventScroll: true });
                const len = input.value.length;
                input.setSelectionRange(len, len);
            } catch {
                // Ignora
            }
        });

        wrap.appendChild(button);
    });
}

/* ----------------------------------------------------------
 * Auto-resize de textareas
 * ---------------------------------------------------------- */
function initAutoResizeTextareas() {
    const textareas = document.querySelectorAll('textarea[data-autoresize]');
    textareas.forEach((textarea) => setupAutoResize(textarea));
}

function setupAutoResize(textarea) {
    if (!(textarea instanceof HTMLTextAreaElement)) return;
    if (textarea.dataset.autoresizeBound === 'true') return;
    textarea.dataset.autoresizeBound = 'true';

    const resize = () => {
        textarea.style.height = 'auto';

        // Mantém um mínimo baseado em rows / CSS
        const computed = window.getComputedStyle(textarea);
        const minHeight = parseFloat(computed.minHeight) || 0;
        const borderOffset = textarea.offsetHeight - textarea.clientHeight;
        const next = Math.max(textarea.scrollHeight + borderOffset, minHeight);
        textarea.style.height = `${next}px`;
    };

    textarea.addEventListener('input', resize);
    textarea.addEventListener('change', resize);

    // Ajuste inicial (inclui conteúdo vindo de old())
    resize();

    // Ajuste tardio para fontes/layout já assentados
    window.requestAnimationFrame(resize);
    window.setTimeout(resize, 0);
}

function refreshAutoResize(textarea) {
    if (!(textarea instanceof HTMLTextAreaElement)) return;
    if (textarea.dataset.autoresizeBound !== 'true') {
        setupAutoResize(textarea);
        return;
    }

    textarea.style.height = 'auto';
    const computed = window.getComputedStyle(textarea);
    const minHeight = parseFloat(computed.minHeight) || 0;
    const borderOffset = textarea.offsetHeight - textarea.clientHeight;
    textarea.style.height = `${Math.max(textarea.scrollHeight + borderOffset, minHeight)}px`;
}

/* ----------------------------------------------------------
 * Contador de caracteres (textarea[maxlength])
 * ---------------------------------------------------------- */
function initCharCounters() {
    const textareas = document.querySelectorAll('textarea[name="body"][maxlength]');

    textareas.forEach((textarea) => {
        if (!(textarea instanceof HTMLTextAreaElement)) return;
        if (textarea.dataset.counterBound === 'true') return;
        textarea.dataset.counterBound = 'true';

        const max = toInt(textarea.getAttribute('maxlength'), 0);
        if (!max) return;

        const field = textarea.closest('.field') || textarea.parentElement;
        if (!(field instanceof HTMLElement)) return;

        const metaKey = textarea.id || textarea.name || 'body';
        let meta = field.querySelector(`[data-char-meta-for="${cssEscape(metaKey)}"]`);

        if (!(meta instanceof HTMLElement)) {
            meta = document.createElement('div');
            meta.className = 'field-meta';
            meta.dataset.charMetaFor = metaKey;

            const hint = document.createElement('span');
            hint.className = 'field-hint';
            hint.textContent = 'Seja claro e objetivo.';

            const counter = document.createElement('span');
            counter.className = 'char-counter';
            counter.setAttribute('aria-live', 'polite');

            meta.appendChild(hint);
            meta.appendChild(counter);
            textarea.insertAdjacentElement('afterend', meta);
        }

        const counter = meta.querySelector('.char-counter');
        if (!(counter instanceof HTMLElement)) return;

        const update = () => {
            const len = textarea.value.length;
            counter.textContent = `${len}/${max}`;
            counter.classList.toggle('is-near', len >= max - 20 && len < max);
            counter.classList.toggle('is-limit', len >= max);
        };

        textarea.addEventListener('input', update);
        textarea.addEventListener('change', update);
        update();
    });
}

function cssEscape(value) {
    if (window.CSS && typeof window.CSS.escape === 'function') {
        return window.CSS.escape(value);
    }
    return String(value).replace(/[^a-zA-Z0-9_-]/g, '\\$&');
}

/* ----------------------------------------------------------
 * Preview de imagem (post-create)
 * ---------------------------------------------------------- */
function initImagePreview() {
    const input = document.querySelector('input#image[type="file"]');
    if (!(input instanceof HTMLInputElement)) return;
    if (input.dataset.previewBound === 'true') return;
    input.dataset.previewBound = 'true';

    const field = input.closest('.field') || input.parentElement;
    if (!(field instanceof HTMLElement)) return;

    const preview = document.createElement('div');
    preview.className = 'image-preview';
    preview.hidden = true;

    preview.innerHTML = `
        <div class="image-preview-frame">
            <img class="image-preview-img" alt="Prévia da imagem selecionada" loading="lazy">
        </div>
        <div class="image-preview-meta">
            <span class="image-preview-name"></span>
            <button type="button" class="btn btn-ghost btn-sm image-preview-remove">Remover imagem</button>
        </div>
    `;

    const error = document.createElement('p');
    error.className = 'field-error';
    error.hidden = true;
    error.setAttribute('role', 'status');
    error.setAttribute('aria-live', 'polite');

    field.appendChild(preview);
    field.appendChild(error);

    const img = preview.querySelector('.image-preview-img');
    const nameEl = preview.querySelector('.image-preview-name');
    const removeBtn = preview.querySelector('.image-preview-remove');

    let objectUrl = null;

    const clearError = () => {
        error.textContent = '';
        error.hidden = true;
        input.removeAttribute('aria-invalid');
    };

    const showError = (message) => {
        error.textContent = message;
        error.hidden = false;
        input.setAttribute('aria-invalid', 'true');
    };

    const clearPreview = ({ clearInput = false } = {}) => {
        if (objectUrl) {
            URL.revokeObjectURL(objectUrl);
            objectUrl = null;
        }
        if (img instanceof HTMLImageElement) {
            img.removeAttribute('src');
        }
        if (nameEl instanceof HTMLElement) {
            nameEl.textContent = '';
            nameEl.removeAttribute('title');
        }
        preview.hidden = true;
        if (clearInput) {
            input.value = '';
        }
    };

    const setPreview = (file) => {
        if (!(img instanceof HTMLImageElement)) return;
        if (objectUrl) URL.revokeObjectURL(objectUrl);
        objectUrl = URL.createObjectURL(file);
        img.src = objectUrl;
        if (nameEl instanceof HTMLElement) {
            nameEl.textContent = `${file.name} (${formatBytes(file.size)})`;
            nameEl.title = file.name;
        }
        preview.hidden = false;
    };

    input.addEventListener('change', () => {
        clearError();

        const file = input.files && input.files[0];
        if (!file) {
            clearPreview();
            return;
        }

        const validationError = validateImageFile(file);
        if (validationError) {
            showError(validationError);
            clearPreview({ clearInput: true });
            return;
        }

        setPreview(file);
    });

    if (removeBtn instanceof HTMLButtonElement) {
        removeBtn.addEventListener('click', () => {
            clearError();
            clearPreview({ clearInput: true });
            input.focus({ preventScroll: true });
        });
    }

    // Se o navegador restaurar o estado do input (bfcache), tenta reconstruir a prévia.
    window.addEventListener('pageshow', () => {
        const file = input.files && input.files[0];
        if (!file) return;
        const validationError = validateImageFile(file);
        if (validationError) {
            clearPreview({ clearInput: true });
            return;
        }
        setPreview(file);
    });
}

function validateImageFile(file) {
    if (!file) return null;

    const type = (file.type || '').toLowerCase();
    if (type && !IMAGE_ALLOWED_TYPES.has(type)) {
        return `Formato não suportado. Use ${IMAGE_ALLOWED_LABEL}.`;
    }

    // Alguns navegadores/arquivos podem vir sem type; fallback por extensão.
    if (!type) {
        const ext = (file.name.split('.').pop() || '').toLowerCase();
        const allowedExt = new Set(['png', 'jpg', 'jpeg', 'webp']);
        if (!allowedExt.has(ext)) {
            return `Formato não suportado. Use ${IMAGE_ALLOWED_LABEL}.`;
        }
    }

    if (file.size > IMAGE_MAX_BYTES) {
        return `A imagem deve ter no máximo ${formatBytes(IMAGE_MAX_BYTES)}.`;
    }

    return null;
}

function formatBytes(bytes) {
    if (!Number.isFinite(bytes) || bytes <= 0) return '0 B';
    const units = ['B', 'KB', 'MB', 'GB'];
    let value = bytes;
    let unit = 0;
    while (value >= 1024 && unit < units.length - 1) {
        value /= 1024;
        unit += 1;
    }
    const decimals = value >= 10 || unit === 0 ? 0 : 1;
    return `${value.toFixed(decimals).replace('.', ',')} ${units[unit]}`;
}

/* ----------------------------------------------------------
 * UX de resposta a comentários
 * ---------------------------------------------------------- */
function initReplyDetailsUX() {
    const boxes = document.querySelectorAll('details.reply-box');

    boxes.forEach((details) => {
        if (!(details instanceof HTMLDetailsElement)) return;
        if (details.dataset.replyBound === 'true') return;
        details.dataset.replyBound = 'true';

        details.addEventListener('toggle', () => {
            if (!details.open) return;
            focusReplyTextarea(details);
        });

        // Caso o details já venha aberto (raro), garante foco/ajuste.
        if (details.open) {
            focusReplyTextarea(details);
        }
    });
}

function focusReplyTextarea(details) {
    const textarea = details.querySelector('textarea');
    if (!(textarea instanceof HTMLTextAreaElement)) return;

    refreshAutoResize(textarea);

    // Foca após o toggle/render para evitar conflito com clique no summary.
    window.requestAnimationFrame(() => {
        try {
            textarea.focus({ preventScroll: false });
        } catch {
            textarea.focus();
        }

        // Se houver conteúdo (ex.: old() de validação), coloca cursor no fim.
        const len = textarea.value.length;
        try {
            textarea.setSelectionRange(len, len);
        } catch {
            // Ignora (tipos/ambientes sem suporte)
        }
    });
}

/* ----------------------------------------------------------
 * Proteção contra duplo submit
 * ---------------------------------------------------------- */
function initSubmitGuards() {
    document.addEventListener('submit', (event) => {
        const form = event.target;
        if (!(form instanceof HTMLFormElement)) return;

        // Ignora se outro handler cancelou (ex.: confirmação)
        if (event.defaultPrevented) return;

        // Não bloquear envios que o browser considera inválidos
        if (typeof form.checkValidity === 'function' && !form.checkValidity()) {
            resetSubmittingState(form);
            return;
        }

        // Permite opt-out explícito se algum form precisar no futuro
        if (form.hasAttribute('data-no-submit-lock')) return;

        markSubmittingState(form);
    }, false);
}

function markSubmittingState(form) {
    if (form.dataset.submitting === 'true') return;
    form.dataset.submitting = 'true';

    const buttons = Array.from(form.querySelectorAll('button[type="submit"], input[type="submit"]'));
    if (buttons.length === 0) return;

    // Guarda referência do botão acionado (quando disponível)
    const active = document.activeElement;
    const clickedButton = active && form.contains(active) && isSubmitButton(active) ? active : null;
    form.__submitter = clickedButton || buttons[0];

    buttons.forEach((btn) => {
        if (!(btn instanceof HTMLButtonElement || btn instanceof HTMLInputElement)) return;

        // Evita mexer em botões já desabilitados por regra de tela
        if (btn.disabled) {
            btn.dataset.skipSubmitLock = 'true';
            return;
        }

        btn.dataset.skipSubmitLock = 'false';
        btn.disabled = true;
        btn.classList.add('is-loading');
        btn.setAttribute('aria-busy', 'true');

        if (btn instanceof HTMLButtonElement) {
            if (!btn.dataset.originalLabel) {
                btn.dataset.originalLabel = btn.innerHTML;
            }
            // Só troca texto do botão principal acionado (ou único)
            if (btn === form.__submitter || buttons.length === 1) {
                btn.dataset.loadingTextApplied = 'true';
                btn.textContent = SUBMIT_LOADING_TEXT;
            }
        } else if (btn instanceof HTMLInputElement) {
            if (!btn.dataset.originalLabel) {
                btn.dataset.originalLabel = btn.value;
            }
            if (btn === form.__submitter || buttons.length === 1) {
                btn.dataset.loadingTextApplied = 'true';
                btn.value = SUBMIT_LOADING_TEXT;
            }
        }
    });
}

function resetSubmittingState(form) {
    if (!(form instanceof HTMLFormElement)) return;
    if (form.dataset.submitting !== 'true') return;

    delete form.dataset.submitting;

    const buttons = Array.from(form.querySelectorAll('button[type="submit"], input[type="submit"]'));
    buttons.forEach((btn) => {
        if (!(btn instanceof HTMLButtonElement || btn instanceof HTMLInputElement)) return;
        if (btn.dataset.skipSubmitLock === 'true') {
            delete btn.dataset.skipSubmitLock;
            return;
        }
        delete btn.dataset.skipSubmitLock;

        btn.disabled = false;
        btn.classList.remove('is-loading');
        btn.removeAttribute('aria-busy');

        if (btn instanceof HTMLButtonElement && btn.dataset.originalLabel) {
            btn.innerHTML = btn.dataset.originalLabel;
            delete btn.dataset.originalLabel;
        }

        if (btn instanceof HTMLInputElement && btn.dataset.originalLabel) {
            btn.value = btn.dataset.originalLabel;
            delete btn.dataset.originalLabel;
        }

        delete btn.dataset.loadingTextApplied;
    });

    delete form.__submitter;
}

function isSubmitButton(el) {
    if (el instanceof HTMLButtonElement) return el.type === 'submit';
    if (el instanceof HTMLInputElement) return el.type === 'submit';
    return false;
}

/* ----------------------------------------------------------
 * BFCache / navegação de volta
 * ---------------------------------------------------------- */
function initBfcacheReset() {
    window.addEventListener('pageshow', () => {
        // Ao voltar pelo histórico (bfcache), garante que botões não fiquem travados.
        document.querySelectorAll('form[data-submitting="true"]').forEach((form) => {
            if (form instanceof HTMLFormElement) resetSubmittingState(form);
        });

        // Reaplica auto-resize para textareas restauradas
        document.querySelectorAll('textarea[data-autoresize]').forEach((textarea) => {
            if (textarea instanceof HTMLTextAreaElement) refreshAutoResize(textarea);
        });
    });
}
