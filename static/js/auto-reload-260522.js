function autoReloadAfter(ms) {
    'use strict';

    var startTime = Date.now();

    function checkReload() {
        if (Date.now() - startTime >= ms) {
            location.reload();
        }
    }

    setInterval(checkReload, 1000);
    document.addEventListener("visibilitychange", function () {
        if (!document.hidden) {
            checkReload();
        }
    });
}

autoReloadAfter(15 * 60 * 1000);
