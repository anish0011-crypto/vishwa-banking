(function () {
  'use strict';

  const $ = (sel, root = document) => root.querySelector(sel);
  const $$ = (sel, root = document) => Array.from(root.querySelectorAll(sel));
  const csrfToken = $('meta[name="csrf-token"]')?.getAttribute('content') || '';

  function enforceDigits(el, maxLen) {
    if (!el) return;
    el.addEventListener('input', () => {
      el.value = el.value.replace(/\D/g, '').slice(0, maxLen);
    });
  }

  function trimFormInputs(form) {
    $$('input:not([type="file"]):not([type="hidden"]), textarea', form).forEach(el => {
      el.value = el.value.trim();
    });
  }

  async function parseApiResponse(res, defaultErrMsg) {
    const contentType = res.headers.get('content-type') || '';
    const data = contentType.includes('application/json') ? await res.json() : null;

    if (!res.ok) {
      if (res.status === 413) {
        throw new Error('Uploaded file exceeds the server upload limit (max 10 MB).');
      }
      if (res.status === 419) {
        throw new Error('Your session expired. Please refresh the page and try again.');
      }
      if (res.status === 429) {
        throw new Error('Too many requests. Please wait a minute and try again.');
      }
      const msg = data?.errors
        ? Object.values(data.errors).flat().join(' ')
        : (data?.message || defaultErrMsg);
      throw new Error(msg);
    }

    return data;
  }

  /* ---------- Page Loader ---------- */
  const pageLoader = $('#pageLoader');
  if (pageLoader) {
    document.body.classList.add('is-loading');
    let navFallbackTimer = null;

    const hideLoader = () => {
      if (navFallbackTimer) {
        clearTimeout(navFallbackTimer);
        navFallbackTimer = null;
      }
      pageLoader.classList.add('is-hidden');
      document.body.classList.remove('is-loading');
    };

    if (document.readyState === 'complete') {
      requestAnimationFrame(hideLoader);
    } else {
      window.addEventListener('load', () => setTimeout(hideLoader, 220), { once: true });
      setTimeout(hideLoader, 3500);
    }

    window.addEventListener('pageshow', e => {
      if (e.persisted) hideLoader();
    });

    document.addEventListener('click', e => {
      const link = e.target.closest('a[href]');
      if (!link) return;
      if (e.metaKey || e.ctrlKey || e.shiftKey || e.altKey || e.button !== 0) return;
      if (link.hasAttribute('download') || (link.target && link.target !== '_self')) return;

      const rawHref = link.getAttribute('href') || '';
      if (!rawHref || rawHref.startsWith('#') || rawHref.startsWith('tel:') || rawHref.startsWith('mailto:') || rawHref.startsWith('javascript:')) {
        return;
      }

      try {
        const dest = new URL(link.href, window.location.href);
        if (dest.origin !== window.location.origin) return;
        if (dest.pathname === window.location.pathname && dest.search === window.location.search && dest.hash) return;
        pageLoader.classList.remove('is-hidden');
        navFallbackTimer = setTimeout(hideLoader, 8000);
      } catch {
        // Ignore malformed URLs
      }
    });
  }

  /* ---------- Frozen navbar height + scroll state + back to top ---------- */
  const nav = $('#mainNav');
  const menu = $('#navMenu');
  const toTop = $('#backToTop');

  function syncNavHeight() {
    if (!nav) return;
    if (menu && menu.classList.contains('show')) return;
    const h = nav.offsetHeight;
    if (h > 0) {
      document.documentElement.style.setProperty('--nav-height', h + 'px');
    }
  }
  syncNavHeight();
  window.addEventListener('resize', syncNavHeight, { passive: true });
  window.addEventListener('load', syncNavHeight, { once: true });

  function onScroll() {
    const y = window.scrollY;
    if (nav) nav.classList.toggle('scrolled', y > 36);
    if (toTop) toTop.classList.toggle('show', y > 500);
  }
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();
  if (toTop) {
    toTop.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
  }

  /* ---------- Close mobile menu on link click / outside click / Escape ---------- */
  if (menu) {
    const closeMobileMenu = () => {
      if (menu.classList.contains('show')) {
        bootstrap.Collapse.getOrCreateInstance(menu).hide();
      }
    };
    $$('#navMenu .nav-link, #navMenu .btn').forEach(link => {
      link.addEventListener('click', closeMobileMenu);
    });
    document.addEventListener('click', e => {
      if (menu.classList.contains('show') && nav && !nav.contains(e.target)) {
        closeMobileMenu();
      }
    });
    document.addEventListener('keydown', e => {
      if (e.key === 'Escape') closeMobileMenu();
    });
  }

  /* ---------- Home section scroll-spy (keeps Home & Careers mutually exclusive) ---------- */
  const joinSection = $('#join');
  const careersNavLink = $('#navMenu .nav-link[href="#join"]');
  const homeNavLink = careersNavLink ? $('#navMenu .nav-link.active') : null;
  if (joinSection && careersNavLink) {
    const spy = new IntersectionObserver(entries => {
      entries.forEach(entry => {
        const inJoin = entry.isIntersecting;
        careersNavLink.classList.toggle('active', inJoin);
        if (homeNavLink) homeNavLink.classList.toggle('active', !inJoin);
      });
    }, { rootMargin: '-40% 0px -45% 0px' });
    spy.observe(joinSection);
  }

  /* ---------- Scroll reveal ---------- */
  $$('.service-card, .partner-card, .why-item, .commit-card, .profile-card, .timeline-item, .testi-card, .calc-card, .contact-info, .contact-form, .join-form, .accordion-item, .section-head')
    .forEach(el => el.classList.add('reveal'));
  const reveal = new IntersectionObserver((entries, obs) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('in-view');
        obs.unobserve(entry.target);
      }
    });
  }, { threshold: 0.1 });
  $$('.reveal').forEach(el => reveal.observe(el));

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

  /* ---------- Image fallbacks (initials / icons) ---------- */
  $$('.team-avatar img, .testi-photo img').forEach(img => {
    const fallback = () => {
      img.parentElement.textContent = img.parentElement.dataset.initials || '';
    };
    if (img.complete && img.naturalWidth === 0) fallback();
    img.addEventListener('error', fallback);
  });

  $$('.partner-logo img').forEach(img => {
    const fallback = () => {
      const box = img.parentElement;
      box.innerHTML = '<i class="bi ' + (box.dataset.icon || 'bi-bank') + '"></i>';
    };
    if (img.complete && img.naturalWidth === 0) fallback();
    img.addEventListener('error', fallback);
  });

  /* ---------- Email OTP verification helper for forms ---------- */
  function setupEmailOtp(form, errorBox, errorTextEl) {
    const purpose = form.dataset.otpPurpose;
    const sendUrl = form.dataset.otpSendUrl;
    const verifyUrl = form.dataset.otpVerifyUrl;
    const emailEl = $('[data-otp-email]', form);
    const sendBtn = $('[data-otp-send]', form);
    const otpBox = $('[data-otp-box]', form);
    const otpCodeEl = $('[data-otp-code]', form);
    const verifyBtn = $('[data-otp-verify]', form);
    const statusEl = $('[data-otp-status]', form);
    const badgeEl = $('[data-otp-badge]', form);

    if (!purpose || !sendUrl || !verifyUrl || !emailEl || !sendBtn || !otpBox || !otpCodeEl || !verifyBtn) {
      return {
        ensureVerified: () => true,
        reset: () => {},
      };
    }

    enforceDigits(otpCodeEl, 6);
    otpCodeEl.addEventListener('keydown', e => {
      if (e.key === 'Enter') {
        e.preventDefault();
        verifyBtn.click();
      }
    });

    let verifiedEmail = '';
    let cooldownTimer = null;

    function setStatus(message, isError = false) {
      if (!statusEl) return;
      statusEl.textContent = message;
      statusEl.className = 'small mt-1 ' + (isError ? 'text-danger fw-semibold' : 'text-success fw-semibold');
    }

    function stopCooldown() {
      if (cooldownTimer) {
        clearInterval(cooldownTimer);
        cooldownTimer = null;
      }
    }

    function startCooldown(seconds) {
      stopCooldown();
      let remaining = seconds;
      sendBtn.disabled = true;
      sendBtn.textContent = `Resend (${remaining}s)`;

      cooldownTimer = setInterval(() => {
        remaining -= 1;
        if (remaining <= 0) {
          stopCooldown();
          sendBtn.disabled = false;
          sendBtn.textContent = 'Resend OTP';
          return;
        }
        sendBtn.textContent = `Resend (${remaining}s)`;
      }, 1000);
    }

    function markUnverified() {
      verifiedEmail = '';
      if (badgeEl) badgeEl.classList.add('d-none');
    }

    function resetOtpState() {
      markUnverified();
      stopCooldown();
      sendBtn.disabled = false;
      sendBtn.textContent = 'Send OTP';
      otpCodeEl.value = '';
      otpBox.classList.add('d-none');
      if (statusEl) statusEl.textContent = '';
    }

    emailEl.addEventListener('input', () => {
      const current = emailEl.value.trim().toLowerCase();
      if (verifiedEmail && current !== verifiedEmail) {
        markUnverified();
        otpBox.classList.remove('d-none');
        setStatus('Email changed. Please verify the new email address.', true);
      }
    });

    sendBtn.addEventListener('click', async () => {
      if (errorBox) errorBox.classList.add('d-none');
      emailEl.value = emailEl.value.trim();

      if (!emailEl.checkValidity()) {
        form.classList.add('was-validated');
        emailEl.focus();
        return;
      }

      const email = emailEl.value.toLowerCase();
      sendBtn.disabled = true;
      sendBtn.textContent = 'Sending...';

      try {
        const res = await fetch(sendUrl, {
          method: 'POST',
          headers: {
            'Accept': 'application/json',
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': csrfToken
          },
          body: JSON.stringify({ email, purpose })
        });
        const data = await parseApiResponse(res, 'Unable to send OTP.');
        markUnverified();
        otpBox.classList.remove('d-none');
        otpCodeEl.value = '';
        otpCodeEl.focus();
        setStatus(data?.message || 'Verification code sent to your email.');
        startCooldown(data?.cooldown || 60);
      } catch (err) {
        otpBox.classList.remove('d-none');
        setStatus(err.message || 'Could not send verification code.', true);
        sendBtn.disabled = false;
        sendBtn.textContent = 'Send OTP';
      }
    });

    verifyBtn.addEventListener('click', async () => {
      const email = emailEl.value.trim().toLowerCase();
      const otp = otpCodeEl.value.trim();

      if (!/^\d{6}$/.test(otp)) {
        setStatus('Please enter the 6-digit OTP sent to your email.', true);
        otpCodeEl.focus();
        return;
      }

      verifyBtn.disabled = true;
      verifyBtn.textContent = 'Verifying...';

      try {
        const res = await fetch(verifyUrl, {
          method: 'POST',
          headers: {
            'Accept': 'application/json',
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': csrfToken
          },
          body: JSON.stringify({ email, purpose, otp })
        });
        const data = await parseApiResponse(res, 'OTP verification failed.');
        verifiedEmail = email;
        stopCooldown();
        sendBtn.disabled = false;
        sendBtn.textContent = 'Verified';
        if (badgeEl) badgeEl.classList.remove('d-none');
        otpBox.classList.add('d-none');
        setStatus(data?.message || 'Email verified successfully!');
      } catch (err) {
        setStatus(err.message || 'Invalid verification code.', true);
      } finally {
        verifyBtn.disabled = false;
        verifyBtn.textContent = 'Verify OTP';
      }
    });

    return {
      ensureVerified() {
        const current = emailEl.value.trim().toLowerCase();
        if (verifiedEmail && current === verifiedEmail) {
          return true;
        }
        otpBox.classList.remove('d-none');
        setStatus('Please click "Send OTP" and verify your email before submitting.', true);
        if (errorBox && errorTextEl) {
          errorTextEl.textContent = 'Please verify your email address with OTP before submitting.';
          errorBox.classList.remove('d-none');
        }
        (otpCodeEl.offsetParent ? sendBtn : emailEl).focus();
        return false;
      },
      reset: resetOtpState,
    };
  }

  /* ---------- Contact form submission (Laravel + MySQL + Email) ---------- */
  const contactForm = $('#contactForm');
  const formSuccess = $('#formSuccess');
  const formError = $('#formError');
  if (contactForm) {
    enforceDigits($('#cPhone'), 10);
    const contactOtp = setupEmailOtp(contactForm, formError, $('#formErrorText'));

    contactForm.addEventListener('submit', async e => {
      e.preventDefault();
      e.stopPropagation();
      if (formSuccess) formSuccess.classList.add('d-none');
      if (formError) formError.classList.add('d-none');

      trimFormInputs(contactForm);

      if (!contactForm.checkValidity()) {
        contactForm.classList.add('was-validated');
        return;
      }

      if (!contactOtp.ensureVerified()) {
        return;
      }

      const submitBtn = contactForm.querySelector('button[type="submit"]');
      const originalText = submitBtn.innerHTML;
      submitBtn.disabled = true;
      submitBtn.textContent = 'Sending...';

      try {
        const res = await fetch(contactForm.action, {
          method: 'POST',
          headers: {
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': csrfToken
          },
          body: new FormData(contactForm)
        });
        const data = await parseApiResponse(res, 'Unable to submit enquiry.');
        if (formSuccess) {
          $('#formSuccessText').textContent = data?.message || 'Your enquiry has been submitted successfully.';
          formSuccess.classList.remove('d-none');
        }
        contactForm.reset();
        contactOtp.reset();
        contactForm.classList.remove('was-validated');
      } catch (err) {
        if (formError) {
          $('#formErrorText').textContent = err.message || 'Something went wrong. Please try again or call us directly.';
          formError.classList.remove('d-none');
        }
      } finally {
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalText;
      }
    });
  }

  /* ---------- Join our team submission (Laravel + MySQL + Email + WhatsApp) ---------- */
  const joinForm = $('#joinForm');
  const joinSuccess = $('#joinSuccess');
  const joinError = $('#joinError');
  if (joinForm) {
    enforceDigits($('#jPhone'), 10);
    enforceDigits($('#jPin'), 6);
    const joinOtp = setupEmailOtp(joinForm, joinError, $('#joinErrorText'));

    const jResume = $('#jResume');
    const jResumeHelp = $('#jResumeHelp');
    const jResumeFeedback = $('#jResumeFeedback');
    const MAX_RESUME_BYTES = 10 * 1024 * 1024;
    const ALLOWED_RESUME_EXT = ['.pdf', '.doc', '.docx'];
    const DEFAULT_RESUME_HELP = 'Accepted formats: PDF, DOC, DOCX (required, up to 10 MB).';

    function validateResumeFile() {
      if (!jResume) return true;
      jResume.setCustomValidity('');
      const file = jResume.files && jResume.files[0];
      if (!file) {
        const msg = 'Please upload your resume (PDF, DOC, or DOCX, up to 10 MB).';
        jResume.setCustomValidity(msg);
        if (jResumeFeedback) jResumeFeedback.textContent = msg;
        if (jResumeHelp) jResumeHelp.textContent = DEFAULT_RESUME_HELP;
        return false;
      }

      const lowerName = file.name.toLowerCase();
      if (!ALLOWED_RESUME_EXT.some(ext => lowerName.endsWith(ext))) {
        const msg = 'Please upload a PDF, DOC, or DOCX file.';
        jResume.setCustomValidity(msg);
        if (jResumeFeedback) jResumeFeedback.textContent = msg;
        if (jResumeHelp) jResumeHelp.textContent = `Selected: ${file.name}`;
        return false;
      }

      if (file.size > MAX_RESUME_BYTES) {
        const sizeMb = (file.size / (1024 * 1024)).toFixed(2);
        const msg = `Resume is ${sizeMb} MB. Maximum allowed size is 10 MB.`;
        jResume.setCustomValidity(msg);
        if (jResumeFeedback) jResumeFeedback.textContent = msg;
        if (jResumeHelp) jResumeHelp.textContent = `Selected: ${file.name} (${sizeMb} MB)`;
        return false;
      }

      const sizeLabel = file.size >= 1024 * 1024
        ? (file.size / (1024 * 1024)).toFixed(2) + ' MB'
        : Math.max(1, Math.round(file.size / 1024)) + ' KB';
      if (jResumeHelp) jResumeHelp.textContent = `Selected: ${file.name} (${sizeLabel})`;
      return true;
    }

    if (jResume) {
      jResume.addEventListener('change', () => {
        if (!validateResumeFile()) {
          joinForm.classList.add('was-validated');
        }
      });
    }

    joinForm.addEventListener('submit', async e => {
      e.preventDefault();
      e.stopPropagation();
      if (joinSuccess) joinSuccess.classList.add('d-none');
      if (joinError) joinError.classList.add('d-none');

      trimFormInputs(joinForm);
      validateResumeFile();

      if (!joinForm.checkValidity()) {
        joinForm.classList.add('was-validated');
        return;
      }

      if (!joinOtp.ensureVerified()) {
        return;
      }

      const submitBtn = joinForm.querySelector('button[type="submit"]');
      const originalText = submitBtn.innerHTML;
      submitBtn.disabled = true;
      submitBtn.textContent = 'Submitting...';

      try {
        const res = await fetch(joinForm.action, {
          method: 'POST',
          headers: {
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': csrfToken
          },
          body: new FormData(joinForm)
        });
        const data = await parseApiResponse(res, 'Unable to submit application.');
        if (data?.whatsapp_url) {
          window.open(data.whatsapp_url, '_blank', 'noopener');
        }
        if (joinSuccess) {
          joinSuccess.classList.remove('d-none');
        }
        joinForm.reset();
        joinOtp.reset();
        if (jResume) jResume.setCustomValidity('');
        if (jResumeHelp) jResumeHelp.textContent = DEFAULT_RESUME_HELP;
        joinForm.classList.remove('was-validated');
      } catch (err) {
        if (joinError) {
          $('#joinErrorText').textContent = err.message || 'Something went wrong. Please try again.';
          joinError.classList.remove('d-none');
        }
      } finally {
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalText;
      }
    });
  }
})();
