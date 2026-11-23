
// Magyarnevek - egyszeru, kulso JS fuggoseg nelkuli kiegeszitesek
(function () {
    var temaGomb = document.getElementById('temaGomb');
    var menuGomb = document.getElementById('menuGomb');
    var menu = document.getElementById('foMenu');
    var masolasGomb = document.getElementById('masolasGomb');
    var keresesiMezo = document.getElementById('keresettNev');

    // Vilagos / sotet megjelenes, helyi tarolassal
    try {
        if (localStorage.getItem('nevtema') === 'light') {
            document.body.classList.add('light-mode');
        }
    } catch (e) {}

    if (temaGomb) {
        temaGomb.addEventListener('click', function () {
            document.body.classList.toggle('light-mode');
            try {
                localStorage.setItem('nevtema', document.body.classList.contains('light-mode') ? 'light' : 'dark');
            } catch (e) {}
        });
    }

    if (menuGomb && menu) {
        menuGomb.addEventListener('click', function () {
            var nyitva = menu.classList.toggle('is-open');
            menuGomb.setAttribute('aria-expanded', nyitva ? 'true' : 'false');
        });
        menu.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('click', function () {
                menu.classList.remove('is-open');
                menuGomb.setAttribute('aria-expanded', 'false');
            });
        });
    }

    // Ctrl+K: a fooldali nevkereso mezore ugras
    document.addEventListener('keydown', function (e) {
        if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k' && keresesiMezo) {
            e.preventDefault();
            keresesiMezo.focus();
        }
    });

    if (masolasGomb) {
        masolasGomb.addEventListener('click', function () {
            var eredeti = masolasGomb.textContent;
            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(window.location.href).then(function () {
                    masolasGomb.textContent = '✓ Hivatkozás másolva';
                    setTimeout(function () { masolasGomb.textContent = eredeti; }, 2000);
                }).catch(function () {
                    masolasGomb.textContent = 'Másolás nem sikerült';
                    setTimeout(function () { masolasGomb.textContent = eredeti; }, 2000);
                });
            } else {
                masolasGomb.textContent = 'Másold ki a böngésző címsorából';
                setTimeout(function () { masolasGomb.textContent = eredeti; }, 2400);
            }
        });
    }

    // Finom megjelenesi animacio csak akkor, ha a bongeszo tamogatja
    if ('IntersectionObserver' in window && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        var blokkok = document.querySelectorAll('.feature, .card, .bottom-banner');
        var figyelo = new IntersectionObserver(function (elemek) {
            elemek.forEach(function (elem) {
                if (elem.isIntersecting) {
                    elem.target.classList.add('visible');
                    figyelo.unobserve(elem.target);
                }
            });
        }, { threshold: 0.05 });
        blokkok.forEach(function (blokk) {
            blokk.classList.add('animate-in');
            figyelo.observe(blokk);
        });
    }
})();