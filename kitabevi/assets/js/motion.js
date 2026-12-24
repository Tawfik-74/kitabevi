(function () {
    var marquees = document.querySelectorAll('marquee');
    var reduce = window.matchMedia('(prefers-reduced-motion: reduce)');

    function apply() {
        marquees.forEach(function (m) { if (reduce.matches) { m.stop(); } else { m.start(); } });
    }

    marquees.forEach(function (m) {
        m.addEventListener('focusin', function () { m.stop(); });
        m.addEventListener('focusout', function () { if (!reduce.matches) { m.start(); } });
    });

    apply();
    if (reduce.addEventListener) { reduce.addEventListener('change', apply); }
})();
