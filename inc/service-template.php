<?php
/* Service landing page template. Each service folder sets $slug, then requires this file. */
require __DIR__ . '/data.php';
if (!isset($slug, $services[$slug])) { http_response_code(404); exit('Not found'); }
$s   = $services[$slug];
$url = SITE_URL . $slug . '/';
$plain = fn($h) => html_entity_decode(strip_tags($h), ENT_QUOTES, 'UTF-8');

/* Structured data: Service + Breadcrumbs + FAQ */
$ld = [
  '@context' => 'https://schema.org',
  '@graph' => [
    [
      '@type' => 'Service', '@id' => $url . '#service', 'name' => $plain($s['h1']), 'description' => $plain($s['desc']),
      'url' => $url, 'serviceType' => $plain($s['nav']),
      'provider' => ['@type' => 'Person', '@id' => SITE_URL . '#person', 'name' => 'Shahrukh Chudhary', 'url' => SITE_URL],
      'areaServed' => array_merge(array_map(fn($c) => ['@type' => 'Country', 'name' => $c], ['Spain', 'Denmark', 'Sweden', 'Pakistan']), [['@type' => 'Place', 'name' => 'Europe']]),
    ],
    [
      '@type' => 'BreadcrumbList', 'itemListElement' => [
        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => SITE_URL],
        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Services', 'item' => SITE_URL . '#services'],
        ['@type' => 'ListItem', 'position' => 3, 'name' => $plain($s['nav']), 'item' => $url],
      ],
    ],
    [
      '@type' => 'FAQPage', 'mainEntity' => array_map(fn($q) => [
        '@type' => 'Question', 'name' => $q[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $q[1]],
      ], $s['faq']),
    ],
  ],
];
?><!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $s['title'] ?></title>
<meta name="description" content="<?= $s['desc'] ?>">
<meta name="author" content="Shahrukh Chudhary">
<meta name="robots" content="index, follow, max-image-preview:large">
<link rel="canonical" href="<?= e($url) ?>">
<meta name="theme-color" content="#0E1116">
<link rel="icon" href="/favicon.svg" type="image/svg+xml">
<link rel="icon" href="/favicon-32.png" sizes="32x32" type="image/png">
<link rel="apple-touch-icon" href="/apple-touch-icon.png">
<meta property="og:type" content="website">
<meta property="og:site_name" content="shahrukhdev.com">
<meta property="og:title" content="<?= $s['title'] ?>">
<meta property="og:description" content="<?= $s['desc'] ?>">
<meta property="og:url" content="<?= e($url) ?>">
<meta property="og:image" content="<?= SITE_URL ?>og-image.png">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:locale" content="en_US">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?= $s['title'] ?>">
<meta name="twitter:description" content="<?= $s['desc'] ?>">
<meta name="twitter:image" content="<?= SITE_URL ?>og-image.png">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
<script type="application/ld+json"><?= json_encode($ld, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>
<script>document.documentElement.classList.add('js')</script>
<style>
:root{--dark:#0E1116;--card:#161B22;--line:#262D36;--light:#E8ECF1;--muted:#A9B2BF;--accent:#C6F432}
*{box-sizing:border-box}
body{margin:0;background:var(--dark);color:var(--light);font-family:Inter,system-ui,sans-serif;-webkit-font-smoothing:antialiased;line-height:1.6;overflow-x:hidden}
a{color:inherit;text-decoration:none}
h1,h2,h3,.logo,.res{font-family:'Space Grotesk',sans-serif}
.wrap{max-width:1200px;margin:0 auto;padding:0 28px}
#progress{position:fixed;top:0;left:0;height:3px;width:100%;background:var(--accent);transform-origin:0 50%;transform:scaleX(0);z-index:60}
header{position:sticky;top:0;z-index:50;background:rgba(14,17,22,.85);backdrop-filter:blur(10px);border-bottom:1px solid var(--line)}
header .wrap{display:flex;align-items:center;justify-content:space-between;gap:20px;padding-top:18px;padding-bottom:18px}
.logo{font-weight:700;font-size:21px}.logo span{color:var(--accent)}
header nav{display:flex;gap:26px;font-size:15px;color:var(--muted)}
header nav a:hover{color:var(--light)}
.btn{display:inline-flex;align-items:center;gap:8px;min-height:48px;padding:14px 26px;border-radius:999px;font-weight:600;font-size:15px;border:1px solid #3A424D;transition:background .3s,color .3s,border-color .3s,transform .3s}
.btn:hover{border-color:var(--accent);color:var(--accent)}
.btn-accent{background:var(--accent);border-color:var(--accent);color:var(--dark)}
.btn-accent:hover{background:#fff;border-color:#fff;color:var(--dark);transform:translateY(-2px)}
.crumbs{font-size:14px;color:var(--muted);margin:0 0 28px}
.crumbs ol{list-style:none;margin:0;padding:0;display:flex;flex-wrap:wrap;gap:8px}
.crumbs li+li::before{content:"/";margin-right:8px;opacity:.5}
.crumbs a:hover{color:var(--accent)}
.hero{position:relative;padding:72px 0 96px;overflow:hidden}
.orb{position:absolute;border-radius:50%;filter:blur(90px);pointer-events:none}
.orb.o1{width:520px;height:520px;background:#C6F432;opacity:.22;top:-25%;right:-10%;animation:fl 14s ease-in-out infinite}
.orb.o2{width:420px;height:420px;background:#5B8CFF;opacity:.25;bottom:-30%;left:-12%;animation:fl 18s ease-in-out infinite reverse}
@keyframes fl{50%{transform:translate(-50px,40px) scale(1.1)}}
.hero .wrap{position:relative}
.kicker{display:inline-block;font-size:14px;font-weight:600;letter-spacing:.4px;color:var(--muted);border:1px solid var(--line);border-radius:999px;padding:8px 16px;margin:0 0 24px}
.hero h1{margin:0;font-size:clamp(42px,7vw,96px);line-height:.98;letter-spacing:-.045em;max-width:1000px}
.hero h1 .w{display:inline-block;overflow:hidden;vertical-align:top;padding-bottom:.06em}
.hero h1 .w>span{display:inline-block}
.hero .intro{margin:28px 0 0;font-size:clamp(17px,1.6vw,21px);color:#D3D9E0;max-width:760px}
.hero .actions{margin-top:36px;display:flex;flex-wrap:wrap;gap:12px}
section{padding:96px 0}
.eyebrow{margin:0 0 14px;font-size:13px;font-weight:600;letter-spacing:3px;text-transform:uppercase;color:var(--accent)}
h2{margin:0 0 40px;font-size:clamp(32px,4.6vw,60px);letter-spacing:-.035em;line-height:1.05}
.grid{display:grid;gap:14px;grid-template-columns:repeat(auto-fit,minmax(min(100%,300px),1fr))}
.card{background:var(--card);border:1px solid var(--line);border-radius:22px;padding:28px;position:relative;overflow:hidden;transition:border-color .3s,transform .3s}
.card:hover{border-color:var(--accent);transform:translateY(-4px)}
.card::after{content:"";position:absolute;inset:0;pointer-events:none;opacity:0;transition:opacity .4s;background:radial-gradient(320px circle at var(--mx,50%) var(--my,50%),rgba(198,244,50,.14),transparent 60%)}
.card:hover::after{opacity:1}
.card .num{font-family:'Space Grotesk',sans-serif;font-size:14px;color:var(--accent)}
.card h3{margin:10px 0 8px;font-size:21px;letter-spacing:-.01em}
.card p{margin:0;color:var(--muted);font-size:15.5px}
.proof{display:grid;gap:14px;grid-template-columns:repeat(auto-fit,minmax(min(100%,420px),1fr))}
.proof .card{padding:34px}
.res{font-size:clamp(34px,4vw,52px);font-weight:700;letter-spacing:-.04em;line-height:1;color:var(--accent);margin-bottom:14px}
.chips{display:flex;flex-wrap:wrap;gap:8px}
.chips span,.chips a{font-size:14px;border:1px solid var(--line);border-radius:999px;padding:8px 14px;transition:background .25s,color .25s,border-color .25s}
.chips span:hover,.chips a:hover{background:var(--accent);color:var(--dark);border-color:var(--accent)}
.sites{margin-top:28px}
.sites h3{font-size:16px;margin:0 0 12px;font-family:Inter,sans-serif;color:var(--muted);font-weight:600}
.steps{display:grid;gap:28px;grid-template-columns:repeat(auto-fit,minmax(min(100%,230px),1fr))}
.step{border-top:2px solid var(--line);padding-top:18px}
.step:first-child{border-color:var(--accent)}
.step h3{margin:0 0 8px;font-size:20px}
.step p{margin:0;color:var(--muted);font-size:15.5px}
.faq details{border-bottom:1px solid var(--line)}
.faq details:first-child{border-top:1px solid var(--line)}
.faq summary{list-style:none;cursor:pointer;display:flex;justify-content:space-between;align-items:center;gap:20px;padding:24px 0;font-family:'Space Grotesk',sans-serif;font-size:clamp(18px,2vw,23px);font-weight:600}
.faq summary::-webkit-details-marker{display:none}
.faq summary i{flex:none;width:36px;height:36px;border-radius:50%;border:1px solid var(--line);display:flex;align-items:center;justify-content:center;font-style:normal;transition:transform .35s,background .3s,color .3s}
.faq details[open] summary i{transform:rotate(45deg);background:var(--accent);color:var(--dark);border-color:var(--accent)}
.faq details p{margin:0 0 24px;color:#D3D9E0;max-width:820px;font-size:17px}
.more{display:grid;gap:12px;grid-template-columns:repeat(auto-fit,minmax(min(100%,250px),1fr))}
.more a{display:flex;justify-content:space-between;align-items:center;gap:12px;padding:22px 24px;border:1px solid var(--line);border-radius:18px;font-weight:600;transition:border-color .3s,color .3s,padding .3s}
.more a:hover{border-color:var(--accent);color:var(--accent);padding-left:30px}
.cta{text-align:center;border-top:1px solid var(--line)}
.cta h2{font-size:clamp(40px,7vw,96px);margin-bottom:20px}
.cta h2 span{color:var(--accent)}
.cta p{color:var(--muted);font-size:18px;margin:0 auto 32px;max-width:560px}
.cta .actions{display:flex;flex-wrap:wrap;gap:12px;justify-content:center}
footer{border-top:1px solid var(--line)}
footer .wrap{display:flex;flex-wrap:wrap;justify-content:space-between;gap:16px;padding-top:28px;padding-bottom:28px;font-size:14px;color:#8B95A3}
footer nav{display:flex;flex-wrap:wrap;gap:16px}
footer a:hover{color:var(--accent)}
.fab{position:fixed;right:20px;bottom:20px;z-index:56;display:flex;flex-direction:column;gap:12px}
.fab a{position:relative;width:56px;height:56px;border-radius:50%;display:flex;align-items:center;justify-content:center;box-shadow:0 10px 28px -8px rgba(0,0,0,.55);transition:transform .3s;animation:fabIn .6s cubic-bezier(.3,1.6,.5,1) both}
.fab a:hover{transform:scale(1.1)}
.fab .wa{background:#25D366;animation-delay:.6s}
.fab .wa::before{content:"";position:absolute;inset:0;border-radius:50%;border:2px solid #25D366;animation:waPulse 2s ease-out infinite}
.fab .em{background:#C6F432;animation-delay:.75s}
.fab svg{width:27px;height:27px}.fab .wa svg{fill:#fff}.fab .em svg{fill:none;stroke:#0E1116;stroke-width:2}
.fab .tip{position:absolute;right:68px;top:50%;transform:translate(8px,-50%);white-space:nowrap;background:#0E1116;color:#E8ECF1;border:1px solid #262D36;font:600 13px Inter,sans-serif;padding:8px 12px;border-radius:10px;opacity:0;pointer-events:none;transition:opacity .25s,transform .25s}
.fab a:hover .tip{opacity:1;transform:translate(0,-50%)}
@keyframes fabIn{from{transform:scale(0) rotate(-90deg);opacity:0}}
@keyframes waPulse{0%{transform:scale(1);opacity:.8}100%{transform:scale(1.7);opacity:0}}
html.js .rv{opacity:0;transform:translateY(40px)}
@media (max-width:820px){header nav{display:none}}
@media (prefers-reduced-motion:reduce){html.js .rv{opacity:1;transform:none}.orb,.fab a,.fab .wa::before{animation:none}}
</style>
</head>
<body>
<div id="progress"></div>

<header>
  <div class="wrap">
    <a href="/" class="logo">shahrukh<span>.dev</span></a>
    <nav aria-label="Main">
      <a href="/#services">Services</a>
      <a href="/#work">Work</a>
      <a href="/#projects">Projects</a>
      <a href="/cv.php">CV</a>
    </nav>
    <a href="#contact" class="btn btn-accent">Get a quote</a>
  </div>
</header>

<main>
  <section class="hero">
    <div class="orb o1" aria-hidden="true"></div><div class="orb o2" aria-hidden="true"></div>
    <div class="wrap">
      <nav class="crumbs" aria-label="Breadcrumb"><ol><li><a href="/">Home</a></li><li><a href="/#services">Services</a></li><li aria-current="page"><?= $s['nav'] ?></li></ol></nav>
      <p class="kicker rv"><?= $s['kicker'] ?></p>
      <h1 class="split"><?= $s['h1'] ?></h1>
      <p class="intro rv"><?= e($s['intro']) ?></p>
      <div class="actions rv">
        <a href="<?= e(wa_link('Hi Shahrukh, I found your ' . $plain($s['nav']) . ' page and would like a quote.')) ?>" target="_blank" rel="noopener" class="btn btn-accent">Get a quote on WhatsApp ↗</a>
        <a href="mailto:<?= EMAIL ?>?subject=<?= rawurlencode($plain($s['nav']) . ' enquiry') ?>" class="btn">Email me</a>
      </div>
    </div>
  </section>

  <section>
    <div class="wrap">
      <p class="eyebrow">What I deliver</p>
      <h2 class="rv">Everything you need, built properly</h2>
      <div class="grid">
        <?php foreach ($s['deliver'] as $i => $d): ?>
        <div class="card rv"><div class="num"><?= sprintf('%02d', $i + 1) ?></div><h3><?= $d[0] ?></h3><p><?= $d[1] ?></p></div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <section>
    <div class="wrap">
      <p class="eyebrow">Proof</p>
      <h2 class="rv">Real projects, real results</h2>
      <div class="proof">
        <?php foreach ($s['proof'] as $p): ?>
        <article class="card rv"><div class="res"><?= $p[0] ?></div><h3><?= $p[1] ?></h3><p><?= $p[2] ?></p></article>
        <?php endforeach; ?>
      </div>
      <?php if ($s['sites']): ?>
      <div class="sites rv">
        <h3>Related client sites I build &amp; manage</h3>
        <div class="chips"><?php foreach ($s['sites'] as $site): ?><a href="https://<?= e($site) ?>" target="_blank" rel="noopener"><?= e($site) ?> ↗</a><?php endforeach; ?></div>
      </div>
      <?php endif; ?>
    </div>
  </section>

  <section>
    <div class="wrap">
      <p class="eyebrow">Tools &amp; tech</p>
      <h2 class="rv">The stack I use</h2>
      <div class="chips rv"><?php foreach ($s['stack'] as $t): ?><span><?= e($t) ?></span><?php endforeach; ?></div>
    </div>
  </section>

  <section>
    <div class="wrap">
      <p class="eyebrow">How it works</p>
      <h2 class="rv">From first message to launch</h2>
      <div class="steps">
        <?php foreach ($process as $i => $st): ?>
        <div class="step rv"><h3><?= sprintf('%02d', $i + 1) ?> <?= e($st[0]) ?></h3><p><?= e($st[1]) ?></p></div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <section class="faq">
    <div class="wrap">
      <p class="eyebrow">FAQ</p>
      <h2 class="rv">Questions clients ask</h2>
      <div class="rv">
        <?php foreach ($s['faq'] as $i => $q): ?>
        <details<?= $i === 0 ? ' open' : '' ?>><summary><?= e($q[0]) ?><i aria-hidden="true">+</i></summary><p><?= e($q[1]) ?></p></details>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <section>
    <div class="wrap">
      <p class="eyebrow">More services</p>
      <h2 class="rv">What else I can help with</h2>
      <div class="more rv">
        <?php foreach ($services as $k => $o): if ($k === $slug) continue; ?>
        <a href="/<?= $k ?>/"><?= $o['nav'] ?> <span aria-hidden="true">→</span></a>
        <?php endforeach; ?>
        <a href="/#work">See all client work <span aria-hidden="true">→</span></a>
      </div>
    </div>
  </section>

  <section class="cta" id="contact">
    <div class="wrap">
      <h2 class="rv">Let's <span>talk.</span></h2>
      <p class="rv">Tell me about your project. I usually reply within a few hours.</p>
      <div class="actions rv">
        <a href="<?= e(wa_link('Hi Shahrukh, I found your ' . $plain($s['nav']) . ' page and would like a quote.')) ?>" target="_blank" rel="noopener" class="btn btn-accent">WhatsApp +92 323 670 9920 ↗</a>
        <a href="mailto:<?= EMAIL ?>?subject=<?= rawurlencode($plain($s['nav']) . ' enquiry') ?>" class="btn"><?= EMAIL ?></a>
      </div>
    </div>
  </section>
</main>

<footer>
  <div class="wrap">
    <span>&copy; <?= date('Y') ?> Shahrukh Chudhary · Shahkot, Punjab, Pakistan</span>
    <nav aria-label="Services">
      <?php foreach ($services as $k => $o): ?><a href="/<?= $k ?>/"><?= $o['nav'] ?></a><?php endforeach; ?>
    </nav>
  </div>
</footer>

<div class="fab">
  <a class="wa" href="<?= e(wa_link()) ?>" target="_blank" rel="noopener" aria-label="Chat on WhatsApp"><span class="tip">Chat on WhatsApp</span><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M17.5 14.4c-.3-.1-1.8-.9-2-1-.3-.1-.5-.1-.7.1-.2.3-.8 1-.9 1.2-.2.2-.3.2-.6.1-.3-.1-1.3-.5-2.4-1.5-.9-.8-1.5-1.8-1.7-2.1-.2-.3 0-.5.1-.6l.4-.5c.1-.2.2-.3.3-.5.1-.2 0-.4 0-.5l-.9-2.2c-.2-.6-.5-.5-.7-.5h-.6c-.2 0-.5.1-.8.4-.3.3-1 1-1 2.5s1.1 2.9 1.2 3.1c.1.2 2.1 3.2 5.1 4.5.7.3 1.3.5 1.7.6.7.2 1.4.2 1.9.1.6-.1 1.8-.7 2-1.4.2-.7.2-1.3.2-1.4-.1-.1-.3-.2-.6-.3zM12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2zm0 18.2c-1.5 0-3-.4-4.3-1.2l-.3-.2-3 .8.8-2.9-.2-.3A8.2 8.2 0 1 1 12 20.2z"/></svg></a>
  <a class="em" href="mailto:<?= EMAIL ?>?subject=<?= rawurlencode('Project enquiry from shahrukhdev.com') ?>" aria-label="Send me an email"><span class="tip">Email me</span><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="2.5" y="4.5" width="19" height="15" rx="2.5"/><path d="m3 6.5 9 6.5 9-6.5"/></svg></a>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js" defer></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js" defer></script>
<script>
window.addEventListener('DOMContentLoaded', function () {
  const show = () => document.querySelectorAll('.rv').forEach(e => { e.style.opacity = 1; e.style.transform = 'none'; });
  if (!window.gsap || !window.ScrollTrigger || window.matchMedia('(prefers-reduced-motion: reduce)').matches) { show(); return; }
  gsap.registerPlugin(ScrollTrigger);
  /* Headline words rise */
  const h = document.querySelector('.split');
  const words = h.textContent.trim().split(/\s+/);
  h.innerHTML = words.map(w => '<span class="w"><span>' + w.replace(/&/g, '&amp;').replace(/</g, '&lt;') + '</span></span>').join(' ');
  gsap.from('.split .w > span', { yPercent: 110, duration: 1, stagger: .06, ease: 'power4.out', delay: .1 });
  gsap.to('#progress', { scaleX: 1, ease: 'none', scrollTrigger: { start: 0, end: 'max', scrub: true } });
  gsap.utils.toArray('.rv').forEach((el, i) => gsap.to(el, { opacity: 1, y: 0, duration: .9, ease: 'power3.out', delay: el.closest('.hero') ? .4 : 0, scrollTrigger: { trigger: el, start: 'top 90%' } }));
  gsap.utils.toArray('.chips').forEach(c => gsap.from(c.children, { opacity: 0, y: 14, scale: .85, duration: .45, stagger: .03, ease: 'back.out(2)', scrollTrigger: { trigger: c, start: 'top 90%' } }));
  if (window.matchMedia('(hover: hover)').matches) {
    document.querySelectorAll('.card').forEach(c => c.addEventListener('mousemove', e => {
      const r = c.getBoundingClientRect(); c.style.setProperty('--mx', (e.clientX - r.left) + 'px'); c.style.setProperty('--my', (e.clientY - r.top) + 'px');
    }));
  }
});
</script>
</body>
</html>
