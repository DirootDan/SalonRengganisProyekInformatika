document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.btn-toggle-password').forEach((btn) => {
        const targetId = btn.dataset.target;
        const input = targetId ? document.getElementById(targetId) : null;
        if (!input) return;

        const ikonBuka = btn.querySelector('.ikon-mata-buka');
        const ikonTutup = btn.querySelector('.ikon-mata-tutup');

        const setStatusTerbuka = (terbuka) => {
            input.type = terbuka ? 'text' : 'password';
            btn.setAttribute('aria-pressed', terbuka ? 'true' : 'false');
            btn.setAttribute('aria-label', terbuka ? 'Sembunyikan password' : 'Tampilkan password');
            if (ikonBuka) ikonBuka.hidden = terbuka;
            if (ikonTutup) ikonTutup.hidden = !terbuka;
        };

        const sinkronVisibilitasTombol = () => {
            const adaIsi = input.value.length > 0;
            btn.hidden = !adaIsi;
            if (!adaIsi && input.type !== 'password') {
                setStatusTerbuka(false);
            }
        };

        input.addEventListener('input', sinkronVisibilitasTombol);
        sinkronVisibilitasTombol();

        btn.addEventListener('click', () => {
            setStatusTerbuka(input.type === 'password');
            input.focus();
        });
    });

    const loginForm = document.getElementById('loginForm');
    const submitBtn = document.getElementById('submitBtn');

    if (!loginForm || !submitBtn) return;

    const defaultText = submitBtn.innerHTML;

    loginForm.addEventListener('submit', (e) => {
        setTimeout(() => {
            if (e.defaultPrevented || submitBtn.disabled) return;
            submitBtn.innerHTML = 'MEMPROSES...';
            submitBtn.disabled = true;
        }, 0);
    });

    window.addEventListener('pageshow', () => {
        submitBtn.innerHTML = defaultText;
        submitBtn.disabled = false;
    });
});