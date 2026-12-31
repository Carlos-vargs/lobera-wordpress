const toggle = document.querySelector('.nav__toggle');
const menu = document.getElementById('menu');
const setMenu = (open) => {
  menu.classList.toggle('is-open', open);
  toggle.setAttribute('aria-expanded', String(open));
};
toggle?.addEventListener('click', () => setMenu(!menu.classList.contains('is-open')));
menu?.addEventListener('click', (e) => e.target.closest('a') && setMenu(false));

// Servicios: el que está bajo el cursor o con foco se despliega.
const services = document.querySelectorAll('.service');
services.forEach((item) => ['pointerenter', 'focusin'].forEach((type) =>
  item.addEventListener(type, () => services.forEach((s) => s.classList.toggle('is-open', s === item)))));

// Testimonios: avanzan solos; se detienen con el cursor, el foco o fuera de pantalla.
const slider = document.querySelector('.slider');
if (slider) {
  const slides = [...slider.querySelectorAll('.quote')];
  const [prev, next] = document.querySelectorAll('.slider__nav button');
  const section = slider.closest('.clients');
  let index = 0;
  let timer;
  let hover = false;
  let visible = false;
  const go = (i) => {
    index = (i + slides.length) % slides.length;
    slides.forEach((s, n) => s.classList.toggle('is-active', n === index));
    prev.disabled = index === 0;
    // Las tarjetas anteriores a la activa están inactivas: 410px en escritorio (ver main.css).
    const gap = parseFloat(getComputedStyle(slider).columnGap) || 0;
    const width = window.matchMedia('(max-width: 899px)').matches ? slides[0].offsetWidth : 410;
    slider.scrollTo({ left: index * (width + gap) });
  };
  const play = () => {
    clearInterval(timer);
    if (hover || !visible || document.hidden || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    timer = setInterval(() => go(index + 1), 4500);
  };
  const hold = (value) => () => { hover = value; play(); };
  [slider, section.querySelector('.slider__nav')].forEach((el) => {
    el.addEventListener('pointerenter', hold(true));
    el.addEventListener('pointerleave', hold(false));
    el.addEventListener('focusin', hold(true));
    el.addEventListener('focusout', hold(false));
  });
  prev.addEventListener('click', () => { go(index - 1); play(); });
  next.addEventListener('click', () => { go(index + 1); play(); });
  document.addEventListener('visibilitychange', play);
  new IntersectionObserver(([e]) => { visible = e.isIntersecting; play(); }, { threshold: 0.4 }).observe(slider);
  go(0);
}

// Aparición suave al entrar en pantalla, escalonada entre hermanos.
const still = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
if (!still && 'IntersectionObserver' in window) {
  const targets = document.querySelectorAll('.nav, .hero__copy > *, .hero__social li, .hero__card, .banner > *, .about__img, .about h2, .stats > div, .head h2, .head__aside, .card, .service, .clients h2, .quote, .slider__nav, .faq__img, .faq h2, .faq details, .cta > *, .detail > *, .wrap > h2, .entry, .footer > *');
  const io = new IntersectionObserver((entries) => {
    entries.filter((e) => e.isIntersecting).forEach((e, i) => {
      e.target.style.setProperty('--delay', `${Math.min(i, 6) * 90}ms`);
      e.target.classList.add('in');
      io.unobserve(e.target);
    });
  }, { threshold: 0 });
  targets.forEach((el) => {
    el.classList.add('reveal');
    // Al terminar se quitan las clases para no pisar los efectos de hover.
    el.addEventListener('animationend', (e) => e.target === el && el.classList.remove('reveal', 'in'));
    io.observe(el);
  });

  // Cifras que cuentan hasta su valor.
  const counter = new IntersectionObserver((entries) => entries.filter((e) => e.isIntersecting).forEach(({ target }) => {
    counter.unobserve(target);
    const [, number, suffix] = target.textContent.match(/^(\d+)(.*)$/) || [];
    if (!number) return;
    const start = performance.now();
    const tick = (now) => {
      const t = Math.min((now - start) / 1400, 1);
      target.textContent = Math.round(number * (1 - (1 - t) ** 3)) + suffix;
      if (t < 1) requestAnimationFrame(tick);
    };
    requestAnimationFrame(tick);
  }), { threshold: 0.6 });
  document.querySelectorAll('.stats dt').forEach((dt) => counter.observe(dt));
}

// Vidrio que se desliza bajo el enlace del menú.
const list = menu?.querySelector('ul');
if (list) {
  const glass = document.createElement('li');
  glass.className = 'nav__glass';
  glass.setAttribute('aria-hidden', 'true');
  list.append(glass);
  const show = (e) => {
    const link = e.target.closest('a');
    if (!link) return;
    const item = link.parentElement;
    // Al entrar aparece en su sitio; solo se desliza entre opciones.
    if (!glass.classList.contains('is-on')) glass.style.transition = 'none';
    glass.style.width = `${item.offsetWidth}px`;
    glass.style.translate = `${item.offsetLeft}px 0`;
    glass.offsetWidth; // aplica la posición antes de reactivar la transición
    glass.style.transition = '';
    glass.classList.add('is-on');
  };
  menu.addEventListener('pointermove', (e) => {
    const box = menu.getBoundingClientRect();
    menu.style.setProperty('--mx', `${e.clientX - box.left}px`);
    menu.style.setProperty('--my', `${e.clientY - box.top}px`);
  });
  const hide = () => glass.classList.remove('is-on');
  list.addEventListener('pointerover', show);
  list.addEventListener('focusin', show);
  list.addEventListener('pointerleave', hide);
  list.addEventListener('focusout', hide);
}

// Menú fijo: detecta si debajo hay una zona oscura (hero, banner, CTA o pie) o clara.
const nav = document.querySelector('.nav');
if (nav) {
  const dark = document.querySelectorAll('.hero, .banner, .cta, .footer');
  let queued = false;
  const paint = () => {
    queued = false;
    const box = nav.getBoundingClientRect();
    const line = box.top + box.height / 2;
    const onDark = [...dark].some((el) => {
      const r = el.getBoundingClientRect();
      return r.top <= line && r.bottom >= line;
    });
    nav.classList.toggle('is-scrolled', window.scrollY > 24);
    nav.classList.toggle('on-light', !onDark);
  };
  const queue = () => {
    if (!queued) requestAnimationFrame(paint);
    queued = true;
  };
  addEventListener('scroll', queue, { passive: true });
  addEventListener('resize', queue);
  paint();
}
