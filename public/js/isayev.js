/* Isayev — kiçik köməkçi skript (build tələb etmir).
 * isyEnhance(el): kod bloklarını rəngləyir (highlight.js, lazım olanda yüklənir)
 * və hər bloka dil etiketi + "Kopyala" düyməsi əlavə edir. */
(function () {
    const HLJS_JS = 'https://cdn.jsdelivr.net/npm/@highlightjs/cdn-assets@11.11.1/highlight.min.js';
    const HLJS_CSS = 'https://cdn.jsdelivr.net/npm/@highlightjs/cdn-assets@11.11.1/styles/github-dark.min.css';
    let loading = null;

    function loadHljs() {
        if (window.hljs) return Promise.resolve(window.hljs);
        if (loading) return loading;

        loading = new Promise((resolve) => {
            const css = document.createElement('link');
            css.rel = 'stylesheet';
            css.href = HLJS_CSS;
            document.head.appendChild(css);

            const s = document.createElement('script');
            s.src = HLJS_JS;
            s.onload = () => resolve(window.hljs);
            s.onerror = () => resolve(null); // internet yoxdursa — rəngsiz qalsın
            document.head.appendChild(s);
        });

        return loading;
    }

    const LABELS = { plaintext: 'TEXT', javascript: 'JS', bash: 'BASH', php: 'PHP', json: 'JSON', http: 'HTTP', sql: 'SQL', nginx: 'NGINX', html: 'HTML', css: 'CSS', xml: 'XML', ini: 'INI', yaml: 'YAML' };

    function copyText(text, btn) {
        const done = () => {
            btn.textContent = 'Kopyalandı ✓';
            btn.classList.add('is-done');
            setTimeout(() => { btn.textContent = 'Kopyala'; btn.classList.remove('is-done'); }, 1600);
        };

        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(text).then(done);
            return;
        }

        // http:// (lokal) üçün ehtiyat yol
        const ta = document.createElement('textarea');
        ta.value = text;
        ta.style.position = 'fixed';
        ta.style.opacity = '0';
        document.body.appendChild(ta);
        ta.select();
        document.execCommand('copy');
        ta.remove();
        done();
    }

    window.isyEnhance = function (root) {
        const blocks = root.querySelectorAll('pre');

        blocks.forEach((pre) => {
            if (pre.dataset.isyDone) return;
            pre.dataset.isyDone = '1';

            const code = pre.querySelector('code') || pre;
            const lang = ((code.className.match(/language-([\w-]+)/) || [])[1] || 'plaintext').toLowerCase();

            const bar = document.createElement('div');
            bar.className = 'isy-code-bar';
            bar.innerHTML = '<span></span><button type="button">Kopyala</button>';
            bar.querySelector('span').textContent = pre.dataset.label || LABELS[lang] || lang.toUpperCase();
            bar.querySelector('button').addEventListener('click', () => copyText(code.innerText, bar.querySelector('button')));

            const wrap = document.createElement('div');
            wrap.className = 'isy-code';
            pre.parentNode.insertBefore(wrap, pre);
            wrap.appendChild(bar);
            wrap.appendChild(pre);
        });

        if (!blocks.length) return;

        loadHljs().then((hljs) => {
            if (!hljs) return;
            root.querySelectorAll('pre code').forEach((code) => {
                if (code.dataset.highlighted) return;
                const lang = (code.className.match(/language-([\w-]+)/) || [])[1];
                if (lang === 'plaintext' || (lang && !hljs.getLanguage(lang))) return;
                hljs.highlightElement(code);
            });
        });
    };
})();
