(function ($) {
  'use strict';

  var $form = $('#navigation-link-form');
  if (!$form.length) return;

  var $placement = $form.find('[name="placement"]');
  var $parent = $form.find('[name="parent_id"]');
  var megaParents = JSON.parse($form.attr('data-mega-parents'));

  function updatePlacement() {
    var placement = $placement.val();
    var showHeader = placement === 'header' || placement === 'both';
    var showFooter = placement === 'footer' || placement === 'both';
    $form.find('[data-link-location="header"]').prop('hidden', !showHeader).prop('disabled', !showHeader);
    $form.find('[data-link-location="footer"]').prop('hidden', !showFooter).prop('disabled', !showFooter);
    $form.find('[data-link-location="homepage"]').prop('hidden', placement !== 'home').prop('disabled', placement !== 'home');

    var showMega = showHeader && megaParents.indexOf($parent.val()) !== -1;
    $form.find('[data-link-mega]').prop('hidden', !showMega).find('select').prop('disabled', !showMega);
  }

  $placement.add($parent).on('change', updatePlacement);
  updatePlacement();
})(jQuery);
