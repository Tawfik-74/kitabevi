(function () {
    var KEY = 'kitabevi-theme';
    var root = document.documentElement;

    function saved() {
        try { return localStorage.getItem(KEY); } catch (e) { return null; }
    }

    function systemTheme() {
        return window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
    }

    function apply(theme) {
        root.setAttribute('data-theme', theme);
        var buttons = document.querySelectorAll('[data-theme-toggle]');
        for (var i = 0; i < buttons.length; i++) {
            var btn = buttons[i];
            var dark = theme === 'dark';
            btn.setAttribute('aria-pressed', dark ? 'true' : 'false');
            var label = dark ? btn.getAttribute('data-label-light') : btn.getAttribute('data-label-dark');
            btn.setAttribute('aria-label', label);
            btn.setAttribute('title', label);
        }
    }

    apply(saved() || systemTheme());

    if (window.matchMedia) {
        var media = window.matchMedia('(prefers-color-scheme: dark)');
        var onChange = function () { if (!saved()) { apply(systemTheme()); } };
        if (media.addEventListener) { media.addEventListener('change', onChange); } else if (media.addListener) { media.addListener(onChange); }
    }

    document.addEventListener('DOMContentLoaded', function () {
        apply(root.getAttribute('data-theme'));
        var buttons = document.querySelectorAll('[data-theme-toggle]');
        for (var i = 0; i < buttons.length; i++) {
            buttons[i].addEventListener('click', function () {
                var next = root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
                try { localStorage.setItem(KEY, next); } catch (e) {  }
                apply(next);
            });
        }
    });

    window.addEventListener('storage', function (event) {
        if (event.key === KEY && event.newValue) { apply(event.newValue); }
    });
})();
