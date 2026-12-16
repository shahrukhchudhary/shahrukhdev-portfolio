<?php
/* =========================================================
   shahrukhdev.com – shared site data
   Edit this file to change client sites or service pages.
   ========================================================= */

const SITE_URL = 'https://shahrukhdev.com/';
const WA_NUMBER = '923236709920';
const EMAIL = 'shahrukhchudhary121@gmail.com';

function e($s) { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }
function wa_link($msg = "Hi Shahrukh, I saw your website and I'd like to discuss a project.") {
  return 'https://wa.me/' . WA_NUMBER . '?text=' . rawurlencode($msg);
}

/* ---------- Client sites ---------- */
$clientGroups = [
  're'   => ['label' => 'Real estate & holiday rentals · Spain', 'short' => 'Real estate · Spain', 'sites' => [
    'malagaholidayhomessales.com','malagaferieboligudlejning.dk','spainforlife.com','casaconnect.es','spain.casaconnect.es','findarealestate.es','spainholiday.eu','findajobspain.es']],
  'biz'  => ['label' => 'Marketing & business · Spain', 'short' => 'Business · Spain', 'sites' => [
    'euromarketmalaga.com','marketinggroupmalaga.com','digital.marketinggroupmalaga.com','easyform.marketinggroupmalaga.com','foodbroker.es','nordicfood.es','flexinet-europe.com','findabank.es','findalawyer.es']],
  'nord' => ['label' => 'Danish & Nordic', 'short' => 'Nordic', 'sites' => [
    'bolighushave.dk','jennegodesager.dk','wellnesspro.dk','køkkentrends.dk','bedsttildyrene.dk','trendtjek.dk','velvaere365.online','velvære365.dk','friluftguiden.dk','cbd4you.dk','sygeideer.dk','haldbrian.com','babysupply.dk','legetøjforvoksne.dk','marketingpusher.dk','forbrugeroplevelse.dk','kvalitetsanmeldelser.dk','bedstevalg.dk','anbefalingstjek.dk','gadgetglamour.dk','bästaval.se']],
  'intl' => ['label' => 'Other & international', 'short' => 'International', 'sites' => [
    'hciworld.net','cinderella.pk','webaffiliatemanager.com','affiliatepageideas.com','chudharymobile.com']],
];

/* ---------- Shared process ---------- */
$process = [
  ['Discover', 'We talk through your goals, features, budget and timeline, on WhatsApp, email or a call.'],
  ['Design & build', 'I build on a staging site so you can review progress before anything goes live.'],
  ['Launch', 'Domain, hosting, SSL, speed and SEO basics set up, then a clean staging-to-live deployment.'],
  ['Care', 'Optional monthly retainer for updates, backups, security, speed, SEO and content changes.'],
];

