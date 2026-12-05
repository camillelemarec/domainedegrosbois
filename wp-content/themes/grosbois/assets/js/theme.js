(function () {
  var header = document.querySelector('[data-header]');
  var menu = document.querySelector('[data-mobile-menu]');
  var openBtn = document.querySelector('[data-mobile-toggle]');
  var closeBtn = document.querySelector('[data-mobile-close]');

  function closeMenu() {
    if (!menu || menu.hasAttribute('hidden')) return;
    menu.setAttribute('hidden', '');
    menu.classList.remove('is-open');
    if (header) header.classList.remove('is-menu-open');
    if (openBtn) openBtn.setAttribute('aria-expanded', 'false');
    document.body.style.overflow = '';
  }

  function openMenu() {
    if (!menu) return;
    menu.removeAttribute('hidden');
    menu.classList.add('is-open');
    if (header) header.classList.add('is-menu-open');
    if (openBtn) openBtn.setAttribute('aria-expanded', 'true');
    document.body.style.overflow = 'hidden';
    if (closeBtn) closeBtn.focus();
  }

  if (openBtn) openBtn.addEventListener('click', openMenu);
  if (closeBtn) closeBtn.addEventListener('click', closeMenu);
  if (menu) {
    menu.addEventListener('click', function (event) {
      if (event.target.closest('a')) closeMenu();
    });
  }
  document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape') closeMenu();
  });

  var privatiserNav = document.querySelector('[data-nav-id="privatiser"]');
  if (privatiserNav) {
    privatiserNav.addEventListener('mouseenter', function () {
      var mosaic = document.getElementById('espaces');
      if (!mosaic || location.hash === '#espaces') return;
      mosaic.classList.add('is-open');
      mosaic.scrollIntoView({ behavior: 'smooth', block: 'start' });
    });
    document.addEventListener('click', function (event) {
      var mosaic = document.getElementById('espaces');
      if (!mosaic || location.hash === '#espaces') return;
      if (!event.target.closest('#espaces, [data-nav-id="privatiser"]')) mosaic.classList.remove('is-open');
    });
  }

  var discover = document.querySelector('.facets');
  if (header && header.hasAttribute('data-overlay') && discover) {
    var syncHeader = function () {
      header.classList.toggle('is-solid', discover.getBoundingClientRect().top <= header.offsetHeight);
    };
    syncHeader();
    window.addEventListener('scroll', syncHeader, { passive: true });
    window.addEventListener('resize', syncHeader);
  }

  var banner = document.querySelector('[data-cookie-banner]');
  var storageKey = 'grosbois-cookie-demo';
  function hideBanner(value) {
    try { localStorage.setItem(storageKey, value); } catch (error) { /* démonstration locale */ }
    if (banner) banner.classList.add('hidden');
  }
  if (banner) {
    var stored = '';
    try { stored = localStorage.getItem(storageKey) || ''; } catch (error) { stored = ''; }
    if (!stored) banner.classList.remove('hidden');
    banner.addEventListener('click', function (event) {
      var button = event.target.closest('[data-cookie-action]');
      if (!button) return;
      hideBanner(button.getAttribute('data-cookie-action') || 'customize');
    });
  }
  document.addEventListener('click', function (event) {
    if (event.target.closest('[data-cookie-settings]')) {
      try { localStorage.removeItem(storageKey); } catch (error) { /* ignore */ }
      if (banner) banner.classList.remove('hidden');
    }
  });
})();
