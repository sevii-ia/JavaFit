/* Author: Vsevolod Zyabkin */

(function () {
    // Badge de destinatarios
    const sel   = document.getElementById('audience');
    const badge = document.getElementById('ec-count-badge');

    function updateBadge() {
        const opt   = sel.options[sel.selectedIndex];
        const count = opt.dataset.count ?? '?';
        badge.textContent = count + ' destinatario' + (count === '1' ? '' : 's');
    }

    sel.addEventListener('change', updateBadge);
    updateBadge();

    // Vista previa
    const previewBtn   = document.getElementById('ec-preview-btn');
    const previewModal = document.getElementById('ec-preview-modal');
    const previewClose = document.getElementById('ec-preview-close');
    const previewFrame = document.getElementById('ec-preview-frame');

    previewBtn.addEventListener('click', () => {
        const subject = document.getElementById('subject').value.trim() || '(sin asunto)';
        const body    = document.getElementById('body').value.trim()   || '(sin contenido)';

        const escaped = body.replace(/&/g,'&amp;').replace(/</g,'&lt;')
                            .replace(/>/g,'&gt;').replace(/\n/g,'<br>');

        const html = `<!DOCTYPE html>
<html><head><meta charset="UTF-8">
<style>
  body{margin:0;padding:24px;background:#f1f5f9;font-family:'Helvetica Neue',Arial,sans-serif;}
  .wrap{max-width:560px;margin:0 auto;background:#fff;border-radius:12px;overflow:hidden;
        box-shadow:0 4px 24px rgba(0,0,0,.1);}
  .hdr{background:#6366f1;padding:24px 32px;text-align:center;
       font-size:1.6rem;font-weight:900;color:#fff;letter-spacing:-.5px;}
  .hdr span{color:#c7d2fe;}
  .bdy{padding:32px;color:#1e293b;font-size:.95rem;line-height:1.75;}
  .bdy h1{margin:0 0 20px;font-size:1.3rem;color:#1e293b;}
  .ftr{background:#f8fafc;border-top:1px solid #e2e8f0;padding:18px 32px;
       text-align:center;font-size:.78rem;color:#94a3b8;}
</style></head>
<body>
  <div class="wrap">
    <div class="hdr">Java<span>Fit</span></div>
    <div class="bdy">
      <h1>${subject.replace(/</g,'&lt;')}</h1>
      <div>${escaped}</div>
    </div>
    <div class="ftr">© ${new Date().getFullYear()} JavaFit · Tu plataforma de fitness personalizado.</div>
  </div>
</body></html>`;

        previewFrame.srcdoc = html;
        previewModal.hidden  = false;
        document.body.style.overflow = 'hidden';
    });

    function closePreview() {
        previewModal.hidden = true;
        document.body.style.overflow = '';
    }

    previewClose.addEventListener('click', closePreview);
    previewModal.addEventListener('click', (e) => {
        if (e.target === previewModal) closePreview();
    });
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') closePreview();
    });
})();
