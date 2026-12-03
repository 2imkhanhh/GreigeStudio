/* ==========================================================================
   GREIGE STUDIO — Main Interactive Script (Vanilla ES6+)
   Handles: Header scroll, Mobile Drawer, Scroll Reveal, Gallery Lightbox,
            Services Category Filter, FAQ Accordion, Contact Form Validation
   ========================================================================== */

'use strict';

document.addEventListener('DOMContentLoaded', () => {
  initStickyHeader();
  initMobileDrawer();
  initScrollReveal();
  initGalleryLightbox();
  initServicesFilter();
  initFaqAccordion();
  initContactForm();
});

/* --------------------------------------------------------------------------
   1. Sticky Header Scroll State
   -------------------------------------------------------------------------- */
function initStickyHeader() {
  const header = document.getElementById('site-header');
  if (!header) return;

  const updateHeader = () => {
    header.classList.toggle('is-scrolled', window.scrollY > 12);
  };

  updateHeader();
  window.addEventListener('scroll', updateHeader, { passive: true });
}

/* --------------------------------------------------------------------------
   2. Responsive Mobile Navigation Drawer
   -------------------------------------------------------------------------- */
function initMobileDrawer() {
  const toggleBtn = document.getElementById('menu-toggle');
  const closeBtn = document.getElementById('mobile-drawer-close');
  const drawer = document.getElementById('mobile-drawer');
  const backdrop = document.getElementById('mobile-drawer-backdrop');

  if (!toggleBtn || !drawer || !backdrop) return;

  const drawerLinks = drawer.querySelectorAll('a');
  let isOpen = false;

  const preventBackgroundTouchScroll = (event) => {
    if (!isOpen) return;
    if (!drawer.contains(event.target) || drawer.scrollHeight <= drawer.clientHeight) {
      event.preventDefault();
    }
  };

  const setDrawerState = (open) => {
    isOpen = open;
    drawer.classList.toggle('is-open', open);
    backdrop.classList.toggle('is-open', open);
    document.documentElement.classList.toggle('no-scroll', open);
    document.body.classList.toggle('no-scroll', open);
    toggleBtn.setAttribute('aria-expanded', String(open));
    drawer.setAttribute('aria-hidden', String(!open));
    backdrop.setAttribute('aria-hidden', String(!open));

    if (open) {
      document.addEventListener('touchmove', preventBackgroundTouchScroll, { passive: false });
      if (closeBtn) closeBtn.focus();
    } else {
      document.removeEventListener('touchmove', preventBackgroundTouchScroll);
      toggleBtn.focus();
    }
  };

  toggleBtn.addEventListener('click', () => setDrawerState(!isOpen));

  if (closeBtn) {
    closeBtn.addEventListener('click', () => setDrawerState(false));
  }

  backdrop.addEventListener('click', () => setDrawerState(false));

  drawerLinks.forEach((link) => {
    link.addEventListener('click', () => {
      if (isOpen) setDrawerState(false);
    });
  });

  document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && isOpen) {
      setDrawerState(false);
    }
  });

  window.addEventListener('resize', () => {
    if (window.innerWidth > 1024 && isOpen) {
      setDrawerState(false);
    }
  });
}

/* --------------------------------------------------------------------------
   3. Subtle Scroll-Reveal via IntersectionObserver
   -------------------------------------------------------------------------- */
function initScrollReveal() {
  const elements = document.querySelectorAll('.reveal');
  if (!elements.length) return;

  const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if (prefersReducedMotion || !('IntersectionObserver' in window)) {
    elements.forEach((el) => el.classList.add('is-visible'));
    return;
  }

  document.documentElement.classList.add('js-ready');

  const observer = new IntersectionObserver(
    (entries, obs) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible');
          obs.unobserve(entry.target);
        }
      });
    },
    {
      threshold: 0.1,
      rootMargin: '0px 0px -36px 0px',
    }
  );

  elements.forEach((el) => observer.observe(el));
}

/* --------------------------------------------------------------------------
   4. Studio Gallery Lightbox (Home Page)
   -------------------------------------------------------------------------- */
