
        (function () {
            // Sticky header + back-to-top
            var header = document.getElementById('header');
            var toTop = document.getElementById('to-top');
            function onScroll() {
                var y = window.scrollY;
                header.classList.toggle('is-scrolled', y > 10);
                toTop.classList.toggle('is-visible', y > 700);
            }
            window.addEventListener('scroll', onScroll, { passive: true });
            onScroll();
            toTop.addEventListener('click', function () { window.scrollTo({ top: 0, behavior: 'smooth' }); });

            // Mobile menu
            document.querySelectorAll('[data-menu-open]').forEach(function (b) {
                b.addEventListener('click', function () { document.body.classList.add('menu-open'); });
            });
            document.querySelectorAll('[data-menu-close]').forEach(function (b) {
                b.addEventListener('click', function () { document.body.classList.remove('menu-open'); });
            });

            // Reveal on scroll
            var io = 'IntersectionObserver' in window ? new IntersectionObserver(function (entries) {
                entries.forEach(function (e) {
                    if (e.isIntersecting) { e.target.classList.add('is-visible'); io.unobserve(e.target); }
                });
            }, { threshold: 0.12 }) : null;
            document.querySelectorAll('.reveal').forEach(function (el) {
                if (io) io.observe(el); else el.classList.add('is-visible');
            });

            // Swap a bottle's liquid with a short fade
            function swap(el, fn) {
                el.classList.add('is-swapping');
                setTimeout(function () { fn(); el.classList.remove('is-swapping'); }, 320);
            }
            function setText(id, v) { document.getElementById(id).textContent = v; }

            // Hero scent switcher
            var hero = document.getElementById('hero');
            var heroBottle = document.getElementById('hero-bottle');
            var swatches = document.querySelectorAll('.hero-swatches button');
            swatches.forEach(function (s) {
                s.addEventListener('click', function () {
                    if (s.classList.contains('active')) return;
                    swatches.forEach(function (b) { b.classList.remove('active'); });
                    s.classList.add('active');
                    var d = s.dataset;
                    hero.style.setProperty('--glow', d.liquid);
                    swap(heroBottle, function () {
                        heroBottle.style.setProperty('--liquid', d.liquid);
                        setText('hero-no', d.no);
                        setText('hero-label', d.name);
                        setText('hero-name', d.name);
                        setText('hero-family', d.family);
                        setText('note-top', d.top);
                        setText('note-heart', d.heart);
                        setText('note-base', d.base);
                        document.getElementById('hero-price').innerHTML = d.price + ' <em>/ 50ml</em>';
                    });
                });
            });

            // Scent finder
            var families = {
                amber: { c: '#d99a4e', no: 'N°07', name: 'Nuit Dorée', fam: 'Amber & Oriental',
                    desc: 'Warm, sensual and quietly magnetic. Saffron glows over a heart of Damask rose, settling into a trail of smoked oud and Madagascan vanilla.',
                    top: 'Saffron, Pink Pepper', heart: 'Damask Rose, Labdanum', base: 'Oud, Vanilla, Benzoin', long: '10–12h', sillage: 'Strong', when: 'Evening' },
                floral: { c: '#eab3a6', no: 'N°12', name: 'Rose Poudrée', fam: 'Soft Floral',
                    desc: 'A powdery, modern rose — like cashmere against skin. Pink pepper sparkles at first, then melts into iris butter and a cloud of clean white musk.',
                    top: 'Pink Pepper, Lychee', heart: 'Rose Absolute, Iris', base: 'White Musk, Cashmeran', long: '7–9h', sillage: 'Moderate', when: 'Every day' },
                woody: { c: '#9fae8c', no: 'N°21', name: 'Vétiver Nu', fam: 'Green & Woody',
                    desc: 'Earthy, crisp and effortlessly composed. Bergamot opens onto smoky Haitian vetiver and damp moss — like a walk through a forest after rain.',
                    top: 'Bergamot, Cardamom', heart: 'Haitian Vetiver, Violet Leaf', base: 'Cedar, Oakmoss', long: '8–10h', sillage: 'Moderate', when: 'Day to night' },
                citrus: { c: '#f1d27a', no: 'N°03', name: 'Néroli Soleil', fam: 'Fresh Citrus',
                    desc: 'Pure Riviera light in a bottle. Sicilian lemon and neroli burst open, softened by orange blossom and a sun-warmed, skin-like ambrette base.',
                    top: 'Sicilian Lemon, Mandarin', heart: 'Orange Blossom, Neroli', base: 'Ambrette, Driftwood', long: '5–7h', sillage: 'Light', when: 'Daytime' }
            };
            var panel = document.getElementById('finder-panel');
            var finderBottle = document.getElementById('finder-bottle');
            var famBtns = document.querySelectorAll('.families button');
            famBtns.forEach(function (btn) {
                btn.addEventListener('click', function () {
                    if (btn.classList.contains('active')) return;
                    famBtns.forEach(function (b) { b.classList.remove('active'); });
                    btn.classList.add('active');
                    var f = families[btn.dataset.family];
                    panel.style.setProperty('--glow', f.c);
                    panel.classList.add('is-swapping');
                    setTimeout(function () {
                        finderBottle.style.setProperty('--liquid', f.c);
                        setText('finder-no', f.no);
                        setText('finder-label', f.name);
                        setText('finder-name', f.name);
                        setText('finder-cta-name', 'Shop ' + f.name);
                        setText('finder-family', f.fam);
                        setText('finder-desc', f.desc);
                        setText('finder-top', f.top);
                        setText('finder-heart', f.heart);
                        setText('finder-base', f.base);
                        setText('finder-long', f.long);
                        setText('finder-sillage', f.sillage);
                        setText('finder-when', f.when);
                        panel.classList.remove('is-swapping');
                    }, 320);
                });
            });

            // Product tabs
            var tabs = document.querySelectorAll('.tabs button');
            tabs.forEach(function (tab) {
                tab.addEventListener('click', function () {
                    tabs.forEach(function (t) { t.classList.remove('active'); });
                    tab.classList.add('active');
                    var f = tab.dataset.filter;
                    document.querySelectorAll('#products .product').forEach(function (p) {
                        p.hidden = f !== 'all' && p.dataset.cat !== f;
                        p.classList.add('is-visible');
                    });
                });
            });

            // Size selectors
            document.querySelectorAll('.sizes').forEach(function (group) {
                var price = group.parentElement.querySelector('.p-price');
                group.querySelectorAll('button').forEach(function (b) {
                    b.addEventListener('click', function () {
                        group.querySelectorAll('button').forEach(function (x) { x.classList.remove('active'); });
                        b.classList.add('active');
                        price.querySelector('b').textContent = b.dataset.p;
                        price.querySelector('s').textContent = b.dataset.was || '';
                    });
                });
            });

            // Bag + wishlist counters
            var toast = document.getElementById('toast'), toastTimer;
            function bump(el, delta) {
                el.textContent = parseInt(el.textContent, 10) + delta;
                el.classList.add('bump');
                setTimeout(function () { el.classList.remove('bump'); }, 250);
            }
            function showToast(msg) {
                toast.querySelector('span').textContent = msg;
                toast.classList.add('is-visible');
                clearTimeout(toastTimer);
                toastTimer = setTimeout(function () { toast.classList.remove('is-visible'); }, 2200);
            }
            var cart = document.getElementById('cart-count');
            var wish = document.getElementById('wish-count');
            document.querySelectorAll('[data-add]').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    bump(cart, 1);
                    showToast('Added to your bag');
                    if (btn.classList.contains('p-add')) {
                        btn.classList.add('is-added');
                        btn.textContent = 'Added ✓';
                        setTimeout(function () { btn.classList.remove('is-added'); btn.textContent = 'Add to Bag'; }, 1600);
                    }
                });
            });
            document.querySelectorAll('[data-wish]').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    var on = btn.classList.toggle('is-active');
                    btn.querySelector('i').className = (on ? 'fas' : 'far') + ' fa-heart';
                    bump(wish, on ? 1 : -1);
                    showToast(on ? 'Saved to your wishlist' : 'Removed from wishlist');
                });
            });

            // Limited edition countdown
            var cd = document.querySelector('[data-countdown]');
            if (cd) {
                var left = parseInt(cd.dataset.countdown, 10);
                var parts = cd.querySelectorAll('b');
                (function tick() {
                    var d = Math.floor(left / 86400), h = Math.floor(left % 86400 / 3600),
                        m = Math.floor(left % 3600 / 60), s = left % 60;
                    [d, h, m, s].forEach(function (v, i) { parts[i].textContent = String(v).padStart(2, '0'); });
                    if (left > 0) { left--; setTimeout(tick, 1000); }
                })();
            }

            // Testimonials
            var quotes = document.querySelectorAll('.quote');
            var dots = document.querySelectorAll('.quote-dots button');
            var current = 0, timer;
            function show(i) {
                quotes[current].classList.remove('active');
                dots[current].classList.remove('active');
                current = i;
                quotes[current].classList.add('active');
                dots[current].classList.add('active');
            }
            function auto() {
                clearInterval(timer);
                timer = setInterval(function () { show((current + 1) % quotes.length); }, 6500);
            }
            dots.forEach(function (d, i) { d.addEventListener('click', function () { show(i); auto(); }); });
            if (quotes.length) auto();

            // Newsletter (demo)
            var newsForm = document.getElementById('news-form'); if (newsForm) newsForm.addEventListener('submit', function (e) {
                e.preventDefault();
                var note = document.getElementById('news-note');
                note.textContent = 'Bienvenue! Your discovery set code is on its way to your inbox.';
                note.classList.add('is-success');
                e.target.reset();
            });
        })();
    