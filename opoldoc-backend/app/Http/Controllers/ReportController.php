<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function generate(Request $request)
    {
        $currentUser = $request->user();
        if (! $currentUser || $currentUser->role !== 'admin') {
            abort(403);
        }

        $request->validate([
            'type' => ['required', 'in:range,yearly'],
            'date_from' => ['required_if:type,range', 'nullable', 'date'],
            'date_to' => ['required_if:type,range', 'nullable', 'date', 'after_or_equal:date_from'],
            'year' => ['required_if:type,yearly', 'nullable', 'integer', 'min:2020', 'max:2100'],
        ]);

        $type = $request->query('type');

        if ($type === 'yearly') {
            return response()->json($this->buildYearlyReport((int) $request->query('year', now()->year)));
        }

        $from = Carbon::parse($request->query('date_from'))->startOfDay();
        $to = Carbon::parse($request->query('date_to'))->endOfDay();

        if ($from->diffInDays($to) > 30) {
            return response()->json([
                'message' => 'Date range cannot exceed 30 days.',
            ], 422);
        }

        return response()->json($this->buildRangeReport($from, $to));
    }

    private function buildRangeReport(Carbon $from, Carbon $to): array
    {
        $transactions = Transaction::query()
            ->whereBetween('transaction_datetime', [$from, $to])
            ->orderBy('transaction_datetime')
            ->get();

        $paid = $transactions->where('payment_status', 'paid');

        $byMode = $paid
            ->groupBy(fn ($row) => strtolower((string) ($row->payment_mode ?: 'unknown')))
            ->map(fn ($group) => [
                'count' => $group->count(),
                'amount' => round((float) $group->sum('amount'), 2),
            ])
            ->all();

        $byStatus = $transactions
            ->groupBy(fn ($row) => strtolower((string) ($row->payment_status ?: 'unknown')))
            ->map(fn ($group) => $group->count())
            ->all();

        $daily = $paid
            ->groupBy(fn ($row) => optional($row->transaction_datetime)->format('Y-m-d') ?? 'unknown')
            ->map(fn ($group, $day) => [
                'date' => $day,
                'count' => $group->count(),
                'amount' => round((float) $group->sum('amount'), 2),
            ])
            ->values()
            ->sortBy('date')
            ->values()
            ->all();

        $appointments = Appointment::query()
            ->whereBetween('appointment_datetime', [$from, $to])
            ->selectRaw('status, COUNT(*) as total_count')
            ->groupBy('status')
            ->get()
            ->map(fn ($row) => [
                'status' => $row->status ?? 'unknown',
                'count' => (int) ($row->total_count ?? 0),
            ])
            ->values()
            ->all();

        return [
            'type' => 'range',
            'title' => 'Clinic Report',
            'period_label' => $from->format('M j, Y').' – '.$to->format('M j, Y'),
            'date_from' => $from->toDateString(),
            'date_to' => $to->toDateString(),
            'generated_at' => now()->format('Y-m-d H:i'),
            'summary' => [
                'total_revenue' => round((float) $paid->sum('amount'), 2),
                'paid_transactions' => $paid->count(),
                'total_transactions' => $transactions->count(),
                'total_appointments' => Appointment::whereBetween('appointment_datetime', [$from, $to])->count(),
            ],
            'by_payment_mode' => $byMode,
            'by_payment_status' => $byStatus,
            'daily_revenue' => $daily,
            'appointments_by_status' => $appointments,
            'transactions' => $transactions->take(100)->map(fn ($row) => [
                'when' => optional($row->transaction_datetime)->format('Y-m-d H:i'),
                'amount' => round((float) ($row->amount ?? 0), 2),
                'mode' => $row->payment_mode ?? '—',
                'status' => $row->payment_status ?? '—',
            ])->values()->all(),
        ];
    }

    private function buildYearlyReport(int $year): array
    {
        $from = Carbon::create($year, 1, 1)->startOfDay();
        $to = Carbon::create($year, 12, 31)->endOfDay();

        if ($year === (int) now()->year) {
            $to = now()->endOfDay();
        }

        $monthly = [];
        for ($month = 1; $month <= 12; $month++) {
            $monthStart = Carbon::create($year, $month, 1)->startOfDay();
            $monthEnd = $monthStart->copy()->endOfMonth();
            if ($monthEnd->gt($to)) {
                break;
            }
            if ($monthStart->gt($to)) {
                break;
            }

            $monthly[] = [
                'month' => $monthStart->format('Y-m'),
                'month_label' => $monthStart->format('F Y'),
                'revenue' => round((float) Transaction::query()
                    ->whereBetween('transaction_datetime', [$monthStart, $monthEnd])
                    ->where('payment_status', 'paid')
                    ->sum('amount'), 2),
                'transaction_count' => (int) Transaction::query()
                    ->whereBetween('transaction_datetime', [$monthStart, $monthEnd])
                    ->where('payment_status', 'paid')
                    ->count(),
                'appointment_count' => (int) Appointment::query()
                    ->whereBetween('appointment_datetime', [$monthStart, $monthEnd])
                    ->count(),
            ];
        }

        $totalRevenue = round((float) collect($monthly)->sum('revenue'), 2);
        $totalTransactions = (int) collect($monthly)->sum('transaction_count');
        $totalAppointments = (int) collect($monthly)->sum('appointment_count');

        return [
            'type' => 'yearly',
            'title' => 'Yearly Summary Report',
            'period_label' => (string) $year,
            'year' => $year,
            'generated_at' => now()->format('Y-m-d H:i'),
            'summary' => [
                'total_revenue' => $totalRevenue,
                'paid_transactions' => $totalTransactions,
                'total_appointments' => $totalAppointments,
            ],
            'monthly' => $monthly,
        ];
    }
}
