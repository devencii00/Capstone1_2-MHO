<div class="bg-white border border-slate-200 rounded-[18px] p-5 shadow-[0_2px_10px_rgba(15,23,42,0.04)]">
    <div class="flex items-center justify-between mb-3">
        <h2 class="text-sm font-semibold text-slate-900">User Management</h2>
        <span class="text-[0.7rem] text-slate-400 uppercase tracking-widest">Accounts</span>
    </div>
    <p class="text-xs text-slate-500 mb-3">
        Create users by email invitation, edit accounts, suspend or activate, search or filter, and view dependents.
    </p>

    <div id="adminUserError" class="hidden mb-3 rounded-lg border border-red-200 bg-red-50 px-3 py-2 text-[0.75rem] text-red-700"></div>
    <div id="adminUserSuccess" class="hidden mb-3 rounded-lg border border-emerald-200 bg-emerald-50 px-3 py-2 text-[0.75rem] text-emerald-700"></div>

    <form id="adminCreateUserForm" class="mb-4 grid gap-2 grid-cols-1 md:grid-cols-4 items-end">
        <div>
            <label for="admin_new_email" class="block text-[0.7rem] text-slate-600 mb-1">Email</label>
            <input id="admin_new_email" type="email" class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs text-slate-800 focus:border-green-500 focus:ring-2 focus:ring-green-200 outline-none" required>
        </div>
        <div>
            <label for="admin_new_role" class="block text-[0.7rem] text-slate-600 mb-1">Role</label>
            <select id="admin_new_role" class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs text-slate-800 focus:border-green-500 focus:ring-2 focus:ring-green-200 outline-none">
                <option value="admin">Admin</option>
                <option value="doctor">Doctor</option>
                <option value="receptionist">Receptionist</option>
                <option value="patient">Patient</option>
            </select>
        </div>
        <div class="text-[0.7rem] text-slate-500">
            A temporary password will be generated and emailed to the user.
        </div>
        <div class="flex items-center gap-2">
            <button type="submit" id="adminCreateUserSubmit" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-green-600 text-white text-[0.78rem] font-semibold hover:bg-green-700 transition-colors disabled:opacity-60 disabled:hover:bg-green-600">
                <span id="adminCreateUserSpinner" class="hidden w-3.5 h-3.5 border-2 border-white/40 border-t-white rounded-full animate-spin"></span>
                <span id="adminCreateUserSubmitLabel">Create user</span>
            </button>
        </div>
    </form>

    <div id="adminUserConfirmOverlay" class="hidden fixed inset-0 z-[70] bg-slate-900/40 items-center justify-center p-4">
        <div class="w-full max-w-sm rounded-2xl bg-white border border-slate-200 shadow-[0_12px_30px_rgba(15,23,42,0.24)] p-4">
            <div class="flex items-start gap-3">
                <div class="w-9 h-9 rounded-xl bg-amber-50 border border-amber-100 flex items-center justify-center text-amber-700">
                    <x-lucide-info class="w-[18px] h-[18px]" />
                </div>
                <div class="flex-1">
                    <div class="text-sm font-semibold text-slate-900">Confirm</div>
                    <div id="adminUserConfirmMessage" class="text-[0.78rem] text-slate-600 mt-0.5">Are you sure?</div>
                </div>
            </div>
            <div class="mt-4 flex items-center justify-end gap-2">
                <button type="button" id="adminUserConfirmCancel" class="px-3 py-2 rounded-xl border border-slate-200 bg-white text-[0.78rem] font-semibold text-slate-700 hover:bg-slate-50">Cancel</button>
                <button type="button" id="adminUserConfirmOk" class="px-3 py-2 rounded-xl bg-green-600 text-white text-[0.78rem] font-semibold hover:bg-green-700">Confirm</button>
            </div>
        </div>
    </div>

    <div id="adminUserEditOverlay" class="hidden fixed inset-0 z-50 bg-slate-900/40 items-center justify-center p-4">
        <div class="w-full max-w-lg rounded-2xl bg-white border border-slate-200 shadow-[0_12px_30px_rgba(15,23,42,0.24)] overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <div class="text-sm font-semibold text-slate-900">Edit user</div>
                    <div id="adminUserEditSubtitle" class="text-[0.72rem] text-slate-500">Update basic account information.</div>
                </div>
                <button type="button" id="adminUserEditClose" class="text-slate-400 hover:text-slate-600">
                    <x-lucide-x class="w-[20px] h-[20px]" />
                </button>
            </div>
            <div class="p-5">
                <div id="adminUserEditError" class="hidden mb-3 rounded-lg border border-red-200 bg-red-50 px-3 py-2 text-[0.75rem] text-red-700"></div>
                <form id="adminUserEditForm" class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    <div>
                        <label for="adminUserEditFirstname" class="block text-[0.7rem] text-slate-600 mb-1">First name</label>
                        <input id="adminUserEditFirstname" type="text" class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs text-slate-800 focus:border-green-500 focus:ring-2 focus:ring-green-200 outline-none">
                    </div>
                    <div>
                        <label for="adminUserEditMiddlename" class="block text-[0.7rem] text-slate-600 mb-1">Middle name</label>
                        <input id="adminUserEditMiddlename" type="text" class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs text-slate-800 focus:border-green-500 focus:ring-2 focus:ring-green-200 outline-none">
                    </div>
                    <div>
                        <label for="adminUserEditLastname" class="block text-[0.7rem] text-slate-600 mb-1">Last name</label>
                        <input id="adminUserEditLastname" type="text" class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs text-slate-800 focus:border-green-500 focus:ring-2 focus:ring-green-200 outline-none">
                    </div>
                    <div>
                        <label for="adminUserEditContact" class="block text-[0.7rem] text-slate-600 mb-1">Contact number</label>
                        <input id="adminUserEditContact" type="tel" inputmode="tel" class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs text-slate-800 focus:border-green-500 focus:ring-2 focus:ring-green-200 outline-none" placeholder="+63XXXXXXXXXX">
                    </div>
                    <div>
                        <label for="adminUserEditHireDate" class="block text-[0.7rem] text-slate-600 mb-1">Hire date</label>
                        <input id="adminUserEditHireDate" type="date" class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs text-slate-800 focus:border-green-500 focus:ring-2 focus:ring-green-200 outline-none">
                    </div>
                    <div class="md:col-span-2">
                        <label for="adminUserEditEmail" class="block text-[0.7rem] text-slate-600 mb-1">Email</label>
                        <input id="adminUserEditEmail" type="email" class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs text-slate-800 focus:border-green-500 focus:ring-2 focus:ring-green-200 outline-none">
                    </div>
                    <div class="md:col-span-2 flex items-center justify-end gap-2 pt-1">
                        <button type="button" id="adminUserEditCancel" class="px-3 py-2 rounded-xl border border-slate-200 bg-white text-[0.78rem] font-semibold text-slate-700 hover:bg-slate-50">Cancel</button>
                        <button type="submit" id="adminUserEditSave" class="inline-flex items-center justify-center gap-2 px-4 py-2 rounded-xl bg-green-600 text-white text-[0.78rem] font-semibold hover:bg-green-700 transition-colors disabled:opacity-60 disabled:hover:bg-green-600">
                            <span id="adminUserEditSpinner" class="hidden w-3.5 h-3.5 border-2 border-white/40 border-t-white rounded-full animate-spin"></span>
                            <span>Save changes</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div id="adminUserStatusOverlay" class="hidden fixed inset-0 z-50 bg-slate-900/40 items-center justify-center p-4">
        <div class="w-full max-w-md rounded-2xl bg-white border border-slate-200 shadow-[0_12px_30px_rgba(15,23,42,0.24)] overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <div class="text-sm font-semibold text-slate-900">Set account status</div>
                    <div id="adminUserStatusSubtitle" class="text-[0.72rem] text-slate-500">Suspend or restore this account.</div>
                </div>
                <button type="button" id="adminUserStatusClose" class="text-slate-400 hover:text-slate-600">
                    <x-lucide-x class="w-[20px] h-[20px]" />
                </button>
            </div>
            <div class="p-5">
                <div id="adminUserStatusError" class="hidden mb-3 rounded-lg border border-red-200 bg-red-50 px-3 py-2 text-[0.75rem] text-red-700"></div>
                <form id="adminUserStatusForm" class="space-y-3">
                    <div>
                        <label for="adminUserStatusSelect" class="block text-[0.7rem] text-slate-600 mb-1">Status</label>
                        <select id="adminUserStatusSelect" class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs text-slate-800 focus:border-green-500 focus:ring-2 focus:ring-green-200 outline-none">
                            <option value="active">Active (Restore)</option>
                            <option value="suspended">Suspended</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                    <div class="flex items-center justify-end gap-2 pt-1">
                        <button type="button" id="adminUserStatusCancel" class="px-3 py-2 rounded-xl border border-slate-200 bg-white text-[0.78rem] font-semibold text-slate-700 hover:bg-slate-50">Cancel</button>
                        <button type="submit" id="adminUserStatusSave" class="inline-flex items-center justify-center gap-2 px-4 py-2 rounded-xl bg-green-600 text-white text-[0.78rem] font-semibold hover:bg-green-700 transition-colors disabled:opacity-60 disabled:hover:bg-green-600">
                            <span id="adminUserStatusSpinner" class="hidden w-3.5 h-3.5 border-2 border-white/40 border-t-white rounded-full animate-spin"></span>
                            <span>Set status</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div id="adminDependentsOverlay" class="hidden fixed inset-0 z-[80] bg-slate-900/40">
        <div id="adminDependentsDrawer" class="absolute inset-y-0 right-0 w-full max-w-lg bg-white border-l border-slate-200 shadow-[0_12px_30px_rgba(15,23,42,0.24)] transform translate-x-full transition-transform duration-200 ease-out">
            <div class="px-5 py-4 border-b border-slate-100 flex items-start justify-between gap-3">
                <div class="min-w-0">
                    <div id="adminDependentsTitle" class="text-sm font-semibold text-slate-900 truncate">Dependents</div>
                    <div id="adminDependentsSubtitle" class="text-[0.72rem] text-slate-500 truncate">Loading…</div>
                </div>
                <button type="button" id="adminDependentsClose" class="text-slate-400 hover:text-slate-600 flex-shrink-0">
                    <x-lucide-x class="w-[20px] h-[20px]" />
                </button>
            </div>
            <div id="adminDependentsBody" class="p-5">
                <div id="adminDependentsListView"></div>
                <div id="adminDependentsDetailView" class="hidden"></div>
            </div>
        </div>
    </div>

    <div class="mb-3 flex flex-col gap-2 md:flex-row md:items-end">
        <div class="flex-1">
            <label for="admin_user_search" class="block text-[0.7rem] text-slate-600 mb-1">Search users</label>
            <input id="admin_user_search" type="text" class="w-full rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs text-slate-800 focus:border-green-500 focus:ring-2 focus:ring-green-200 outline-none" placeholder="Search by name, email, or ID">
        </div>
        <div class="w-full md:w-48">
            <label for="admin_user_role_filter" class="block text-[0.7rem] text-slate-600 mb-1">Filter by role</label>
            <select id="admin_user_role_filter" class="w-full rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs text-slate-800 focus:border-green-500 focus:ring-2 focus:ring-green-200 outline-none">
                <option value="">All roles</option>
                <option value="admin">Admin</option>
                <option value="doctor">Doctor</option>
                <option value="receptionist">Receptionist</option>
                <option value="patient">Patient</option>
            </select>
        </div>
        <div class="w-full md:w-44">
            <label for="admin_user_status_filter" class="block text-[0.7rem] text-slate-600 mb-1">Filter by status</label>
            <select id="admin_user_status_filter" class="w-full rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs text-slate-800 focus:border-green-500 focus:ring-2 focus:ring-green-200 outline-none">
                <option value="">All statuses</option>
                <option value="active">Active</option>
                <option value="inactive">Inactive</option>
                <option value="suspended">Suspended</option>
            </select>
        </div>
        <div class="w-full md:w-40">
            <label for="admin_user_sort" class="block text-[0.7rem] text-slate-600 mb-1">Sort</label>
            <select id="admin_user_sort" class="w-full rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs text-slate-800 focus:border-green-500 focus:ring-2 focus:ring-green-200 outline-none">
                <option value="created_desc">Newest first</option>
                <option value="created_asc">Oldest first</option>
                <option value="email_asc">Email A–Z</option>
                <option value="email_desc">Email Z–A</option>
            </select>
        </div>
    </div>

   <div class="overflow-x-auto overflow-y-auto scrollbar-hidden mb-4 h-[400px]">
        <table class="min-w-full text-left text-xs text-slate-600">
            <thead>
                <tr class="border-b border-slate-100 text-[0.68rem] uppercase tracking-widest text-slate-400">
                    <th class="py-2 pr-4 font-semibold">ID</th>
                    <th class="py-2 pr-4 font-semibold">Employee no.</th>
                    <th class="py-2 pr-4 font-semibold">Hire date</th>
                    <th class="py-2 pr-4 font-semibold">Name</th>
                    <th class="py-2 pr-4 font-semibold">Contact</th>
                    <th class="py-2 pr-4 font-semibold">Email</th>
                    <th class="py-2 pr-4 font-semibold">Current role</th>
                    <th class="py-2 pr-4 font-semibold">Status</th>
                    <th class="py-2 pr-4 font-semibold">Created</th>
                    <th class="py-2 pr-4 font-semibold">Actions</th>
                </tr>
            </thead>
            <tbody id="admin_user_table_body" data-turbo-preserve="1">
                <tr>
                    <td colspan="10" class="py-4 text-center text-[0.78rem] text-slate-400">
                        Loading users…
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="flex items-center justify-between gap-3 text-[0.75rem] text-slate-500">
        <div id="adminUserPageMeta">Page 1 of 1</div>
        <div class="flex items-center gap-2">
            <button type="button" id="adminUserPrev" class="px-3 py-1.5 rounded-lg border border-slate-200 bg-white font-semibold text-slate-700 hover:bg-slate-50 disabled:opacity-60 disabled:cursor-not-allowed">Prev</button>
            <button type="button" id="adminUserNext" class="px-3 py-1.5 rounded-lg border border-slate-200 bg-white font-semibold text-slate-700 hover:bg-slate-50 disabled:opacity-60 disabled:cursor-not-allowed">Next</button>
        </div>
    </div>
