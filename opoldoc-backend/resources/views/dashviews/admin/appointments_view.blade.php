<div class="bg-white border border-slate-200 rounded-[18px] p-5 shadow-[0_2px_10px_rgba(15,23,42,0.04)]">
    <div class="flex items-center justify-between mb-3">
        <h2 class="text-sm font-semibold text-slate-900">Appointments</h2>
        <span class="text-[0.7rem] text-slate-400 uppercase tracking-widest">Monitoring</span>
    </div>
    <p class="text-xs text-slate-500 mb-4">
        Global appointment monitoring with filters by date, doctor, and status.
    </p>

    <div id="adminAppointmentsError" class="hidden mb-3 rounded-lg border border-red-200 bg-red-50 px-3 py-2 text-[0.75rem] text-red-700"></div>

    <div class="mb-3 grid grid-cols-1 md:grid-cols-5 gap-2 md:items-end">
        <div>
            <label for="admin_appt_date" class="block text-[0.7rem] text-slate-600 mb-1">Date</label>
            <input id="admin_appt_date" type="date" class="w-full rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs text-slate-800 focus:border-green-500 focus:ring-2 focus:ring-green-200 outline-none">
        </div>
        <div>
            <label for="admin_appt_doctor" class="block text-[0.7rem] text-slate-600 mb-1">Doctor</label>
            <select id="admin_appt_doctor" class="w-full rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs text-slate-800 focus:border-green-500 focus:ring-2 focus:ring-green-200 outline-none">
                <option value="">All doctors</option>
            </select>
        </div>
        <div>
            <label for="admin_appt_status" class="block text-[0.7rem] text-slate-600 mb-1">Status</label>
            <select id="admin_appt_status" class="w-full rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs text-slate-800 focus:border-green-500 focus:ring-2 focus:ring-green-200 outline-none">
                <option value="">All statuses</option>
                <option value="pending">Pending</option>
                <option value="confirmed">Confirmed</option>
                <option value="completed">Completed</option>
                <option value="cancelled">Cancelled</option>
                <option value="no_show">No-show</option>
            </select>
        </div>
        <div>
            <label for="admin_appt_sort" class="block text-[0.7rem] text-slate-600 mb-1">Sort</label>
            <select id="admin_appt_sort" class="w-full rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs text-slate-800 focus:border-green-500 focus:ring-2 focus:ring-green-200 outline-none">
                <option value="newest" selected>Newest first</option>
                <option value="oldest">Oldest first</option>
            </select>
        </div>
        <div>
            <label for="admin_appt_search" class="block text-[0.7rem] text-slate-600 mb-1">Search</label>
            <input id="admin_appt_search" type="text" class="w-full rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs text-slate-800 focus:border-green-500 focus:ring-2 focus:ring-green-200 outline-none" placeholder="Patient/doctor name">
        </div>
    </div>

   <div class="overflow-auto scrollbar-hidden h-[300px]">
        <table class="min-w-full text-left text-xs text-slate-600">
            <thead>
                <tr class="border-b border-slate-100 text-[0.68rem] uppercase tracking-widest text-slate-400">
                    <th class="py-2 pr-4 font-semibold">ID</th>
                    <th class="py-2 pr-4 font-semibold">Datetime</th>
                    <th class="py-2 pr-4 font-semibold">Patient</th>
                    <th class="py-2 pr-4 font-semibold">Doctor</th>
                    <th class="py-2 pr-4 font-semibold">Type</th>
                    <th class="py-2 pr-4 font-semibold">Status</th>
                    <th class="py-2 pr-4 font-semibold">Reason</th>
                </tr>
            </thead>
            <tbody id="admin_appt_table_body" data-turbo-preserve="1">
                <tr>
                    <td colspan="7" class="py-4 text-center text-[0.78rem] text-slate-400">
                        Loading appointments…
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="flex items-center justify-between gap-3 text-[0.75rem] text-slate-500">
        <div id="adminApptPageMeta">Page 1 of 1</div>
        <div class="flex items-center gap-2">
            <button type="button" id="adminApptPrev" class="px-3 py-1.5 rounded-lg border border-slate-200 bg-white font-semibold text-slate-700 hover:bg-slate-50 disabled:opacity-60 disabled:cursor-not-allowed">Prev</button>
            <button type="button" id="adminApptNext" class="px-3 py-1.5 rounded-lg border border-slate-200 bg-white font-semibold text-slate-700 hover:bg-slate-50 disabled:opacity-60 disabled:cursor-not-allowed">Next</button>
        </div>
    </div>
