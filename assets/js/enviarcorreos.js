/* Author: Vsevolod Zyabkin */

(function () {
    const sel = document.getElementById('audience');
    const badge = document.getElementById('ec-count-badge');
    const form = document.querySelector('.ec-form');
    const submitBtn = form?.querySelector('button[type="submit"]');
    const previewBtn = document.getElementById('ec-preview-btn');

    if (!sel || !badge || !form || !submitBtn) return;

    function updateBadge() {
        const opt = sel.options[sel.selectedIndex];
        const count = opt.dataset.count ?? '0';
        badge.textContent = count + ' destinatario' + (count === '1' ? '' : 's');
    }

    const picker = document.getElementById('ec-user-picker');
    const pickerSearch = document.getElementById('ec-picker-search');
    const pickerList = document.getElementById('ec-picker-list');
    const pickerAll = document.getElementById('ec-picker-all');
    const pickerCount = document.getElementById('ec-picker-count');
    const pickerEmptyTemplate = document.getElementById('ec-picker-empty-template');
    const pickerItemTemplate = document.getElementById('ec-picker-item-template');
    const selectedInputsHost = document.getElementById('ec-selected-inputs');
    const selectedInputTemplate = document.getElementById('ec-selected-input-template');
    const messageBox = document.getElementById('ec-message-box');

    const SELECTED_LABEL = picker?.dataset.selectedLabel || 'seleccionados';
    const EMPTY_LABEL = picker?.dataset.emptyLabel || 'Sin resultados';
    const users = (typeof EC_USERS !== 'undefined') ? EC_USERS : [];
    const selected = new Set();

    function esc(str) {
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function getFiltered() {
        const q = pickerSearch.value.trim().toLowerCase();
        if (!q) return users;
        return users.filter(u =>
            (u.nombre + ' ' + u.apellido).toLowerCase().includes(q) ||
            u.correo.toLowerCase().includes(q)
        );
    }

    function syncPickerState(filtered) {
        const n = selected.size;
        const checkedInView = filtered.filter(u => selected.has(String(u.id_usuario))).length;

        pickerCount.textContent = n + ' ' + SELECTED_LABEL;
        badge.textContent = n + ' destinatario' + (n === 1 ? '' : 's');
        pickerAll.checked = checkedInView > 0 && checkedInView === filtered.length;
        pickerAll.indeterminate = checkedInView > 0 && checkedInView < filtered.length;
    }

    function renderPicker() {
        const filtered = getFiltered();

        if (filtered.length === 0) {
            pickerList.replaceChildren();
            if (pickerEmptyTemplate) {
                const emptyNode = pickerEmptyTemplate.content.firstElementChild.cloneNode(true);
                emptyNode.textContent = EMPTY_LABEL;
                pickerList.appendChild(emptyNode);
            }
            pickerAll.checked = false;
            pickerAll.indeterminate = false;
            return;
        }

        const fragment = document.createDocumentFragment();
        filtered.forEach(u => {
            const id = String(u.id_usuario);
            const checked = selected.has(id);
            if (!pickerItemTemplate) return;

            const item = pickerItemTemplate.content.firstElementChild.cloneNode(true);
            const checkbox = item.querySelector('input[type="checkbox"]');
            item.dataset.id = id;
            item.classList.toggle('is-checked', checked);
            item.querySelector('.ec-picker-item-name').textContent = u.nombre + ' ' + u.apellido;
            item.querySelector('.ec-picker-item-email').textContent = u.correo;
            checkbox.value = id;
            checkbox.checked = checked;
            fragment.appendChild(item);
        });
        pickerList.replaceChildren(fragment);

        pickerList.querySelectorAll('input[type="checkbox"]').forEach(cb => {
            cb.addEventListener('change', () => {
                const id = cb.value;
                const item = cb.closest('.ec-picker-item');
                if (cb.checked) {
                    selected.add(id);
                    item.classList.add('is-checked');
                } else {
                    selected.delete(id);
                    item.classList.remove('is-checked');
                }
                syncPickerState(getFiltered());
            });
        });

        syncPickerState(filtered);
    }

    pickerSearch?.addEventListener('input', renderPicker);

    pickerAll?.addEventListener('change', () => {
        const filtered = getFiltered();
        if (pickerAll.checked) {
            filtered.forEach(u => selected.add(String(u.id_usuario)));
        } else {
            filtered.forEach(u => selected.delete(String(u.id_usuario)));
        }
        renderPicker();
    });

    sel.addEventListener('change', () => {
        if (sel.value === 'seleccionados') {
            picker.hidden = false;
            renderPicker();
            syncPickerState(users);
        } else {
            picker.hidden = true;
            updateBadge();
        }
    });

    if (sel.value === 'seleccionados') {
        picker.hidden = false;
        renderPicker();
        syncPickerState(users);
    } else {
        updateBadge();
    }

    function syncSelectedInputs() {
        if (!selectedInputsHost || !selectedInputTemplate) return;
        selectedInputsHost.replaceChildren();
        if (sel.value === 'seleccionados') {
            const fragment = document.createDocumentFragment();
            selected.forEach(id => {
                const inp = selectedInputTemplate.content.firstElementChild.cloneNode(true);
                inp.value = id;
                fragment.appendChild(inp);
            });
            selectedInputsHost.appendChild(fragment);
        }
    }

    const previewModal = document.getElementById('ec-preview-modal');
    const previewClose = document.getElementById('ec-preview-close');
    const previewFrame = document.getElementById('ec-preview-frame');

    function getPreviewData() {
        return {
            subject: document.getElementById('subject').value.trim() || '(sin asunto)',
            body: document.getElementById('body').value.trim() || '(sin contenido)'
        };
    }

    function isLightTheme() {
        return document.documentElement.getAttribute('data-theme') === 'light';
    }

    function buildPreviewMarkup(subject, body) {
        const light = isLightTheme();
        const escapedSubject = esc(subject);
        const escapedBody = esc(body).replace(/\n/g, '<br>');
        const palette = light ? {
            pageBg: '#f8fafc',
            cardBg: '#ffffff',
            bodyText: '#334155',
            heading: '#1e293b',
            footerBg: '#f8fafc',
            footerBorder: '#e2e8f0',
            footerText: '#94a3b8',
            shadow: '0 4px 24px rgba(15, 23, 42, 0.10)'
        } : {
            pageBg: '#020617',
            cardBg: '#0f172a',
            bodyText: '#cbd5e1',
            heading: '#f8fafc',
            footerBg: '#020617',
            footerBorder: '#1e293b',
            footerText: '#64748b',
            shadow: '0 12px 40px rgba(0, 0, 0, 0.45)'
        };

        return `<!DOCTYPE html>
<html><head><meta charset="UTF-8">
<style>
  html{background:${palette.pageBg};}
  body{margin:0;padding:24px;background:${palette.pageBg};font-family:'Helvetica Neue',Arial,sans-serif;}
  .wrap{max-width:560px;margin:0 auto;background:${palette.cardBg};border-radius:12px;overflow:hidden;
        box-shadow:${palette.shadow};border:1px solid ${palette.footerBorder};}
  .hdr{background:#6366f1;padding:24px 32px;text-align:center;
       font-size:1.6rem;font-weight:900;color:#fff;letter-spacing:-.5px;}
  .hdr span{color:#c7d2fe;}
  .bdy{padding:32px;color:${palette.bodyText};font-size:.95rem;line-height:1.75;}
  .bdy h1{margin:0 0 20px;font-size:1.3rem;color:${palette.heading};}
  .ftr{background:${palette.footerBg};border-top:1px solid ${palette.footerBorder};padding:18px 32px;
       text-align:center;font-size:.78rem;color:${palette.footerText};}
</style></head>
<body>
  <div class="wrap">
    <div class="hdr">Java<span>Fit</span></div>
    <div class="bdy">
      <h1>${escapedSubject}</h1>
      <div>${escapedBody}</div>
    </div>
    <div class="ftr">Copyright ${new Date().getFullYear()} JavaFit - Tu plataforma de fitness personalizado.</div>
  </div>
</body></html>`;
    }

    function renderPreview() {
        if (!previewFrame) return;
        const preview = getPreviewData();
        previewFrame.srcdoc = buildPreviewMarkup(preview.subject, preview.body);
    }

    previewBtn?.addEventListener('click', () => {
        renderPreview();
        previewModal.hidden = false;
        document.body.style.overflow = 'hidden';
    });

    function closePreview() {
        previewModal.hidden = true;
        document.body.style.overflow = '';
    }

    previewClose?.addEventListener('click', closePreview);
    previewModal?.addEventListener('click', e => { if (e.target === previewModal) closePreview(); });
    document.addEventListener('keydown', e => { if (e.key === 'Escape') closePreview(); });

    new MutationObserver(() => {
        if (!previewModal?.hidden) {
            renderPreview();
        }
    }).observe(document.documentElement, {
        attributes: true,
        attributeFilter: ['data-theme']
    });

    function showMessage(type, text) {
        if (!messageBox) return;
        messageBox.hidden = false;
        messageBox.className = `ec-msg ec-msg--${type}`;
        messageBox.textContent = text;
    }

    function setSendingState(isSending, label) {
        submitBtn.disabled = isSending;
        if (previewBtn) previewBtn.disabled = isSending;
        sel.disabled = isSending;
        if (pickerSearch) pickerSearch.disabled = isSending;
        if (pickerAll) pickerAll.disabled = isSending;
        form.querySelectorAll('input, textarea, select').forEach(el => {
            if (el !== submitBtn && el !== previewBtn) {
                el.disabled = isSending;
            }
        });
        submitBtn.textContent = label || 'Enviar';
    }

    async function postForm(data) {
        const response = await fetch('assets/php/enviarcorreos_batch.php', {
            method: 'POST',
            body: data,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        });

        const payload = await response.json();
        if (!response.ok || payload.ok === false) {
            throw new Error(payload.msg || 'No se pudo completar el envio.');
        }

        return payload;
    }

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        syncSelectedInputs();

        const baseData = new FormData(form);
        baseData.append('batch_action', 'start');

        try {
            setSendingState(true, 'Enviando...');
            showMessage('warn', 'Preparando el envio...');

            const start = await postForm(baseData);
            const total = Number(start.total || 0);
            const jobId = start.job_id;

            if (!jobId || total <= 0) {
                throw new Error('No se encontraron destinatarios validos.');
            }

            let processed = 0;
            let sent = 0;
            let failed = 0;
            let done = false;

            while (!done) {
                const stepData = new FormData();
                stepData.append('csrf_token', form.querySelector('[name="csrf_token"]').value);
                stepData.append('subject', document.getElementById('subject').value);
                stepData.append('body', document.getElementById('body').value);
                stepData.append('audience', sel.value);
                stepData.append('batch_action', 'step');
                stepData.append('job_id', jobId);
                stepData.append('batch_size', '10');

                const step = await postForm(stepData);
                processed = Number(step.processed || processed);
                sent = Number(step.sent || sent);
                failed = Number(step.failed || failed);
                done = Boolean(step.done);

                const progressText = `Enviando... ${processed}/${total} procesados. Exitosos: ${sent}. Fallidos: ${failed}.`;
                showMessage('warn', progressText);
            }

            const finalType = failed === 0 ? 'success' : 'warn';
            showMessage(finalType, `Enviados: ${sent}${failed ? ` - Fallidos: ${failed}` : ''}`);
        } catch (error) {
            showMessage('error', error.message || 'No se pudo completar el envio.');
        } finally {
            setSendingState(false, 'Enviar');
        }
    });
})();
