<?php

namespace App\Services;

use App\Models\Appointment;
use App\Models\Visit;
use App\Models\Patient;
use App\Models\Doctor;
use App\Models\Branch;
use App\Enums\AppointmentStatus;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AnalysisService
{
    /**
     * Get all analysis data for the dashboard.
     */
    public function getDashboardAnalysis(array $filters = []): array
    {
        $period   = $filters['period'] ?? 'month'; // today | week | month | year
        $branchId = $filters['branch_id'] ?? null;

        [$startDate, $endDate] = $this->resolveDateRange($period, $filters);

        return [
            'overview'               => $this->getOverview($startDate, $endDate, $branchId),
            'appointments_by_status' => $this->getAppointmentsByStatus($startDate, $endDate, $branchId),
            'appointments_trend'     => $this->getAppointmentsTrend($startDate, $endDate, $period, $branchId),
            'visits_trend'           => $this->getVisitsTrend($startDate, $endDate, $period, $branchId),
            'revenue_trend'          => $this->getRevenueTrend($startDate, $endDate, $period, $branchId),
            'top_doctors'            => $this->getTopDoctors($startDate, $endDate, $branchId),
            'top_branches'           => $this->getTopBranches($startDate, $endDate),
            'patient_gender_split'   => $this->getPatientGenderSplit($branchId),
            'visit_type_split'       => $this->getVisitTypeSplit($startDate, $endDate, $branchId),
            'new_vs_returning'       => $this->getNewVsReturningPatients($startDate, $endDate, $branchId),
            'meta'                   => [
                'period'       => $period,
                'start_date'   => $startDate->toDateString(),
                'end_date'     => $endDate->toDateString(),
                'generated_at' => now()->toIso8601String(),
            ],
        ];
    }

    // ──────────────────────────────────────────────────────────────────────
    // Overview KPIs
    // ──────────────────────────────────────────────────────────────────────

    private function getOverview(Carbon $start, Carbon $end, ?int $branchId): array
    {
        // Previous period for growth calculation
        $diff      = max(1, $start->diffInDays($end) + 1);
        $prevStart = $start->copy()->subDays($diff);
        $prevEnd   = $start->copy()->subSecond(); // just before current period starts

        $apptQ     = Appointment::whereBetween('appointment_date', [$start, $end]);
        $visitQ    = Visit::whereBetween('visit_date', [$start, $end]);
        $prevApptQ = Appointment::whereBetween('appointment_date', [$prevStart, $prevEnd]);
        $prevVisitQ= Visit::whereBetween('visit_date', [$prevStart, $prevEnd]);

        if ($branchId) {
            $apptQ->where('branch_id', $branchId);
            $visitQ->where('branch_id', $branchId);
            $prevApptQ->where('branch_id', $branchId);
            $prevVisitQ->where('branch_id', $branchId);
        }

        $totalAppointments     = (clone $apptQ)->count();
        $prevTotalAppointments = (clone $prevApptQ)->count();

        $totalVisits     = (clone $visitQ)->count();
        $prevTotalVisits = (clone $prevVisitQ)->count();

        $totalRevenue     = (clone $visitQ)->sum('price');
        $prevTotalRevenue = (clone $prevVisitQ)->sum('price');

        $totalPatients = Patient::count();

        $completedAppointments = (clone $apptQ)
            ->where('status', AppointmentStatus::ATTENDED)
            ->count();

        $completionRate = $totalAppointments > 0
            ? round(($completedAppointments / $totalAppointments) * 100, 1)
            : 0;

        return [
            'total_appointments' => [
                'value'  => $totalAppointments,
                'change' => $this->percentChange($prevTotalAppointments, $totalAppointments),
            ],
            'total_visits' => [
                'value'  => $totalVisits,
                'change' => $this->percentChange($prevTotalVisits, $totalVisits),
            ],
            'total_revenue' => [
                'value'  => round($totalRevenue, 2),
                'change' => $this->percentChange($prevTotalRevenue, $totalRevenue),
            ],
            'total_patients' => [
                'value'  => $totalPatients,
                'change' => null,
            ],
            'completion_rate' => [
                'value'  => $completionRate,
                'change' => null,
            ],
        ];
    }

    // ──────────────────────────────────────────────────────────────────────
    // Appointments by status (pie / donut)
    // ──────────────────────────────────────────────────────────────────────

    private function getAppointmentsByStatus(Carbon $start, Carbon $end, ?int $branchId): array
    {
        $query = Appointment::whereBetween('appointment_date', [$start, $end])
            ->select('status', DB::raw('COUNT(*) as count'))
            ->groupBy('status');

        if ($branchId) {
            $query->where('branch_id', $branchId);
        }

        return $query->get()
            ->map(fn ($row) => [
                'status' => $row->status instanceof AppointmentStatus
                    ? $row->status->value
                    : $row->status,
                'count'  => (int) $row->count,
            ])
            ->values()
            ->toArray();
    }

    // ──────────────────────────────────────────────────────────────────────
    // Appointments trend (line / bar)
    // ──────────────────────────────────────────────────────────────────────

    private function getAppointmentsTrend(Carbon $start, Carbon $end, string $period, ?int $branchId): array
    {
        $dateFormat = $this->dateFormat($period);

        $query = Appointment::whereBetween('appointment_date', [$start, $end])
            ->select(
                DB::raw("DATE_FORMAT(appointment_date, '{$dateFormat}') as period_key"),
                DB::raw('COUNT(*) as count')
            )
            ->groupBy('period_key')
            ->orderBy('period_key');

        if ($branchId) {
            $query->where('branch_id', $branchId);
        }

        return $query->get()
            ->map(fn ($row) => [
                'label' => $row->period_key,
                'count' => (int) $row->count,
            ])
            ->values()
            ->toArray();
    }

    // ──────────────────────────────────────────────────────────────────────
    // Visits trend
    // ──────────────────────────────────────────────────────────────────────

    private function getVisitsTrend(Carbon $start, Carbon $end, string $period, ?int $branchId): array
    {
        $dateFormat = $this->dateFormat($period);

        $query = Visit::whereBetween('visit_date', [$start, $end])
            ->select(
                DB::raw("DATE_FORMAT(visit_date, '{$dateFormat}') as period_key"),
                DB::raw('COUNT(*) as count')
            )
            ->groupBy('period_key')
            ->orderBy('period_key');

        if ($branchId) {
            $query->where('branch_id', $branchId);
        }

        return $query->get()
            ->map(fn ($row) => [
                'label' => $row->period_key,
                'count' => (int) $row->count,
            ])
            ->values()
            ->toArray();
    }

    // ──────────────────────────────────────────────────────────────────────
    // Revenue trend
    // ──────────────────────────────────────────────────────────────────────

    private function getRevenueTrend(Carbon $start, Carbon $end, string $period, ?int $branchId): array
    {
        $dateFormat = $this->dateFormat($period);

        $query = Visit::whereBetween('visit_date', [$start, $end])
            ->select(
                DB::raw("DATE_FORMAT(visit_date, '{$dateFormat}') as period_key"),
                DB::raw('SUM(price) as total')
            )
            ->groupBy('period_key')
            ->orderBy('period_key');

        if ($branchId) {
            $query->where('branch_id', $branchId);
        }

        return $query->get()
            ->map(fn ($row) => [
                'label' => $row->period_key,
                'total' => round((float) $row->total, 2),
            ])
            ->values()
            ->toArray();
    }

    // ──────────────────────────────────────────────────────────────────────
    // Top doctors by visit count
    // ──────────────────────────────────────────────────────────────────────

    private function getTopDoctors(Carbon $start, Carbon $end, ?int $branchId, int $limit = 5): array
    {
        $query = Visit::whereBetween('visit_date', [$start, $end])
            ->select(
                'doctor_id',
                DB::raw('COUNT(*) as visit_count'),
                DB::raw('SUM(price) as revenue')
            )
            ->with(['doctor.user:id,name'])
            ->groupBy('doctor_id')
            ->orderByDesc('visit_count')
            ->limit($limit);

        if ($branchId) {
            $query->where('branch_id', $branchId);
        }

        return $query->get()
            ->map(fn ($row) => [
                'doctor_id'   => $row->doctor_id,
                'doctor_name' => optional(optional($row->doctor)->user)->name ?? 'Unknown',
                'visit_count' => (int) $row->visit_count,
                'revenue'     => round((float) $row->revenue, 2),
            ])
            ->values()
            ->toArray();
    }

    // ──────────────────────────────────────────────────────────────────────
    // Top branches by visit count
    // ──────────────────────────────────────────────────────────────────────

    private function getTopBranches(Carbon $start, Carbon $end, int $limit = 5): array
    {
        return Visit::whereBetween('visit_date', [$start, $end])
            ->select(
                'branch_id',
                DB::raw('COUNT(*) as visit_count'),
                DB::raw('SUM(price) as revenue')
            )
            ->with('branch:id,name')
            ->groupBy('branch_id')
            ->orderByDesc('visit_count')
            ->limit($limit)
            ->get()
            ->map(fn ($row) => [
                'branch_id'   => $row->branch_id,
                'branch_name' => optional($row->branch)->name ?? 'Unknown',
                'visit_count' => (int) $row->visit_count,
                'revenue'     => round((float) $row->revenue, 2),
            ])
            ->values()
            ->toArray();
    }

    // ──────────────────────────────────────────────────────────────────────
    // Patient gender split
    // ──────────────────────────────────────────────────────────────────────

    private function getPatientGenderSplit(?int $branchId): array
    {
        $query = Patient::select('gender', DB::raw('COUNT(*) as count'))
            ->groupBy('gender');

        // if ($branchId) {
        //     $query->whereHas('visits', fn ($q) => $q->where('branch_id', $branchId));
        // }

        return $query->get()
            ->map(fn ($row) => [
                'gender' => $row->gender ?? 'Unknown',
                'count'  => (int) $row->count,
            ])
            ->values()
            ->toArray();
    }

    // ──────────────────────────────────────────────────────────────────────
    // Visit type split
    // ──────────────────────────────────────────────────────────────────────

    private function getVisitTypeSplit(Carbon $start, Carbon $end, ?int $branchId): array
    {
        $query = Visit::whereBetween('visit_date', [$start, $end])
            ->select('type', DB::raw('COUNT(*) as count'))
            ->groupBy('type');

        if ($branchId) {
            $query->where('branch_id', $branchId);
        }

        return $query->get()
            ->map(fn ($row) => [
                'type'  => $row->type ? 'استشارة' : 'زيارة جديدة',
                'count' => (int) $row->count,
            ])
            ->values()
            ->toArray();
    }

    // ──────────────────────────────────────────────────────────────────────
    // New vs returning patients
    // ──────────────────────────────────────────────────────────────────────

    private function getNewVsReturningPatients(Carbon $start, Carbon $end, ?int $branchId): array
    {
        // Patients whose very first visit ever falls within this period
        $startStr = $start->toDateTimeString();
        $endStr   = $end->toDateTimeString();

        $newCountQuery = Visit::select('patient_id')
            ->groupBy('patient_id')
            ->havingRaw('MIN(visit_date) BETWEEN ? AND ?', [$startStr, $endStr]);

        if ($branchId) {
            $newCountQuery->where('branch_id', $branchId);
        }

        $newCount = DB::table(DB::raw("({$newCountQuery->toSql()}) as np"))
            ->mergeBindings($newCountQuery->getQuery())
            ->count();

        $totalUniquePatients = Visit::whereBetween('visit_date', [$start, $end])
            ->when($branchId, fn ($q) => $q->where('branch_id', $branchId))
            ->distinct('patient_id')
            ->count('patient_id');

        $returningCount = max(0, $totalUniquePatients - $newCount);

        return [
            ['type' => 'جديد', 'count' => $newCount],
            ['type' => 'عائد', 'count' => $returningCount],
        ];
    }

    // ──────────────────────────────────────────────────────────────────────
    // Helpers
    // ──────────────────────────────────────────────────────────────────────

    private function resolveDateRange(string $period, array $filters): array
    {
        // Explicit date range always wins
        if (!empty($filters['start_date']) && !empty($filters['end_date'])) {
            return [
                Carbon::parse($filters['start_date'])->startOfDay(),
                Carbon::parse($filters['end_date'])->endOfDay(),
            ];
        }

        return match ($period) {
            'today' => [
                now()->startOfDay(),
                now()->endOfDay(),
            ],
            'week'  => [
                // Week runs Saturday → Friday
                now()->startOfWeek(Carbon::SATURDAY),
                now()->endOfWeek(Carbon::FRIDAY),
            ],
            'year'  => [now()->startOfYear(), now()->endOfYear()],
            default => [now()->startOfMonth(), now()->endOfMonth()],  // month
        };
    }

    /**
     * MySQL DATE_FORMAT string for grouping trend data.
     * today  → hour buckets  (%Y-%m-%d %H:00)
     * week   → daily buckets (%Y-%m-%d)
     * year   → monthly       (%Y-%m)
     * month  → daily         (%Y-%m-%d)
     */
    private function dateFormat(string $period): string
    {
        return match ($period) {
            'today' => '%H:00',      // 00:00 … 23:00
            'year'  => '%Y-%m',      // 2025-01 … 2025-12
            default => '%Y-%m-%d',   // daily (week / month)
        };
    }

    private function percentChange(float|int $old, float|int $new): float|null
    {
        if ($old == 0) {
            return null;
        }

        return round((($new - $old) / $old) * 100, 1);
    }
}