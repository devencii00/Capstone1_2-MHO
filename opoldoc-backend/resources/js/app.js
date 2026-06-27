import './bootstrap';
import '@hotwired/turbo';

try {
    if (window.Turbo && typeof window.Turbo.setProgressBarDelay === 'function') {
        window.Turbo.setProgressBarDelay(1200)
    }
} catch (_) {
}

function getSidebarScrollElement() {
    return document.querySelector('[data-sidebar-scroll="1"]')
}

function getSidebarRootElement() {
    return document.querySelector('[data-sidebar="1"]')
}

function readSessionValue(key) {
    try {
        return window.sessionStorage ? window.sessionStorage.getItem(key) : null
    } catch (_) {
        return null
    }
}

function writeSessionValue(key, value) {
    try {
        if (window.sessionStorage) window.sessionStorage.setItem(key, value)
    } catch (_) {
    }
}

var sidebarScrollKey = 'opol_sidebar_scroll_top'

function saveSidebarScroll() {
    var el = getSidebarScrollElement()
    if (!el) return
    writeSessionValue(sidebarScrollKey, String(el.scrollTop || 0))
}

function sameUrl(a, b) {
    try {
        var ua = new URL(a, window.location.origin)
        var ub = new URL(b, window.location.origin)
        return ua.pathname === ub.pathname && ua.search === ub.search
    } catch (_) {
        return false
    }
}

function restoreSidebarScroll() {
    var el = getSidebarScrollElement()
    if (!el) return

    var stored = readSessionValue(sidebarScrollKey)
    if (stored != null) {
        var n = parseInt(String(stored), 10)
        if (!isNaN(n)) {
            el.scrollTop = n
            return
        }
    }

    var links = el.querySelectorAll('a[href]')
    var current = window.location.href
    for (var i = 0; i < links.length; i++) {
        var link = links[i]
        if (!link || !link.href) continue
        if (sameUrl(link.href, current)) {
            try {
                link.scrollIntoView({ block: 'nearest' })
            } catch (_) {
            }
            break
        }
    }
}

function setSidebarPreloadLinks() {
    return
}

function updateSidebarActiveState() {
    var sidebar = getSidebarRootElement()
    if (!sidebar) return

    var navLinks = sidebar.querySelectorAll('a[href]')
    if (!navLinks || !navLinks.length) return

    var currentHref = window.location.href

    function isActiveLink(link) {
        if (!link || !link.href) return false
        return sameUrl(link.href, currentHref)
    }

    var activeLink = null
    for (var i = 0; i < navLinks.length; i++) {
        if (isActiveLink(navLinks[i])) {
            activeLink = navLinks[i]
            break
        }
    }

    try {
        if (!activeLink) {
            var current = new URL(currentHref, window.location.origin)
            for (var j = 0; j < navLinks.length; j++) {
                var link = navLinks[j]
                if (!link || !link.href) continue
                var u = new URL(link.href, window.location.origin)
                if (u.pathname === current.pathname) {
                    activeLink = link
                    break
                }
            }
        }
    } catch (_) {
    }

    var activeTokens = ['bg-gradient-to-br', 'from-green-50/20', 'to-green-100/10', 'text-green-700', 'relative']
    var inactiveTokens = ['text-slate-600', 'hover:bg-slate-50', 'hover:text-slate-900']

    for (var k = 0; k < navLinks.length; k++) {
        var a = navLinks[k]
        if (!a) continue

        var indicator = a.querySelectorAll('span[data-sidebar-active-indicator="1"], span.bg-green-500.absolute, span.bg-green-500.absolute')
        for (var r = 0; r < indicator.length; r++) {
            try { indicator[r].remove() } catch (_) {}
        }

        var isActive = (activeLink && a === activeLink)
        for (var t = 0; t < activeTokens.length; t++) {
            a.classList.toggle(activeTokens[t], !!isActive)
        }
        for (var it = 0; it < inactiveTokens.length; it++) {
            a.classList.toggle(inactiveTokens[it], !isActive)
        }

        var icon = a.querySelector('svg')
        if (icon) {
            icon.classList.remove('text-green-600')
            icon.classList.toggle('text-green-600', !!isActive)
        }

        if (isActive) {
            try {
                var span = document.createElement('span')
                span.className = 'absolute left-0 top-[25%] bottom-[25%] w-1.5 rounded-r bg-green-500'
                span.setAttribute('data-sidebar-active-indicator', '1')
                a.appendChild(span)
            } catch (_) {
            }
        }
    }
}

function copyDataAttributes(fromEl, toEl) {
    if (!fromEl || !toEl || !fromEl.attributes) return
    for (var i = 0; i < fromEl.attributes.length; i++) {
        var attr = fromEl.attributes[i]
        if (!attr || !attr.name) continue
        if (attr.name.indexOf('data-') !== 0) continue
        if (attr.name === 'data-opoldoc-init') continue
        if (attr.name === 'data-opoldoc-init-seq') continue
        if (attr.name === 'data-opoldoc-bound') continue
        if (attr.name.indexOf('data-opoldoc-dom-pag-') === 0) continue
        if (attr.name.indexOf('data-opoldoc-') === 0 && attr.name.endsWith('-bound')) continue
        try {
            toEl.setAttribute(attr.name, attr.value)
        } catch (_) {
        }
    }
}

