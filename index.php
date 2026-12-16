<?php require __DIR__ . '/inc/data.php';
function shot($d,$w=1280){ $h=function_exists('idn_to_ascii') ? (idn_to_ascii($d, IDNA_DEFAULT, INTL_IDNA_VARIANT_UTS46) ?: $d) : $d; return 'https://s0.wp.com/mshots/v1/'.rawurlencode('https://'.$h.'/').'?w='.$w.'&h='.round($w*0.625); }
?><!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Shahrukh Chudhary | Custom Website &amp; WordPress Developer</title>
<meta name="description" content="Custom website &amp; WordPress developer with 5+ years and 40+ live client sites. WooCommerce stores, real estate portals, Hostaway integration &amp; AI automation.">
<meta name="author" content="Shahrukh Chudhary">
<meta name="robots" content="index, follow, max-image-preview:large">
<link rel="canonical" href="https://shahrukhdev.com/">
<meta name="theme-color" content="#0E1116">
<link rel="icon" href="favicon.svg" type="image/svg+xml">
<link rel="icon" href="favicon-32.png" sizes="32x32" type="image/png">
<link rel="apple-touch-icon" href="apple-touch-icon.png">
<!-- Social sharing (WhatsApp, Facebook, LinkedIn, X) -->
<meta property="og:type" content="website">
<meta property="og:site_name" content="shahrukhdev.com">
<meta property="og:title" content="Shahrukh Chudhary | Custom Website &amp; WordPress Developer">
<meta property="og:description" content="Custom website &amp; WordPress developer with 5+ years and 40+ live client sites. WooCommerce stores, real estate portals, Hostaway integration &amp; AI automation.">
<meta property="og:url" content="https://shahrukhdev.com/">
<meta property="og:image" content="https://shahrukhdev.com/og-image.png">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:image:alt" content="Shahrukh Chudhary, Custom Website &amp; WordPress Developer">
<meta property="og:locale" content="en_US">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="Shahrukh Chudhary | Custom Website &amp; WordPress Developer">
<meta name="twitter:description" content="Custom website &amp; WordPress developer with 5+ years and 40+ live client sites. WooCommerce stores, real estate portals, Hostaway integration &amp; AI automation.">
<meta name="twitter:image" content="https://shahrukhdev.com/og-image.png">
<script type="application/ld+json">
{
 "@context": "https://schema.org",
 "@graph": [
  {
   "@type": "Person",
   "@id": "https://shahrukhdev.com/#person",
   "name": "Shahrukh Chudhary",
   "jobTitle": "Custom Website & WordPress Developer",
   "url": "https://shahrukhdev.com/",
   "image": "https://shahrukhdev.com/og-image.png",
   "email": "mailto:shahrukhchudhary121@gmail.com",
   "telephone": "+923236709920",
   "address": {
    "@type": "PostalAddress",
    "addressLocality": "Shahkot",
    "addressRegion": "Punjab",
    "addressCountry": "PK"
   },
   "alumniOf": {
    "@type": "CollegeOrUniversity",
    "name": "Ripah College, Shahkot"
   },
   "knowsAbout": [
    "Custom website development",
    "WordPress",
    "WooCommerce",
    "PHP",
    "MySQL",
    "JavaScript",
    "Real estate portals",
    "Hostaway API",
    "Vacation rental websites",
    "AI automation",
    "OpenAI API",
    "Make",
    "Zapier",
    "n8n",
    "Web hosting",
    "Technical SEO"
   ],
   "knowsLanguage": "en"
  },
  {
   "@type": "ProfessionalService",
   "@id": "https://shahrukhdev.com/#service",
   "name": "Shahrukh Chudhary – Custom Website & WordPress Development",
   "url": "https://shahrukhdev.com/",
   "image": "https://shahrukhdev.com/og-image.png",
   "telephone": "+923236709920",
   "email": "shahrukhchudhary121@gmail.com",
   "founder": {
    "@id": "https://shahrukhdev.com/#person"
   },
   "address": {
    "@type": "PostalAddress",
    "addressLocality": "Shahkot",
    "addressRegion": "Punjab",
    "addressCountry": "PK"
   },
   "areaServed": [
    {
     "@type": "Country",
     "name": "Spain"
    },
    {
     "@type": "Country",
     "name": "Denmark"
    },
    {
     "@type": "Country",
     "name": "Sweden"
    },
    {
     "@type": "Country",
     "name": "Pakistan"
    },
    {
     "@type": "Place",
     "name": "Europe"
    }
   ],
   "hasOfferCatalog": {
    "@type": "OfferCatalog",
    "name": "Web development services",
    "itemListElement": [
     {
      "@type": "Offer",
      "itemOffered": {
       "@type": "Service",
       "name": "Custom website & web app development",
       "description": "Hand-coded websites and web applications in PHP, MySQL, HTML, CSS and JavaScript."
      }
     },
     {
      "@type": "Offer",
      "itemOffered": {
       "@type": "Service",
       "name": "WooCommerce & multi-vendor marketplaces",
       "description": "Online stores and marketplaces with Stripe, PayPal and JazzCash payments."
      }
     },
     {
      "@type": "Offer",
      "itemOffered": {
       "@type": "Service",
       "name": "Real estate portal development",
       "description": "Property search, Google Maps, ACF listings and CRM lead routing."
      }
     },
     {
      "@type": "Offer",
      "itemOffered": {
       "@type": "Service",
       "name": "Hostaway integration",
       "description": "Live booking calendars and availability synced with Airbnb, Booking.com and VRBO."
      }
     },
     {
      "@type": "Offer",
      "itemOffered": {
       "@type": "Service",
       "name": "AI automation",
       "description": "OpenAI, Make, Zapier and n8n workflows and AI chatbots."
      }
     },
     {
      "@type": "Offer",
      "itemOffered": {
       "@type": "Service",
       "name": "Hosting, maintenance & SEO retainers",
       "description": "Hosting, security, speed, SEO and content updates on monthly retainer."
      }
     }
    ]
   }
  },
  {
   "@type": "WebSite",
   "@id": "https://shahrukhdev.com/#website",
   "url": "https://shahrukhdev.com/",
   "name": "shahrukhdev.com",
   "publisher": {
    "@id": "https://shahrukhdev.com/#person"
   },
   "inLanguage": "en"
  }
 ]
}
</script>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
<script>document.documentElement.classList.add('js')</script>
<style>
:root{--dark:#0E1116;--card:#161B22;--line:#262D36;--light:#E8ECF1;--muted:#A9B2BF;--accent:#C6F432;--ink-line:rgba(14,17,22,.14)}
*{box-sizing:border-box}
html.lenis,html.lenis body{height:auto}
.lenis.lenis-smooth{scroll-behavior:auto!important}
body{margin:0;background:var(--dark);color:var(--light);font-family:Inter,system-ui,sans-serif;-webkit-font-smoothing:antialiased;transition:background-color .7s ease,color .7s ease;overflow-x:hidden}
a{color:inherit;text-decoration:none}
h1,h2,h3,.logo,.num,.big{font-family:'Space Grotesk',sans-serif}
.wrap{max-width:1280px;margin:0 auto;padding:0 32px}
section{position:relative}
.eyebrow{margin:0 0 16px;font-size:13px;font-weight:600;letter-spacing:3px;text-transform:uppercase;opacity:.7}
.h2{font-size:clamp(40px,6vw,88px);letter-spacing:-.04em;line-height:1;margin:0 0 64px}
.btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;min-height:48px;padding:16px 30px;border-radius:999px;font-weight:600;font-size:15px;border:1px solid currentColor;cursor:pointer;font-family:inherit;background:none;color:inherit}
.btn-accent{background:var(--accent);color:var(--dark);border-color:var(--accent)}

