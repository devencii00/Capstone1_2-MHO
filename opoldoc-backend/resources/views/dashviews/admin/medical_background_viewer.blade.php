<div class="bg-white border border-slate-200 rounded-[18px] p-5 shadow-[0_2px_10px_rgba(15,23,42,0.04)]">
    <div class="flex items-center justify-between mb-3">
        <h2 class="text-sm font-semibold text-slate-900">Medical Background Viewer</h2>
        <span class="text-[0.7rem] text-slate-400 uppercase tracking-widest">Admin</span>
    </div>
    <p class="text-xs text-slate-500 mb-4">
        Admin-only insight tool for reviewing patient medical background entries.
    </p>

    <div id="adminMedBgError" class="hidden mb-3 rounded-lg border border-red-200 bg-red-50 px-3 py-2 text-[0.75rem] text-red-700"></div>

    <div class="mb-3 flex flex-col gap-2 md:flex-row md:items-end">
        <div class="flex-1">
            <label for="admin_medbg_search" class="block text-[0.7rem] text-slate-600 mb-1">Patient</label>
            <input id="admin_medbg_search" type="text" class="w-full rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs text-slate-800 focus:border-green-500 focus:ring-2 focus:ring-green-200 outline-none" placeholder="Patient name or email">
        </div>
        <div class="w-full md:w-56">
            <label for="admin_medbg_category" class="block text-[0.7rem] text-slate-600 mb-1">Category</label>
            <select id="admin_medbg_category" class="w-full rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs text-slate-800 focus:border-green-500 focus:ring-2 focus:ring-green-200 outline-none">
                <option value="">All categories</option>
                <option value="allergy_food">Food</option>
                <option value="allergy_drug">Drug</option>
                <option value="condition">Condition</option>
            </select>
        </div>
    </div>

    <div class="overflow-x-auto scrollbar-hidden">
        <table class="min-w-full text-left text-xs text-slate-600">
            <thead>
                <tr class="border-b border-slate-100 text-[0.68rem] uppercase tracking-widest text-slate-400">
                    <th class="py-2 pr-4 font-semibold">Patient</th>
                    <th class="py-2 pr-4 font-semibold">Category</th>
                    <th class="py-2 pr-4 font-semibold">Name</th>
                    <th class="py-2 pr-4 font-semibold">Notes</th>
                    <th class="py-2 pr-4 font-semibold">Created</th>
                </tr>
            </thead>
            <tbody id="admin_medbg_table_body" data-turbo-preserve="1">
                <tr>
                    <td colspan="5" class="py-4 text-center text-[0.78rem] text-slate-400">
                        Loading entries…
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="flex items-center justify-between gap-3 text-[0.75rem] text-slate-500">
        <div id="adminMedBgPageMeta">Page 1 of 1</div>
        <div class="flex items-center gap-2">
            <button type="button" id="adminMedBgPrev" class="px-3 py-1.5 rounded-lg border border-slate-200 bg-white font-semibold text-slate-700 hover:bg-slate-50 disabled:opacity-60 disabled:cursor-not-allowed">Prev</button>
            <button type="button" id="adminMedBgNext" class="px-3 py-1.5 rounded-lg border border-slate-200 bg-white font-semibold text-slate-700 hover:bg-slate-50 disabled:opacity-60 disabled:cursor-not-allowed">Next</button>
        </div>
    </div>
</div>