</div>

<script>
    window.__opoldoc_admin_appointments_view_init = window.__opoldoc_admin_appointments_view_init || function () {
        if (!document.getElementById('admin_appt_table_body')) return
        var state = window.__opoldoc_admin_appointments_view_state = window.__opoldoc_admin_appointments_view_state || {
            appointmentsLoaded: false,
            doctorsLoaded: false,
            appointments: [],
            doctors: [],
            currentPage: 1,
            lastPage: 1
        }
        var errorBox = document.getElementById('adminAppointmentsError')
        var dateInput = document.getElementById('admin_appt_date')
        var doctorSelect = document.getElementById('admin_appt_doctor')
        var statusSelect = document.getElementById('admin_appt_status')
        var sortSelect = document.getElementById('admin_appt_sort')
        var searchInput = document.getElementById('admin_appt_search')
        var tableBody = document.getElementById('admin_appt_table_body')
        var pageMeta = document.getElementById('adminApptPageMeta')
        var prevBtn = document.getElementById('adminApptPrev')
        var nextBtn = document.getElementById('adminApptNext')

        var appointments = Array.isArray(state.appointments) ? state.appointments : []
        var doctors = Array.isArray(state.doctors) ? state.doctors : []
        state.appointments = appointments
        state.doctors = doctors

        function readSessionJson(key) {
            try {
                if (!window.sessionStorage) return null
                var raw = window.sessionStorage.getItem(key)
                if (!raw) return null
                return JSON.parse(raw)
            } catch (_) {
                return null
            }
        }

        function writeSessionJson(key, value) {
            try {
                if (!window.sessionStorage) return
                window.sessionStorage.setItem(key, JSON.stringify(value))
            } catch (_) {
            }
        }

        if (!state.doctorsLoaded) {
            var cachedDoctors = readSessionJson('opoldoc_admin_doctors_v1')
            if (Array.isArray(cachedDoctors) && cachedDoctors.length) {
                doctors = cachedDoctors
                state.doctors = doctors
                state.doctorsLoaded = true
            }
        }

        if (!state.appointmentsLoaded) {
            var cachedAppointments = readSessionJson('opoldoc_admin_appointments_v1')
            if (Array.isArray(cachedAppointments) && cachedAppointments.length) {
                appointments = cachedAppointments
                state.appointments = appointments
                state.appointmentsLoaded = true
            }
        }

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

        function personLabel(u, fallback) {
            if (!u) return fallback || '—'
            var name = ((u.firstname || '') + ' ' + (u.lastname || '')).trim()
            if (name) return name
            if (u.email) return u.email
            return fallback || ('User #' + u.user_id)
        }

        function statusBadge(status) {
            var key = String(status || '').toLowerCase()
            var map = {
                pending: 'bg-amber-50 text-amber-700 border-amber-100',
                confirmed: 'bg-green-50 text-green-700 border-green-100',
                completed: 'bg-emerald-50 text-emerald-700 border-emerald-100',
                cancelled: 'bg-slate-50 text-slate-600 border-slate-100',
                no_show: 'bg-rose-50 text-rose-700 border-rose-100'
            }
            var cls = map[key] || 'bg-slate-50 text-slate-600 border-slate-100'
            var label = key ? key.replace('_', ' ') : 'Unknown'
            label = label.charAt(0).toUpperCase() + label.slice(1)
            return '<span class="inline-flex items-center rounded-full px-2 py-0.5 text-[0.68rem] font-medium border ' + cls + '">' + escapeHtml(label) + '</span>'
        }

        function loadDoctors() {
            apiFetch("{{ url('/api/doctors') }}?per_page=100", { method: 'GET' })
                .then(function (response) {
                    return response.json().then(function (data) {
                        return { ok: response.ok, data: data }
                    })
                })
                .then(function (result) {
                    if (!result.ok) return
                    doctors = Array.isArray(result.data.data) ? result.data.data : (Array.isArray(result.data) ? result.data : [])
                    state.doctors = doctors
                    state.doctorsLoaded = true
                    writeSessionJson('opoldoc_admin_doctors_v1', doctors)
                    renderDoctorOptions()
                })
                .catch(function () {})
        }

        function renderDoctorOptions() {
            if (!doctorSelect) return
            var selected = doctorSelect.value
            var html = '<option value="">All doctors</option>'
            doctors.forEach(function (d) {
                html += '<option value="' + d.user_id + '">' + escapeHtml(personLabel(d, 'Doctor #' + d.user_id)) + '</option>'
            })
            doctorSelect.innerHTML = html
            doctorSelect.value = selected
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

        function buildAppointmentsQuery(page) {
            var params = []
            params.push('per_page=10')
            params.push('page=' + encodeURIComponent(page || 1))

            var selectedDate = dateInput ? String(dateInput.value || '').trim() : ''
            if (selectedDate) {
                params.push('start_date=' + encodeURIComponent(selectedDate))
                params.push('end_date=' + encodeURIComponent(selectedDate))
            }

            var selectedDoctor = doctorSelect ? String(doctorSelect.value || '').trim() : ''
            if (selectedDoctor) params.push('doctor_id=' + encodeURIComponent(selectedDoctor))

            var selectedStatus = statusSelect ? String(statusSelect.value || '').trim() : ''
            if (selectedStatus) params.push('status=' + encodeURIComponent(selectedStatus))

            var q = searchInput ? String(searchInput.value || '').trim() : ''
            if (q) params.push('search=' + encodeURIComponent(q))

            var selectedSort = sortSelect ? String(sortSelect.value || 'newest') : 'newest'
            params.push('order=' + encodeURIComponent(selectedSort === 'oldest' ? 'oldest' : 'latest'))

            return params.join('&')
        }

        function loadAppointments(page) {
            if (!tableBody) return
            tableBody.innerHTML = '<tr><td colspan="7" class="py-4 text-center text-[0.78rem] text-slate-400">Loading appointments…</td></tr>'
            showError('')
            var nextPage = page || state.currentPage || 1
            state.currentPage = nextPage

            apiFetch("{{ url('/api/appointments') }}?" + buildAppointmentsQuery(nextPage), { method: 'GET' })
                .then(function (response) {
                    return response.json().then(function (data) {
                        return { ok: response.ok, data: data }
                    })
                })
                .then(function (result) {
                    if (!result.ok) {
                        showError('Failed to load appointments.')
                        appointments = []
                        state.appointments = appointments
                        state.appointmentsLoaded = false
                        writeSessionJson('opoldoc_admin_appointments_v1', appointments)
                        renderAppointments()
                        return
                    }
                    state.payload = result.data || null
                    setPaginationMeta(result.data || null)
                    appointments = Array.isArray(result.data.data) ? result.data.data : (Array.isArray(result.data) ? result.data : [])
                    state.appointments = appointments
                    state.appointmentsLoaded = true
                    writeSessionJson('opoldoc_admin_appointments_v1', appointments)
                    renderAppointments()
                })
                .catch(function () {
                    showError('Network error while loading appointments.')
                    appointments = []
                    state.appointments = appointments
                    state.appointmentsLoaded = false
                    writeSessionJson('opoldoc_admin_appointments_v1', appointments)
                    renderAppointments()
                })
        }

        function renderAppointments() {
            if (!tableBody) return

            var rows = Array.isArray(appointments) ? appointments.slice() : []

            if (!rows.length) {
                tableBody.innerHTML = '<tr><td colspan="7" class="py-4 text-center text-[0.78rem] text-slate-400">No appointments found.</td></tr>'
                state.tableHtml = tableBody.innerHTML
                return
            }

            var html = ''
            rows.forEach(function (a) {
                var dt = a.appointment_datetime ? String(a.appointment_datetime).replace('T', ' ').slice(0, 16) : '—'
                var patient = personLabel(a.patient, 'Patient #' + (a.patient_id || ''))
                var doctor = personLabel(a.doctor, 'Doctor #' + (a.doctor_id || ''))
                html += '<tr class="border-b border-slate-50 last:border-0">' +
                    '<td class="py-2 pr-4 text-[0.78rem] text-slate-500">#' + escapeHtml(a.appointment_id || '') + '</td>' +
                    '<td class="py-2 pr-4 text-[0.78rem] text-slate-700">' + escapeHtml(dt) + '</td>' +
                    '<td class="py-2 pr-4 text-[0.78rem] text-slate-700">' + escapeHtml(patient) + '</td>' +
                    '<td class="py-2 pr-4 text-[0.78rem] text-slate-700">' + escapeHtml(doctor) + '</td>' +
                    '<td class="py-2 pr-4 text-[0.78rem] text-slate-500">' + escapeHtml(a.appointment_type || '—') + '</td>' +
                    '<td class="py-2 pr-4 text-[0.78rem]">' + statusBadge(a.status) + '</td>' +
                    '<td class="py-2 pr-4 text-[0.78rem] text-slate-500">' + (a.reason_for_visit ? escapeHtml(a.reason_for_visit) : '<span class="text-slate-400">—</span>') + '</td>' +
                '</tr>'
            })
            tableBody.innerHTML = html
            state.tableHtml = tableBody.innerHTML
        }

        function bindOnce(el, eventName, handler, flagName) {
            if (!el) return
            if (el.dataset && el.dataset[flagName] === '1') return
            el.addEventListener(eventName, handler)
            if (el.dataset) el.dataset[flagName] = '1'
        }

        bindOnce(dateInput, 'change', function () { loadAppointments(1) }, 'opoldocApptDateBound')
        bindOnce(doctorSelect, 'change', function () { loadAppointments(1) }, 'opoldocApptDoctorBound')
        bindOnce(statusSelect, 'change', function () { loadAppointments(1) }, 'opoldocApptStatusBound')
        bindOnce(sortSelect, 'change', function () { loadAppointments(1) }, 'opoldocApptSortBound')
        bindOnce(searchInput, 'input', function () {
            if (searchInput.__opoldocTimer) clearTimeout(searchInput.__opoldocTimer)
            searchInput.__opoldocTimer = setTimeout(function () {
                searchInput.__opoldocTimer = null
                loadAppointments(1)
            }, 250)
        }, 'opoldocApptSearchBound')
        bindOnce(prevBtn, 'click', function () {
            var current = state.currentPage || 1
            if (current <= 1) return
            loadAppointments(current - 1)
        }, 'opoldocApptPrevBound')
        bindOnce(nextBtn, 'click', function () {
            var current = state.currentPage || 1
            var last = state.lastPage || 1
            if (current >= last) return
            loadAppointments(current + 1)
        }, 'opoldocApptNextBound')

        if (state.doctorsLoaded) {
            doctors = Array.isArray(state.doctors) ? state.doctors : []
            renderDoctorOptions()
        } else {
            loadDoctors()
        }

        if (state.appointmentsLoaded && state.payload) {
            appointments = Array.isArray(state.appointments) ? state.appointments : []
            setPaginationMeta(state.payload)
            renderAppointments()
        } else {
            loadAppointments(state.currentPage || 1)
        }
    }
    window.__opoldocRegisterPageInit(window.__opoldoc_admin_appointments_view_init, 'admin_appt_table_body')
</script>