/* Loader, progress, cursor */
#loader{position:fixed;inset:0;z-index:100;background:var(--accent);color:var(--dark);display:flex;align-items:flex-end;justify-content:space-between;padding:32px}
#loader .big{font-size:clamp(80px,18vw,240px);font-weight:700;line-height:.8;letter-spacing:-6px}
#loader p{margin:0;font-weight:600}
html:not(.js) #loader{display:none}
#progress{position:fixed;top:0;left:0;height:3px;width:100%;background:var(--accent);transform-origin:0 50%;transform:scaleX(0);z-index:60}
#cursor{position:fixed;top:0;left:0;width:14px;height:14px;margin:-7px 0 0 -7px;border-radius:50%;background:#fff;mix-blend-mode:difference;pointer-events:none;z-index:99;transition:width .25s,height .25s,margin .25s}
#cursor.grow{width:64px;height:64px;margin:-32px 0 0 -32px}
@media (hover:none){#cursor{display:none}}

/* Header */
header{position:fixed;top:0;left:0;right:0;z-index:50;mix-blend-mode:difference;color:#fff}
header .wrap{display:flex;align-items:center;justify-content:space-between;gap:20px;padding-top:24px;padding-bottom:24px}
.logo{font-weight:700;font-size:22px;letter-spacing:-.5px}
nav{display:flex;gap:30px;font-size:15px}
nav a{position:relative}
nav a::after{content:"";position:absolute;left:0;bottom:-4px;height:1px;width:100%;background:currentColor;transform:scaleX(0);transform-origin:right;transition:transform .35s}
nav a:hover::after{transform:scaleX(1);transform-origin:left}

/* Hero */
.hero{min-height:100vh;display:flex;flex-direction:column;justify-content:flex-end;padding:140px 0 48px}
.badge{display:inline-flex;align-items:center;gap:10px;margin:0 0 28px;font-size:14px;color:var(--muted);border:1px solid var(--line);border-radius:999px;padding:8px 16px}
.badge i{width:8px;height:8px;border-radius:50%;background:var(--accent);box-shadow:0 0 0 0 rgba(198,244,50,.6);animation:pulse 2s infinite}
@keyframes pulse{70%{box-shadow:0 0 0 10px rgba(198,244,50,0)}100%{box-shadow:0 0 0 0 rgba(198,244,50,0)}}
.hero h1{margin:0;font-size:clamp(50px,10vw,160px);line-height:.92;letter-spacing:-.045em;font-weight:700}
.hero h1 .accent{color:var(--accent)}
.hero h1 .kicker{display:block;font-family:Inter,sans-serif;font-size:clamp(14px,1.3vw,17px);font-weight:600;letter-spacing:.5px;line-height:1.4;color:var(--muted);margin-bottom:22px}
.roles{margin:28px 0 0;font-size:clamp(15px,1.4vw,18px);color:var(--muted);letter-spacing:.3px}
.hero-foot{margin-top:40px;display:flex;flex-wrap:wrap;gap:32px;justify-content:space-between;align-items:flex-end}
.hero-foot p{margin:0;max-width:540px;font-size:18px;line-height:1.6;color:var(--muted)}
.actions{display:flex;gap:12px;flex-wrap:wrap}
.w{display:inline-block;overflow:hidden;vertical-align:top;padding-bottom:.06em}
.w>span{display:inline-block}

/* Marquee */
.marquee{background:var(--accent);color:var(--dark);overflow:hidden;padding:26px 0;transform:rotate(-2deg) scale(1.04);margin:60px 0}
.marquee-track{display:flex;width:max-content;animation:marq 32s linear infinite}
.marquee span{font-family:'Space Grotesk',sans-serif;font-size:clamp(28px,4vw,52px);font-weight:700;white-space:nowrap;padding-right:48px}
.marquee span::after{content:"✦";padding-left:48px}
@keyframes marq{to{transform:translateX(-50%)}}

/* About + stats */
.intro{padding:120px 0}
.statement{font-family:'Space Grotesk',sans-serif;font-size:clamp(28px,4vw,56px);line-height:1.15;letter-spacing:-.02em;margin:0;max-width:1150px}
.statement .word{opacity:.15}
.stats{margin-top:96px;display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:24px;border-top:1px solid var(--line);padding-top:40px}
.stat .num{font-size:clamp(52px,6vw,88px);font-weight:700;letter-spacing:-.04em;line-height:1}
.stat p{margin:8px 0 0;color:var(--muted)}
.flags{margin-top:48px;display:flex;flex-wrap:wrap;gap:10px}
.flags span{border:1px solid var(--line);border-radius:999px;padding:10px 18px;font-size:15px}

/* Services stack */
.services{padding:120px 0}
.stack{display:flex;flex-direction:column;gap:32px}
.scard{position:sticky;min-height:360px;border-radius:32px;padding:48px;display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:32px;align-items:end;transform-origin:50% 0;will-change:transform}
.scard:nth-child(1){background:#161B22;color:var(--light);top:110px}
.scard:nth-child(2){background:#FFD43B;color:var(--dark);top:130px}
.scard:nth-child(3){background:#E8ECF1;color:var(--dark);top:150px}
.scard:nth-child(4){background:#5B8CFF;color:var(--dark);top:170px}
.scard:nth-child(5){background:#FF8A3D;color:var(--dark);top:190px}
.scard:nth-child(6){background:#1D232C;color:var(--light);top:210px}
.scard:nth-child(7){background:#C6F432;color:var(--dark);top:230px}
.scard .n{font-family:'Space Grotesk',sans-serif;font-size:clamp(80px,10vw,160px);font-weight:700;line-height:.8;letter-spacing:-.05em}
.scard h3{margin:0 0 12px;font-size:clamp(28px,3vw,44px);letter-spacing:-.02em}
.scard .more{display:inline-flex;align-items:center;gap:8px;margin-top:20px;font-weight:600;border-bottom:2px solid currentColor;padding-bottom:2px;transition:gap .3s}
.scard .more:hover{gap:14px}
.scard p{margin:0;font-size:18px;line-height:1.6;opacity:.85;max-width:480px}

/* Featured work (live screenshots) */
.work{padding:140px 0 80px}
.feat{display:grid;gap:28px;grid-template-columns:repeat(auto-fit,minmax(min(100%,520px),1fr))}
.fcard{display:flex;flex-direction:column;gap:18px}
.browser{border-radius:18px;overflow:hidden;background:#fff;box-shadow:0 30px 60px -30px rgba(14,17,22,.45);transition:transform .5s cubic-bezier(.2,.8,.2,1)}
.fcard:hover .browser{transform:translateY(-8px) rotate(-.6deg)}
.bar{display:flex;align-items:center;gap:6px;padding:12px 16px;background:#F3F5F8;border-bottom:1px solid #E1E5EA}
.bar i{width:10px;height:10px;border-radius:50%;background:#D0D5DC}
.bar span{margin-left:10px;font-size:12px;color:#4A5563;background:#fff;border-radius:6px;padding:4px 10px;flex:1;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.shot{position:relative;aspect-ratio:16/10;overflow:hidden;background:#DDE2E8}
.shot::before{content:attr(data-site);position:absolute;inset:0;display:flex;align-items:center;justify-content:center;font-family:'Space Grotesk',sans-serif;font-weight:700;font-size:22px;color:#4A5563;padding:20px;text-align:center}
.shot img{position:relative;width:100%;height:100%;object-fit:cover;object-position:top;display:block;transition:object-position 3s ease}
.fcard:hover .shot img{object-position:bottom}
.fmeta{display:flex;justify-content:space-between;gap:16px;flex-wrap:wrap;align-items:baseline}
.fmeta h3{margin:0;font-size:clamp(22px,2.2vw,30px);letter-spacing:-.02em;overflow-wrap:anywhere}
.fmeta span{font-size:14px;opacity:.65}

/* Portfolio list with hover preview */
.portfolio{padding:60px 0 140px}
.ptitle{display:flex;flex-wrap:wrap;justify-content:space-between;align-items:flex-end;gap:24px;margin-bottom:40px}
.ptitle .h2{margin:0}
.ptitle p{margin:0;max-width:420px;line-height:1.6;opacity:.75}
.filters{display:flex;flex-wrap:wrap;gap:10px;margin-bottom:32px}
.filters button{font:inherit;font-size:15px;min-height:44px;padding:10px 18px;border-radius:999px;border:1px solid var(--ink-line);background:transparent;color:inherit;cursor:pointer;transition:background .3s,color .3s}
.filters button sup{font-size:11px;margin-left:4px;opacity:.6}
.filters button[aria-pressed="true"]{background:var(--dark);color:var(--light);border-color:var(--dark)}
.plist{list-style:none;margin:0;padding:0;border-top:1px solid var(--ink-line)}
.plist li{border-bottom:1px solid var(--ink-line)}
.plist a{display:grid;grid-template-columns:56px minmax(0,1fr) auto 32px;gap:20px;align-items:center;padding:22px 12px;transition:background .3s,color .3s,padding .3s}
.plist a:hover{background:var(--dark);color:var(--light);padding-left:24px}
.plist .idx{font-size:14px;opacity:.5;font-variant-numeric:tabular-nums}
.plist .dom{font-family:'Space Grotesk',sans-serif;font-size:clamp(20px,2.6vw,34px);font-weight:600;letter-spacing:-.02em;overflow-wrap:anywhere}
.plist .cat{font-size:14px;opacity:.6;white-space:nowrap}
.plist .arr{font-size:20px;transition:transform .3s}
.plist a:hover .arr{transform:rotate(45deg)}
.plist .mthumb{display:none}
@media (hover:none){.plist a{grid-template-columns:96px minmax(0,1fr) 24px}.plist .idx,.plist .cat{display:none!important}}
#hover-preview{position:fixed;top:0;left:0;width:400px;aspect-ratio:16/10;border-radius:14px;overflow:hidden;pointer-events:none;z-index:70;background:#DDE2E8;box-shadow:0 30px 60px -20px rgba(0,0,0,.5);transform:scale(0);opacity:0}
#hover-preview img{width:100%;height:100%;object-fit:cover;object-position:top;display:block}
@media (hover:none){
  #hover-preview{display:none}
  .plist a{grid-template-columns:96px minmax(0,1fr) 24px}
  .plist .idx,.plist .cat{display:none}
  .plist .mthumb{display:block;width:96px;aspect-ratio:16/10;border-radius:8px;overflow:hidden;background:#DDE2E8}
  .plist .mthumb img{width:100%;height:100%;object-fit:cover;object-position:top}
}

/* Case studies */
.cases{padding:140px 0}
.cgrid{display:grid;gap:24px;grid-template-columns:repeat(auto-fit,minmax(min(100%,340px),1fr))}
.case{background:var(--card);border:1px solid var(--line);border-radius:28px;padding:40px;display:flex;flex-direction:column;gap:20px;transition:border-color .3s,transform .3s}
.case:hover{border-color:var(--accent);transform:translateY(-4px)}
.case .result{font-family:'Space Grotesk',sans-serif;font-size:clamp(40px,4vw,60px);font-weight:700;letter-spacing:-.04em;line-height:1;color:var(--accent)}
.case .result small{display:block;font-size:15px;font-family:Inter,sans-serif;font-weight:500;letter-spacing:0;color:var(--muted);margin-top:8px}
.case h3{margin:0;font-size:clamp(24px,2.2vw,30px);letter-spacing:-.02em}
.case p{margin:0;color:var(--muted);font-size:16px;line-height:1.6}
.tags{display:flex;flex-wrap:wrap;gap:8px;margin-top:auto}
.tag{font-size:13px;border:1px solid var(--line);border-radius:999px;padding:6px 12px;color:var(--muted)}
.case ul{margin:0;padding:0;list-style:none;display:flex;flex-direction:column;gap:10px}
.case li{padding-left:24px;position:relative;line-height:1.5;font-size:15px}
.case li::before{content:"";position:absolute;left:0;top:7px;width:10px;height:10px;border-radius:50%;background:var(--accent)}
.sub{margin:96px 0 32px;font-size:clamp(28px,3vw,40px);letter-spacing:-.02em}

/* Experience timeline */
.experience{padding:140px 0}
.timeline{position:relative;display:flex;flex-direction:column;gap:80px;padding-left:72px}
.timeline .rail{position:absolute;left:18px;top:0;bottom:0;width:2px;background:var(--ink-line)}
.timeline .fill{position:absolute;left:18px;top:0;bottom:0;width:2px;background:currentColor;transform-origin:top;transform:scaleY(0)}
.job{position:relative}
.job::before{content:"";position:absolute;left:-63px;top:12px;width:20px;height:20px;border-radius:50%;background:currentColor}
.job .where{font-size:14px;font-weight:600;letter-spacing:2px;text-transform:uppercase;opacity:.65;margin:0 0 8px}
.job h3{margin:0 0 20px;font-size:clamp(30px,3.6vw,52px);letter-spacing:-.03em;line-height:1.05}
.job ul{margin:0;padding:0;list-style:none;display:flex;flex-direction:column;gap:12px;max-width:860px}
.job li{padding-left:28px;position:relative;font-size:17px;line-height:1.6}
.job li::before{content:"→";position:absolute;left:0;font-weight:600}
.learn{display:flex;flex-wrap:wrap;gap:10px;margin-top:8px}
.learn span{border:1px solid var(--ink-line);border-radius:999px;padding:8px 16px;font-size:15px}

/* Skills */
.skills{padding:140px 0}
.sgrid{display:grid;gap:1px;grid-template-columns:repeat(auto-fit,minmax(min(100%,280px),1fr));background:var(--line);border:1px solid var(--line);border-radius:28px;overflow:hidden}
.sgroup{background:var(--dark);padding:32px;transition:background .3s}
.sgroup:hover{background:var(--card)}
.sgroup h3{margin:0 0 18px;font-size:20px;color:var(--accent)}
.sgroup ul{list-style:none;margin:0;padding:0;display:flex;flex-wrap:wrap;gap:8px}
.sgroup li{font-size:14px;border:1px solid var(--line);border-radius:999px;padding:6px 12px}

/* Contact */
.contact{padding:140px 0 60px;overflow:hidden}
.contact .big{font-size:clamp(64px,15vw,240px);font-weight:700;line-height:.85;letter-spacing:-.05em;margin:0 0 72px;white-space:nowrap}
.contact .big span{color:var(--accent)}
.contact-grid{display:flex;flex-wrap:wrap;gap:56px}
.contact-info{flex:1 1 320px;display:flex;flex-direction:column;gap:16px;font-size:18px}
.contact-info a{border-bottom:1px solid var(--line);padding-bottom:16px;display:flex;justify-content:space-between;gap:12px;transition:color .3s,padding .3s;overflow-wrap:anywhere}
.contact-info a:hover{color:var(--accent);padding-left:10px}
.contact-info .loc{color:var(--muted);font-size:15px;line-height:1.6}
form{flex:999 1 480px;min-width:0;display:flex;flex-direction:column;gap:20px}
.row{display:flex;flex-wrap:wrap;gap:20px}
.row label{flex:1 1 200px}
label{display:flex;flex-direction:column;gap:8px;font-size:14px;color:var(--muted)}
input,select,textarea{font:inherit;font-size:17px;background:transparent;border:0;border-bottom:1px solid var(--line);padding:12px 0;color:var(--light);outline:none;border-radius:0;transition:border-color .3s}
select option{background:var(--dark)}
input:focus,select:focus,textarea:focus{border-color:var(--accent)}
textarea{resize:vertical}
form .btn{align-self:flex-start;margin-top:8px}
form .btn:disabled{opacity:.6;cursor:wait}
#form-status{margin:0;font-size:14px;min-height:20px}
#form-status.ok{color:var(--accent)}#form-status.err{color:#FF8A8A}
footer{border-top:1px solid var(--line);margin-top:96px}
footer .wrap{display:flex;flex-wrap:wrap;justify-content:space-between;gap:12px;padding-top:28px;padding-bottom:28px;font-size:14px;color:#8B95A3}

/* FAQ */
.faq{padding:120px 0}
.faq-list details{border-bottom:1px solid var(--line)}
.faq-list details:first-child{border-top:1px solid var(--line)}
.faq-list summary{list-style:none;cursor:pointer;display:flex;justify-content:space-between;align-items:center;gap:20px;padding:26px 0;font-family:'Space Grotesk',sans-serif;font-size:clamp(19px,2.2vw,26px);font-weight:600;transition:color .3s}
.faq-list summary:hover{color:var(--accent)}
.faq-list summary::-webkit-details-marker{display:none}
.faq-list summary i{flex:none;width:40px;height:40px;border-radius:50%;border:1px solid var(--line);display:flex;align-items:center;justify-content:center;font-style:normal;font-size:20px;transition:transform .35s,background .3s,color .3s}
.faq-list details[open] summary i{transform:rotate(45deg);background:var(--accent);color:var(--dark);border-color:var(--accent)}
.faq-list details p{margin:0 0 26px;color:#D3D9E0;max-width:860px;font-size:18px;line-height:1.65}
.foot-nav{display:flex;flex-wrap:wrap;gap:16px}
.foot-nav a:hover{color:var(--accent)}
html.js .reveal{opacity:0;transform:translateY(50px)}

/* ===== Extra motion ===== */
.orbs{position:absolute;inset:0;overflow:hidden;pointer-events:none;z-index:0}
.orb{position:absolute;border-radius:50%;filter:blur(90px);will-change:transform}
.orb.o1{width:560px;height:560px;background:#C6F432;opacity:.28;top:-12%;right:-8%;animation:float1 14s ease-in-out infinite}
.orb.o2{width:460px;height:460px;background:#5B8CFF;opacity:.32;bottom:-10%;left:-10%;animation:float2 18s ease-in-out infinite}
.orb.o3{width:320px;height:320px;background:#FF8A3D;opacity:.18;top:35%;left:42%;animation:float1 22s ease-in-out infinite reverse}
@keyframes float1{50%{transform:translate(-60px,50px) scale(1.12)}}
@keyframes float2{50%{transform:translate(80px,-40px) scale(.9)}}
.hero .wrap{position:relative;z-index:1}
.grain{position:fixed;inset:-50%;z-index:95;pointer-events:none;opacity:.06;background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='160' height='160'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='.9' numOctaves='3'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)'/%3E%3C/svg%3E");animation:grain 1s steps(6) infinite}
@keyframes grain{0%{transform:translate(0,0)}20%{transform:translate(-5%,4%)}40%{transform:translate(4%,-6%)}60%{transform:translate(-3%,7%)}80%{transform:translate(6%,2%)}100%{transform:translate(0,0)}}
.spin-badge{position:absolute;right:32px;top:130px;width:150px;height:150px;z-index:2}
.spin-badge svg{width:100%;height:100%;animation:spin 14s linear infinite}
.spin-badge text{font:600 12px Inter,sans-serif;letter-spacing:2px;fill:var(--light);text-transform:uppercase}
.spin-badge b{position:absolute;inset:38px;border-radius:50%;background:var(--accent);color:var(--dark);display:flex;align-items:center;justify-content:center;font-size:28px}
@keyframes spin{to{transform:rotate(360deg)}}
@media (max-width:760px){.spin-badge{display:none}}
@media (max-width:700px){.plist a{grid-template-columns:minmax(0,1fr) 24px;gap:12px}.plist .idx,.plist .cat{display:none}.plist .dom{font-size:20px}}
@media (max-width:700px) and (hover:none){.plist a{grid-template-columns:96px minmax(0,1fr) 24px}}
.char{display:inline-block;will-change:transform}
.wordwrap{display:inline-block;white-space:nowrap}
.case,.sgroup,.stat{position:relative;overflow:hidden}
.case::after,.sgroup::after,.stat::after{content:"";position:absolute;inset:0;pointer-events:none;opacity:0;transition:opacity .4s;background:radial-gradient(360px circle at var(--mx,50%) var(--my,50%),rgba(198,244,50,.16),transparent 60%)}
.case:hover::after,.sgroup:hover::after,.stat:hover::after{opacity:1}
.stat{padding:20px;border-radius:20px}
.feat{perspective:1200px}
.marquee.rev .marquee-track{animation-direction:reverse}
.marquee-2{background:transparent;color:inherit;transform:rotate(2deg) scale(1.04);border-top:1px solid var(--line);border-bottom:1px solid var(--line)}
.marquee-2 span{color:transparent;-webkit-text-stroke:1.5px var(--accent)}
.marquee-2 span::after{-webkit-text-stroke:0;color:var(--accent)}
.marquee-2 .marquee-track{animation-duration:22s;animation-direction:reverse}
.marquee-2.rev .marquee-track{animation-direction:normal}
#cursor{display:flex;align-items:center;justify-content:center;font-size:0;font-weight:700;color:#000;transition:width .3s,height .3s,margin .3s,font-size .2s}
#cursor.view{width:90px;height:90px;margin:-45px 0 0 -45px;background:var(--accent);mix-blend-mode:normal;font-size:13px}
#totop{position:fixed;right:20px;bottom:20px;z-index:55;width:60px;height:60px;border-radius:50%;border:0;background:var(--card);color:var(--light);cursor:pointer;display:flex;align-items:center;justify-content:center;opacity:0;transform:scale(.6);transition:opacity .4s,transform .4s;box-shadow:0 10px 30px -10px rgba(0,0,0,.5)}
#totop.show{opacity:1;transform:none}
#totop svg{position:absolute;inset:0;transform:rotate(-90deg)}
#totop circle{fill:none;stroke-width:3}
#totop .track{stroke:#2A313B}#totop .ring{stroke:var(--accent);stroke-dasharray:170;stroke-dashoffset:170}
#totop span{font-size:20px;position:relative}
.contact .big .lt{display:inline-block}
.btn{position:relative;overflow:hidden;isolation:isolate}
.btn::before{content:"";position:absolute;inset:0;border-radius:inherit;background:var(--light);transform:translateY(101%);transition:transform .45s cubic-bezier(.7,0,.2,1);z-index:-1}
.btn:hover::before{transform:none}
.btn:hover{color:var(--dark)}
.btn-accent::before{background:#fff}
@media (prefers-reduced-motion:reduce){.orb,.grain,.spin-badge svg{animation:none}}
@media (max-width:860px){nav{display:none}}
@media (max-width:760px){
  .wrap{padding:0 20px}
  .scard{padding:28px;min-height:300px;border-radius:24px}
  .case{padding:28px}
  .timeline{padding-left:52px}
  .job::before{left:-43px}
}
@media (prefers-reduced-motion:reduce){
  html.js .reveal{opacity:1;transform:none}
  .marquee-track,.badge i{animation:none}
  #loader{display:none}
}

/* Floating contact buttons */
.fab{position:fixed;right:20px;bottom:92px;z-index:56;display:flex;flex-direction:column;gap:12px}
.fab a{position:relative;width:56px;height:56px;border-radius:50%;display:flex;align-items:center;justify-content:center;box-shadow:0 10px 28px -8px rgba(0,0,0,.55);transition:transform .3s;animation:fabIn .6s cubic-bezier(.3,1.6,.5,1) both}
.fab a:hover{transform:scale(1.1)}
.fab .wa{background:#25D366;animation-delay:1.4s}
.fab .wa::before{content:"";position:absolute;inset:0;border-radius:50%;border:2px solid #25D366;animation:waPulse 2s ease-out infinite;animation-delay:1.4s}
.fab .em{background:#C6F432;animation-delay:calc(1.4s + .15s)}
.fab svg{width:27px;height:27px}
.fab .wa svg{fill:#fff}
.fab .em svg{fill:none;stroke:#0E1116;stroke-width:2}
.fab .tip{position:absolute;right:68px;top:50%;transform:translate(8px,-50%);white-space:nowrap;background:#0E1116;color:#E8ECF1;border:1px solid #262D36;font:600 13px Inter,sans-serif;padding:8px 12px;border-radius:10px;opacity:0;pointer-events:none;transition:opacity .25s,transform .25s}
.fab a:hover .tip,.fab a:focus-visible .tip{opacity:1;transform:translate(0,-50%)}
@keyframes fabIn{from{transform:scale(0) rotate(-90deg);opacity:0}}
@keyframes waPulse{0%{transform:scale(1);opacity:.8}100%{transform:scale(1.7);opacity:0}}
@media (prefers-reduced-motion:reduce){.fab a,.fab .wa::before{animation:none}}
body:has(.fab a:hover) #cursor{opacity:0}
@media print{.fab{display:none}}
</style>
</head>
<body>

<div id="loader" aria-hidden="true"><p>shahrukh.dev</p><div class="big"><span id="loader-num">0</span>%</div></div>
<div id="progress"></div>
<div id="cursor" aria-hidden="true"></div>
<div class="grain" aria-hidden="true"></div>
<div class="fab">
  <a class="wa" href="https://wa.me/923236709920?text=Hi%20Shahrukh%2C%20I%20saw%20your%20website%20and%20I%27d%20like%20to%20discuss%20a%20project." target="_blank" rel="noopener" aria-label="Chat on WhatsApp"><span class="tip">Chat on WhatsApp</span><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M17.5 14.4c-.3-.1-1.8-.9-2-1-.3-.1-.5-.1-.7.1-.2.3-.8 1-.9 1.2-.2.2-.3.2-.6.1-.3-.1-1.3-.5-2.4-1.5-.9-.8-1.5-1.8-1.7-2.1-.2-.3 0-.5.1-.6l.4-.5c.1-.2.2-.3.3-.5.1-.2 0-.4 0-.5l-.9-2.2c-.2-.6-.5-.5-.7-.5h-.6c-.2 0-.5.1-.8.4-.3.3-1 1-1 2.5s1.1 2.9 1.2 3.1c.1.2 2.1 3.2 5.1 4.5.7.3 1.3.5 1.7.6.7.2 1.4.2 1.9.1.6-.1 1.8-.7 2-1.4.2-.7.2-1.3.2-1.4-.1-.1-.3-.2-.6-.3zM12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2zm0 18.2c-1.5 0-3-.4-4.3-1.2l-.3-.2-3 .8.8-2.9-.2-.3A8.2 8.2 0 1 1 12 20.2z"/></svg></a>
  <a class="em" href="mailto:shahrukhchudhary121@gmail.com?subject=Project%20enquiry%20from%20shahrukhdev.com" aria-label="Send me an email"><span class="tip">Email me</span><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="2.5" y="4.5" width="19" height="15" rx="2.5"/><path d="m3 6.5 9 6.5 9-6.5"/></svg></a>
</div>

<button id="totop" aria-label="Back to top"><svg viewBox="0 0 60 60" aria-hidden="true"><circle class="track" cx="30" cy="30" r="27"/><circle class="ring" cx="30" cy="30" r="27"/></svg><span aria-hidden="true">↑</span></button>
<div id="hover-preview" aria-hidden="true"><img alt="" onerror="this.style.visibility='hidden'" onload="this.style.visibility='visible'"></div>

<header>
  <div class="wrap">
    <a href="#top" class="logo">shahrukh.dev</a>
    <nav aria-label="Main">
      <a href="#services">Services</a>
      <a href="#work">Work</a>
      <a href="#projects">Projects</a>
      <a href="#experience">Experience</a>
      <a href="#skills">Skills</a>
      <a href="#faq">FAQ</a>
      <a href="cv.php">CV</a>
      <a href="#contact">Contact</a>
    </nav>
  </div>
</header>

<main>
<!-- data-bg / data-fg: the page colour changes as each section scrolls in -->
<section class="hero" id="top" data-bg="#0E1116" data-fg="#E8ECF1">
  <div class="orbs" aria-hidden="true"><div class="orb o1"></div><div class="orb o2"></div><div class="orb o3"></div></div>
  <a href="#contact" class="spin-badge" aria-label="Available for work, contact me">
    <svg viewBox="0 0 150 150" aria-hidden="true"><defs><path id="circ" d="M75,75 m-58,0 a58,58 0 1,1 116,0 a58,58 0 1,1 -116,0"/></defs><text textLength="362" lengthAdjust="spacing"><textPath href="#circ" textLength="362" lengthAdjust="spacing">Available for work • Let's talk • </textPath></text></svg>
    <b aria-hidden="true">↘</b>
  </a>
  <div class="wrap">
    <p class="badge hero-fade"><i></i>Open to full-time · freelance · contract. Available immediately</p>
    <h1 class="split-hero"><span class="kicker">Shahrukh Chudhary · Custom Website &amp; WordPress Developer</span>Websites that sell, book &amp; <span class="accent">run themselves.</span></h1>
    <p class="roles hero-fade">WooCommerce &amp; eCommerce · Real Estate Portals · Hostaway Integration · AI Automation · Hosting &amp; SEO</p>
    <div class="hero-foot">
      <p class="hero-fade">I'm Shahrukh Chudhary. I build custom-coded websites and web apps, and WordPress sites, and I manage 40+ live websites for clients in Spain, Denmark, Sweden and Pakistan.</p>
      <div class="actions hero-fade">
        <a href="#work" class="btn btn-accent magnetic">See my work</a>
        <a href="https://wa.me/923236709920" target="_blank" rel="noopener" class="btn magnetic">WhatsApp</a>
      </div>
    </div>
  </div>
</section>

<div class="marquee" aria-hidden="true">
  <div class="marquee-track">
    <span>Custom Websites</span><span>WooCommerce</span><span>Real Estate Portals</span><span>Hostaway API</span><span>AI Automation</span><span>OpenAI · Make · Zapier · n8n</span><span>Hosting &amp; Servers</span>
    <span>WooCommerce</span><span>Real Estate Portals</span><span>Hostaway API</span><span>AI Automation</span><span>OpenAI · Make · Zapier · n8n</span><span>Hosting &amp; Servers</span>
  </div>
</div>

<section class="intro" data-bg="#0E1116" data-fg="#E8ECF1">
  <div class="wrap">
    <p class="eyebrow">Profile</p>
    <p class="statement">From custom-coded websites and web apps to WordPress, I specialise in eCommerce stores, real estate listing portals, Hostaway vacation rental integration and AI-powered automation. I connect property listings to live channel management, automate guest communication and remove repetitive work from your business.</p>
    <div class="stats">
      <div class="stat reveal"><div class="num"><span class="count" data-to="40">0</span>+</div><p>Live client sites on monthly retainer</p></div>
      <div class="stat reveal"><div class="num"><span class="count" data-to="3500" data-comma>0</span>+</div><p>Property listings in one real estate portal</p></div>
      <div class="stat reveal"><div class="num"><span class="count" data-to="50">0</span>+</div><p>Vendors on a WooCommerce marketplace</p></div>
      <div class="stat reveal"><div class="num"><span class="count" data-to="15">0</span>+ hrs</div><p>Saved every week with an AI chatbot &amp; automation</p></div>
    </div>
    <div class="flags reveal"><span>Spain</span><span>Denmark</span><span>Sweden</span><span>Pakistan</span><span>Europe-wide</span></div>
  </div>
</section>

<section class="services" id="services" data-bg="#0E1116" data-fg="#E8ECF1">
  <div class="wrap">
    <p class="eyebrow">Services</p>
    <h2 class="h2 reveal">What I build</h2>
    <div class="stack">
      <div class="scard"><div class="n">01</div><div><h3>Custom websites &amp; web apps</h3><p>Hand-coded websites and web applications in PHP, MySQL, HTML, CSS and JavaScript, built exactly to your needs with no page builder limits. From business sites to full systems like POS and booking tools.</p><a class="more" href="/custom-website-developer/">Learn more <span aria-hidden="true">→</span></a></div></div>
      <div class="scard"><div class="n">02</div><div><h3>WooCommerce &amp; marketplaces</h3><p>Online stores and multi-vendor marketplaces with Stripe, PayPal and JazzCash payments.</p><a class="more" href="/wordpress-woocommerce-developer/">Learn more <span aria-hidden="true">→</span></a></div></div>
      <div class="scard"><div class="n">03</div><div><h3>Real estate portals</h3><p>Advanced property search, Google Maps, ACF-powered listings, AJAX search and enquiries routed to your CRM.</p><a class="more" href="/real-estate-website-developer/">Learn more <span aria-hidden="true">→</span></a></div></div>
      <div class="scard"><div class="n">04</div><div><h3>Hostaway integration</h3><p>Live booking calendars and availability widgets, real-time PMS sync and iCal, across Airbnb, Booking.com and VRBO.</p><a class="more" href="/hostaway-integration/">Learn more <span aria-hidden="true">→</span></a></div></div>
      <div class="scard"><div class="n">05</div><div><h3>AI automation</h3><p>OpenAI, Make, Zapier and n8n workflows for lead follow-ups, content, booking confirmations, reports and AI chatbots.</p><a class="more" href="/ai-automation/">Learn more <span aria-hidden="true">→</span></a></div></div>
      <div class="scard"><div class="n">06</div><div><h3>Hosting &amp; servers</h3><p>Domains, DNS, SSL, email hosting and server setup on cPanel, Cloudways, SiteGround, DigitalOcean and Hostinger, plus staging-to-live deployments.</p></div></div>
      <div class="scard"><div class="n">07</div><div><h3>Care &amp; retainer</h3><p>Monthly plans covering development, plugins, hosting, performance, security, SEO and content updates.</p><a class="more" href="/wordpress-woocommerce-developer/">Learn more <span aria-hidden="true">→</span></a></div></div>
    </div>
  </div>
</section>

<section class="work" id="work" data-bg="#E8ECF1" data-fg="#0E1116">
  <div class="wrap">
    <p class="eyebrow">Featured work</p>
    <h2 class="h2 reveal">Built, managed<br>&amp; maintained</h2>
    <div class="feat">
      <a class="fcard reveal" href="https://malagaholidayhomessales.com" target="_blank" rel="noopener">
        <div class="browser"><div class="bar"><i></i><i></i><i></i><span>malagaholidayhomessales.com</span></div>
        <div class="shot" data-site="malagaholidayhomessales.com"><img src="<?= e(shot('malagaholidayhomessales.com')) ?>" width="1280" height="800" alt="malagaholidayhomessales.com homepage" loading="lazy" decoding="async" onerror="this.style.visibility='hidden'"></div></div>
        <div class="fmeta"><h3>malagaholidayhomessales.com</h3><span>Real estate · Spain</span></div>
      </a>
      <a class="fcard reveal" href="https://spainforlife.com" target="_blank" rel="noopener">
        <div class="browser"><div class="bar"><i></i><i></i><i></i><span>spainforlife.com</span></div>
        <div class="shot" data-site="spainforlife.com"><img src="<?= e(shot('spainforlife.com')) ?>" width="1280" height="800" alt="spainforlife.com homepage" loading="lazy" decoding="async" onerror="this.style.visibility='hidden'"></div></div>
        <div class="fmeta"><h3>spainforlife.com</h3><span>Real estate · Spain</span></div>
      </a>
      <a class="fcard reveal" href="https://casaconnect.es" target="_blank" rel="noopener">
        <div class="browser"><div class="bar"><i></i><i></i><i></i><span>casaconnect.es</span></div>
        <div class="shot" data-site="casaconnect.es"><img src="<?= e(shot('casaconnect.es')) ?>" width="1280" height="800" alt="casaconnect.es homepage" loading="lazy" decoding="async" onerror="this.style.visibility='hidden'"></div></div>
        <div class="fmeta"><h3>casaconnect.es</h3><span>Property portal · Spain</span></div>
      </a>
      <a class="fcard reveal" href="https://malagaferieboligudlejning.dk" target="_blank" rel="noopener">
        <div class="browser"><div class="bar"><i></i><i></i><i></i><span>malagaferieboligudlejning.dk</span></div>
        <div class="shot" data-site="malagaferieboligudlejning.dk"><img src="<?= e(shot('malagaferieboligudlejning.dk')) ?>" width="1280" height="800" alt="malagaferieboligudlejning.dk homepage" loading="lazy" decoding="async" onerror="this.style.visibility='hidden'"></div></div>
        <div class="fmeta"><h3>malagaferieboligudlejning.dk</h3><span>Holiday rentals · Denmark</span></div>
      </a>
    </div>
  </div>
</section>

<section class="portfolio" id="portfolio" data-bg="#E8ECF1" data-fg="#0E1116">
  <div class="wrap">
    <div class="ptitle">
      <h2 class="h2 reveal">All client sites</h2>
      <p class="reveal">Every site below was built or managed on a monthly retainer: WordPress development, plugins, hosting, performance, security, SEO and content. Hover a name for a live preview.</p>
    </div>
    <div class="filters" role="group" aria-label="Filter sites">
      <?php $total = array_sum(array_map(fn($g) => count($g['sites']), $clientGroups)); ?>
      <button type="button" data-filter="all" aria-pressed="true">All<sup><?= $total ?></sup></button>
      <?php foreach ($clientGroups as $key => $g): ?><button type="button" data-filter="<?= $key ?>" aria-pressed="false"><?= e($g['label']) ?><sup><?= count($g['sites']) ?></sup></button>
      <?php endforeach; ?>
    </div>
    <ul class="plist">
      <?php $n = 0; foreach ($clientGroups as $key => $g): foreach ($g['sites'] as $site): $n++; ?>
      <li data-group="<?= $key ?>"><a href="https://<?= e($site) ?>" target="_blank" rel="noopener" data-site="<?= e($site) ?>"><span class="idx"><?= sprintf('%02d', $n) ?></span><span class="mthumb"></span><span class="dom"><?= e($site) ?></span><span class="cat"><?= e($g['short']) ?></span><span class="arr" aria-hidden="true">↗</span></a></li>
      <?php endforeach; endforeach; ?>
    </ul>
  </div>
</section>

<section class="cases" id="projects" data-bg="#0E1116" data-fg="#E8ECF1">
  <div class="wrap">
    <p class="eyebrow">Selected projects</p>
    <h2 class="h2 reveal">Results, not<br>just websites</h2>
    <div class="cgrid">
      <article class="case reveal">
        <div class="result">3 channels<small>Airbnb, Booking.com &amp; VRBO in sync</small></div>
        <h3>Hostaway-powered vacation rental site</h3>
        <p>Embedded a live Hostaway booking calendar and synced availability across every channel through Hostaway's channel manager.</p>
        <div class="tags"><span class="tag">Hostaway API</span><span class="tag">WordPress</span><span class="tag">Custom calendar widget</span><span class="tag">iCal sync</span><span class="tag">Cloudways</span></div>
      </article>
      <article class="case reveal">
        <div class="result">3,500+<small>property listings with map search</small></div>
        <h3>Real estate portal with AI lead automation</h3>
        <p>An AI pipeline qualifies and routes new leads, sends personalised follow-up emails and logs everything to the CRM, with zero manual effort.</p>
        <div class="tags"><span class="tag">WordPress</span><span class="tag">ACF</span><span class="tag">Google Maps</span><span class="tag">Make</span><span class="tag">OpenAI API</span><span class="tag">CRM</span></div>
      </article>
      <article class="case reveal">
        <div class="result">50+<small>vendors onboarded</small></div>
        <h3>Multi-vendor eCommerce marketplace</h3>
        <p>Automated commission payouts, and a full server setup and deployment on Cloudways from scratch.</p>
        <div class="tags"><span class="tag">WooCommerce</span><span class="tag">Dokan</span><span class="tag">Stripe Connect</span><span class="tag">JazzCash</span><span class="tag">Cloudways</span></div>
      </article>
      <article class="case reveal">
        <div class="result">15+ hrs<small>of manual work saved every week</small></div>
        <h3>AI chatbot &amp; automation suite</h3>
        <p>An AI chatbot answers property listing questions 24/7, with automated WhatsApp follow-ups and appointment booking.</p>
        <div class="tags"><span class="tag">OpenAI API</span><span class="tag">Zapier</span><span class="tag">WordPress</span><span class="tag">WhatsApp Business API</span></div>
      </article>
    </div>

    <h3 class="sub reveal">Custom software I built</h3>
    <div class="cgrid">
      <article class="case reveal">
        <div class="tags" style="margin:0"><span class="tag">PHP</span><span class="tag">MySQL</span><span class="tag">Running daily in my own shop</span></div>
        <h3>Mobile shop POS &amp; management system</h3>
        <p>A complete point-of-sale web app for Chudhary Mobile Shahkot.</p>
        <ul>
          <li>IMEI barcode scanning</li>
          <li>Sales with warranty, battery health &amp; partial payments (udhaar)</li>
          <li>58mm thermal receipts and WhatsApp bill sharing</li>
          <li>Customer ledger, accessories, repairs/service tracking, expenses</li>
          <li>Dashboard with charts, JSON backup &amp; restore</li>
        </ul>
      </article>
      <article class="case reveal">
        <div class="tags" style="margin:0"><span class="tag">WordPress plugin</span><span class="tag">Ultramsg WhatsApp API</span></div>
        <h3>WhatsApp booking form plugin</h3>
        <p>A booking system for WordPress that confirms everything over WhatsApp, both ways.</p>
        <ul>
          <li>Shortcode-based booking form</li>
          <li>Custom database table</li>
          <li>Admin panel with confirm / cancel actions</li>
          <li>Instant WhatsApp alerts to admin and customer</li>
        </ul>
      </article>
    </div>
  </div>
</section>

<section class="experience" id="experience" data-bg="#C6F432" data-fg="#0E1116">
  <div class="wrap">
    <p class="eyebrow">Experience &amp; education</p>
    <h2 class="h2 reveal">Where I've<br>worked</h2>
    <div class="timeline">
      <div class="rail"></div><div class="fill"></div>
      <div class="job reveal">
        <p class="where">Freelance · Remote</p>
        <h3>WordPress Developer &amp; Site Manager</h3>
        <ul>
          <li>Managed and maintained 40+ live client websites on monthly retainer across Denmark, Spain, Sweden, Pakistan and Europe.</li>
          <li>Integrated Hostaway booking calendars and availability widgets into vacation rental and real estate websites, connecting live property data, channel management and automated guest communication.</li>
          <li>Built custom Hostaway API connections for real-time sync between WordPress listing pages and Hostaway's PMS.</li>
          <li>Developed WooCommerce stores with Stripe, PayPal and JazzCash payments, plus multi-vendor marketplace setups.</li>
          <li>Built real estate portals with advanced property search, Google Maps, ACF-powered listings and enquiry routing to CRM systems.</li>
          <li>Designed AI automation workflows with Make, Zapier and OpenAI for lead follow-ups, content generation, booking confirmations and client reporting.</li>
          <li>Managed complete hosting: domains, DNS, SSL, cPanel/Cloudways/Hostinger servers and staging-to-live deployments.</li>
        </ul>
      </div>
      <div class="job reveal">
        <p class="where">Digital Agency</p>
        <h3>WordPress Developer</h3>
        <ul>
          <li>Delivered eCommerce and business websites for retail, hospitality and real estate clients.</li>
          <li>Set up hosting end-to-end: servers, domain mapping, email hosting and SSL on SiteGround, Hostinger and DigitalOcean.</li>
          <li>Converted Figma/XD designs into pixel-perfect, responsive WordPress themes; integrated Mailchimp, HubSpot CRM and Google Maps.</li>
          <li>Introduced AI-assisted content and chatbot tools, improving engagement and reducing support load.</li>
        </ul>
      </div>
      <div class="job reveal">
        <p class="where">Education</p>
        <h3>Associate Degree Programme (ADP)</h3>
        <ul><li>Ripah College, Shahkot</li></ul>
      </div>
      <div class="job reveal">
        <p class="where">Self-taught · 5+ years of practice</p>
        <h3>Continuous learning</h3>
        <div class="learn"><span>WordPress development</span><span>WooCommerce &amp; eCommerce</span><span>Hostaway integration</span><span>AI automation (Make, Zapier, OpenAI)</span><span>Real estate web development</span></div>
      </div>
    </div>
  </div>
</section>

<section class="skills" id="skills" data-bg="#0E1116" data-fg="#E8ECF1">
  <div class="wrap">
    <p class="eyebrow">Technical skills</p>
    <h2 class="h2 reveal">Toolbox</h2>
    <div class="sgrid reveal">
      <div class="sgroup"><h3>Custom development</h3><ul><li>Hand-coded websites</li><li>Web apps</li><li>PHP/MySQL systems</li><li>Responsive HTML/CSS</li><li>Vanilla JS &amp; jQuery</li><li>Admin panels &amp; dashboards</li></ul></div>
      <div class="sgroup"><h3>Languages</h3><ul><li>PHP</li><li>HTML5</li><li>CSS3</li><li>JavaScript (ES6+)</li><li>jQuery</li><li>MySQL</li></ul></div>
      <div class="sgroup"><h3>WordPress &amp; eComm</h3><ul><li>WooCommerce</li><li>Custom themes</li><li>Plugin development</li><li>REST API</li><li>WP-CLI</li><li>Dokan</li></ul></div>
      <div class="sgroup"><h3>Hostaway &amp; PropTech</h3><ul><li>Hostaway API</li><li>Booking calendar embed</li><li>Channel manager sync</li><li>iCal</li><li>Availability widgets</li></ul></div>
      <div class="sgroup"><h3>Real estate</h3><ul><li>Property listing plugins</li><li>Google Maps API</li><li>ACF</li><li>AJAX search</li><li>Lead capture</li></ul></div>
      <div class="sgroup"><h3>AI automation</h3><ul><li>OpenAI API</li><li>ChatGPT integration</li><li>Make (Integromat)</li><li>Zapier</li><li>n8n</li><li>AI chatbots</li></ul></div>
      <div class="sgroup"><h3>Hosting &amp; servers</h3><ul><li>cPanel</li><li>Cloudways</li><li>SiteGround</li><li>DigitalOcean</li><li>Hostinger</li><li>DNS</li><li>SSL</li><li>Email hosting</li></ul></div>
      <div class="sgroup"><h3>Performance &amp; SEO</h3><ul><li>WP Rocket</li><li>LiteSpeed</li><li>Cloudflare CDN</li><li>Yoast</li><li>Rank Math</li><li>GA4</li></ul></div>
      <div class="sgroup"><h3>Tools &amp; design</h3><ul><li>Git</li><li>Elementor Pro</li><li>Divi</li><li>Figma</li><li>VS Code</li><li>Local by Flywheel</li></ul></div>
      <div class="sgroup"><h3>Integrations</h3><ul><li>Stripe</li><li>PayPal</li><li>JazzCash</li><li>Mailchimp</li><li>HubSpot CRM</li><li>WhatsApp Business API</li><li>Ultramsg</li></ul></div>
    </div>
  </div>
</section>

<section class="faq" id="faq" data-bg="#0E1116" data-fg="#E8ECF1">
  <div class="wrap">
    <p class="eyebrow">FAQ</p>
    <h2 class="h2 reveal">Good to know</h2>
    <div class="faq-list reveal">
      <?php foreach ($homeFaq as $i => $q): ?>
      <details<?= $i === 0 ? ' open' : '' ?>><summary><?= e($q[0]) ?><i aria-hidden="true">+</i></summary><p><?= e($q[1]) ?></p></details>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<script type="application/ld+json"><?= json_encode(['@context'=>'https://schema.org','@type'=>'FAQPage','mainEntity'=>array_map(fn($q)=>['@type'=>'Question','name'=>$q[0],'acceptedAnswer'=>['@type'=>'Answer','text'=>$q[1]]],$homeFaq)], JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE) ?></script>

<div class="marquee marquee-2" aria-hidden="true">
  <div class="marquee-track">
    <span>Let's work together</span><span>Custom websites</span><span>WordPress</span><span>Hostaway</span><span>AI automation</span>
    <span>Let's work together</span><span>Custom websites</span><span>WordPress</span><span>Hostaway</span><span>AI automation</span>
  </div>
</div>

<section class="contact" id="contact" data-bg="#0E1116" data-fg="#E8ECF1">
  <div class="wrap">
    <p class="eyebrow">Contact</p>
    <div class="big contact-big">Let's <span>talk.</span></div>
    <div class="contact-grid">
      <div class="contact-info reveal">
        <a href="mailto:shahrukhchudhary121@gmail.com">shahrukhchudhary121@gmail.com <span>↗</span></a>
        <a href="https://wa.me/923236709920" target="_blank" rel="noopener">WhatsApp: +92 323 670 9920 <span>↗</span></a>
        <span class="loc">Shahkot, Nankana, Punjab, Pakistan<br>Open to remote &amp; on-site roles: full-time, freelance or contract. Available immediately. References on request.</span>
      </div>
      <form id="contact-form" class="reveal" novalidate>
        <div class="row">
          <label>Name<input type="text" name="from_name" required></label>
          <label>Email<input type="email" name="reply_to" required></label>
        </div>
        <label>Project type
          <select name="project_type">
            <option>Custom website / web app</option>
            <option>WooCommerce store / marketplace</option>
            <option>Real estate portal</option>
            <option>Hostaway / vacation rental site</option>
            <option>AI automation</option>
            <option>Maintenance &amp; hosting retainer</option>
            <option>Job / contract role</option>
            <option>Something else</option>
          </select>
        </label>
        <label>Message<textarea name="message" rows="4" required></textarea></label>
        <button type="submit" class="btn btn-accent magnetic">Send message</button>
        <p id="form-status" role="status"></p>
      </form>
    </div>
  </div>
  <footer>
    <div class="wrap">
      <span>&copy; <?php echo date('Y'); ?> Shahrukh Chudhary</span>
      <nav class="foot-nav" aria-label="Services"><?php foreach ($services as $k => $o): ?><a href="/<?= $k ?>/"><?= $o['nav'] ?></a><?php endforeach; ?></nav>
    </div>
  </footer>
</section>
</main>

<!-- Portfolio data + live screenshots (works even if animations don't load) -->
<script>
(function () {
  // Live screenshot of any site (WordPress mShots). First load can take a few seconds.
  window.liveShot = function (domain, w) {
    let host = domain;
    try { host = new URL('https://' + domain).hostname; } catch (e) {}
    return 'https://s0.wp.com/mshots/v1/' + encodeURIComponent('https://' + host + '/') + '?w=' + (w || 1280) + '&h=' + Math.round((w || 1280) * 0.625);
  };

  const list = document.querySelector('.plist');
  const filters = document.querySelector('.filters');
  if (window.matchMedia('(hover: none)').matches) {
    list.querySelectorAll('a[data-site]').forEach(function (a) {
      const im = document.createElement('img'); im.loading = 'lazy'; im.alt = ''; im.src = liveShot(a.dataset.site, 320);
      a.querySelector('.mthumb').appendChild(im);
    });
  }

  filters.addEventListener('click', function (e) {
    const b = e.target.closest('button'); if (!b) return;
    filters.querySelectorAll('button').forEach(x => x.setAttribute('aria-pressed', x === b ? 'true' : 'false'));
    const f = b.dataset.filter; const shown = [];
    list.querySelectorAll('li').forEach(li => { const on = f === 'all' || li.dataset.group === f; li.hidden = !on; if (on) shown.push(li); });
    if (window.gsap) gsap.fromTo(shown, { opacity: 0, y: 20 }, { opacity: 1, y: 0, duration: .5, stagger: .025, ease: 'power3.out' });
    if (window.ScrollTrigger) ScrollTrigger.refresh();
  });
})();
</script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/lenis@1.1.13/dist/lenis.min.js"></script>
<script>
(function () {
  const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const loader = document.getElementById('loader');
  const fmt = (v, el) => el.hasAttribute('data-comma') ? Math.round(v).toLocaleString('en-US') : Math.round(v);

  if (!window.gsap || !window.ScrollTrigger || reduce) {
    loader && loader.remove();
    document.querySelectorAll('.reveal').forEach(el => { el.style.opacity = 1; el.style.transform = 'none'; });
    document.querySelectorAll('.count').forEach(el => el.textContent = fmt(+el.dataset.to, el));
    return;
  }
  gsap.registerPlugin(ScrollTrigger);

  /* Smooth scroll */
  let lenis = null;
  if (window.Lenis) {
    lenis = new Lenis({ lerp: 0.1 });
    lenis.on('scroll', ScrollTrigger.update);
    gsap.ticker.add(t => lenis.raf(t * 1000));
    gsap.ticker.lagSmoothing(0);
    document.querySelectorAll('a[href^="#"]').forEach(a => a.addEventListener('click', e => {
      const t = document.querySelector(a.getAttribute('href'));
      if (t) { e.preventDefault(); lenis.scrollTo(t); }
    }));
  }

  /* Hero headline: split into words */
  function splitWords(el) {
    const walk = node => {
      [...node.childNodes].forEach(n => {
        if (n.nodeType === 3) {
          const frag = document.createDocumentFragment();
          n.textContent.split(/(\s+)/).forEach(part => {
            if (!part) return;
            if (/^\s+$/.test(part)) { frag.appendChild(document.createTextNode(' ')); return; }
            const w = document.createElement('span'); w.className = 'w';
            const i = document.createElement('span'); i.textContent = part;
            w.appendChild(i); frag.appendChild(w);
          });
          n.replaceWith(frag);
        } else if (n.nodeType === 1) walk(n);
      });
    };
    walk(el);
    return el.querySelectorAll('.w > span');
  }
  const heroWords = splitWords(document.querySelector('.split-hero'));
  gsap.set(heroWords, { yPercent: 110 });
  gsap.set('.hero-fade', { opacity: 0, y: 30 });

  /* Loader */
  const num = { v: 0 };
  let seen = false;
  try { seen = sessionStorage.getItem('sd-intro') === '1'; sessionStorage.setItem('sd-intro', '1'); } catch (e) {}
  const intro = gsap.timeline();
  if (seen) { loader.remove(); }
  else {
    if (lenis) lenis.stop();
    intro.to(num, { v: 100, duration: 0.8, ease: 'power2.inOut', onUpdate: () => document.getElementById('loader-num').textContent = Math.round(num.v) })
      .to(loader, { yPercent: -100, duration: 0.7, ease: 'power4.inOut' })
      .add(() => { loader.remove(); if (lenis) lenis.start(); });
  }
  intro
    .to(heroWords, { yPercent: 0, duration: 1, stagger: 0.05, ease: 'power4.out' }, '-=0.4')
    .to('.hero-fade', { opacity: 1, y: 0, duration: 0.8, stagger: 0.08, ease: 'power3.out' }, '-=0.6');

  /* Progress bar */
  gsap.to('#progress', { scaleX: 1, ease: 'none', scrollTrigger: { start: 0, end: 'max', scrub: true } });

  /* Page colour change per section */
  document.querySelectorAll('[data-bg]').forEach(sec => {
    const set = () => { document.body.style.backgroundColor = sec.dataset.bg; document.body.style.color = sec.dataset.fg; };
    ScrollTrigger.create({ trigger: sec, start: 'top 55%', end: 'bottom 55%', onEnter: set, onEnterBack: set });
  });

  gsap.to('.hero h1', { yPercent: -25, opacity: 0.2, ease: 'none', scrollTrigger: { trigger: '.hero', start: 'top top', end: 'bottom top', scrub: true } });
  gsap.to('.marquee', { xPercent: -6, ease: 'none', scrollTrigger: { trigger: '.marquee', start: 'top bottom', end: 'bottom top', scrub: true } });

  /* Profile text lights up word by word */
  const st = document.querySelector('.statement');
  st.innerHTML = st.textContent.trim().split(/\s+/).map(w => '<span class="word">' + w + '</span>').join(' ');
  gsap.to('.statement .word', { opacity: 1, stagger: 0.1, ease: 'none', scrollTrigger: { trigger: st, start: 'top 80%', end: 'bottom 45%', scrub: true } });

  /* Reveals */
  /* ===== Extra motion ===== */
  const splitChars = el => {
    const walk = node => [...node.childNodes].forEach(n => {
      if (n.nodeType === 3) {
        const frag = document.createDocumentFragment();
        n.textContent.split(/(\s+)/).forEach(part => {
          if (!part) return;
          if (/^\s+$/.test(part)) { frag.appendChild(document.createTextNode(' ')); return; }
          const ww = document.createElement('span'); ww.className = 'wordwrap';
          [...part].forEach(c => { const ch = document.createElement('span'); ch.className = 'char'; ch.textContent = c; ww.appendChild(ch); });
          frag.appendChild(ww);
        });
        n.replaceWith(frag);
      } else if (n.nodeType === 1 && n.tagName !== 'BR') walk(n);
    });
    walk(el); return el.querySelectorAll('.char');
  };
  /* Section headings: letters flip up one by one */
  document.querySelectorAll('.h2').forEach(h => {
    h.classList.remove('reveal'); h.style.opacity = 1; h.style.transform = 'none';
    const cs = splitChars(h);
    gsap.from(cs, { yPercent: 110, rotateX: -90, opacity: 0, transformOrigin: '50% 100%', duration: .9, stagger: .025, ease: 'back.out(1.7)', scrollTrigger: { trigger: h, start: 'top 85%' } });
  });
  /* Eyebrows scramble in */
  const glyphs = '!<>-_/[]{}=+*^?#ABCDEFGHIJKLMNOPQRSTUVWXYZ';
  document.querySelectorAll('.eyebrow').forEach(e => {
    const final = e.textContent;
    ScrollTrigger.create({ trigger: e, start: 'top 90%', once: true, onEnter: () => {
      let f = 0; const step = () => {
        e.textContent = [...final].map((c, i) => c === ' ' ? ' ' : i < f / 2 ? c : glyphs[Math.floor(Math.random() * glyphs.length)]).join('');
        if (f++ < final.length * 2) requestAnimationFrame(step); else e.textContent = final;
      }; step();
    } });
  });
  /* Lists and chips cascade in */
  const cascade = (sel, from, trig) => document.querySelectorAll(trig).forEach(t => {
    const items = t.querySelectorAll(sel); if (!items.length) return;
    gsap.from(items, { ...from, duration: .7, stagger: .04, ease: 'power3.out', scrollTrigger: { trigger: t, start: 'top 85%' } });
  });
  cascade('li', { x: -60, opacity: 0 }, '.plist');
  cascade('li', { y: 20, opacity: 0, scale: .8 }, '.sgroup');
  cascade('li', { x: -30, opacity: 0 }, '.job');
  cascade('.tag', { y: 14, opacity: 0 }, '.case');
  cascade('span', { y: 30, opacity: 0, rotate: -8 }, '.flags');
  cascade('.filters button', { y: 20, opacity: 0 }, '.portfolio');
  /* Service card numbers slide in */
  gsap.utils.toArray('.scard').forEach(c => {
    gsap.from(c.querySelector('.n'), { xPercent: -40, opacity: 0, ease: 'none', scrollTrigger: { trigger: c, start: 'top bottom', end: 'top 40%', scrub: true } });
    gsap.from(c.querySelectorAll('h3, p'), { y: 40, opacity: 0, stagger: .1, duration: .8, ease: 'power3.out', scrollTrigger: { trigger: c, start: 'top 70%' } });
  });
  /* Case cards rise with a little rotation */
  gsap.utils.toArray('.case').forEach((c, i) => {
    c.classList.remove('reveal'); c.style.opacity = 1; c.style.transform = 'none';
    gsap.from(c, { y: 100, rotate: i % 2 ? 4 : -4, opacity: 0, duration: 1.1, ease: 'power4.out', scrollTrigger: { trigger: c, start: 'top 92%' } });
  });
  /* Scroll speed: marquees flip direction, content skews slightly */
  const skewTo = gsap.quickTo('.feat, .cgrid, .sgrid', 'skewY', { duration: .5, ease: 'power3' });
  ScrollTrigger.create({ start: 0, end: 'max', onUpdate: self => {
    document.querySelectorAll('.marquee').forEach(m => m.classList.toggle('rev', self.direction < 0));
    skewTo(gsap.utils.clamp(-3, 3, self.getVelocity() / -400));
  } });
  /* Back-to-top ring fills with scroll */
  const totop = document.getElementById('totop'), ring = totop.querySelector('.ring');
  ScrollTrigger.create({ start: 0, end: 'max', onUpdate: self => {
    ring.style.strokeDashoffset = 170 - 170 * self.progress;
    totop.classList.toggle('show', self.scroll() > window.innerHeight);
  } });
  totop.addEventListener('click', () => lenis ? lenis.scrollTo(0) : window.scrollTo({ top: 0, behavior: 'smooth' }));
  /* Spinning badge speeds up while scrolling */
  const badge = document.querySelector('.spin-badge svg');
  if (badge) gsap.to(badge, { rotate: 360 * 3, ease: 'none', scrollTrigger: { start: 0, end: 'max', scrub: 1 } });
  /* "Let's talk" letters wave on hover */
  const big = document.querySelector('.contact-big');
  if (big) {
    const walk = node => [...node.childNodes].forEach(n => {
      if (n.nodeType === 3) { const f = document.createDocumentFragment(); [...n.textContent].forEach(c => { const s = document.createElement('span'); s.className = 'lt'; s.textContent = c === ' ' ? ' ' : c; f.appendChild(s); }); n.replaceWith(f); }
      else if (n.nodeType === 1) walk(n);
    });
    walk(big);
    big.addEventListener('mouseenter', () => gsap.fromTo(big.querySelectorAll('.lt'), { y: 0 }, { y: -40, duration: .3, stagger: .04, yoyo: true, repeat: 1, ease: 'power2.out' }));
  }

  gsap.utils.toArray('.reveal').forEach(el => {
    gsap.to(el, { opacity: 1, y: 0, duration: 1, ease: 'power3.out', scrollTrigger: { trigger: el, start: 'top 88%' } });
  });

  /* Count-ups */
  document.querySelectorAll('.count').forEach(el => {
    const o = { v: 0 };
    gsap.to(o, { v: +el.dataset.to, duration: 2, ease: 'power2.out', scrollTrigger: { trigger: el, start: 'top 90%' }, onUpdate: () => el.textContent = fmt(o.v, el) });
  });

  /* Stacking service cards */
  const cards = gsap.utils.toArray('.scard');
  cards.forEach((card, i) => {
    if (i === cards.length - 1) return;
    gsap.fromTo(card, { scale: 1, filter: 'brightness(1)' }, { scale: 0.9 + i * 0.01, filter: 'brightness(0.8)', ease: 'none',
      scrollTrigger: { trigger: cards[i + 1], start: 'top bottom', end: 'top ' + (110 + (i + 1) * 20) + 'px', scrub: true } });
  });

  /* Featured cards: slight tilt-in as they enter */
  gsap.utils.toArray('.fcard .browser').forEach((b, i) => {
    gsap.fromTo(b, { rotate: i % 2 ? 3 : -3, scale: .94 }, { rotate: 0, scale: 1, ease: 'none', scrollTrigger: { trigger: b, start: 'top bottom', end: 'center 60%', scrub: true } });
  });

  /* Timeline line draws */
  gsap.to('.timeline .fill', { scaleY: 1, ease: 'none', scrollTrigger: { trigger: '.timeline', start: 'top 70%', end: 'bottom 60%', scrub: true } });

  gsap.fromTo('.contact-big', { xPercent: 30 }, { xPercent: 0, ease: 'none', scrollTrigger: { trigger: '.contact', start: 'top bottom', end: 'top 20%', scrub: true } });

  /* Mouse effects */
  if (window.matchMedia('(hover: hover)').matches) {
    const cursor = document.getElementById('cursor');
    const cx = gsap.quickTo(cursor, 'x', { duration: 0.25, ease: 'power3' });
    const cy = gsap.quickTo(cursor, 'y', { duration: 0.25, ease: 'power3' });

    /* Hover preview for the client list */
    const prev = document.getElementById('hover-preview');
    const prevImg = prev.querySelector('img');
    const px = gsap.quickTo(prev, 'x', { duration: 0.5, ease: 'power3' });
    const py = gsap.quickTo(prev, 'y', { duration: 0.5, ease: 'power3' });
    window.addEventListener('mousemove', e => {
      cx(e.clientX); cy(e.clientY);
      px(e.clientX + 24); py(e.clientY - 130);
    });
    document.querySelector('.plist').addEventListener('mouseover', e => {
      const a = e.target.closest('a[data-site]'); if (!a) return;
      const src = liveShot(a.dataset.site, 800);
      if (prevImg.getAttribute('src') !== src) prevImg.src = src;
      gsap.to(prev, { scale: 1, opacity: 1, duration: 0.35, ease: 'power3.out' });
    });
    document.querySelector('.plist').addEventListener('mouseleave', () => gsap.to(prev, { scale: 0, opacity: 0, duration: 0.3 }));

    document.addEventListener('mouseover', e => { if (e.target.closest('a, button, input, select, textarea')) cursor.classList.add('grow'); });
    document.addEventListener('mouseout', e => { if (e.target.closest('a, button, input, select, textarea')) cursor.classList.remove('grow'); });

    document.querySelectorAll('.magnetic').forEach(btn => {
      btn.addEventListener('mousemove', e => {
        const r = btn.getBoundingClientRect();
        gsap.to(btn, { x: (e.clientX - r.left - r.width / 2) * 0.3, y: (e.clientY - r.top - r.height / 2) * 0.4, duration: 0.4, ease: 'power3.out' });
      });
      btn.addEventListener('mouseleave', () => gsap.to(btn, { x: 0, y: 0, duration: 0.6, ease: 'elastic.out(1, 0.4)' }));
    });
  } else {
    document.getElementById('cursor').remove();
  }

  /* Mouse-only extras: orbs, tilt, spotlight, "View" cursor */
  if (window.matchMedia('(hover: hover)').matches) {
    const o1x = gsap.quickTo('.orb.o1', 'x', { duration: 2, ease: 'power3' }), o1y = gsap.quickTo('.orb.o1', 'y', { duration: 2, ease: 'power3' });
    const o2x = gsap.quickTo('.orb.o2', 'x', { duration: 2.6, ease: 'power3' }), o2y = gsap.quickTo('.orb.o2', 'y', { duration: 2.6, ease: 'power3' });
    window.addEventListener('mousemove', e => {
      const dx = e.clientX / window.innerWidth - .5, dy = e.clientY / window.innerHeight - .5;
      o1x(dx * -160); o1y(dy * -120); o2x(dx * 140); o2y(dy * 120);
    });
    const tilt = (el, max) => {
      el.addEventListener('mousemove', e => {
        const r = el.getBoundingClientRect(), x = (e.clientX - r.left) / r.width - .5, y = (e.clientY - r.top) / r.height - .5;
        gsap.to(el, { rotateY: x * max, rotateX: -y * max, transformPerspective: 900, duration: .5, ease: 'power3.out' });
      });
      el.addEventListener('mouseleave', () => gsap.to(el, { rotateX: 0, rotateY: 0, duration: .8, ease: 'elastic.out(1,.5)' }));
    };
    document.querySelectorAll('.fcard .browser').forEach(el => tilt(el, 10));
    document.querySelectorAll('.stat').forEach(el => tilt(el, 14));
    document.querySelectorAll('.case, .sgroup, .stat').forEach(el => el.addEventListener('mousemove', e => {
      const r = el.getBoundingClientRect();
      el.style.setProperty('--mx', (e.clientX - r.left) + 'px'); el.style.setProperty('--my', (e.clientY - r.top) + 'px');
    }));
    const cur = document.getElementById('cursor');
    document.addEventListener('mouseover', e => { if (e.target.closest('.fcard, .plist a')) { cur.classList.add('view'); cur.textContent = 'View ↗'; } });
    document.addEventListener('mouseout', e => { if (e.target.closest('.fcard, .plist a') && !(e.relatedTarget && e.relatedTarget.closest('.fcard, .plist a'))) { cur.classList.remove('view'); cur.textContent = ''; } });
  }

  window.addEventListener('load', () => ScrollTrigger.refresh());
})();
</script>

<!-- EmailJS: initialised ONCE -->
<script src="https://cdn.jsdelivr.net/npm/@emailjs/browser@4/dist/email.min.js"></script>
<script>
  // TODO: replace with your real EmailJS keys
  const EMAILJS_PUBLIC_KEY  = 'YOUR_PUBLIC_KEY';
  const EMAILJS_SERVICE_ID  = 'YOUR_SERVICE_ID';
  const EMAILJS_TEMPLATE_ID = 'YOUR_TEMPLATE_ID';

  if (window.emailjs) emailjs.init({ publicKey: EMAILJS_PUBLIC_KEY });

  const form = document.getElementById('contact-form');
  const statusEl = document.getElementById('form-status');
  const sendBtn = form.querySelector('button');

  form.addEventListener('submit', function (e) {
    e.preventDefault();
    if (!form.checkValidity()) {
      statusEl.className = 'err';
      statusEl.textContent = 'Please fill in your name, a valid email and a message.';
      return;
    }
    if (!window.emailjs) {
      statusEl.className = 'err';
      statusEl.textContent = 'Form unavailable right now. Please email or WhatsApp me directly.';
      return;
    }
    sendBtn.disabled = true; sendBtn.textContent = 'Sending...';
    statusEl.className = ''; statusEl.textContent = '';
    emailjs.sendForm(EMAILJS_SERVICE_ID, EMAILJS_TEMPLATE_ID, form)
      .then(() => { statusEl.className = 'ok'; statusEl.textContent = 'Thanks! Your message has been sent. I will get back to you soon.'; form.reset(); })
      .catch(() => { statusEl.className = 'err'; statusEl.textContent = 'Something went wrong. Please email or WhatsApp me directly.'; })
      .finally(() => { sendBtn.disabled = false; sendBtn.textContent = 'Send message'; });
  });
</script>
</body>
</html>
