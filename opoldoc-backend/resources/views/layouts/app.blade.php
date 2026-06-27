<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | Opol Primary Healthcare Facility</title>
    @vite('resources/css/app.css')
    @vite('resources/js/app.js')
      <link rel="stylesheet" href="{{ asset('assets/fonts/css/stylefont.css') }}">
    <link rel="icon" type="image/x-icon" href="/images/logoMHO.ico">
    <style>
        .scrollbar-hidden {
            scrollbar-width: none;
        }

        .scrollbar-hidden::-webkit-scrollbar {
            width: 0;
            height: 0;
        }

        [data-sidebar="1"] {
            width: 72px;
            transition: width 0.25s ease;
            overflow: hidden;
        }

        [data-sidebar="1"]:hover,
        [data-sidebar="1"][data-sidebar-expanded="1"] {
            width: 248px;
        }

        [data-sidebar="1"] .sidebar-expand-text,
        [data-sidebar="1"] .sidebar-group-header > div:first-child,
        [data-sidebar="1"] .sidebar-brand-text,
        [data-sidebar="1"] .sidebar-footer-text {
            opacity: 0;
            max-width: 0;
            overflow: hidden;
            white-space: nowrap;
            transition: opacity 0.15s ease, max-width 0.25s ease;
        }

        [data-sidebar="1"]:hover .sidebar-expand-text,
        [data-sidebar="1"][data-sidebar-expanded="1"] .sidebar-expand-text,
        [data-sidebar="1"]:hover .sidebar-group-header > div:first-child,
        [data-sidebar="1"][data-sidebar-expanded="1"] .sidebar-group-header > div:first-child,
        [data-sidebar="1"]:hover .sidebar-brand-text,
        [data-sidebar="1"][data-sidebar-expanded="1"] .sidebar-brand-text,
        [data-sidebar="1"]:hover .sidebar-footer-text,
        [data-sidebar="1"][data-sidebar-expanded="1"] .sidebar-footer-text {
            opacity: 1;
            max-width: 180px;
        }

        [data-sidebar="1"] .sidebar-group-toggle {
            opacity: 0;
            width: 0;
            min-width: 0;
            padding: 0;
            overflow: hidden;
            pointer-events: none;
            transition: opacity 0.15s ease, width 0.25s ease;
        }

        [data-sidebar="1"]:hover .sidebar-group-toggle,
        [data-sidebar="1"][data-sidebar-expanded="1"] .sidebar-group-toggle {
            opacity: 1;
            width: 1.75rem;
            min-width: 1.75rem;
            padding: 0;
            pointer-events: auto;
        }

        [data-sidebar="1"] .sidebar-nav-link {
            justify-content: center;
            gap: 0;
        }

        [data-sidebar="1"]:hover .sidebar-nav-link,
        [data-sidebar="1"][data-sidebar-expanded="1"] .sidebar-nav-link {
            justify-content: flex-start;
            gap: 0.625rem;
        }

        [data-sidebar="1"] .sidebar-brand-wrap {
            justify-content: center;
            padding-left: 1.5rem;
            padding-right: 1.5rem;
        }

        [data-sidebar="1"]:hover .sidebar-brand-wrap,
        [data-sidebar="1"][data-sidebar-expanded="1"] .sidebar-brand-wrap {
            justify-content: flex-start;
            gap: 0.75rem;
        }

        [data-sidebar="1"] .sidebar-footer-profile {
            justify-content: center;
        }

        [data-sidebar="1"]:hover .sidebar-footer-profile,
        [data-sidebar="1"][data-sidebar-expanded="1"] .sidebar-footer-profile {
            justify-content: flex-start;
        }

        [data-dashboard-main="1"] {
            margin-left: 72px;
            transition: margin-left 0.25s ease;
        }

        [data-dashboard-main="1"][data-sidebar-expanded="1"] {
            margin-left: 248px;
        }

        .admin-page-hidden {
            display: none !important;
        }
    </style>