function resetOpoldocInitMarkers(rootEl) {
    var root = rootEl && rootEl.querySelectorAll ? rootEl : document

    function shouldStripAttr(name) {
        if (!name) return false
        if (name === 'data-opoldoc-init') return true
        if (name === 'data-opoldoc-init-seq') return true
        if (name === 'data-opoldoc-bound') return true
        if (name.indexOf('data-opoldoc-dom-pag-') === 0) return true
        if (name.indexOf('data-opoldoc-') === 0 && name.endsWith('-bound')) return true
        return false
    }

    function stripFromNode(el) {
        if (!el || !el.attributes || !el.removeAttribute) return
        var toRemove = []
        for (var a = 0; a < el.attributes.length; a++) {
            var attr = el.attributes[a]
            if (!attr || !attr.name) continue
            if (shouldStripAttr(attr.name)) {
                toRemove.push(attr.name)
            }
        }
        for (var r = 0; r < toRemove.length; r++) {
            try { el.removeAttribute(toRemove[r]) } catch (_) {}
        }
    }

    stripFromNode(root === document ? document.documentElement : root)

    var nodes = root.querySelectorAll('*')
    for (var i = 0; i < nodes.length; i++) {
        stripFromNode(nodes[i])
    }
}

function preserveMarkedElements(currentBody, newBody) {
    if (!currentBody || !newBody || !newBody.querySelectorAll) return
    var marked = newBody.querySelectorAll('[data-turbo-preserve="1"][id]')
    if (!marked || !marked.length) return
    for (var i = 0; i < marked.length; i++) {
        var nextEl = marked[i]
        var id = nextEl ? nextEl.getAttribute('id') : ''
        if (!id) continue
        var selector = null
        if (typeof CSS !== 'undefined' && CSS && typeof CSS.escape === 'function') {
            selector = '#' + CSS.escape(id)
        } else {
            selector = '#' + String(id).replace(/([ #;?%&,.+*~\':"!^$[\]()=>|\/@])/g, '\\$1')
        }
        var prevEl = currentBody.querySelector(selector)
        if (!prevEl) continue
        try {
            nextEl.innerHTML = prevEl.innerHTML
            copyDataAttributes(prevEl, nextEl)
        } catch (_) {
        }
    }
}

function hydrateAdminTablesFromState(newBody) {
    if (!newBody || !newBody.querySelector) return

    function hydrateTableBody(id, stateObj, htmlKey) {
        if (!id || !stateObj) return
        var html = stateObj && stateObj[htmlKey] ? String(stateObj[htmlKey]) : ''
        if (!html) return
        var el = newBody.querySelector('#' + id)
        if (!el) return
        try {
            el.innerHTML = html
        } catch (_) {
        }
    }

    hydrateTableBody('admin_user_table_body', window.__opoldoc_admin_manage_user_state, 'tableHtml')
    hydrateTableBody('admin_appt_table_body', window.__opoldoc_admin_appointments_view_state, 'tableHtml')
    hydrateTableBody('admin_doctor_table_body', window.__opoldoc_admin_doctors_specializations_state, 'tableHtml')
    hydrateTableBody('admin_medicine_table_body', window.__opoldoc_admin_medicines_management_state, 'tableHtml')
    hydrateTableBody('admin_service_table_body', window.__opoldoc_admin_services_management_state, 'tableHtml')
    hydrateTableBody('admin_medbg_table_body', window.__opoldoc_admin_medical_background_viewer_state, 'tableHtml')
    hydrateTableBody('admin_pr_patients_table_body', window.__opoldoc_admin_patient_records_state, 'tableHtml')
    hydrateTableBody('admin_verif_table_body', window.__opoldoc_admin_verification_approvals_state, 'tableHtml')
}

window.__opoldoc_render_seq = window.__opoldoc_render_seq || 1
function bumpOpoldocRenderSeq() {
    var cur = window.__opoldoc_render_seq || 1
    window.__opoldoc_render_seq = cur + 1
    return window.__opoldoc_render_seq
}

document.addEventListener('turbo:before-visit', saveSidebarScroll)
document.addEventListener('turbo:before-cache', saveSidebarScroll)
document.addEventListener('turbo:before-cache', function () {
    var dash = document.getElementById('dashboard_content')
    resetOpoldocInitMarkers(dash || document)
})
document.addEventListener('turbo:before-frame-render', function () {
    bumpOpoldocRenderSeq()
})
document.addEventListener('turbo:before-render', function (event) {
    bumpOpoldocRenderSeq()
    var sidebarEl = getSidebarScrollElement()
    var sidebarScrollTop = sidebarEl ? sidebarEl.scrollTop : null
    var currentBody = document.body
    var newBody = event && event.detail ? event.detail.newBody : null
    preserveMarkedElements(currentBody, newBody)
    hydrateAdminTablesFromState(newBody)
    var originalRender = event && event.detail ? event.detail.render : null
    if (typeof originalRender === 'function') {
        event.detail.render = function (current, next) {
            originalRender(current, next)
            if (sidebarScrollTop != null) {
                var newSidebarEl = getSidebarScrollElement()
                if (newSidebarEl) newSidebarEl.scrollTop = sidebarScrollTop
            }
        }
    }
})
document.addEventListener('turbo:load', function () {
    setSidebarPreloadLinks()
    restoreSidebarScroll()
    updateSidebarActiveState()
})

window.__opoldocPaginateDomRows = window.__opoldocPaginateDomRows || function (cfg) {
    var pageSize = cfg && cfg.pageSize ? cfg.pageSize : 10
    var state = cfg && cfg.state ? cfg.state : {}
    state.currentPage = state.currentPage || 1

    function getMatchedRows() {
        if (cfg && typeof cfg.getMatchedRows === 'function') {
            return cfg.getMatchedRows() || []
        }
        return cfg && cfg.allRows ? cfg.allRows : []
    }

    function update() {
        var allRows = cfg && cfg.allRows ? cfg.allRows : []
        var matched = getMatchedRows()
        var last = Math.max(1, Math.ceil((matched.length || 0) / pageSize))
        var cur = state.currentPage || 1
        if (cur > last) cur = last
        if (cur < 1) cur = 1
        state.currentPage = cur
        state.lastPage = last
        var useClass = !!(cfg && cfg.usePageHiddenClass)

        allRows.forEach(function (row) {
            if (useClass) {
                row.classList.add('admin-page-hidden')
            } else {
                row.style.display = 'none'
            }
        })

        matched.slice((cur - 1) * pageSize, cur * pageSize).forEach(function (row) {
            if (useClass) {
                row.classList.remove('admin-page-hidden')
            } else {
                row.style.display = ''
            }
        })

        if (cfg && cfg.metaEl) {
            cfg.metaEl.textContent = 'Page ' + cur + ' of ' + last
        }
        if (cfg && cfg.prevBtn) {
            cfg.prevBtn.disabled = cur <= 1
        }
        if (cfg && cfg.nextBtn) {
            cfg.nextBtn.disabled = cur >= last
        }
    }

    function resetPage() {
        state.currentPage = 1
        update()
    }

    function bindOnce(el, eventName, handler, flag) {
        if (!el) return
        if (el.dataset && el.dataset[flag] === '1') return
        el.addEventListener(eventName, handler)
        if (el.dataset) el.dataset[flag] = '1'
    }

    bindOnce(cfg && cfg.prevBtn, 'click', function () {
        var cur = state.currentPage || 1
        if (cur <= 1) return
        state.currentPage = cur - 1
        update()
    }, 'opoldocDomPagPrev')

    bindOnce(cfg && cfg.nextBtn, 'click', function () {
        var cur = state.currentPage || 1
        var last = state.lastPage || 1
        if (cur >= last) return
        state.currentPage = cur + 1
        update()
    }, 'opoldocDomPagNext')

    return {
        update: update,
        resetPage: resetPage
    }
}
document.addEventListener('turbo:frame-load', function (event) {
    var frame = event && event.target ? event.target : null
    if (frame && frame.id === 'dashboard_content') {
        updateSidebarActiveState()
    }
})
document.addEventListener('click', function (e) {
    var t = e && e.target ? e.target : null
    var link = t && t.closest ? t.closest('a[href]') : null
    if (!link) return
    var inSidebar = link.closest && link.closest('[data-sidebar="1"]')
    if (!inSidebar) return
    saveSidebarScroll()
})

window.__opoldocRegisterPageInit = window.__opoldocRegisterPageInit || function (initFn, rootId) {
    if (typeof initFn !== 'function') return

    var registry = window.__opoldoc_page_init_registry = window.__opoldoc_page_init_registry || {}
    var key = rootId ? String(rootId) : '__global__'
    if (registry[key]) {
        document.removeEventListener('turbo:load', registry[key])
        document.removeEventListener('turbo:frame-load', registry[key])
    }

    function run() {
        var root = rootId ? document.getElementById(rootId) : null
        if (rootId && !root) return
        var markerEl = root || document.documentElement
        var seq = window.__opoldoc_render_seq || 1
        if (markerEl && markerEl.getAttribute('data-opoldoc-init-seq') === String(seq)) return
        if (markerEl) markerEl.setAttribute('data-opoldoc-init-seq', String(seq))
        try { initFn() } catch (_) {}
    }

    registry[key] = run
    document.addEventListener('turbo:load', run)
    document.addEventListener('turbo:frame-load', run)
    run()
}
