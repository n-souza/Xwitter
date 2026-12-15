// Executa quando o HTML já foi carregado
document.addEventListener('DOMContentLoaded', () => {
    initAutoDismissAlerts();
    initConfirmActions();
    initAutoResizeTextarea();
});

/** Some com alertas de sucesso após alguns segundos */
function initAutoDismissAlerts() {
    const alerts = document.querySelectorAll('[data-auto-dismiss]');
    alerts.forEach((alert) => {
        const delay = Number(alert.dataset.autoDismiss) || 4000;
        setTimeout(() => {
            alert.style.transition = 'opacity 250ms ease, transform 250ms ease';
            alert.style.opacity = '0';
            alert.style.transform = 'translateY(-6px)';
            setTimeout(() => alert.remove(), 260);
        }, delay);
    });
}

/** Confirma ações destrutivas (ex.: apagar comentário) */
function initConfirmActions() {
    document.addEventListener('submit', (event) => {
        const form = event.target.closest('[data-confirm]');
        if (!form) return;

        const message = form.dataset.confirm || 'Tem certeza?';
        if (!window.confirm(message)) {
            event.preventDefault();
        }
    });
}

/** Faz o textarea crescer conforme o texto */
function initAutoResizeTextarea() {
    const textareas = document.querySelectorAll('textarea[data-autoresize]');

    const resize = (el) => {
        el.style.height = 'auto';
        el.style.height = `${el.scrollHeight}px`;
    };

    textareas.forEach((el) => {
        resize(el);
        el.addEventListener('input', () => resize(el));
    });
}