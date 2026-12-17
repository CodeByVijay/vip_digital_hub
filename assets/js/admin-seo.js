(function () {
  'use strict';
  var node = document.getElementById('seo-preview-defaults');
  var form = document.getElementById('seo-editor');
  if (!node || !form) return;
  var defaults = JSON.parse(node.textContent);

  function value(name, fallback) {
    var field = form.elements.namedItem(name);
    return (field && field.value.trim()) || fallback || '';
  }

  function show(id, value) {
    document.getElementById(id).textContent = value;
  }

  var counters = {};
  ['title', 'description', 'og_title', 'og_description'].forEach(function (name) {
    var counter = document.createElement('small');
    counter.className = 'form-hint';
    form.elements.namedItem(name).closest('.form-field').appendChild(counter);
    counters[name] = counter;
  });

  function update() {
    var title = value('title', defaults.title);
    var description = value('description', defaults.description);
    var socialTitle = value('og_title', title);
    var socialDescription = value('og_description', description);
    show('seo-preview-url', value('canonical', defaults.canonical));
    show('seo-preview-title', title);
    show('seo-preview-description', description);
    show('seo-preview-social-title', socialTitle);
    show('seo-preview-social-description', socialDescription);
    var picked = form.elements.namedItem('social_image').value ? 'social_image' : 'og_image';
    var select = form.elements.namedItem(picked);
    var image = document.getElementById('seo-preview-image');
    var option = select.options[select.selectedIndex];
    var src = select.value && option ? option.getAttribute('data-preview') : defaults.image_preview;
    image.hidden = !src;
    if (src) image.src = src;
    if (image.parentElement) {
      var isLogoFallback = !select.value || (src && (src.indexOf('company-logo') !== -1 || src.indexOf('logo') !== -1));
      image.parentElement.classList.toggle('is-fallback-logo', Boolean(isLogoFallback));
    }
    var lengths = { title: title, description: description, og_title: socialTitle, og_description: socialDescription };
    Object.keys(lengths).forEach(function (key) {
      counters[key].textContent = Array.from(lengths[key]).length + ' characters';
    });
  }
  form.addEventListener('input', update);
  form.addEventListener('change', function () { window.setTimeout(update, 0); });
  update();
})();
