function loadScriptIfNeeded(selector, scripts) {
    if (document.querySelector(selector)) {
      scripts.forEach(function(src) {
        var script = document.createElement('script');
        script.src = src;
        script.type = 'text/javascript';
        document.head.appendChild(script);
      });
    }
  }

  loadScriptIfNeeded('[toast-list]', [
    'https://cdn.jsdelivr.net/npm/toastify-js'
  ]);

  loadScriptIfNeeded('[data-choices]', [
    'assets/libs/choices.js/public/assets/scripts/choices.min.js'
  ]);

  loadScriptIfNeeded('[data-provider]', [
    'assets/libs/flatpickr/flatpickr.min.js'
  ]);
