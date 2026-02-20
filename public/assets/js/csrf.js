/**
 * TaskManager — Adjunta el token CSRF a todas las peticiones fetch
 * que se originen desde esta página.
 */

'use strict';

(function () {
    const _fetch = window.fetch;

    window.fetch = function (input, init = {}) {
        init.headers = init.headers || {};

        const isPost = !init.method || init.method.toUpperCase() === 'POST';
        const isLocal = typeof input === 'string' &&
            (input.startsWith('/') || input.startsWith(window.APP_URL || ''));

        if (isPost && isLocal && window.CSRF_TOKEN) {
            if (!(init.headers instanceof Headers)) {
                init.headers['X-CSRF-Token'] = window.CSRF_TOKEN;
            }
        }

        return _fetch.call(this, input, init);
    };
})();
