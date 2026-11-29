// Single course page (patterns/courses/course.php): turns the stacked info
// sections into ARIA tabs. Without JavaScript the tab list stays hidden and
// every section shows.
(function () {
  var list = document.querySelector('#svlti-course-tabs [data-tab-list]');
  if (!list) return;
  var tabs = Array.prototype.filter.call(list.querySelectorAll('button[data-panel]'), function (tab) {
    return document.getElementById(tab.getAttribute('data-panel'));
  });
  if (!tabs.length) return;

  list.setAttribute('role', 'tablist');
  list.setAttribute('aria-label', 'Course information');
  list.hidden = false;

  function activate(index, focus) {
    tabs.forEach(function (tab, i) {
      var panel = document.getElementById(tab.getAttribute('data-panel'));
      var on = i === index;
      tab.setAttribute('aria-selected', String(on));
      tab.tabIndex = on ? 0 : -1;
      tab.style.borderColor = on ? '#247565' : 'transparent';
      panel.hidden = !on;
    });
    if (focus) tabs[index].focus();
  }

  tabs.forEach(function (tab, index) {
    var panel = document.getElementById(tab.getAttribute('data-panel'));
    tab.setAttribute('role', 'tab');
    tab.setAttribute('aria-controls', panel.id);
    panel.setAttribute('role', 'tabpanel');
    panel.setAttribute('aria-labelledby', tab.id);
    panel.tabIndex = 0;
    tab.addEventListener('click', function () { activate(index, false); });
    tab.addEventListener('keydown', function (event) {
      var last = tabs.length - 1;
      var next = { ArrowLeft: index ? index - 1 : last, ArrowRight: index === last ? 0 : index + 1, Home: 0, End: last }[event.key];
      if (next === undefined) return;
      event.preventDefault();
      activate(next, true);
    });
  });

  activate(0, false);
})();
