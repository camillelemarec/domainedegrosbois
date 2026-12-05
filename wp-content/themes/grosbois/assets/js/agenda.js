(function () {
  var form = document.querySelector('[data-filters]');
  if (!form) return;
  var cards = Array.prototype.slice.call(document.querySelectorAll('[data-event]'));
  var panels = Array.prototype.slice.call(document.querySelectorAll('[data-month-panel]'));
  var count = document.querySelector('[data-event-count]');
  var empty = document.querySelector('[data-event-empty]');

  function read(name) {
    var field = form.querySelector('[data-filter="' + name + '"]');
    return field ? field.value : 'tous';
  }

  function apply() {
    var type = read('type');
    var audience = read('audience');
    var month = read('month');
    var visible = 0;
    cards.forEach(function (card) {
      var ok = (type === 'tous' || card.getAttribute('data-type') === type)
        && (audience === 'tous' || card.getAttribute('data-audience') === audience)
        && (month === 'tous' || card.getAttribute('data-month') === month);
      card.hidden = !ok;
      if (ok) visible += 1;
    });
    panels.forEach(function (panel) {
      panel.hidden = month !== 'tous' && panel.getAttribute('data-month-panel') !== month;
    });
    if (count) {
      count.textContent = (count.getAttribute('data-count-template') || '{count}').replace('{count}', String(visible));
    }
    if (empty) empty.hidden = visible !== 0;
  }

  form.addEventListener('change', apply);
})();
