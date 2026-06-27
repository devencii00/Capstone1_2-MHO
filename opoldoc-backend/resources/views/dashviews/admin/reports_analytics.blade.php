<div class="bg-white border border-slate-200 rounded-[18px] p-5 shadow-[0_2px_10px_rgba(15,23,42,0.04)]">
    <div class="flex items-center justify-between mb-3">
        <h2 class="text-sm font-semibold text-slate-900">Reports & analytics</h2>
        <span class="text-[0.7rem] text-slate-400 uppercase tracking-widest">Summary</span>
    </div>
    <p class="text-xs text-slate-500 mb-3">
        Transactions, revenue, appointment analytics, and basic no-show tracking for the clinic.
    </p>

    @php
        $metrics = $adminMetrics ?? [];
        $reports = $adminReports ?? [];
        $recentTransactions = $adminRecentTransactions ?? collect();
    @endphp

    <div class="mb-4 flex flex-col gap-3 md:flex-row md:items-end md:justify-between">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-end">
          
            <button type="button" id="adminReportsGeneratePdfBtn" class="inline-flex items-center justify-center gap-2 px-4 py-2 rounded-xl bg-slate-900 text-white text-[0.78rem] font-semibold hover:bg-slate-800 transition-colors">
                <x-lucide-file-text class="w-4 h-4" />
                Generate report PDF
            </button>
        </div>
        <div class="text-[0.72rem] text-slate-500 md:text-right">
            Updated based on live system records.
        </div>
    </div>

    <div class="grid gap-3 grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 mb-6">
        <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-100 admin-analytics-card" data-group="patients">
            <div class="flex items-center justify-between mb-1">
                <span class="text-[0.78rem] text-slate-500">Total patients</span>
                <x-lucide-users class="w-[17px] h-[17px] text-green-600" />
            </div>
            <div class="font-serif font-bold text-xl text-slate-900">
                {{ number_format((int) ($metrics['patientCount'] ?? 0)) }}
            </div>
        </div>

        <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-100 admin-analytics-card" data-group="staff">
            <div class="flex items-center justify-between mb-1">
                <span class="text-[0.78rem] text-slate-500">Active doctors</span>
                <x-lucide-stethoscope class="w-[17px] h-[17px] text-green-600" />
            </div>
            <div class="font-serif font-bold text-xl text-slate-900">
                {{ number_format((int) ($metrics['doctorCount'] ?? 0)) }}
            </div>
        </div>

        <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-100 admin-analytics-card" data-group="compliance">
            <div class="flex items-center justify-between mb-1">
                <span class="text-[0.78rem] text-slate-500">Pending verifications</span>
                <x-lucide-badge-check class="w-[17px] h-[17px] text-amber-500" />
            </div>
            <div class="font-serif font-bold text-xl text-slate-900">
                {{ number_format((int) ($metrics['pendingVerificationsCount'] ?? 0)) }}
            </div>
        </div>

        <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-100 admin-analytics-card" data-group="compliance">
            <div class="flex items-center justify-between mb-1">
                <span class="text-[0.78rem] text-slate-500">Total audit entries</span>
                <x-lucide-folder class="w-[17px] h-[17px] text-slate-600" />
            </div>
            <div class="font-serif font-bold text-xl text-slate-900">
                {{ number_format((int) ($metrics['recentLogsCount'] ?? 0)) }}
            </div>
        </div>
    </div>

    <div class="w-full border border-slate-100 rounded-2xl overflow-hidden bg-white shadow-sm">
        <div class="flex w-full bg-white border-b border-slate-100">
            <button id="adminReportsTabTransactions" type="button" class="flex-1 px-4 py-3 text-xs font-semibold border-r border-slate-100 bg-green-600 text-white transition-colors">
                Transactions
            </button>
            <button id="adminReportsTabAppointments" type="button" class="flex-1 px-4 py-3 text-xs font-semibold border-r border-slate-100 bg-white text-slate-700 hover:bg-slate-50 transition-colors">
                Appointments
            </button>
            <button id="adminReportsTabRevenue" type="button" class="flex-1 px-4 py-3 text-xs font-semibold bg-white text-slate-700 hover:bg-slate-50 transition-colors">
                Revenue
            </button>
        </div>

        <div id="adminReportsPanelTransactions" class="p-4">
                <div class="flex flex-col gap-2 md:flex-row md:items-end md:justify-between mb-3">
                    <div class="flex flex-col gap-2 sm:flex-row sm:items-center flex-wrap">
                        <div>
                            <label for="admin_txn_search" class="block text-[0.7rem] text-slate-600 mb-1">Search</label>
                            <input id="admin_txn_search" type="text" class="w-full sm:w-40 rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs text-slate-800 focus:border-green-500 focus:ring-2 focus:ring-green-200 outline-none" placeholder="Date, mode, status…" />
                        </div>
                        <div>
                            <label for="admin_txn_date_from" class="block text-[0.7rem] text-slate-600 mb-1">From</label>
                            <input id="admin_txn_date_from" type="date" class="w-full sm:w-36 rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs text-slate-800 focus:border-green-500 focus:ring-2 focus:ring-green-200 outline-none" />
                        </div>
                        <div>
                            <label for="admin_txn_date_to" class="block text-[0.7rem] text-slate-600 mb-1">To</label>
                            <input id="admin_txn_date_to" type="date" class="w-full sm:w-36 rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs text-slate-800 focus:border-green-500 focus:ring-2 focus:ring-green-200 outline-none" />
                        </div>
                        <div>
                            <label for="admin_txn_mode" class="block text-[0.7rem] text-slate-600 mb-1">Mode</label>
                            <select id="admin_txn_mode" class="w-full sm:w-32 rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs text-slate-800 focus:border-green-500 focus:ring-2 focus:ring-green-200 outline-none">
                                <option value="all">All</option>
                                <option value="cash">Cash</option>
                                <option value="hmo">HMO</option>
                            </select>
                        </div>
                        <div>
                            <label for="admin_txn_status" class="block text-[0.7rem] text-slate-600 mb-1">Status</label>
                            <select id="admin_txn_status" class="w-full sm:w-32 rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs text-slate-800 focus:border-green-500 focus:ring-2 focus:ring-green-200 outline-none">
                                <option value="all">All</option>
                                <option value="paid">Paid</option>
                                <option value="pending">Pending</option>
                                <option value="failed">Failed</option>
                            </select>
                        </div>
                    </div>
                    <div class="md:text-right shrink-0">
                        <label for="admin_txn_sort" class="block text-[0.7rem] text-slate-600 mb-1">Sort</label>
                        <select id="admin_txn_sort" class="w-full md:w-48 rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs text-slate-800 focus:border-green-500 focus:ring-2 focus:ring-green-200 outline-none">
                            <option value="when_desc">Newest</option>
                            <option value="when_asc">Oldest</option>
                            <option value="amount_desc">Amount (high)</option>
                            <option value="amount_asc">Amount (low)</option>
                        </select>
                    </div>
                </div>

                <div class="overflow-x-auto overflow-y-auto scrollbar-hidden max-h-[520px]">
                    <table class="min-w-full text-left text-xs text-slate-600">
                        <thead>
                            <tr class="border-b border-slate-100 text-[0.68rem] uppercase tracking-widest text-slate-400">
                                <th class="py-2 pr-4 font-semibold">When</th>
                                <th class="py-2 pr-4 font-semibold">Amount</th>
                                <th class="py-2 pr-4 font-semibold">Mode</th>
                                <th class="py-2 pr-4 font-semibold">Status</th>
                            </tr>
                        </thead>
                        <tbody id="admin_txn_tbody">
                            @forelse ($recentTransactions as $txn)
                                @php
                                    $txnTimestamp = optional($txn->transaction_datetime)->getTimestamp() ?? 0;
                                    $txnStatusLower = strtolower($txn->payment_status ?? '');
                                @endphp
                                <tr class="border-b border-slate-50 last:border-0 admin-txn-row" data-when="{{ $txnTimestamp }}" data-amount="{{ (float) ($txn->amount ?? 0) }}" data-mode="{{ strtolower((string) ($txn->payment_mode ?? '')) }}" data-status="{{ $txnStatusLower }}">
                                    <td class="py-2 pr-4 text-[0.78rem] text-slate-500">
                                        {{ optional($txn->transaction_datetime)->format('Y-m-d H:i') ?? '—' }}
                                    </td>
                                    <td class="py-2 pr-4 text-[0.78rem] text-slate-700">
                                        ₱{{ number_format((float) ($txn->amount ?? 0), 2) }}
                                    </td>
                                    <td class="py-2 pr-4 text-[0.78rem] text-slate-500">
                                        {{ $txn->payment_mode ?? '—' }}
                                    </td>
                                    <td class="py-2 pr-4 text-[0.78rem]">
                                        @php
                                            $status = strtolower($txn->payment_status ?? '');
                                            $statusLabel = $txn->payment_status ?? '—';
                                            $statusClasses = 'inline-flex items-center rounded-full px-2.5 py-0.5 text-[0.68rem] font-semibold ';
                                            if ($status === 'paid') {
                                                $statusClasses .= 'bg-emerald-50 text-emerald-700 border border-emerald-100';
                                            } elseif ($status === 'pending') {
                                                $statusClasses .= 'bg-amber-50 text-amber-700 border border-amber-100';
                                            } elseif ($status === 'failed') {
                                                $statusClasses .= 'bg-rose-50 text-rose-700 border border-rose-100';
                                            } else {
                                                $statusClasses .= 'bg-slate-50 text-slate-600 border border-slate-100';
                                            }
                                        @endphp
                                        <span class="{{ $statusClasses }}">
                                            {{ $statusLabel }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr class="admin-txn-empty">
                                    <td colspan="4" class="py-4 text-center text-[0.78rem] text-slate-400">
                                        No transactions recorded yet.
                                    </td>
                                </tr>
                            @endforelse
                            <tr id="admin_txn_empty_filtered" class="hidden">
                                <td colspan="4" class="py-4 text-center text-[0.78rem] text-slate-400">
                                    No results.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="flex items-center justify-between gap-3 mt-3 text-[0.75rem] text-slate-500">
                    <div id="adminTxnPageMeta">Page 1 of 1</div>
                    <div class="flex items-center gap-2">
                        <button type="button" id="adminTxnPrev" class="px-3 py-1.5 rounded-lg border border-slate-200 bg-white font-semibold text-slate-700 hover:bg-slate-50 disabled:opacity-60 disabled:cursor-not-allowed">Prev</button>
                        <button type="button" id="adminTxnNext" class="px-3 py-1.5 rounded-lg border border-slate-200 bg-white font-semibold text-slate-700 hover:bg-slate-50 disabled:opacity-60 disabled:cursor-not-allowed">Next</button>
                    </div>
                </div>
            </div>

            <div id="adminReportsPanelAppointments" class="p-4 hidden">
                <div class="flex flex-col gap-2 md:flex-row md:items-end md:justify-between mb-3">
                    <div class="flex flex-col gap-2 sm:flex-row sm:items-center flex-wrap">
                        <div>
                            <label for="admin_appt_search" class="block text-[0.7rem] text-slate-600 mb-1">Search</label>
                            <input id="admin_appt_search" type="text" class="w-full sm:w-40 rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs text-slate-800 focus:border-green-500 focus:ring-2 focus:ring-green-200 outline-none" placeholder="Search…" />
                        </div>
                        <div>
                            <label for="admin_appt_type_filter" class="block text-[0.7rem] text-slate-600 mb-1">Type</label>
                            <select id="admin_appt_type_filter" class="w-full sm:w-32 rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs text-slate-800 focus:border-green-500 focus:ring-2 focus:ring-green-200 outline-none">
                                <option value="all">All</option>
                                <option value="scheduled">Scheduled</option>
                                <option value="walk-in">Walk-in</option>
                            </select>
                        </div>
                        <div>
                            <label for="admin_appt_status_filter" class="block text-[0.7rem] text-slate-600 mb-1">Status</label>
                            <select id="admin_appt_status_filter" class="w-full sm:w-32 rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs text-slate-800 focus:border-green-500 focus:ring-2 focus:ring-green-200 outline-none">
                                <option value="all">All</option>
                                <option value="pending">Pending</option>
                                <option value="confirmed">Confirmed</option>
                                <option value="completed">Completed</option>
                                <option value="cancelled">Cancelled</option>
                                <option value="no_show">No-show</option>
                            </select>
                        </div>
                        <div>
                            <label for="admin_appt_filter" class="block text-[0.7rem] text-slate-600 mb-1">Count Filter</label>
                            <select id="admin_appt_filter" class="w-full sm:w-32 rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs text-slate-800 focus:border-green-500 focus:ring-2 focus:ring-green-200 outline-none">
                                <option value="all">All</option>
                                <option value="nonzero">Non-zero only</option>
                            </select>
                        </div>
                    </div>
                    <div class="md:text-right shrink-0">
                        <label for="admin_appt_sort" class="block text-[0.7rem] text-slate-600 mb-1">Sort</label>
                        <select id="admin_appt_sort" class="w-full md:w-48 rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs text-slate-800 focus:border-green-500 focus:ring-2 focus:ring-green-200 outline-none">
                            <option value="count_desc">Count (high)</option>
                            <option value="count_asc">Count (low)</option>
                            <option value="type_asc">Type (A–Z)</option>
                            <option value="type_desc">Type (Z–A)</option>
                            <option value="status_asc">Status (A–Z)</option>
                            <option value="status_desc">Status (Z–A)</option>
                        </select>
                    </div>
                </div>

                <div class="overflow-x-auto overflow-y-auto scrollbar-hidden max-h-[520px]">
                    <table class="min-w-full text-left text-xs text-slate-600">
                        <thead>
                            <tr class="border-b border-slate-100 text-[0.68rem] uppercase tracking-widest text-slate-400">
                                <th class="py-2 pr-4 font-semibold">Type</th>
                                <th class="py-2 pr-4 font-semibold">Status</th>
                                <th class="py-2 pr-4 font-semibold">Count</th>
                            </tr>
                        </thead>
                        <tbody id="admin_appt_tbody">
                            @php
                                $statusRows = $reports['appointmentsByStatusToday'] ?? collect();
                            @endphp
                            @forelse ($statusRows as $row)
                                @php
                                    $status = $row->status ?? 'unknown';
                                    $statusLabel = ucfirst(str_replace('_', ' ', $status));
                                    $type = $row->appointment_type ?? 'unknown';
                                    $typeLabel = ucfirst(str_replace('_', '-', $type));
                                    $countValue = (int) ($row->total_count ?? 0);
                                @endphp
                                <tr class="border-b border-slate-50 last:border-0 admin-appt-row" data-status="{{ strtolower((string) $statusLabel) }}" data-type="{{ strtolower((string) $typeLabel) }}" data-count="{{ $countValue }}">
                                    <td class="py-2 pr-4 text-[0.78rem] text-slate-700">
                                        {{ $typeLabel }}
                                    </td>
                                    <td class="py-2 pr-4 text-[0.78rem] text-slate-700">
                                        {{ $statusLabel }}
                                    </td>
                                    <td class="py-2 pr-4 text-[0.78rem] text-slate-900">
                                        {{ $countValue }}
                                    </td>
                                </tr>
                            @empty
                                <tr class="admin-appt-empty">
                                    <td colspan="3" class="py-4 text-center text-[0.78rem] text-slate-400">
                                        No appointments recorded for today.
                                    </td>
                                </tr>
                            @endforelse
                            <tr id="admin_appt_empty_filtered" class="hidden">
                                <td colspan="3" class="py-4 text-center text-[0.78rem] text-slate-400">
                                    No results.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="flex items-center justify-between gap-3 mt-3 text-[0.75rem] text-slate-500">
                    <div id="adminApptPageMeta">Page 1 of 1</div>
                    <div class="flex items-center gap-2">
                        <button type="button" id="adminApptPrev" class="px-3 py-1.5 rounded-lg border border-slate-200 bg-white font-semibold text-slate-700 hover:bg-slate-50 disabled:opacity-60 disabled:cursor-not-allowed">Prev</button>
                        <button type="button" id="adminApptNext" class="px-3 py-1.5 rounded-lg border border-slate-200 bg-white font-semibold text-slate-700 hover:bg-slate-50 disabled:opacity-60 disabled:cursor-not-allowed">Next</button>
                    </div>
                </div>

                @php
                    $noShowToday = (int) ($reports['noShowToday'] ?? 0);
                @endphp
                <div class="mt-4 pt-4 border-t border-slate-100">
                    <div class="flex items-center justify-between mb-2">
                        <h3 class="text-xs font-semibold text-slate-900">No-show tracking</h3>
                        <span class="text-[0.68rem] text-slate-400 uppercase tracking-widest">Today</span>
                    </div>
                    <div class="flex items-center justify-between rounded-2xl bg-slate-50 border border-slate-100 px-4 py-3">
                        <div>
                            <p class="text-[0.7rem] text-slate-500 mb-0.5">No-shows today</p>
                            <p class="font-serif font-bold text-2xl text-slate-900">{{ $noShowToday }}</p>
                        </div>
                        <x-lucide-calendar-x class="w-[28px] h-[28px] text-amber-500" />
                    </div>
                </div>
            </div>

            <div id="adminReportsPanelRevenue" class="p-4 hidden">
                <div class="grid gap-4 grid-cols-1 sm:grid-cols-2 lg:grid-cols-4">
                    <div class="flex items-center justify-between rounded-2xl bg-slate-50 border border-slate-100 px-4 py-4">
                        <div>
                            <p class="text-[0.7rem] text-slate-500 mb-0.5">Today</p>
                            <p class="font-serif font-bold text-xl text-slate-900">
                                ₱{{ number_format((float) ($metrics['revenueToday'] ?? 0), 2) }}
                            </p>
                        </div>
                        <x-lucide-calendar class="w-[22px] h-[22px] text-green-600" />
                    </div>
                    <div class="flex items-center justify-between rounded-2xl bg-slate-50 border border-slate-100 px-4 py-4">
                        <div>
                            <p class="text-[0.7rem] text-slate-500 mb-0.5">This month</p>
                            <p class="font-serif font-bold text-xl text-slate-900">
                                ₱{{ number_format((float) ($metrics['revenueThisMonth'] ?? 0), 2) }}
                            </p>
                        </div>
                        <x-lucide-chart-column class="w-[22px] h-[22px] text-emerald-600" />
                    </div>
                    <div class="rounded-2xl bg-slate-50 border border-slate-100 px-4 py-4">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-[0.7rem] text-slate-500 mb-0.5">Monthly billing records</p>
                                <p class="font-serif font-bold text-xl text-slate-900">
                                    {{ number_format((int) ($reports['monthlyBillingRecords'] ?? 0)) }}
                                </p>
                            </div>
                            <x-lucide-receipt class="w-[22px] h-[22px] text-green-600" />
                        </div>
                        <p class="mt-1.5 text-[0.72rem] text-slate-500">
                            Amount: ₱{{ number_format((float) ($reports['monthlyBillingAmount'] ?? 0), 2) }}
                        </p>
                    </div>
                    <div class="rounded-2xl bg-slate-50 border border-slate-100 px-4 py-4">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-[0.7rem] text-slate-500 mb-0.5">Yearly billing records</p>
                                <p class="font-serif font-bold text-xl text-slate-900">
                                    {{ number_format((int) ($reports['yearlyBillingRecords'] ?? 0)) }}
                                </p>
                            </div>
                            <x-lucide-calendar-range class="w-[22px] h-[22px] text-violet-600" />
                        </div>
                        <p class="mt-1.5 text-[0.72rem] text-slate-500">
                            Amount: ₱{{ number_format((float) ($reports['yearlyBillingAmount'] ?? 0), 2) }}
                        </p>
                    </div>
                </div>
            </div>
    </div>
</div>

<div id="adminReportsPdfOverlay" class="hidden fixed inset-0 z-[80] bg-slate-900/50 items-center justify-center p-4">
    <div class="w-full max-w-4xl max-h-[92vh] flex flex-col rounded-2xl bg-white border border-slate-200 shadow-xl overflow-hidden">
        <div class="flex items-center justify-between px-5 py-4 border-b border-slate-100 shrink-0">
            <div>
                <h3 class="text-sm font-semibold text-slate-900">Generate report PDF</h3>
                <p class="text-[0.72rem] text-slate-500 mt-0.5">Choose a report type, preview, then download.</p>
            </div>
            <button type="button" id="adminReportsPdfClose" class="p-2 rounded-lg text-slate-500 hover:bg-slate-100 hover:text-slate-800" aria-label="Close">
                <x-lucide-x class="w-4 h-4" />
            </button>
        </div>

        <div class="px-5 py-4 border-b border-slate-100 shrink-0 space-y-4">
            <div class="flex flex-wrap gap-2">
                <button type="button" id="adminReportsPdfTypeRange" class="px-3 py-1.5 rounded-lg text-[0.75rem] font-semibold border border-green-200 bg-green-50 text-green-700">Date range (max 30 days)</button>
                <button type="button" id="adminReportsPdfTypeYearly" class="px-3 py-1.5 rounded-lg text-[0.75rem] font-semibold border border-slate-200 bg-white text-slate-700 hover:bg-slate-50">Yearly summary</button>
            </div>

            <div id="adminReportsPdfRangeFields" class="grid gap-3 grid-cols-1 sm:grid-cols-2">
                <div>
                    <label for="adminReportsPdfDateFrom" class="block text-[0.7rem] text-slate-600 mb-1">From date</label>
                    <input id="adminReportsPdfDateFrom" type="date" class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs text-slate-800 focus:border-green-500 focus:ring-2 focus:ring-green-200 outline-none" />
                </div>
                <div>
                    <label for="adminReportsPdfDateTo" class="block text-[0.7rem] text-slate-600 mb-1">To date <span class="text-slate-400">(optional — single day if empty)</span></label>
                    <input id="adminReportsPdfDateTo" type="date" class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs text-slate-800 focus:border-green-500 focus:ring-2 focus:ring-green-200 outline-none" />
                </div>
            </div>

            <div id="adminReportsPdfYearlyFields" class="hidden">
                <label for="adminReportsPdfYear" class="block text-[0.7rem] text-slate-600 mb-1">Year</label>
                <select id="adminReportsPdfYear" class="w-full sm:w-48 rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs text-slate-800 focus:border-green-500 focus:ring-2 focus:ring-green-200 outline-none">
                    @for ($y = now()->year; $y >= now()->year - 5; $y--)
                        <option value="{{ $y }}" @selected($y === now()->year)>{{ $y }}</option>
                    @endfor
                </select>
            </div>

            <div id="adminReportsPdfError" class="hidden rounded-lg border border-red-200 bg-red-50 px-3 py-2 text-[0.75rem] text-red-700"></div>

            <button type="button" id="adminReportsPdfPreviewBtn" class="inline-flex items-center justify-center gap-2 px-4 py-2 rounded-xl bg-green-600 text-white text-[0.78rem] font-semibold hover:bg-green-700 transition-colors disabled:opacity-60">
                <span id="adminReportsPdfPreviewSpinner" class="hidden w-3.5 h-3.5 border-2 border-white/40 border-t-white rounded-full animate-spin"></span>
                <span>Generate preview</span>
            </button>
        </div>

        <div class="flex-1 overflow-y-auto px-5 py-4 bg-slate-50 min-h-0">
            <div id="adminReportsPdfPreviewEmpty" class="py-10 text-center text-[0.78rem] text-slate-400">
                Report preview will appear here after you generate it.
            </div>
            <div id="adminReportsPdfPreviewContent" class="hidden bg-white border border-slate-200 rounded-xl p-5 text-xs text-slate-700"></div>
        </div>

        <div class="px-5 py-4 border-t border-slate-100 shrink-0 flex items-center justify-end gap-2">
            <button type="button" id="adminReportsPdfDownloadBtn" class="hidden inline-flex items-center justify-center gap-2 px-4 py-2 rounded-xl bg-slate-900 text-white text-[0.78rem] font-semibold hover:bg-slate-800 transition-colors">
                <x-lucide-download class="w-4 h-4" />
                Download PDF
            </button>
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script>
    window.__opoldoc_admin_reports_analytics_init = window.__opoldoc_admin_reports_analytics_init || function () {
        if (!document.getElementById('adminReportsTabTransactions')) return
        var focusSelect = document.getElementById('admin_analytics_focus')
        var cards = Array.prototype.slice.call(document.querySelectorAll('.admin-analytics-card'))

        var tabTransactions = document.getElementById('adminReportsTabTransactions')
        var tabAppointments = document.getElementById('adminReportsTabAppointments')
        var tabRevenue = document.getElementById('adminReportsTabRevenue')
        var panelTransactions = document.getElementById('adminReportsPanelTransactions')
        var panelAppointments = document.getElementById('adminReportsPanelAppointments')
        var panelRevenue = document.getElementById('adminReportsPanelRevenue')

        var txnSearch = document.getElementById('admin_txn_search')
        var txnDateFrom = document.getElementById('admin_txn_date_from')
        var txnDateTo = document.getElementById('admin_txn_date_to')
        var txnMode = document.getElementById('admin_txn_mode')
        var txnStatus = document.getElementById('admin_txn_status')
        var txnSort = document.getElementById('admin_txn_sort')
        var txnBody = document.getElementById('admin_txn_tbody')
        var txnEmptyFiltered = document.getElementById('admin_txn_empty_filtered')

        var apptSearch = document.getElementById('admin_appt_search')
        var apptTypeFilter = document.getElementById('admin_appt_type_filter')
        var apptStatusFilter = document.getElementById('admin_appt_status_filter')
        var apptFilter = document.getElementById('admin_appt_filter')
        var apptSort = document.getElementById('admin_appt_sort')
        var apptBody = document.getElementById('admin_appt_tbody')
        var apptEmptyFiltered = document.getElementById('admin_appt_empty_filtered')

        var txnPageMeta = document.getElementById('adminTxnPageMeta')
        var txnPrev = document.getElementById('adminTxnPrev')
        var txnNext = document.getElementById('adminTxnNext')
        var apptPageMeta = document.getElementById('adminApptPageMeta')
        var apptPrev = document.getElementById('adminApptPrev')
        var apptNext = document.getElementById('adminApptNext')

        var txnPagState = { currentPage: 1, lastPage: 1 }
        var apptPagState = { currentPage: 1, lastPage: 1 }
        var txnPaginator = null
        var apptPaginator = null

        function getVisibleTxnRows() {
            if (!txnBody) return []
            return Array.prototype.slice.call(txnBody.querySelectorAll('tr.admin-txn-row')).filter(function (row) {
                return !row.classList.contains('hidden')
            })
        }

        function getVisibleApptRows() {
            if (!apptBody) return []
            return Array.prototype.slice.call(apptBody.querySelectorAll('tr.admin-appt-row')).filter(function (row) {
                return !row.classList.contains('hidden')
            })
        }

        function initReportPaginators() {
            if (typeof window.__opoldocPaginateDomRows !== 'function') return

            txnPaginator = null
            apptPaginator = null

            if (txnPrev && txnPrev.dataset) delete txnPrev.dataset.opoldocDomPagPrev
            if (txnNext && txnNext.dataset) delete txnNext.dataset.opoldocDomPagNext
            if (apptPrev && apptPrev.dataset) delete apptPrev.dataset.opoldocDomPagPrev
            if (apptNext && apptNext.dataset) delete apptNext.dataset.opoldocDomPagNext

            var txnRows = txnBody ? Array.prototype.slice.call(txnBody.querySelectorAll('tr.admin-txn-row')) : []
            if (txnRows.length) {
                txnPaginator = window.__opoldocPaginateDomRows({
                    allRows: txnRows,
                    state: txnPagState,
                    metaEl: txnPageMeta,
                    prevBtn: txnPrev,
                    nextBtn: txnNext,
                    pageSize: 10,
                    usePageHiddenClass: true,
                    getMatchedRows: getVisibleTxnRows
                })
            }

            var apptRows = apptBody ? Array.prototype.slice.call(apptBody.querySelectorAll('tr.admin-appt-row')) : []
            if (apptRows.length) {
                apptPaginator = window.__opoldocPaginateDomRows({
                    allRows: apptRows,
                    state: apptPagState,
                    metaEl: apptPageMeta,
                    prevBtn: apptPrev,
                    nextBtn: apptNext,
                    pageSize: 10,
                    usePageHiddenClass: true,
                    getMatchedRows: getVisibleApptRows
                })
            }
        }

        function refreshTxnPagination(resetPage) {
            if (resetPage && txnPaginator) txnPaginator.resetPage()
            else if (txnPaginator) txnPaginator.update()
        }

        function refreshApptPagination(resetPage) {
            if (resetPage && apptPaginator) apptPaginator.resetPage()
            else if (apptPaginator) apptPaginator.update()
        }

        function setTabButtonActive(btn, isActive) {
            if (!btn) return
            btn.classList.remove('bg-green-600', 'text-white', 'bg-white', 'text-slate-700', 'hover:bg-slate-50')
            if (isActive) {
                btn.classList.add('bg-green-600', 'text-white')
            } else {
                btn.classList.add('bg-white', 'text-slate-700', 'hover:bg-slate-50')
            }
        }

        function setActiveReportTab(key) {
            var tab = key || 'transactions'
            if (panelTransactions) panelTransactions.classList.toggle('hidden', tab !== 'transactions')
            if (panelAppointments) panelAppointments.classList.toggle('hidden', tab !== 'appointments')
            if (panelRevenue) panelRevenue.classList.toggle('hidden', tab !== 'revenue')
            setTabButtonActive(tabTransactions, tab === 'transactions')
            setTabButtonActive(tabAppointments, tab === 'appointments')
            setTabButtonActive(tabRevenue, tab === 'revenue')
            try {
                localStorage.setItem('admin_reports_tab', tab)
            } catch (e) {}
        }

        function normalizeText(value) {
            return (value || '').toString().toLowerCase().trim()
        }

        function applyTransactionFilters() {
            if (!txnBody) return
            var q = normalizeText(txnSearch ? txnSearch.value : '')
            var dateFrom = txnDateFrom && txnDateFrom.value ? new Date(txnDateFrom.value).getTime() / 1000 : null
            var dateTo = txnDateTo && txnDateTo.value ? new Date(txnDateTo.value).getTime() / 1000 : null
            var mode = normalizeText(txnMode ? txnMode.value : 'all')
            var status = normalizeText(txnStatus ? txnStatus.value : 'all')
            var rows = Array.prototype.slice.call(txnBody.querySelectorAll('tr.admin-txn-row'))
            var visibleCount = 0

            rows.forEach(function (row) {
                var rowTimestamp = parseInt(row.getAttribute('data-when') || '0', 10)
                var rowMode = normalizeText(row.getAttribute('data-mode'))
                var rowStatus = normalizeText(row.getAttribute('data-status'))
                var rowText = normalizeText(row.textContent)

                var matchesQuery = !q || rowText.indexOf(q) !== -1
                var matchesMode = mode === 'all' || rowMode === mode
                var matchesStatus = status === 'all' || rowStatus === status

                var matchesDate = true
                if (dateFrom && rowTimestamp < dateFrom) matchesDate = false
                if (dateTo && rowTimestamp > dateTo + 86400) matchesDate = false

                var show = matchesQuery && matchesMode && matchesStatus && matchesDate
                row.classList.toggle('hidden', !show)
                if (show) visibleCount++
            })

            if (txnEmptyFiltered) {
                var hasRows = rows.length > 0
                txnEmptyFiltered.classList.toggle('hidden', !hasRows || visibleCount > 0)
            }

            refreshTxnPagination(true)
        }

        function sortTransactionRows() {
            if (!txnBody) return
            var rows = Array.prototype.slice.call(txnBody.querySelectorAll('tr.admin-txn-row'))
            if (!rows.length) return

            var sortKey = (txnSort ? txnSort.value : 'when_desc') || 'when_desc'
            var factor = sortKey.endsWith('_asc') ? 1 : -1
            var type = sortKey.replace(/_(asc|desc)$/, '')

            rows.sort(function (a, b) {
                var av = 0
                var bv = 0
                if (type === 'amount') {
                    av = parseFloat(a.getAttribute('data-amount') || '0') || 0
                    bv = parseFloat(b.getAttribute('data-amount') || '0') || 0
                } else {
                    av = parseInt(a.getAttribute('data-when') || '0', 10) || 0
                    bv = parseInt(b.getAttribute('data-when') || '0', 10) || 0
                }
                if (av === bv) return 0
                return av > bv ? factor : -factor
            })

            rows.forEach(function (row) {
                txnBody.appendChild(row)
            })
        }

        function applyAppointmentFilters() {
            if (!apptBody) return
            var q = normalizeText(apptSearch ? apptSearch.value : '')
            var typeFilter = normalizeText(apptTypeFilter ? apptTypeFilter.value : 'all')
            var statusFilter = normalizeText(apptStatusFilter ? apptStatusFilter.value : 'all')
            var filter = normalizeText(apptFilter ? apptFilter.value : 'all')
            var rows = Array.prototype.slice.call(apptBody.querySelectorAll('tr.admin-appt-row'))
            var visibleCount = 0

            rows.forEach(function (row) {
                var statusText = normalizeText(row.getAttribute('data-status'))
                var typeText = normalizeText(row.getAttribute('data-type'))
                var countVal = parseInt(row.getAttribute('data-count') || '0', 10) || 0

                var matchesQuery = !q || statusText.indexOf(q) !== -1 || typeText.indexOf(q) !== -1
                var matchesType = typeFilter === 'all' || typeText === typeFilter
                var matchesStatus = statusFilter === 'all' || statusText === statusFilter
                var matchesFilter = filter === 'all' || countVal > 0

                var show = matchesQuery && matchesType && matchesStatus && matchesFilter
                row.classList.toggle('hidden', !show)
                if (show) visibleCount++
            })

            if (apptEmptyFiltered) {
                var hasRows = rows.length > 0
                apptEmptyFiltered.classList.toggle('hidden', !hasRows || visibleCount > 0)
            }

            refreshApptPagination(true)
        }

        function sortAppointmentRows() {
            if (!apptBody) return
            var rows = Array.prototype.slice.call(apptBody.querySelectorAll('tr.admin-appt-row'))
            if (!rows.length) return
            var sortKey = (apptSort ? apptSort.value : 'count_desc') || 'count_desc'
            var factor = sortKey.endsWith('_asc') ? 1 : -1
            var type = sortKey.replace(/_(asc|desc)$/, '')

            rows.sort(function (a, b) {
                if (type === 'status') {
                    var as = normalizeText(a.getAttribute('data-status'))
                    var bs = normalizeText(b.getAttribute('data-status'))
                    if (as === bs) return 0
                    return as > bs ? factor : -factor
                }
                if (type === 'type') {
                    var at = normalizeText(a.getAttribute('data-type'))
                    var bt = normalizeText(b.getAttribute('data-type'))
                    if (at === bt) return 0
                    return at > bt ? factor : -factor
                }
                var av = parseInt(a.getAttribute('data-count') || '0', 10) || 0
                var bv = parseInt(b.getAttribute('data-count') || '0', 10) || 0
                if (av === bv) return 0
                return av > bv ? factor : -factor
            })

            rows.forEach(function (row) {
                apptBody.appendChild(row)
            })
        }

        function applyAnalyticsFilter() {
            var value = focusSelect ? focusSelect.value : 'all'
            cards.forEach(function (card) {
                var group = card.getAttribute('data-group') || ''
                if (value === 'all') {
                    card.style.display = ''
                } else {
                    card.style.display = group === value ? '' : 'none'
                }
            })
        }

        if (focusSelect) {
            focusSelect.addEventListener('change', applyAnalyticsFilter)
        }

        if (tabTransactions) {
            tabTransactions.addEventListener('click', function () { setActiveReportTab('transactions') })
        }
        if (tabAppointments) {
            tabAppointments.addEventListener('click', function () { setActiveReportTab('appointments') })
        }
        if (tabRevenue) {
            tabRevenue.addEventListener('click', function () { setActiveReportTab('revenue') })
        }

        var pdfOverlay = document.getElementById('adminReportsPdfOverlay')
        var pdfOpenBtn = document.getElementById('adminReportsGeneratePdfBtn')
        var pdfCloseBtn = document.getElementById('adminReportsPdfClose')
        var pdfTypeRangeBtn = document.getElementById('adminReportsPdfTypeRange')
        var pdfTypeYearlyBtn = document.getElementById('adminReportsPdfTypeYearly')
        var pdfRangeFields = document.getElementById('adminReportsPdfRangeFields')
        var pdfYearlyFields = document.getElementById('adminReportsPdfYearlyFields')
        var pdfDateFrom = document.getElementById('adminReportsPdfDateFrom')
        var pdfDateTo = document.getElementById('adminReportsPdfDateTo')
        var pdfYear = document.getElementById('adminReportsPdfYear')
        var pdfError = document.getElementById('adminReportsPdfError')
        var pdfPreviewBtn = document.getElementById('adminReportsPdfPreviewBtn')
        var pdfPreviewSpinner = document.getElementById('adminReportsPdfPreviewSpinner')
        var pdfPreviewEmpty = document.getElementById('adminReportsPdfPreviewEmpty')
        var pdfPreviewContent = document.getElementById('adminReportsPdfPreviewContent')
        var pdfDownloadBtn = document.getElementById('adminReportsPdfDownloadBtn')
        var pdfReportType = 'range'
        var pdfReportData = null

        function showPdfError(message) {
            if (!pdfError) return
            if (!message) {
                pdfError.textContent = ''
                pdfError.classList.add('hidden')
                return
            }
            pdfError.textContent = message
            pdfError.classList.remove('hidden')
        }

        function setPdfReportType(type) {
            pdfReportType = type === 'yearly' ? 'yearly' : 'range'
            if (pdfRangeFields) pdfRangeFields.classList.toggle('hidden', pdfReportType !== 'range')
            if (pdfYearlyFields) pdfYearlyFields.classList.toggle('hidden', pdfReportType !== 'yearly')
            if (pdfTypeRangeBtn) {
                pdfTypeRangeBtn.classList.toggle('border-green-200', pdfReportType === 'range')
                pdfTypeRangeBtn.classList.toggle('bg-green-50', pdfReportType === 'range')
                pdfTypeRangeBtn.classList.toggle('text-green-700', pdfReportType === 'range')
                pdfTypeRangeBtn.classList.toggle('border-slate-200', pdfReportType !== 'range')
                pdfTypeRangeBtn.classList.toggle('bg-white', pdfReportType !== 'range')
                pdfTypeRangeBtn.classList.toggle('text-slate-700', pdfReportType !== 'range')
            }
            if (pdfTypeYearlyBtn) {
                pdfTypeYearlyBtn.classList.toggle('border-green-200', pdfReportType === 'yearly')
                pdfTypeYearlyBtn.classList.toggle('bg-green-50', pdfReportType === 'yearly')
                pdfTypeYearlyBtn.classList.toggle('text-green-700', pdfReportType === 'yearly')
                pdfTypeYearlyBtn.classList.toggle('border-slate-200', pdfReportType !== 'yearly')
                pdfTypeYearlyBtn.classList.toggle('bg-white', pdfReportType !== 'yearly')
                pdfTypeYearlyBtn.classList.toggle('text-slate-700', pdfReportType !== 'yearly')
            }
            showPdfError('')
        }

        function resetPdfPreview() {
            pdfReportData = null
            if (pdfPreviewEmpty) pdfPreviewEmpty.classList.remove('hidden')
            if (pdfPreviewContent) {
                pdfPreviewContent.innerHTML = ''
                pdfPreviewContent.classList.add('hidden')
            }
            if (pdfDownloadBtn) pdfDownloadBtn.classList.add('hidden')
        }

        function openPdfModal() {
            if (!pdfOverlay) return
            resetPdfPreview()
            showPdfError('')
            setPdfReportType('range')
            if (pdfDateFrom && !pdfDateFrom.value) {
                pdfDateFrom.value = new Date().toISOString().slice(0, 10)
            }
            pdfOverlay.classList.remove('hidden')
            pdfOverlay.classList.add('flex')
        }

        function closePdfModal() {
            if (!pdfOverlay) return
            pdfOverlay.classList.add('hidden')
            pdfOverlay.classList.remove('flex')
        }

        function escapeHtml(value) {
            return String(value == null ? '' : value)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
        }

        function formatMoney(amount) {
            var n = parseFloat(amount || 0)
            if (isNaN(n)) n = 0
            return '₱' + n.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ',')
        }

        function renderPdfPreview(data) {
            if (!pdfPreviewContent || !data) return
            var html = ''
            html += '<div id="adminReportsPdfPrintRoot">'
            html += '<div class="mb-4 pb-3 border-b border-slate-200">'
            html += '<div class="text-[0.65rem] uppercase tracking-widest text-slate-400">Opol Doctors Clinic</div>'
            html += '<div class="text-base font-semibold text-slate-900 mt-1">' + escapeHtml(data.title || 'Report') + '</div>'
            html += '<div class="text-[0.75rem] text-slate-500 mt-1">' + escapeHtml(data.period_label || '') + '</div>'
            html += '<div class="text-[0.7rem] text-slate-400 mt-1">Generated: ' + escapeHtml(data.generated_at || '') + '</div>'
            html += '</div>'

            if (data.summary) {
                html += '<div class="grid grid-cols-2 gap-3 mb-4">'
                if (data.summary.total_revenue != null) {
                    html += '<div class="rounded-lg border border-slate-100 p-3"><div class="text-[0.65rem] text-slate-500">Total revenue</div><div class="text-sm font-semibold">' + formatMoney(data.summary.total_revenue) + '</div></div>'
                }
                if (data.summary.paid_transactions != null) {
                    html += '<div class="rounded-lg border border-slate-100 p-3"><div class="text-[0.65rem] text-slate-500">Paid transactions</div><div class="text-sm font-semibold">' + escapeHtml(data.summary.paid_transactions) + '</div></div>'
                }
                if (data.summary.total_transactions != null) {
                    html += '<div class="rounded-lg border border-slate-100 p-3"><div class="text-[0.65rem] text-slate-500">All transactions</div><div class="text-sm font-semibold">' + escapeHtml(data.summary.total_transactions) + '</div></div>'
                }
                if (data.summary.total_appointments != null) {
                    html += '<div class="rounded-lg border border-slate-100 p-3"><div class="text-[0.65rem] text-slate-500">Appointments</div><div class="text-sm font-semibold">' + escapeHtml(data.summary.total_appointments) + '</div></div>'
                }
                html += '</div>'
            }

            if (data.type === 'yearly' && Array.isArray(data.monthly) && data.monthly.length) {
                html += '<div class="mb-2 text-[0.7rem] font-semibold uppercase tracking-widest text-slate-500">Monthly breakdown</div>'
                html += '<table class="min-w-full mb-4 text-left"><thead><tr class="border-b border-slate-200 text-[0.65rem] uppercase text-slate-400"><th class="py-1 pr-3">Month</th><th class="py-1 pr-3">Revenue</th><th class="py-1 pr-3">Transactions</th><th class="py-1 pr-3">Appointments</th></tr></thead><tbody>'
                data.monthly.forEach(function (row) {
                    html += '<tr class="border-b border-slate-50"><td class="py-1.5 pr-3">' + escapeHtml(row.month_label) + '</td><td class="py-1.5 pr-3">' + formatMoney(row.revenue) + '</td><td class="py-1.5 pr-3">' + escapeHtml(row.transaction_count) + '</td><td class="py-1.5 pr-3">' + escapeHtml(row.appointment_count) + '</td></tr>'
                })
                html += '</tbody></table>'
            }

            if (data.type === 'range') {
                if (Array.isArray(data.daily_revenue) && data.daily_revenue.length) {
                    html += '<div class="mb-2 text-[0.7rem] font-semibold uppercase tracking-widest text-slate-500">Daily revenue</div>'
                    html += '<table class="min-w-full mb-4 text-left"><thead><tr class="border-b border-slate-200 text-[0.65rem] uppercase text-slate-400"><th class="py-1 pr-3">Date</th><th class="py-1 pr-3">Transactions</th><th class="py-1 pr-3">Amount</th></tr></thead><tbody>'
                    data.daily_revenue.forEach(function (row) {
                        html += '<tr class="border-b border-slate-50"><td class="py-1.5 pr-3">' + escapeHtml(row.date) + '</td><td class="py-1.5 pr-3">' + escapeHtml(row.count) + '</td><td class="py-1.5 pr-3">' + formatMoney(row.amount) + '</td></tr>'
                    })
                    html += '</tbody></table>'
                }

                if (Array.isArray(data.transactions) && data.transactions.length) {
                    html += '<div class="mb-2 text-[0.7rem] font-semibold uppercase tracking-widest text-slate-500">Transactions</div>'
                    html += '<table class="min-w-full mb-4 text-left"><thead><tr class="border-b border-slate-200 text-[0.65rem] uppercase text-slate-400"><th class="py-1 pr-3">When</th><th class="py-1 pr-3">Amount</th><th class="py-1 pr-3">Mode</th><th class="py-1 pr-3">Status</th></tr></thead><tbody>'
                    data.transactions.forEach(function (row) {
                        html += '<tr class="border-b border-slate-50"><td class="py-1.5 pr-3">' + escapeHtml(row.when) + '</td><td class="py-1.5 pr-3">' + formatMoney(row.amount) + '</td><td class="py-1.5 pr-3">' + escapeHtml(row.mode) + '</td><td class="py-1.5 pr-3">' + escapeHtml(row.status) + '</td></tr>'
                    })
                    html += '</tbody></table>'
                }
            }

            html += '</div>'
            pdfPreviewContent.innerHTML = html
            pdfPreviewContent.classList.remove('hidden')
            if (pdfPreviewEmpty) pdfPreviewEmpty.classList.add('hidden')
            if (pdfDownloadBtn) pdfDownloadBtn.classList.remove('hidden')
        }

        function buildPdfQuery() {
            if (pdfReportType === 'yearly') {
                var year = pdfYear ? pdfYear.value : ''
                if (!year) throw new Error('Please select a year.')
                return 'type=yearly&year=' + encodeURIComponent(year)
            }
            var from = pdfDateFrom ? pdfDateFrom.value : ''
            var to = pdfDateTo && pdfDateTo.value ? pdfDateTo.value : from
            if (!from) throw new Error('Please select a from date.')
            if (!to) to = from
            var fromMs = new Date(from).getTime()
            var toMs = new Date(to).getTime()
            if (isNaN(fromMs) || isNaN(toMs)) throw new Error('Invalid date selected.')
            if (toMs < fromMs) throw new Error('To date must be on or after from date.')
            var daySpan = Math.floor((toMs - fromMs) / 86400000) + 1
            if (daySpan > 30) throw new Error('Date range cannot exceed 30 days.')
            return 'type=range&date_from=' + encodeURIComponent(from) + '&date_to=' + encodeURIComponent(to)
        }

        function generatePdfPreview() {
            if (typeof apiFetch !== 'function') {
                showPdfError('Unable to load report data.')
                return
            }
            showPdfError('')
            var query = ''
            try {
                query = buildPdfQuery()
            } catch (err) {
                showPdfError(err && err.message ? err.message : 'Invalid report options.')
                return
            }

            if (pdfPreviewBtn) pdfPreviewBtn.disabled = true
            if (pdfPreviewSpinner) pdfPreviewSpinner.classList.remove('hidden')

            apiFetch("{{ url('/api/reports/generate') }}?" + query, { method: 'GET' })
                .then(function (response) {
                    return response.json().then(function (data) {
                        return { ok: response.ok, status: response.status, data: data }
                    })
                })
                .then(function (result) {
                    if (!result.ok) {
                        showPdfError((result.data && result.data.message) ? result.data.message : 'Failed to generate report.')
                        resetPdfPreview()
                        return
                    }
                    pdfReportData = result.data
                    renderPdfPreview(result.data)
                })
                .catch(function () {
                    showPdfError('Network error while generating report.')
                    resetPdfPreview()
                })
                .finally(function () {
                    if (pdfPreviewBtn) pdfPreviewBtn.disabled = false
                    if (pdfPreviewSpinner) pdfPreviewSpinner.classList.add('hidden')
                })
        }

        function downloadPdfReport() {
            var root = document.getElementById('adminReportsPdfPrintRoot')
            if (!root || typeof html2pdf !== 'function') {
                showPdfError('PDF generator is not available.')
                return
            }
            var filename = 'opoldoc-report-' + (pdfReportData && pdfReportData.period_label ? String(pdfReportData.period_label).replace(/\s+/g, '-') : 'export') + '.pdf'
            html2pdf().set({
                margin: 10,
                filename: filename,
                image: { type: 'jpeg', quality: 0.98 },
                html2canvas: { scale: 2, useCORS: true },
                jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' }
            }).from(root).save()
        }

        if (pdfOpenBtn) pdfOpenBtn.addEventListener('click', openPdfModal)
        if (pdfCloseBtn) pdfCloseBtn.addEventListener('click', closePdfModal)
        if (pdfOverlay) {
            pdfOverlay.addEventListener('click', function (e) {
                if (e.target === pdfOverlay) closePdfModal()
            })
        }
        if (pdfTypeRangeBtn) pdfTypeRangeBtn.addEventListener('click', function () { setPdfReportType('range'); resetPdfPreview() })
        if (pdfTypeYearlyBtn) pdfTypeYearlyBtn.addEventListener('click', function () { setPdfReportType('yearly'); resetPdfPreview() })
        if (pdfPreviewBtn) pdfPreviewBtn.addEventListener('click', generatePdfPreview)
        if (pdfDownloadBtn) pdfDownloadBtn.addEventListener('click', downloadPdfReport)

        if (txnSort) txnSort.addEventListener('change', function () { sortTransactionRows(); applyTransactionFilters() })
        if (txnSearch) txnSearch.addEventListener('input', applyTransactionFilters)
        if (txnDateFrom) txnDateFrom.addEventListener('change', applyTransactionFilters)
        if (txnDateTo) txnDateTo.addEventListener('change', applyTransactionFilters)
        if (txnMode) txnMode.addEventListener('change', applyTransactionFilters)
        if (txnStatus) txnStatus.addEventListener('change', applyTransactionFilters)

        if (apptSort) apptSort.addEventListener('change', function () { sortAppointmentRows(); applyAppointmentFilters() })
        if (apptSearch) apptSearch.addEventListener('input', applyAppointmentFilters)
        if (apptTypeFilter) apptTypeFilter.addEventListener('change', applyAppointmentFilters)
        if (apptStatusFilter) apptStatusFilter.addEventListener('change', applyAppointmentFilters)
        if (apptFilter) apptFilter.addEventListener('change', applyAppointmentFilters)

        applyAnalyticsFilter()

        initReportPaginators()

        sortTransactionRows()
        applyTransactionFilters()

        sortAppointmentRows()
        applyAppointmentFilters()

        var savedTab = null
        try {
            savedTab = localStorage.getItem('admin_reports_tab')
        } catch (e) {}
        if (savedTab !== 'appointments' && savedTab !== 'revenue') {
            savedTab = 'transactions'
        }
        setActiveReportTab(savedTab)
    }
    window.__opoldocRegisterPageInit(window.__opoldoc_admin_reports_analytics_init, 'adminReportsTabTransactions')
</script>