/* ---------- Service landing pages ---------- */
$services = [

  'custom-website-developer' => [
    'nav'   => 'Custom websites',
    'title' => 'Custom Website Developer – PHP &amp; MySQL Web Apps | Shahrukh',
    'desc'  => 'Hand-coded websites and web apps in PHP, MySQL and JavaScript, built to fit your business exactly. Custom systems, admin panels, integrations and hosting.',
    'h1'    => 'Custom website &amp; web app developer',
    'kicker'=> 'Custom Website Developer · PHP · MySQL · JavaScript',
    'intro' => 'I hand-code websites and web applications in PHP, MySQL, HTML, CSS and JavaScript, built exactly around how your business works, with no page builder limits and no bloat.',
    'deliver' => [
      ['Business websites, coded from scratch', 'Fast, responsive and SEO-ready, with clean markup that loads quickly on mobile.'],
      ['Web apps &amp; admin panels', 'Dashboards, user logins, records, reports and the tools your team uses every day.'],
      ['Custom PHP/MySQL systems', 'Point-of-sale, booking, ledger and management systems built around your workflow.'],
      ['Integrations', 'Payments (Stripe, PayPal, JazzCash), WhatsApp messaging, Google Maps and REST APIs.'],
      ['Printing &amp; scanning', 'Thermal receipt printing and barcode/IMEI scanning straight from the browser.'],
      ['Hosting &amp; deployment', 'Server, domain, SSL and email set up on Hostinger, cPanel, Cloudways or DigitalOcean.'],
    ],
    'proof' => [
      ['Used daily', 'Retail POS &amp; shop management system', 'A complete point-of-sale web app for a mobile phone shop: IMEI scanning, sales with warranty, battery health and partial payments, 58mm thermal receipts, WhatsApp bill sharing, customer ledger, repairs, expenses, dashboard and JSON backup.'],
      ['2-way WhatsApp', 'WhatsApp booking form plugin', 'Shortcode booking form with its own database table, an admin panel to confirm or cancel, and instant WhatsApp alerts to both admin and customer through the Ultramsg API.'],
    ],
    'stack' => ['PHP','MySQL','JavaScript (ES6+)','jQuery','HTML5','CSS3','REST API','html5-qrcode','Ultramsg API','Git','VS Code'],
    'sites' => ['chudharymobile.com'],
    'faq' => [
      ['Should I choose a custom website or WordPress?', 'Choose custom when you need specific features, a system around your workflow, or maximum speed. Choose WordPress when you want to edit content yourself and use ready-made plugins. I build both, so I will recommend whichever fits your goals and budget.'],
      ['Can you build a system like a POS, booking or management tool?', 'Yes. I built and run a full PHP/MySQL point-of-sale system with IMEI scanning, warranty tracking, partial payments, thermal receipts, WhatsApp bills, a customer ledger and a dashboard. I can build a system shaped around your business in the same way.'],
      ['Do you host and maintain custom websites?', 'Yes. I set up domains, DNS, SSL, email and servers on Hostinger, cPanel, Cloudways, SiteGround or DigitalOcean, and offer monthly retainers for updates, backups and changes.'],
    ],
  ],

  'wordpress-woocommerce-developer' => [
    'nav'   => 'WordPress &amp; WooCommerce',
    'title' => 'WordPress &amp; WooCommerce Developer | Shahrukh Chudhary',
    'desc'  => 'WordPress and WooCommerce developer with 5+ years and 40+ live client sites. Custom themes, plugins, online stores, multi-vendor marketplaces and maintenance.',
    'h1'    => 'WordPress &amp; WooCommerce developer',
    'kicker'=> 'WordPress Developer · WooCommerce · Marketplaces',
    'intro' => 'With 5+ years of WordPress experience and 40+ live client sites on monthly retainer, I build custom themes, plugins and WooCommerce stores, and keep them fast, secure and up to date.',
    'deliver' => [
      ['Custom WordPress themes', 'Figma and XD designs turned into pixel-perfect, responsive themes.'],
      ['Plugin development', 'Custom plugins when an off-the-shelf one does not fit, built with the WordPress REST API.'],
      ['WooCommerce stores', 'Online shops with Stripe, PayPal and JazzCash payments, shipping and stock.'],
      ['Multi-vendor marketplaces', 'Dokan marketplaces with Stripe Connect and automated commission payouts.'],
      ['Speed &amp; SEO', 'WP Rocket, LiteSpeed, Cloudflare CDN, Yoast, Rank Math and GA4 set up properly.'],
      ['Maintenance retainers', 'Updates, plugins, hosting, security, performance, SEO and content every month.'],
    ],
    'proof' => [
      ['50+ vendors', 'Multi-vendor eCommerce marketplace', 'WooCommerce and Dokan marketplace with 50+ vendors onboarded, automated commission payouts via Stripe Connect and JazzCash, with the full server set up and deployed on Cloudways from scratch.'],
      ['40+ live sites', 'Monthly retainers across Europe', 'Development, plugins, hosting, performance, security, SEO and content for 40+ live client websites in Spain, Denmark, Sweden and Pakistan.'],
    ],
    'stack' => ['WordPress','WooCommerce','Dokan','Custom themes','Plugin development','REST API','WP-CLI','Elementor Pro','Divi','ACF','Stripe','PayPal','JazzCash','WP Rocket','LiteSpeed','Cloudflare','Yoast','Rank Math'],
    'sites' => ['euromarketmalaga.com','marketinggroupmalaga.com','foodbroker.es','nordicfood.es','bolighushave.dk','wellnesspro.dk'],
    'faq' => [
      ['Do you offer monthly WordPress maintenance?', 'Yes. My monthly retainers cover WordPress and plugin updates, hosting, backups, security, speed, SEO and content changes. I currently look after 40+ live client sites this way.'],
      ['Which payment gateways can you set up in WooCommerce?', 'Stripe, Stripe Connect (for marketplace payouts), PayPal and JazzCash, plus other gateways your market needs.'],
      ['Can you take over an existing WordPress site?', 'Yes. I start by reviewing the hosting, theme and plugins, fix anything urgent, then take over updates and improvements.'],
    ],
  ],

  'real-estate-website-developer' => [
    'nav'   => 'Real estate websites',
    'title' => 'Real Estate Website &amp; Property Portal Developer | Shahrukh',
    'desc'  => 'Real estate websites and property portals with map search, ACF listings, CRM lead routing and AI follow-ups. Trusted by agencies on the Costa del Sol, Spain.',
    'h1'    => 'Real estate website &amp; property portal developer',
    'kicker'=> 'Real Estate Web Developer · Costa del Sol · Europe',
    'intro' => 'I build property portals and real estate websites for agencies, many of them on Spain\'s Costa del Sol, with fast property search, maps, and leads that go straight to your CRM.',
    'deliver' => [
      ['Advanced property search', 'AJAX filters for price, location, type and features without page reloads.'],
      ['Google Maps', 'Map search and property locations using the Google Maps API.'],
      ['ACF-powered listings', 'Easy-to-edit listing pages built with Advanced Custom Fields.'],
      ['Enquiry routing to your CRM', 'Every enquiry captured and sent to the right person and system.'],
      ['AI lead automation', 'New leads qualified, routed and followed up automatically with personalised emails.'],
      ['Holiday rentals', 'Hostaway booking calendars and availability for vacation rental portfolios.'],
    ],
    'proof' => [
      ['3,500+ listings', 'Real estate portal with AI lead automation', 'A portal with 3,500+ property listings and map search. An AI pipeline built with Make and the OpenAI API qualifies and routes new leads, sends personalised follow-ups and logs everything to the CRM with zero manual effort.'],
      ['24/7', 'AI chatbot for property questions', 'An AI chatbot answers property listing questions around the clock, with automated WhatsApp follow-ups and appointment booking, saving 15+ hours of manual work every week.'],
    ],
    'stack' => ['WordPress','ACF','Google Maps API','AJAX search','Property listing plugins','Lead capture','CRM integration','Make','OpenAI API','Hostaway API'],
    'sites' => ['malagaholidayhomessales.com','spainforlife.com','casaconnect.es','findarealestate.es','malagaferieboligudlejning.dk','spainholiday.eu'],
    'faq' => [
      ['Can property enquiries go straight into my CRM?', 'Yes. I route website enquiries to your CRM and can add AI automation that qualifies each lead and sends a personalised follow-up email automatically.'],
      ['Do you work with agencies in Spain?', 'Yes. Many of my clients are real estate and holiday rental businesses on the Costa del Sol, including malagaholidayhomessales.com, spainforlife.com and casaconnect.es.'],
      ['Can you handle large numbers of listings?', 'Yes. One portal I built handles 3,500+ property listings with map search and fast filtering.'],
    ],
  ],

  'hostaway-integration' => [
    'nav'   => 'Hostaway integration',
    'title' => 'Hostaway WordPress Integration Developer | Shahrukh Chudhary',
    'desc'  => 'Hostaway integration for WordPress: live booking calendars, availability widgets and real-time API sync, with Airbnb, Booking.com and VRBO kept in step.',
    'h1'    => 'Hostaway integration for WordPress',
    'kicker'=> 'Hostaway Integration Expert · Vacation Rentals',
    'intro' => 'I connect vacation rental and real estate websites to Hostaway, so your own site shows live availability and booking calendars, in sync with Airbnb, Booking.com and VRBO.',
    'deliver' => [
      ['Booking calendar embed', 'Hostaway\'s live booking calendar placed on your property pages.'],
      ['Availability widgets', 'Up-to-date availability shown wherever guests are browsing.'],
      ['Custom Hostaway API connection', 'Real-time sync between your WordPress listing pages and Hostaway\'s PMS.'],
      ['Channel sync', 'Airbnb, Booking.com and VRBO kept in step through Hostaway\'s channel manager and iCal.'],
      ['Automated guest communication', 'Booking confirmations and messages automated with Make, Zapier or WhatsApp.'],
      ['Fast, reliable hosting', 'Set up and tuned on Cloudways or your preferred host.'],
    ],
    'proof' => [
      ['3 channels in sync', 'Hostaway-powered vacation rental site', 'Embedded a live Hostaway booking calendar and synced availability across Airbnb, Booking.com and VRBO through Hostaway\'s channel manager, using a custom calendar widget and iCal sync, hosted on Cloudways.'],
    ],
    'stack' => ['Hostaway API','Booking calendar embed','Channel manager sync','iCal','Availability widgets','WordPress','PHP','Make','Zapier','Cloudways'],
    'sites' => [],
    'faq' => [
      ['Will my website show the same availability as Airbnb and Booking.com?', 'Yes. Availability comes from Hostaway, which keeps Airbnb, Booking.com and VRBO in step through its channel manager, so your website, the channels and your PMS all match.'],
      ['Do I need a Hostaway account?', 'Yes. The integration connects your website to your own Hostaway account through its calendar embed and API.'],
      ['Can you connect Hostaway to an existing WordPress site?', 'Yes. I can add booking calendars, availability widgets and API-driven listing pages to your current site without rebuilding it.'],
    ],
  ],

  'ai-automation' => [
    'nav'   => 'AI automation',
    'title' => 'AI Automation Developer – OpenAI, Make &amp; Zapier | Shahrukh',
    'desc'  => 'AI automation with OpenAI, Make, Zapier and n8n: lead follow-ups, AI chatbots, booking confirmations and reports that save hours of manual work every week.',
    'h1'    => 'AI automation that saves hours every week',
    'kicker'=> 'AI Automation · OpenAI · Make · Zapier · n8n',
    'intro' => 'I connect your website, CRM, email and WhatsApp with OpenAI, Make, Zapier and n8n, so leads, bookings, content and reports run themselves while you focus on the business.',
    'deliver' => [
      ['Lead follow-ups', 'New leads qualified, routed and answered with personalised emails automatically.'],
      ['AI chatbots', 'A chatbot that answers questions about your listings or products 24/7.'],
      ['WhatsApp automation', 'Automated follow-ups, booking alerts and appointment reminders on WhatsApp.'],
      ['Booking confirmations', 'Confirmations and guest messages sent the moment a booking comes in.'],
      ['Content generation', 'AI-assisted drafts for listings, posts and product descriptions.'],
      ['Client reporting', 'Reports compiled and delivered automatically on schedule.'],
    ],
    'proof' => [
      ['15+ hours/week', 'AI chatbot &amp; automation suite', 'An AI chatbot answering property listing questions 24/7, with automated WhatsApp follow-ups and appointment booking, built with the OpenAI API, Zapier, WordPress and the WhatsApp Business API.'],
      ['Zero manual effort', 'AI lead pipeline for a real estate portal', 'New leads from a 3,500+ listing portal are qualified, routed and followed up with personalised emails, and logged to the CRM automatically with Make and the OpenAI API.'],
    ],
    'stack' => ['OpenAI API','ChatGPT integration','Make (Integromat)','Zapier','n8n','WhatsApp Business API','Ultramsg API','CRM integration','WordPress'],
    'sites' => [],
    'faq' => [
      ['What can you automate for my business?', 'Lead qualification and follow-ups, chatbots for customer questions, booking confirmations, WhatsApp messages, content drafts and client reports are the most common. If a task is repetitive and follows rules, it can usually be automated.'],
      ['Which tools do you use?', 'OpenAI (ChatGPT) for the AI parts, and Make, Zapier or n8n to connect your website, CRM, email and WhatsApp.'],
      ['How much time can automation save?', 'It depends on the workflow. One AI chatbot and automation suite I built saves a client 15+ hours of manual work every week.'],
    ],
  ],
];

/* ---------- Home page FAQ ---------- */
$homeFaq = [
  ['Where are you based, and do you work with international clients?', 'I am based in Shahkot, Punjab, Pakistan and work remotely with clients across Spain, Denmark, Sweden, Pakistan and the rest of Europe. Most of my 40+ live client sites are in Europe.'],
  ['Do you build custom websites or only WordPress?', 'Both. I hand-code custom websites and web apps in PHP, MySQL and JavaScript, and I build WordPress and WooCommerce sites. I recommend whichever fits your goals and budget.'],
  ['Do you offer monthly website maintenance?', 'Yes. My monthly retainers cover development, plugins, hosting, performance, security, SEO and content updates.'],
  ['Are you available for full-time or contract roles?', 'Yes. I am open to full-time, freelance and contract work, remote or on-site, and available immediately.'],
  ['How do we get started?', 'Message me on WhatsApp at +92 323 670 9920 or email shahrukhchudhary121@gmail.com with a short description of your project, and I will get back to you quickly.'],
];
