<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Kout Nyin MC — Purpur 26.2 Java server with Bedrock crossplay. Factions, medieval builds, economy, jobs, and timed boosters.">
    <meta name="theme-color" content="#0a0b0d">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Figtree:ital,wght@0,400..700;1,400..700&family=IBM+Plex+Mono:wght@400;500;600&family=Syne:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/css/style.css">
    <title>Kout Nyin MC</title>
</head>
<body>

    <div class="grain" aria-hidden="true"></div>

    <header class="site-header">
        <div class="shell nav">
            <a class="brand" href="#top">Kout Nyin MC</a>
            <nav class="nav__links" aria-label="Primary">
                <a href="#play">Play</a>
                <a href="#systems">Systems</a>
                <a href="#map">Map</a>
                <a href="#reviews">Reviews</a>
            </nav>
            <button class="btn btn--ghost" type="button" data-copy="15.235.204.92:25720">
                <span class="mono">Copy IP</span>
            </button>
        </div>
    </header>

    <main id="top">

        {{-- HERO: brand + one line + CTA + full-bleed castle --}}
        <section class="hero">
            <div class="hero__media" aria-hidden="true">
                <img src="/images/castle.png" alt="" class="hero__img">
                <div class="hero__shade"></div>
            </div>

            <div class="shell hero__inner">
                <p class="brand-mark">Kout Nyin MC</p>
                <h1>A medieval survival realm<br>built for builders and traders.</h1>
                <p class="lead">Purpur 26.2 · Java + Bedrock crossplay · living economy</p>
                <div class="hero__cta">
                    <button class="btn btn--primary" type="button" data-copy="15.235.204.92:25720">
                        Copy IP
                        <span class="mono">15.235.204.92:25720</span>
                    </button>
                    <a class="btn btn--ghost" href="#map">Open live map</a>
                </div>
            </div>
        </section>

        {{-- PLAY — what you get --}}
        <section id="play" class="section">
            <div class="shell">
                <header class="section-head">
                    <p class="kicker">Why join</p>
                    <h2>Same world. Every platform. Real progression.</h2>
                </header>

                <div class="rows">
                    <article class="row">
                        <span class="row__n mono">01</span>
                        <div class="row__body">
                            <h3>Java and Bedrock together</h3>
                            <p>Native Purpur performance for Java. Bedrock players enter through GeyserMC. One economy, one map, one progression path.</p>
                        </div>
                        <p class="row__meta mono">Purpur 26.2 · Geyser · Floodgate</p>
                    </article>
                    <article class="row">
                        <span class="row__n mono">02</span>
                        <div class="row__body">
                            <h3>A market that actually moves</h3>
                            <p>Auctions, shops, and secure trades. Earn through jobs, flip loot, and fund your faction’s next expansion.</p>
                        </div>
                        <p class="row__meta mono">/ah · /shop · /trade</p>
                    </article>
                    <article class="row">
                        <span class="row__n mono">03</span>
                        <div class="row__body">
                            <h3>Claims, wars, timed boosters</h3>
                            <p>Hold territory, fight for land, and hit booster windows when the multipliers are live. Plan your session — leave richer.</p>
                        </div>
                        <p class="row__meta mono">Clans · Protection · Boosters</p>
                    </article>
                </div>
            </div>
        </section>

        {{-- SYSTEMS --}}
        <section id="systems" class="section section--alt">
            <div class="shell">
                <header class="section-head">
                    <p class="kicker">Systems</p>
                    <h2>Thirty plugins. One coherent stack.</h2>
                </header>

                <ul class="sys-list">
                    <li>
                        <h3>Factions &amp; land</h3>
                        <p>Claim, fortify, ally, or raid. Territory is the long game.</p>
                        <span class="mono">ClansLite · ProtectionStones · WorldGuard</span>
                    </li>
                    <li>
                        <h3>Economy</h3>
                        <p>Vault-backed shops and player markets that stay online with you.</p>
                        <span class="mono">EconomyShopGUI · eco · Vault</span>
                    </li>
                    <li>
                        <h3>Auctions</h3>
                        <p>List rare finds. Let the server set the price overnight.</p>
                        <span class="mono">best_auction</span>
                    </li>
                    <li>
                        <h3>Jobs</h3>
                        <p>Mine, build, fight, explore — paid for what you already do.</p>
                        <span class="mono">Jobs · PlaceholderAPI</span>
                    </li>
                    <li>
                        <h3>Trades</h3>
                        <p>Instant, safe player trades. No chest juggling.</p>
                        <span class="mono">Essentials · ItemEdit</span>
                    </li>
                    <li>
                        <h3>Boosters</h3>
                        <p>Timed multipliers for peak hours and war events.</p>
                        <span class="mono">x2 · x3 · surprise windows</span>
                    </li>
                </ul>

                <p class="sys-also mono">Also running — Wild · Chunky · MineSpawners · AxGraves · SkinsRestorer · DiscordSRV · voicechat · dynmap · LuckPerms</p>
            </div>
        </section>

        {{-- MAP --}}
        <section id="map" class="section">
            <div class="shell shell--wide">
                <header class="section-head section-head--split">
                    <div>
                        <p class="kicker">Live map</p>
                        <h2>Scout the overworld before you log in.</h2>
                    </div>
                    <a class="btn btn--ghost" href="http://15.235.204.92:25575/" target="_blank" rel="noopener noreferrer">Open full map</a>
                </header>

                <div class="map-frame">
                    <div class="map-frame__bar">
                        <span class="live"><i></i> Live</span>
                        <span class="mono muted">DynMap · :25575</span>
                    </div>
                    <iframe
                        src="http://15.235.204.92:25575/"
                        title="Kout Nyin MC live world map"
                        loading="lazy"
                        allowfullscreen></iframe>
                </div>
            </div>
        </section>

        {{-- PATH --}}
        <section id="path" class="section section--alt">
            <div class="shell">
                <header class="section-head">
                    <p class="kicker">How it plays</p>
                    <h2>Four steps from spawn to sovereign.</h2>
                </header>

                <ol class="steps">
                    <li>
                        <span class="steps__n mono">I</span>
                        <h3>Connect from any client</h3>
                        <p>Java 26.2 or Bedrock via Geyser. Same realm on arrival.</p>
                    </li>
                    <li>
                        <span class="steps__n mono">II</span>
                        <h3>Pick a craft and earn</h3>
                        <p>Jobs pay for building, mining, fighting, and exploring.</p>
                    </li>
                    <li>
                        <span class="steps__n mono">III</span>
                        <h3>Trade what you find</h3>
                        <p>Auction, shop, or deal face-to-face. Turn loot into leverage.</p>
                    </li>
                    <li>
                        <span class="steps__n mono">IV</span>
                        <h3>Claim land. Hit the boosters.</h3>
                        <p>Expand your faction when the multipliers are hot.</p>
                    </li>
                </ol>
            </div>
        </section>

        {{-- REVIEWS --}}
        <section id="reviews" class="section">
            <div class="shell">
                <header class="section-head">
                    <p class="kicker">Player notes</p>
                    <h2>What people say after a few sessions.</h2>
                </header>

                <div class="rv-layout">
                    <form class="rv-form" id="reviewForm" novalidate>
                        @csrf
                        <h3>Leave a review</h3>

                        <label class="field">
                            <span class="field__l mono">Name</span>
                            <input id="rv-name" name="name" type="text" maxlength="60" required placeholder="Your IGN">
                        </label>

                        <fieldset class="field">
                            <legend class="field__l mono">Platform</legend>
                            <div class="rv-platform">
                                <label><input type="radio" name="platform" value="Java" checked> Java</label>
                                <label><input type="radio" name="platform" value="Bedrock"> Bedrock</label>
                            </div>
                        </fieldset>

                        <div class="field">
                            <span class="field__l mono">Rating</span>
                            <div class="rv-stars" id="rvStars" role="group" aria-label="Rating">
                                <button type="button" class="rv-star active" data-val="1" aria-label="1 star">★</button>
                                <button type="button" class="rv-star active" data-val="2" aria-label="2 stars">★</button>
                                <button type="button" class="rv-star active" data-val="3" aria-label="3 stars">★</button>
                                <button type="button" class="rv-star active" data-val="4" aria-label="4 stars">★</button>
                                <button type="button" class="rv-star active" data-val="5" aria-label="5 stars">★</button>
                            </div>
                            <input type="hidden" name="rating" id="rvRating" value="5">
                        </div>

                        <label class="field">
                            <span class="field__l mono">Review</span>
                            <textarea id="rv-body" name="body" maxlength="500" required placeholder="How has the server treated you?"></textarea>
                            <span class="rv-char mono"><span id="rvCharCount">0</span>/500</span>
                        </label>

                        <button class="btn btn--primary rv-submit" type="submit">
                            <span class="rv-submit__text">Submit</span>
                            <span class="rv-submit__loading" hidden>Sending…</span>
                        </button>
                        <div class="rv-form-msg" id="rvFormMsg" hidden></div>
                    </form>

                    <div class="rv-right">
                        <div class="rv-meta">
                            <span class="live"><i></i> Live</span>
                            <span class="mono muted" id="rvCount">Loading…</span>
                        </div>
                        <div class="rv-grid" id="rvGrid">
                            <div class="rv-empty" id="rvEmpty">
                                <span class="muted">No reviews yet. Be the first.</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- JOIN --}}
        <section id="join" class="section section--join">
            <div class="shell join">
                <p class="brand-mark">Kout Nyin MC</p>
                <h2>The IP is open. Bring a faction.</h2>
                <p class="lead">Copy the address, add the server, start building something the map will remember.</p>
                <div class="join__ip">
                    <span class="mono">15.235.204.92:25720</span>
                    <button class="btn btn--primary" type="button" data-copy="15.235.204.92:25720">Copy IP</button>
                </div>
                <div class="toast" role="status" aria-live="polite" aria-atomic="true" hidden></div>
            </div>
        </section>

    </main>

    <footer class="site-footer">
        <div class="shell ft">
            <div>
                <a class="brand" href="#top">Kout Nyin MC</a>
                <p class="muted">Survival · Economy · PvP · Java + Bedrock</p>
            </div>
            <nav aria-label="Footer">
                <a href="#play">Play</a>
                <a href="#systems">Systems</a>
                <a href="#map">Map</a>
                <a href="#reviews">Reviews</a>
                <a href="#join">Join</a>
            </nav>
            <div class="ft__meta mono">
                <span>15.235.204.92:25720</span>
                <a href="http://15.235.204.92:25575/" target="_blank" rel="noopener noreferrer">Map :25575</a>
            </div>
        </div>
        <div class="shell ft-bottom">
            <span class="mono muted">© 2026 Kout Nyin MC</span>
        </div>
    </footer>

    <script>
    (function () {
        const toast = document.querySelector('.toast');
        let toastTimer = null;

        function showToast(msg) {
            if (!toast) return;
            toast.textContent = msg;
            toast.hidden = false;
            toast.classList.remove('toast--show');
            void toast.offsetWidth;
            toast.classList.add('toast--show');
            clearTimeout(toastTimer);
            toastTimer = setTimeout(() => { toast.hidden = true; }, 2400);
        }

        async function copyText(text) {
            try {
                await navigator.clipboard.writeText(text);
            } catch {
                const ta = document.createElement('textarea');
                ta.value = text;
                ta.style.cssText = 'position:absolute;left:-9999px';
                document.body.appendChild(ta);
                ta.select();
                document.execCommand('copy');
                document.body.removeChild(ta);
            }
            showToast('Copied: ' + text);
        }

        document.addEventListener('click', e => {
            const btn = e.target.closest('[data-copy]');
            if (btn) copyText(btn.getAttribute('data-copy'));
        });

        /* Header solidifies on scroll */
        const header = document.querySelector('.site-header');
        window.addEventListener('scroll', () => {
            header?.classList.toggle('is-scrolled', window.scrollY > 24);
        }, { passive: true });

        /* Reveal on enter viewport */
        const reveal = document.querySelectorAll('.row, .sys-list li, .steps li, .section-head');
        if ('IntersectionObserver' in window) {
            const io = new IntersectionObserver((entries) => {
                entries.forEach(en => {
                    if (en.isIntersecting) {
                        en.target.classList.add('is-in');
                        io.unobserve(en.target);
                    }
                });
            }, { threshold: 0.12 });
            reveal.forEach(el => { el.classList.add('will-in'); io.observe(el); });
        }

        /* Reviews */
        const rvGrid    = document.getElementById('rvGrid');
        const rvEmpty   = document.getElementById('rvEmpty');
        const rvCount   = document.getElementById('rvCount');
        const rvForm    = document.getElementById('reviewForm');
        const rvStars   = document.querySelectorAll('.rv-star');
        const rvRating  = document.getElementById('rvRating');
        const rvBody    = document.getElementById('rv-body');
        const rvCharCnt = document.getElementById('rvCharCount');
        const rvMsg     = document.getElementById('rvFormMsg');

        if (rvStars.length) {
            rvStars.forEach(star => {
                star.addEventListener('click', () => {
                    const val = parseInt(star.dataset.val, 10);
                    rvRating.value = val;
                    rvStars.forEach(s => s.classList.toggle('active', parseInt(s.dataset.val, 10) <= val));
                });
                star.addEventListener('mouseenter', () => {
                    const val = parseInt(star.dataset.val, 10);
                    rvStars.forEach(s => s.classList.toggle('hover', parseInt(s.dataset.val, 10) <= val));
                });
            });
            document.getElementById('rvStars')?.addEventListener('mouseleave', () => {
                rvStars.forEach(s => s.classList.remove('hover'));
            });
        }

        rvBody?.addEventListener('input', () => {
            if (rvCharCnt) rvCharCnt.textContent = rvBody.value.length;
        });

        function escHtml(str) {
            return String(str)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;');
        }

        function renderCard(rv) {
            const stars = '★'.repeat(rv.rating) + '☆'.repeat(5 - rv.rating);
            const date  = new Date(rv.created_at).toLocaleDateString('en-GB', {
                day: 'numeric', month: 'short', year: 'numeric'
            });
            const platClass = rv.platform === 'Bedrock' ? 'rv-card__plat--bedrock' : 'rv-card__plat--java';
            const card = document.createElement('article');
            card.className = 'rv-card';
            card.dataset.id = rv.id;
            card.innerHTML = `
                <div class="rv-card__top">
                    <div class="rv-card__avatar">${escHtml(rv.name.slice(0, 2).toUpperCase())}</div>
                    <div class="rv-card__meta">
                        <span class="rv-card__name">${escHtml(rv.name)}</span>
                        <span class="rv-card__plat ${platClass} mono">${escHtml(rv.platform)}</span>
                    </div>
                    <span class="rv-card__stars">${stars}</span>
                </div>
                <p class="rv-card__body">${escHtml(rv.body)}</p>
                <span class="rv-card__date mono">${date}</span>`;
            return card;
        }

        let knownIds = new Set();

        async function loadReviews() {
            try {
                const res  = await fetch('/reviews');
                const data = await res.json();
                if (!rvGrid) return;

                data.filter(r => !knownIds.has(r.id)).forEach(rv => {
                    knownIds.add(rv.id);
                    const card = renderCard(rv);
                    if (rvEmpty && !rvEmpty.hidden) rvEmpty.hidden = true;
                    rvGrid.insertBefore(card, rvGrid.firstChild);
                });

                if (rvCount) {
                    rvCount.textContent = data.length + ' review' + (data.length !== 1 ? 's' : '');
                }
            } catch (e) { /* offline ok */ }
        }

        function showFormMsg(msg, type) {
            if (!rvMsg) return;
            rvMsg.textContent = msg;
            rvMsg.className = 'rv-form-msg rv-form-msg--' + type;
            rvMsg.hidden = false;
            setTimeout(() => { rvMsg.hidden = true; }, 5000);
        }

        rvForm?.addEventListener('submit', async e => {
            e.preventDefault();
            const submitBtn = rvForm.querySelector('.rv-submit');
            const textEl    = rvForm.querySelector('.rv-submit__text');
            const loadEl    = rvForm.querySelector('.rv-submit__loading');

            submitBtn.disabled = true;
            textEl.hidden = true;
            loadEl.hidden = false;
            rvMsg.hidden = true;

            const fd = new FormData(rvForm);
            try {
                const res = await fetch('/reviews', {
                    method: 'POST',
                    headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': fd.get('_token') },
                    body: fd,
                });
                const json = await res.json();
                if (res.ok) {
                    knownIds.add(json.id);
                    const card = renderCard(json);
                    if (rvEmpty) rvEmpty.hidden = true;
                    rvGrid.insertBefore(card, rvGrid.firstChild);
                    card.classList.add('rv-card--new');
                    if (rvCount) {
                        const cur = parseInt(rvCount.textContent, 10) || 0;
                        rvCount.textContent = (cur + 1) + ' review' + (cur + 1 !== 1 ? 's' : '');
                    }
                    showFormMsg('Thanks — your review is live.', 'success');
                    rvForm.reset();
                    rvRating.value = 5;
                    rvStars.forEach(s => s.classList.add('active'));
                    if (rvCharCnt) rvCharCnt.textContent = '0';
                } else {
                    const errs = json.errors
                        ? Object.values(json.errors).flat().join(' · ')
                        : 'Submission failed.';
                    showFormMsg(errs, 'error');
                }
            } catch {
                showFormMsg('Could not reach the server. Try again.', 'error');
            } finally {
                submitBtn.disabled = false;
                textEl.hidden = false;
                loadEl.hidden = true;
            }
        });

        loadReviews();
        setInterval(loadReviews, 60000);
    })();
    </script>
</body>
</html>