function initGalleryLightbox() {
  const lightbox = document.getElementById('gallery-lightbox');
  const triggers = Array.from(document.querySelectorAll('[data-lightbox-src]'));

  if (!lightbox || !triggers.length) return;

  const lightboxImg = document.getElementById('lightbox-image');
  const lightboxCaption = document.getElementById('lightbox-caption');
  const lightboxCounter = document.getElementById('lightbox-counter');
  const closeBtn = document.getElementById('lightbox-close');
  const prevBtn = document.getElementById('lightbox-prev');
  const nextBtn = document.getElementById('lightbox-next');

  let currentIndex = 0;
  let lastTrigger = null;

  const formatCounter = (index, total) => {
    const num = String(index + 1).padStart(2, '0');
    const sum = String(total).padStart(2, '0');
    return `${num} / ${sum}`;
  };

  const renderSlide = (index) => {
    const total = triggers.length;
    currentIndex = (index + total) % total;
    const item = triggers[currentIndex];
    const src = item.getAttribute('data-lightbox-src') || '';
    const caption = item.getAttribute('data-lightbox-caption') || '';
    const imgEl = item.querySelector('img');
    const altText = imgEl ? imgEl.getAttribute('alt') || caption : caption;

    if (lightboxImg) {
      lightboxImg.src = src;
      lightboxImg.alt = altText;
    }
    if (lightboxCaption) {
      lightboxCaption.textContent = caption;
    }
    if (lightboxCounter) {
      lightboxCounter.textContent = formatCounter(currentIndex, total);
    }
  };

  const openLightbox = (index, triggerEl) => {
    lastTrigger = triggerEl;
    renderSlide(index);
    lightbox.classList.add('is-open');
    lightbox.setAttribute('aria-hidden', 'false');
    document.documentElement.classList.add('no-scroll');
    document.body.classList.add('no-scroll');
    if (closeBtn) closeBtn.focus();
  };

  const closeLightbox = () => {
    lightbox.classList.remove('is-open');
    lightbox.setAttribute('aria-hidden', 'true');
    document.documentElement.classList.remove('no-scroll');
    document.body.classList.remove('no-scroll');
    if (lastTrigger) lastTrigger.focus();
  };

  triggers.forEach((trigger, index) => {
    trigger.addEventListener('click', () => openLightbox(index, trigger));
  });

  if (closeBtn) {
    closeBtn.addEventListener('click', closeLightbox);
  }
  if (prevBtn) {
    prevBtn.addEventListener('click', () => renderSlide(currentIndex - 1));
  }
  if (nextBtn) {
    nextBtn.addEventListener('click', () => renderSlide(currentIndex + 1));
  }

  lightbox.addEventListener('click', (event) => {
    if (event.target === lightbox) {
      closeLightbox();
    }
  });

  document.addEventListener('keydown', (event) => {
    if (!lightbox.classList.contains('is-open')) return;

    if (event.key === 'Escape') {
      closeLightbox();
    } else if (event.key === 'ArrowLeft') {
      renderSlide(currentIndex - 1);
    } else if (event.key === 'ArrowRight') {
      renderSlide(currentIndex + 1);
    }
  });
}

/* --------------------------------------------------------------------------
   5. Services Category Filter Pills (Services Page)
   -------------------------------------------------------------------------- */
function initServicesFilter() {
  const pills = Array.from(document.querySelectorAll('.filter-pill[data-filter]'));
  const categories = Array.from(document.querySelectorAll('.service-category[data-category]'));
  const menuSection = document.querySelector('.services-menu-section');

  if (!pills.length || !categories.length) return;

  pills.forEach((pill) => {
    pill.addEventListener('click', () => {
      const selected = pill.getAttribute('data-filter');

      pills.forEach((btn) => {
        const isCurrent = btn === pill;
        btn.classList.toggle('is-active', isCurrent);
        btn.setAttribute('aria-selected', String(isCurrent));
      });

      categories.forEach((section) => {
        const cat = section.getAttribute('data-category');
        const shouldShow = selected === 'all' || cat === selected;
        section.classList.toggle('is-hidden', !shouldShow);
        if (shouldShow) {
          section.classList.add('is-visible');
        }
      });

      if (menuSection) {
        const headerOffset = window.innerWidth <= 767 ? 132 : 148;
        const targetTop = menuSection.getBoundingClientRect().top + window.scrollY - headerOffset;
        if (window.scrollY > targetTop) {
          window.scrollTo({ top: Math.max(0, targetTop), behavior: 'smooth' });
        }
      }
    });
  });
}

/* --------------------------------------------------------------------------
   6. Minimalist Custom FAQ Accordion (FAQ Page)
   -------------------------------------------------------------------------- */