</div>

<template id="adminManageUserIconArrowLeft">
    <x-lucide-arrow-left class="w-[18px] h-[18px]" />
</template>

<script>
    window.__opoldoc_admin_manage_user_init = window.__opoldoc_admin_manage_user_init || function () {
        if (!document.getElementById('adminCreateUserForm')) return
        var iconArrowLeft = (function () {
            var tpl = document.getElementById('adminManageUserIconArrowLeft')
            return tpl ? String(tpl.innerHTML || '').trim() : ''
        })()
        var form = document.getElementById('adminCreateUserForm')
        var errorBox = document.getElementById('adminUserError')
        var successBox = document.getElementById('adminUserSuccess')
        var submitBtn = document.getElementById('adminCreateUserSubmit')
        var submitSpinner = document.getElementById('adminCreateUserSpinner')
        var submitLabel = document.getElementById('adminCreateUserSubmitLabel')

        var confirmOverlay = document.getElementById('adminUserConfirmOverlay')
        var confirmMessage = document.getElementById('adminUserConfirmMessage')
        var confirmOk = document.getElementById('adminUserConfirmOk')
        var confirmCancel = document.getElementById('adminUserConfirmCancel')
        var confirmResolver = null

        function showUserError(message) {
            if (!errorBox) {
                return
            }
            errorBox.textContent = message || ''
            if (message) {
                errorBox.classList.remove('hidden')
            } else {
                errorBox.classList.add('hidden')
            }
        }

        function showUserSuccess(message) {
            if (!successBox) return
            successBox.textContent = message || ''
            if (message) {
                successBox.classList.remove('hidden')
                setTimeout(function () {
                    showUserSuccess('')
                }, 3500)
            } else {
                successBox.classList.add('hidden')
            }
        }

        function setSubmitting(isSubmitting) {
            if (submitBtn) submitBtn.disabled = !!isSubmitting
            if (submitSpinner) submitSpinner.classList.toggle('hidden', !isSubmitting)
            if (submitLabel) submitLabel.textContent = isSubmitting ? 'Creating...' : 'Create user'
        }

        function confirmAction(message) {
            return new Promise(function (resolve) {
                if (!confirmOverlay || !confirmMessage || !confirmOk || !confirmCancel) {
                    resolve(window.confirm(message || 'Are you sure?'))
                    return
                }
                confirmMessage.textContent = message || 'Are you sure?'
                confirmResolver = resolve
                confirmOverlay.classList.remove('hidden')
                confirmOverlay.classList.add('flex')
            })
        }

        function closeConfirm(result) {
            if (confirmOverlay) {
                confirmOverlay.classList.add('hidden')
                confirmOverlay.classList.remove('flex')
            }
            var resolver = confirmResolver
            confirmResolver = null
            if (typeof resolver === 'function') {
                resolver(!!result)
            }
        }

        if (confirmOk) confirmOk.addEventListener('click', function () { closeConfirm(true) })
        if (confirmCancel) confirmCancel.addEventListener('click', function () { closeConfirm(false) })
        if (confirmOverlay) {
            confirmOverlay.addEventListener('click', function (e) {
                if (e.target === confirmOverlay) closeConfirm(false)
            })
        }

        if (form) {
            form.addEventListener('submit', function (e) {
                e.preventDefault()

                showUserError('')
                showUserSuccess('')

                var emailInput = document.getElementById('admin_new_email')
                var roleSelect = document.getElementById('admin_new_role')

                var email = emailInput ? emailInput.value : ''
                var role = roleSelect ? roleSelect.value : ''

                if (!email) {
                    showUserError('Email is required.')
                    return
                }

                var body = {
                    email: email,
                    role: role || 'patient'
                }

                confirmAction('Create this user and email temporary credentials?')
                    .then(function (confirmed) {
                        if (!confirmed) return
                        setSubmitting(true)
                        apiFetch("{{ url('/api/users/invite') }}", {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json'
                            },
                            body: JSON.stringify(body)
                        })
                            .then(function (response) {
                                return response.json().then(function (data) {
                                    return { ok: response.ok, status: response.status, data: data }
                                }).catch(function () {
                                    return { ok: response.ok, status: response.status, data: null }
                                })
                            })
                            .then(function (result) {
                                if (!result.ok) {
                                    var message = result.data && result.data.message ? result.data.message : 'Failed to create user.'
                                    showUserError(message)
                                    return
                                }

                                showUserSuccess('Account created and credentials email sent.')
                                if (emailInput) emailInput.value = ''
                                setTimeout(function () {
                                    if (typeof loadUsers === 'function') {
                                        loadUsers(1)
                                        return
                                    }
                                    if (window.Turbo && typeof window.Turbo.visit === 'function') {
                                        window.Turbo.visit(window.location.href, { action: 'replace' })
                                        return
                                    }
                                    window.location.reload()
                                }, 700)
                            })
                            .catch(function () {
                                showUserError('Network error while creating user.')
                            })
                            .finally(function () {
                                setSubmitting(false)
                            })
                    })
            })
        }

        var deleteButtons = document.querySelectorAll('.admin-user-delete')
        deleteButtons.forEach(function (button) {
            button.addEventListener('click', function () {
                var userId = this.getAttribute('data-user-id')
                if (!userId) {
                    return
                }
                showUserError('')
                showUserSuccess('')
                confirmAction('Delete this user?')
                    .then(function (confirmed) {
                        if (!confirmed) return
                        apiFetch("{{ url('/api/users') }}/" + userId, {
                            method: 'DELETE'
                        })
                            .then(function (response) {
                                return response.json().then(function (data) {
                                    return { ok: response.ok, status: response.status, data: data }
                                }).catch(function () {
                                    return { ok: response.ok, status: response.status, data: null }
                                })
                            })
                            .then(function (result) {
                                if (!result.ok) {
                                    var msg = (result.data && result.data.message) ? result.data.message : 'Failed to delete user.'
                                    showUserError(msg)
                                    return
                                }
                                showUserSuccess('User deleted.')
                                setTimeout(function () {
                                    if (typeof loadUsers === 'function') {
                                        loadUsers(1)
                                        return
                                    }
                                    if (window.Turbo && typeof window.Turbo.visit === 'function') {
                                        window.Turbo.visit(window.location.href, { action: 'replace' })
                                        return
                                    }
                                    window.location.reload()
                                }, 700)
                            })
                            .catch(function () {})
                    })
            })
        })

        var userTableState = window.__opoldoc_admin_manage_user_state = window.__opoldoc_admin_manage_user_state || {
            loaded: false,
            users: [],
            currentPage: 1,
            lastPage: 1
        }
        var users = Array.isArray(userTableState.users) ? userTableState.users : []
        userTableState.users = users

        var searchInput = document.getElementById('admin_user_search')
        var roleFilter = document.getElementById('admin_user_role_filter')
        var statusFilter = document.getElementById('admin_user_status_filter')
        var sortSelect = document.getElementById('admin_user_sort')
        var tableBody = document.getElementById('admin_user_table_body')
        var pageMeta = document.getElementById('adminUserPageMeta')
        var prevBtn = document.getElementById('adminUserPrev')
        var nextBtn = document.getElementById('adminUserNext')

        var dependentsOverlay = document.getElementById('adminDependentsOverlay')
        var dependentsDrawer = document.getElementById('adminDependentsDrawer')
        var dependentsClose = document.getElementById('adminDependentsClose')
        var dependentsTitle = document.getElementById('adminDependentsTitle')
        var dependentsSubtitle = document.getElementById('adminDependentsSubtitle')
        var dependentsListView = document.getElementById('adminDependentsListView')
        var dependentsDetailView = document.getElementById('adminDependentsDetailView')

        var dependentsParentUserId = null
        var dependentsCache = []

        var userEditOverlay = document.getElementById('adminUserEditOverlay')
        var userEditClose = document.getElementById('adminUserEditClose')
        var userEditCancel = document.getElementById('adminUserEditCancel')
        var userEditForm = document.getElementById('adminUserEditForm')
        var userEditError = document.getElementById('adminUserEditError')
        var userEditSubtitle = document.getElementById('adminUserEditSubtitle')
        var userEditFirstname = document.getElementById('adminUserEditFirstname')
        var userEditMiddlename = document.getElementById('adminUserEditMiddlename')
        var userEditLastname = document.getElementById('adminUserEditLastname')
        var userEditContact = document.getElementById('adminUserEditContact')
        var userEditHireDate = document.getElementById('adminUserEditHireDate')
        var userEditEmail = document.getElementById('adminUserEditEmail')
        var userEditSave = document.getElementById('adminUserEditSave')
        var userEditSpinner = document.getElementById('adminUserEditSpinner')

        var userStatusOverlay = document.getElementById('adminUserStatusOverlay')
        var userStatusClose = document.getElementById('adminUserStatusClose')
        var userStatusCancel = document.getElementById('adminUserStatusCancel')
        var userStatusForm = document.getElementById('adminUserStatusForm')
        var userStatusError = document.getElementById('adminUserStatusError')
        var userStatusSubtitle = document.getElementById('adminUserStatusSubtitle')
        var userStatusSelect = document.getElementById('adminUserStatusSelect')
        var userStatusSave = document.getElementById('adminUserStatusSave')
        var userStatusSpinner = document.getElementById('adminUserStatusSpinner')

        var editingUserId = null
        var statusUserId = null

        function showInlineBox(el, message) {
            if (!el) return
            el.textContent = message || ''
            el.classList.toggle('hidden', !message)
        }

        function setUserEditSubmitting(isSubmitting) {
            if (userEditSave) userEditSave.disabled = !!isSubmitting
            if (userEditSpinner) userEditSpinner.classList.toggle('hidden', !isSubmitting)
        }

        function setUserStatusSubmitting(isSubmitting) {
            if (userStatusSave) userStatusSave.disabled = !!isSubmitting
            if (userStatusSpinner) userStatusSpinner.classList.toggle('hidden', !isSubmitting)
        }

        function formatUserFullName(user) {
            if (!user) return ''
            var parts = []
            if (user.firstname) parts.push(String(user.firstname))
            if (user.middlename) parts.push(String(user.middlename))
            if (user.lastname) parts.push(String(user.lastname))
            return parts.join(' ').trim()
        }

        function normalizePhilippinesNumber(value) {
            var raw = String(value || '').trim()
            if (!raw) {
                return ''
            }
            raw = raw.replace(/\s+/g, '').replace(/-/g, '')
            if (raw.startsWith('+63')) {
                return raw
            }
            if (raw.startsWith('63')) {
                return '+' + raw
            }
            if (raw.startsWith('0') && raw.length >= 2) {
                return '+63' + raw.slice(1)
            }
            if (/^\d+$/.test(raw)) {
                return '+63' + raw
            }
            return raw
        }

        function isValidPhilippinesNumber(value) {
            var normalized = normalizePhilippinesNumber(value)
            return /^\+63\d{10}$/.test(normalized)
        }

        function isValidName(value) {
            var v = String(value || '').trim()
            if (v === '') {
                return true
            }
            try {
                return /^[\p{L}\p{M}][\p{L}\p{M}\s.'\-\u00B7]*$/u.test(v)
            } catch (_) {
                return /^[A-Za-z][A-Za-z\s.'-]*$/.test(v)
            }
        }

        function normalizePersonName(value) {
            var s = String(value || '').trim()
            if (!s) return ''
            s = s.replace(/\s+/g, ' ')
            s = s.replace(/\s*([.'\-\u00B7])\s*/g, '$1')
            return s
        }

        function openUserEditModal(user) {
            if (!userEditOverlay) return
            editingUserId = user && user.user_id ? String(user.user_id) : null
            showInlineBox(userEditError, '')
            setUserEditSubmitting(false)

            var name = formatUserFullName(user)
            if (!name) {
                name = user && user.email ? String(user.email) : ('User #' + (user && user.user_id ? user.user_id : ''))
            }
            if (userEditSubtitle) {
                userEditSubtitle.textContent = 'Editing — ' + name
            }
            if (userEditFirstname) userEditFirstname.value = user.firstname || ''
            if (userEditMiddlename) userEditMiddlename.value = user.middlename || ''
            if (userEditLastname) userEditLastname.value = user.lastname || ''
            if (userEditContact) {
                var normalizedContact = normalizePhilippinesNumber(user.contact_number || '')
                userEditContact.value = normalizedContact || '+63'
            }
            if (userEditHireDate) {
                var hireDateRaw = user && user.hire_date ? String(user.hire_date) : ''
                userEditHireDate.value = hireDateRaw ? hireDateRaw.slice(0, 10) : ''
            }
            if (userEditEmail) userEditEmail.value = user.email || ''

            userEditOverlay.classList.remove('hidden')
            userEditOverlay.classList.add('flex')
        }

        function closeUserEditModal() {
            if (!userEditOverlay) return
            userEditOverlay.classList.add('hidden')
            userEditOverlay.classList.remove('flex')
            editingUserId = null
        }

        function openUserStatusModal(user) {
            if (!userStatusOverlay) return
            statusUserId = user && user.user_id ? String(user.user_id) : null
            showInlineBox(userStatusError, '')
            setUserStatusSubmitting(false)

            var name = formatUserFullName(user)
            if (!name) {
                name = user && user.email ? String(user.email) : ('User #' + (user && user.user_id ? user.user_id : ''))
            }
            if (userStatusSubtitle) {
                userStatusSubtitle.textContent = 'Updating status — ' + name
            }
            if (userStatusSelect) {
                userStatusSelect.value = (user.status || 'active')
            }

            userStatusOverlay.classList.remove('hidden')
            userStatusOverlay.classList.add('flex')
        }

        function closeUserStatusModal() {
            if (!userStatusOverlay) return
            userStatusOverlay.classList.add('hidden')
            userStatusOverlay.classList.remove('flex')
            statusUserId = null
        }

        function fetchUser(userId) {
            return apiFetch("{{ url('/api/users') }}/" + userId, { method: 'GET' })
                .then(function (response) {
                    return response.json().then(function (data) {
                        return { ok: response.ok, status: response.status, data: data }
                    }).catch(function () {
                        return { ok: response.ok, status: response.status, data: null }
                    })
                })
        }

        if (userEditClose) userEditClose.addEventListener('click', closeUserEditModal)
        if (userEditCancel) userEditCancel.addEventListener('click', closeUserEditModal)
        if (userEditOverlay) {
            userEditOverlay.addEventListener('click', function (e) {
                if (e.target === userEditOverlay) closeUserEditModal()
            })
        }
        if (userStatusClose) userStatusClose.addEventListener('click', closeUserStatusModal)
        if (userStatusCancel) userStatusCancel.addEventListener('click', closeUserStatusModal)
        if (userStatusOverlay) {
            userStatusOverlay.addEventListener('click', function (e) {
                if (e.target === userStatusOverlay) closeUserStatusModal()
            })
        }

        function statusBadgeClass(status) {
            var map = {
                active: 'bg-emerald-50 text-emerald-700 border-emerald-100',
                inactive: 'bg-slate-50 text-slate-600 border-slate-100',
                suspended: 'bg-amber-50 text-amber-700 border-amber-100'
            }
            return map[String(status || '').toLowerCase()] || 'bg-slate-50 text-slate-600 border-slate-100'
        }

        function setUserPaginationMeta(payload) {
            var current = payload && payload.current_page != null ? parseInt(payload.current_page, 10) : (userTableState.currentPage || 1)
            var last = payload && payload.last_page != null ? parseInt(payload.last_page, 10) : (userTableState.lastPage || 1)
            if (isNaN(current) || current < 1) current = 1
            if (isNaN(last) || last < 1) last = 1
            userTableState.currentPage = current
            userTableState.lastPage = last
            if (pageMeta) pageMeta.textContent = 'Page ' + current + ' of ' + last
            if (prevBtn) prevBtn.disabled = current <= 1
            if (nextBtn) nextBtn.disabled = current >= last
        }

        function buildUsersQuery(page) {
            var params = []
            params.push('per_page=10')
            params.push('page=' + encodeURIComponent(page || 1))
            var q = searchInput ? String(searchInput.value || '').trim() : ''
            if (q) params.push('search=' + encodeURIComponent(q))
            var role = roleFilter ? String(roleFilter.value || '').trim() : ''
            if (role) params.push('role=' + encodeURIComponent(role))
            var status = statusFilter ? String(statusFilter.value || '').trim() : ''
            if (status) params.push('status=' + encodeURIComponent(status))
            var sortValue = sortSelect ? String(sortSelect.value || 'created_desc') : 'created_desc'
            if (sortValue === 'created_asc') params.push('order=oldest')
            else if (sortValue === 'email_asc') params.push('order=email_asc')
            else if (sortValue === 'email_desc') params.push('order=email_desc')
            else params.push('order=latest')
            return params.join('&')
        }

        function bindUserRowActions() {
            document.querySelectorAll('.admin-user-edit').forEach(function (button) {
                if (button.dataset.opoldocBound === '1') return
                button.dataset.opoldocBound = '1'
                button.addEventListener('click', function () {
                    var userId = this.getAttribute('data-user-id')
                    if (!userId) return
                    showUserError('')
                    showUserSuccess('')
                    fetchUser(userId)
                        .then(function (result) {
                            if (!result.ok || !result.data) {
                                showUserError('Failed to load user details.')
                                return
                            }
                            openUserEditModal(result.data)
                        })
                        .catch(function () {
                            showUserError('Network error while loading user.')
                        })
                })
            })

            document.querySelectorAll('.admin-user-toggle-status').forEach(function (button) {
                if (button.dataset.opoldocBound === '1') return
                button.dataset.opoldocBound = '1'
                button.addEventListener('click', function () {
                    var userId = this.getAttribute('data-user-id')
                    if (!userId) return
                    showUserError('')
                    showUserSuccess('')
                    fetchUser(userId)
                        .then(function (result) {
                            if (!result.ok || !result.data) {
                                showUserError('Failed to load user details.')
                                return
                            }
                            openUserStatusModal(result.data)
                        })
                        .catch(function () {
                            showUserError('Network error while loading user.')
                        })
                })
            })

            document.querySelectorAll('.admin-user-dependents').forEach(function (button) {
                if (button.dataset.opoldocBound === '1') return
                button.dataset.opoldocBound = '1'
                button.addEventListener('click', function () {
                    var userId = this.getAttribute('data-user-id')
                    openDependentsDrawer()
                    loadDependents(userId)
                })
            })
        }

        function renderUsers() {
            if (!tableBody) return
            var rows = Array.isArray(users) ? users : []
            if (!rows.length) {
                tableBody.innerHTML = '<tr><td colspan="10" class="py-4 text-center text-[0.78rem] text-slate-400">No users found.</td></tr>'
                userTableState.tableHtml = tableBody.innerHTML
                return
            }

            var html = ''
            rows.forEach(function (user) {
                var status = String(user.status || 'active').toLowerCase()
                var statusClass = statusBadgeClass(status)
                var fullName = formatUserFullName(user)
                var contact = user.contact_number ? String(user.contact_number) : ''
                var hireDate = user.hire_date ? String(user.hire_date).slice(0, 10) : ''
                var created = user.created_at ? String(user.created_at).slice(0, 10) : '—'
                var statusBtn = (status === 'suspended' || status === 'inactive')
                    ? '<button type="button" class="px-2 py-1 rounded-md border border-emerald-200 bg-emerald-50 text-emerald-700 hover:bg-emerald-100 text-[0.72rem] font-semibold admin-user-toggle-status" data-user-id="' + escapeHtml(user.user_id) + '">Activate</button>'
                    : '<button type="button" class="px-2 py-1 rounded-md border border-amber-200 bg-amber-50 text-amber-700 hover:bg-amber-100 text-[0.72rem] font-semibold admin-user-toggle-status" data-user-id="' + escapeHtml(user.user_id) + '">Suspend</button>'

                html += '<tr class="border-b border-slate-50 last:border-0 admin-user-row" data-user-id="' + escapeHtml(user.user_id) + '">' +
                    '<td class="py-2 pr-4 text-[0.78rem] text-slate-500">#' + escapeHtml(user.user_id) + '</td>' +
                    '<td class="py-2 pr-4 text-[0.78rem] text-slate-700">' + (user.employee_number ? escapeHtml(user.employee_number) : '<span class="text-slate-400">—</span>') + '</td>' +
                    '<td class="py-2 pr-4 text-[0.78rem] text-slate-500">' + ((user.role !== 'patient' && hireDate) ? escapeHtml(hireDate) : '<span class="text-slate-400">—</span>') + '</td>' +
                    '<td class="py-2 pr-4 text-[0.78rem] text-slate-700">' + (fullName ? escapeHtml(fullName) : '<span class="text-slate-400">—</span>') + '</td>' +
                    '<td class="py-2 pr-4 text-[0.78rem] text-slate-500">' + (contact ? escapeHtml(contact) : '<span class="text-slate-400">—</span>') + '</td>' +
                    '<td class="py-2 pr-4 text-[0.78rem] text-slate-700">' + escapeHtml(user.email || '') + '</td>' +
                    '<td class="py-2 pr-4 text-[0.78rem]"><span class="text-[0.78rem] text-slate-700">' + escapeHtml(user.role ? String(user.role).charAt(0).toUpperCase() + String(user.role).slice(1) : 'None') + '</span></td>' +
                    '<td class="py-2 pr-4 text-[0.78rem]"><span class="inline-flex items-center rounded-full px-2 py-0.5 text-[0.68rem] font-medium border ' + statusClass + '">' + escapeHtml(status.charAt(0).toUpperCase() + status.slice(1)) + '</span></td>' +
                    '<td class="py-2 pr-4 text-[0.78rem] text-slate-500">' + escapeHtml(created) + '</td>' +
                    '<td class="py-2 pr-4 text-[0.78rem]"><div class="flex items-center gap-2">' +
                        '<button type="button" class="px-2 py-1 rounded-md border border-green-200 bg-green-50 text-green-700 hover:bg-green-100 text-[0.72rem] font-semibold admin-user-edit" data-user-id="' + escapeHtml(user.user_id) + '">Edit</button>' +
                        '<button type="button" class="px-2 py-1 rounded-md border border-slate-200 bg-slate-50 text-slate-700 hover:bg-slate-100 text-[0.72rem] font-semibold admin-user-dependents" data-user-id="' + escapeHtml(user.user_id) + '">View dependents</button>' +
                        statusBtn +
                    '</div></td></tr>'
            })

            tableBody.innerHTML = html
            userTableState.tableHtml = tableBody.innerHTML
            bindUserRowActions()
        }

        function loadUsers(page) {
            if (!tableBody) return
            tableBody.innerHTML = '<tr><td colspan="10" class="py-4 text-center text-[0.78rem] text-slate-400">Loading users…</td></tr>'
            var nextPage = page || userTableState.currentPage || 1
            userTableState.currentPage = nextPage

            apiFetch("{{ url('/api/users') }}?" + buildUsersQuery(nextPage), { method: 'GET' })
                .then(function (response) {
                    return response.json().then(function (data) {
                        return { ok: response.ok, data: data }
                    }).catch(function () {
                        return { ok: response.ok, data: null }
                    })
                })
                .then(function (result) {
                    if (!result.ok || !result.data) {
                        users = []
                        userTableState.users = users
                        userTableState.loaded = false
                        tableBody.innerHTML = '<tr><td colspan="10" class="py-4 text-center text-[0.78rem] text-slate-400">Failed to load users.</td></tr>'
                        return
                    }
                    userTableState.payload = result.data
                    setUserPaginationMeta(result.data)
                    users = Array.isArray(result.data.data) ? result.data.data : (Array.isArray(result.data) ? result.data : [])
                    userTableState.users = users
                    userTableState.loaded = true
                    renderUsers()
                })
                .catch(function () {
                    users = []
                    userTableState.users = users
                    userTableState.loaded = false
                    tableBody.innerHTML = '<tr><td colspan="10" class="py-4 text-center text-[0.78rem] text-slate-400">Network error while loading users.</td></tr>'
                })
        }

        if (prevBtn) {
            prevBtn.addEventListener('click', function () {
                var current = userTableState.currentPage || 1
                if (current <= 1) return
                loadUsers(current - 1)
            })
        }
        if (nextBtn) {
            nextBtn.addEventListener('click', function () {
                var current = userTableState.currentPage || 1
                var last = userTableState.lastPage || 1
                if (current >= last) return
                loadUsers(current + 1)
            })
        }

        if (searchInput) {
            var userSearchTimer = null
            searchInput.addEventListener('input', function () {
                if (userSearchTimer) clearTimeout(userSearchTimer)
                userSearchTimer = setTimeout(function () {
                    userSearchTimer = null
                    loadUsers(1)
                }, 250)
            })
        }
        if (roleFilter) roleFilter.addEventListener('change', function () { loadUsers(1) })
        if (statusFilter) statusFilter.addEventListener('change', function () { loadUsers(1) })
        if (sortSelect) sortSelect.addEventListener('change', function () { loadUsers(1) })

        if (userTableState.loaded && userTableState.payload) {
            users = Array.isArray(userTableState.users) ? userTableState.users : []
            setUserPaginationMeta(userTableState.payload)
            renderUsers()
        } else {
            loadUsers(userTableState.currentPage || 1)
        }

        if (userEditForm) {
            userEditForm.addEventListener('submit', function (e) {
                e.preventDefault()
                if (!editingUserId) return
                if (userEditSave && userEditSave.disabled) return

                showInlineBox(userEditError, '')

                var f = userEditFirstname ? normalizePersonName(userEditFirstname.value) : ''
                var m = userEditMiddlename ? normalizePersonName(userEditMiddlename.value) : ''
                var l = userEditLastname ? normalizePersonName(userEditLastname.value) : ''
                var c = userEditContact ? String(userEditContact.value || '').trim() : ''
                var hireDate = userEditHireDate ? String(userEditHireDate.value || '').trim() : ''

                if (!isValidName(f) || !isValidName(m) || !isValidName(l)) {
                    showInlineBox(userEditError, 'Name fields must contain letters only (accents allowed), plus hyphens, apostrophes, periods, and middle dots.')
                    return
                }

                if (c && c !== '+63') {
                    if (!isValidPhilippinesNumber(c)) {
                        showInlineBox(userEditError, 'Contact number must be a valid PH number starting with +63 and 10 digits.')
                        return
                    }
                }

                if (userEditFirstname) userEditFirstname.value = f
                if (userEditMiddlename) userEditMiddlename.value = m
                if (userEditLastname) userEditLastname.value = l

                confirmAction('Are you sure you want to save these changes?')
                    .then(function (confirmed) {
                        if (!confirmed) return

                        setUserEditSubmitting(true)

                        var payload = {
                            firstname: f,
                            middlename: m,
                            lastname: l,
                            email: userEditEmail ? String(userEditEmail.value || '').trim() : '',
                            contact_number: c ? normalizePhilippinesNumber(c) : '',
                            hire_date: hireDate || null
                        }

                        if (payload.firstname === '') payload.firstname = null
                        if (payload.middlename === '') payload.middlename = null
                        if (payload.lastname === '') payload.lastname = null
                        if (payload.contact_number === '' || payload.contact_number === '+63') payload.contact_number = null

                        apiFetch("{{ url('/api/users') }}/" + editingUserId, {
                            method: 'PUT',
                            headers: { 'Content-Type': 'application/json' },
                            body: JSON.stringify(payload)
                        })
                            .then(function (response) {
                                return response.json().then(function (data) {
                                    return { ok: response.ok, status: response.status, data: data }
                                }).catch(function () {
                                    return { ok: response.ok, status: response.status, data: null }
                                })
                            })
                            .then(function (result) {
                                if (!result.ok) {
                                    if (result.status === 422 && result.data && result.data.errors) {
                                        var firstKey = Object.keys(result.data.errors)[0]
                                        var msg = firstKey && result.data.errors[firstKey] && result.data.errors[firstKey][0] ? result.data.errors[firstKey][0] : 'Validation error.'
                                        showInlineBox(userEditError, String(msg))
                                    } else {
                                        var msg2 = (result.data && result.data.message) ? result.data.message : 'Failed to update user.'
                                        showInlineBox(userEditError, String(msg2))
                                    }
                                    return
                                }

                                closeUserEditModal()
                                showUserSuccess('Changes saved.')
                                loadUsers(userTableState.currentPage || 1)
                            })
                            .catch(function () {
                                showInlineBox(userEditError, 'Network error while updating user.')
                            })
                            .finally(function () {
                                setUserEditSubmitting(false)
                            })
                    })
            })
        }

        if (userStatusForm) {
            userStatusForm.addEventListener('submit', function (e) {
                e.preventDefault()
                if (!statusUserId) return
                if (userStatusSave && userStatusSave.disabled) return

                showInlineBox(userStatusError, '')

                var nextStatus = userStatusSelect ? userStatusSelect.value : ''
                if (!nextStatus) {
                    showInlineBox(userStatusError, 'Please select a status.')
                    return
                }

                confirmAction('Are you sure you want to set this status for this account?')
                    .then(function (confirmed) {
                        if (!confirmed) return

                        setUserStatusSubmitting(true)

                        apiFetch("{{ url('/api/users') }}/" + statusUserId, {
                            method: 'PUT',
                            headers: { 'Content-Type': 'application/json' },
                            body: JSON.stringify({ status: nextStatus })
                        })
                            .then(function (response) {
                                return response.json().then(function (data) {
                                    return { ok: response.ok, status: response.status, data: data }
                                }).catch(function () {
                                    return { ok: response.ok, status: response.status, data: null }
                                })
                            })
                            .then(function (result) {
                                if (!result.ok) {
                                    var msg = (result.data && result.data.message) ? result.data.message : 'Failed to update user status.'
                                    showInlineBox(userStatusError, String(msg))
                                    return
                                }
                                closeUserStatusModal()
                                showUserSuccess('Status updated.')
                                loadUsers(userTableState.currentPage || 1)
                            })
                            .catch(function () {
                                showInlineBox(userStatusError, 'Network error while updating user status.')
                            })
                            .finally(function () {
                                setUserStatusSubmitting(false)
                            })
                    })
            })
        }

        function escapeHtml(value) {
            return String(value == null ? '' : value)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;')
        }

        function computeAge(birthdate) {
            if (!birthdate) return null
            var d = new Date(birthdate)
            if (isNaN(d.getTime())) return null
            var today = new Date()
            var age = today.getFullYear() - d.getFullYear()
            var m = today.getMonth() - d.getMonth()
            if (m < 0 || (m === 0 && today.getDate() < d.getDate())) {
                age--
            }
            return age
        }

        function formatLongDate(dateValue) {
            if (!dateValue) return ''
            var raw = String(dateValue)
            var normalized = raw.split('T')[0]
            var d = new Date(normalized)
            if (isNaN(d.getTime())) {
                d = new Date(raw)
            }
            if (isNaN(d.getTime())) return ''
            try {
                return new Intl.DateTimeFormat('en-US', { month: 'long', day: 'numeric', year: 'numeric' }).format(d)
            } catch (e) {
                var months = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December']
                return months[d.getMonth()] + ' ' + d.getDate() + ', ' + d.getFullYear()
            }
        }

        function openDependentsDrawer() {
            if (!dependentsOverlay || !dependentsDrawer) return
            dependentsOverlay.classList.remove('hidden')
            document.body.classList.add('overflow-hidden')
            requestAnimationFrame(function () {
                dependentsDrawer.classList.remove('translate-x-full')
            })
        }

        function closeDependentsDrawer() {
            if (!dependentsOverlay || !dependentsDrawer) return
            dependentsDrawer.classList.add('translate-x-full')
            document.body.classList.remove('overflow-hidden')
            setTimeout(function () {
                dependentsOverlay.classList.add('hidden')
            }, 210)
            dependentsParentUserId = null
            dependentsCache = []
            if (dependentsListView) dependentsListView.innerHTML = ''
            if (dependentsDetailView) {
                dependentsDetailView.innerHTML = ''
                dependentsDetailView.classList.add('hidden')
            }
        }

        function setDependentsSubtitle(text) {
            if (dependentsSubtitle) dependentsSubtitle.textContent = text || ''
        }

        function showDependentsListView() {
            if (dependentsDetailView) dependentsDetailView.classList.add('hidden')
            if (dependentsListView) dependentsListView.classList.remove('hidden')
        }

        function showDependentsDetailView() {
            if (dependentsListView) dependentsListView.classList.add('hidden')
            if (dependentsDetailView) dependentsDetailView.classList.remove('hidden')
        }

        function renderDependentsList(dependents) {
            if (!dependentsListView) return
            showDependentsListView()

            if (!Array.isArray(dependents) || dependents.length === 0) {
                dependentsListView.innerHTML =
                    '<div class="rounded-xl border border-slate-200 bg-slate-50 px-3 py-3 text-[0.78rem] text-slate-600">No dependents found for this user.</div>'
                return
            }

            var html = ''
            html += '<div class="flex items-center mb-3">' +
                '<div class="text-[0.78rem] font-semibold text-slate-900">Dependents</div>' +
                '</div>'

            html += '<div class="overflow-x-auto scrollbar-hidden">' +
                '<table class="min-w-full text-left text-[0.78rem] text-slate-600">' +
                '<thead>' +
                '<tr class="border-b border-slate-200 text-[0.68rem] uppercase tracking-widest text-slate-400">' +
                '<th class="py-2 pr-4 font-semibold">Name</th>' +
                '<th class="py-2 pr-4 font-semibold">Relationship</th>' +
                '<th class="py-2 pr-4 font-semibold">Age</th>' +
                '<th class="py-2 pr-4 font-semibold">Status</th>' +
                '<th class="py-2 pr-4 font-semibold">Actions</th>' +
                '</tr>' +
                '</thead>' +
                '<tbody>'

            dependents.forEach(function (d) {
                var name = ((d.firstname || '') + ' ' + (d.lastname || '')).trim()
                if (!name) {
                    name = d.email ? d.email : ('User #' + d.user_id)
                }
                var relationship = d && d.relationship ? String(d.relationship) : ''
                var age = computeAge(d.birthdate)
                var activated = !!d.account_activated
                var statusLabel = activated ? 'Activated' : 'Not activated'
                var statusClass = activated ? 'bg-emerald-50 text-emerald-700 border-emerald-100' : 'bg-amber-50 text-amber-700 border-amber-100'

                html += '<tr class="border-b border-slate-200/60 last:border-0">' +
                    '<td class="py-2 pr-4 text-slate-700">' + escapeHtml(name) + '</td>' +
                    '<td class="py-2 pr-4 text-slate-500">' + (relationship ? escapeHtml(relationship) : '—') + '</td>' +
                    '<td class="py-2 pr-4 text-slate-500">' + (age === null ? '—' : String(age)) + '</td>' +
                    '<td class="py-2 pr-4">' +
                        '<span class="inline-flex items-center rounded-full px-2 py-0.5 text-[0.68rem] font-medium border ' + statusClass + '">' + escapeHtml(statusLabel) + '</span>' +
                    '</td>' +
                    '<td class="py-2 pr-4">' +
                        '<div class="flex items-center gap-2 flex-wrap">' +
                            '<button type="button" class="text-[0.72rem] font-semibold text-slate-700 hover:text-slate-900 admin-dependent-details" data-dependent-id="' + escapeHtml(d.user_id) + '">View details</button>' +
                        '</div>' +
                    '</td>' +
                    '</tr>'
            })

            html += '</tbody></table></div>'
            dependentsListView.innerHTML = html

            var detailsButtons = dependentsListView.querySelectorAll('.admin-dependent-details')
            detailsButtons.forEach(function (button) {
                button.addEventListener('click', function () {
                    var dependentId = this.getAttribute('data-dependent-id')
                    if (!dependentId) return
                    showDependentDetails(dependentId)
                })
            })
        }

        function renderDependentDetails(user) {
            if (!dependentsDetailView) return

            var fullName = [user.firstname, user.middlename, user.lastname].filter(function (v) { return !!v }).join(' ')
            if (!fullName) fullName = user.email ? user.email : ('User #' + user.user_id)

            var rows = [
                ['User ID', user.user_id ? ('#' + user.user_id) : '—'],
                ['Name', fullName || '—'],
                ['Email', user.email || '—'],
                ['Contact', user.contact_number || '—'],
                ['Birthdate', formatLongDate(user.birthdate) || '—'],
                ['Sex', user.sex || '—'],
                ['Address', user.address || '—'],
                ['Relationship', user.relationship || '—'],
                ['Status', user.status ? String(user.status) : '—'],
                ['Activated', user.account_activated ? 'Yes' : 'No']
            ]

            var html = ''
            html += '<div class="flex items-center mb-3">' +
                '<button type="button" class="inline-flex items-center gap-1 text-[0.72rem] font-semibold text-slate-700 hover:text-slate-900 admin-dependent-back">' +
                iconArrowLeft +
                'Back</button>' +
                '</div>'

            html += '<div class="rounded-2xl border border-slate-200 bg-white overflow-hidden">' +
                '<div class="px-4 py-3 border-b border-slate-100">' +
                '<div class="text-[0.78rem] font-semibold text-slate-900">Dependent details</div>' +
                '<div class="text-[0.72rem] text-slate-500 mt-0.5 truncate">' + escapeHtml(fullName) + '</div>' +
                '</div>' +
                '<div class="px-4 py-3 space-y-2">'

            rows.forEach(function (pair) {
                html += '<div class="grid grid-cols-5 gap-3">' +
                    '<div class="col-span-2 text-[0.72rem] text-slate-500">' + escapeHtml(pair[0]) + '</div>' +
                    '<div class="col-span-3 text-[0.78rem] text-slate-800 break-words">' + escapeHtml(pair[1]) + '</div>' +
                    '</div>'
            })

            html += '</div></div>'

            dependentsDetailView.innerHTML = html
            showDependentsDetailView()

            var backBtn = dependentsDetailView.querySelector('.admin-dependent-back')
            if (backBtn) {
                backBtn.addEventListener('click', function () {
                    renderDependentsList(dependentsCache)
                })
            }
        }

        function showDependentDetails(dependentId) {
            if (!dependentId || !dependentsDetailView) return
            setDependentsSubtitle('Viewing dependent details')
            dependentsDetailView.innerHTML =
                '<div class="rounded-xl border border-slate-200 bg-slate-50 px-3 py-3 text-[0.78rem] text-slate-600">Loading details…</div>'
            showDependentsDetailView()

            apiFetch("{{ url('/api/users') }}/" + dependentId, { method: 'GET' })
                .then(function (response) {
                    return response.json().then(function (data) {
                        return { ok: response.ok, data: data }
                    }).catch(function () {
                        return { ok: response.ok, data: null }
                    })
                })
                .then(function (result) {
                    if (!result.ok || !result.data) {
                        dependentsDetailView.innerHTML =
                            '<div class="rounded-xl border border-red-200 bg-red-50 px-3 py-3 text-[0.78rem] text-red-700">Failed to load dependent details.</div>'
                        return
                    }
                    renderDependentDetails(result.data)
                })
                .catch(function () {
                    dependentsDetailView.innerHTML =
                        '<div class="rounded-xl border border-red-200 bg-red-50 px-3 py-3 text-[0.78rem] text-red-700">Network error while loading dependent details.</div>'
                })
        }

        function loadDependents(userId) {
            if (!userId) return
            dependentsParentUserId = userId
            if (dependentsTitle) dependentsTitle.textContent = 'Dependents'
            setDependentsSubtitle('Loading dependents…')
            if (dependentsListView) {
                dependentsListView.innerHTML =
                    '<div class="rounded-xl border border-slate-200 bg-slate-50 px-3 py-3 text-[0.78rem] text-slate-600">Loading…</div>'
            }
            showDependentsListView()

            apiFetch("{{ url('/api/users') }}/" + userId + "/dependents", { method: 'GET' })
                .then(function (response) {
                    return response.json().then(function (data) {
                        return { ok: response.ok, data: data }
                    }).catch(function () {
                        return { ok: response.ok, data: null }
                    })
                })
                .then(function (result) {
                    if (!result.ok) {
                        setDependentsSubtitle('Failed to load dependents')
                        if (dependentsListView) {
                            dependentsListView.innerHTML =
                                '<div class="rounded-xl border border-red-200 bg-red-50 px-3 py-3 text-[0.78rem] text-red-700">Failed to load dependents.</div>'
                        }
                        return
                    }
                    dependentsCache = Array.isArray(result.data) ? result.data : []
                    setDependentsSubtitle(dependentsCache.length ? (dependentsCache.length + ' dependent(s) found') : 'No dependents')
                    renderDependentsList(dependentsCache)
                })
                .catch(function () {
                    setDependentsSubtitle('Failed to load dependents')
                    if (dependentsListView) {
                        dependentsListView.innerHTML =
                            '<div class="rounded-xl border border-red-200 bg-red-50 px-3 py-3 text-[0.78rem] text-red-700">Network error while loading dependents.</div>'
                    }
                })
        }

        if (dependentsClose) {
            dependentsClose.addEventListener('click', function () {
                closeDependentsDrawer()
            })
        }

        if (dependentsOverlay) {
            dependentsOverlay.addEventListener('click', function (e) {
                if (e.target === dependentsOverlay) {
                    closeDependentsDrawer()
                }
            })
        }

    }
    window.__opoldocRegisterPageInit(window.__opoldoc_admin_manage_user_init, 'adminCreateUserForm')
</script>
