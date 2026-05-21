<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Mail\ResidentVisitCheckedInMail;
use App\Models\AccessLog;
use App\Models\Visit;
use App\Services\JwtService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SecurityGateController extends Controller
{
    public function validateToken(Request $request)
    {
        $visit = $this->resolveVisit($request);

        return response()->json([
            'visit' => $visit->load('visitor', 'resident'),
            'status' => $this->statusMessage($visit),
            'ok' => $this->isValidForEntry($visit),
            'flags' => [
                'pending' => $visit->status === Visit::STATUS_PENDING,
                'approved' => $visit->status === Visit::STATUS_APPROVED,
                'rejected' => $visit->status === Visit::STATUS_REJECTED,
                'expired' => $visit->status === Visit::STATUS_EXPIRED,
                'checked_in' => $visit->status === Visit::STATUS_CHECKED_IN,
                'checked_out' => $visit->status === Visit::STATUS_CHECKED_OUT,
            ],
        ]);
    }

    public function checkIn(Request $request)
    {
        $visit = $this->resolveVisit($request);

        if (!$this->isValidForEntry($visit)) {
            return response()->json([
                'message' => $this->statusMessage($visit),
            ], 422);
        }

        $log = AccessLog::firstOrCreate(
            ['visit_id' => $visit->id],
            [
                'security_id' => $request->user()->id,
                'check_in' => Carbon::now(),
            ]
        );

        $visit->update([
            'status' => Visit::STATUS_CHECKED_IN,
            'approved_at' => $visit->approved_at ?? Carbon::now(),
        ]);

        $visit->load('visitor', 'resident', 'accessLog');

        if (!empty($visit->resident?->email)) {
            try {
                Mail::to($visit->resident->email)->send(new ResidentVisitCheckedInMail($visit));
            } catch (\Throwable $e) {
                Log::warning('Resident check-in notification failed', [
                    'visit_id' => $visit->id,
                    'resident_id' => $visit->resident_id,
                    'resident_email' => $visit->resident->email,
                    'exception' => $e->getMessage(),
                ]);
            }
        }

        return response()->json([
            'message' => 'Check-in recorded.',
            'visit' => $visit,
            'log' => $log,
        ]);
    }

    public function checkOut(Request $request)
    {
        $data = $request->validate([
            'visit_code' => ['required', 'string'],
        ]);

        $visit = Visit::where('visit_code', $data['visit_code'])->firstOrFail();

        if ($visit->status !== Visit::STATUS_CHECKED_IN) {
            return response()->json([
                'message' => 'Visit is not checked in.',
            ], 422);
        }

        $log = $visit->accessLog;
        if (!$log) {
            return response()->json([
                'message' => 'Access log not found.',
            ], 404);
        }

        $log->update([
            'check_out' => Carbon::now(),
        ]);

        $visit->update([
            'status' => Visit::STATUS_CHECKED_OUT,
        ]);

        return response()->json([
            'message' => 'Check-out recorded.',
            'visit' => $visit->load('visitor', 'resident', 'accessLog'),
            'log' => $log,
        ]);
    }

    public function approve(Request $request)
    {
        $visit = $this->resolveVisit($request);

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
            'message' => 'Visit approved by security.',
            'visit' => $visit->load('visitor', 'resident', 'accessLog'),
        ]);
    }

    private function resolveVisit(Request $request): Visit
    {
        $data = $request->validate([
            'qr_token' => ['nullable', 'string'],
            'visit_code' => ['nullable', 'string'],
        ]);

        if (empty($data['qr_token']) && empty($data['visit_code'])) {
            abort(422, 'qr_token or visit_code is required.');
        }

        if (!empty($data['visit_code'])) {
            return Visit::where('visit_code', $data['visit_code'])->firstOrFail();
        }

        $payload = app(JwtService::class)->verifyVisitToken($data['qr_token']);
        if (($payload['typ'] ?? null) !== 'visit') {
            abort(422, 'Invalid token type.');
        }

        $visitId = (int) ($payload['visit_id'] ?? 0);
        $visit = Visit::findOrFail($visitId);

        if (!hash_equals($visit->qr_token_hash, hash('sha256', $data['qr_token']))) {
            abort(422, 'Token does not match visit.');
        }

        return $visit;
    }

    private function isValidForEntry(Visit $visit): bool
    {
        $now = Carbon::now();
        if ($visit->expiry_time->lt($now)) {
            if ($visit->status !== Visit::STATUS_EXPIRED) {
                $visit->update(['status' => Visit::STATUS_EXPIRED]);
            }
            return false;
        }

        return in_array($visit->status, [
            Visit::STATUS_PENDING,
            Visit::STATUS_APPROVED,
        ], true);
    }

    private function statusMessage(Visit $visit): string
    {
        return match ($visit->status) {
            Visit::STATUS_PENDING => 'Pending approval.',
            Visit::STATUS_APPROVED => 'Approved for entry.',
            Visit::STATUS_CHECKED_IN => 'Already checked in.',
            Visit::STATUS_CHECKED_OUT => 'Already checked out.',
            Visit::STATUS_REJECTED => 'Visit rejected.',
            Visit::STATUS_EXPIRED => 'Visit expired.',
            default => 'Unknown status.',
        };
    }
}
