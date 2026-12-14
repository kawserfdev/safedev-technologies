<script>
  new WOW().init();
  AOS.init({ offset: 0, duration: 400, delay: 0, once: true });

  (function ($) {
    $('#openQuotation').on('click', function (e) { e.preventDefault(); });

    $('#quotationForm').on('submit', function () {
      $('#quoteName').val($.trim($('#firstName').val() + ' ' + $('#lastName').val()));
      var parts = [];
      $(this).find('[data-label]').each(function () {
        var value = $.trim($(this).val() || '');
        if (value) parts.push($(this).data('label') + ': ' + value);
      });
      $('#quoteMessage').val(parts.join('\n'));
    });

    $('#subscribe-form').on('submit', function (e) {
      e.preventDefault();
      var $form = $(this), $msg = $('#subscribeMsg'), $btn = $form.find('button');
      $btn.prop('disabled', true);
      $.post($form.attr('action'), $form.serialize())
        .done(function (code) {
          $msg.text({ 1: 'Please enter a valid email.', 2: 'This email is already subscribed.', 3: 'Thank you for subscribing!' }[code] || 'Thank you!');
          if (code == 3) $form[0].reset();
        })
        .fail(function () { $msg.text('Something went wrong, please try again.'); })
        .always(function () { $btn.prop('disabled', false); });
    });

    var flash = document.getElementById('siteFlash');
    if (flash) setTimeout(function () { flash.style.display = 'none'; }, 5000);

    $('.app-tabbar').on('click', 'a', function () {
      $(this).addClass('is-active').siblings().removeClass('is-active');
    });

    // Mobile menu: main.js binds two click toggles to the same submenu links, which cancel out.
    // Runs after main.js's own ready handler so its bindings can be replaced.
    $(function () {
      var isMobile = function () { return window.innerWidth < 1200; };
      var $nav = $('#menu');

      $nav.find('ul.menu li').has('> ul').children('a').off('click').on('click', function (e) {
        if (!isMobile()) return;
        e.preventDefault();
        var $li = $(this).parent();
        $li.siblings('.is-open').removeClass('is-open');
        $li.toggleClass('is-open');
      });
      $nav.find('.megamenu-fw .col-menu .title').off('click');

      $('.btn-show-menu-mobile').on('click', function () {
        $('body').toggleClass('m-menu-open', $nav.hasClass('show'));
      });
      $nav.on('click', 'a', function () {
        if ($(this).siblings('ul').length) return;
        $nav.removeClass('show');
        $('.btn-show-menu-mobile').removeClass('is-active');
        $('body').removeClass('m-menu-open');
      });
    });
  })(jQuery);
</script>
@if (!empty($translate))
<script>
  function setTransCookie(value) {
    var host = location.hostname;
    var expired = value ? '' : '; expires=Thu, 01 Jan 1970 00:00:00 UTC';
    var domains = ['', host, '.' + host, '.' + host.replace(/^www\./, '')];
    domains.forEach(function (d) {
      document.cookie = 'googtrans=' + (value || '') + expired + '; path=/' + (d ? '; domain=' + d : '');
    });
  }
  function changeLanguage(lang) {
    setTransCookie(lang === 'bn' ? '/en/bn' : null);
    location.reload();
  }
  function googleTranslateElementInit() {
    new google.translate.TranslateElement({ pageLanguage: 'en', includedLanguages: 'en,bn', autoDisplay: false }, 'google_translate_element');
  }
  document.addEventListener('DOMContentLoaded', function () {
    var isBn = /(^|;\s*)googtrans=\/en\/bn/.test(document.cookie);
    document.querySelectorAll('[onclick^="changeLanguage"]').forEach(function (a) {
      var mine = a.getAttribute('onclick').indexOf("'bn'") !== -1;
      a.style.fontWeight = (mine === isBn) ? '700' : '';
      a.style.opacity = (mine === isBn) ? '1' : '.75';
    });
  });
</script>
<script src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit" async></script>
@endif
