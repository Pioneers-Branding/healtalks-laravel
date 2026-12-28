/* Staff dashboard: phone menu, filters that apply at once, unsaved notes, "are you sure" questions. */
(function () {
  document.documentElement.classList.add('js');
  var menu = document.querySelector('.ad-menu'), drop = document.querySelector('.ad-drop');
  menu.addEventListener('click', function () { menu.setAttribute('aria-expanded', drop.classList.toggle('open')); });
  document.addEventListener('change', function (e) { if (e.target.matches('[data-submit]')) e.target.form.submit(); });
  document.addEventListener('click', function (e) {
    var b = e.target.closest('[data-confirm]');
    if (b && !confirm(b.dataset.confirm)) e.preventDefault();
  });
  /* unsaved notes: ask before leaving the page */
  var form = document.querySelector('[data-warn]');
  if (form) {
    var dirty = form.hasAttribute('data-dirty');
    var seen = Date.now();
    form.addEventListener('input', function () {
      dirty = true;
      /* typing counts as activity, so a long note doesn't end in a signed-out page */
      if (Date.now() - seen > 6e5) { seen = Date.now(); fetch(location.href, { method: 'HEAD' }).catch(function () { }); }
    });
    form.addEventListener('submit', function () { dirty = false; });
    addEventListener('beforeunload', function (e) { if (dirty) e.preventDefault(); });
  }
})();