function initFaqAccordion() {
  const accordion = document.querySelector('[data-accordion]');
  if (!accordion) return;

  const items = Array.from(accordion.querySelectorAll('.faq-item'));

  items.forEach((item) => {
    const trigger = item.querySelector('.faq-trigger');
    if (!trigger) return;

    trigger.addEventListener('click', () => {
      const wasOpen = item.classList.contains('is-open');

      items.forEach((other) => {
        other.classList.remove('is-open');
        const otherTrigger = other.querySelector('.faq-trigger');
        if (otherTrigger) {
          otherTrigger.setAttribute('aria-expanded', 'false');
        }
      });

      if (!wasOpen) {
        item.classList.add('is-open');
        trigger.setAttribute('aria-expanded', 'true');
      }
    });
  });
}

/* --------------------------------------------------------------------------
   7. Contact Form Validation & Inline Confirmation (Contact Page)
   -------------------------------------------------------------------------- */
function initContactForm() {
  const form = document.getElementById('contact-form');
  if (!form) return;

  const nameInput = document.getElementById('contact-name');
  const emailInput = document.getElementById('contact-email');
  const phoneInput = document.getElementById('contact-phone');
  const messageInput = document.getElementById('contact-message');
  const statusBox = document.getElementById('form-status');

  const errorMap = {
    name: document.getElementById('error-name'),
    email: document.getElementById('error-email'),
    phone: document.getElementById('error-phone'),
    message: document.getElementById('error-message'),
  };

  const setFieldError = (input, key, message) => {
    const field = input ? input.closest('.form-field') : null;
    if (field) {
      field.classList.toggle('has-error', Boolean(message));
    }
    if (errorMap[key]) {
      errorMap[key].textContent = message;
    }
  };

  const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;

  const validateField = (key) => {
    if (key === 'name' && nameInput) {
      const val = nameInput.value.trim();
      if (!val) {
        setFieldError(nameInput, 'name', 'Please enter your name.');
        return false;
      }
      if (val.length < 2) {
        setFieldError(nameInput, 'name', 'Please enter at least 2 characters.');
        return false;
      }
      setFieldError(nameInput, 'name', '');
      return true;
    }

    if (key === 'email' && emailInput) {
      const val = emailInput.value.trim();
      if (!val) {
        setFieldError(emailInput, 'email', 'Please enter your email address.');
        return false;
      }
      if (!emailRegex.test(val)) {
        setFieldError(emailInput, 'email', 'Please enter a valid email address.');
        return false;
      }
      setFieldError(emailInput, 'email', '');
      return true;
    }

    if (key === 'phone' && phoneInput) {
      const val = phoneInput.value.trim();
      if (val) {
        const digits = val.replace(/\D/g, '');
        if (digits.length < 7) {
          setFieldError(phoneInput, 'phone', 'Please enter a valid phone number.');
          return false;
        }
      }
      setFieldError(phoneInput, 'phone', '');
      return true;
    }

    if (key === 'message' && messageInput) {
      const val = messageInput.value.trim();
      if (!val) {
        setFieldError(messageInput, 'message', 'Please enter your message.');
        return false;
      }
      if (val.length < 10) {
        setFieldError(messageInput, 'message', 'Please share a few more details (at least 10 characters).');
        return false;
      }
      setFieldError(messageInput, 'message', '');
      return true;
    }

    return true;
  };

  [
    [nameInput, 'name'],
    [emailInput, 'email'],
    [phoneInput, 'phone'],
    [messageInput, 'message'],
  ].forEach(([input, key]) => {
    if (!input) return;
    input.addEventListener('input', () => {
      if (input.closest('.form-field')?.classList.contains('has-error')) {
        validateField(key);
      }
      if (statusBox && statusBox.classList.contains('is-visible')) {
        statusBox.classList.remove('is-visible');
      }
    });
  });

  form.addEventListener('submit', (event) => {
    event.preventDefault();

    const isNameValid = validateField('name');
    const isEmailValid = validateField('email');
    const isPhoneValid = validateField('phone');
    const isMessageValid = validateField('message');

    if (!isNameValid || !isEmailValid || !isPhoneValid || !isMessageValid) {
      const firstInvalid = form.querySelector('.has-error .form-input, .has-error .form-textarea');
      if (firstInvalid) firstInvalid.focus();
      return;
    }

    const guestName = nameInput ? nameInput.value.trim() : '';
    if (statusBox) {
      statusBox.textContent = `Thank you, ${guestName}. Your message has been received by Greige Studio. For immediate assistance, please call or text (925) 837-1471.`;
      statusBox.classList.add('is-visible');
    }

    form.reset();
  });
}

