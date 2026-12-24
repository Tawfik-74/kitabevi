(function () {
    var images = document.querySelectorAll('img[usemap][data-map-width]');

    images.forEach(function (img) {
        var map = document.querySelector('map[name="' + img.useMap.replace('#', '') + '"]');
        if (!map) { return; }

        var areas = map.querySelectorAll('area');
        areas.forEach(function (area) { area.dataset.coords = area.coords; });

        function resize() {
            var scale = img.clientWidth / Number(img.dataset.mapWidth);
            areas.forEach(function (area) {
                area.coords = area.dataset.coords.split(',').map(function (n) {
                    return Math.round(Number(n) * scale);
                }).join(',');
            });
        }

        if (img.complete) { resize(); } else { img.addEventListener('load', resize); }
        window.addEventListener('resize', resize);
    });
})();