</head>
<body class="font-sans min-h-screen bg-slate-100 text-slate-800 [background-image:radial-gradient(ellipse_at_80%_0%,rgba(6,182,212,0.06)_0%,transparent_55%)]">

    @yield('body')

    <script>
        window.apiFetch = function (path, options) {
            var token = null
            try {
                if (window.localStorage) {
                    token = window.localStorage.getItem('api_token')
                }
            } catch (e) {
                token = null
            }

            var baseOptions = options || {}
            var headers = baseOptions.headers ? Object.assign({}, baseOptions.headers) : {}

            if (token) {
                headers['Authorization'] = 'Bearer ' + token
            }

            if (!headers['Accept']) {
                headers['Accept'] = 'application/json'
            }

            if (!headers['X-Requested-With']) {
                headers['X-Requested-With'] = 'XMLHttpRequest'
            }

            var resolvedPath = path
            try {
                var u = new URL(String(path || ''), window.location.origin)
                if (u.origin !== window.location.origin) {
                    resolvedPath = u.pathname + u.search + u.hash
                } else {
                    resolvedPath = u.toString()
                }
            } catch (e) {
                resolvedPath = path
            }

            var axiosInstance = window.axios
            if (!axiosInstance || typeof axiosInstance.request !== 'function') {
                if (typeof AbortController !== 'function') {
                    return fetch(resolvedPath, Object.assign({}, baseOptions, { headers: headers, credentials: 'same-origin' }))
                }

                var controller = new AbortController()
                var timeoutId = setTimeout(function () {
                    try { controller.abort() } catch (_) {}
                }, 30000)

                var merged = Object.assign({}, baseOptions, { headers: headers, credentials: 'same-origin', signal: controller.signal })
                return fetch(resolvedPath, merged).finally(function () {
                    clearTimeout(timeoutId)
                })
            }

            var method = baseOptions && baseOptions.method ? String(baseOptions.method) : 'GET'
            var m = method.toLowerCase()

            var responseType = baseOptions && baseOptions.responseType ? String(baseOptions.responseType) : ''

            function normalizeHeaderKey(name) {
                return String(name || '').toLowerCase()
            }

            function getHeaderValue(headersObj, name) {
                if (!headersObj) return ''
                var key = normalizeHeaderKey(name)
                for (var k in headersObj) {
                    if (!Object.prototype.hasOwnProperty.call(headersObj, k)) continue
                    if (normalizeHeaderKey(k) === key) {
                        return headersObj[k]
                    }
                }
                return ''
            }

            function makeHeadersFacade(headersObj) {
                return {
                    get: function (name) {
                        var value = getHeaderValue(headersObj, name)
                        if (Array.isArray(value)) return value.join(', ')
                        return value == null ? '' : String(value)
                    }
                }
            }

            function asText(data) {
                if (data == null) return ''
                if (typeof data === 'string') return data
                if (typeof Blob !== 'undefined' && data instanceof Blob) return ''
                try {
                    return JSON.stringify(data)
                } catch (_) {
                    return String(data)
                }
            }

            function asBlob(data, contentType) {
                if (typeof Blob !== 'undefined' && data instanceof Blob) {
                    return data
                }
                if (typeof Blob === 'undefined') {
                    return null
                }
                if (data == null) return new Blob([], { type: contentType || '' })
                if (typeof data === 'string') return new Blob([data], { type: contentType || '' })
                if (data instanceof ArrayBuffer) return new Blob([data], { type: contentType || '' })
                if (ArrayBuffer.isView && ArrayBuffer.isView(data)) return new Blob([data.buffer], { type: contentType || '' })
                try {
                    return new Blob([JSON.stringify(data)], { type: contentType || 'application/json' })
                } catch (_) {
                    return new Blob([String(data)], { type: contentType || '' })
                }
            }

            function makeFetchLikeResponse(resLite) {
                var headersFacade = makeHeadersFacade(resLite && resLite.headers ? resLite.headers : {})
                return {
                    ok: !!(resLite && resLite.status >= 200 && resLite.status < 300),
                    status: resLite ? resLite.status : 0,
                    headers: headersFacade,
                    json: function () { return Promise.resolve(resLite ? resLite.data : null) },
                    text: function () { return Promise.resolve(asText(resLite ? resLite.data : null)) },
                    blob: function () {
                        var ct = headersFacade.get('Content-Type') || ''
                        var b = asBlob(resLite ? resLite.data : null, ct)
                        return Promise.resolve(b)
                    }
                }
            }

            var store = window.__opoldoc_api_fetch_store = window.__opoldoc_api_fetch_store || { inflight: {}, cache: {} }
            var cacheTtlMs = 30000
            var cacheKey = m.toUpperCase() + ' ' + String(resolvedPath || '')
            var shouldCache = m === 'get' && !(baseOptions && baseOptions.noCache) && !responseType

            if (m !== 'get' && m !== 'head') {
                try { store.cache = {} } catch (_) {}
            }

            if (shouldCache) {
                try {
                    var cached = store.cache[cacheKey]
                    if (cached && cached.t && (Date.now() - cached.t) < cacheTtlMs) {
                        return Promise.resolve(makeFetchLikeResponse(cached.res))
                    }
                } catch (_) {
                }
                if (store.inflight[cacheKey]) {
                    return store.inflight[cacheKey]
                }
            }

            var axiosController = null
            var axiosTimeoutId = null
            if (typeof AbortController === 'function') {
                axiosController = new AbortController()
                axiosTimeoutId = setTimeout(function () {
                    try { axiosController.abort() } catch (_) {}
                }, 30000)
            }

            var axiosConfig = {
                url: resolvedPath,
                method: m,
                headers: headers,
                withCredentials: true,
                timeout: 30000,
                validateStatus: function () { return true }
            }

            if (responseType) {
                axiosConfig.responseType = responseType
            }

            if (axiosController) {
                axiosConfig.signal = axiosController.signal
            }

            if (baseOptions && baseOptions.body != null && m !== 'get' && m !== 'head') {
                axiosConfig.data = baseOptions.body
            }

            var requestPromise = axiosInstance.request(axiosConfig)
                .then(function (res) {
                    if (axiosTimeoutId) clearTimeout(axiosTimeoutId)
                    var lite = { status: res ? res.status : 0, data: res ? res.data : null, headers: res ? (res.headers || {}) : {} }
                    if (shouldCache) {
                        try { store.cache[cacheKey] = { t: Date.now(), res: lite } } catch (_) {}
                    }
                    return makeFetchLikeResponse(lite)
                })
                .catch(function (err) {
                    if (axiosTimeoutId) clearTimeout(axiosTimeoutId)
                    throw err
                })
                .finally(function () {
                    if (shouldCache) {
                        try { delete store.inflight[cacheKey] } catch (_) {}
                    }
                })

            if (shouldCache) {
                store.inflight[cacheKey] = requestPromise
            }

            return requestPromise
        }
    </script>

</body>
</html>
