(function () {
  'use strict';

  const $ = (sel, root = document) => root.querySelector(sel);
  const $$ = (sel, root = document) => Array.from(root.querySelectorAll(sel));

  /* ---------- Page preloader ---------- */
  const loader = $('#pageLoader');
  if (loader) {
    const startTime = performance.now();
    const minDisplay = 380;
    let hidden = false;

    const hideLoader = () => {
      if (hidden) return;
      hidden = true;
      const elapsed = performance.now() - startTime;
      const delay = Math.max(0, minDisplay - elapsed);
      window.setTimeout(() => loader.classList.add('is-loaded'), delay);
    };

    if (document.readyState === 'complete') {
      hideLoader();
    } else {
      window.addEventListener('load', hideLoader, { once: true });
    }
    // Safety fallback so slow third-party resources never block the page
    window.setTimeout(hideLoader, 2200);

    // Ensure browser back/forward cache never restores a visible loader
    window.addEventListener('pageshow', e => {
      if (e.persisted) {
        hidden = true;
        loader.classList.add('is-loaded');
      }
    });

    // Show loader briefly when navigating to another page on the site
    $$('a[href]').forEach(link => {
      link.addEventListener('click', e => {
        if (e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
        const href = link.getAttribute('href') || '';
        if (!href || href.startsWith('#') || href.startsWith('tel:') || href.startsWith('mailto:') || href.startsWith('javascript:')) return;
        if (link.target === '_blank' || link.hasAttribute('download')) return;
        let url;
        try { url = new URL(link.href, window.location.href); } catch { return; }
        if (url.origin !== window.location.origin) return;
        if (url.pathname === window.location.pathname && url.hash) return;

        e.preventDefault();
        loader.classList.remove('is-loaded');
        window.setTimeout(() => { window.location.href = link.href; }, 220);
      });
    });
  }

  /* ---------- Footer year ---------- */
  const yearEl = $('#year');
  if (yearEl) yearEl.textContent = new Date().getFullYear();

  /* ---------- Navbar shrink + back to top ---------- */
  const nav = $('#mainNav');
  const toTop = $('#backToTop');
  function onScroll() {
    const y = window.scrollY;
    if (nav) nav.classList.toggle('scrolled', y > 40);
    if (toTop) toTop.classList.toggle('show', y > 500);
  }
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();
  if (toTop) toTop.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));

  /* ---------- Close mobile menu on link click ---------- */
  const menu = $('#navMenu');
  if (menu) {
    $$('#navMenu .nav-link, #navMenu .btn').forEach(link => {
      link.addEventListener('click', () => {
        if (menu.classList.contains('show')) {
          bootstrap.Collapse.getOrCreateInstance(menu).hide();
        }
      });
    });
  }

  /* ---------- Active nav link on scroll ---------- */
  const sections = $$('header[id], section[id]');
  const links = $$('#navMenu .nav-link[href^="#"]');
  const spy = new IntersectionObserver(entries => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        links.forEach(l => l.classList.toggle('active', l.getAttribute('href') === '#' + entry.target.id));
      }
    });
  }, { rootMargin: '-45% 0px -50% 0px' });
  sections.forEach(s => spy.observe(s));

  /* ---------- Scroll reveal ---------- */
  const revealTargets = $$('.service-card, .why-item, .step-card, .side-card, .commit-card, .profile-card, .timeline-item, .testi-card, .calc-card, .contact-info, .contact-form, .accordion-item, .section-head');
  revealTargets.forEach(el => el.classList.add('reveal'));
  const reveal = new IntersectionObserver((entries, obs) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('in-view');
        obs.unobserve(entry.target);
      }
    });
  }, { threshold: 0.03, rootMargin: '0px 0px -15px 0px' });
  revealTargets.forEach(el => reveal.observe(el));

  /* ---------- Animated counters ---------- */
  const counters = $$('.counter');
  const counterObs = new IntersectionObserver((entries, obs) => {
    entries.forEach(entry => {
      if (!entry.isIntersecting) return;
      const el = entry.target;
      const target = +el.dataset.target;
      const duration = 1600;
      const start = performance.now();
      (function tick(now) {
        const p = Math.min((now - start) / duration, 1);
        const eased = 1 - Math.pow(1 - p, 3);
        el.textContent = Math.floor(eased * target).toLocaleString('en-IN');
        if (p < 1) requestAnimationFrame(tick);
      })(start);
      obs.unobserve(el);
    });
  }, { threshold: 0.5 });
  counters.forEach(c => counterObs.observe(c));

  /* ---------- EMI calculator ---------- */
  const amountEl = $('#loanAmount');
  const rateEl = $('#loanRate');
  const tenureEl = $('#loanTenure');
  const inr = new Intl.NumberFormat('en-IN', { style: 'currency', currency: 'INR', maximumFractionDigits: 0 });

  function calcEmi() {
    const P = +amountEl.value;
    const annual = +rateEl.value;
    const years = +tenureEl.value;
    const n = years * 12;
    const r = annual / 12 / 100;

    const emi = r === 0 ? P / n : (P * r * Math.pow(1 + r, n)) / (Math.pow(1 + r, n) - 1);
    const total = emi * n;
    const interest = total - P;

    $('#amountOut').textContent = inr.format(P);
    $('#rateOut').textContent = annual.toFixed(2).replace(/\.?0+$/, '') + '%';
    $('#tenureOut').textContent = years + (years === 1 ? ' year' : ' years');
    $('#emiOut').textContent = inr.format(Math.round(emi));
    $('#interestOut').textContent = inr.format(Math.round(interest));
    $('#totalOut').textContent = inr.format(Math.round(total));
  }
  if (amountEl && rateEl && tenureEl) {
    [amountEl, rateEl, tenureEl].forEach(el => el.addEventListener('input', calcEmi));
    calcEmi();
  }

  /* ---------- Contact form validation ---------- */
  const form = $('#contactForm');
  const success = $('#formSuccess');
  if (form) form.addEventListener('submit', e => {
    e.preventDefault();
    e.stopPropagation();
    success.classList.add('d-none');
    if (form.checkValidity()) {
      // Opens the visitor's email app with the enquiry pre-filled, addressed to the business email.
      // For automatic delivery without an email app, connect a service such as Formspree instead.
      const name = $('#cName').value.trim();
      const phone = $('#cPhone').value.trim();
      const service = $('#cService').value;
      const message = $('#cMessage').value.trim();
      const subject = 'Website enquiry: ' + service;
      const body = 'Name: ' + name + '\nMobile: ' + phone + '\nService: ' + service + '\n\n' + message;
      window.location.href = 'mailto:vishwajeetbankingpoint@gmail.com?subject=' +
        encodeURIComponent(subject) + '&body=' + encodeURIComponent(body);
      success.classList.remove('d-none');
      form.reset();
      form.classList.remove('was-validated');
    } else {
      form.classList.add('was-validated');
    }
  });
})();
