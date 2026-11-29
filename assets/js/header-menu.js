/**
 * Site header behaviour (D03). Everything here is an enhancement: without JS the header is a
 * plain sticky bar and the WordPress menu still opens, closes and traps focus by itself.
 *
 * 1. Scrolled bar: adds .is-scrolled to .site-header after 8px of scroll (CSS makes it a
 *    translucent, slightly shorter bar).
 * 2. Desktop dropdowns: WordPress opens them on click / Enter / Space and closes them on Escape.
 *    CSS also opens them on hover; Escape dismisses a hover-opened card too (WCAG 1.4.13).
 *    Arrow Down on a group opens it and moves into it; Arrow Up / Down move between its links.
 * 3. Phone menu panel, only while it is open:
 *    - groups start collapsed (the one holding the current page starts open) and toggle per tap,
 *      keeping aria-expanded in step (WordPress 7.x shows them all open);
 *    - Tab / Shift+Tab loop over the items visible right now;
 *    - a link click closes the panel; the menu button reports aria-expanded;
 *    - the page behind does not scroll; a copy of the Donate button sits at the end of the panel.
 *    Escape, the Close button and focus return to the menu button are left to WordPress.
 */
(function () {
  var header = document.querySelector('.site-header');
  if (!header) {
    return;
  }
  var root = document.documentElement;

  /* 1. Scrolled bar */
  // The template part wrapper is the sticky box; it takes back the height the bar gives up.
  var stickyBox = header.parentElement && header.parentElement.tagName === 'HEADER' ? header.parentElement : null;
  var ticking = false;
  function updateScrolled() {
    ticking = false;
    var scrolled = window.scrollY > 8;
    header.classList.toggle('is-scrolled', scrolled);
    if (stickyBox) {
      stickyBox.classList.toggle('svlti-header-scrolled', scrolled);
    }
  }
  window.addEventListener(
    'scroll',
    function () {
      if (!ticking) {
        ticking = true;
        window.requestAnimationFrame(updateScrolled);
      }
    },
    { passive: true },
  );
  updateScrolled();

  var nav = header.querySelector('.site-header__nav');
  var panel = header.querySelector('.wp-block-navigation__responsive-container');
  if (!nav || !panel) {
    return;
  }

  var TOGGLE = '.wp-block-navigation-submenu__toggle';
  var FOCUSABLE = 'a[href], button:not([disabled]):not([aria-hidden="true"]), select, [tabindex]:not([tabindex^="-"])';
  var desktop = window.matchMedia('(min-width: 768px)');

  function isOpen() {
    return panel.classList.contains('is-menu-open');
  }

  function isShown(el) {
    if (typeof el.checkVisibility === 'function') {
      return el.checkVisibility({ checkVisibilityCSS: true, visibilityProperty: true });
    }
    return el.offsetParent !== null;
  }

  function links(item) {
    var list = item.querySelector('.wp-block-navigation__submenu-container');
    return list ? Array.prototype.slice.call(list.querySelectorAll('a[href]')) : [];
  }

  /* 2. Desktop dropdowns */
  var dismissedFor = null;
  // Escape hides a card opened by hover (focus may be anywhere) until the pointer moves to
  // another group or leaves the menu.
  document.addEventListener('keydown', function (event) {
    if (event.key !== 'Escape' || !desktop.matches || isOpen()) {
      return;
    }
    var hovered = nav.querySelector('.has-child:hover');
    if (hovered) {
      dismissedFor = hovered;
      nav.classList.add('svlti-nav-dismissed');
    }
  });
  nav.addEventListener('keydown', function (event) {
    if (!desktop.matches || isOpen()) {
      return;
    }
    var item = event.target.closest('.has-child');
    if (event.key !== 'ArrowDown' && event.key !== 'ArrowUp') {
      return;
    }
    var items = item ? links(item) : [];
    if (!items.length) {
      return;
    }
    var toggle = item.querySelector(TOGGLE);
    var index = items.indexOf(event.target);
    if (event.target === toggle) {
      if (event.key !== 'ArrowDown') {
        return;
      }
      event.preventDefault();
      if (toggle.getAttribute('aria-expanded') === 'true') {
        items[0].focus();
        return;
      }
      toggle.click();
      // Move in only once WordPress has finished opening the group (it closes a group that
      // loses focus before it is fully open).
      var tries = 0;
      (function focusWhenOpen() {
        if (toggle.getAttribute('aria-expanded') === 'true' && tries > 1) {
          items[0].focus();
        } else if (tries++ < 20) {
          window.setTimeout(focusWhenOpen, 16);
        }
      })();
    } else if (index > -1) {
      event.preventDefault();
      var next = index + (event.key === 'ArrowDown' ? 1 : -1);
      if (next < 0) {
        toggle.focus();
      } else {
        items[Math.min(next, items.length - 1)].focus();
      }
    }
  });
  nav.addEventListener('mouseover', function (event) {
    var item = event.target.closest('.has-child');
    if (item && item !== dismissedFor) {
      nav.classList.remove('svlti-nav-dismissed');
    }
  });
  nav.addEventListener('mouseleave', function () {
    nav.classList.remove('svlti-nav-dismissed');
    dismissedFor = null;
  });

  /* 3. Phone menu panel */
  // Turns on the collapsed-by-default CSS (see "SITE HEADER (Asher)" in custom.css).
  root.classList.add('svlti-menu-accordion');

  var openButton = nav.querySelector('.wp-block-navigation__responsive-container-open');
  if (openButton) {
    openButton.setAttribute('aria-expanded', 'false');
    if (panel.id) {
      openButton.setAttribute('aria-controls', panel.id);
    }
  }

  // Donate stays reachable while the panel covers the bar.
  var donate = header.querySelector('.site-header__donate');
  var dialog = panel.querySelector('.wp-block-navigation__responsive-dialog');
  if (donate && dialog) {
    var copy = donate.cloneNode(true);
    copy.classList.add('svlti-menu-donate');
    dialog.appendChild(copy);
  }

  function setExpanded(button, expanded) {
    button.setAttribute('aria-expanded', expanded ? 'true' : 'false');
    var item = button.closest('.has-child');
    if (item) {
      item.classList.toggle('is-expanded', expanded);
    }
  }

  // Panel opened: every group collapsed except the one holding the current page.
  function collapseAll() {
    Array.prototype.forEach.call(panel.querySelectorAll(TOGGLE), function (button) {
      var item = button.closest('.has-child');
      setExpanded(button, !!item && item.classList.contains('current-menu-ancestor'));
    });
  }

  var wasOpen = false;
  new MutationObserver(function () {
    var open = isOpen();
    if (open === wasOpen) {
      return;
    }
    wasOpen = open;
    root.classList.toggle('svlti-menu-open', open);
    if (openButton) {
      openButton.setAttribute('aria-expanded', open ? 'true' : 'false');
    }
    if (open) {
      collapseAll();
      window.requestAnimationFrame(collapseAll);
    } else {
      Array.prototype.forEach.call(panel.querySelectorAll('.has-child.is-expanded'), function (item) {
        item.classList.remove('is-expanded');
      });
    }
  }).observe(panel, { attributes: true, attributeFilter: ['class'] });

  document.addEventListener(
    'click',
    function (event) {
      if (!isOpen() || !event.target.closest || !panel.contains(event.target)) {
        return;
      }
      // A link click closes the panel (same-page links would otherwise leave it open).
      if (event.target.closest('a[href]')) {
        var close = panel.querySelector('.wp-block-navigation__responsive-container-close');
        if (close) {
          close.click();
        }
        return;
      }
      // Tap, click, Enter or Space on a group name.
      var button = event.target.closest(TOGGLE);
      if (!button) {
        return;
      }
      event.preventDefault();
      event.stopPropagation(); // Stops WordPress from forcing the group open again.
      setExpanded(button, button.getAttribute('aria-expanded') !== 'true');
    },
    true,
  );

  // Tab / Shift+Tab loop over the items visible right now.
  document.addEventListener(
    'keydown',
    function (event) {
      if (event.key !== 'Tab' || !isOpen() || !panel.contains(document.activeElement)) {
        return;
      }
      var items = Array.prototype.filter.call(panel.querySelectorAll(FOCUSABLE), isShown);
      if (!items.length) {
        return;
      }
      event.stopPropagation(); // This listener owns Tab while the panel is open.
      var first = items[0];
      var last = items[items.length - 1];
      if (event.shiftKey && document.activeElement === first) {
        event.preventDefault();
        last.focus();
      } else if (!event.shiftKey && document.activeElement === last) {
        event.preventDefault();
        first.focus();
      }
    },
    true,
  );
})();
