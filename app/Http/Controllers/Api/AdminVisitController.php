<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AccessLog;
use App\Models\User;
use App\Models\Visit;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminVisitController extends Controller
{
    public function index(Request $request)
    {
        $query = Visit::with('visitor', 'resident', 'accessLog.security')
            ->orderByDesc('expected_time');

        if ($request->filled('status')) {
            $query->where('status', $request->string('status')->toString());
        }

        if ($request->filled('resident_id')) {
            $query->where('resident_id', (int) $request->input('resident_id'));
        }

        if ($request->filled('from')) {
            $query->whereDate('expected_time', '>=', $request->string('from')->toString());
        }

        if ($request->filled('to')) {
            $query->whereDate('expected_time', '<=', $request->string('to')->toString());
        }

        return response()->json([
            'data' => $query->paginate(30),
        ]);
    }

    public function export(Request $request)
    {
        $query = Visit::with(['visitor', 'resident', 'accessLog.security'])
            ->orderByDesc('id');

        if ($request->filled('status')) {
            $query->where('status', $request->string('status')->toString());
        }

        if ($request->filled('resident_id')) {
            $query->where('resident_id', (int) $request->input('resident_id'));
        }

        if ($request->filled('from')) {
            $query->whereDate('expected_time', '>=', $request->string('from')->toString());
        }

        if ($request->filled('to')) {
            $query->whereDate('expected_time', '<=', $request->string('to')->toString());
        }

        $timestamp = now()->format('Y-m-d');
        $filename = 'visit-logs-' . $timestamp . '.csv';

        return response()->streamDownload(function () use ($query) {
            $output = fopen('php://output', 'w');
            if ($output === false) {
                return;
            }

            fputcsv($output, [
                'Visit ID',
                'Visit Code',
                'Status',
                'Purpose',
                'Expected Time',
                'Expiry Time',
                'Approved At',
                'Rejected At',
                'Visitor Name',
                'Visitor Phone',
                'Resident Name',
                'Resident Email',
                'Estate ID',
                'Check In',
                'Check Out',
                'Security Name',
            ]);

            $query->chunk(500, function ($visits) use ($output) {
                foreach ($visits as $visit) {
                    $accessLog = $visit->accessLog;
                    $security = $accessLog?->security;
                    fputcsv($output, [
                        $visit->id,
                        $visit->visit_code,
                        $visit->status,
                        $visit->purpose,
                        optional($visit->expected_time)->toDateTimeString(),
                        optional($visit->expiry_time)->toDateTimeString(),
                        optional($visit->approved_at)->toDateTimeString(),
                        optional($visit->rejected_at)->toDateTimeString(),
                        $visit->visitor?->name,
                        $visit->visitor?->phone,
                        $visit->resident?->name,
                        $visit->resident?->email,
                        $visit->estate_id,
                        optional($accessLog?->check_in)->toDateTimeString(),
                        optional($accessLog?->check_out)->toDateTimeString(),
                        $security?->name,
                    ]);
                }
            });

            fclose($output);
        }, $filename, [
            'Content-Type' => 'text/csv',
        ]);
    }

    public function analytics(Request $request)
    {
        $from = $request->string('from')->toString() ?: now()->subDays(30)->toDateString();
        $to = $request->string('to')->toString() ?: now()->toDateString();

        $visitsPerDay = Visit::query()
            ->select(DB::raw('DATE(expected_time) as day'), DB::raw('COUNT(*) as total'))
            ->whereBetween('expected_time', [$from, $to])
            ->groupBy(DB::raw('DATE(expected_time)'))
            ->orderBy('day')
            ->get();

        $peakHours = Visit::query()
            ->select(DB::raw('HOUR(expected_time) as hour'), DB::raw('COUNT(*) as total'))
            ->whereBetween('expected_time', [$from, $to])
            ->groupBy(DB::raw('HOUR(expected_time)'))
            ->orderByDesc('total')
            ->get();

        $totalResidents = User::query()
            ->where('role', User::ROLE_RESIDENT)
            ->count();

        $totalVisits = Visit::query()
            ->whereBetween('expected_time', [$from, $to])
            ->count();

        $days = max(1, Carbon::parse($from)->diffInDays(Carbon::parse($to)) + 1);
        $avgVisitorsPerDay = round($totalVisits / $days, 2);

        $topResidentRow = Visit::query()
            ->select('resident_id', DB::raw('COUNT(*) as total'))
            ->whereBetween('expected_time', [$from, $to])
            ->groupBy('resident_id')
            ->orderByDesc('total')
            ->first();

        $topResident = null;
        if ($topResidentRow) {
            $resident = User::find($topResidentRow->resident_id);
            if ($resident) {
                $topResident = [
                    'id' => $resident->id,
                    'name' => $resident->name,
                    'email' => $resident->email,
                    'total' => (int) $topResidentRow->total,
                ];
            }
        }

        $weeklyCounts = Visit::query()
            ->select(
                DB::raw('YEARWEEK(expected_time, 1) as week'),
                DB::raw('MIN(DATE(expected_time)) as week_start'),
                DB::raw('COUNT(*) as total')
            )
            ->whereBetween('expected_time', [$from, $to])
            ->groupBy(DB::raw('YEARWEEK(expected_time, 1)'))
            ->orderBy('week')
            ->get();

        $securityApprovals = AccessLog::query()
            ->with(['security', 'visit.visitor', 'visit.resident'])
            ->whereNotNull('check_in')
            ->orderByDesc('check_in')
            ->limit(8)
            ->get()
            ->map(fn ($log) => [
                'security' => $log->security?->name,
                'visitor' => $log->visit?->visitor?->name,
                'resident' => $log->visit?->resident?->name,
                'check_in' => optional($log->check_in)->toDateTimeString(),
            ]);

        return response()->json([
            'visits_per_day' => $visitsPerDay,
            'peak_hours' => $peakHours,
            'total_residents' => $totalResidents,
            'avg_visitors_per_day' => $avgVisitorsPerDay,
            'top_resident' => $topResident,
            'weekly_counts' => $weeklyCounts,
            'security_approvals' => $securityApprovals,
        ]);
    }

    public function approve(Request $request, Visit $visit)
    {
        if (!in_array($visit->status, [Visit::STATUS_PENDING, Visit::STATUS_REJECTED], true)) {
            return response()->json(['message' => 'Visit cannot be approved.'], 422);
        }

        $visit->update([
            'status' => Visit::STATUS_APPROVED,
            'approved_at' => Carbon::now(),
            'approved_by' => $request->user()->id,
            'approved_by_role' => $request->user()->role,
            'rejected_at' => null,
        ]);

        return response()->json([
            'message' => 'Visit approved.',
            'visit' => $visit->load('visitor', 'resident'),
        ]);
    }

    public function reject(Request $request, Visit $visit)
    {
        if (!in_array($visit->status, [Visit::STATUS_PENDING, Visit::STATUS_APPROVED], true)) {
            return response()->json(['message' => 'Visit cannot be rejected.'], 422);
        }

        $visit->update([
            'status' => Visit::STATUS_REJECTED,
            'rejected_at' => Carbon::now(),
        ]);

        return response()->json([
            'message' => 'Visit rejected.',
            'visit' => $visit->load('visitor', 'resident'),
        ]);
    }
}
