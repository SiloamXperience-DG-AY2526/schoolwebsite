// "Guiding" page template (templates/page-guiding.html): course info tabs
// (.course-tab-btn[data-tab] shows the matching [data-content]) and the
// learning-resources accordion.
(function () {
  var tabButtons = document.querySelectorAll('.course-tab-btn');
  var tabContents = document.querySelectorAll('.course-tab-content');

  tabButtons.forEach(function (button) {
    button.addEventListener('click', function () {
      var target = button.getAttribute('data-tab');
      tabButtons.forEach(function (btn) {
        btn.classList.remove('border-emerald-500', 'text-emerald-500', 'font-semibold', 'active');
        btn.classList.add('border-transparent', 'text-gray-600', 'font-medium');
      });
      button.classList.remove('border-transparent', 'text-gray-600', 'font-medium');
      button.classList.add('border-emerald-500', 'text-emerald-500', 'font-semibold', 'active');

      tabContents.forEach(function (content) {
        var show = content.getAttribute('data-content') === target;
        content.classList.toggle('hidden', !show);
        content.classList.toggle('block', show);
      });
    });
  });

  document.querySelectorAll('.resource-accordion-header').forEach(function (header) {
    header.addEventListener('click', function () {
      var item = header.closest('.resource-accordion-item');
      var content = item && item.querySelector('.resource-accordion-content');
      if (!content) return;
      var arrow = header.querySelector('.resource-accordion-arrow');
      var opening = content.classList.contains('hidden');
      content.classList.toggle('hidden', !opening);
      if (arrow) arrow.textContent = opening ? '▲' : '▼';
    });
  });
})();