<script>
    window.__opoldoc_admin_medical_background_viewer_init = window.__opoldoc_admin_medical_background_viewer_init || function () {
        if (!document.getElementById('admin_medbg_table_body')) return
        var state = window.__opoldoc_admin_medical_background_viewer_state = window.__opoldoc_admin_medical_background_viewer_state || {
            loaded: false,
            rows: []
        }
        var errorBox = document.getElementById('adminMedBgError')
        var searchInput = document.getElementById('admin_medbg_search')
        var categorySelect = document.getElementById('admin_medbg_category')
        var tableBody = document.getElementById('admin_medbg_table_body')
        var pageMeta = document.getElementById('adminMedBgPageMeta')
        var prevBtn = document.getElementById('adminMedBgPrev')
        var nextBtn = document.getElementById('adminMedBgNext')

        var rows = Array.isArray(state.rows) ? state.rows : []
        state.rows = rows

        function showError(message) {
            if (!errorBox) return
            if (!message) {
                errorBox.textContent = ''
                errorBox.classList.add('hidden')
                return
            }
            errorBox.textContent = message
            errorBox.classList.remove('hidden')
        }

        function escapeHtml(text) {
            return String(text || '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;')
        }

        function categoryLabel(key) {
            var k = String(key || '')
            if (k === 'allergy_food') return 'Food'
            if (k === 'allergy_drug') return 'Drug'
            if (k === 'condition') return 'Condition'
            return k || '—'
        }

        function patientLabel(p) {
            if (!p) return 'Unknown'
            var name = ((p.firstname || '') + ' ' + (p.lastname || '')).trim()
            if (name) return name
            if (p.email) return p.email
            return 'Patient #' + p.user_id
        }

        function setPaginationMeta(payload) {
            var current = payload && payload.current_page != null ? parseInt(payload.current_page, 10) : (state.currentPage || 1)
            var last = payload && payload.last_page != null ? parseInt(payload.last_page, 10) : (state.lastPage || 1)
            if (isNaN(current) || current < 1) current = 1
            if (isNaN(last) || last < 1) last = 1
            state.currentPage = current
            state.lastPage = last
            if (pageMeta) pageMeta.textContent = 'Page ' + current + ' of ' + last
            if (prevBtn) prevBtn.disabled = current <= 1
            if (nextBtn) nextBtn.disabled = current >= last
        }

        function buildMedBgQuery(page) {
            var params = []
            params.push('per_page=10')
            params.push('page=' + encodeURIComponent(page || 1))
            var cat = categorySelect ? String(categorySelect.value || '').trim() : ''
            if (cat) params.push('category=' + encodeURIComponent(cat))
            return params.join('&')
        }

        function loadRows(page) {
            if (!tableBody) return
            tableBody.innerHTML = '<tr><td colspan="5" class="py-4 text-center text-[0.78rem] text-slate-400">Loading entries…</td></tr>'
            showError('')
            var nextPage = page || state.currentPage || 1
            state.currentPage = nextPage

            apiFetch("{{ url('/api/medical-backgrounds') }}?" + buildMedBgQuery(nextPage), { method: 'GET' })
                .then(function (response) {
                    return response.json().then(function (data) {
                        return { ok: response.ok, data: data }
                    })
                })
                .then(function (result) {
                    if (!result.ok) {
                        showError('Failed to load medical background entries.')
                        rows = []
                        state.rows = rows
                        state.loaded = false
                        renderRows()
                        return
                    }
                    state.payload = result.data || null
                    setPaginationMeta(result.data || null)
                    rows = Array.isArray(result.data.data) ? result.data.data : (Array.isArray(result.data) ? result.data : [])
                    state.rows = rows
                    state.loaded = true
                    renderRows()
                })
                .catch(function () {
                    showError('Network error while loading medical background entries.')
                    rows = []
                    state.rows = rows
                    state.loaded = false
                    renderRows()
                })
        }

        function renderRows() {
            if (!tableBody) return
            var query = searchInput ? searchInput.value.toLowerCase().trim() : ''
            var filtered = Array.isArray(rows) ? rows.slice() : []
            if (query) {
                filtered = filtered.filter(function (r) {
                    var p = r.patient || null
                    var label = patientLabel(p).toLowerCase()
                    var email = p && p.email ? String(p.email).toLowerCase() : ''
                    return label.indexOf(query) !== -1 || email.indexOf(query) !== -1
                })
            }

            if (!filtered.length) {
                tableBody.innerHTML = '<tr><td colspan="5" class="py-4 text-center text-[0.78rem] text-slate-400">No entries found.</td></tr>'
                state.tableHtml = tableBody.innerHTML
                return
            }

            var html = ''
            filtered.forEach(function (r) {
                var p = r.patient || null
                var created = r.created_at ? String(r.created_at).slice(0, 10) : '—'
                html += '<tr class="border-b border-slate-50 last:border-0">' +
                    '<td class="py-2 pr-4 text-[0.78rem] text-slate-700">' + escapeHtml(patientLabel(p)) + '</td>' +
                    '<td class="py-2 pr-4 text-[0.78rem] text-slate-500">' + escapeHtml(categoryLabel(r.category)) + '</td>' +
                    '<td class="py-2 pr-4 text-[0.78rem] text-slate-700">' + escapeHtml(r.name || '—') + '</td>' +
                    '<td class="py-2 pr-4 text-[0.78rem] text-slate-500">' + (r.notes ? escapeHtml(r.notes) : '<span class="text-slate-400">—</span>') + '</td>' +
                    '<td class="py-2 pr-4 text-[0.78rem] text-slate-500">' + escapeHtml(created) + '</td>' +
                '</tr>'
            })

            tableBody.innerHTML = html
            state.tableHtml = tableBody.innerHTML
        }

        if (searchInput) {
            searchInput.addEventListener('input', renderRows)
        }
        if (categorySelect) {
            categorySelect.addEventListener('change', function () {
                loadRows(1)
            })
        }
        if (prevBtn) {
            prevBtn.addEventListener('click', function () {
                var current = state.currentPage || 1
                if (current <= 1) return
                loadRows(current - 1)
            })
        }
        if (nextBtn) {
            nextBtn.addEventListener('click', function () {
                var current = state.currentPage || 1
                var last = state.lastPage || 1
                if (current >= last) return
                loadRows(current + 1)
            })
        }

        if (state.loaded && state.payload) {
            rows = Array.isArray(state.rows) ? state.rows : []
            setPaginationMeta(state.payload)
            renderRows()
        } else {
            loadRows(state.currentPage || 1)
        }
    }
    window.__opoldocRegisterPageInit(window.__opoldoc_admin_medical_background_viewer_init, 'admin_medbg_table_body')
</script>
