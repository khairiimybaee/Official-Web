(function () {
  function init() {
    var sidebar = document.querySelector('.top');
    if (!sidebar || document.querySelector('.mobile-menu-toggle')) return;
    sidebar.classList.add('admin-sidebar-ready');
    var content = document.querySelector('main.wrap, .wrap');
    if (content) content.classList.add('admin-sidebar-content');
    var nav = sidebar.querySelector('nav');
    var path = (window.location.pathname.split('/').pop() || 'dashboard.php').toLowerCase();
    var existingKaMenu = !!(nav && (nav.querySelector('a[href="ka-dashboard.php"]') || nav.querySelector('a[href="ka-password.php"]')));
    var isKaWaka = window.panelRole === 'ka_waka' || existingKaMenu || ['ka-dashboard.php', 'create-report.php', 'submit-report.php', 'ka-password.php'].indexOf(path) !== -1;
    if (nav && isKaWaka) {
      nav.innerHTML = [['dashboard.php','Dashboard Statistik'],['attendance.php','Absensi'],['ka-dashboard.php','Buat Laporan'],['submit-report.php','Submit Laporan'],['ka-password.php','Ganti Password'],['logout.php','Keluar']].map(function (item) { return '<a href="' + item[0] + '">' + item[1] + '</a>'; }).join('');
    }
    if (nav && !isKaWaka) {
      var isAdmin = window.panelRole === 'admin' || path === 'users.php' || path === 'reports.php' || path === 'decision-form.php' || !!nav.querySelector('a[href="users.php"]');
      var links = [
        ['dashboard.php', 'Dashboard'],
        ['attendance.php', 'Absensi'],
        ['activity-results.php', 'Absensi Kegiatan'],
        ['attendance-results.php', 'Hasil Absensi'],
        ['members.php', 'Data Anggota'],
        ['settings.php', 'Pengaturan Jam']
      ];
      if (isAdmin) { links.push(['reports.php', 'Hasil Laporan']); links.push(['decision-form.php', 'Buat Surat Keputusan']); links.push(['users.php', 'Manajemen User']); }
      links.splice(6, 0, ['member-password-admin.php', 'Atur Password Member']);
      links.splice(7, 0, ['admin-support.php', 'Laporan Bantuan']);
      links.push(['logout.php', 'Keluar']);
      nav.innerHTML = links.map(function (item) { return '<a href="' + item[0] + '">' + item[1] + '</a>'; }).join('');
    }
    if (nav) {
      nav.querySelectorAll('a').forEach(function (link) {
        var href = (link.getAttribute('href') || '').split('?')[0].toLowerCase();
        if (href === path) {
          link.classList.add('is-active');
          link.setAttribute('aria-current', 'page');
        }
      });
    }
    var toggle = document.createElement('button');
    toggle.className = 'mobile-menu-toggle';
    toggle.type = 'button';
    toggle.setAttribute('aria-label', 'Buka menu');
    toggle.setAttribute('aria-expanded', 'false');
    toggle.textContent = '☰';
    var backdrop = document.createElement('div');
    backdrop.className = 'mobile-menu-backdrop';
    document.body.append(toggle, backdrop);
    var desktopToggle = document.createElement('button');
    desktopToggle.className = 'desktop-sidebar-toggle';
    desktopToggle.type = 'button';
    desktopToggle.textContent = '☰';
    desktopToggle.setAttribute('aria-label', 'Tutup atau buka sidebar');
    document.body.appendChild(desktopToggle);
    var storageKey = 'kemenhan-admin-sidebar-closed';
    function close() { document.body.classList.remove('mobile-menu-open'); toggle.setAttribute('aria-expanded', 'false'); }
    function setDesktopState(closed) {
      document.body.classList.toggle('admin-sidebar-closed', closed);
      desktopToggle.setAttribute('aria-expanded', closed ? 'false' : 'true');
      desktopToggle.setAttribute('aria-label', closed ? 'Buka sidebar' : 'Tutup sidebar');
      desktopToggle.textContent = closed ? '☰' : '×';
      try { window.localStorage.setItem(storageKey, closed ? '1' : '0'); } catch (ignore) {}
    }
    try { setDesktopState(window.localStorage.getItem(storageKey) === '1'); } catch (ignore) { setDesktopState(false); }
    toggle.addEventListener('click', function () {
      var open = document.body.classList.toggle('mobile-menu-open');
      toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
    backdrop.addEventListener('click', close);
    desktopToggle.addEventListener('click', function () {
      setDesktopState(!document.body.classList.contains('admin-sidebar-closed'));
    });
    sidebar.querySelectorAll('a').forEach(function (link) { link.addEventListener('click', close); });
    nav.querySelectorAll('a[href$=".php"]').forEach(function (link) {
      link.addEventListener('click', function (event) {
        if (event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
        var target = new URL(link.href, window.location.href);
        if (target.origin !== window.location.origin || target.pathname === window.location.pathname || target.pathname.endsWith('/logout.php')) return;
        event.preventDefault();
        navigatePage(target.href, true);
      });
    });
    document.addEventListener('keydown', function (event) { if (event.key === 'Escape') close(); });
    document.body.classList.add('admin-page-ready');
    window.addEventListener('resize', function () { if (window.innerWidth > 800) close(); });
  }
  async function navigatePage(url, pushState) {
    var response;
    try {
      document.documentElement.classList.add('admin-navigation-leaving');
      response = await fetch(url, { credentials: 'same-origin', headers: { 'X-Requested-With': 'XMLHttpRequest' } });
      if (!response.ok) throw new Error('Navigation failed');
      var html = await response.text();
      var next = new DOMParser().parseFromString(html, 'text/html');
      if (!next.querySelector('.top') || !next.querySelector('main.wrap, .wrap')) throw new Error('Unsupported page');
      document.head.querySelectorAll('style[data-admin-page-style]').forEach(function (style) { style.remove(); });
      next.querySelectorAll('head style').forEach(function (style) {
        style.setAttribute('data-admin-page-style', 'true');
        document.head.appendChild(style.cloneNode(true));
      });
      document.title = next.title || document.title;
      var newBody = next.body.cloneNode(true);
      var oldBody = document.body;
      oldBody.replaceWith(newBody);
      document.documentElement.classList.remove('admin-navigation-leaving');
      if (pushState) window.history.pushState({}, '', url);
      newBody.querySelectorAll('script').forEach(function (oldScript) {
        var script = document.createElement('script');
        Array.prototype.forEach.call(oldScript.attributes, function (attribute) { script.setAttribute(attribute.name, attribute.value); });
        script.textContent = oldScript.textContent;
        oldScript.replaceWith(script);
      });
      init();
      window.scrollTo({ top: 0, behavior: 'smooth' });
    } catch (error) {
      document.documentElement.classList.remove('admin-navigation-leaving');
      window.location.href = url;
    }
  }
  window.initAdminSidebar = init;
  if (!window.__adminNavigationBound) {
    window.__adminNavigationBound = true;
    window.addEventListener('popstate', function () { navigatePage(window.location.href, false); });
  }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init); else init();
}());

/* GSAP word-by-word heading reveals for admin/moderator/KA-WAKA pages. */
(function(){var script=document.createElement('script');script.src='gsap-scroll.js';script.defer=true;document.head.appendChild(script);}());
