(function ($) {
  $(document).on('click', '[data-gb-media]', function (event) {
    event.preventDefault();
    var button = event.currentTarget;
    var input = document.getElementById(button.getAttribute('data-gb-media'));
    if (!input || !window.wp || !wp.media) return;
    var multiple = button.getAttribute('data-gb-multiple') === '1';
    var frame = wp.media({ multiple: multiple, library: { type: 'image' } });
    frame.on('select', function () {
      var ids = frame.state().get('selection').map(function (item) { return String(item.id); });
      if (multiple) {
        var current = input.value.split(',').map(function (part) { return part.trim(); }).filter(Boolean);
        input.value = current.concat(ids).join(',');
      } else {
        input.value = ids[0] || '';
      }
    });
    frame.open();
  });

  $(document).on('click', '[data-gb-add]', function (event) {
    event.preventDefault();
    var button = event.currentTarget;
    var template = document.getElementById(button.getAttribute('data-gb-add'));
    var target = document.getElementById(button.getAttribute('data-gb-target'));
    if (!template || !target || !template.content) return;
    target.appendChild(template.content.cloneNode(true));
  });

  $(document).on('click', '[data-gb-remove]', function (event) {
    event.preventDefault();
    var row = event.currentTarget.closest('[data-gb-row]');
    if (row) row.remove();
  });
})(jQuery);
